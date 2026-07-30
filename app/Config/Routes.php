<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// ================= KATEGORI PUBLIK =================
$routes->get('category/(:segment)', 'Category::show/$1');
$routes->get('product/image/(:segment)', 'Products::image/$1');

// ================= AUTH =================
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::storeRegister');
$routes->get('/logout', 'Auth::logout');
$routes->get('/auth/google', 'Auth::google');
$routes->get('/auth/google/callback', 'Auth::googleCallback');
$routes->get('avatar/(:segment)', 'Auth::serveAvatar/$1');


// =====================================================
// ================= USER AREA (WAJIB LOGIN) ===========
// =====================================================
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // ================= ORDERS (PESANAN) =================
    $routes->get('/orders', 'Orders::index');
    $routes->post('/orders/checkout', 'Orders::checkout');
    $routes->post('/orders/cancel/(:num)', 'Orders::cancel/$1');
    $routes->post('/orders/pay-qris/(:num)', 'Orders::payQris/$1');
    // Route untuk penjual mengkonfirmasi pembayaran COD
    $routes->post('store/orders/pay-cod/(:num)', 'Orders::payCod/$1');

    // ================= STORE ORDERS (SISI PENJUAL) =================
    $routes->get('/store/orders', 'Orders::storeOrders');
    $routes->post('/store/orders/update/(:num)', 'Orders::updateStatus/$1');

    $routes->post('/orders/complete/(:num)', 'Orders::completeOrder/$1');

    // ================= ACCOUNT SETTING =================
    $routes->get('account/setting', 'SettingAccount::index');
    $routes->post('account/setting/update', 'SettingAccount::update');

    // ================= CONFIRM =================
    $routes->group('confirm', function ($routes) {
        $routes->get('/', 'Confirm::index');
        $routes->post('store', 'Confirm::store');
        $routes->post('update/(:num)', 'Confirm::update/$1');
        $routes->post('delete/(:num)', 'Confirm::delete/$1');
        $routes->get('image/(:segment)/(:segment)', 'Confirm::image/$1/$2');
    });

    // ================= STORE =================
    $routes->group('store', function ($routes) {
        $routes->get('image/(:segment)/(:segment)', 'Store::image/$1/$2');
        $routes->get('refresh-image/(:segment)/(:segment)', 'Store::refreshImage/$1/$2');
        $routes->get('/', 'Store::index');
        $routes->get('create', 'Store::create');
        $routes->post('store', 'Store::store');
        $routes->get('edit/(:num)', 'Store::edit/$1');
        $routes->post('update/(:num)', 'Store::update/$1');
        $routes->get('delete/(:num)', 'Store::delete/$1');
    });

    // ================= CHAT (USER) =================
    $routes->group('chat', function ($routes) {
        $routes->get('/', 'Chat::index');
        $routes->get('store/(:num)', 'Chat::storeChat/$1'); // 🔥 Rute chat pembeli ke toko/penjual tertentu
    });

    // ================= CHAT (PENJUAL) =================
    $routes->get('store/chats', 'Chat::store'); // 🔥 Rute dashboard daftar chat masuk untuk penjual

    // ================= CHAT TOKO (PENJUAL) =================
    $routes->get('store/chats', 'Chat::storeInbox');
    $routes->get('store/chat/room/(:segment)', 'Chat::storeChatRoom/$1');

    // ================= PRODUCT =================
    $routes->group('product', function ($routes) {
        $routes->get('create', 'Products::create');
        $routes->post('store', 'Products::store');
        $routes->get('edit/(:num)', 'Products::edit/$1');
        $routes->post('update/(:num)', 'Products::update/$1');
        $routes->post('delete/(:num)', 'Products::delete/$1');
    });

    // ================= USER ADDRESSES (ALAMAT) =================
    $routes->group('address', function ($routes) {
        $routes->get('/', 'UserAddress::index');
        $routes->post('store', 'UserAddress::store');
        $routes->get('edit/(:num)', 'UserAddress::edit/$1');
        $routes->post('update/(:num)', 'UserAddress::update/$1');
        $routes->post('primary/(:num)', 'UserAddress::setPrimary/$1');
        $routes->post('delete/(:num)', 'UserAddress::delete/$1');
    });

    // ================= CART (KERANJANG) =================
    $routes->group('cart', function ($routes) {
        $routes->get('/', 'Cart::index');
        $routes->post('add', 'Cart::add');
        $routes->post('update/(:num)', 'Cart::update/$1');
        $routes->post('delete/(:num)', 'Cart::delete/$1');
    });
});


// =====================================================
// ================= ADMIN AREA ========================
// =====================================================
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('chat', 'Chat::index');
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('produk', 'AdminProduk::index');
    $routes->get('users', 'AdminUsers::index');

    $routes->get('confirm', 'ApproveConfirm::index');
    $routes->post('confirm/approve/(:num)', 'ApproveConfirm::approve/$1');
    $routes->post('confirm/reject/(:num)', 'ApproveConfirm::reject/$1');

    $routes->get('status', 'StatusAccount::index');
    $routes->post('status/nonaktifkan/(:num)', 'StatusAccount::nonaktifkan/$1');
    $routes->post('status/aktifkan/(:num)', 'StatusAccount::aktifkan/$1');

    $routes->get('stores', 'StatusStoreController::index');
    $routes->get('stores/edit/(:num)', 'StatusStoreController::edit/$1');
    $routes->post('stores/update/(:num)', 'StatusStoreController::update/$1');
    $routes->get('stores/approve/(:num)', 'StatusStoreController::approve/$1');
    $routes->post('stores/reject/(:num)', 'StatusStoreController::reject/$1');

    $routes->get('parents', 'Parents::index');
    $routes->get('parents/create', 'Parents::create');
    $routes->post('parents/store', 'Parents::store');
    $routes->get('parents/edit/(:num)', 'Parents::edit/$1');
    $routes->post('parents/update/(:num)', 'Parents::update/$1');
    $routes->post('parents/delete/(:num)', 'Parents::delete/$1');

    $routes->group('categories', function ($routes) {
        $routes->get('', 'Categories::index');
        $routes->get('create', 'Categories::create');
        $routes->post('store', 'Categories::store');
        $routes->get('edit/(:num)', 'Categories::edit/$1');
        $routes->post('update/(:num)', 'Categories::update/$1');
        $routes->post('delete/(:num)', 'Categories::delete/$1');
    });
});
