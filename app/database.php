<?php
declare(strict_types=1);

require_once __DIR__ . '/catalog.php';

function database(): PDO
{
    static $connection;
    if ($connection !== null) {
        return $connection;
    }
    $url = getenv('DATABASE_URL');
    if ($url) {
        $parts = parse_url($url);
        if (!$parts || !in_array($parts['scheme'] ?? '', ['postgres', 'postgresql'], true)
            || empty($parts['host']) || empty($parts['path']) || !isset($parts['user'])) {
            throw new RuntimeException('DATABASE_URL must be a PostgreSQL connection URL.');
        }
        $dsn = 'pgsql:host=' . $parts['host'] . ';port=' . ($parts['port'] ?? 5432)
            . ';dbname=' . rawurldecode(ltrim($parts['path'], '/'))
            . ';sslmode=verify-full;sslrootcert=/etc/ssl/certs/ca-certificates.crt';
        $db = new PDO($dsn, rawurldecode($parts['user']), rawurldecode($parts['pass'] ?? ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            // Send parameters without named statements on Neon's transaction pool.
            PDO::PGSQL_ATTR_DISABLE_PREPARES => true,
        ]);
        $db->beginTransaction();
        try {
            $db->exec('SELECT pg_advisory_xact_lock(72101427)');
            $db->exec('CREATE TABLE IF NOT EXISTS app_migrations (version INTEGER PRIMARY KEY)');
            if (!(int) $db->query('SELECT COUNT(*) FROM app_migrations WHERE version = 1')->fetchColumn()) {
                $schema = file_get_contents(__DIR__ . '/schema-postgres.sql');
                if ($schema === false || trim($schema) === '') {
                    throw new RuntimeException('PostgreSQL schema is missing or empty.');
                }
                // This schema contains only simple, semicolon-terminated DDL.
                foreach (explode(';', $schema) as $statement) {
                    if (trim($statement) !== '') {
                        $db->exec($statement);
                    }
                }
                seed_catalog($db);
                $db->exec('INSERT INTO app_migrations (version) VALUES (1)');
            }
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
        return $connection = $db;
    }
    if (getenv('RENDER') === 'true') {
        throw new RuntimeException('DATABASE_URL is required on Render.');
    }
    $path = getenv('ARTAN_DB_PATH') ?: dirname(__DIR__) . '/storage/artan.sqlite';
    if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0750, true) && !is_dir(dirname($path))) {
        throw new RuntimeException('Cannot create the database directory.');
    }
    $db = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $db->exec('PRAGMA busy_timeout = 5000; PRAGMA foreign_keys = ON;');
    if ((int) $db->query('PRAGMA user_version')->fetchColumn() < 2) {
        $db->exec('BEGIN IMMEDIATE');
        try {
            $version = (int) $db->query('PRAGMA user_version')->fetchColumn();
            if ($version === 0) {
                $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
                seed_catalog($db);
            }
            if ($version < 2) {
                $db->exec(file_get_contents(__DIR__ . '/migration-2.sql'));
                $db->exec('PRAGMA user_version = 2');
            }
            $db->exec('COMMIT');
        } catch (Throwable $exception) {
            $db->exec('ROLLBACK');
            throw $exception;
        }
    }
    return $connection = $db;
}

function row(PDO $db, string $sql, array $parameters = []): ?array
{
    $statement = $db->prepare($sql);
    $statement->execute($parameters);
    $record = $statement->fetch();
    $statement->closeCursor();
    return $record === false ? null : $record;
}

function rows(PDO $db, string $sql, array $parameters = []): array
{
    $statement = $db->prepare($sql);
    $statement->execute($parameters);
    return $statement->fetchAll();
}

function write(PDO $db, string $sql, array $parameters): int
{
    $statement = $db->prepare($sql);
    $statement->execute($parameters);
    return $statement->rowCount();
}
