<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $budgets = Budget::orderBy('period', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        return view('budgets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'period' => ['required', 'string', 'max:7'],
            'allocated_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Active,Closed'],
        ]);

        Budget::create($validated + ['used_amount' => 0]);

        return redirect()->route('budgets.index')->with('success', 'Budget created successfully.');
    }

    public function edit(Budget $budget)
    {
        return view('budgets.edit', compact('budget'));
    }

    public function update(Request $request, Budget $budget)
    {
        $validated = $request->validate([
            'period' => ['required', 'string', 'max:7'],
            'allocated_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Active,Closed'],
        ]);

        $budget->update($validated);

        return redirect()->route('budgets.index')->with('success', 'Budget updated successfully.');
    }

    public function destroy(Budget $budget)
    {
        if ($budget->used_amount > 0) {
            return back()->withErrors(['budget' => 'A budget with used amount cannot be deleted.']);
        }

        $budget->delete();

        return redirect()->route('budgets.index')->with('success', 'Budget deleted successfully.');
    }
}
