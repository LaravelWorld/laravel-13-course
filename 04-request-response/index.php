<?php

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/posts') {
    header('Content-Type: text/html; charset=utf-8');
    echo "<h1>Posts</h1>\n";
    echo "<p>Method: {$method} | Path: {$path}</p>\n";
} else {
    http_response_code(404);
    echo "<h1>Not Found</h1>\n";
    echo "<p>Path: {$path}</p>\n";
}
