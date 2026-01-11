@extends('layouts.app')

@section('content')
<div class="container">

    {{-- HEADER --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body text-center">
            <h3 class="fw-bold mb-1">LAPORAN TRANSAKSI</h3>
            <p class="text-muted mb-0">
                Periode:
                <strong>
                    {{ request('start') ? date('d-m-Y', strtotime(request('start'))) : '-' }}
                </strong>
                s/d
                <strong>
                    {{ request('end') ? date('d-m-Y', strtotime(request('end'))) : '-' }}
                </strong>
            </p>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start"
                           value="{{ request('start') }}"
                           class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end"
                           value="{{ request('end') }}"
                           class="form-control" required>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- EMPTY STATE --}}
    @if (request()->has('start') && request()->has('end') && $transactions->count() == 0)
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size:60px"></i>
                <h5 class="fw-bold mt-3">Data Tidak Ditemukan</h5>
                <p class="text-muted mb-0">
                    Tidak ada transaksi pada periode
                    <strong>{{ date('d-m-Y', strtotime(request('start'))) }}</strong>
                    s/d
                    <strong>{{ date('d-m-Y', strtotime(request('end'))) }}</strong>
                </p>
            </div>
        </div>
    @endif

    {{-- DATA ADA --}}
    @if ($transactions->count())

        {{-- ACTION --}}
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('laporan.print', request()->all()) }}"
               class="btn btn-success" target="_blank">
                <i class="bi bi-printer"></i> Cetak PDF
            </a>
        </div>

        {{-- SUMMARY --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-primary shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">TOTAL SUBTOTAL</h6>
                        <h5 class="fw-bold">
                            Rp {{ number_format($transactions->sum('subtotal'),0,',','.') }}
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-warning shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">TOTAL EXPENSE</h6>
                        <h5 class="fw-bold">
                            Rp {{ number_format($transactions->sum('expense'),0,',','.') }}
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-success shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted">TOTAL PROFIT</h6>
                        <h5 class="fw-bold text-success">
                            Rp {{ number_format($transactions->sum('profit'),0,',','.') }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Subtotal</th>
                                <th>Expense</th>
                                <th>Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $trx)
                            <tr>
                                <td class="text-center">{{ $trx->date->format('d-m-Y') }}</td>
                                <td>{{ $trx->customer_name }}</td>
                                <td class="text-end">
                                    Rp {{ number_format($trx->subtotal,0,',','.') }}
                                </td>
                                <td class="text-end">
                                    Rp {{ number_format($trx->expense,0,',','.') }}
                                </td>
                                <td class="text-end fw-bold
                                    {{ $trx->profit < 0 ? 'text-danger' : 'text-success' }}">
                                    Rp {{ number_format($trx->profit,0,',','.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <th colspan="2" class="text-center">TOTAL</th>
                                <th class="text-end">
                                    Rp {{ number_format($transactions->sum('subtotal'),0,',','.') }}
                                </th>
                                <th class="text-end">
                                    Rp {{ number_format($transactions->sum('expense'),0,',','.') }}
                                </th>
                                <th class="text-end">
                                    Rp {{ number_format($transactions->sum('profit'),0,',','.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    @endif

</div>
@endsection
