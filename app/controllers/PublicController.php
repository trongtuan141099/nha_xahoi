<?php

require __DIR__ . '/../services/Content.php';

function vn_number($value): string
{
    return number_format((float) $value, 0, ',', '.');
}

function display_date(string $date): string
{
    if (strlen($date) === 10) {
        return substr($date, 8, 2) . '/' . substr($date, 5, 2) . '/' . substr($date, 0, 4);
    }
    return (new DateTimeImmutable($date, new DateTimeZone('UTC')))
        ->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'))->format('d/m/Y');
}

function project_price(array $item): string
{
    if ($item['price_per_m2_min_vnd'] === null) {
        return 'Đang cập nhật';
    }
    $low = vn_number($item['price_per_m2_min_vnd']);
    $high = $item['price_per_m2_max_vnd'];
    return $low . ($high !== null && (string) $high !== (string) $item['price_per_m2_min_vnd']
        ? ' – ' . vn_number($high) : '') . ' ₫';
}

function project_dates(array $item): string
{
    $start = $item['application_start'];
    $end = $item['application_end'];
    if ($start && $end) {
        return display_date($start) . ' – ' . display_date($end);
    }
    return $start ? 'Từ ' . display_date($start) : ($end ? 'Đến ' . display_date($end) : 'Đang cập nhật');
}

function article_markup(string $body, ?string $ad): string
{
    if ($ad === null) {
        return $body;
    }
    $space = '<div class="ad-space">' . $ad . '</div>';
    $position = strpos($body, '<h2 id="muc-2"');
    return $position === false ? $body . $space : substr_replace($body, $space, $position, 0);
}

function page_number(): int
{
    $value = input($_GET, 'trang', '1');
    if (!preg_match('~^[1-9][0-9]{0,6}$~D', $value)) {
        not_found();
    }
    return (int) $value;
}

function query_path(string $path, array $values): string
{
    $query = http_build_query(array_filter($values, static fn($value) => $value !== '' && $value !== null));
    return $query === '' ? $path : $path . '?' . $query;
}

function public_page(string $view, array $data): void
{
    record_pageview(explode('?', $data['path'], 2)[0]);
    try {
        $data['ads'] = public_ads();
    } catch (PDOException | RuntimeException $error) {
        $data['ads'] = [];
    }
    render($view, $data);
}

function home_page(): void
{
    $regions = provinces();
    $keyed = array_column($regions, null, 'slug');
    $regionSlug = input($_GET, 'tinh');
    $term = mb_substr(input($_GET, 'q'), 0, 120);
    $status = input($_GET, 'trang-thai');
    if (($regionSlug !== '' && !isset($keyed[$regionSlug]))
        || ($status !== '' && !isset(project_statuses()[$status]))) {
        not_found();
    }
    $isFiltered = $regionSlug !== '' || $term !== '' || $status !== '';
    $page = page_number();
    $filters = ['q' => $term, 'tinh' => $regionSlug, 'trang-thai' => $status];
    $projects = project_list($keyed[$regionSlug] ?? null, $status, $term, !$isFiltered, $page);
    $guides = rows('SELECT title,slug,excerpt,published_at FROM posts WHERE published_at <= CURRENT_TIMESTAMP
        ORDER BY published_at DESC,id DESC LIMIT 3');
    public_page('home', compact('regions', 'projects', 'guides', 'filters', 'isFiltered') + [
        'title' => 'Tra cứu dự án nhà ở xã hội (NOXH)',
        'description' => 'Tra cứu dự án nhà ở xã hội theo tỉnh thành, xem giá và lịch nhận hồ sơ đã công bố. Kiểm tra điều kiện mua, chuẩn bị giấy tờ và tính khoản vay.',
        'path' => query_path('/', ['trang' => !$isFiltered && $page > 1 ? $page : null]),
        'paginationPath' => '/', 'noindex' => $isFiltered,
        'image' => '/assets/img/city.webp',
        'schema' => !$isFiltered && $page === 1 ? homepage_schema() : [],
    ]);
}

function province_page(string $slug): void
{
    $province = row('SELECT * FROM provinces WHERE slug=?', [$slug]);
    if (!$province) {
        not_found();
    }
    $status = input($_GET, 'trang-thai');
    if ($status !== '' && !isset(project_statuses()[$status])) {
        not_found();
    }
    $page = page_number();
    $path = '/tinh-thanh/' . $slug;
    $projects = project_list($province, $status, '', false, $page);
    $crumbs = [['Trang chủ', '/'], [$province['name'], $path]];
    $children = rows('SELECT slug,name FROM provinces WHERE parent_id=? ORDER BY name', [$province['id']]);
    public_page('projects/province', compact('province', 'projects', 'crumbs', 'children', 'status') + [
        'title' => $province['meta_title'] ?: 'Nhà ở xã hội tại ' . $province['name'],
        'description' => $province['meta_description'] ?: 'Tra cứu dự án nhà ở xã hội tại ' . $province['name'] . '.',
        'path' => query_path($path, ['trang' => $status === '' && $page > 1 ? $page : null]),
        'paginationPath' => $path, 'filters' => ['trang-thai' => $status], 'noindex' => $status !== '' || $projects['total'] === 0,
        'schema' => [breadcrumb_schema($crumbs)],
    ]);
}

function project_page(string $slug): void
{
    $project = row('SELECT p.*, r.name AS province_name,r.slug AS province_slug
        FROM projects p JOIN provinces r ON r.id=p.province_id WHERE p.slug=? AND p.published_at <= CURRENT_TIMESTAMP', [$slug]);
    if (!$project) {
        not_found();
    }
    $path = '/du-an/' . $slug;
    $crumbs = [['Trang chủ', '/'], [$project['province_name'], '/tinh-thanh/' . $project['province_slug']], [$project['name'], $path]];
    [$body, $toc] = article_body($project['body_html']);
    $image = content_image($project['cover_image_path']);
    $loanPath = query_path('/cong-cu/tinh-lai-vay-noxh', ['gia' => $project['calculator_price_vnd']]);
    public_page('projects/detail', compact('project', 'crumbs', 'body', 'toc', 'image', 'loanPath', 'path') + [
        'title' => $project['meta_title'] ?: $project['name'],
        'description' => $project['meta_description'] ?: $project['excerpt'],
        'openGraphType' => 'article',
        'schema' => [breadcrumb_schema($crumbs), article_schema($project, $project['name'], $path, $image)],
    ]);
}

function guide_index(): void
{
    $page = page_number();
    $guides = listing(' FROM posts WHERE published_at <= CURRENT_TIMESTAMP', '*', 'published_at DESC,id DESC', [], $page, 12);
    $crumbs = [['Trang chủ', '/'], ['Cẩm nang', '/cam-nang']];
    public_page('guides/index', compact('guides', 'crumbs') + [
        'title' => 'Hồ sơ và thủ tục mua nhà ở xã hội',
        'description' => 'Tìm hiểu hồ sơ mua nhà ở xã hội gồm những gì, cách đọc thông báo nhận hồ sơ và đối chiếu giấy tờ theo nhóm đối tượng.',
        'path' => query_path('/cam-nang', ['trang' => $page > 1 ? $page : null]),
        'paginationPath' => '/cam-nang', 'schema' => [breadcrumb_schema($crumbs)],
    ]);
}

function guide_detail(string $slug): void
{
    $post = row('SELECT * FROM posts WHERE slug=? AND published_at <= CURRENT_TIMESTAMP', [$slug]);
    if (!$post) {
        not_found();
    }
    $path = '/cam-nang/' . $slug;
    $crumbs = [['Trang chủ', '/'], ['Cẩm nang', '/cam-nang'], [$post['title'], $path]];
    [$body, $toc] = article_body($post['body_html']);
    $image = content_image($post['cover_image_path']);
    public_page('guides/detail', compact('post', 'path', 'crumbs', 'body', 'toc', 'image') + [
        'title' => $post['meta_title'] ?: $post['title'], 'description' => $post['meta_description'] ?: $post['excerpt'],
        'openGraphType' => 'article',
        'schema' => [breadcrumb_schema($crumbs), article_schema($post, $post['title'], $path, $image)],
    ]);
}

function loan_page(): void
{
    $path = '/cong-cu/tinh-lai-vay-noxh';
    $prefilled = filter_var(input($_GET, 'gia'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000000000]]);
    $crumbs = [['Trang chủ', '/'], ['Tính lãi vay NOXH', $path]];
    public_page('tools/loan', compact('path', 'crumbs', 'prefilled') + [
        'title' => 'Tính lãi vay nhà ở xã hội và tiền trả góp',
        'description' => 'Nhập giá căn hộ, tiền trả trước và lãi suất để tính tiền trả tháng đầu, tổng lãi và lịch trả nợ hằng tháng. So sánh hai cách trả góp và tải CSV.',
        'scripts' => ['https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js', '/assets/js/loan.js'],
        'schema' => [breadcrumb_schema($crumbs)],
    ]);
}

function eligibility_page(): void
{
    $path = '/cong-cu/kiem-tra-dieu-kien';
    $crumbs = [['Trang chủ', '/'], ['Kiểm tra điều kiện mua', $path]];
    public_page('tools/eligibility', compact('path', 'crumbs') + [
        'title' => 'Điều kiện mua nhà ở xã hội: Kiểm tra 5 bước',
        'description' => 'Kiểm tra sơ bộ điều kiện mua nhà ở xã hội theo nhóm đối tượng, tình trạng nhà ở và thu nhập. Xem danh sách giấy tờ cần chuẩn bị trong 5 bước.',
        'scripts' => ['/assets/js/eligibility.js'], 'schema' => [breadcrumb_schema($crumbs)],
    ]);
}

function legal_pages(): array
{
    return [
        '/gioi-thieu' => ['Giới thiệu', 'Thông tin về cổng tra cứu dự án và công cụ nhà ở xã hội.'],
        '/lien-he' => ['Liên hệ', 'Kênh góp ý và đề nghị cập nhật thông tin trên An Cư NOXH.'],
        '/chinh-sach-bao-mat' => ['Chính sách bảo mật', 'Cách website xử lý dữ liệu truy cập, cookie và dữ liệu công cụ.'],
        '/dieu-khoan-su-dung' => ['Điều khoản sử dụng', 'Điều kiện sử dụng nội dung và các công cụ trên An Cư NOXH.'],
        '/mien-tru-trach-nhiem' => ['Miễn trừ trách nhiệm', 'Phạm vi sử dụng thông tin dự án và kết quả công cụ.'],
    ];
}

function legal_page(string $path): void
{
    [$title, $description] = legal_pages()[$path];
    $crumbs = [['Trang chủ', '/'], [$title, $path]];
    public_page('pages/legal', compact('title', 'description', 'path', 'crumbs') + ['schema' => [breadcrumb_schema($crumbs)]]);
}

function robots_page(): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo "User-agent: *\nDisallow: " . url('/admin') . "\nSitemap: " . absolute_url('/sitemap.xml') . "\n";
}

function sitemap_page(): void
{
    header('Content-Type: application/xml; charset=UTF-8');
    $paths = array_fill_keys(array_merge(['/', '/cam-nang', '/cong-cu/tinh-lai-vay-noxh', '/cong-cu/kiem-tra-dieu-kien'],
        array_keys(legal_pages())), null);
    foreach (['provinces' => '/tinh-thanh/', 'projects' => '/du-an/', 'posts' => '/cam-nang/'] as $table => $prefix) {
        $sql = $table === 'provinces'
            ? 'SELECT r.slug, NULL AS lastmod FROM provinces r WHERE EXISTS (
                SELECT 1 FROM projects p JOIN provinces area ON area.id=p.province_id
                WHERE (area.id=r.id OR area.parent_id=r.id) AND p.published_at <= CURRENT_TIMESTAMP)'
            : "SELECT slug, max(updated_at,published_at) AS lastmod FROM $table WHERE published_at <= CURRENT_TIMESTAMP";
        foreach (rows($sql) as $item) {
            $paths[$prefix . $item['slug']] = $item['lastmod'];
        }
    }
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($paths as $path => $lastmod) {
        echo '<url><loc>' . e(absolute_url($path)) . '</loc>';
        if ($lastmod) {
            echo '<lastmod>' . e(utc_iso($lastmod)) . '</lastmod>';
        }
        echo '</url>';
    }
    echo '</urlset>';
}
