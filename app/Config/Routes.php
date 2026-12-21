<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Autentikasi (WF-01)
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->post('/register', 'AuthController::register');
$routes->get('/logout', 'AuthController::logout');

// Area Admin / Owner (WF-02, WF-03, WF-04, WF-05)
$routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/dashboard', 'DashboardController::index');
    $routes->get('/profil', 'DashboardController::profil');

    // CRUD Daftar Produk & Manajemen Stok (WF-03)
    $routes->get('/produk', 'ProdukController::index');
    $routes->get('/produk/tambah', 'ProdukController::create');
    $routes->post('/produk/simpan', 'ProdukController::store');
    $routes->get('/produk/edit/(:num)', 'ProdukController::edit/$1');
    $routes->post('/produk/update/(:num)', 'ProdukController::update/$1');
    $routes->get('/produk/hapus/(:num)', 'ProdukController::delete/$1');

    // CRUD Kategori Menu (WF-03)
    $routes->get('/kategori', 'KategoriController::index');
    $routes->post('/kategori/simpan', 'KategoriController::store');
    $routes->post('/kategori/update/(:num)', 'KategoriController::update/$1');
    $routes->get('/kategori/hapus/(:num)', 'KategoriController::delete/$1');

    // CRUD Akun Pengguna (WF-04)
    $routes->get('/users', 'UserController::index');
    $routes->post('/users/simpan', 'UserController::store');
    $routes->post('/users/update/(:num)', 'UserController::update/$1');
    $routes->get('/users/hapus/(:num)', 'UserController::delete/$1');

    // Laporan Penjualan (WF-05)
    $routes->get('/laporan', 'LaporanController::index');
});

// Area Transaksi Kasir & Struk (WF-06 & WF-07)
$routes->group('', ['filter' => 'auth:admin,kasir'], static function ($routes) {
    $routes->get('/kasir', 'TransaksiController::index');
    $routes->post('/kasir/simpan', 'TransaksiController::store');
    $routes->get('/kasir/struk/(:segment)', 'TransaksiController::struk/$1');
});