<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Shield handles password verification and login persistence. Public registration,
// magic-link login and GET logout are deliberately not exposed.
service('auth')->routes($routes, ['except' => ['register', 'magic-link', 'login', 'logout']]);

$routes->get('login', '\CodeIgniter\Shield\Controllers\LoginController::loginView', [
    'as' => 'login',
    'filter' => 'auth-rates',
]);
$routes->post('login', '\CodeIgniter\Shield\Controllers\LoginController::loginAction', [
    'filter' => ['auth-rates', 'loginAttemptThrottle'],
]);
$routes->post('logout', '\CodeIgniter\Shield\Controllers\LoginController::logoutAction', [
    'as' => 'logout',
    'filter' => 'session',
]);

$routes->get('manager', 'Manager\DashboardController::index', [
    'as' => 'manager',
    'filter' => ['session', 'ppidSession', 'group:superadmin,operator'],
]);

$routes->get('manager/system', 'Manager\\DashboardController::system', [
    'as' => 'manager-system',
    'filter' => ['session', 'ppidSession', 'group:superadmin'],
]);
