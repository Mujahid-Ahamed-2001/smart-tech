<?php

// Load environment configuration before Composer and session startup.
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/vendor/autoload.php';
ErrorHandler::register();
configure_session();

$router = new Router();

// Development diagnostics never appear in production route tables.
if (APP_ENV === 'development') {
    $router->get('/_dev/route-test', static fn () => 'Routing is working.');
    $router->get('/_dev/autoload-test', static fn () => class_exists('Database') ? 'Autoload is working.' : 'Autoload failed.');
    $router->get('/_dev/error-test', static function () { throw new RuntimeException('Deliberate development error.'); });
    $router->get('/_dev/test/{id}', static fn ($id) => 'Received ID: ' . e($id));
    $router->post('/_dev/test', static fn () => 'POST request received.');
    $router->get('/_dev/json-test', [TestController::class, 'jsonProbe']);
    $router->get('/_dev/redirect-test', [TestController::class, 'redirectProbe']);
}
// var_dump([
//     'HomeController' => class_exists('HomeController'),
//     'HomeIndex' => is_callable(['HomeController', 'index']),
//     'ProductController' => class_exists('ProductController'),
//     'ProductIndex' => is_callable(['ProductController', 'index']),
// ]);

// exit;
// var_dump([
//     'Controller' => class_exists('Controller'),
//     'HomeController' => class_exists('HomeController'),
//     'ProductController' => class_exists('ProductController'),
// ]);

// exit;
foreach ([
    ['/', 'HomeController', 'index'],
    ['/about', 'PageController', 'about'],
    ['/projects', 'PageController', 'projects'],
    ['/products', 'ProductController', 'index'],
    ['/services', 'ServiceController', 'index'],
    ['/blog', 'BlogController', 'index'],
    ['/contact-us', 'PageController', 'contact'],
] as [$path, $controller, $method]) {

    if (class_exists($controller) && method_exists($controller, $method)) {
        $router->get($path, [$controller, $method]);
    }
}

$router->get('/services/{slug}', [ServiceController::class, 'show']);

$router->get('/products/{slug}', [ProductController::class, 'show']);

// Contact form submit (protected with CSRF token)
$router->post('/contact-us', [LeadController::class, 'store'], [csrf_middleware()]);

$router->dispatch();
