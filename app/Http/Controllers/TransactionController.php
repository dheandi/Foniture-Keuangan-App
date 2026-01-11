<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'customer_name' => 'nullable|string',
            'expense' => 'nullable|numeric|min:0',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $transaction = Transaction::create([
                'date' => $request->date,
                'customer_name' => $request->customer_name,
                'expense' => $request->expense ?? 0,
                'subtotal' => 0,
                'total_cost' => 0,
                'profit' => 0,
                'note' => $request->note,
            ]);

            $subtotal = 0;
            $totalCost = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                $total = $product->sell_price * $item['qty'];
                $cost  = $product->cost_price * $item['qty'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price_sell' => $product->sell_price,
                    'price_buy'  => $product->cost_price,
                    'total' => $total,
                ]);

                $subtotal += $total;
                $totalCost += $cost;
            }


            $profit = $subtotal - $totalCost - $transaction->expense;

            $transaction->update([
                'subtotal' => $subtotal,
                'total_cost' => $totalCost,
                'profit' => $profit,
            ]);
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items.product');
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load('items');
        $products = Product::all();

        return view('transactions.edit', compact('transaction', 'products'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'date' => 'required|date',
            'customer_name' => 'nullable|string',
            'expense' => 'nullable|numeric|min:0',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $transaction) {

            // hapus item lama
            $transaction->items()->delete();

            $subtotal = 0;
            $totalCost = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                $total = $product->sell_price * $item['qty'];
                $cost  = $product->cost_price * $item['qty'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price_sell' => $product->sell_price,
                    'price_buy'  => $product->cost_price,
                    'total' => $total,
                ]);

                $subtotal += $total;
                $totalCost += $cost;
            }


            $profit = $subtotal - $totalCost - ($request->expense ?? 0);

            $transaction->update([
                'date' => $request->date,
                'customer_name' => $request->customer_name,
                'expense' => $request->expense ?? 0,
                'subtotal' => $subtotal,
                'total_cost' => $totalCost,
                'profit' => $profit,
                'note' => $request->note,
            ]);
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}
