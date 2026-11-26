<?php

require __DIR__ . '/../services/Auth.php';
require __DIR__ . '/../services/AdminRecovery.php';
require __DIR__ . '/../services/ProjectImage.php';
require __DIR__ . '/../repositories/AdminContent.php';

function admin_dispatch(string $path, string $method): void
{
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    header('X-Frame-Options: DENY');
    header("Content-Security-Policy: frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
    admin_session();
    $admin = active_admin();

    if ($path === '/admin/dang-ky') {
        admin_methods($method, ['GET', 'HEAD', 'POST']);
        $mode = admin_setup_mode();
        if (!admin_setup_open($mode)) {
            not_found();
        }
        admin_register_page($method, $mode);
        return;
    }
    if ($path === '/admin/khoi-phuc-mat-khau') {
        admin_methods($method, ['GET', 'HEAD', 'POST']);
        if ($admin) {
            redirect('/admin/doi-mat-khau');
            return;
        }
        if (!admin_recovery_available()) {
            not_found();
        }
        admin_recovery_page($method);
        return;
    }
    if (!$admin) {
        if (admin_setup_open(admin_setup_mode())) {
            redirect('/admin/dang-ky');
            return;
        }
        if ($path === '/admin/dang-nhap') {
            admin_methods($method, ['GET', 'HEAD', 'POST']);
            admin_login_page($method);
        } else {
            redirect('/admin/dang-nhap');
        }
        return;
    }

    if ($path === '/admin/dang-xuat') {
        admin_methods($method, ['POST']);
        verify_csrf();
        admin_clear();
        redirect('/admin/dang-nhap');
        return;
    }
    if ($path === '/admin/doi-mat-khau') {
        admin_methods($method, ['GET', 'HEAD', 'POST']);
        admin_password_page($method, $admin);
        return;
    }
    if ($admin['must_change_password'] || $path === '/admin/dang-nhap') {
        redirect($admin['must_change_password'] ? '/admin/doi-mat-khau' : '/admin');
        return;
    }
    if ($path === '/admin') {
        admin_methods($method, ['GET', 'HEAD']);
        admin_dashboard($admin);
        return;
    }
    if ($path === '/admin/quang-cao') {
        admin_methods($method, ['GET', 'HEAD', 'POST']);
        admin_ads($method);
        return;
    }
    if (!preg_match('~^/admin/(du-an|bai-viet)(?:/(them|[1-9][0-9]{0,17}/(?:sua|xoa)))?$~D', $path, $match)) {
        not_found();
    }
    $type = $match[1] === 'du-an' ? 'projects' : 'posts';
    $section = '/admin/' . $match[1];
    $mode = $match[2] ?? '';
    if ($mode === '') {
        admin_methods($method, ['GET', 'HEAD']);
        admin_content_list($type, $section);
        return;
    }
    $id = $mode === 'them' ? null : (int) $mode;
    if (substr($mode, -4) === '/xoa') {
        admin_methods($method, ['POST']);
        verify_csrf();
        delete_admin_item($type, $id);
        admin_flash('Đã xóa nội dung.');
        redirect($section);
        return;
    }
    admin_methods($method, ['GET', 'HEAD', 'POST']);
    admin_content_form($type, $section, $id, $method);
}

function admin_methods(string $method, array $allowed): void
{
    if (!in_array($method, $allowed, true)) {
        header('Allow: ' . implode(', ', $allowed));
        throw new HttpError('Phương thức yêu cầu không được hỗ trợ.', 405);
    }
}

function admin_view(string $view, array $data): void
{
    render('admin/' . $view, $data + ['admin' => true, 'flash' => take_flash()]);
}

function admin_login_page(string $method): void
{
    $email = '';
    $error = null;
    if ($method === 'POST') {
        verify_csrf();
        $email = input($_POST, 'email');
        $error = admin_login($email, admin_password_input('password'));
        if ($error === null) {
            redirect($_SESSION['admin_change_required'] ? '/admin/doi-mat-khau' : '/admin');
            return;
        }
    }
    admin_view('login', ['title' => 'Đăng nhập quản trị', 'email' => $email, 'error' => $error,
        'canRecover' => admin_recovery_available()]);
}

function admin_recovery_page(string $method): void
{
    $email = '';
    $error = null;
    if ($method === 'POST') {
        verify_csrf();
        $email = input($_POST, 'email');
        $password = admin_password_input('password');
        if (!admin_attempt_allowed('recovery:')) {
            $error = 'Đã có quá nhiều lần thử. Vui lòng thử lại sau.';
        } else {
            $error = admin_password_error($password, admin_password_input('confirmation'));
            if ($error === null) {
                if (admin_recover_password($email, admin_password_input('recovery_code'), $password)) {
                    admin_clear();
                    admin_flash('Đã đặt mật khẩu mới. Hãy đăng nhập lại.');
                    redirect('/admin/dang-nhap');
                    return;
                }
                $error = 'Không thể đặt lại mật khẩu. Hãy kiểm tra email, mã khôi phục và chọn mật khẩu khác mật khẩu cũ.';
            }
            http_response_code(422);
        }
    }
    admin_view('recovery', compact('email', 'error') + ['title' => 'Khôi phục mật khẩu']);
}

function admin_register_page(string $method, string $mode): void
{
    $email = $name = '';
    $error = null;
    if ($method === 'POST') {
        verify_csrf();
        $email = strtolower(input($_POST, 'email'));
        $name = input($_POST, 'display_name');
        $password = admin_password_input('password');
        if ($mode === 'code' && !admin_attempt_allowed()) {
            $error = 'Đã có quá nhiều lần thử. Vui lòng thử lại sau.';
        } elseif ($mode === 'code' && !hash_equals(noxh_env('NOXH_ADMIN_SETUP_CODE'), admin_password_input('setup_code'))) {
            $error = 'Mã thiết lập không đúng.';
        } elseif ($name === '' || !mb_check_encoding($name, 'UTF-8') || mb_strlen($name, 'UTF-8') > 100) {
            $error = 'Nhập tên hiển thị tối đa 100 ký tự.';
        } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Nhập địa chỉ email hợp lệ.';
        } else {
            $error = admin_password_error($password, admin_password_input('confirmation'));
            if ($error === null) {
                if (!admin_register_first($email, $name, $password)) {
                    not_found();
                }
                admin_flash('Đã tạo tài khoản. Đăng nhập bằng mật khẩu tạm để đổi mật khẩu.');
                redirect('/admin/dang-nhap');
                return;
            }
        }
        if (http_response_code() !== 429) {
            http_response_code(422);
        }
    }
    admin_view('register', compact('email', 'name', 'mode', 'error') + ['title' => 'Đăng ký quản trị']);
}

function admin_password_page(string $method, array $admin): void
{
    $required = (bool) $admin['must_change_password'];
    $error = null;
    if ($method === 'POST') {
        verify_csrf();
        $password = admin_password_input('password');
        $error = admin_password_error($password, admin_password_input('confirmation'));
        if ($error === null) {
            $error = admin_attempt_allowed()
                ? admin_change_password((int) $admin['id'], admin_password_input('current_password'), $password)
                : 'Đã có quá nhiều lần thử. Vui lòng thử lại sau.';
        }
        if ($error === null) {
            admin_flash('Đã đổi mật khẩu.');
            redirect('/admin');
            return;
        }
        if (http_response_code() !== 429) {
            http_response_code(422);
        }
    }
    admin_view('password', compact('required', 'error') + ['title' => 'Đổi mật khẩu']);
}

function admin_dashboard(array $admin): void
{
    $days = (int) input($_GET, 'ngay', '30');
    $days = in_array($days, [7, 30, 90], true) ? $days : 30;
    $excludeBots = input($_GET, 'bot', '0') !== '1';
    $end = new DateTimeImmutable('today');
    $start = $end->modify('-' . ($days - 1) . ' days');
    $data = rows('SELECT view_date,COUNT(*) AS views,COUNT(DISTINCT visitor_hash) AS visitors
        FROM traffic_logs WHERE view_date BETWEEN ? AND ?' . ($excludeBots ? ' AND is_bot=0' : '') .
        ' GROUP BY view_date ORDER BY view_date', [$start->format('Y-m-d'), $end->format('Y-m-d')]);
    $byDate = array_column($data, null, 'view_date');
    $daily = [];
    foreach (new DatePeriod($start, new DateInterval('P1D'), $end->modify('+1 day')) as $date) {
        $record = $byDate[$date->format('Y-m-d')] ?? ['views' => 0, 'visitors' => 0];
        $daily[] = ['date' => $date->format('d/m'), 'views' => (int) $record['views'], 'visitors' => (int) $record['visitors']];
    }
    $visitors = row('SELECT COUNT(DISTINCT visitor_hash) AS total FROM traffic_logs WHERE view_date BETWEEN ? AND ?'
        . ($excludeBots ? ' AND is_bot=0' : ''), [$start->format('Y-m-d'), $end->format('Y-m-d')])['total'];
    admin_view('dashboard', compact('admin', 'days', 'excludeBots', 'daily', 'visitors') + [
        'title' => 'Tổng quan quản trị',
        'scripts' => ['https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js', '/assets/js/admin-dashboard.js'],
    ]);
}

function admin_content_list(string $type, string $section): void
{
    $heading = $type === 'projects' ? 'Quản lý dự án' : 'Quản lý bài viết';
    $nameColumn = $type === 'projects' ? 'name' : 'title';
    $publicPrefix = $type === 'projects' ? '/du-an/' : '/cam-nang/';
    $filters = [];
    $paginationPath = $section;
    $listing = listing(" FROM $type", "id,$nameColumn AS name,slug,published_at,updated_at",
        'updated_at DESC,id DESC', [], page_number(), 25);
    admin_view('content-list', compact('heading', 'section', 'listing', 'filters', 'paginationPath', 'publicPrefix')
        + ['title' => $heading]);
}

function admin_content_form(string $type, string $section, ?int $id, string $method): void
{
    $existing = admin_item($type, $id);
    $heading = ($id ? 'Chỉnh sửa ' : 'Thêm ') . ($type === 'projects' ? 'dự án' : 'bài viết');
    $action = $section . ($id ? "/$id/sua" : '/them');
    $fields = admin_fields($type);
    $regions = $type === 'projects' ? provinces() : [];
    $errors = [];
    $values = $existing ?? ['status' => 'unconfirmed'];
    $publish = !empty($existing['published_at']);

    if ($method === 'POST') {
        if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            throw new HttpError('Biểu mẫu vượt quá giới hạn tải lên của máy chủ.', 413);
        }
        verify_csrf();
        [$values, $errors] = validate_admin_fields($type, $fields);
        $publish = input($_POST, 'publish') === '1';
        if (!$errors) {
            $file = null;
            try {
                $file = upload_cover($_FILES['cover'] ?? []);
                save_admin_item($type, $id, $values, $file, input($_POST, 'remove_cover') === '1', $publish);
                admin_flash($publish ? 'Đã lưu và xuất bản nội dung.' : 'Đã lưu bản nháp.');
                redirect($section);
                return;
            } catch (InvalidArgumentException $error) {
                cleanup_cover($file);
                $errors[] = $error->getMessage();
            } catch (Throwable $error) {
                cleanup_cover($file);
                throw $error;
            }
        }
        http_response_code(422);
    }

    admin_view('content-form', compact('heading', 'section', 'action', 'fields', 'values', 'regions', 'errors', 'existing', 'publish')
        + ['title' => $heading]);
}

function admin_ads(string $method): void
{
    $slots = rows("SELECT placement,label,snippet,is_enabled FROM ads_settings
        ORDER BY CASE placement WHEN 'header' THEN 1 WHEN 'in_article' THEN 2 ELSE 3 END");
    $errors = [];
    if ($method === 'POST') {
        verify_csrf();
        foreach ($slots as &$slot) {
            $placement = $slot['placement'];
            $slot['snippet'] = input($_POST, 'snippet_' . $placement);
            $slot['is_enabled'] = (int) (input($_POST, 'enable_' . $placement) === '1');
            if (strlen($slot['snippet']) > 40000 || !mb_check_encoding($slot['snippet'], 'UTF-8')) {
                $errors[] = 'Mã tại vị trí ' . $slot['label'] . ' không hợp lệ hoặc vượt quá 40 KB.';
            } elseif ($slot['is_enabled'] && $slot['snippet'] === '') {
                $errors[] = 'Cần nhập mã trước khi bật vị trí ' . $slot['label'] . '.';
            }
        }
        unset($slot);
        if (!$errors) {
            sqlite_write(db(), static function (PDO $connection) use ($slots): void {
                $update = $connection->prepare('UPDATE ads_settings SET snippet=?,is_enabled=?,updated_at=CURRENT_TIMESTAMP WHERE placement=?');
                foreach ($slots as $slot) {
                    $update->execute([$slot['snippet'] ?: null, $slot['is_enabled'], $slot['placement']]);
                }
            });
            admin_flash('Đã lưu cấu hình quảng cáo.');
            redirect('/admin/quang-cao');
            return;
        }
        http_response_code(422);
    }
    admin_view('ads', compact('slots', 'errors') + ['title' => 'Quản lý quảng cáo']);
}
