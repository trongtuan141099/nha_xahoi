<div class="container page">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <header class="page-heading"><h1>Hồ sơ và thủ tục mua nhà ở xã hội</h1><p><?= e($description) ?></p></header>
    <?php if ($guides['items']): ?>
        <div class="guide-grid">
            <?php foreach ($guides['items'] as $guide) require __DIR__ . '/../partials/guide-card.php'; ?>
        </div>
    <?php else: ?><p class="empty">Chưa có bài cẩm nang được xuất bản.</p><?php endif ?>
    <?php $listing = $guides; $filters = []; require __DIR__ . '/../partials/pagination.php'; ?>
</div>
