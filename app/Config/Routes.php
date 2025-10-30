<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(true);

$routes->get('/', 'Home::index');
$routes->get('/home', 'Home::index');
$routes->get('/pages/login', 'Login::index');
$routes->get('/pages/about', 'Home::about');
$routes->get('/pages/contact', 'Home::contact');

$routes->get('/admin/dashboard', 'admin\Dashboard::index');


  