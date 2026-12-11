<?php

if (getenv('APP_ENV') !== 'production') {
    fwrite(STDERR, "Set APP_ENV=production before running this probe.\n");
    exit(2);
}

$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/_dev/route-test';
ob_start();
require dirname(__DIR__) . '/index.php';
$body = ob_get_clean();

if (http_response_code() !== 404 || str_contains($body, 'Routing is working')) {
    fwrite(STDERR, "Development diagnostics were registered in production.\n");
    exit(1);
}

echo "PASS: Development diagnostics are absent in production.\n";
