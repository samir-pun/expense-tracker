<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    //  LIST
    public function index()
    {
        $expenses = Expense::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        return view('expenses', compact('expenses'));
    }

    //  CREATE PAGE
    public function create()
    {
        return view('expenses-create');
    }

    //  STORE
    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'amount' => 'required|numeric',
            'type'   => 'required|string',
            'date'   => 'required|date',
        ]);

        Expense::create([
            'title'   => $request->title,
            'amount'  => $request->amount,
            'type'    => $request->type,
            'date'    => $request->date,
            'user_id' => auth()->id(),
        ]);

        return redirect('/expenses')
            ->with('success', 'Expense added successfully!');
    }

    //  EDIT PAGE
    public function edit(Expense $expense)
    {
        abort_if($expense->user_id !== auth()->id(), 403);

        return view('expenses-edit', compact('expense'));
    }

    //  UPDATE
    public function update(Request $request, Expense $expense)
    {
        abort_if($expense->user_id !== auth()->id(), 403);

        $request->validate([
            'title'  => 'required|string|max:255',
            'amount' => 'required|numeric',
            'type'   => 'required|string',
            'date'   => 'required|date',
        ]);

        $expense->update([
            'title'  => $request->title,
            'amount' => $request->amount,
            'type'   => $request->type,
            'date'   => $request->date,
        ]);

        return redirect('/expenses')
            ->with('success', 'Expense updated successfully!');
    }


    public function destroy(Expense $expense)
    {
        abort_if($expense->user_id !== auth()->id(), 403);

        $expense->delete();

        return redirect('/expenses')
            ->with('success', 'Expense deleted successfully!');
    }
}