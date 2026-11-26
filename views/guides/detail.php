<div class="container page">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <header class="page-heading detail-heading">
        <p class="eyebrow">CẨM NANG HỒ SƠ</p>
        <h1><?= e($post['title']) ?></h1>
        <p><time datetime="<?= e(utc_iso($post['published_at'])) ?>"><?= e(display_date($post['published_at'])) ?></time> · Ban biên tập An Cư NOXH</p>
    </header>
    <div class="detail-grid">
        <article class="panel article-panel">
            <?php if ($image): ?><img class="article-cover" src="<?= e(url($image)) ?>" alt="<?= e($post['cover_image_alt'] ?: $post['title']) ?>" width="960" height="540"><?php endif ?>
            <p class="intro"><?= e($post['excerpt']) ?></p>
            <?php require __DIR__ . '/../partials/toc.php'; ?>
            <div class="prose"><?= article_markup($body, $ads['in_article'] ?? null) ?></div>
        </article>
        <aside class="sidebar">
            <section class="panel summary-panel">
                <h2>Kiểm tra hồ sơ của bạn</h2>
                <p>Rà soát nhóm đối tượng, nhà ở và thu nhập trong 5 bước.</p>
                <a class="button wide" href="<?= e(url('/cong-cu/kiem-tra-dieu-kien')) ?>">Kiểm tra điều kiện</a>
            </section>
            <?php if (isset($ads['sidebar'])): ?><div class="ad-space"><?= $ads['sidebar'] ?></div><?php endif ?>
        </aside>
    </div>
</div>
