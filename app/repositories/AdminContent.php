<?php

function admin_fields(string $type): array
{
    $common = [
        'slug' => ['Đường dẫn (slug)', 'text', 180], 'excerpt' => ['Mô tả ngắn', 'textarea', 500],
        'body_html' => ['Nội dung HTML', 'html', 100000],
        'cover_image_alt' => ['Mô tả ảnh (alt)', 'text', 220],
        'meta_title' => ['Meta Title', 'text', 160], 'meta_description' => ['Meta Description', 'textarea', 320],
    ];
    if ($type === 'posts') {
        return ['title' => ['Tiêu đề bài viết', 'text', 220]] + $common;
    }
    return [
        'name' => ['Tên dự án', 'text', 220], 'province_id' => ['Tỉnh / thành', 'province', 10],
        'locality' => ['Phường / xã', 'text', 180], 'address' => ['Địa chỉ', 'text', 255],
        'developer' => ['Chủ đầu tư', 'text', 220], 'status' => ['Trạng thái', 'status', 32],
        'price_per_m2_min_vnd' => ['Giá dự kiến thấp nhất/m² (VNĐ)', 'number', 1000000000000],
        'price_per_m2_max_vnd' => ['Giá dự kiến cao nhất/m² (VNĐ)', 'number', 1000000000000],
        'calculator_price_vnd' => ['Giá căn dùng để điền vào công cụ (VNĐ)', 'number', 1000000000000],
        'unit_count' => ['Số căn NOXH', 'number', 4294967295],
        'application_start' => ['Bắt đầu nhận hồ sơ', 'date', 10], 'application_end' => ['Hạn nhận hồ sơ', 'date', 10],
        'source_url' => ['URL nguồn công bố', 'url', 1024], 'source_checked_on' => ['Ngày đối chiếu nguồn', 'date', 10],
        'is_featured' => ['Hiển thị trong dự án nổi bật', 'checkbox', 1],
    ] + $common;
}

function validate_admin_fields(string $type, array $fields): array
{
    $required = ['name', 'title', 'locality', 'province_id', 'status', 'excerpt', 'body_html'];
    $data = [];
    $errors = [];
    foreach ($fields as $key => [$label, $format, $limit]) {
        $value = input($_POST, $key);
        if ($format === 'checkbox') {
            $data[$key] = (int) ($value === '1');
            continue;
        }
        $data[$key] = $value !== '' ? $value : null;
        if ($value === '') {
            if (in_array($key, $required, true)) {
                $errors[] = 'Cần nhập ' . mb_strtolower($label) . '.';
            }
            continue;
        }
        if (!mb_check_encoding($value, 'UTF-8')) {
            $errors[] = 'Dữ liệu không hợp lệ ở trường ' . $label . '.';
            continue;
        }
        if ($format === 'number') {
            $number = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $limit]]);
            if ($number === false) {
                $errors[] = $label . ' phải là số nguyên dương trong phạm vi cho phép.';
            }
        } elseif (mb_strlen($value) > $limit) {
            $errors[] = $label . ' vượt quá ' . $limit . ' ký tự.';
        } elseif ($format === 'date') {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            if (!$date || $date->format('Y-m-d') !== $value || $value < '1000-01-01') {
                $errors[] = $label . ' không hợp lệ.';
            }
        } elseif ($format === 'url' && !http_link($value)) {
            $errors[] = 'URL nguồn phải bắt đầu bằng http:// hoặc https://.';
        } elseif ($format === 'status' && !isset(project_statuses()[$value])) {
            $errors[] = 'Trạng thái không hợp lệ.';
        } elseif ($format === 'province' && (!ctype_digit($value) || !row('SELECT id FROM provinces WHERE id=?', [$value]))) {
            $errors[] = 'Tỉnh / thành không hợp lệ.';
        } elseif ($format === 'html') {
            [$safe] = article_body($value);
            if (trim(html_entity_decode(strip_tags($safe), ENT_QUOTES | ENT_HTML5, 'UTF-8')) === '') {
                $errors[] = 'Nội dung cần có văn bản hiển thị.';
            } else {
                $data[$key] = $safe;
            }
        }
    }

    if ($data['slug'] && !preg_match('~^[a-z0-9]+(?:-[a-z0-9]+)*$~D', $data['slug'])) {
        $errors[] = 'Slug chỉ gồm chữ thường không dấu, số và dấu gạch nối.';
    }
    if ($type === 'projects') {
        if ($data['price_per_m2_max_vnd'] !== null && ($data['price_per_m2_min_vnd'] === null
            || (int) $data['price_per_m2_min_vnd'] > (int) $data['price_per_m2_max_vnd'])) {
            $errors[] = 'Nhập giá thấp nhất trước và kiểm tra thứ tự hai mức giá.';
        }
        if ($data['application_start'] && $data['application_end'] && $data['application_start'] > $data['application_end']) {
            $errors[] = 'Hạn nhận hồ sơ phải từ ngày bắt đầu trở đi.';
        }
    }
    return [$data, $errors];
}

function admin_item(string $type, ?int $id): ?array
{
    if ($id === null) {
        return null;
    }
    $item = row("SELECT * FROM $type WHERE id=?", [$id]);
    if (!$item) {
        not_found();
    }
    return $item;
}

function save_admin_item(string $type, ?int $id, array $data, ?string $file, bool $remove, bool $publish): void
{
    $automatic = $data['slug'] === null;
    $slug = $data['slug'] ?? vietnamese_slug($data[$type === 'projects' ? 'name' : 'title']);
    $slug = $slug !== '' ? $slug : 'noi-dung';

    for ($attempt = 0; $attempt < 10; $attempt++) {
        try {
            $data['slug'] = $attempt === 0 ? $slug : $slug . '-' . ($attempt + 1);
            $retiredCover = sqlite_write(db(), static function (PDO $connection) use ($type, $id, $data, $file, $remove, $publish): ?string {
                $current = admin_item($type, $id);
                $old = $current['cover_image_path'] ?? null;
                $data['cover_image_path'] = $file ?? ($remove ? null : $old);
                $data['published_at'] = $publish ? ($current['published_at'] ?? gmdate('Y-m-d H:i:s')) : null;
                $columns = array_keys($data);
                if ($id === null) {
                    $placeholders = implode(',', array_fill(0, count($columns), '?'));
                    $query = $connection->prepare("INSERT INTO $type (" . implode(',', $columns) . ") VALUES ($placeholders)");
                    $query->execute(array_values($data));
                } else {
                    $assignments = implode('=?,', $columns) . '=?';
                    $query = $connection->prepare("UPDATE $type SET $assignments, updated_at=CURRENT_TIMESTAMP WHERE id=?");
                    $query->execute(array_merge(array_values($data), [$id]));
                }
                return $old !== $data['cover_image_path'] ? $old : null;
            });
            cleanup_cover($retiredCover);
            return;
        } catch (PDOException $error) {
            if (!sqlite_unique_violation($error, $type . '.slug')) {
                throw $error;
            }
            if (!$automatic) {
                throw new InvalidArgumentException('Slug đã được sử dụng.');
            }
        }
    }
    throw new InvalidArgumentException('Không tạo được slug duy nhất. Vui lòng nhập slug khác.');
}

function delete_admin_item(string $type, int $id): void
{
    $cover = sqlite_write(db(), static function (PDO $connection) use ($type, $id): ?string {
        $item = admin_item($type, $id);
        $query = $connection->prepare("DELETE FROM $type WHERE id=?");
        $query->execute([$id]);
        return $item['cover_image_path'];
    });
    cleanup_cover($cover);
}
