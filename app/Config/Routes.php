<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

// Admin & Operator MVC CRUD
$routes->group('admin', ['filter' => 'auth:admin,operator'], static function (RouteCollection $routes) {
    // Categories
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->get('categories/edit/(:segment)', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/update/(:segment)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/delete/(:segment)', 'Admin\CategoryController::delete/$1');

    // Products & Product Gallery
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products/store', 'Admin\ProductController::store');
    $routes->get('products/edit/(:segment)', 'Admin\ProductController::edit/$1');
    $routes->post('products/update/(:segment)', 'Admin\ProductController::update/$1');
    $routes->post('products/delete/(:segment)', 'Admin\ProductController::delete/$1');
    $routes->post('products/(:segment)/images/(:num)/primary', 'Admin\ProductController::setPrimaryImage/$1/$2');
    $routes->post('products/(:segment)/images/(:num)/delete', 'Admin\ProductController::deleteImage/$1/$2');

    // Inventory (Read & Update)
    $routes->get('inventory', 'Admin\InventoryController::index');
    $routes->post('inventory/update/(:segment)', 'Admin\InventoryController::update/$1');
});

// Admin-only Karyawan CRUD
$routes->group('admin/karyawan', ['filter' => 'auth:admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\KaryawanController::index');
    $routes->get('create', 'Admin\KaryawanController::create');
    $routes->post('store', 'Admin\KaryawanController::store');
    $routes->get('edit/(:num)', 'Admin\KaryawanController::edit/$1');
    $routes->post('update/(:num)', 'Admin\KaryawanController::update/$1');
    $routes->post('delete/(:num)', 'Admin\KaryawanController::delete/$1');
});

// Public & Customer JSON API
$routes->get('api/session', 'ApiController::session');
$routes->get('api/catalog', 'ApiController::catalog');

$routes->group('api', ['filter' => 'auth:customer'], static function (RouteCollection $routes) {
    $routes->get('addresses', 'CheckoutController::listAddresses');
    $routes->post('addresses', 'CheckoutController::createAddress');
    $routes->post('addresses/(:num)/update', 'CheckoutController::updateAddress/$1');
    $routes->post('addresses/(:num)/delete', 'CheckoutController::deleteAddress/$1');

    $routes->get('cart', 'CartController::index');
    $routes->post('cart', 'CartController::upsert');
    $routes->post('checkout', 'CheckoutController::checkout');
    $routes->post('profile', 'ApiController::updateProfile');
});
