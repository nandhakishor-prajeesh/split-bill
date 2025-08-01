<?php
namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Friend;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    
     // for dashboard 
    public function index() {

        $bills = Auth::user()->bills()->with('friends', 'expenses')->get();
        return view('bills.index', compact('bills'));

    }


    // for creating bills
    public function create() {

        return view('bills.create');

    }

    public function store(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255',
            'friends' => 'required|array|min:1',
            'friends.*' => 'required|string|max:255|distinct',
        ]);

        $bill = Auth::user()->bills()->create(['name' => $request->name]);

        foreach ($request->friends as $friendName) {
            Friend::create(['name' => $friendName, 'bill_id' => $bill->id]);
        }

        return redirect()->route('bills.show', $bill)->with('success', 'Bill created successfully.');

    }


    //for showing bills summary
    public function show(Bill $bill) {

        // Ensure the bill belongs to the authenticated user
        if ($bill->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        $bill->load('friends', 'expenses.paidBy', 'expenses.sharedBy');
        $balances = $this->calculateBalances($bill);
        return view('bills.show', compact('bill', 'balances'));

    }

    private function calculateBalances(Bill $bill) {

        $balances = [];
        foreach ($bill->friends as $friend) {
            $balances[$friend->id] = [
                'name' => $friend->name,
                'spent' => 0,
                'owes' => 0,
                'balance' => 0,
            ];
        }

        foreach ($bill->expenses as $expense) {
            $balances[$expense->paid_by]['spent'] += $expense->amount;
            $shareCount = $expense->sharedBy->count();
            $shareAmount = $shareCount > 0 ? $expense->amount / $shareCount : 0;

            foreach ($expense->sharedBy as $friend) {
                $balances[$friend->id]['owes'] += $shareAmount;
            }
        }

        foreach ($balances as $friendId => &$data) {
            $data['balance'] = $data['spent'] - $data['owes'];
        }

        return $balances;
        
    }
}