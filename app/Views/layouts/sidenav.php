<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-white my-2" id="sidenav-main">
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
    <a class="navbar-brand px-4 py-3 m-0" href="<?= base_url('admin/dashboard') ?>">
      <img src="<?= base_url('assets/img/logo-ct-dark.png') ?>" class="navbar-brand-img" width="26" height="26" alt="main_logo">
      <span class="ms-1 text-sm text-dark">Dashboard SIPA</span>
    </a>
  </div>
  <hr class="horizontal dark mt-0 mb-2">
  <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin' || uri_string() == 'admin/dashboard') ? 'active bg-gradient-dark text-white' : 'text-dark' ?>" href="<?= base_url('admin/dashboard') ?>">
          <!-- Menggunakan ikon material-symbols-rounded -->
          <i class="material-symbols-rounded opacity-5">dashboard</i>
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <?php
        // Menentukan apakah URI saat ini terkait dengan 'admin/tiket'
        $isTiketActive = (uri_string() == 'admin/tiket' || strpos(uri_string(), 'admin/tiket/') === 0);
        ?>
        <a class="nav-link <?= $isTiketActive ? 'active bg-gradient-dark text-white' : 'text-dark' ?>" href="<?= base_url('admin/tiket') ?>">
          <!-- Menggunakan ikon material-symbols-rounded -->
          <i class="material-symbols-rounded opacity-5">confirmation_number</i>
          <span class="nav-link-text ms-1">Tiket Masuk</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin/diskon') ? 'active bg-gradient-dark text-white' : 'text-dark' ?>" href="<?= base_url('admin/diskon') ?>">
          <!-- Menggunakan ikon material-symbols-rounded -->
          <i class="material-symbols-rounded opacity-5">sell</i>
          <span class="nav-link-text ms-1">Diskon</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= (uri_string() == 'admin/laporan') ? 'active bg-gradient-dark text-white' : 'text-dark' ?>" href="<?= base_url('admin/laporan') ?>">
          <!-- Menggunakan ikon material-symbols-rounded -->
          <i class="material-symbols-rounded opacity-5">bar_chart</i>
          <span class="nav-link-text ms-1">Laporan</span>
        </a>
      </li>
      <!-- Contoh item tambahan yang bisa Anda sesuaikan atau hapus -->
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Account pages</h6>
      </li>

      <li class="nav-item">
        <a class="nav-link text-dark" href="<?= base_url('logout') ?>">
          <i class="material-symbols-rounded opacity-5">logout</i>
          <span class="nav-link-text ms-1">Logout</span>
        </a>
      </li>
    </ul>
  </div>
</aside>