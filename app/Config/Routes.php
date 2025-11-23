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


$routes->get('/admin/ls', 'admin\Dashboard::ls');
$routes->get('/admin/kkp', 'admin\Dashboard::kkp');
$routes->get('/admin/roles', 'admin\Dashboard::roles');