<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */


$routes->get('/', 'Reception\AuthController::login');          
$routes->get('reception/auth/login', 'Reception\AuthController::login');     
$routes->post('reception/auth/login', 'Reception\AuthController::attempt');  
$routes->get('/logout', 'Reception\AuthController::logout');   

// 🛎️ Receptionist routes
$routes->group('reception', ['filter' => 'auth:receptionist'], function ($routes) {
    $routes->get('/', 'Reception\DashboardController::index');

    

    // Patients
    $routes->get('patients', 'Reception\PatientsController::index');
    $routes->match(['get','post'],'patients/create', 'Reception\PatientsController::create');
    $routes->match(['get','post'],'patients/edit/(:num)', 'Reception\PatientsController::edit/$1');
    $routes->get('patients/delete/(:num)', 'Reception\PatientsController::delete/$1');
    $routes->match(['get','post'],'patients/patientprofile/(:num)', 'Reception\ReceptionController::profile/$1');
    $routes->get('reception/tokens/(:num)', 'Reception\ReceptionController::token/$token_id');
    

    $routes->get('patients/view/(:num)', 'Reception\PatientsController::view/$1');

    // Tokens (Queue)
    $routes->get('tokens', 'Reception\TokensController::index');
    $routes->match(['get','post'],'tokens/book', 'Reception\TokensController::book');
    $routes->get('tokens/cancel/(:num)', 'Reception\TokensController::cancel/$1');
    $routes->get('tokens/complete/(:num)', 'Reception\TokensController::complete/$1');

    // Doctors (info view)
    $routes->get('doctors', 'Reception\DoctorsController::index');
    $routes->get('doctors/view/(:num)', 'Reception\DoctorsController::view/$1');

    // Logout (receptionist area)
    $routes->get('logout', 'Reception\AuthController::logout');
});


