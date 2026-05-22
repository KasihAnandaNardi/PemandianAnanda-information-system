<?php
// Make sure to include these 'use' statements if your environment allows them directly in view files.
// If not, you'll need to use the fully qualified namespace for Transaksi and Time.
use App\Models\Transaksi;
use CodeIgniter\I18n\Time; // For using Time in the cell if needed

$session    = session();
$isLoggedIn = $session->get('isLoggedIn');
$username   = $session->get('username');
$name = $session->get('name') ?? $name ?? 'Admin';


$uri = service('uri');
$segment1 = $uri->getSegment(1); // admin / karyawan
$segment2 = $uri->getSegment(2); // dashboard / produk / index dll

// Mapping halaman SESUAI DENGAN SIDENAV YANG ANDA BERIKAN
$menuTitles = [
    'admin/dashboard' => 'Dashboard',
    'admin/tiket'     => 'Tiket Masuk',
    'admin/diskon'    => 'Diskon',
    'admin/laporan'   => 'Laporan',
    // Jika ada halaman lain di sidebar (misal untuk karyawan atau profil), tambahkan di sini
    'profile'         => 'Profil Pengguna', // Assuming 'profile' route for user profile
    'login'           => 'Login', // Assuming 'login' route
    'logout'          => 'Logout', // Assuming 'logout' route
];

// Buat key dari segment URL
$currentKey = $segment1 . '/' . $segment2;

// Jika segment 2 kosong (misal hanya '/admin'), asumsikan itu dashboard
if (empty($segment2) && $segment1 === 'admin') {
    $currentKey = 'admin/dashboard';
}

// Ambil judul sesuai sidebar, default 'Dashboard' jika tidak ditemukan
$pageTitle = $menuTitles[$currentKey] ?? 'Dashboard';


?>

<nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-1 px-3">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="<?= base_url('admin/dashboard') ?>">Halaman</a></li>
                <!-- Breadcrumb item for the current page, updated by JS on sidenav click -->
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page" id="breadcrumbCurrentPage"><?= esc($pageTitle) ?></li>
            </ol>
            <!-- Page title displayed below the breadcrumb, updated by JS on sidenav click -->
            <h6 class="font-weight-bolder mb-0" id="navbarTitle"><?= esc($pageTitle) ?></h6>
        </nav>

        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <div class="input-group input-group-outline">
                    <label class="form-label">Cari di sini...</label>
                    <input type="text" class="form-control">
                </div>
            </div>
            <ul class="navbar-nav d-flex align-items-center justify-content-end">
                <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </li>

                <!-- User Profile/Account Section -->
                <li class="nav-item d-flex align-items-center">
                    <?php if ($isLoggedIn): ?>
                        <!-- MODIFIED: Added d-flex and align-items-center to the <a> tag for alignment -->
                        <a href="<?= base_url('profile') ?>" class="nav-link text-body font-weight-bold px-0 d-flex align-items-center">
                            <i class="material-symbols-rounded me-sm-1">account_circle</i>
                            <span class="d-sm-inline d-none"><?= esc($name) ?></span>
                        </a>
                    <?php else: ?>
                        <!-- MODIFIED: Added d-flex and align-items-center to the <a> tag for alignment -->
                        <a href="<?= base_url('login') ?>" class="nav-link text-body font-weight-bold px-0 d-flex align-items-center">
                            <i class="material-symbols-rounded me-sm-1">account_circle</i>
                            <span class="d-sm-inline d-none">Sign In</span>
                        </a>
                    <?php endif; ?>
                </li>


            </ul>
        </div>
    </div>
</nav>