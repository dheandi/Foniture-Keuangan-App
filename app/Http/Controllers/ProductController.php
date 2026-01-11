<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // tampilkan semua produk
    public function index()
    {
        $products = Product::latest()->paginate(5);
        return view('products.index', compact('products'));
    }

    // form tambah produk
    public function create()
    {
        return view('products.create');
    }

    // simpan produk baru
    public function store(Request $request)
    {
        // bersihkan format rupiah
        $request->merge([
            'cost_price' => str_replace('.', '', $request->cost_price),
            'sell_price' => str_replace('.', '', $request->sell_price),
        ]);

        $request->validate([
            'name'       => 'required|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0|gte:cost_price',
        ]);

        Product::create([
            'name'       => $request->name,
            'cost_price' => $request->cost_price,
            'sell_price' => $request->sell_price,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }


    // form edit produk
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // update produk
    public function update(Request $request, Product $product)
    {
        $request->merge([
            'cost_price' => str_replace('.', '', $request->cost_price),
            'sell_price' => str_replace('.', '', $request->sell_price),
        ]);

        $request->validate([
            'name'       => 'required|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0|gte:cost_price',
        ]);

        $product->update([
            'name'       => $request->name,
            'cost_price' => $request->cost_price,
            'sell_price' => $request->sell_price,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }


    // hapus produk
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
