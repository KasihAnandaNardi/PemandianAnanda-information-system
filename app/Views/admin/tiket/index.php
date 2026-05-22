<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid mt-4 position-relative">
    
    <!-- Flash Messages -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success text-white alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="material-symbols-rounded me-2">check_circle</i>
                <span class="text-sm"><strong>Berhasil!</strong> <?= session()->getFlashdata('success') ?></span>
            </div>
            <button type="button" class="btn-close text-white opacity-10" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <div class="card my-4" id="contentArea">
                <!-- Header -->
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-4">
                        <h6 class="text-white text-capitalize mb-0">
                            <i class="material-symbols-rounded me-2 top-0">local_activity</i> 
                            Manajemen Tiket Masuk
                        </h6>
                        <button id="btnTambahTiket" class="btn btn-sm btn-outline-white mb-0" title="Tambah Transaksi Baru">
                            <i class="material-symbols-rounded text-sm">add</i> Buat Transaksi Baru
                        </button>
                    </div>
                </div>

                <div class="card-body px-4 pb-2">
                    <!-- Search -->
                    <div class="row mb-4 mt-2 align-items-center">
                        <div class="col-md-4 ms-auto">
                            <form action="" method="get">
                                <div class="input-group input-group-outline <?= $search ? 'is-focused' : '' ?>">
                                    <label class="form-label">Cari nama pengunjung...</label>
                                    <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>">
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive p-0 border-radius-lg border">
                        <table class="table align-items-center mb-0" id="tiketTable">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Pengunjung</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Diskon</th>
                                    <th class="text-end text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Bayar</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jam</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                              <?php if(!empty($tiket)):
                                foreach($tiket as $row):
                                    // Logic Diskon
                                    $appliedDiscountPercentage = 0;
                                    $hargaKotor = $hargaSatuan * $row['jumlah_tiket'];
                                    
                                    if(!empty($diskon_rules) && is_array($diskon_rules)) {
                                        usort($diskon_rules, function($a, $b) { return $b['jumlah_orang'] - $a['jumlah_orang']; });
                                        foreach($diskon_rules as $rule) {
                                            if($row['jumlah_tiket'] >= (int)$rule['jumlah_orang']) {
                                                $appliedDiscountPercentage = (float)$rule['persentase'];
                                                break;
                                            }
                                        }
                                    }
                                    $nilaiDiskon = $hargaKotor * ($appliedDiscountPercentage / 100);
                                ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex flex-column">
                                            <h6 class="mb-0 text-sm text-dark"><?= esc($row['nama_pengunjung']) ?></h6>
                                            <span class="text-xs text-secondary">ID: #<?= esc($row['id']) ?></span>
                                        </div>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold"><?= esc($row['jumlah_tiket']) ?></span>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        <?php if($appliedDiscountPercentage > 0): ?>
                                            <span class="badge badge-sm bg-gradient-success"><?= $appliedDiscountPercentage ?>%</span>
                                        <?php else: ?>
                                            <span class="text-secondary text-xs">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-end">
                                        <h6 class="text-sm font-weight-bold mb-0 text-dark">Rp <?= number_format($row['total_bayar'],0,',','.') ?></h6>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs"><?= esc($row['jam_kunjungan']) ?></span>
                                    </td>
                                    
                                    <!-- KOLOM AKSI -->
                                    <td class="align-middle text-center">
                                        <div class="d-flex justify-content-center">
                                            
                                            <!-- Tombol LIHAT -->
                                            <button type="button" class="btn btn-link text-info p-2 mb-0 btn-view-trigger"
                                                title="Lihat & Cetak Struk"
                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                data-id="<?= $row['id'] ?>"
                                                data-nama="<?= esc($row['nama_pengunjung']) ?>"
                                                data-jumlah="<?= esc($row['jumlah_tiket']) ?>"
                                                data-hargasatuan="<?= $hargaSatuan ?>"
                                                data-subtotal="<?= $hargaKotor ?>"
                                                data-persendiskon="<?= $appliedDiscountPercentage ?>"
                                                data-nilaidiskon="<?= $nilaiDiskon ?>"
                                                data-total="<?= $row['total_bayar'] ?>"
                                                data-jam="<?= esc($row['jam_kunjungan']) ?>"
                                                data-tanggal="<?= date('d/m/Y', strtotime($row['created_at'])) ?>">
                                                <i class="material-symbols-rounded text-lg">visibility</i>
                                            </button>

                                            <!-- Tombol EDIT -->
                                            <button type="button" class="btn btn-link text-warning p-2 mb-0 btn-edit-trigger"
                                                title="Edit Data"
                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                data-id="<?= $row['id'] ?>"
                                                data-nama="<?= esc($row['nama_pengunjung']) ?>"
                                                data-jumlah="<?= esc($row['jumlah_tiket']) ?>"
                                                data-jam="<?= esc($row['jam_kunjungan']) ?>">
                                                <i class="material-symbols-rounded text-lg">edit</i>
                                            </button>
                                            
                                            <!-- Tombol HAPUS -->
                                            <button type="button" class="btn btn-link text-danger p-2 mb-0 btn-delete-trigger"
                                               title="Hapus Data"
                                               data-bs-toggle="tooltip" data-bs-placement="top"
                                               data-href="<?= base_url('admin/tiket/delete/'.$row['id']) ?>">
                                               <i class="material-symbols-rounded text-lg">delete</i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-secondary text-sm py-5 opacity-5">
                                        Belum ada data tiket.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-3">
                        <?= $pager->links('tiket', 'bs5_icon') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH/EDIT ================= -->
<div id="formOverlay" class="overlay-form d-none">
    <div class="form-popup">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white pb-0 border-bottom-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bolder text-dark" id="formTitle">Form Tiket</h5>
                    <button type="button" class="btn btn-link text-dark p-0 mb-0" id="closeForm">
                        <i class="material-symbols-rounded fs-4">close</i>
                    </button>
                </div>
            </div>
            <div class="card-body p-4">
                <form id="tiketForm" method="post" autocomplete="off">
                    <?= csrf_field() ?>
                    <input type="hidden" id="tiketId" name="id">
                    <div class="input-group input-group-outline mb-4">
                        <label class="form-label">Nama Pengunjung</label>
                        <input type="text" id="namaPengunjung" name="nama_pengunjung" class="form-control" required>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="input-group input-group-outline">
                                <label class="form-label">Jml Tiket</label>
                                <input type="number" id="jumlahTiket" name="jumlah_tiket" class="form-control" min="1" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group input-group-outline">
                                <label class="form-label">Jam</label>
                                <input type="time" id="jamKunjungan" name="jam_kunjungan" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <!-- Info Harga -->
                    <div class="bg-light border-radius-lg p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-xs text-secondary">Harga Satuan</span>
                            <span class="text-sm text-dark font-weight-bold">Rp <?= number_format($hargaSatuan, 0, ',', '.') ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-xs text-secondary">Diskon</span>
                            <span class="text-xs font-weight-bold text-success" id="infoDiskon">0%</span>
                        </div>
                        <hr class="horizontal dark my-2"> 
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-sm font-weight-bold text-dark">Total Bayar</span>
                            <h4 class="mb-0 text-primary font-weight-bolder" id="displayTotal">Rp 0</h4>
                            <input type="hidden" id="totalBayar" name="total_bayar">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light mb-0" id="cancelBtn">Batal</button>
                        <button type="submit" class="btn bg-gradient-dark mb-0">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL LIHAT & CETAK STRUK ================= -->
<div class="modal fade" id="modalLihat" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm"> 
    <div class="modal-content border-0 shadow-lg position-relative bg-white">
      
        <!-- 
            AREA CETAK: 
            Diberi ID 'printArea' agar bisa ditarget oleh CSS @media print.
        -->
        <div id="printArea" class="p-3 bg-white text-dark">
            <style>
                /* Style Internal agar tercetak dengan benar */
                #printArea { font-family: 'Courier New', Courier, monospace; color: #000; font-size: 13px; line-height: 1.4; }
                .struk-header { text-align: center; margin-bottom: 15px; }
                .struk-divider { border-top: 1px dashed #000; margin: 10px 0; display: block; width: 100%; }
                .struk-flex { display: flex; justify-content: space-between; }
                .struk-bold { font-weight: bold; }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .struk-item-row { display: flex; justify-content: space-between; margin-bottom: 4px; }
            </style>

            <!-- Header Struk -->
            <div class="struk-header">
                <div style="font-size: 16px; font-weight: bold; text-transform: uppercase;">PEMANDIAN ANANDA</div>
                <div style="font-size: 11px;">Koto Baru Simalanggang, Kec.Payakumbuhm Kab.50 Kota</div>
                <div style="font-size: 11px;">Telp: 0822-7700-9967</div>
            </div>

            <div class="struk-divider"></div>

            <!-- Detail Transaksi -->
            <div class="struk-flex">
                <span>Tgl : <span id="strukTanggal">-</span></span>
                <span id="strukJam">-</span>
            </div>
            <div class="struk-flex">
                <span>No. Tiket:</span>
                <span id="strukId" class="struk-bold">-</span>
            </div>
            <div style="margin-top: 5px;">
                <span>Pengunjung:</span><br>
                <span id="strukNama" class="struk-bold text-uppercase">-</span>
            </div>

            <div class="struk-divider"></div>

            <!-- Item -->
            <div style="margin-bottom: 5px;">TIKET MASUKx</div>
            <div class="struk-item-row">
                <div style="width: 20%;" id="strukQty">0x</div>
                <div style="width: 40%; text-align: right;" id="strukHargaSatuan">0</div>
                <div style="width: 40%; text-align: right;" id="strukSubtotal">0</div>
            </div>

            <div class="struk-divider"></div>

            <!-- Total -->
            <div class="struk-item-row">
                <span>Subtotal:</span>
                <span id="strukTotalKotor">0</span>
            </div>
            <div class="struk-item-row" style="color: black;">
                <span>Diskon <span id="strukPersenDiskon">(0%)</span>:</span>
                <span>- <span id="strukNilaiDiskon">0</span></span>
            </div>
            
            <div class="struk-divider"></div>

            <div class="struk-flex" style="font-size: 15px; font-weight: bold; margin-top: 5px;">
                <span>TOTAL:</span>
                <span id="strukGrandTotal">Rp 0</span>
            </div>
            
            <div class="struk-item-row" style="margin-top: 5px; font-size: 11px;">
                <span>Metode Bayar:</span>
                <span>TUNAI</span>
            </div>

            <div class="struk-divider"></div>

            <!-- Footer -->
            <div class="text-center" style="margin-top: 15px;">
                <div>Terima Kasih</div>
                <div style="font-size: 11px;">Simpan tiket sebagai bukti masuk</div>
                <div style="margin-top: 10px; font-weight: bold; letter-spacing: 3px;">|||||||||||||||</div>
            </div>
        </div>
        <!-- End of Print Area -->

        <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
            <button type="button" class="btn btn-outline-secondary btn-sm mb-0" data-bs-dismiss="modal">Tutup</button>
            <button type="button" class="btn bg-gradient-dark btn-sm mb-0 ms-2" onclick="window.print()">
                <i class="material-symbols-rounded text-sm me-1">print</i> Cetak
            </button>
        </div>
    </div>
  </div>
</div>

<!-- ================= MODAL HAPUS ================= -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-body p-5 text-center">
        <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center">
            <i class="material-symbols-rounded text-danger display-4">delete_forever</i>
        </div>
        <h4 class="font-weight-bolder text-dark mb-2">Hapus Data?</h4>
        <p class="text-secondary mb-4 mx-auto">
            Data tiket yang dihapus tidak dapat dikembalikan.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <button type="button" class="btn btn-lg btn-light mb-0 px-4" data-bs-dismiss="modal">Batal</button>
            <form id="formHapus" action="" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-lg bg-gradient-danger mb-0 px-4">Ya, Hapus</button>
            </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================= STYLE & PRINT CONFIGURATION (FIXED) ================= -->
<!-- ================= STYLE & PRINT CONFIGURATION ================= -->
<style>
/* 1. Style Tampilan Web Normal (Tidak Berubah) */
.overlay-form { position: fixed; top:0; left:0; width:100%; height:100vh; background:rgba(0,0,0,0.5); display:flex; justify-content:center; align-items:center; backdrop-filter: blur(2px); z-index:9999; transition: opacity 0.3s ease; }
.form-popup { width:100%; max-width: 400px; animation: slideUp 0.3s ease-out; }
@keyframes slideUp { from{opacity:0; transform:translateY(30px);} to{opacity:1; transform:translateY(0);} }
.icon-box { width: 80px; height: 80px; background: rgba(244, 67, 53, 0.1); border-radius: 50%; }

/* 2. KONFIGURASI KHUSUS PRINT (FIXED LAYOUT) */
@media print {
    /* Sembunyikan SEMUA elemen website asli */
    body, .modal-backdrop, .modal-footer, .btn, .header, .card {
        visibility: hidden !important;
        height: 0 !important;
        overflow: hidden !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Targetkan HANYA ID #printArea */
    #printArea {
        visibility: visible !important;
        position: fixed !important;
        
        /* -- PENGATURAN POSISI & LEBAR (AGAR TIDAK MEPET) -- */
        top: 20px !important;           /* Jarak dari atas kertas */
        left: 50% !important;           /* Posisikan titik kiri di tengah halaman */
        transform: translateX(-50%) !important; /* Geser balik 50% agar benar-benar tengah */
        
        width: 350px !important;        /* Lebar fix (mirip kertas thermal 80mm) */
        height: auto !important;
        
        /* -- PENGATURAN TAMPILAN DALAM -- */
        background-color: white !important;
        color: black !important;
        padding: 20px !important;       /* Jarak teks ke garis tepi struk */
        border: 2px dashed #333 !important; /* Border putus-putus sekeliling struk */
        border-radius: 5px !important;
        
        z-index: 9999999 !important;
        display: block !important;
        box-shadow: none !important;
    }
    
    /* Pastikan semua teks di dalam struk terlihat */
    #printArea * {
        visibility: visible !important;
        color: black !important;
    }

    /* Atur font khusus print agar lebih tajam */
    #printArea {
        font-family: 'Courier New', Courier, monospace !important;
        font-size: 12px !important;
    }

    /* Reset styling modal bawaan */
    .modal-content {
        border: none !important;
        box-shadow: none !important;
    }
    
    /* Reset Margin Halaman Browser */
    @page { margin: 0; size: auto; }
}
</style>

<!-- ================= JAVASCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", function(){
    const hargaSatuan = <?= $hargaSatuan ?? 0 ?>;
    const diskonRules = <?= json_encode($diskon_rules ?? []) ?>;
    const fmt = new Intl.NumberFormat('id-ID');

    // Init Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // --- LOGIKA FORM INPUT ---
    const overlay = document.getElementById("formOverlay");
    const form = document.getElementById("tiketForm");
    const inputs = {
        id: document.getElementById("tiketId"),
        nama: document.getElementById("namaPengunjung"),
        jumlah: document.getElementById("jumlahTiket"),
        jam: document.getElementById("jamKunjungan"),
        total: document.getElementById("totalBayar"),
        displayTotal: document.getElementById("displayTotal"),
        infoDiskon: document.getElementById("infoDiskon")
    };

    function calculateTotal() {
        let qty = parseInt(inputs.jumlah.value) || 0;
        if(qty < 1) {
            inputs.displayTotal.innerText = "Rp 0";
            inputs.total.value = 0;
            inputs.infoDiskon.innerText = "0%";
            return;
        }
        let maxDiscount = 0;
        if(Array.isArray(diskonRules)){
            diskonRules.forEach(rule => {
                if (qty >= parseInt(rule.jumlah_orang)) {
                    let perc = parseFloat(rule.persentase);
                    if(perc > maxDiscount) maxDiscount = perc;
                }
            });
        }
        let subtotal = qty * hargaSatuan;
        let discountAmount = subtotal * (maxDiscount / 100);
        let totalFinal = subtotal - discountAmount;

        if(maxDiscount > 0){
            inputs.infoDiskon.innerHTML = `<span class="text-success fw-bold">${maxDiscount}%</span>`;
        } else {
            inputs.infoDiskon.innerText = "0%";
        }
        inputs.displayTotal.innerText = "Rp " + fmt.format(totalFinal);
        inputs.total.value = totalFinal;
    }

    function openForm(isEdit=false, data=null){
        overlay.classList.remove("d-none");
        form.reset();
        document.querySelectorAll('.input-group-outline').forEach(el => el.classList.remove('is-filled', 'is-focused'));
        
        if(isEdit){
            document.getElementById("formTitle").innerText = "Edit Tiket";
            form.action = `<?= base_url('admin/tiket/update/') ?>${data.id}`;
            inputs.id.value = data.id;
            inputs.nama.value = data.nama;
            inputs.jumlah.value = data.jumlah;
            inputs.jam.value = data.jam;
            calculateTotal(); 
        } else {
            document.getElementById("formTitle").innerText = "Tiket Baru";
            form.action = '<?= base_url('admin/tiket/store') ?>';
            inputs.displayTotal.innerText = "Rp 0";
            inputs.infoDiskon.innerText = "0%";
            const now = new Date();
            inputs.jam.value = now.getHours().toString().padStart(2,0) + ":" + now.getMinutes().toString().padStart(2,0);
        }
        setTimeout(() => { 
            if(inputs.nama.value) inputs.nama.closest('.input-group-outline').classList.add('is-filled');
            if(inputs.jumlah.value) inputs.jumlah.closest('.input-group-outline').classList.add('is-filled');
            if(inputs.jam.value) inputs.jam.closest('.input-group-outline').classList.add('is-filled');
        }, 50);
    }
    
    if(inputs.jumlah) inputs.jumlah.addEventListener("input", calculateTotal);
    document.getElementById("btnTambahTiket").addEventListener("click", () => openForm(false));
    document.getElementById("closeForm").addEventListener("click", () => overlay.classList.add("d-none"));
    document.getElementById("cancelBtn").addEventListener("click", () => overlay.classList.add("d-none"));

    // --- LOGIKA KLIK TOMBOL TABEL ---
    const modalLihatEl = document.getElementById('modalLihat');
    const modalLihat = new bootstrap.Modal(modalLihatEl);
    const modalHapusEl = document.getElementById('modalHapus');
    const modalHapus = new bootstrap.Modal(modalHapusEl);
    const formHapus = document.getElementById('formHapus');

    document.querySelector("#tiketTable").addEventListener("click", function(e){
        
        // LIHAT (ICON MATA)
        const viewBtn = e.target.closest(".btn-view-trigger");
        if(viewBtn){
            const d = viewBtn.dataset;
            document.getElementById('strukTanggal').innerText = d.tanggal;
            document.getElementById('strukJam').innerText = d.jam;
            document.getElementById('strukId').innerText = "#" + d.id;
            document.getElementById('strukNama').innerText = d.nama;
            document.getElementById('strukQty').innerText = d.jumlah + "x";
            document.getElementById('strukHargaSatuan').innerText = fmt.format(d.hargasatuan);
            document.getElementById('strukSubtotal').innerText = fmt.format(d.subtotal);
            document.getElementById('strukTotalKotor').innerText = fmt.format(d.subtotal);
            document.getElementById('strukPersenDiskon').innerText = "(" + d.persendiskon + "%)";
            document.getElementById('strukNilaiDiskon').innerText = fmt.format(d.nilaidiskon);
            document.getElementById('strukGrandTotal').innerText = "Rp " + fmt.format(d.total);
            modalLihat.show();
        }

        // EDIT (ICON PENSIL)
        const editBtn = e.target.closest(".btn-edit-trigger");
        if(editBtn){
            openForm(true, {
                id: editBtn.dataset.id,
                nama: editBtn.dataset.nama,
                jumlah: editBtn.dataset.jumlah,
                jam: editBtn.dataset.jam
            });
        }

        // HAPUS (ICON SAMPAH)
        const delBtn = e.target.closest(".btn-delete-trigger");
        if(delBtn){
            e.preventDefault();
            formHapus.action = delBtn.dataset.href;
            modalHapus.show();
        }
    });

    document.querySelectorAll('.input-group-outline .form-control').forEach(input => {
        input.addEventListener('focus', () => input.closest('.input-group-outline').classList.add('is-focused'));
        input.addEventListener('blur', () => input.closest('.input-group-outline').classList.remove('is-focused'));
    });
});
</script>

<?= $this->endSection() ?>