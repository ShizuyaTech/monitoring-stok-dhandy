<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pergerakan Stok</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #4472C4;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
        }
        td {
            padding: 6px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .type-in {
            background-color: #e6f7e6 !important;
        }
        .type-out {
            background-color: #ffe6e6 !important;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
        .summary {
            margin-top: 20px;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }
        .summary-item {
            display: inline-block;
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PERGERAKAN STOK</h1>
        <p>Sistem Monitoring Stok</p>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 18%;">Produk</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 8%;">Tipe</th>
                <th style="width: 8%;">Jumlah</th>
                <th style="width: 17%;">Catatan</th>
                <th style="width: 10%;">User</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $index => $movement)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                <td>{{ $movement->product->code }}</td>
                <td>{{ $movement->product->name }}</td>
                <td>{{ $movement->product->category->name }}</td>
                <td>
                    @if($movement->type === 'in')
                        <span class="badge badge-success">Masuk</span>
                    @else
                        <span class="badge badge-danger">Keluar</span>
                    @endif
                </td>
                <td>{{ $movement->quantity }} {{ $movement->product->unit }}</td>
                <td>{{ $movement->notes ?? '-' }}</td>
                <td>{{ $movement->user->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <div class="summary-item">
            <strong>Total Transaksi:</strong> {{ $movements->count() }}
        </div>
        <div class="summary-item">
            <strong>Barang Masuk:</strong> {{ $movements->where('type', 'in')->count() }}
        </div>
        <div class="summary-item">
            <strong>Barang Keluar:</strong> {{ $movements->where('type', 'out')->count() }}
        </div>
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} Sistem Monitoring Stok. All rights reserved.</p>
    </div>
</body>
</html>
