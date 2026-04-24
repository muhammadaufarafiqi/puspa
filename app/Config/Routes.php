<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Auth::login');

// Auth
$routes->get('/login',            'Auth::login');
$routes->post('/login/proses',    'Auth::prosesLogin');
$routes->get('/register',         'Auth::register');
$routes->post('/register/proses', 'Auth::prosesRegister');
$routes->get('/logout',           'Auth::logout');

// Admin
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('/',                            'Admin::index');
    $routes->get('buku/tambah',                  'Admin::tambahBuku');
    $routes->post('buku/simpan',                 'Admin::simpanBuku');
    $routes->get('buku/edit/(:num)',             'Admin::editBuku/$1');
    $routes->post('buku/update/(:num)',          'Admin::updateBuku/$1');
    $routes->get('buku/hapus/(:num)',            'Admin::hapusBuku/$1');
    $routes->get('anggota',                      'Admin::anggota');
    $routes->get('anggota/tambah',               'Admin::tambahAnggota');
    $routes->post('anggota/simpan',              'Admin::simpanAnggota');
    $routes->get('anggota/edit/(:num)',          'Admin::editAnggota/$1');
    $routes->post('anggota/update/(:num)',       'Admin::updateAnggota/$1');
    $routes->get('anggota/hapus/(:num)',         'Admin::hapusAnggota/$1');
    $routes->get('peminjaman',                   'Admin::peminjaman');
    $routes->get('peminjaman/approve/(:num)',    'Admin::approvePinjam/$1');
    $routes->get('peminjaman/tolak/(:num)',      'Admin::tolakPinjam/$1');
    $routes->get('peminjaman/kembalikan/(:num)', 'Admin::kembalikan/$1');
    $routes->get('peminjaman/detail/(:num)',     'Admin::detailPeminjaman/$1');
});

// Member
$routes->group('member', ['filter' => 'auth:anggota'], function($routes) {
    $routes->get('/',              'Member::index');
    $routes->get('katalog',        'Member::katalog');
    $routes->get('pinjam/(:num)',  'Member::formPinjam/$1');
    $routes->post('pinjam/simpan', 'Member::simpanPinjam');
});
$routes->get('member/peminjaman', 'Member::peminjaman');
$routes->get('member/notifikasi', 'Member::notifikasi');
$routes->get('member/profil', 'Member::profil');
$routes->post('member/profil/update', 'Member::updateProfil');