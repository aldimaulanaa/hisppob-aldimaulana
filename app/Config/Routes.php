<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login/process', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register/process', 'AuthController::processRegister');
$routes->get('logout', 'AuthController::logout');

$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);
$routes->get('api/balance', 'DashboardController::getBalance', ['filter' => 'auth']);

$routes->get('profile', 'ProfileController::index', ['filter' => 'auth']);
$routes->post('api/profile/update', 'ProfileController::updateProfile', ['filter' => 'auth']);
$routes->post('api/profile/upload-image', 'ProfileController::updateProfileImage', ['filter' => 'auth']);

$routes->get('topup', 'TopUpController::index', ['filter' => 'auth']);
$routes->post('api/topup/process', 'TopUpController::processTopUp', ['filter' => 'auth']);
$routes->post('api/topup/confirm/(:any)', 'TopUpController::confirmTopUp/$1', ['filter' => 'auth']);

$routes->get('transactions', 'TransactionController::index', ['filter' => 'auth']);
$routes->get('api/transactions/history', 'TransactionController::getTransactionHistory', ['filter' => 'auth']);
$routes->post('api/transaction/payment', 'TransactionController::processPayment', ['filter' => 'auth']);

$routes->get('api/services', 'ServiceController::getServices', ['filter' => 'auth']);
$routes->get('api/services/(:any)', 'ServiceController::getServiceByCode/$1', ['filter' => 'auth']);

$routes->get('health', function() {
    return json_encode(['status' => 'OK', 'timestamp' => date('Y-m-d H:i:s')]);
});

$routes->set404Override(function() {
    return view('errors/html/error_404');
});