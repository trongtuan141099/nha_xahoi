<div class="container page">
    <form class="panel form-panel login-panel" method="post" action="<?= e(url('/admin/doi-mat-khau')) ?>">
        <h1>Đổi mật khẩu</h1>
        <?php if ($required): ?><p>Đặt mật khẩu mới để hoàn tất lần đăng nhập đầu tiên và mở khu vực quản trị.</p><?php endif ?>
        <?php if ($error): ?><p class="alert error" role="alert"><?= e($error) ?></p><?php endif ?>
        <?= csrf_field() ?>
        <label>Mật khẩu hiện tại<input name="current_password" type="password" required maxlength="72" autocomplete="current-password"></label>
        <label>Mật khẩu mới<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
        <label>Nhập lại mật khẩu mới<input name="confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
        <button class="button wide">Lưu mật khẩu mới</button>
    </form>
</div>
