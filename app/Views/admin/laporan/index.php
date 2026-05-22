<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <!-- Header: Judul & Tombol Export -->
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-4">
                        <h6 class="text-white text-capitalize mb-0">
                            <i class="material-symbols-rounded me-2 top-0">analytics</i> 
                            Laporan Penjualan Tiket
                        </h6>
                        <a href="<?= base_url('admin/laporan/export-pdf') ?>?start_date=<?= esc($startDate ?? '') ?>&end_date=<?= esc($endDate ?? '') ?>" class="btn btn-sm btn-outline-white mb-0" target="_blank">
                            <i class="material-symbols-rounded me-2 text-sm">picture_as_pdf</i> Export PDF
                        </a>
                    </div>
                </div>

                <div class="card-body px-4 pb-2">
                    
                    <!-- Bagian Filter -->
                    <form action="<?= base_url('admin/laporan') ?>" method="GET" class="row g-3 align-items-center mb-5 mt-2">
                        <div class="col-md-4">
                            <div class="input-group input-group-outline is-filled">
                                <label class="form-label">Dari Tanggal</label>
                                <input type="date" name="start_date" class="form-control" value="<?= esc($startDate ?? date('Y-m-01')) ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-outline is-filled">
                                <label class="form-label">Sampai Tanggal</label>
                                <input type="date" name="end_date" class="form-control" value="<?= esc($endDate ?? date('Y-m-t')) ?>">
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-stretch">
                            <button type="submit" class="btn btn-dark mb-0 w-100">
                                <i class="material-symbols-rounded me-2">filter_alt</i> Terapkan Filter
                            </button>
                        </div>
                    </form>

                    <!-- Ringkasan Statistik (Modern Minimalist) -->
                    <div class="row mb-5">
                        <!-- Pendapatan Bersih -->
                        <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
                            <div class="card border">
                                <div class="card-header p-3 pt-2">
                                    <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
                                        <i class="material-symbols-rounded opacity-10">payments</i>
                                    </div>
                                    <div class="text-end pt-1">
                                        <p class="text-sm mb-0 text-capitalize text-secondary">Pendapatan Bersih</p>
                                        <h4 class="mb-0 text-dark">Rp <?= number_format($totalPendapatanBersih, 0, ',', '.') ?></h4>
                                    </div>
                                </div>
                                <hr class="dark horizontal my-0">
                                <div class="card-footer p-3">
                                    <p class="mb-0 text-xs text-secondary"><span class="text-success text-sm font-weight-bolder">+</span> Total pemasukan setelah diskon</p>
                                </div>
                            </div>
                        </div>
                        <!-- Tiket Terjual -->
                        <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
                            <div class="card border">
                                <div class="card-header p-3 pt-2">
                                    <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                                        <i class="material-symbols-rounded opacity-10">confirmation_number</i>
                                    </div>
                                    <div class="text-end pt-1">
                                        <p class="text-sm mb-0 text-capitalize text-secondary">Tiket Terjual</p>
                                        <h4 class="mb-0 text-dark"><?= number_format($totalTiketTerjual, 0, ',', '.') ?> <small class="text-sm font-weight-normal">lembar</small></h4>
                                    </div>
                                </div>
                                <hr class="dark horizontal my-0">
                                <div class="card-footer p-3">
                                    <p class="mb-0 text-xs text-secondary">Total tiket valid</p>
                                </div>
                            </div>
                        </div>
                        <!-- Total Transaksi -->
                        <div class="col-xl-4 col-sm-6">
                            <div class="card border">
                                <div class="card-header p-3 pt-2">
                                    <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                                        <i class="material-symbols-rounded opacity-10">receipt_long</i>
                                    </div>
                                    <div class="text-end pt-1">
                                        <p class="text-sm mb-0 text-capitalize text-secondary">Total Transaksi</p>
                                        <h4 class="mb-0 text-dark"><?= number_format($jumlahTransaksi, 0, ',', '.') ?></h4>
                                    </div>
                                </div>
                                <hr class="dark horizontal my-0">
                                <div class="card-footer p-3">
                                    <div class="d-flex justify-content-between">
                                        <p class="mb-0 text-xs text-secondary">Rata-rata: <strong><?= number_format($rataRataTiketPerTransaksi, 1, ',', '.') ?></strong> tiket/trx</p>
                                        <p class="mb-0 text-xs text-secondary">Diskon: <strong>Rp <?= number_format($totalDiskonDiberikan, 0, ',', '.') ?></strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Transaksi Tiket -->
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="mb-0 text-dark font-weight-bold">Rincian Transaksi</h6>
                        <span class="badge bg-light text-dark border">Periode: <?= date('d M', strtotime($startDate)) ?> - <?= date('d M Y', strtotime($endDate)) ?></span>
                    </div>
                    
                    <div class="table-responsive p-0 border-radius-lg border">
                        <table class="table align-items-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Tanggal & Jam</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pengunjung</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Tiket</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Subtotal</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Diskon</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end pe-4">Total Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($tiketTerjual)):
                                    foreach($tiketTerjual as $row):
                                        $subtotalTanpaDiskon = $row['jumlah_tiket'] * $hargaSatuan;
                                        $diskonDiberikan = $subtotalTanpaDiskon - $row['total_bayar'];
                                    ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex flex-column">
                                            <h6 class="mb-0 text-xs"><?= date('d M Y', strtotime($row['created_at'])) ?></h6>
                                            <span class="text-secondary text-xxs"><?= esc($row['jam_kunjungan']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0 text-dark"><?= esc($row['nama_pengunjung']) ?></p>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold"><?= esc($row['jumlah_tiket']) ?></span>
                                    </td>
                                    <td class="align-middle text-end">
                                        <span class="text-secondary text-xs">Rp <?= number_format($subtotalTanpaDiskon,0,',','.') ?></span>
                                    </td>
                                    <td class="align-middle text-end">
                                        <?php if($diskonDiberikan > 0): ?>
                                            <span class="text-danger text-xs">- Rp <?= number_format($diskonDiberikan,0,',','.') ?></span>
                                        <?php else: ?>
                                            <span class="text-secondary text-xs">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-end pe-4">
                                        <h6 class="text-xs font-weight-bold text-dark mb-0">Rp <?= number_format($row['total_bayar'],0,',','.') ?></h6>
                                    </td>

                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-secondary text-xs py-5">
                                        <i class="material-symbols-rounded fs-2 d-block mb-2 opacity-5">inbox</i>
                                        Tidak ada data transaksi untuk periode ini.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- End Table -->
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Refined Table Styles */
    .table thead th {
        padding-top: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f0f2f5;
    }
    .table tbody td {
        border-bottom: 1px solid #f0f2f5;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    .table tr:last-child td {
        border-bottom: 0;
    }
    /* Form adjustments */
    .input-group-outline input[type="date"] {
        color: #495057;
    }
</style>

<script>
    // Script sederhana untuk memastikan styling input date Material Dashboard
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.input-group-outline').forEach(element => {
            element.classList.add('is-filled');
        });
    });
</script>

<?= $this->endSection() ?>