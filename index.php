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

foreach ([
    ['/', 'HomeController', 'index'],
    ['/products', 'ProductController', 'index'],
    ['/blog', 'BlogController', 'index'],
] as [$path, $controller, $method]) {
    // Feature controllers remain placeholders until their website work is authorized.
    if (class_exists($controller) && is_callable([$controller, $method])) {
        $router->get($path, [$controller, $method]);
    }
}
$router->dispatch();
