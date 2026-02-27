<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('AuthController');
$routes->setDefaultMethod('login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Landing redirects to dashboard if logged in, otherwise login page
$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);

// Auth routes
$routes->group('auth', static function (RouteCollection $routes) {
	$routes->get('login', 'AuthController::login', ['as' => 'auth.login']);
	$routes->post('login', 'AuthController::processLogin');
	$routes->get('register', 'AuthController::register', ['as' => 'auth.register']);
	$routes->post('register', 'AuthController::processRegister');
	$routes->get('logout', 'AuthController::logout', ['as' => 'auth.logout']);
});

// Dashboard
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth', 'as' => 'dashboard']);

// Admin routes
$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
	// Users
	$routes->get('users', 'Admin\\UsersController::index');
	$routes->get('users/create', 'Admin\\UsersController::create');
	$routes->post('users', 'Admin\\UsersController::store');
	$routes->get('users/(:num)/edit', 'Admin\\UsersController::edit/$1');
	$routes->post('users/(:num)', 'Admin\\UsersController::update/$1');
	$routes->get('users/(:num)/delete', 'Admin\\UsersController::delete/$1');

	// Categories
	$routes->get('categories', 'Admin\\CategoriesController::index');
	$routes->get('categories/create', 'Admin\\CategoriesController::create');
	$routes->post('categories', 'Admin\\CategoriesController::store');
	$routes->get('categories/(:num)/edit', 'Admin\\CategoriesController::edit/$1');
	$routes->post('categories/(:num)', 'Admin\\CategoriesController::update/$1');
	$routes->get('categories/(:num)/delete', 'Admin\\CategoriesController::delete/$1');

	// Items
	$routes->get('items', 'Admin\\ItemsController::index');
	$routes->get('items/create', 'Admin\\ItemsController::create');
	$routes->post('items', 'Admin\\ItemsController::store');
	$routes->get('items/(:num)', 'Admin\\ItemsController::show/$1');
	$routes->get('items/(:num)/edit', 'Admin\\ItemsController::edit/$1');
	$routes->post('items/(:num)', 'Admin\\ItemsController::update/$1');
	$routes->get('items/(:num)/delete', 'Admin\\ItemsController::delete/$1');

	// Loans
	$routes->get('loans', 'Admin\\LoansController::index');
	$routes->get('loans/create', 'Admin\\LoansController::create');
	$routes->post('loans', 'Admin\\LoansController::store');
	$routes->get('loans/(:num)', 'Admin\\LoansController::show/$1');
	$routes->get('loans/(:num)/edit', 'Admin\\LoansController::edit/$1');
	$routes->post('loans/(:num)', 'Admin\\LoansController::update/$1');
	$routes->post('loans/(:num)/status', 'Admin\\LoansController::updateStatus/$1');

	// Returns
	$routes->get('returns', 'Admin\\ReturnsController::index');
	$routes->get('returns/create/(:num)', 'Admin\\ReturnsController::create/$1');
	$routes->post('returns', 'Admin\\ReturnsController::store');
	$routes->get('returns/(:num)', 'Admin\\ReturnsController::show/$1');

	// Activity Logs
	$routes->get('activity-logs', 'Admin\\ActivityLogsController::index');
});

// Petugas routes
$routes->group('petugas', ['filter' => 'role:petugas'], static function (RouteCollection $routes) {
	$routes->get('loans', 'Petugas\\LoansController::index');
	$routes->get('loans/(:num)', 'Petugas\\LoansController::show/$1');
	$routes->post('loans/(:num)/approve', 'Petugas\\LoansController::approve/$1');
	$routes->post('loans/(:num)/reject', 'Petugas\\LoansController::reject/$1');
	$routes->post('loans/(:num)/start', 'Petugas\\LoansController::start/$1');

	$routes->get('returns', 'Petugas\\ReturnsController::index');
	$routes->get('returns/create/(:num)', 'Petugas\\ReturnsController::create/$1');
	$routes->post('returns', 'Petugas\\ReturnsController::store');
});

// Peminjam routes
$routes->group('peminjam', ['filter' => 'role:peminjam'], static function (RouteCollection $routes) {
	$routes->get('items', 'Peminjam\\ItemsController::index');
	$routes->get('items/(:num)', 'Peminjam\\ItemsController::show/$1');

	$routes->get('loans', 'Peminjam\\LoansController::index');
	$routes->get('loans/create/(:num)', 'Peminjam\\LoansController::create/$1');
	$routes->post('loans', 'Peminjam\\LoansController::store');
	$routes->get('loans/(:num)', 'Peminjam\\LoansController::show/$1');

	$routes->get('returns', 'Peminjam\\ReturnsController::index');
	$routes->get('returns/create/(:num)', 'Peminjam\\ReturnsController::create/$1');
	$routes->post('returns', 'Peminjam\\ReturnsController::store');
});

