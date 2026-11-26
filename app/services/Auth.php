<?php

function admin_session(): void
{
    $secure = strpos(app_config()['base_url'], 'https://') === 0;
    session_name($secure ? 'NOXHADMIN' : 'NOXHADMINLOCAL');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params(['path' => url('/admin'), 'secure' => $secure, 'httponly' => true, 'samesite' => 'Strict']);
    session_start();

    if (isset($_SESSION['admin_id']) && (time() - ($_SESSION['admin_seen'] ?? 0) >= 1800
        || time() - ($_SESSION['admin_since'] ?? 0) >= 28800)) {
        admin_clear();
    }
}

function admin_clear(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

function active_admin(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    $admin = row('SELECT id,email,display_name,password_hash,must_change_password FROM admins WHERE id=? AND is_active=1',
        [$_SESSION['admin_id']]);
    if (!$admin || !hash_equals(hash('sha256', $admin['password_hash']), $_SESSION['admin_credential'] ?? '')) {
        admin_clear();
        return null;
    }
    $_SESSION['admin_seen'] = time();
    $_SESSION['admin_change_required'] = (bool) $admin['must_change_password'];
    unset($admin['password_hash']);
    return $admin;
}

function csrf_field(): string
{
    $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function verify_csrf(): void
{
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], input($_POST, 'csrf'))) {
        throw new HttpError('Phiên xác thực biểu mẫu hết hạn. Vui lòng tải lại trang và thử lại.', 403);
    }
}

function admin_auth_key(): string
{
    return row("SELECT value FROM app_settings WHERE name='auth_key'")['value'];
}

function admin_attempt_allowed(string $scope = ''): bool
{
    $window = intdiv(time(), 900) * 900;
    $ipHash = hash_hmac('sha256', $scope . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'), admin_auth_key());
    $attempts = sqlite_write(db(), static function (PDO $connection) use ($ipHash, $window): int {
        $statement = $connection->prepare('INSERT INTO admin_login_limits (client_hash,window_start,attempts)
            VALUES (?,?,1) ON CONFLICT(client_hash,window_start) DO UPDATE SET attempts = min(attempts + 1, 65535)');
        $statement->execute([$ipHash, $window]);
        $bucket = row('SELECT attempts FROM admin_login_limits WHERE client_hash=? AND window_start=?', [$ipHash, $window]);
        if ((int) $bucket['attempts'] === 1) {
            $statement = $connection->prepare('DELETE FROM admin_login_limits WHERE window_start < ?');
            $statement->execute([$window - 86400]);
        }
        return (int) $bucket['attempts'];
    });
    if ($attempts > 10) {
        http_response_code(429);
        header('Retry-After: ' . max(1, $window + 900 - time()));
        return false;
    }
    return true;
}

function admin_login(string $email, string $password): ?string
{
    if (!admin_attempt_allowed()) {
        return 'Đã có quá nhiều lần thử đăng nhập. Vui lòng thử lại sau.';
    }
    $email = strtolower($email);
    $admin = filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 254
        ? row('SELECT id,password_hash,is_active,must_change_password FROM admins WHERE email=?', [$email]) : null;
    $fallback = '$2y$10$8KPTxRSWwmxwuLkgYlAkzuHb/yc4prHeMx1iuLCJh5KqWrPKjYR8O';
    $valid = strlen($password) <= 72 && strpos($password, chr(0)) === false
        && password_verify($password, $admin['password_hash'] ?? $fallback);
    if (!$admin || !$valid || !(int) $admin['is_active']) {
        return 'Email hoặc mật khẩu không đúng.';
    }

    $hash = password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)
        ? password_hash($password, PASSWORD_DEFAULT) : $admin['password_hash'];
    $update = db()->prepare('UPDATE admins SET password_hash=?,last_login_at=CURRENT_TIMESTAMP,updated_at=CURRENT_TIMESTAMP
        WHERE id=? AND password_hash=? AND is_active=1');
    $update->execute([$hash, $admin['id'], $admin['password_hash']]);
    if (!row('SELECT id FROM admins WHERE id=? AND password_hash=? AND is_active=1', [$admin['id'], $hash])) {
        return 'Email hoặc mật khẩu không đúng.';
    }

    admin_start_identity((int) $admin['id'], $hash, (bool) $admin['must_change_password']);
    return null;
}

function admin_start_identity(int $id, string $hash, bool $changeRequired): void
{
    admin_clear();
    $_SESSION['admin_id'] = $id;
    $_SESSION['admin_credential'] = hash('sha256', $hash);
    $_SESSION['admin_change_required'] = $changeRequired;
    $_SESSION['admin_seen'] = $_SESSION['admin_since'] = time();
}

function admin_setup_mode(): ?string
{
    $appHost = strtolower(parse_url(app_config()['base_url'], PHP_URL_HOST) ?? '');
    $localClient = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
    $localHost = preg_match('~^(?:localhost|127\.0\.0\.1|\[::1\])(?::[0-9]{1,5})?$~iD', $_SERVER['HTTP_HOST'] ?? '');
    if ($localClient && $localHost && in_array($appHost, ['localhost', '127.0.0.1', '[::1]'], true)) {
        return 'local';
    }
    return strlen(noxh_env('NOXH_ADMIN_SETUP_CODE')) >= 24 ? 'code' : null;
}

function admin_setup_open(?string $mode): bool
{
    return $mode !== null && !row('SELECT id FROM admins LIMIT 1');
}

function admin_password_input(string $field): string
{
    return is_string($_POST[$field] ?? null) ? $_POST[$field] : '';
}

function admin_password_error(string $password, string $confirmation): ?string
{
    if (strlen($password) > 72 || str_contains($password, chr(0)) || !mb_check_encoding($password, 'UTF-8')
        || mb_strlen(trim($password), 'UTF-8') < 12) {
        return 'Mật khẩu cần ít nhất 12 ký tự, tối đa 72 byte và không chứa ký tự rỗng.';
    }
    return $password === $confirmation ? null : 'Hai mật khẩu chưa khớp.';
}

function admin_register_first(string $email, string $name, string $password): bool
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = db()->prepare('INSERT INTO admins (email,display_name,password_hash,must_change_password)
        SELECT ?,?,?,1 WHERE NOT EXISTS (SELECT 1 FROM admins)');
    $insert->execute([$email, $name, $hash]);
    return $insert->rowCount() === 1;
}

function admin_change_password(int $id, string $current, string $password): ?string
{
    $admin = row('SELECT password_hash FROM admins WHERE id=? AND is_active=1', [$id]);
    if (!$admin || !hash_equals(hash('sha256', $admin['password_hash']), $_SESSION['admin_credential'] ?? '')) {
        admin_clear();
        throw new HttpError('Phiên đăng nhập đã thay đổi. Vui lòng đăng nhập lại.', 403);
    }
    if (strlen($current) > 72 || str_contains($current, chr(0)) || !password_verify($current, $admin['password_hash'])) {
        return 'Mật khẩu hiện tại không đúng.';
    }
    if ($current === $password) {
        return 'Mật khẩu mới phải khác mật khẩu hiện tại.';
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $update = db()->prepare('UPDATE admins SET password_hash=?,must_change_password=0,updated_at=CURRENT_TIMESTAMP
        WHERE id=? AND password_hash=? AND is_active=1');
    $update->execute([$hash, $id, $admin['password_hash']]);
    if ($update->rowCount() !== 1) {
        admin_clear();
        throw new HttpError('Phiên đăng nhập đã thay đổi. Vui lòng đăng nhập lại.', 403);
    }
    admin_start_identity($id, $hash, false);
    return null;
}

function admin_flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function take_flash(): ?string
{
    $text = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $text;
}
