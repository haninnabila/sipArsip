<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(true);

$routes->get('/home', 'auth\LandingPage::index');
$routes->get('/auth/login', 'auth\LandingPage::login');

$routes->get('/', 'admin\Dashboard::index');
$routes->get('/admin/up_tup', 'admin\UpTup::index');
$routes->post('admin/up_tup/store', 'admin\UpTup::store');


$routes->get('/admin/ls', 'admin\Ls::index');

$routes->get('/admin/kkp', 'admin\Kkp::index');

$routes->get('/admin/users', 'admin\Dashboard::users');

$routes->get('/admin/ordner', 'admin\Ordner::index');

$routes->get('/admin/drpp', 'admin\Drpp::index');

$routes->get('/admin/ppk', 'admin\Ppk::index');

$routes->get('/admin/kegiatan', 'admin\Kegiatan::index');
$routes->post('admin/kegiatan/store', 'admin\Kegiatan::store');
$routes->get('admin/kegiatan/getEdit/(:num)', 'admin\Kegiatan::getEdit/$1');
$routes->post('admin/kegiatan/update/(:num)', 'admin\Kegiatan::update/$1');
$routes->get('admin/kegiatan/delete/(:num)', 'admin\Kegiatan::delete/$1');