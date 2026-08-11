<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public landing — Shield's session filter redirects unauthenticated visitors to login.
$routes->get('/', 'DashboardController::index', ['filter' => 'session', 'as' => 'dashboard']);

// Projects
$routes->group('projects', ['namespace' => 'App\Controllers', 'filter' => 'session'], static function ($routes): void {
    $routes->get('/', 'ProjectsController::index', ['as' => 'projects']);
    $routes->get('create', 'ProjectsController::create', ['as' => 'project-new']);
    $routes->post('/', 'ProjectsController::store', ['as' => 'project-store']);
    $routes->get('(:num)', 'ProjectsController::edit/$1', ['as' => 'project-edit']);
    $routes->post('(:num)', 'ProjectsController::update/$1', ['as' => 'project-update']);
    $routes->get('(:num)/delete', 'ProjectsController::delete/$1', ['as' => 'project-delete']);
    $routes->post('(:num)/delete', 'ProjectsController::delete/$1');

    $routes->get('(:num)/categories', 'CategoriesController::index/$1', ['as' => 'category-index']);
    $routes->get('(:num)/categories/create', 'CategoriesController::create/$1', ['as' => 'category-new']);
    $routes->post('(:num)/categories', 'CategoriesController::store/$1', ['as' => 'category-store']);
});

// Categories (scoped routes)
$routes->group('categories', ['namespace' => 'App\Controllers', 'filter' => 'session'], static function ($routes): void {
    $routes->get('(:num)', 'CategoriesController::edit/$1', ['as' => 'category-edit']);
    $routes->post('(:num)', 'CategoriesController::update/$1', ['as' => 'category-update']);
    $routes->get('(:num)/delete', 'CategoriesController::delete/$1', ['as' => 'category-delete']);
    $routes->post('(:num)/delete', 'CategoriesController::delete/$1');

    $routes->get('(:num)/badges', 'BadgesController::index/$1', ['as' => 'badge-index']);
    $routes->get('(:num)/badges/create', 'BadgesController::create/$1', ['as' => 'badge-new']);
    $routes->post('(:num)/badges', 'BadgesController::store/$1', ['as' => 'badge-store']);
});

// Badges
$routes->group('badges', ['namespace' => 'App\Controllers', 'filter' => 'session'], static function ($routes): void {
    $routes->get('(:num)', 'BadgesController::edit/$1', ['as' => 'badge-edit']);
    $routes->post('(:num)', 'BadgesController::update/$1', ['as' => 'badge-update']);
    $routes->get('(:num)/delete', 'BadgesController::delete/$1', ['as' => 'badge-delete']);
    $routes->post('(:num)/delete', 'BadgesController::delete/$1');
});

// Shield's login, register, logout routes.
service('auth')->routes($routes);
