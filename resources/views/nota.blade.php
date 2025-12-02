<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota Booking Kost #{{ $booking->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 40px;
            font-size: 14px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #1e40af;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
        }

        .info-table, .price-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .info-table th, .info-table td,
        .price-table th, .price-table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }

        .info-table th {
            width: 30%;
            background-color: #f8fafc;
        }

        .price-table th {
            background-color: #eff6ff;
            text-align: center;
        }

        .price-table td {
            text-align: center;
        }

        .total-row {
            font-weight: bold;
            background-color: #e0f2fe;
        }

        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .signature div {
            text-align: center;
        }

        .signature p {
            margin-top: 60px;
            border-top: 1px solid #000;
            display: inline-block;
            padding-top: 5px;
        }

        hr {
            margin: 15px 0 20px;
            border: none;
            border-top: 2px solid #3b82f6;
        }

        .logo {
            width: 70px;
            height: auto;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Nota Booking Kost</h1>
    </div>

    <hr>

    <table class="info-table">
        <tr>
            <th>No. Booking</th>
            <td>{{ $booking->id }}</td>
        </tr>
        <tr>
            <th>Nama Kost</th>
            <td>{{ $kos->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nama Pemesan</th>
            <td>{{ $society->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nama Owner</th>
            <td>{{ $owner->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Booking</th>
            <td>{{ $booking->created_at ? $booking->created_at->format('d M Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ ucfirst($booking->status ?? '-') }}</td>
        </tr>
    </table>

    <h3 style="margin-top: 25px; color:#1e40af;">Rincian Harga</h3>
    <table class="price-table">
        <thead>
            <tr>
                <th>Durasi (bulan)</th>
                <th>Harga per Bulan</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $months }} bulan</td>
                <td>Rp {{ number_format($pricePerMonth, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="2">Total Pembayaran</td>
                <td>Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="signature">
        <div>
            <p><strong>{{ $society->name ?? 'Pemesan' }}</strong><br>Pemesan</p>
        </div>
        <div>
            <p><strong>{{ $owner->name ?? 'Owner Kost' }}</strong><br>Owner Kost</p>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih telah mempercayakan pencarian kos Anda kepada <strong>KosHunter</strong>.</p>
        <p>Dokumen ini dibuat secara otomatis oleh sistem pada {{ now()->format('d M Y H:i') }}.</p>
    </div>
</body>
</html>
