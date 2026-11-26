<div class="container page">
    <header class="page-heading"><h1>Quản lý quảng cáo</h1><p>Dán mã từ nhà cung cấp tin cậy và chọn vị trí hiển thị.</p></header>
    <?php if ($flash): ?><p class="alert success" role="status"><?= e($flash) ?></p><?php endif ?>
    <?php if ($errors) require __DIR__ . '/errors.php'; ?>
    <form class="panel form-panel" action="<?= e(url('/admin/quang-cao')) ?>" method="post">
        <?= csrf_field() ?>
        <?php foreach ($slots as $slot): ?>
            <fieldset class="ads-field">
                <legend><?= e($slot['label']) ?></legend>
                <?php if ($slot['placement'] === 'header'): ?><p class="field-hint">Mã trong thẻ head của các trang công khai.</p><?php endif ?>
                <label>Mã quảng cáo
                    <textarea rows="5" spellcheck="false" maxlength="40000"
                      name="snippet_<?= e($slot['placement']) ?>"><?= e($slot['snippet']) ?></textarea>
                </label>
                <label class="option"><input type="checkbox" name="enable_<?= e($slot['placement']) ?>" value="1" <?= $slot['is_enabled'] ? 'checked' : '' ?>> <span>Bật vị trí này</span></label>
            </fieldset>
        <?php endforeach ?>
        <button class="button">Lưu cấu hình</button>
    </form>
</div>
