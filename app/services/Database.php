<?php

const NOXH_SQLITE_VERSION = 2;

function sqlite_path(): string
{
    $path = noxh_env('NOXH_SQLITE_PATH', dirname(__DIR__, 2) . '/storage/nha_xahoi.sqlite');
    $normalized = str_replace('\\', '/', $path);
    if (!preg_match('~^(?:[a-zA-Z]:/|/).+\.(?:sqlite3?|db)$~iD', $normalized)
        || strlen($path) > 4096 || str_contains($path, chr(0))) {
        throw new RuntimeException('NOXH_SQLITE_PATH cần là đường dẫn tuyệt đối tới tệp SQLite.');
    }
    return $path;
}

function sqlite_open(string $path): PDO
{
    $directory = dirname($path);
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Không tạo được thư mục lưu trữ SQLite.');
    }
    $driver = class_exists('Pdo\\Sqlite') ? 'Pdo\\Sqlite' : PDO::class;
    $connection = new $driver('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $connection->exec('PRAGMA busy_timeout = 3000');
    $connection->exec('PRAGMA foreign_keys = ON');
    return $connection;
}

function sqlite_write(PDO $connection, callable $operation)
{
    $connection->exec('BEGIN IMMEDIATE');
    try {
        $result = $operation($connection);
        $connection->exec('COMMIT');
        return $result;
    } catch (Throwable $error) {
        try {
            $connection->exec('ROLLBACK');
        } catch (PDOException $rollbackError) {
            // SQLite may already have rolled back an interrupted write.
        }
        throw $error;
    }
}

function sqlite_load_sql(PDO $connection, string $relativePath): void
{
    $sql = file_get_contents(dirname(__DIR__, 2) . '/' . $relativePath);
    if ($sql === false) {
        throw new RuntimeException('Thiếu tệp khởi tạo SQLite.');
    }
    $connection->exec($sql);
}

function sqlite_init(PDO $connection): void
{
    $version = (int) $connection->query('PRAGMA user_version')->fetchColumn();
    if ($version === NOXH_SQLITE_VERSION) {
        return;
    }
    if (!in_array($version, [0, 1], true)) {
        throw new RuntimeException('Phiên bản tệp SQLite không tương thích.');
    }

    sqlite_write($connection, static function (PDO $connection): void {
        $version = (int) $connection->query('PRAGMA user_version')->fetchColumn();
        if ($version === 0) {
            sqlite_load_sql($connection, 'database.sql');
            sqlite_load_sql($connection, 'storage/seed.sql');
        } elseif ($version === 1) {
            $connection->exec('ALTER TABLE admins ADD COLUMN must_change_password INTEGER NOT NULL DEFAULT 0
                CHECK (must_change_password IN (0,1))');
        } elseif ($version !== NOXH_SQLITE_VERSION) {
            throw new RuntimeException('Phiên bản tệp SQLite không tương thích.');
        }
        $connection->exec('PRAGMA user_version = ' . NOXH_SQLITE_VERSION);
    });
}

function sqlite_unique_violation(PDOException $error, string $column): bool
{
    return (int) ($error->errorInfo[1] ?? 0) === 19
        && ($error->errorInfo[2] ?? '') === 'UNIQUE constraint failed: ' . $column;
}
