<?php

declare(strict_types=1);

require dirname(__DIR__) . '/config.php';
require __DIR__ . '/services/Seo.php';
require __DIR__ . '/services/Slug.php';
require __DIR__ . '/services/Traffic.php';
require __DIR__ . '/repositories/Catalog.php';
require __DIR__ . '/controllers/PublicController.php';
require __DIR__ . '/routes.php';

final class HttpError extends RuntimeException {}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    return app_config()['base_path'] . $path;
}

function absolute_url(string $path = '/'): string
{
    return app_config()['base_url'] . $path;
}

function input(array $source, string $key, string $default = ''): string
{
    return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : $default;
}

function redirect(string $path, int $code = 303): void
{
    header('Location: ' . url($path), true, $code);
}

function render(string $view, array $data = []): void
{
    $data += ['title' => 'An Cư NOXH', 'description' => '', 'path' => null, 'scripts' => [],
        'crumbs' => [], 'schema' => [], 'ads' => [], 'admin' => false, 'noindex' => false, 'image' => null,
        'openGraphType' => 'website'];
    extract($data, EXTR_SKIP);
    $viewRoot = dirname(__DIR__) . '/views';
    ob_start();
    try {
        require $viewRoot . '/' . $view . '.php';
        $content = ob_get_clean();
    } catch (Throwable $error) {
        ob_end_clean();
        throw $error;
    }
    header('Content-Type: text/html; charset=UTF-8');
    require $viewRoot . '/layouts/main.php';
}

function error_page(int $status, string $message): void
{
    http_response_code($status);
    header('X-Robots-Tag: noindex');
    try {
        render('errors/error', ['title' => $status === 404 ? 'Không tìm thấy trang' : 'Không thể mở trang',
            'message' => $message, 'status' => $status, 'noindex' => true]);
    } catch (Throwable $error) {
        echo 'Không thể mở trang.';
    }
}

function not_found(): void
{
    throw new HttpError('Trang hoặc nội dung bạn tìm hiện không có.', 404);
}
