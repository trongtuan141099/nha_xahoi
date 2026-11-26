<div class="container page">
    <header class="page-heading"><a href="<?= e(url($section)) ?>">Về danh sách</a><h1><?= e($heading) ?></h1></header>
    <?php if ($errors) require __DIR__ . '/errors.php'; ?>
    <form class="panel form-panel" method="post" enctype="multipart/form-data" action="<?= e(url($action)) ?>">
        <?= csrf_field() ?>
        <div class="form-grid">
        <?php foreach ($fields as $key => [$label, $format, $limit]): ?>
            <?php $value = $values[$key] ?? ''; $required = in_array($key, ['name','title','locality','province_id','status','excerpt','body_html'], true); ?>
            <?php if ($format === 'checkbox'): ?>
                <label class="option span-two"><input type="checkbox" name="<?= e($key) ?>" value="1" <?= $value ? 'checked' : '' ?>> <span><?= e($label) ?></span></label>
            <?php elseif ($format === 'province' || $format === 'status'): ?>
                <label><?= e($label) ?>
                    <select name="<?= e($key) ?>" required>
                        <option value="">Chọn <?= e(mb_strtolower($label)) ?></option>
                        <?php $options = $format === 'province' ? array_column($regions, 'name', 'id') : project_statuses(); ?>
                        <?php foreach ($options as $code => $option): ?><option value="<?= e($code) ?>" <?= (string) $code === (string) $value ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach ?>
                    </select>
                </label>
            <?php elseif ($format === 'textarea' || $format === 'html'): ?>
                <label class="span-two"><?= e($label) ?>
                    <textarea name="<?= e($key) ?>" maxlength="<?= e($limit) ?>" rows="<?= $format === 'html' ? 10 : 3 ?>" <?= $required ? 'required' : '' ?>><?= e($value) ?></textarea>
                    <?php if ($format === 'html'): ?><span class="field-hint">Dùng h2–h4 để tạo mục lục. Hỗ trợ đoạn văn, danh sách, bảng và liên kết HTTP(S).</span><?php endif ?>
                </label>
            <?php else: ?>
                <label><?= e($label) ?>
                    <input type="<?= e($format) ?>" name="<?= e($key) ?>" value="<?= e($value) ?>"
                        <?= $format === 'number' ? 'min="1" step="1" max="' . e($limit) . '"' : 'maxlength="' . e($limit) . '"' ?>
                        <?= $required ? 'required' : '' ?> <?= $key === 'slug' ? 'placeholder="Tự tạo nếu để trống"' : '' ?>>
                </label>
            <?php endif ?>
        <?php endforeach ?>
        </div>
        <label>Ảnh đại diện (JPEG, PNG hoặc WebP)
            <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
        </label>
        <?php if ($imagePath = content_image($existing['cover_image_path'] ?? null)): ?>
            <img class="admin-cover" src="<?= e(url($imagePath)) ?>" width="256" height="144" alt="<?= e($existing['cover_image_alt'] ?: 'Ảnh hiện tại') ?>">
            <label class="option"><input type="checkbox" name="remove_cover" value="1"> <span>Gỡ ảnh hiện tại</span></label>
        <?php endif ?>
        <label class="option"><input type="checkbox" name="publish" value="1" <?= $publish ? 'checked' : '' ?>> <span>Xuất bản công khai</span></label>
        <button class="button">Lưu nội dung</button>
    </form>
</div>
