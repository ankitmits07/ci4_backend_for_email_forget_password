<?php
namespace Config;

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Set up default routes (uncomment these)
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setAutoRoute(false); // Recommended to disable auto routing for APIs

// Home route
$routes->post('api/send-email', 'EmailController::sendEmail');
// Contact API Routes - make sure these are under 'api' group
$routes->group('api', function(RouteCollection $routes) {
    $routes->resource('contact', ['controller' => 'Contact']);
    $routes->post('contact/send-email', 'Contact::sendEmail');
    $routes->get('contact', 'Contact::index');
    $routes->post('contact', 'Contact::create');
    $routes->get('contact/(:num)', 'Contact::show/$1');
    $routes->delete('contact/(:num)', 'Contact::delete/$1');
});
$routes->post('email/send', 'EmailController::send');

// Additional routes if needed
$routes->get('first', 'Home::index');

$routes->group('location', function($routes) {
    $routes->get('countries', 'Location::countries');
    $routes->get('states', 'Location::states');
    $routes->get('cities', 'Location::cities');  
});

$routes->post('api/forgot-password', 'UserController::forgotPassword');
$routes->post('api/reset-password', 'UserController::resetPassword');
$routes->post('api/update-password', 'UserController::updatePassword');
$routes->post('api/register', 'UserController::register');
$routes->post('api/contact', 'ContactController::send');
