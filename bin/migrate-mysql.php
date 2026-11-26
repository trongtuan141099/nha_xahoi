<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/config.php';

$dsn = noxh_env('NOXH_LEGACY_MYSQL_DSN');
$user = noxh_env('NOXH_LEGACY_MYSQL_USER');
if (!str_starts_with($dsn, 'mysql:') || $user === '' || !in_array('mysql', PDO::getAvailableDrivers(), true)) {
    fwrite(STDERR, "Cần PDO MySQL, NOXH_LEGACY_MYSQL_DSN, NOXH_LEGACY_MYSQL_USER và mật khẩu nếu có.\n");
    exit(1);
}

$created = false;
$target = null;
try {
    $path = sqlite_path();
    $directory = dirname($path);
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Không tạo được thư mục đích.');
    }
    $handle = @fopen($path, 'x+b');
    if ($handle === false) {
        throw new RuntimeException('Cần đường dẫn tệp SQLite mới có quyền ghi. Tệp đang có sẽ được giữ nguyên.');
    }
    fclose($handle);
    $created = true;

    $source = new PDO($dsn, $user, noxh_env('NOXH_LEGACY_MYSQL_PASSWORD'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => false,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $source->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    $source->beginTransaction();
    $target = sqlite_open($path);

    $counts = sqlite_write($target, static function (PDO $target) use ($source): array {
        sqlite_load_sql($target, 'database.sql');
        $target->exec('PRAGMA defer_foreign_keys = ON');
        $counts = [];
        foreach (['provinces', 'projects', 'posts', 'ads_settings', 'traffic_logs', 'admins'] as $table) {
            $columns = array_column($target->query("PRAGMA table_info($table)")->fetchAll(), 'name');
            if ($table === 'admins') {
                $columns = array_values(array_diff($columns, ['must_change_password']));
            }
            $fields = implode(',', $columns);
            $params = implode(',', array_fill(0, count($columns), '?'));
            $insert = $target->prepare("INSERT INTO $table ($fields) VALUES ($params)");
            $result = $source->query("SELECT $fields FROM $table");
            $counts[$table] = 0;
            while ($record = $result->fetch()) {
                if ($table === 'traffic_logs' && $record['visitor_hash'] !== null) {
                    $record['visitor_hash'] = bin2hex($record['visitor_hash']);
                }
                $insert->execute(array_values($record));
                $counts[$table]++;
            }
            $result->closeCursor();
        }

        $target->exec('PRAGMA user_version = ' . NOXH_SQLITE_VERSION);
        return $counts;
    });
    $source->rollBack();
    foreach ($counts as $table => $count) {
        echo $table . ' = ' . $count . PHP_EOL;
    }
    echo "Đã chuyển dữ liệu sang SQLite.\n";
} catch (Throwable $error) {
    $target = null;
    if ($created && !@unlink($path)) {
        fwrite(STDERR, "Không thể dọn tệp SQLite tạo dở.\n");
    }
    $reason = $error instanceof PDOException ? 'Kiểm tra kết nối, cấu trúc CSDL cũ và dữ liệu nguồn.' : $error->getMessage();
    fwrite(STDERR, 'Chuyển dữ liệu thất bại. ' . $reason . PHP_EOL);
    exit(1);
}
