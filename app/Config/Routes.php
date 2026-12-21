<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


/*
|--------------------------------------------------------------------------
| Routes Sistem Klinik
|--------------------------------------------------------------------------
*/

// Halaman Pasien
$routes->get('/pasien', 'Pasien::index');
$routes->get('/pasien/create', 'Pasien::create');
$routes->post('/pasien/store', 'Pasien::store');
$routes->get('/pasien/edit/(:num)', 'Pasien::edit/$1');
$routes->post('/pasien/update/(:num)', 'Pasien::update/$1');
$routes->get('/pasien/delete/(:num)', 'Pasien::delete/$1');

// Halaman Poli
$routes->get('/poli', 'Poli::index');
$routes->get('/poli/create', 'Poli::create');
$routes->post('/poli/store', 'Poli::store');
$routes->get('/poli/edit/(:num)', 'Poli::edit/$1');
$routes->post('/poli/update/(:num)', 'Poli::update/$1');
$routes->get('/poli/delete/(:num)', 'Poli::delete/$1');

// Jadwal Pelayanan
$routes->get('/jadwal-pelayanan', 'JadwalPelayanan::index');
$routes->get('/jadwal-pelayanan/create', 'JadwalPelayanan::create');
$routes->post('/jadwal-pelayanan/store', 'JadwalPelayanan::store');
$routes->get('/jadwal-pelayanan/edit/(:num)', 'JadwalPelayanan::edit/$1');
$routes->post('/jadwal-pelayanan/update/(:num)', 'JadwalPelayanan::update/$1');
$routes->get('/jadwal-pelayanan/delete/(:num)', 'JadwalPelayanan::delete/$1');

// Pendaftaran
$routes->get('/pendaftaran', 'Pendaftaran::index');
$routes->get('/pendaftaran/create', 'Pendaftaran::create');
$routes->post('/pendaftaran/store', 'Pendaftaran::store');
$routes->get('/pendaftaran/edit/(:num)', 'Pendaftaran::edit/$1');
$routes->post('/pendaftaran/update/(:num)', 'Pendaftaran::update/$1');
$routes->get('/pendaftaran/delete/(:num)', 'Pendaftaran::delete/$1');

