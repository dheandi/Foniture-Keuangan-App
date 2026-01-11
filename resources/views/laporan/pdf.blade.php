<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>

    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 11px;
        }

        .info {
            margin-bottom: 10px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
        }

        th {
            background-color: #f0f0f0;
            text-align: center;
        }

        td {
            vertical-align: middle;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .profit-plus { color: #1a7f37; font-weight: bold; }
        .profit-minus { color: #c0392b; font-weight: bold; }

        .summary {
            margin-top: 15px;
            width: 100%;
        }

        .summary td {
            border: none;
            padding: 4px;
            font-size: 12px;
        }

        .footer {
            margin-top: 40px;
            width: 100%;
        }

        .ttd {
            text-align: right;
        }

        .ttd p {
            margin: 0;
        }

        .line {
            margin-top: 50px;
            border-top: 1px solid #000;
            width: 200px;
            float: right;
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <h2>LAPORAN TRANSAKSI PENJUALAN</h2>
        <p>
            Periode:
            {{ request('start') ? date('d-m-Y', strtotime(request('start'))) : '-' }}
            s/d
            {{ request('end') ? date('d-m-Y', strtotime(request('end'))) : '-' }}
        </p>
    </div>

    {{-- TABLE --}}
    <table>
        <thead>
            <tr>
                <th width="15%">Tanggal</th>
                <th width="25%">Pelanggan</th>
                <th width="20%">Subtotal</th>
                <th width="20%">Expense</th>
                <th width="20%">Profit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $trx)
            <tr>
                <td class="text-center">{{ $trx->date->format('d-m-Y') }}</td>
                <td>{{ $trx->customer_name }}</td>
                <td class="text-right">
                    Rp {{ number_format($trx->subtotal,0,',','.') }}
                </td>
                <td class="text-right">
                    Rp {{ number_format($trx->expense,0,',','.') }}
                </td>
                <td class="text-right
                    {{ $trx->profit < 0 ? 'profit-minus' : 'profit-plus' }}">
                    Rp {{ number_format($trx->profit,0,',','.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- SUMMARY --}}
    <table class="summary">
        <tr>
            <td width="70%"></td>
            <td width="30%">
                <table width="100%">
                    <tr>
                        <td>Total Subtotal</td>
                        <td class="text-right">
                            Rp {{ number_format($transactions->sum('subtotal'),0,',','.') }}
                        </td>
                    </tr>
                    <tr>
                        <td>Total Expense</td>
                        <td class="text-right">
                            Rp {{ number_format($transactions->sum('expense'),0,',','.') }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Total Profit</strong></td>
                        <td class="text-right">
                            <strong>
                                Rp {{ number_format($transactions->sum('profit'),0,',','.') }}
                            </strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

   

</body>
</html>
