<?php

function dispatch(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');

    $requestPath = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
    $base = app_config()['base_path'];
    if ($base !== '' && $requestPath !== $base && strncmp($requestPath, $base . '/', strlen($base) + 1) !== 0) {
        not_found();
    }
    $path = substr($requestPath, strlen($base)) ?: '/';
    if ($path[0] !== '/' || strpos($path, '//') !== false || strpos($path, '\\') !== false) {
        not_found();
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($path === '/index.php' || ($path !== '/' && substr($path, -1) === '/')) {
        $canonical = $path === '/index.php' ? '/' : (rtrim($path, '/') ?: '/');
        $query = $_SERVER['QUERY_STRING'] ?? '';
        redirect($canonical . ($query !== '' ? '?' . $query : ''), 308);
        return;
    }

    if ($path === '/admin' || strpos($path, '/admin/') === 0) {
        require __DIR__ . '/controllers/AdminController.php';
        admin_dispatch($path, $method);
        return;
    }

    if (!in_array($method, ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        throw new HttpError('Phương thức yêu cầu không được hỗ trợ.', 405);
    }

    $static = [
        '/' => 'home_page',
        '/cam-nang' => 'guide_index',
        '/cong-cu/tinh-lai-vay-noxh' => 'loan_page',
        '/cong-cu/kiem-tra-dieu-kien' => 'eligibility_page',
        '/robots.txt' => 'robots_page',
        '/sitemap.xml' => 'sitemap_page',
    ];
    if (isset($static[$path])) {
        $static[$path]();
        return;
    }
    if (isset(legal_pages()[$path])) {
        legal_page($path);
        return;
    }
    if (preg_match('~^/(du-an|tinh-thanh|cam-nang)/([a-z0-9]+(?:-[a-z0-9]+)*)$~D', $path, $matches)) {
        $handlers = ['du-an' => 'project_page', 'tinh-thanh' => 'province_page', 'cam-nang' => 'guide_detail'];
        $handlers[$matches[1]]($matches[2]);
        return;
    }
    not_found();
}
