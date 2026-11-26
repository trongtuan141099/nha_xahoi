<?php

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

try {
    dispatch();
} catch (HttpError $error) {
    error_page($error->getCode(), $error->getMessage());
} catch (Throwable $error) {
    error_log('NOXH: ' . get_class($error) . ' in ' . $error->getFile() . ':' . $error->getLine());
    error_page(500, 'Trang tạm thời không khả dụng. Vui lòng thử lại sau.');
}
