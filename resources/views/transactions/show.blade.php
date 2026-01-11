@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-3">
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    <h4>Detail Transaksi</h4>

    <div class="card mb-3">
        <div class="card-body">
            <table class="table table-sm">
                <tr>
                    <th width="200">Tanggal</th>
                    <td>{{ $transaction->date->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Pelanggan</th>
                    <td>{{ $transaction->customer_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Subtotal Penjualan</th>
                    <td>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Expense (Kirim/Bensin)</th>
                    <td>Rp {{ number_format($transaction->expense, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Total Modal</th>
                    <td>Rp {{ number_format($transaction->total_cost, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Keuntungan</th>
                    <td>
                        <strong class="{{ $transaction->profit < 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($transaction->profit, 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>
                <tr>
                    <th>Catatan</th>
                    <td>{{ $transaction->note ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <h5>Detail Barang</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga Jual</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaction->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->qty }}</td>
                <td>Rp {{ number_format($item->price_sell, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
