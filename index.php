<?php

$route = $_GET['route'] ?? 'home';
$slug  = $_GET['slug'] ?? null;

switch ($route) {

    case 'products':
        // Load all products
        break;

    case 'product-category':
        // Load product category
        break;

    case 'product-details':
        // Load individual product
        break;

    case 'services':
        // Load all services
        break;

    case 'service-category':
        // Load service category
        break;

    case 'service-details':
        // Load individual service
        break;

    case 'blog':
        // Load blog listing
        break;

    case 'blog-category':
        // Load blog category
        break;

    case 'blog-details':
        // Load individual blog
        break;

    default:
        http_response_code(404);
        include '404.php';
        break;
}