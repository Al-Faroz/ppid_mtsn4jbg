<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('sitemap.xml', 'SitemapController::index');

// Inline images are public assets; management endpoints remain authenticated.
$routes->get('media/(:num)', 'Manager\\MediaController::show/$1');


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
    'filter' => ['session', 'ppidSession', 'superadminOnly'],
]);

$routes->group('manager/media', ['filter' => ['session', 'ppidSession', 'group:superadmin,operator']], static function ($routes) {
    $routes->get('/', 'Manager\\MediaController::index');
    $routes->get('search', 'Manager\\MediaController::search');
    $routes->post('upload', 'Manager\\MediaController::upload');
    $routes->post('(:num)', 'Manager\\MediaController::update/$1');
    $routes->post('(:num)/delete', 'Manager\\MediaController::delete/$1');
    $routes->post('(:num)/restore', 'Manager\\MediaController::restore/$1');
});

$routes->group('manager/halaman', ['filter' => ['session', 'ppidSession', 'group:superadmin,operator']], static function ($routes) {
    $routes->get('/', 'Manager\\HalamanController::index');
    $routes->get('new', 'Manager\\HalamanController::create');
    $routes->post('/', 'Manager\\HalamanController::store');
    $routes->get('(:num)/edit', 'Manager\\HalamanController::edit/$1');
    $routes->get('(:num)/editor', 'Manager\\HalamanController::editor/$1');
    $routes->get('(:num)/preview', 'Manager\\PagePreviewController::show/$1');
    $routes->post('(:num)/publish', 'Manager\\HalamanController::publish/$1');
    $routes->post('(:num)/unpublish', 'Manager\\HalamanController::unpublish/$1');
    $routes->post('(:num)/editor', 'Manager\\HalamanController::saveEditor/$1');
    $routes->post('(:num)', 'Manager\\HalamanController::update/$1');
    $routes->post('(:num)/delete', 'Manager\\HalamanController::delete/$1');
    $routes->post('(:num)/restore', 'Manager\\HalamanController::restore/$1');
});

$routes->get('embed-html/(:num)', 'EmbedHtmlAssetController::show/$1');
$routes->get('api/public/wordpress-news', 'PublicWordPressNewsController::index');
$routes->get('seo/og-image.png', 'PublicSocialImageController::show');

$routes->group('manager/objek', ['filter' => ['session', 'ppidSession', 'group:superadmin,operator']], static function ($routes) {
    $routes->get('/', 'Manager\\ObjekController::index');
    $routes->get('new', 'Manager\\ObjekController::create');
    $routes->post('/', 'Manager\\ObjekController::store');
    $routes->get('(:num)/edit', 'Manager\\ObjekController::edit/$1');
    $routes->post('(:num)', 'Manager\\ObjekController::update/$1');
    $routes->post('(:num)/sync-album', 'Manager\\ObjekController::syncAlbum/$1');
    $routes->post('(:num)/embed-html', 'Manager\\EmbedHtmlController::upload/$1');
    $routes->get('(:num)/embed-html/preview', 'EmbedHtmlAssetController::preview/$1');
    $routes->post('(:num)/delete', 'Manager\\ObjekController::delete/$1');
    $routes->post('(:num)/restore', 'Manager\\ObjekController::restore/$1');
});

$routes->group('manager/item-konten', ['filter' => ['session', 'ppidSession', 'group:superadmin,operator']], static function ($routes) {
    $routes->get('/', 'Manager\\ItemKontenController::index');
    $routes->get('(:num)', 'Manager\\ItemKontenController::index/$1');
    $routes->get('(:num)/new', 'Manager\\ItemKontenController::create/$1');
    $routes->post('(:num)', 'Manager\\ItemKontenController::store/$1');
    $routes->get('(:num)/(:num)/edit', 'Manager\\ItemKontenController::edit/$1/$2');
    $routes->post('(:num)/(:num)', 'Manager\\ItemKontenController::update/$1/$2');
    $routes->post('(:num)/(:num)/delete', 'Manager\\ItemKontenController::delete/$1/$2');
    $routes->post('(:num)/(:num)/restore', 'Manager\\ItemKontenController::restore/$1/$2');
});

$routes->group('manager/master', ['filter' => ['session', 'ppidSession', 'group:superadmin,operator']], static function ($routes) {
    $routes->post('sync/(:segment)', 'Manager\\MasterController::syncIntegration/$1');
    $routes->post('wp-image/(:num)', 'Manager\\MasterController::saveWordPressImage/$1');
    $routes->post('activity/purge', 'Manager\\MasterController::purgeActivity');
    $routes->get('(:segment)', 'Manager\\MasterController::index/$1');
    $routes->get('(:segment)/new', 'Manager\\MasterController::create/$1');
    $routes->post('(:segment)', 'Manager\\MasterController::store/$1');
    $routes->get('(:segment)/(:num)/edit', 'Manager\\MasterController::edit/$1/$2');
    $routes->post('(:segment)/(:num)', 'Manager\\MasterController::update/$1/$2');
    $routes->post('(:segment)/(:num)/delete', 'Manager\\MasterController::delete/$1/$2');
    $routes->post('(:segment)/(:num)/restore', 'Manager\\MasterController::restore/$1/$2');
    $routes->get('setting/(:segment)', 'Manager\\MasterController::settings/$1');
    $routes->post('setting/(:segment)', 'Manager\\MasterController::saveSettings/$1');
});

// Public CMS pages: keep this catch-all after all fixed application routes.
// Public CMS slugs are hierarchical. Register longest paths first so a
// one-segment route cannot shadow a nested page.
$routes->get('(:segment)/(:segment)/(:segment)/(:segment)', 'PublicPageController::show/$1/$2/$3/$4');
$routes->get('(:segment)/(:segment)/(:segment)', 'PublicPageController::show/$1/$2/$3');
$routes->get('(:segment)/(:segment)', 'PublicPageController::show/$1/$2');
$routes->get('(:segment)', 'PublicPageController::show/$1');
