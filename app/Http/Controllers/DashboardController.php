<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Total Pemasukan & Pengeluaran Keseluruhan (untuk Total Saldo)
        $allIncome = $user->transactions()
            ->whereHas('category', fn ($q) => $q->where('type', 'income'))
            ->sum('amount');

        $allExpense = $user->transactions()
            ->whereHas('category', fn ($q) => $q->where('type', 'expense'))
            ->sum('amount');

        $balance = $allIncome - $allExpense;

        // Pemasukan & Pengeluaran Bulan Ini
        $monthlyIncome = $user->transactions()
            ->whereMonth('transaction_date', $currentMonth)
            ->whereYear('transaction_date', $currentYear)
            ->whereHas('category', fn ($q) => $q->where('type', 'income'))
            ->sum('amount');

        $monthlyExpense = $user->transactions()
            ->whereMonth('transaction_date', $currentMonth)
            ->whereYear('transaction_date', $currentYear)
            ->whereHas('category', fn ($q) => $q->where('type', 'expense'))
            ->sum('amount');

        // Data Pengeluaran per Kategori Bulan Ini (untuk Chart.js)
        $expenseCategories = $user->categories()
            ->where('type', 'expense')
            ->withSum(['transactions as total_spent' => function ($q) use ($currentMonth, $currentYear) {
                $q->whereMonth('transaction_date', $currentMonth)
                  ->whereYear('transaction_date', $currentYear);
            }], 'amount')
            ->get()
            ->filter(fn ($cat) => $cat->total_spent > 0)
            ->values();

        $chartLabels = $expenseCategories->pluck('name');
        $chartData = $expenseCategories->pluck('total_spent')->map(fn ($v) => (float) $v);
        $chartColors = $expenseCategories->pluck('color');

        // Daftar Budget Bulan Ini beserta Realisasi Pengeluarannya
        $budgets = $user->budgets()
            ->with('category')
            ->where('month', $currentMonth)
            ->where('year', $currentYear)
            ->get()
            ->map(function ($budget) use ($user, $currentMonth, $currentYear) {
                $spent = $user->transactions()
                    ->where('category_id', $budget->category_id)
                    ->whereMonth('transaction_date', $currentMonth)
                    ->whereYear('transaction_date', $currentYear)
                    ->sum('amount');

                $budget->spent = (float) $spent;
                $budget->percentage = $budget->amount_limit > 0
                    ? round(($spent / $budget->amount_limit) * 100, 1)
                    : 0;
                return $budget;
            });

        // 5 Transaksi Terbaru
        $recentTransactions = $user->transactions()
            ->with('category')
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'balance',
            'monthlyIncome',
            'monthlyExpense',
            'chartLabels',
            'chartData',
            'chartColors',
            'budgets',
            'recentTransactions'
        ));
    }
}
