<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../app/database.php';

$email = strtolower(trim($argv[1] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php scripts/make-admin.php registered-email@example.com\n");
    exit(1);
}

$count = write(database(), "UPDATE users SET role = 'admin' WHERE email = ?", [$email]);
if (!$count) {
    fwrite(STDERR, "No account matches that email. Register it first.\n");
    exit(1);
}
echo "Administrator access granted.\n";
