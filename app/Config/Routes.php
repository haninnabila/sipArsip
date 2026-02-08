<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection
 */
$routes->setAutoRoute(true);

// Redirect root ke login
$routes->get('/', function() {
    return redirect()->to('/auth/login');
});

// Auth Routes
$routes->group('auth', function($routes) {
    $routes->get('login', 'auth\Auth::login');
    $routes->post('attempt', 'auth\Auth::attemptLogin');
    $routes->post('logout', 'auth\Auth::logout');
});

// Routes (perlu login)
$routes->group('admin', ['filter' => 'auth'], function($routes) {

    // DAHSBOARD
    $routes->get('dashboard', 'admin\Dashboard::index');

    // UP/TUP
    $routes->get('up_tup', 'admin\UpTup::index');
    $routes->post('up_tup/store', 'admin\UpTup::store');
    $routes->get('up_tup/getEdit/(:num)', 'admin\UpTup::getEdit/$1');
    $routes->post('up_tup/update/(:num)', 'admin\UpTup::update/$1');
    $routes->get('up_tup/delete/(:num)', 'admin\UpTup::delete/$1');
    $routes->get('up_tup/download/(:num)', 'admin\UpTup::download/$1');

    // LS BENDAHARA
    $routes->get('ls', 'admin\Ls::index');
    $routes->post('ls/store', 'admin\Ls::store');
    $routes->get('ls/getEdit/(:num)', 'admin\Ls::getEdit/$1');
    $routes->post('ls/update/(:num)', 'admin\Ls::update/$1');
    $routes->get('ls/delete/(:num)', 'admin\Ls::delete/$1');
    $routes->get('ls/download/(:num)', 'admin\Ls::download/$1');

    // KKP
    $routes->get('kkp', 'admin\Kkp::index');
    $routes->post('kkp/store', 'admin\Kkp::store');
    $routes->get('kkp/getEdit/(:num)', 'admin\Kkp::getEdit/$1');
    $routes->post('kkp/update/(:num)', 'admin\Kkp::update/$1');
    $routes->get('kkp/delete/(:num)', 'admin\Kkp::delete/$1');
    $routes->get('kkp/download/(:num)', 'admin\Kkp::download/$1');

    // ORDNER
    $routes->get('ordner', 'admin\Ordner::index');
    $routes->post('ordner/store', 'admin\Ordner::store');
    $routes->get('ordner/getEdit/(:num)', 'admin\Ordner::getEdit/$1');
    $routes->post('ordner/update/(:num)', 'admin\Ordner::update/$1');
    $routes->get('ordner/delete/(:num)', 'admin\Ordner::delete/$1');

    // DRPP
    $routes->get('drpp', 'admin\Drpp::index');
    $routes->post('drpp/store', 'admin\Drpp::store');
    $routes->get('drpp/getEdit/(:num)', 'admin\Drpp::getEdit/$1');
    $routes->post('drpp/update/(:num)', 'admin\Drpp::update/$1');
    $routes->get('drpp/delete/(:num)', 'admin\Drpp::delete/$1');

    // SD
    $routes->get('sd', 'admin\Sd::index');
    $routes->post('sd/store', 'admin\Sd::store');
    $routes->get('sd/getEdit/(:num)', 'admin\Sd::getEdit/$1');
    $routes->post('sd/update/(:num)', 'admin\Sd::update/$1');
    $routes->get('sd/delete/(:num)', 'admin\Sd::delete/$1');

    // PPK
    $routes->get('ppk', 'admin\Ppk::index');
    $routes->post('ppk/store', 'admin\Ppk::store');
    $routes->get('ppk/getEdit/(:num)', 'admin\Ppk::getEdit/$1');
    $routes->post('ppk/update/(:num)', 'admin\Ppk::update/$1');
    $routes->get('ppk/delete/(:num)', 'admin\Ppk::delete/$1');

    // PEGAWAI
    $routes->get('pegawai', 'admin\Pegawai::index');
    $routes->post('pegawai/store', 'admin\Pegawai::store');
    $routes->get('pegawai/getEdit/(:num)', 'admin\Pegawai::getEdit/$1');
    $routes->post('pegawai/update/(:num)', 'admin\Pegawai::update/$1');
    $routes->get('pegawai/delete/(:num)', 'admin\Pegawai::delete/$1');

    // KEGIATAN
    $routes->get('kegiatan', 'admin\Kegiatan::index');
    $routes->post('kegiatan/store', 'admin\Kegiatan::store');
    $routes->get('kegiatan/getEdit/(:num)', 'admin\Kegiatan::getEdit/$1');
    $routes->post('kegiatan/update/(:num)', 'admin\Kegiatan::update/$1');
    $routes->get('kegiatan/delete/(:num)', 'admin\Kegiatan::delete/$1');

    // PROFILE
    $routes->get('profile', 'admin\Profile::index');
    $routes->post('profile/update', 'admin\Profile::update');
    $routes->post('profile/updatePassword', 'admin\Profile::updatePassword');
    $routes->post('profile/deleteFoto', 'admin\Profile::deleteFoto');

    // REPORT
    $routes->get('report/laporan', 'admin\Report::index');

    // Report #1: UP/TUP
    $routes->get('report/rekap-up-tup', 'admin\Report::rekapUpTup');
    $routes->post('report/rekap-up-tup/pdf', 'admin\Report::generateRekapUpTupPdf');
    
    // Report #2: LS
    $routes->get('report/rekap-ls', 'admin\Report::rekapLs');
    $routes->post('report/rekap-ls/pdf', 'admin\Report::generateRekapLsPdf');

    // Report #3: KKP
    $routes->get('report/rekap-kkp', 'admin\Report::rekapKkp');
    $routes->post('report/rekap-kkp/pdf', 'admin\Report::generateRekapKkpPdf');

    // Report #4: DRPP & Lampiran
    $routes->get('report/drpp-lampiran', 'admin\Report::drppLampiran');
    $routes->post('report/drpp-lampiran/pdf', 'admin\Report::generateDrppLampiranPdf');

    // Report #5: Log Aktivitas
    $routes->get('report/log-aktivitas', 'admin\Report::logAktivitas');
    $routes->post('report/log-aktivitas/pdf', 'admin\Report::generateLogAktivitasPdf');
});
    
// KHUSUS ADMIN (perlu role admin)
$routes->group('admin', ['filter' => ['auth', 'role:admin']], function($routes) {
    // HALAMAN USERS
    $routes->get('users', 'admin\UserController::index');
    $routes->post('users/store', 'admin\UserController::store');
    $routes->get('users/getEdit/(:num)', 'admin\UserController::getEdit/$1');
    $routes->post('users/update/(:num)', 'admin\UserController::update/$1');
    $routes->get('users/delete/(:num)', 'admin\UserController::delete/$1');
    $routes->post('users/resetPassword/(:num)', 'admin\UserController::resetPassword/$1');
    $routes->post('users/toggleStatus/(:num)', 'admin\UserController::toggleStatus/$1');
    $routes->post('users/deleteFoto/(:num)', 'admin\UserController::deleteFoto/$1');
    $routes->get('users/activityLog', 'admin\UserController::activityLog');
});