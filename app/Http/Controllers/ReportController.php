<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $transactions = collect();

        if ($request->filled(['start', 'end'])) {
            $transactions = Transaction::whereBetween('date', [
                $request->start,
                $request->end
            ])->get();
        }

        return view('laporan.laporan', compact('transactions'));
    }

    public function print(Request $request)
    {
        $transactions = Transaction::whereBetween('date', [
            $request->start,
            $request->end
        ])->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('transactions'))
                  ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-transaksi.pdf');
    }
}
