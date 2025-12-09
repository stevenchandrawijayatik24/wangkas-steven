<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice SPP - {{ $transaction->student->name ?? 'Siswa' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .invoice-box {
            max-width: 900px;
            margin: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .invoice-header {
            background: #435ebe;
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        .invoice-header img {
            height: 70px;
            margin-bottom: 15px;
            border-radius: 8px;
            background-color: white; /* Tambahan: Biar logo transparan lebih jelas */
            padding: 5px;
        }
        .invoice-body {
            padding: 30px;
        }
        .invoice-info {
            margin-bottom: 25px;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .invoice-table th,
        .invoice-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .invoice-table th {
            background: #f0f7ff;
            color: #435ebe;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .status-lunas {
            background: #d4edda;
            color: #155724;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="invoice-header">
        {{-- PERBAIKAN DISINI: Link logo sudah diarahkan ke folder img --}}
        <img src="{{ asset('img/logo-SMK-sandikta-PNG.png') }}" alt="Logo Sekolah">
        
        <h2>SMK SANDIKTA</h2>
        <p> Jalan Raya Hankam No.208, RT.006/RW.008, <br>
            Kelurahan Jatirahayu, Kecamatan Pondok Melati,<br>
            Kota Bekasi, Jawa Barat 17414 <br>
        </p>
    </div>

    <div class="invoice-body">
        <div class="invoice-info">
            <h4 class="fw-bold text-primary">Invoice SPP</h4>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nama Siswa:</strong> {{ $transaction->student->name ?? 'Siswa' }}</p>
                    <p><strong>Kelas:</strong> {{ $transaction->student->schoolClass->name ?? '-' }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p><strong>Tanggal Bayar:</strong> {{ $transaction->created_at->format('d M Y') }}</p>
                    <p><strong>Status:</strong> <span class="status-badge status-lunas">LUNAS</span></p>
                </div>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Deskripsi Pembayaran</th>
                    <th>Bulan Tagihan</th>
                    <th class="text-end">Nominal (IDR)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Pembayaran SPP Sekolah</td>
                    <td>{{ $transaction->month ?? 'Bulan Ini' }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="text-end mt-4">
            <h4 class="fw-bold">Total: Rp {{ number_format($transaction->amount, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="footer">
        <p class="mb-1">Terima kasih atas pembayaran Anda 🙏</p>
        <small>Invoice ini dicetak otomatis oleh Sistem Informasi Akademik SMK Sandikta.</small>
        <br>
        <button onclick="window.print()" class="btn btn-primary btn-sm mt-3 d-print-none">
            🖨️ Cetak / Simpan PDF
        </button>
    </div>
</div>
</body>
</html>