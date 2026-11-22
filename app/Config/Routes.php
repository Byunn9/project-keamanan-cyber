<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');

$routes->post('logout', 'Auth::logout');

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::register');

$routes->get('katalog', 'Katalog::index');

$routes->get('detail_produk/(:num)', 'Katalog::detail/$1');

$routes->get('proses_cek_pesan/(:num)', 'Pesanan::prosesCekPesan/$1');

$routes->get('pesan/(:num)', 'Pesanan::formPesan/$1');
$routes->post('pesan/(:num)', 'Pesanan::formPesan/$1');

$routes->get('tracking', 'Pesanan::tracking');
$routes->post('tracking', 'Pesanan::tracking');

$routes->get('admin/dashboard', 'Admin::index');

$routes->get('admin/katalog', 'Admin::katalog');
$routes->post('admin/katalog/tambah', 'Admin::katalogTambah');
$routes->post('admin/katalog/update', 'Admin::katalogUpdate');
$routes->post('admin/katalog/hapus/(:num)', 'Admin::katalogHapus/$1');

$routes->get('admin/pesanan', 'Admin::pesanan');
$routes->post('admin/pesanan/beriharga', 'Admin::pesananBeriHarga');
$routes->post('admin/pesanan/status', 'Admin::pesananUpdateStatus');

$routes->get('admin/slot', 'Admin::slot');
$routes->post('admin/slot/simpan', 'Admin::slotSimpan');
$routes->post('admin/slot/hapus/(:num)', 'Admin::slotHapus/$1');

// Bukti pembayaran hanya dapat dilihat admin; objek disimpan di bucket privat.
$routes->get('assets/bukti/(:segment)', 'Admin::lihatBukti/$1');
