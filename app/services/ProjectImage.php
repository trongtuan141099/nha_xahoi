<?php

function upload_cover(array $file): ?string
{
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')
        || ($file['size'] ?? 0) > 8 * 1024 * 1024) {
        throw new InvalidArgumentException('Ảnh tải lên phải nhỏ hơn hoặc bằng 8 MB và nằm trong giới hạn PHP.');
    }

    $tmp = $file['tmp_name'];
    $size = @getimagesize($tmp);
    $decoders = [IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng',
        IMAGETYPE_WEBP => 'imagecreatefromwebp'];
    if (!$size || !isset($decoders[$size[2]]) || $size[0] < 1 || $size[1] < 1 || $size[0] * $size[1] > 20000000) {
        throw new InvalidArgumentException('Dùng ảnh JPEG, PNG hoặc WebP với kích thước tối đa 20 megapixel.');
    }
    $source = @$decoders[$size[2]]($tmp);
    if (!$source) {
        throw new InvalidArgumentException('Không đọc được ảnh tải lên.');
    }

    if ($size[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $metadata = @exif_read_data($tmp);
        $orientation = (int) ($metadata['Orientation'] ?? 1);
        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($source, $orientation === 4 ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
        }
        $angle = [3 => 180, 5 => 90, 6 => -90, 7 => -90, 8 => 90][$orientation] ?? 0;
        if ($angle) {
            $rotated = imagerotate($source, $angle, 0);
            if ($rotated) {
                imagedestroy($source);
                $source = $rotated;
            }
        }
    }

    $width = imagesx($source);
    $height = imagesy($source);
    $ratio = 16 / 9;
    $cropWidth = min($width, (int) round($height * $ratio));
    $cropHeight = max(1, min($height, (int) round($width / $ratio)));
    $outWidth = min(1280, $cropWidth);
    $outHeight = max(1, (int) round($outWidth / $ratio));
    $output = imagecreatetruecolor($outWidth, $outHeight);
    imagealphablending($output, false);
    imagesavealpha($output, true);
    imagecopyresampled($output, $source, 0, 0, intdiv($width - $cropWidth, 2), intdiv($height - $cropHeight, 2),
        $outWidth, $outHeight, $cropWidth, $cropHeight);

    $directory = dirname(__DIR__, 2) . '/uploads/projects';
    if (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Không tạo được thư mục ảnh.');
    }
    $name = bin2hex(random_bytes(16)) . '.webp';
    $target = $directory . '/' . $name;
    try {
        if (!@imagewebp($output, $target, 82) || !is_file($target) || filesize($target) < 1) {
            throw new RuntimeException('Không lưu được ảnh.');
        }
    } catch (Throwable $error) {
        if (is_file($target)) {
            @unlink($target);
        }
        throw $error;
    } finally {
        imagedestroy($source);
        imagedestroy($output);
    }
    return 'uploads/projects/' . $name;
}

function cleanup_cover(?string $path): void
{
    if (!$path || !preg_match('~^uploads/projects/[a-f0-9]{32}\.webp$~D', $path)) {
        return;
    }
    $file = dirname(__DIR__, 2) . '/' . $path;
    if (is_file($file) && !@unlink($file)) {
        error_log('NOXH: không xóa được ảnh đã thay thế.');
    }
}
