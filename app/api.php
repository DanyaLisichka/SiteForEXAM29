<?php
if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/api/places' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(405);
    echo '{"error":"Разрешён только GET"}';
    exit;
}
$router->add('GET', '/api/places', 'Api', 'places');
