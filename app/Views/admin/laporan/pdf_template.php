<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Tiket</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 14px;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }

        /* --- Header --- */
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            text-transform: uppercase;
            color: #2c3e50;
        }
        .header p {
            margin: 0;
            color: #7f8c8d;
            font-size: 13px;
        }

        /* --- Style Umum Tabel --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            border: 1px solid #bdc3c7;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            border: 1px solid #bdc3c7;
        }
        td {
            padding: 10px 12px;
            border: 1px solid #bdc3c7;
        }

        /* --- 1. Tabel Ringkasan --- */
        .summary-table th {
            text-align: center;
            background-color: #34495e;
            border-color: #2c3e50;
        }
        .summary-table td {
            text-align: center;
            font-size: 15px;
        }
        .summary-table .nominal {
            font-family: monospace;
            font-weight: bold;
        }
        .summary-table .diskon {
            color: #e74c3c;
        }
        .summary-table .bersih {
            color: #27ae60;
            font-weight: 800;
        }

        /* --- 2. Tabel Rincian Data --- */
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .data-table th.text-right, 
        .data-table td.text-right {
            text-align: right;
        }
        .data-table th.text-center, 
        .data-table td.text-center {
            text-align: center;
        }

        /* --- Utility (JUDUL BAGIAN / SECTION TITLE) --- */
        /* UPDATE: Dibuat rata tengah dan garis samping dihapus */
        h3.section-title {
            font-size: 14px;
            margin-bottom: 15px;      /* Memberi sedikit jarak ke tabel */
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;       /* POSISI TENGAH */
            font-weight: bold;
        }

        /* --- Tanda Tangan --- */
        .signature-wrapper {
            margin-top: 50px;
            text-align: right;
            page-break-inside: avoid;
        }
        .signature-content {
            display: inline-block;
            text-align: center;
            width: 250px;
        }
        .signature-space {
            height: 80px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <?php
    // --- AREA PERHITUNGAN ULANG ---
    $rec_total_transaksi = 0;
    $rec_total_tiket    = 0;
    $rec_pendapatan_bersih = 0;

    if (!empty($tiketTerjual)) {
        $rec_total_transaksi = count($tiketTerjual);
        foreach ($tiketTerjual as $row) {
            $rec_total_tiket += $row['jumlah_tiket'];
            $rec_pendapatan_bersih += $row['total_bayar'];
        }
    }

    $rec_pendapatan_kotor = isset($totalPendapatanKotor) ? $totalPendapatanKotor : 0;
    $rec_total_diskon = $rec_pendapatan_kotor - $rec_pendapatan_bersih;
    
    if ($rec_total_diskon < 0) {
        $rec_total_diskon = 0;
        $rec_pendapatan_kotor = $rec_pendapatan_bersih; 
    }

    // --- SETUP TANGGAL INDONESIA ---
    $bulanIndo = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    $tgl = date('d');
    $bln = $bulanIndo[date('m')];
    $thn = date('Y');
    
    $tanggalLaporan = "Payakumbuh, " . $tgl . " " . $bln . " " . $thn;
    ?>

    <!-- HEADER -->
    <div class="header">
        <h2>Laporan Penjualan Tiket</h2>
        <p>Periode: 
            <strong><?= $startDate ? $startDate : '-' ?></strong> s/d 
            <strong><?= $endDate ? $endDate : '-' ?></strong>
        </p>
    </div>

    <!-- TABEL 1: RINGKASAN KINERJA -->
    <h3 class="section-title">Ringkasan Keuangan</h3>
    <table class="summary-table">
        <thead>
            <tr>
                <th>Total Transaksi</th>
                <th>Total Tiket</th>
                <th>Pendapatan Kotor</th>
                <th>Total Diskon</th>
                <th>Pendapatan Bersih</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $rec_total_transaksi ?> Transaksi</td>
                <td><?= $rec_total_tiket ?> Tiket</td>
                <td class="nominal">Rp <?= number_format($rec_pendapatan_kotor, 0, ',', '.') ?></td>
                <td class="nominal diskon">- Rp <?= number_format($rec_total_diskon, 0, ',', '.') ?></td>
                <td class="nominal bersih">Rp <?= number_format($rec_pendapatan_bersih, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <br>

    <!-- TABEL 2: RINCIAN TRANSAKSI -->
    <h3 class="section-title">Rincian Transaksi</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th class="text-center">Jumlah Tiket</th>
                <th class="text-right">Total Bayar (Net)</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($tiketTerjual)): ?>
                <?php foreach ($tiketTerjual as $t): ?>
                <tr>
                    <td><?= $t['created_at'] ?></td>
                    <td class="text-center"><?= $t['jumlah_tiket'] ?></td>
                    <td class="text-right">Rp <?= number_format($t['total_bayar'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- SECTION TANDA TANGAN -->
    <div class="signature-wrapper">
        <div class="signature-content">
            <!-- Menampilkan tanggal otomatis -->
            <div><?= $tanggalLaporan ?></div>
            
            <!-- Tambahan Disahkan oleh -->
            <div style="margin-top: 5px;">Disahkan oleh,</div>
            
            <div class="signature-space"></div>
            
            <div class="signature-name">Bungahatya</div>
            <div style="margin-top: 5px;">Sebagai Admin</div>
        </div>
    </div>

</body>
</html>