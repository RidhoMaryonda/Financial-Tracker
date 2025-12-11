<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // ==== SUMMARY ====
        $income = Transaction::whereMonth('date', $now->month)
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::whereMonth('date', $now->month)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $income - $expense;

        // ==== RECENT TRANSACTIONS ====
        $recent = Transaction::with('category')
            ->latest()
            ->take(5)
            ->get();

        // ==== CHART DATA (Income vs Expense per hari) ====
        $daysInMonth = $now->daysInMonth;
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {

            $date = Carbon::create($now->year, $now->month, $day)->format('Y-m-d');

            $chartLabels[] = $day; // label angka hari (1–31)

            $chartIncome[] = Transaction::whereDate('date', $date)
                ->where('type', 'income')
                ->sum('amount');

            $chartExpense[] = Transaction::whereDate('date', $date)
                ->where('type', 'expense')
                ->sum('amount');
        }

        // ==== RETURN KE VIEW ====
        return view('dashboard.index', [
            'totalIncome'  => $income,
            'totalExpense' => $expense,
            'balance'      => $balance,
            'recent'       => $recent,
            'chartLabels'  => $chartLabels,
            'chartIncome'  => $chartIncome,
            'chartExpense' => $chartExpense,
        ]);
    }
}
