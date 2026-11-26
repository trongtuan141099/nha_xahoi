<?php if ($listing['pages'] > 1): ?>
<nav class="pagination" aria-label="Phân trang">
    <?php if ($listing['page'] > 1): ?>
        <a class="button secondary" href="<?= e(url(query_path($paginationPath, $filters + ['trang' => $listing['page'] > 2 ? $listing['page'] - 1 : null]))) ?>">Trang trước</a>
    <?php endif ?>
    <span>Trang <?= e($listing['page']) ?> / <?= e($listing['pages']) ?></span>
    <?php if ($listing['page'] < $listing['pages']): ?>
        <a class="button secondary" href="<?= e(url(query_path($paginationPath, $filters + ['trang' => $listing['page'] + 1]))) ?>">Trang tiếp</a>
    <?php endif ?>
</nav>
<?php endif ?>
