<?php

function admin_recovery_code(): ?string
{
    $code = noxh_env('NOXH_ADMIN_RECOVERY_CODE');
    return preg_match('~^[A-Za-z0-9_-]{32,128}$~D', $code) ? $code : null;
}

function admin_recovery_marker(string $code): string
{
    return 'admin_recovery_used:' . hash_hmac('sha256', $code, admin_auth_key());
}

function admin_recovery_available(): bool
{
    $code = admin_recovery_code();
    return $code !== null
        && row('SELECT id FROM admins WHERE is_active=1 LIMIT 1') !== null
        && row('SELECT name FROM app_settings WHERE name=?', [admin_recovery_marker($code)]) === null;
}

function admin_recover_password(string $email, string $submittedCode, string $password): bool
{
    $code = admin_recovery_code();
    if ($code === null || !hash_equals($code, $submittedCode) || strlen($email) > 254
        || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $marker = admin_recovery_marker($code);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    return sqlite_write(db(), static function (PDO $connection) use ($email, $marker, $password, $hash): bool {
        $account = row('SELECT id,password_hash FROM admins WHERE email=? AND is_active=1', [$email]);
        if (!$account || password_verify($password, $account['password_hash'])) {
            return false;
        }

        $consume = $connection->prepare('INSERT INTO app_settings (name,value) VALUES (?,CURRENT_TIMESTAMP)
            ON CONFLICT(name) DO NOTHING');
        $consume->execute([$marker]);
        if ($consume->rowCount() !== 1) {
            return false;
        }

        $update = $connection->prepare('UPDATE admins SET password_hash=?,must_change_password=0,updated_at=CURRENT_TIMESTAMP
            WHERE id=?');
        $update->execute([$hash, $account['id']]);
        return true;
    });
}
