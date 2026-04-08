<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes = \Config\Services::routes();

$routes->get('/', 'Home::index');

$routes->get('login', 'Auth::login');
$routes->post('login/check', 'Auth::checkLogin');
$routes->get('logout', 'Auth::logout');

$routes->get('employee', 'Employee::index');
$routes->post('employee/store', 'Employee::store');
$routes->post('employee/update/(:num)', 'Employee::update/$1');
$routes->post('employee/delete/(:num)', 'Employee::delete/$1');