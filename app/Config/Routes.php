<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// --- 1. AUTENTIKASI (Halaman Depan & Login) ---
// Mengarahkan halaman utama pertama kali ke Login
$routes->get('/', 'Auth::login');
$routes->post('/auth/loginProcess', 'Auth::loginProcess');
$routes->get('/auth/logout', 'Auth::logout');

// --- 2. SISI USER / PELANGGAN ---
// Halaman untuk melihat katalog produk parfum setelah login biasa
$routes->get('/produk', 'Parfum::index');

// --- 3. SISI ADMIN (CRUD PRODUK) ---
// Halaman dashboard dan manajemen data oleh admin
$routes->get('/admin/dashboard', 'Parfum::dashboard');
$routes->get('/admin/create', 'Parfum::create');
$routes->post('/parfum/save', 'Parfum::save');
$routes->get('/admin/edit/(:num)', 'Parfum::edit/$1');
$routes->post('/parfum/update/(:num)', 'Parfum::update/$1');
$routes->get('/parfum/delete/(:num)', 'Parfum::delete/$1');