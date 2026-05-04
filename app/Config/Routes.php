<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::store');

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::loginUser');

$routes->get('/logout', 'Auth::logout');

/**
 * @var RouteCollection $routes
 */
$routes->group('', ['filter' => 'auth'], function($routes){

    $routes->get('/dashboard', 'Dashboard::index');

    $routes->get('/expenses', 'Expense::index');

    $routes->get('/expenses/create', 'Expense::create');

    $routes->post('/expenses/store', 'Expense::store');

    $routes->get('/expenses/delete/(:num)', 'Expense::delete/$1');

    $routes->get('/expenses/edit/(:num)', 'Expense::edit/$1');

    $routes->post('/expenses/update/(:num)', 'Expense::update/$1');
    

});
