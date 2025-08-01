<?php
namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    

    public function create(Bill $bill) {

        // Ensure the bill belongs to the authenticated user
        if ($bill->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        $friends = $bill->friends;
        return view('expenses.create', compact('bill', 'friends')); 

    }

    public function store(Request $request, Bill $bill) {

        // Ensure the bill belongs to the authenticated user
        if ($bill->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0',
            'paid_by' => 'required|exists:friends,id',
            'shared_by' => 'required|array|min:1',
            'shared_by.*' => 'exists:friends,id',
        ]);

        $expense = Expense::create([
            'bill_id' => $bill->id,
            'title' => $request->title,
            'amount' => $request->amount,
            'paid_by' => $request->paid_by,
        ]);

        $expense->sharedBy()->sync($request->shared_by);

        return redirect()->route('bills.show', $bill)->with('success', 'Expense added successfully.');
        
    }
}