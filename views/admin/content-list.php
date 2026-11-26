<div class="container page">
    <header class="page-heading section-heading admin-heading">
        <h1><?= e($heading) ?></h1>
        <a class="button" href="<?= e(url($section . '/them')) ?>">Thêm mới</a>
    </header>
    <?php if ($flash): ?><p class="alert success" role="status"><?= e($flash) ?></p><?php endif ?>
    <div class="panel table-panel">
        <?php if (!$listing['items']): ?><p>Chưa có nội dung.</p><?php else: ?>
            <div class="table-scroll" tabindex="0" aria-label="Danh sách nội dung">
                <table>
                    <thead><tr><th scope="col">Nội dung</th><th scope="col">Trạng thái</th><th scope="col">Cập nhật</th><th scope="col">Thao tác</th></tr></thead>
                    <tbody><?php foreach ($listing['items'] as $item): ?>
                        <tr>
                            <th scope="row"><?= e($item['name']) ?><small><?= e($item['slug']) ?></small></th>
                            <td><?= $item['published_at'] === null ? 'Bản nháp' : ($item['published_at'] > gmdate('Y-m-d H:i:s') ? 'Chờ xuất bản' : 'Đã xuất bản') ?></td>
                            <td><?= e(display_date($item['updated_at'])) ?></td>
                            <td><div class="row-actions">
                                <?php if ($item['published_at'] && $item['published_at'] <= gmdate('Y-m-d H:i:s')): ?><a href="<?= e(url($publicPrefix . $item['slug'])) ?>">Xem</a><?php endif ?>
                                <a href="<?= e(url($section . '/' . $item['id'] . '/sua')) ?>">Sửa</a>
                                <details><summary>Xóa</summary>
                                    <form method="post" action="<?= e(url($section . '/' . $item['id'] . '/xoa')) ?>">
                                        <?= csrf_field() ?><button class="button danger" type="submit">Xác nhận xóa</button>
                                    </form>
                                </details>
                            </div></td>
                        </tr>
                    <?php endforeach ?></tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
    <?php require __DIR__ . '/../partials/pagination.php'; ?>
</div>
