<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(true);

// LANDING PAGE
$routes->get('/home', 'auth\LandingPage::index');
$routes->get('/auth/login', 'auth\LandingPage::login');

// DAHSBOARD
$routes->get('/', 'admin\Dashboard::index');

// USERS
$routes->get('/admin/users', 'admin\Dashboard::users');

// UP/TUP
$routes->get('/admin/up_tup', 'admin\UpTup::index');
$routes->post('admin/up_tup/store', 'admin\UpTup::store');
$routes->get('admin/up_tup/getEdit/(:num)', 'admin\UpTup::getEdit/$1');
$routes->post('admin/up_tup/update/(:num)', 'admin\UpTup::update/$1');
$routes->get('admin/up_tup/delete/(:num)', 'admin\UpTup::delete/$1');
$routes->get('admin/up_tup/download/(:num)', 'admin\UpTup::download/$1');

// LS BENDAHARA
$routes->get('/admin/ls', 'admin\Ls::index');
$routes->post('admin/ls/store', 'admin\Ls::store');
$routes->get('admin/ls/getEdit/(:num)', 'admin\Ls::getEdit/$1');
$routes->post('admin/ls/update/(:num)', 'admin\Ls::update/$1');
$routes->get('admin/ls/delete/(:num)', 'admin\Ls::delete/$1');
$routes->get('admin/ls/download/(:num)', 'admin\Ls::download/$1');

// KKP
$routes->get('/admin/kkp', 'admin\Kkp::index');
$routes->post('admin/kkp/store', 'admin\Kkp::store');
$routes->get('admin/kkp/getEdit/(:num)', 'admin\Kkp::getEdit/$1');
$routes->post('admin/kkp/update/(:num)', 'admin\Kkp::update/$1');
$routes->get('admin/kkp/delete/(:num)', 'admin\Kkp::delete/$1');
$routes->get('admin/kkp/download/(:num)', 'admin\Kkp::download/$1');

// ORDNER
$routes->get('/admin/ordner', 'admin\Ordner::index');
$routes->post('admin/ordner/store', 'admin\Ordner::store');
$routes->get('admin/ordner/getEdit/(:num)', 'admin\Ordner::getEdit/$1');
$routes->post('admin/ordner/update/(:num)', 'admin\Ordner::update/$1');
$routes->get('admin/ordner/delete/(:num)', 'admin\Ordner::delete/$1');

// DRPP
$routes->get('/admin/drpp', 'admin\Drpp::index');
$routes->post('admin/drpp/store', 'admin\Drpp::store');
$routes->get('admin/drpp/getEdit/(:num)', 'admin\Drpp::getEdit/$1');
$routes->post('admin/drpp/update/(:num)', 'admin\Drpp::update/$1');
$routes->get('admin/drpp/delete/(:num)', 'admin\Drpp::delete/$1');

// SD
$routes->get('/admin/sd', 'admin\Sd::index');
$routes->post('admin/sd/store', 'admin\Sd::store');
$routes->get('admin/sd/getEdit/(:num)', 'admin\Sd::getEdit/$1');
$routes->post('admin/sd/update/(:num)', 'admin\Sd::update/$1');
$routes->get('admin/sd/delete/(:num)', 'admin\Sd::delete/$1');

// PPK
$routes->get('/admin/ppk', 'admin\Ppk::index');
$routes->post('admin/ppk/store', 'admin\Ppk::store');
$routes->get('admin/ppk/getEdit/(:num)', 'admin\Ppk::getEdit/$1');
$routes->post('admin/ppk/update/(:num)', 'admin\Ppk::update/$1');
$routes->get('admin/ppk/delete/(:num)', 'admin\Ppk::delete/$1');

// Pegawai
$routes->get('/admin/pegawai', 'admin\Pegawai::index');
$routes->post('admin/pegawai/store', 'admin\Pegawai::store');
$routes->get('admin/pegawai/getEdit/(:num)', 'admin\Pegawai::getEdit/$1');
$routes->post('admin/pegawai/update/(:num)', 'admin\Pegawai::update/$1');
$routes->get('admin/pegawai/delete/(:num)', 'admin\Pegawai::delete/$1');

// KEGIATAN
$routes->get('/admin/kegiatan', 'admin\Kegiatan::index');
$routes->post('admin/kegiatan/store', 'admin\Kegiatan::store');
$routes->get('admin/kegiatan/getEdit/(:num)', 'admin\Kegiatan::getEdit/$1');
$routes->post('admin/kegiatan/update/(:num)', 'admin\Kegiatan::update/$1');
$routes->get('admin/kegiatan/delete/(:num)', 'admin\Kegiatan::delete/$1');