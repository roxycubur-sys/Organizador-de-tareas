<?php

use CodeIgniter\Router\RouteCollection;


/**
 * @var RouteCollection $routes
 */

$routes->GET('/', 'Home::index');
$routes->GET('/home', 'Home::index');
$routes->GET('/home/index', 'Home::index');
$routes->GET('tasks', 'Tasks::index');
$routes->GET('tasks/index', 'Tasks::index');
$routes->GET('migrate', 'Migrate::index');
$routes->GET('tasks/show/(:num)', 'Tasks::show/$1');
$routes->GET('tasks/new', 'Tasks::new');
$routes->GET('tasks/create', 'Tasks::create');
$routes->POST('tasks/create', 'Tasks::create');
$routes->GET('tasks/edit/(:num)', 'Tasks::edit/$1');
$routes->POST('tasks/update/(:num)', 'Tasks::update/$1');
$routes->POST('tasks/save', 'Tasks::save');
$routes->GET('tasks/delete/(:num)', 'Tasks::delete/$1');
$routes->POST('tasks/delete/(:num)', 'Tasks::delete/$1');

$routes->get('/signup', 'Signup::new');
$routes->get('signup/new', 'Signup::new');
$routes->post('signup/create', 'Signup::create');
$routes->get('signup/success', 'Signup::success');
$routes->get('/login', 'Login::new');
$routes->post('login/create', 'Login::create');
$routes->get('/logout', 'Login::delete');
$routes->get('login/showLogoutMessage', 'Login::showLogoutMessage');
