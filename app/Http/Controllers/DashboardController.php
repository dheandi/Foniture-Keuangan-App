<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{


    public function index()
    {
        $today = Carbon::today();
        $month = Carbon::now()->month;
        $year  = Carbon::now()->year;

        // ===== RINGKASAN =====
        $totalIncome  = Transaction::sum('subtotal');
        $totalExpense = Transaction::sum('expense');
        $totalProfit  = Transaction::sum('profit');

        // ===== HARI INI =====
        $todayIncome  = Transaction::whereDate('date', $today)->sum('subtotal');
        $todayExpense = Transaction::whereDate('date', $today)->sum('expense');
        $todayProfit  = Transaction::whereDate('date', $today)->sum('profit');

        // ===== BULAN INI =====
        $monthIncome = Transaction::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('subtotal');

        $monthExpense = Transaction::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('expense');

        $monthProfit = Transaction::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('profit');

        // ===== TRANSAKSI TERAKHIR =====
        $latestTransactions = Transaction::latest('date')->take(5)->get();

        // ===== DATA CHART BULANAN =====
        $chartData = Transaction::select(
            DB::raw('MONTH(date) as month'),
            DB::raw('SUM(subtotal) as income'),
            DB::raw('SUM(expense) as expense'),
            DB::raw('SUM(profit) as profit')
        )
            ->whereYear('date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('dashboard.index', compact(
            'totalIncome',
            'totalExpense',
            'totalProfit',
            'todayIncome',
            'todayExpense',
            'todayProfit',
            'monthIncome',
            'monthExpense',
            'monthProfit',
            'latestTransactions',
            'chartData'
        ));
    }
}
