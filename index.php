<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/helpers/ui.php';

$uri = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if (BASE_PATH !== '' && strpos($uri, BASE_PATH) === 0) {
    $uri = substr($uri, strlen(BASE_PATH));
}

$uri = trim($uri, '/');

if ($uri === '' || $uri === 'index.php') {
    $uri = 'home';
}

if (substr($uri, -4) === '.php') {
    $uri = substr($uri, 0, -4);
}

$uri = preg_replace('/[^a-z0-9\-\/]/i', '', $uri);

if ($uri === '') {
    $uri = 'home';
}

$page = __DIR__ . '/views/pages/' . $uri . '.php';

if (!is_file($page)) {
    http_response_code(404);
    $page = __DIR__ . '/views/pages/404.php';
}

ob_start();
require $page;
$content = ob_get_clean();

require __DIR__ . '/layout.php';
