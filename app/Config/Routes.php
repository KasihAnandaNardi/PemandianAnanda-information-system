<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
 * --------------------------------------------------------------------
 * CUSTOM AUTHENTICATION ROUTES
 * --------------------------------------------------------------------
 */

// Rute default '/' akan langsung mengarah ke halaman login
// Ini akan menggantikan $routes->get('/', 'Home::index');
$routes->get('/', 'AuthController::login'); // <--- PERUBAHAN ADA DI SINI

// Rute untuk menampilkan form login (GET) dan memproses login (POST)
$routes->get('login', 'AuthController::login');
$routes->post('auth/processLogin', 'AuthController::processLogin');
$routes->get('logout', 'AuthController::logout');

// Grup Rute yang dilindungi oleh AuthFilter untuk admin
// Semua rute di bawah 'admin/' akan melewati 'authFilter'
$routes->group('admin', ['filter' => 'authFilter'], function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');

    // Tiket CRUD
    $routes->get('tiket', 'TiketController::index');
    $routes->get('tiket/create', 'TiketController::create');
    $routes->post('tiket/store', 'TiketController::store');
    $routes->get('tiket/edit/(:num)', 'TiketController::edit/$1');
    $routes->post('tiket/update/(:num)', 'TiketController::update/$1');
     $routes->delete('tiket/delete/(:num)', 'TiketController::delete/$1');

    $routes->get('diskon', 'DiskonController::index');
    $routes->post('diskon/store', 'DiskonController::store');
    $routes->post('diskon/update/(:num)', 'DiskonController::update/$1');
    $routes->get('diskon/delete/(:num)', 'DiskonController::delete/$1');

    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/export-pdf', 'LaporanController::exportPdf');
});


// Baris ini sudah tidak diperlukan karena sudah digantikan di atas
// $routes->get('/', 'Home::index');