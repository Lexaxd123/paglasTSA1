<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------------------------------------------------------------------
// Public pages: anyone can view these (TSA1).
// ---------------------------------------------------------------------
$routes->get('/', 'Pages::welcome');          // today's tasks only
$routes->get('tasks', 'Tasks::index');        // every task, ordered by date
$routes->get('profile', 'Pages::profile');    // the demo user
$routes->get('about', 'Pages::about');        // about the developer

// ---------------------------------------------------------------------
// Login / logout (TSA2). Logout is POST so it needs the CSRF token.
// ---------------------------------------------------------------------
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// ---------------------------------------------------------------------
// Managing tasks (TSA2): everything in this group runs the "auth" filter
// first, so a visitor who is not logged in is sent to /login before any
// controller code runs.
// ---------------------------------------------------------------------
$routes->group('tasks', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('new', 'Tasks::new');
    $routes->post('create', 'Tasks::create');
    $routes->get('edit/(:num)', 'Tasks::edit/$1');
    $routes->post('update/(:num)', 'Tasks::update/$1');
    $routes->post('delete/(:num)', 'Tasks::delete/$1');
});
