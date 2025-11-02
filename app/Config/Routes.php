<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(true);

$routes->get('/', 'auth\LandingPage::index');
$routes->get('/home', 'auth\LandingPage::index');
$routes->get('/auth/login', 'auth\Login::index');

$routes->get('/admin/dashboard', 'admin\Dashboard::index');


  