<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="<?= base_url('assets/img/apple-icon.png') ?>">
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
    <title>
        Material Dashboard 3 by Pemandian Ananda
    </title>
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <!-- Nucleo Icons -->
    <link href="<?= base_url('assets/css/nucleo-icons.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/css/nucleo-svg.css') ?>" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- CSS Files -->
    <link id="pagestyle" href="<?= base_url('assets/css/material-dashboard.css?v=3.2.0') ?>" rel="stylesheet" />
    

    <!-- Custom styles if needed -->
    <style>
        /* This is important for preventing content from going under the fixed sidebar */
        .main-content {
            margin-left: 270px; /* Adjust this value based on your sidenav width + desired spacing */
            transition: margin-left .3s ease;
        }

        /* Adjust for collapsed sidenav if your template supports it */
        .g-sidenav-hidden .main-content {
            margin-left: 0; /* Or a smaller value for a mini-sidenav */
        }

        /* Ensure navbar also respects sidebar */
        .navbar-main {
            margin-left: 270px; /* Same as main-content */
            transition: margin-left .3s ease;
        }
        .g-sidenav-hidden .navbar-main {
            margin-left: 0; /* Or a smaller value */
        }
    </style>
</head>

<body class="g-sidenav-show bg-gray-100">
    <!-- Sidebar -->
    <?= $this->include('layouts/sidenav') ?>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <!-- Navbar -->
        <?= $this->include('layouts/navbar') ?>

        <div style="min-height: calc(100vh - 100px); padding: 20px;">
            <!-- Content will be rendered here from the specific view -->
            <?= $this->renderSection('content') ?>
        </div>

        <!-- Footer -->
        <?= $this->include('layouts/footer') ?>
    </main>

    <!-- Fixed Plugin (if needed) -->
    <?php /* <?= $this->include('layouts/fixed_plugin') ?> */ ?>

    <!--   Core JS Files   -->
    <script src="<?= base_url('assets/js/core/popper.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/core/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/plugins/perfect-scrollbar.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/plugins/smooth-scrollbar.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/plugins/chartjs.min.js') ?>"></script>

    <!-- Script khusus untuk Material Dashboard -->
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }

        // Script to toggle the sidenav (if not already handled by material-dashboard.js)
        document.addEventListener('DOMContentLoaded', function() {
            var iconNavbarSidenav = document.getElementById('iconNavbarSidenav');
            if (iconNavbarSidenav) {
                iconNavbarSidenav.addEventListener('click', function() {
                    document.body.classList.toggle('g-sidenav-pinned');
                    document.body.classList.toggle('g-sidenav-hidden');
                });
            }
        });
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="<?= base_url('assets/js/material-dashboard.min.js?v=3.2.0') ?>"></script>
    

    <!-- Section for custom page-specific JS (e.g., ChartJS initialization) -->
    <?= $this->renderSection('scripts') ?>
</body>

</html>