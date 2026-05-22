<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid mt-4 position-relative">
    
    <!-- 1. Flash Message Area -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success text-white alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="material-symbols-rounded me-2">check_circle</i>
                <span class="text-sm"><strong>Berhasil!</strong> <?= session()->getFlashdata('success') ?></span>
            </div>
            <button type="button" class="btn-close text-white opacity-10" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger text-white alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="material-symbols-rounded me-2">error</i>
                <span class="text-sm"><strong>Gagal!</strong> <?= session()->getFlashdata('error') ?></span>
            </div>
            <button type="button" class="btn-close text-white opacity-10" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- 2. Main Content Card -->
    <div class="row">
        <div class="col-12">
            <div class="card my-4" id="contentArea">
                
                <!-- Card Header -->
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-4">
                        <h6 class="text-white text-capitalize mb-0">
                            <i class="material-symbols-rounded me-2 top-0">verified</i> 
                            Manajemen Diskon
                        </h6>
                        <!-- Tombol Tambah -->
                        <button id="btnTambahDiskon" class="btn btn-sm btn-outline-white mb-0">
                            <i class="material-symbols-rounded me-2 text-sm">add</i> Buat Diskon Baru
                        </button>
                    </div>
                </div>

                <div class="card-body px-4 pb-2">
                    <!-- Search Bar -->
                    <div class="row mb-4 mt-2 align-items-center">
                        <div class="col-md-4 ms-auto">
                            <div class="input-group input-group-outline">
                                <label class="form-label">Cari diskon...</label>
                                <input type="text" id="searchDiskon" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive p-0 border-radius-lg border">
                        <table id="diskonTable" class="table align-items-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Nama Diskon</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Min. Orang</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Potongan (%)</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Periode</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($diskon)) : ?>
                                    <?php foreach ($diskon as $row) : ?>
                                        <tr>
                                            <!-- Kolom Nama -->
                                            <td class="ps-3">
                                                <div class="d-flex flex-column">
                                                    <h6 class="mb-0 text-sm text-dark"><?= esc($row['nama_diskon']) ?></h6>
                                                    <span class="text-xs text-secondary">ID: #<?= esc($row['id']) ?></span>
                                                </div>
                                            </td>
                                            <!-- Kolom Jumlah -->
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">
                                                    <i class="material-symbols-rounded text-xs me-1 align-middle">group</i><?= esc($row['jumlah_orang']) ?>
                                                </span>
                                            </td>
                                            <!-- Kolom Persentase -->
                                            <td class="align-middle text-center">
                                                <span class="badge badge-sm bg-gradient-success"><?= esc($row['persentase']) ?>% OFF</span>
                                            </td>
                                            <!-- Kolom Periode -->
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-normal px-2 py-1 rounded bg-light border">
                                                    <?= esc($row['periode_aktif']) ?>
                                                </span>
                                            </td>
                                            <!-- Kolom Aksi -->
                                            <td class="align-middle text-center">
                                                <!-- Tombol Edit -->
                                                <button class="btn btn-link text-dark mb-0 px-2 py-1 edit-btn"
                                                   title="Edit"
                                                   data-id="<?= esc($row['id']) ?>"
                                                   data-nama="<?= esc($row['nama_diskon']) ?>"
                                                   data-jumlah="<?= esc($row['jumlah_orang']) ?>"
                                                   data-persentase="<?= esc($row['persentase']) ?>"
                                                   data-periode="<?= esc($row['periode_aktif']) ?>">
                                                   <i class="material-symbols-rounded text-sm">edit</i>
                                                </button>
                                                
                                                <!-- Tombol Hapus (Pemicu Modal) -->
                                                <button type="button" 
                                                   class="btn btn-link text-danger mb-0 px-2 py-1 btn-delete-trigger"
                                                   title="Hapus"
                                                   data-href="<?= base_url('admin/diskon/delete/' . $row['id']) ?>">
                                                   <i class="material-symbols-rounded text-sm">delete</i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary text-sm py-5 opacity-5">
                                            <i class="material-symbols-rounded fs-1 d-block mb-2">folder_off</i>
                                            Belum ada data diskon tersedia.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Form Overlay (Tambah/Edit) -->
<div id="formOverlay" class="overlay-form d-none">
    <div class="form-popup">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white p-4 pb-0 border-bottom-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bolder text-dark" id="formTitle">Form Diskon</h5>
                    <button type="button" class="btn-close text-dark" id="closeForm" aria-label="Close">
                        <i class="material-symbols-rounded">close</i>
                    </button>
                </div>
                <p class="text-sm mb-0 text-secondary">Isi detail aturan diskon di bawah ini.</p>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('admin/diskon/store') ?>" method="post" id="diskonForm">
                    <?= csrf_field() ?>

                    <div class="mb-4 input-group input-group-outline">
                        <label class="form-label">Nama Diskon</label>
                        <input type="text" name="nama_diskon" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4 input-group input-group-outline">
                                <label class="form-label">Min. Orang</label>
                                <input type="number" name="jumlah_orang" min="1" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4 input-group input-group-outline">
                                <label class="form-label">Persentase (%)</label>
                                <input type="number" name="persentase" min="1" max="100" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 input-group input-group-outline">
                        <label class="form-label">Periode Aktif (Text/Date)</label>
                        <input type="text" name="periode_aktif" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-end mt-2">
                        <button type="button" class="btn btn-light mb-0 me-2" id="cancelBtn">Batal</button>
                        <button type="submit" class="btn bg-gradient-dark mb-0">
                            <i class="material-symbols-rounded text-sm me-1">save</i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 4. Modal Konfirmasi Hapus (NEW & BEAUTIFIED) -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem;">
      <div class="modal-body p-5 text-center">
        
        <!-- Icon dengan Circle Background & Animasi Pulse -->
        <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center">
            <i class="material-symbols-rounded text-danger display-4">delete_forever</i>
        </div>

        <!-- Typography -->
        <h4 class="font-weight-bolder text-dark mb-2">Hapus Diskon?</h4>
        <p class="text-secondary mb-4 mx-auto" style="max-width: 80%;">
            Data yang dihapus <strong>tidak dapat dikembalikan</strong>. Apakah Anda yakin ingin melanjutkan proses ini?
        </p>
        
        <!-- Action Buttons -->
        <div class="d-flex justify-content-center gap-3">
            <button type="button" class="btn btn-lg btn-light mb-0 px-4" data-bs-dismiss="modal">
                Batal
            </button>
            <a href="#" id="btnConfirmDelete" class="btn btn-lg bg-gradient-danger mb-0 px-4 shadow-danger">
                Ya, Hapus
            </a>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- ===================== STYLE ===================== -->
<style>
/* --- 1. Overlay Form Styles --- */
.overlay-form {
    position: fixed; top: 0; left: 0; width: 100%; height: 100vh;
    background: rgba(0, 0, 0, 0.4); 
    backdrop-filter: blur(4px);
    z-index: 1050;
    display: flex; justify-content: center; align-items: center;
    transition: all 0.3s ease;
}
.form-popup {
    width: 100%; max-width: 450px;
    animation: slideUp 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

/* --- 2. Modal Hapus Styles (Beautified) --- */
.icon-box {
    width: 80px; height: 80px;
    background: rgba(244, 67, 53, 0.1); /* Merah transparan lembut */
    border-radius: 50%;
    animation: pulse-red 2s infinite;
}
.icon-box .material-symbols-rounded {
    font-size: 40px !important;
}
@keyframes pulse-red {
    0% { box-shadow: 0 0 0 0 rgba(244, 67, 53, 0.4); }
    70% { box-shadow: 0 0 0 15px rgba(244, 67, 53, 0); }
    100% { box-shadow: 0 0 0 0 rgba(244, 67, 53, 0); }
}
#btnConfirmDelete:hover {
    transform: translateY(-1px);
    box-shadow: 0 7px 14px rgba(244, 67, 53, 0.4) !important;
}

/* --- 3. Table & General Fixes --- */
.table thead th { border-bottom: 1px solid #e9ecef; padding-top: 1rem; padding-bottom: 1rem; }
.table tbody td { border-bottom: 1px solid #f0f2f5; }
.table tr:last-child td { border-bottom: 0; }

/* Material Input Fixes */
.input-group-outline.is-filled .form-label,
.input-group-outline.is-focused .form-label {
    top: -0.6rem !important;
    color: #344767;
    background: #fff;
    padding: 0 5px;
    margin-left: -4px;
}
</style>

<!-- ===================== SCRIPT ===================== -->
<script>
document.addEventListener("DOMContentLoaded", function(){
    // --- Elements & Variables ---
    const formOverlay = document.getElementById("formOverlay");
    const closeFormBtn = document.getElementById("closeForm");
    const cancelBtn = document.getElementById("cancelBtn");
    const btnTambahDiskon = document.getElementById("btnTambahDiskon");
    const diskonForm = document.getElementById("diskonForm"); 
    const formTitle = document.getElementById("formTitle");
    const searchInput = document.getElementById("searchDiskon");
    const tableBody = document.getElementById("diskonTable").getElementsByTagName("tbody")[0];

    // Bootstrap Modal Instance untuk Delete
    const deleteModalEl = document.getElementById('modalHapus');
    const deleteModal = new bootstrap.Modal(deleteModalEl); 
    const btnConfirmDelete = document.getElementById('btnConfirmDelete');

    // --- Helper: Update State Input Material Dashboard ---
    function updateInputState(input) {
        const parent = input.closest('.input-group-outline');
        if (!parent) return;
        if (input.value.trim() !== '') {
            parent.classList.add('is-filled');
        } else {
            parent.classList.remove('is-filled');
        }
    }
    
    // Inisialisasi Event Listener untuk Input Material
    document.querySelectorAll('.input-group-outline .form-control').forEach(input => {
        updateInputState(input);
        input.addEventListener('focus', () => input.closest('.input-group-outline').classList.add('is-focused'));
        input.addEventListener('blur', () => {
            input.closest('.input-group-outline').classList.remove('is-focused');
            updateInputState(input);
        });
        input.addEventListener('change', () => updateInputState(input));
    });

    // --- Logic: Form Overlay (Tambah/Edit) ---
    function openForm(isEdit = false, data = null){
        formOverlay.classList.remove("d-none");
        diskonForm.reset();
        
        // Reset class 'is-filled' agar label tidak tumpang tindih
        document.querySelectorAll('.input-group-outline').forEach(el => el.classList.remove('is-filled', 'is-focused'));

        if(isEdit){
            formTitle.innerText = 'Edit Diskon';
            diskonForm.action = `<?= base_url('admin/diskon/update/') ?>${data.id}`;
            
            // Isi Data ke Input
            diskonForm.querySelector("[name='nama_diskon']").value = data.nama;
            diskonForm.querySelector("[name='jumlah_orang']").value = data.jumlah;
            diskonForm.querySelector("[name='persentase']").value = data.persentase;
            diskonForm.querySelector("[name='periode_aktif']").value = data.periode;
        } else {
            formTitle.innerText = 'Tambah Diskon Baru';
            diskonForm.action = '<?= base_url('admin/diskon/store') ?>';
        }

        // Trigger updateInputState agar label naik ke atas jika ada isinya
        setTimeout(() => {
            document.querySelectorAll('#diskonForm .form-control').forEach(updateInputState);
        }, 50);
    }

    function closeForm() {
        formOverlay.classList.add("d-none");
    }

    // Event Listener Form Overlay
    btnTambahDiskon.addEventListener("click", () => openForm(false));
    closeFormBtn.addEventListener("click", closeForm);
    cancelBtn.addEventListener("click", closeForm);
    formOverlay.addEventListener("click", (e) => {
        if (e.target === formOverlay) closeForm();
    });

    // --- Logic: Event Delegation Tabel (Edit & Hapus) ---
    document.querySelector('#diskonTable').addEventListener("click", function(e){
        // 1. Handle Klik Tombol Edit
        const editBtn = e.target.closest(".edit-btn");
        if(editBtn){
            openForm(true,{
                id: editBtn.dataset.id,
                nama: editBtn.dataset.nama,
                jumlah: editBtn.dataset.jumlah,
                persentase: editBtn.dataset.persentase,
                periode: editBtn.dataset.periode
            });
        }

        // 2. Handle Klik Tombol Hapus (Trigger Modal)
        const delBtn = e.target.closest(".btn-delete-trigger");
        if(delBtn){
            e.preventDefault(); // Mencegah reload
            const deleteUrl = delBtn.dataset.href;
            btnConfirmDelete.href = deleteUrl; // Set link di tombol "Ya, Hapus"
            deleteModal.show(); // Tampilkan modal
        }
    });

    // --- Logic: Search Filter ---
    searchInput.addEventListener("keyup", function() {
        const filter = this.value.toLowerCase();
        const rows = tableBody.getElementsByTagName("tr");

        for (let i = 0; i < rows.length; i++) {
            if(rows[i].getElementsByTagName('td').length < 2) continue; // Skip baris pesan kosong
            
            let cells = rows[i].getElementsByTagName("td");
            let match = false;
            
            // Cek di kolom 0 (Nama), 1 (Jumlah), 2 (Persen), 3 (Periode)
            [0, 1, 2, 3].forEach(index => {
                let cell = cells[index];
                if(cell) {
                    let text = cell.textContent || cell.innerText;
                    // Simpan HTML asli untuk jaga-jaga (jika ingin highlight)
                    if (!cell.dataset.original) cell.dataset.original = cell.innerHTML;
                    
                    if (text.toLowerCase().indexOf(filter) > -1) {
                        match = true;
                    }
                }
            });

            rows[i].style.display = match ? "" : "none";
        }
    });
});
</script>

<?= $this->endSection() ?>