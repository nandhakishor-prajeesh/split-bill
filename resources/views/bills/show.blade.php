@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ $bill->name }}</h1>
            <a href="{{ route('expenses.create', $bill) }}" class="btn-primary text-white px-6 py-3 rounded-lg">Add Expense</a>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Friends</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($bill->friends as $friend)
                    <span class="bg-teal-100 text-teal-800 px-3 py-1 rounded-full text-sm">{{ $friend->name }}</span>
                @endforeach
            </div>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Expenses</h2>
            @if($bill->expenses->isEmpty())
                <p class="text-gray-500">No expenses added yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paid By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Shared By</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($bill->expenses as $expense)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $expense->title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">₹{{ number_format($expense->amount, 2, '.', ',') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $expense->paidBy->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $expense->sharedBy->pluck('name')->join(', ') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Balance Sheet</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Friend</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Spent</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owes</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($balances as $balance)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">{{ $balance['name'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">₹{{ number_format($balance['spent'], 2, '.', ',') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">₹{{ number_format($balance['owes'], 2, '.', ',') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap {{ $balance['balance'] >= 0 ? 'text-teal-600' : 'text-red-600' }}">
                                    ₹{{ number_format(abs($balance['balance']), 2, '.', ',') }} {{ $balance['balance'] >= 0 ? '(To Receive)' : '(To Pay)' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Transaction Summary</h2>
            @php
            
                // Separate debtors and creditors
                $debtors = [];
                $creditors = [];
                foreach ($balances as $friendId => $balance) {
                    if ($balance['balance'] < -0.01) { // Negative balance (owes money)
                        $debtors[] = ['id' => $friendId, 'name' => $balance['name'], 'amount' => abs($balance['balance'])];
                    } elseif ($balance['balance'] > 0.01) { // Positive balance (to receive)
                        $creditors[] = ['id' => $friendId, 'name' => $balance['name'], 'amount' => $balance['balance']];
                    }
                }
                // Sort debtors (ascending) and creditors (descending)
                usort($debtors, fn($a, $b) => $a['amount'] <=> $b['amount']);
                usort($creditors, fn($a, $b) => $b['amount'] <=> $a['amount']);

                // Calculate transactions
                $transactions = [];
                while (!empty($debtors) && !empty($creditors)) {
                    $debtor = array_shift($debtors);
                    $creditor = array_shift($creditors);
                    $amount = min($debtor['amount'], $creditor['amount']);
                    $transactions[] = [
                        'from' => $debtor['name'],
                        'to' => $creditor['name'],
                        'amount' => round($amount, 2)
                    ];
                    // Update remaining amounts
                    $debtor['amount'] = round($debtor['amount'] - $amount, 2);
                    $creditor['amount'] = round($creditor['amount'] - $amount, 2);

                    // Re-add non-zero amounts
                    if ($debtor['amount'] > 0.01) {
                        $debtors[] = $debtor;
                        usort($debtors, fn($a, $b) => $a['amount'] <=> $b['amount']);
                    }
                    if ($creditor['amount'] > 0.01) {
                        $creditors[] = $creditor;
                        usort($creditors, fn($a, $b) => $b['amount'] <=> $a['amount']);
                    }
                }
            @endphp
            @if(empty($transactions))
                <p class="text-gray-500">All balances are settled.</p>
            @else
                <div class="space-y-2">
                    @foreach($transactions as $transaction)
                        <p class="text-gray-700" aria-label="{{ $transaction['from'] }} pays {{ $transaction['to'] }} ₹{{ number_format($transaction['amount'], 2, '.', ',') }}">
                            <span class="font-medium">{{ $transaction['from'] }}</span> pays 
                            <span class="font-medium">{{ $transaction['to'] }}</span> 
                            <span class="text-teal-600 font-semibold">₹{{ number_format($transaction['amount'], 2, '.', ',') }}</span>
                        </p>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
