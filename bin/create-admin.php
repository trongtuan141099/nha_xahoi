<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/config.php';

$email = strtolower(trim($argv[1] ?? ''));
$name = trim($argv[2] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 || $name === '' || mb_strlen($name) > 100) {
    fwrite(STDERR, "Cách dùng: php bin/create-admin.php email \"Tên hiển thị\"\n");
    exit(1);
}

$password = rtrim((string) fgets(STDIN), "\r\n");
if (mb_strlen($password) < 12 || strlen($password) > 72 || strpos($password, chr(0)) !== false) {
    fwrite(STDERR, "Mật khẩu cần ít nhất 12 ký tự và tối đa 72 byte.\n");
    exit(1);
}

try {
    $statement = db()->prepare('INSERT INTO admins (email,display_name,password_hash,must_change_password) VALUES (?,?,?,1)');
    $statement->execute([$email, $name, password_hash($password, PASSWORD_DEFAULT)]);
    echo "Đã tạo tài khoản quản trị.\n";
} catch (PDOException $error) {
    fwrite(STDERR, sqlite_unique_violation($error, 'admins.email') ? "Email đã tồn tại.\n" : "Không thể tạo tài khoản.\n");
    exit(1);
} catch (Throwable $error) {
    fwrite(STDERR, "Không thể kết nối CSDL. Kiểm tra biến môi trường.\n");
    exit(1);
}
