<?php
declare(strict_types=1);

function start_session(): void
{
    $https = getenv('FORCE_HTTPS') === '1' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['path' => site_path(), 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    ini_set('session.use_strict_mode', '1');
    if (!session_start()) {
        throw new RuntimeException('Session could not be opened.');
    }
}

function close_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
}

function site_path(): string
{
    static $path;
    return $path ??= rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
}

function url(string $page = 'home', array $params = []): string
{
    if ($page === 'home') {
        return site_path();
    }
    return site_path() . 'index.php?' . http_build_query(['page' => $page] + $params);
}

function asset(string $path): string
{
    return site_path() . 'assest/' . implode('/', array_map('rawurlencode', explode('/', $path)));
}

function redirect(string $page = 'home', array $params = []): never
{
    header('Location: ' . url($page, $params), true, 303);
    exit;
}

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function query_string(string $key): string
{
    return is_string($_GET[$key] ?? null) ? $_GET[$key] : '';
}

function submitted(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): void
{
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function request_user(PDO $db): ?array
{
    $id = $_SESSION['user_id'] ?? null;
    return $id ? row($db, 'SELECT id, name, email, role FROM users WHERE id = ?', [$id]) : null;
}

function sign_in(int $id): void
{
    session_regenerate_id(true);
    $_SESSION = ['user_id' => $id];
}

function sign_out(): void
{
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600, 'path' => $cookie['path'], 'secure' => $cookie['secure'],
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_destroy();
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function read_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function rate_allowed(PDO $db, string $scope, int $maximum, int $seconds, string $identity = ''): bool
{
    $bucket = intdiv(time(), $seconds) * $seconds;
    if ($db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql' && random_int(1, 100) === 1) {
        write($db, 'DELETE FROM rate_limits WHERE bucket < ?', [time() - 86400]);
    }
    $subject = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . "\n" . $identity);
    return row($db, 'INSERT INTO rate_limits (scope, subject, bucket, attempts) VALUES (?, ?, ?, 1)
        ON CONFLICT (scope, subject, bucket) DO UPDATE SET attempts = rate_limits.attempts + 1
        WHERE rate_limits.attempts < ? RETURNING attempts', [$scope, $subject, $bucket, $maximum]) !== null;
}

function within(string $value, int $minimum, int $maximum): bool
{
    if (!mb_check_encoding($value, 'UTF-8')) {
        return false;
    }
    $length = mb_strlen($value);
    return $length >= $minimum && $length <= $maximum;
}

function ascii_digits(string $value): string
{
    return str_replace(
        preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY),
        str_split('01234567890123456789'),
        $value
    );
}

function fa_number(int|string $value): string
{
    return str_replace(range(0, 9), preg_split('//u', '۰۱۲۳۴۵۶۷۸۹', -1, PREG_SPLIT_NO_EMPTY), (string) $value);
}
