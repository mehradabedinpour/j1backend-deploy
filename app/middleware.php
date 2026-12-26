<?php
declare(strict_types=1);

final class Request
{
    public ?array $user = null;
    public array $errors = [];

    public function __construct(
        public readonly string $page,
        public readonly string $method,
        public readonly ?array $route,
    ) {
    }
}

function dispatch(Request $request): void
{
    $handler = handle_request(...);
    foreach (['require_csrf', 'require_access', 'load_session', 'require_route', 'secure_response'] as $middleware) {
        $next = $handler;
        $handler = static fn (Request $request) => $middleware($request, $next);
    }
    $handler($request);
}

function secure_response(Request $request, callable $next): void
{
    header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: private, no-cache');
    $next($request);
}

function require_route(Request $request, callable $next): void
{
    if (!$request->route) {
        render_http_error($request, 404, 'missing');
        return;
    }
    $allowed = isset($request->route['title']) ? ['GET', 'HEAD'] : [];
    if ($request->route['post'] ?? false) {
        $allowed[] = 'POST';
    }
    if (!in_array($request->method, $allowed, true)) {
        header('Allow: ' . implode(', ', $allowed));
        render_http_error($request, 405, 'method');
        return;
    }
    $next($request);
}

function load_session(Request $request, callable $next): void
{
    $hasCookie = is_string($_COOKIE[session_name()] ?? null);
    if ($hasCookie || ($request->method !== 'HEAD' && session_form($request))) {
        start_session();
        if (isset($_SESSION['user_id'])) {
            $request->user = request_user(database());
        }
    }
    try {
        $next($request);
    } finally {
        close_session();
    }
}

function require_access(Request $request, callable $next): void
{
    $access = $request->route['access'] ?? 'public';
    if (in_array($access, ['member', 'admin'], true) && !$request->user) {
        redirect('login');
    }
    if ($access === 'admin' && $request->user['role'] !== 'admin') {
        render_http_error($request, 403, 'forbidden');
        return;
    }
    if ($access === 'guest' && $request->user) {
        redirect($request->user['role'] === 'admin' ? 'admin' : 'account');
    }
    $next($request);
}

function require_csrf(Request $request, callable $next): void
{
    if ($request->method === 'POST' && !hash_equals(csrf_token(), submitted('csrf'))) {
        if ($request->page === 'logout') {
            render_http_error($request, 403, 'forbidden');
            return;
        }
        http_response_code(403);
        $request->errors[] = 'اعتبار فرم پایان یافته است. دوباره تلاش کنید.';
    }
    $next($request);
}

function session_form(Request $request): bool
{
    return ($request->route['post'] ?? false) || ($request->route['form'] ?? false);
}
