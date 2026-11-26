<?php

declare(strict_types=1);

require __DIR__ . '/app/services/Database.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');

function noxh_env(string $name, string $default = ''): string
{
    $value = getenv($name);

    return $value === false ? $default : $value;
}

function detected_app_url(): string
{
    if (PHP_SAPI === 'cli') {
        return 'http://localhost/nha_xahoi';
    }

    // Apache giữ đường dẫn tới index.php trong SCRIPT_NAME sau khi viết lại URL.
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $path = preg_match('~^((?:/[a-zA-Z0-9_-]+)*)/index\.php$~D', $script, $match) ? $match[1] : '';
    $authority = strtolower($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost');
    if (!preg_match('~^([a-z0-9][a-z0-9.-]*|\[::1\])(?::[0-9]{1,5})?$~D', $authority, $match)) {
        throw new RuntimeException('Tên máy chủ không hợp lệ.');
    }

    $isLocal = in_array($match[1], ['localhost', '127.0.0.1', '[::1]'], true);
    $secure = in_array(strtolower($_SERVER['HTTPS'] ?? ''), ['on', '1'], true)
        || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
    return ($isLocal && !$secure ? 'http://' : 'https://') . $authority . $path;
}

/** @return array{base_url: string, base_path: string} */
function app_config(): array
{
    static $config = null;

    if ($config === null) {
        $configuredUrl = noxh_env('NOXH_APP_URL');
        $baseUrl = $configuredUrl === '' ? detected_app_url() : rtrim($configuredUrl, '/');
        $parts = parse_url($baseUrl);
        $scheme = $parts['scheme'] ?? '';
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        $isLocal = in_array($host, ['localhost', '127.0.0.1', '[::1]'], true);

        if (
            filter_var($baseUrl, FILTER_VALIDATE_URL) === false
            || ($scheme !== 'https' && !($scheme === 'http' && $isLocal))
            || isset($parts['query']) || isset($parts['fragment']) || isset($parts['user']) || isset($parts['pass'])
            || !preg_match('~^(?:/[a-zA-Z0-9_-]+)*$~D', $path)
        ) {
            throw new RuntimeException('NOXH_APP_URL không hợp lệ.');
        }

        $config = ['base_url' => $baseUrl, 'base_path' => $path];
    }

    return $config;
}

function db(): PDO
{
    static $connection = null;

    if ($connection === null) {
        try {
            $pdo = sqlite_open(sqlite_path());
            sqlite_init($pdo);
        } catch (PDOException $exception) {
            error_log('NOXH database connection failed (code ' . $exception->getCode() . ').');
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu.');
        }

        $connection = $pdo;
    }

    return $connection;
}
