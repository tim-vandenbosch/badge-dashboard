<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public landing — handled by Shield: an unauthenticated visit redirects to login.
$routes->get('/', 'DashboardController::index', ['filter' => 'session']);

// Projects
$routes->group('projects', ['namespace' => 'App\Controllers', 'filter' => 'session'], static function ($routes): void {
    $routes->get('/', 'ProjectsController::index');
    $routes->get('create', 'ProjectsController::create');
    $routes->post('/', 'ProjectsController::store');
    $routes->get('(:num)', 'ProjectsController::edit');
    $routes->post('(:num)', 'ProjectsController::update');
    $routes->get('(:num)/delete', 'ProjectsController::delete');
    $routes->post('(:num)/delete', 'ProjectsController::delete');

    $routes->get('(:num)/categories', 'CategoriesController::index');
    $routes->get('(:num)/categories/create', 'CategoriesController::create');
    $routes->post('(:num)/categories', 'CategoriesController::store');
});

// Categories (scoped routes)
$routes->group('categories', ['namespace' => 'App\Controllers', 'filter' => 'session'], static function ($routes): void {
    $routes->get('(:num)', 'CategoriesController::edit');
    $routes->post('(:num)', 'CategoriesController::update');
    $routes->get('(:num)/delete', 'CategoriesController::delete');
    $routes->post('(:num)/delete', 'CategoriesController::delete');

    $routes->get('(:num)/badges', 'BadgesController::index');
    $routes->get('(:num)/badges/create', 'BadgesController::create');
    $routes->post('(:num)/badges', 'BadgesController::store');
});

// Badges
$routes->group('badges', ['namespace' => 'App\Controllers', 'filter' => 'session'], static function ($routes): void {
    $routes->get('(:num)', 'BadgesController::edit');
    $routes->post('(:num)', 'BadgesController::update');
    $routes->get('(:num)/delete', 'BadgesController::delete');
    $routes->post('(:num)/delete', 'BadgesController::delete');
});

// Shield's login, register, logout routes.
service('auth')->routes($routes);
