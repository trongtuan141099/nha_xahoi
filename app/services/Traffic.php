<?php

function record_pageview(string $path): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || noxh_env('NOXH_TRAFFIC_ENABLED', '1') !== '1') {
        return;
    }

    $agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 512);
    $bot = $agent === '' || preg_match('~bot|crawler|spider|slurp|facebookexternalhit|headlesschrome|curl/|wget/|preview~i', $agent);
    $hash = null;
    try {
        if (!$bot) {
            $visitor = input($_COOKIE, 'noxh_visitor');
            if (!preg_match('~^[a-f0-9]{32}$~D', $visitor)) {
                $visitor = bin2hex(random_bytes(16));
                setcookie('noxh_visitor', $visitor, ['expires' => time() + 86400 * 30,
                    'path' => url('/'), 'secure' => strpos(app_config()['base_url'], 'https://') === 0,
                    'httponly' => true, 'samesite' => 'Lax']);
            }
            $hash = hash('sha256', $visitor);
        }

        $query = db()->prepare('INSERT INTO traffic_logs (view_date,path,visitor_hash,is_bot) VALUES (?,?,?,?)');
        $query->execute([date('Y-m-d'), substr($path, 0, 512), $hash, (int) (bool) $bot]);
    } catch (Throwable $error) {
        error_log('NOXH: không thể ghi lượt xem.');
    }
}
