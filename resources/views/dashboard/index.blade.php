@extends('layouts.app')

@section('content')
    <div class="container">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-speedometer2"></i> Dashboard
            </h4>
            <span class="text-muted">
                {{ now()->format('l, d F Y') }}
            </span>
        </div>

        {{-- TOTAL GLOBAL --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 bg-primary text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total Penjualan</small>
                            <h4 class="fw-bold mb-0">
                                Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </h4>
                        </div>
                        <i class="bi bi-cash-stack fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 bg-danger text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total Expense</small>
                            <h4 class="fw-bold mb-0">
                                Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </h4>
                        </div>
                        <i class="bi bi-wallet2 fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 bg-success text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total Profit</small>
                            <h4 class="fw-bold mb-0">
                                Rp {{ number_format($totalProfit, 0, ',', '.') }}
                            </h4>
                        </div>
                        <i class="bi bi-graph-up-arrow fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- RINGKASAN HARI & BULAN --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold bg-light">
                        <i class="bi bi-calendar-day"></i> Hari Ini
                    </div>
                    <div class="card-body">
                        <p>Penjualan: <strong>Rp {{ number_format($todayIncome, 0, ',', '.') }}</strong></p>
                        <p>Expense: <strong>Rp {{ number_format($todayExpense, 0, ',', '.') }}</strong></p>
                        <p>
                            Profit:
                            <strong class="{{ $todayProfit < 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($todayProfit, 0, ',', '.') }}
                            </strong>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold bg-light">
                        <i class="bi bi-calendar-month"></i> Bulan Ini
                    </div>
                    <div class="card-body">
                        <p>Penjualan: <strong>Rp {{ number_format($monthIncome, 0, ',', '.') }}</strong></p>
                        <p>Expense: <strong>Rp {{ number_format($monthExpense, 0, ',', '.') }}</strong></p>
                        <p>
                            Profit:
                            <strong class="{{ $monthProfit < 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($monthProfit, 0, ',', '.') }}
                            </strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5>Grafik Transaksi Tahun {{ date('Y') }}</h5>
            </div>
            <div class="card-body">
                <canvas id="transactionChart" height="100"></canvas>
            </div>
        </div>




    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const chartData = @json($chartData);

        const labels = chartData.map(item => {
            const monthNames = [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
            ];
            return monthNames[item.month - 1];
        });

        const income = chartData.map(item => item.income);
        const expense = chartData.map(item => item.expense);
        const profit = chartData.map(item => item.profit);

        const ctx = document.getElementById('transactionChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Income',
                        data: income,
                        borderWidth: 2,
                        tension: 0.4
                    },
                    {
                        label: 'Expense',
                        data: expense,
                        borderWidth: 2,
                        tension: 0.4
                    },
                    {
                        label: 'Profit',
                        data: profit,
                        borderWidth: 2,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush
