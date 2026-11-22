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

// Rute otomatis untuk membaca foto dari aplikasi Native maupun CI4
$routes->get('assets/bukti/(:any)', function($filename) {
    // 1. Cek dulu folder CI4 sendiri
    $pathCI4 = FCPATH . 'assets/bukti/' . $filename;
    if (file_exists($pathCI4)) {
        header("Content-Type: " . mime_content_type($pathCI4));
        readfile($pathCI4);
        exit;
    }

    // 2. Mundur satu folder
    $pathNative = ROOTPATH . '../toko_kue/assets/bukti/' . $filename;
    
    if (file_exists($pathNative)) {
        header("Content-Type: " . mime_content_type($pathNative));
        readfile($pathNative);
        exit;
    }

    throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
});
