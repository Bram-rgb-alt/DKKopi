<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Shop\Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// =========================
// HALAMAN UTAMA (SHOP)
// =========================
$routes->get('/', 'Shop\Home::index');
$routes->get('products', 'Shop\Products::index');
$routes->get('product/(:num)', 'Shop\Products::detail/$1');
$routes->get('cart', 'Shop\Cart::index');
$routes->get('checkout', 'Shop\Checkout::index');

// =========================
// AUTH
// =========================
$routes->get('login', 'Auth\Login::index');
$routes->post('login', 'Auth\Login::login');
$routes->get('register', 'Auth\Register::index');
$routes->post('register', 'Auth\Register::register');
$routes->get('logout', 'Auth\Login::logout');

// =========================
// USER DASHBOARD
// =========================
$routes->group('', ['filter' => 'auth'], function($routes){
    $routes->get('dashboard', 'User\Profile::index');
});

// =========================
// ADMIN AREA
// =========================
$routes->group('admin', ['filter' => 'admin'], function($routes){
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/delete/(:num)', 'Admin\Users::delete/$1');

    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/create', 'Admin\Products::create');
    $routes->post('products/store', 'Admin\Products::store');
    $routes->get('products/edit/(:num)', 'Admin\Products::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\Products::update/$1');
    $routes->get('products/delete/(:num)', 'Admin\Products::delete/$1');

    $routes->get('orders', 'Admin\Orders::index');
});

// =========================
// FRONTEND SHOP (USER AREA)
// =========================
$routes->get('/', 'Shop\Home::index');
$routes->get('product/(:num)', 'Shop\Products::detail/$1');

// CART & CHECKOUT (hanya user login)
$routes->group('', ['filter' => 'auth'], function($routes){
    $routes->get('cart', 'Shop\Cart::index');
    $routes->post('cart/add/(:num)', 'Shop\Cart::add/$1');
    $routes->get('cart/remove/(:num)', 'Shop\Cart::remove/$1');
    $routes->get('checkout', 'Shop\Checkout::index');
    $routes->post('checkout/process', 'Shop\Checkout::process');
});

$routes->group('shop', function ($routes) {
    // Route untuk menampilkan halaman checkout (GET)
    $routes->get('checkout', 'Shop\Checkout::index'); 
    
    // Route untuk memproses pesanan / mendapatkan Snap Token (POST)
    $routes->post('checkout/process', 'Shop\Checkout::process');
});

// Route untuk status pesanan (dipanggil setelah Midtrans sukses)
$routes->get('orders/status/(:num)', 'Orders::status/$1');


// =========================
// HALAMAN PRODUK
// =========================
$routes->get('products', 'Shop\Products::index');
$routes->get('product/(:num)', 'Shop\Products::detail/$1');

// USER ORDERS
$routes->group('', ['filter' => 'auth'], function($routes){
    $routes->get('orders', 'Shop\Orders::index');
    $routes->get('orders/detail/(:num)', 'Shop\Orders::detail/$1');
    $routes->get('orders/complete/(:num)', 'Shop\Orders::complete/$1');
});

// ADMIN ORDERS
$routes->group('admin', ['filter' => 'admin'], function($routes){
    $routes->get('orders', 'Admin\Orders::index');
    $routes->get('orders/view/(:num)', 'Admin\Orders::view/$1');
    $routes->post('orders/update-status/(:num)', 'Admin\Orders::updateStatus/$1');
});