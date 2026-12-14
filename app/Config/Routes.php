<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');

// display home page
$routes->get('/', 'EmployeeController::index');
// display submission_form
$routes->get('addEmployee/', 'EmployeeController::addEmployee');
$routes->post('store/', 'EmployeeController::store');
$routes->post('delete/(:num)', 'EmployeeController::delete/$1');
$routes->post('edit/(:num)', 'EmployeeController::edit/$1');
$routes->get('edit/(:num)', 'EmployeeController::edit/$1');



