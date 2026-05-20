<?php
// Simple front controller pattern
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);

// Basic routing
if ($path === '/health') {
    http_response_code(200);
    echo "OK";
    exit;
} elseif ($path === '/' || $path === '/index.php') {
    require_once __DIR__ . '/views/home.php';
} elseif ($path === '/cotizador') {
    require_once __DIR__ . '/views/cotizador.php';
} elseif ($path === '/formatos') {
    require_once __DIR__ . '/views/formatos.php';
} elseif ($path === '/aviso-privacidad') {
    require_once __DIR__ . '/views/aviso_privacidad.php';
} else {
    // Return 404 for any other non-static route
    http_response_code(404);
    echo "404 Not Found";
}
