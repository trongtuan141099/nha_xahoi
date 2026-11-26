<div class="container page">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <?php $status = current_project_status($project); ?>
    <header class="page-heading detail-heading">
        <span class="badge status-<?= e($status) ?>"><?= e(project_statuses()[$status]) ?></span>
        <h1><?= e($project['name']) ?></h1>
        <p><?= e($project['address'] ?: $project['locality'] . ', ' . $project['province_name']) ?></p>
    </header>
    <div class="detail-grid">
        <article class="panel article-panel">
            <?php if ($image): ?>
                <img class="article-cover" src="<?= e(url($image)) ?>" alt="<?= e($project['cover_image_alt'] ?: $project['name']) ?>" width="960" height="540">
            <?php endif ?>
            <p class="intro"><?= e($project['excerpt']) ?></p>
            <?php require __DIR__ . '/../partials/toc.php'; ?>
            <div class="prose"><?= article_markup($body, $ads['in_article'] ?? null) ?></div>
            <?php if (http_link($project['source_url'])): ?>
                <p class="source-note"><a href="<?= e($project['source_url']) ?>" rel="noopener">Xem nguồn công bố dự án</a>
                    <?php if ($project['source_checked_on']): ?> · Đối chiếu <?= e(display_date($project['source_checked_on'])) ?><?php endif ?>
                </p>
            <?php endif ?>
        </article>
        <aside class="sidebar">
            <section class="panel summary-panel">
                <h2>Tóm tắt dự án</h2>
                <dl class="summary-facts">
                    <div><dt>Chủ đầu tư</dt><dd><?= e($project['developer'] ?: 'Đang cập nhật') ?></dd></div>
                    <div><dt>Giá dự kiến/m²</dt><dd><?= e(project_price($project)) ?></dd></div>
                    <div><dt>Quy mô NOXH</dt><dd><?= $project['unit_count'] ? e(vn_number($project['unit_count']) . ' căn') : 'Đang cập nhật' ?></dd></div>
                    <div><dt>Thời gian nhận hồ sơ</dt><dd><?= e(project_dates($project)) ?></dd></div>
                </dl>
                <a class="button wide" href="<?= e(url($loanPath)) ?>">Ước tính khoản vay</a>
            </section>
            <?php if (isset($ads['sidebar'])): ?><div class="ad-space"><?= $ads['sidebar'] ?></div><?php endif ?>
        </aside>
    </div>
</div>
