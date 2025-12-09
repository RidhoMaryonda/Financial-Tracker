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
        $categories = Category::all();
        $transactions = Transaction::with('category')->latest()->get();

        $now = Carbon::now();

        $income = Transaction::whereMonth('date', $now->month)
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::whereMonth('date', $now->month)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $income - $expense;

        return view('dashboard.index', [
            'categories'   => $categories,
            'transactions' => $transactions,
            'income'       => $income,
            'expense'      => $expense,
            'balance'      => $balance,
        ]);
    }
}
