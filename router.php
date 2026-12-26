<?php
declare(strict_types=1);

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
if ($path === '/index.html') {
    header('Location: /', true, 308);
    return true;
}
if ($path === '/' || $path === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}

$assetRoot = realpath(__DIR__ . '/assest');
$file = realpath(__DIR__ . $path);
if (str_starts_with($path, '/assest/') && $file !== false && is_file($file)
    && str_starts_with($file, $assetRoot . DIRECTORY_SEPARATOR)
    && preg_match('/\.(?:png|jpe?g|webp|woff2?|css|js)$/i', $file)) {
    return false;
}
http_response_code(404);
echo 'Not found';
