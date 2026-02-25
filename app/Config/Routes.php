<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Login::Login');
$routes->get('admin/dashboard', 'Admin::dashboard');
$routes->post('admin/logout', 'Admin::logout');

$routes->group('admin', function($routes){

    $routes->get('user', 'Admin\User::index');
    $routes->get('user/create', 'Admin\User::create');
    $routes->post('user/store', 'Admin\User::store');
    $routes->get('user/edit/(:num)', 'Admin\User::edit/$1');
    $routes->post('user/update/(:num)', 'Admin\User::update/$1');
    $routes->get('user/delete/(:num)', 'Admin\User::delete/$1');
    $routes->get('user/detail/(:num)', 'Admin\User::detail/$1');
    $routes->get('user/trash', 'Admin\User::trash');
    $routes->get('user/restore/(:num)', 'Admin\User::restore/$1');

});


$routes->group('admin', function($routes){
    $routes->get('tarif', 'Admin\Tarif::index');
    $routes->get('tarif/create', 'Admin\Tarif::create');
    $routes->post('tarif/store', 'Admin\Tarif::store');
    $routes->get('tarif/edit/(:num)', 'Admin\Tarif::edit/$1');
    $routes->post('tarif/update/(:num)', 'Admin\Tarif::update/$1');
    $routes->get('tarif/delete/(:num)', 'Admin\Tarif::delete/$1');
});

$routes->group('admin', function($routes){

    $routes->get('area', 'Admin\Area::index');
    $routes->get('area/create', 'Admin\Area::create');
    $routes->post('area/store', 'Admin\Area::store');
    $routes->get('area/edit/(:num)', 'Admin\Area::edit/$1');
    $routes->post('area/update/(:num)', 'Admin\Area::update/$1');
    $routes->get('area/delete/(:num)', 'Admin\Area::delete/$1');

});


$routes->group('admin', function($routes){

    $routes->get('kendaraan', 'Admin\Kendaraan::index');
    $routes->get('kendaraan/create', 'Admin\Kendaraan::create');
    $routes->post('kendaraan/store', 'Admin\Kendaraan::store');
    $routes->get('kendaraan/edit/(:num)', 'Admin\Kendaraan::edit/$1');
    $routes->post('kendaraan/update/(:num)', 'Admin\Kendaraan::update/$1');
    $routes->get('kendaraan/delete/(:num)', 'Admin\Kendaraan::delete/$1');

});

$routes->get('petugas/dashboard', 'Petugas\Dashboard::index');
$routes->get('petugas/transaksi', 'Petugas\Transaksi::index');
$routes->get('petugas/transaksi/masuk', 'Petugas\Transaksi::masuk');
$routes->post('petugas/transaksi/simpan', 'Petugas\Transaksi::simpan');
$routes->get('petugas/transaksi/keluar/(:num)', 'Petugas\Transaksi::keluar/$1');
$routes->get('petugas/transaksi/struk/(:num)', 'Petugas\Transaksi::struk/$1');
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
