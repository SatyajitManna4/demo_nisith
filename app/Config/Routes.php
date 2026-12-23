<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');

// signin
$routes->get('/', 'EmployeeController::index');
// display home page
$routes->get('display/', 'EmployeeController::display');
// display submission_form
$routes->get('addEmployee/', 'EmployeeController::addEmployee');
$routes->post('store/', 'EmployeeController::store');
$routes->post('delete/(:num)', 'EmployeeController::delete/$1');
$routes->post('edit/(:num)', 'EmployeeController::edit/$1');
$routes->get('edit/(:num)', 'EmployeeController::edit/$1');

// for signin
$routes->get('signin/', 'Auth::signin');
//for signup
$routes->get('signup/', 'Auth::signup');
// goToSignup : signin to signup
$routes->get('goToSignup/', 'Auth::goToSignup');

// goToSignup : signin to signup
$routes->get('goToSignIn/', 'Auth::goToSignIn');
$routes->post('register/', 'Auth::register');
$routes->post('login/', 'Auth::login');

$routes->get('logout/', 'Auth::logout');




