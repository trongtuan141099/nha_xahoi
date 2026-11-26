<?php

function rows(string $sql, array $args = []): array
{
    $query = db()->prepare($sql);
    $query->execute($args);
    return $query->fetchAll();
}

function row(string $sql, array $args = []): ?array
{
    $query = db()->prepare($sql);
    $query->execute($args);
    return $query->fetch() ?: null;
}

function provinces(): array
{
    return rows('SELECT * FROM provinces ORDER BY name');
}

function project_statuses(): array
{
    return ['accepting' => 'Đang nhận hồ sơ', 'upcoming' => 'Sắp mở bán', 'closed' => 'Đã hết hạn',
        'under_construction' => 'Đang xây dựng', 'completed' => 'Đã hoàn thành', 'unconfirmed' => 'Đang cập nhật'];
}

function current_project_status(array $project): string
{
    $today = date('Y-m-d');
    if (in_array($project['status'], ['accepting', 'upcoming'], true)) {
        if ($project['application_end'] && $project['application_end'] < $today) {
            return 'closed';
        }
        if ($project['application_start'] && $project['application_start'] > $today) {
            return 'upcoming';
        }
        if ($project['application_start'] || $project['status'] === 'accepting') {
            return 'accepting';
        }
    }
    return $project['status'];
}

function project_list(?array $province, string $status, string $term, bool $featured, int $page, int $size = 12): array
{
    $conditions = ['p.published_at <= CURRENT_TIMESTAMP'];
    $args = [];
    if ($province) {
        $conditions[] = '(r.id = ? OR r.parent_id = ?)';
        $args[] = $province['id'];
        $args[] = $province['id'];
    }
    if ($status !== '') {
        $today = db()->quote(date('Y-m-d'));
        $conditions[] = "(CASE
            WHEN p.status IN ('upcoming','accepting') AND p.application_end < $today THEN 'closed'
            WHEN p.status IN ('upcoming','accepting') AND p.application_start > $today THEN 'upcoming'
            WHEN p.status IN ('upcoming','accepting') AND p.application_start <= $today THEN 'accepting'
            ELSE p.status END) = ?";
        $args[] = $status;
    }
    if ($term !== '') {
        $connection = db();
        if (method_exists($connection, 'createFunction')) {
            $connection->createFunction('noxh_fold', 'fold_vietnamese', 1);
        } else {
            $connection->sqliteCreateFunction('noxh_fold', 'fold_vietnamese', 1);
        }
        $needle = fold_vietnamese($term);
        $conditions[] = '(instr(noxh_fold(p.name),?) > 0 OR instr(noxh_fold(p.locality),?) > 0 OR instr(noxh_fold(r.name),?) > 0)';
        array_push($args, $needle, $needle, $needle);
    }
    if ($featured) {
        $conditions[] = 'p.is_featured = 1';
    }
    $from = ' FROM projects p JOIN provinces r ON r.id=p.province_id WHERE ' . implode(' AND ', $conditions);
    return listing($from, 'p.*, r.name AS province_name, r.slug AS province_slug',
        'p.published_at DESC, p.id DESC', $args, $page, $size);
}

function listing(string $from, string $select, string $order, array $args, int $page, int $size): array
{
    $total = (int) row('SELECT COUNT(*) AS total' . $from, $args)['total'];
    $pages = max(1, (int) ceil($total / $size));
    if ($page > $pages) {
        not_found();
    }
    $offset = ($page - 1) * $size;
    return ['items' => rows("SELECT $select $from ORDER BY $order LIMIT $size OFFSET $offset", $args),
        'page' => $page, 'pages' => $pages, 'total' => $total];
}

function public_ads(): array
{
    return array_column(rows('SELECT placement, snippet FROM ads_settings WHERE is_enabled=1 AND snippet IS NOT NULL'),
        'snippet', 'placement');
}
