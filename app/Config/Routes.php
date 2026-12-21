<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================================================
// SEGMEN 1 : TAMU (tanpa login)
// =====================================================
$routes->get('/', 'Home::index');
$routes->get('game', 'Home::game');
$routes->get('game/(:num)', 'Home::detailGame/$1');
$routes->get('galeri', 'Galeri::index');
$routes->get('artikel', 'Artikel::index');
$routes->get('artikel/(:num)', 'Artikel::detail/$1');
$routes->get('pemain/(:num)', 'Profil::publik/$1');

$routes->get('kontak', 'Kontak::index');
$routes->post('kontak/kirim', 'Kontak::kirim');
$routes->get('komunitas', 'Komunitas::index');

$routes->get('register', 'Auth::register');
$routes->post('register/simpan', 'Auth::simpanRegister');
$routes->get('login', 'Auth::login');
$routes->post('login/proses', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');
$routes->get('lupa-password', 'Auth::lupaPassword');
$routes->post('lupa-password/kirim', 'Auth::kirimResetPassword');
$routes->get('reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('reset-password/(:segment)', 'Auth::prosesResetPassword/$1');

// =====================================================
// SEGMEN 2 : USER LOGIN (filter: auth)
// URL berawalan /user, controller di app/Controllers/User/
// =====================================================
$routes->group('user', ['filter' => 'auth', 'namespace' => 'App\Controllers\User'], static function ($routes) {

    $routes->get('dashboard', 'Dashboard::index');

    // Edit profil & tautan platform game / medsos
    $routes->get('profil', 'Profil::edit');
    $routes->post('profil/update', 'Profil::update');
    $routes->post('profil/link/simpan', 'Profil::simpanLink');
    $routes->post('profil/link/hapus/(:num)', 'Profil::hapusLink/$1');

    // CRUD Backlog, Galeri, Artikel
    // Simpan/update/hapus memakai POST karena form HTML tidak bisa PUT/DELETE
    foreach (['backlog' => 'Backlog', 'galeri' => 'Galeri', 'artikel' => 'Artikel'] as $uri => $ctrl) {
        $routes->get($uri, "{$ctrl}::index");
        $routes->get("{$uri}/tambah", "{$ctrl}::tambah");
        $routes->post("{$uri}/simpan", "{$ctrl}::simpan");
        $routes->get("{$uri}/edit/(:num)", "{$ctrl}::edit/$1");
        $routes->post("{$uri}/update/(:num)", "{$ctrl}::update/$1");
        $routes->post("{$uri}/hapus/(:num)", "{$ctrl}::hapus/$1");
    }

    // Fitur sosial
    $routes->post('follow/(:num)', 'Sosial::follow/$1');
    $routes->post('unfollow/(:num)', 'Sosial::unfollow/$1');
    $routes->post('komentar/simpan', 'Sosial::komentar');
    $routes->get('feed', 'Sosial::feed');
});

// =====================================================
// SEGMEN 3 : ADMIN (filter: admindemo)
// URL berawalan /admin, controller di app/Controllers/Admin/
// =====================================================
$routes->group('admin', ['filter' => 'admindemo', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {

    $routes->get('dashboard', 'Dashboard::index');

    // CRUD penuh: user, game, artikel
    foreach (['user' => 'User', 'game' => 'Game', 'artikel' => 'Artikel'] as $uri => $ctrl) {
        $routes->get($uri, "{$ctrl}::index");
        $routes->get("{$uri}/tambah", "{$ctrl}::tambah");
        $routes->post("{$uri}/simpan", "{$ctrl}::simpan");
        $routes->get("{$uri}/edit/(:num)", "{$ctrl}::edit/$1");
        $routes->post("{$uri}/update/(:num)", "{$ctrl}::update/$1");
        $routes->post("{$uri}/hapus/(:num)", "{$ctrl}::hapus/$1");
    }

    // Moderasi: lihat dan hapus saja
    foreach (['galeri' => 'Galeri', 'komentar' => 'Komentar', 'kontak' => 'Kontak'] as $uri => $ctrl) {
        $routes->get($uri, "{$ctrl}::index");
        $routes->post("{$uri}/hapus/(:num)", "{$ctrl}::hapus/$1");
    }
});