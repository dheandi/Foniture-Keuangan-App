@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between mb-3">
            <h4>Data Transaksi</h4>
            <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                + Transaksi Baru
            </a>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Subtotal</th>
                            <th>Expense</th>
                            <th>Profit</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $trx)
                            <tr>
                                <td>{{ $trx->date->format('d-m-Y') }}</td>
                                <td>{{ $trx->customer_name }}</td>
                                <td>Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($trx->expense, 0, ',', '.') }}</td>
                                <td>
                                    <strong class="{{ $trx->profit < 0 ? 'text-danger' : 'text-success' }}">
                                        Rp {{ number_format($trx->profit, 0, ',', '.') }}
                                    </strong>
                                </td>
                                <td>
                                    <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>

                                    <a href="{{ route('transactions.edit', $trx->id) }}" class="btn btn-warning btn-sm"><i
                                            class="bi bi-pencil-square"></i></a>

                                    <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus transaksi?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada transaksi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                 

            </div>
        </div>
    </div>
@endsection
