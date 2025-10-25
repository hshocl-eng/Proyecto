<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');
$routes->post('login/attempt', 'AuthController::attemptLogin');
$routes->post('register/attempt', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Dashboard Routes
$routes->get('dashboard', 'DashboardController::index');

// Tasks Routes
$routes->get('tasks', 'TasksController::index');

// Home Route (Siempre al final)
$routes->get('/', 'Home::index');
