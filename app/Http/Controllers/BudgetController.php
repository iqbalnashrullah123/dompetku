<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);
        $user = Auth::user();

        $expenseCategories = $user->categories()
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        $budgets = $user->budgets()
            ->with('category')
            ->where('month', $month)
            ->where('year', $year)
            ->get()
            ->map(function ($budget) use ($user, $month, $year) {
                $spent = $user->transactions()
                    ->where('category_id', $budget->category_id)
                    ->whereMonth('transaction_date', $month)
                    ->whereYear('transaction_date', $year)
                    ->sum('amount');

                $budget->spent = (float) $spent;
                $budget->percentage = $budget->amount_limit > 0
                    ? round(($spent / $budget->amount_limit) * 100, 1)
                    : 0;
                return $budget;
            });

        return view('budgets.index', compact('budgets', 'expenseCategories', 'month', 'year'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount_limit' => 'required|numeric|min:1000',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:2100',
        ]);

        $category = Auth::user()->categories()
            ->where('type', 'expense')
            ->findOrFail($validated['category_id']);

        Auth::user()->budgets()->updateOrCreate(
            [
                'category_id' => $category->id,
                'month' => $validated['month'],
                'year' => $validated['year'],
            ],
            [
                'amount_limit' => $validated['amount_limit'],
            ]
        );

        return redirect()->route('budgets.index', [
            'month' => $validated['month'],
            'year' => $validated['year'],
        ])->with('success', 'Target anggaran berhasil disimpan.');
    }

    public function destroy(Budget $budget)
    {
        abort_if($budget->user_id !== Auth::id(), 403);
        $budget->delete();

        return back()->with('success', 'Target anggaran berhasil dihapus.');
    }
}
