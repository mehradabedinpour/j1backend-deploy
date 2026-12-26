<?php
declare(strict_types=1);

require __DIR__ . '/app/database.php';
require __DIR__ . '/app/http.php';
require __DIR__ . '/app/actions.php';
require __DIR__ . '/app/layout.php';
require __DIR__ . '/app/middleware.php';
require __DIR__ . '/app/routes.php';

$page = query_string('page') ?: 'home';
$request = new Request($page, $_SERVER['REQUEST_METHOD'], ROUTES[$page] ?? null);

try {
    dispatch($request);
} catch (Throwable $exception) {
    error_log((string) $exception);
    render_http_error($request, 500, 'error');
}
