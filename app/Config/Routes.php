<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');

// Route Autentikasi (Bebas diakses sebelum login)
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::processRegister');
$routes->get('/logout', 'AuthController::logout');

// Route Terproteksi (Wajib login melalui AuthFilter)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/karyawan', 'KaryawanController::index');
    $routes->get('/karyawan/create', 'KaryawanController::create');
    $routes->post('/karyawan/store', 'KaryawanController::store');
    $routes->get('/karyawan/detail/(:num)', 'KaryawanController::show/$1');
    $routes->get('/karyawan/edit/(:num)', 'KaryawanController::edit/$1');
    $routes->post('/karyawan/update/(:num)', 'KaryawanController::update/$1');
    $routes->post('/karyawan/delete/(:num)', 'KaryawanController::delete/$1');
});