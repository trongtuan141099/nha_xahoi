<?php
$itemPath = '/du-an/' . $item['slug'];
$itemImage = content_image($item['cover_image_path']);
$itemStatus = current_project_status($item);
?>
<article class="project-card">
    <div class="card-cover">
        <a href="<?= e(url($itemPath)) ?>" aria-label="<?= e($item['name']) ?>" tabindex="-1">
            <img src="<?= e(url($itemImage ?? '/assets/img/project-placeholder.webp')) ?>" width="640" height="360"
                 loading="lazy" decoding="async" alt="<?= e($itemImage ? ($item['cover_image_alt'] ?: $item['name']) : '') ?>">
        </a>
        <span class="badge status-<?= e($itemStatus) ?>"><?= e(project_statuses()[$itemStatus]) ?></span>
        <?php if (!$itemImage): ?><span class="illustration-label">Ảnh minh họa</span><?php endif ?>
    </div>
    <div class="card-content">
        <p class="location"><?= e($item['locality']) ?> · <?= e($item['province_name']) ?></p>
        <h3><a href="<?= e(url($itemPath)) ?>"><?= e($item['name']) ?></a></h3>
        <dl class="card-facts">
            <div><dt>Giá dự kiến/m²</dt><dd><?= e(project_price($item)) ?></dd></div>
            <div><dt>Quy mô</dt><dd><?= $item['unit_count'] !== null ? e(vn_number($item['unit_count']) . ' căn') : 'Đang cập nhật' ?></dd></div>
            <div><dt>Nhận hồ sơ</dt><dd><?= e(project_dates($item)) ?></dd></div>
        </dl>
    </div>
</article>
