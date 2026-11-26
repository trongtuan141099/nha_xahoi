<div class="container page">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <header class="page-heading"><h1>Dự án nhà ở xã hội tại <?= e($province['name']) ?></h1><p><?= e($description) ?></p></header>
    <?php if ($children): ?>
        <nav class="region-links" aria-label="Khu vực trực thuộc">
            <?php foreach ($children as $child): ?><a href="<?= e(url('/tinh-thanh/' . $child['slug'])) ?>"><?= e($child['name']) ?></a><?php endforeach ?>
        </nav>
    <?php endif ?>
    <form class="inline-form" method="get" action="<?= e(url($paginationPath)) ?>">
        <label>Trạng thái
            <select name="trang-thai"><option value="">Tất cả</option>
                <?php foreach (project_statuses() as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach ?>
            </select>
        </label>
        <button class="button">Lọc dự án</button>
    </form>
    <?php if ($projects['items']): ?>
        <div class="project-grid">
            <?php foreach ($projects['items'] as $item) require __DIR__ . '/../partials/project-card.php'; ?>
        </div>
    <?php else: ?><p class="empty">Chưa có dự án phù hợp tại khu vực này.</p><?php endif ?>
    <?php $listing = $projects; require __DIR__ . '/../partials/pagination.php'; ?>
</div>
