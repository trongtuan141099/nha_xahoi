<div class="container page">
    <form class="panel form-panel login-panel" method="post" action="<?= e(url('/admin/khoi-phuc-mat-khau')) ?>">
        <h1>Khôi phục mật khẩu</h1>
        <p>Nhập email quản trị, mã khôi phục đã thiết lập và mật khẩu mới.</p>
        <?php if ($error): ?><p class="alert error" role="alert"><?= e($error) ?></p><?php endif ?>
        <?= csrf_field() ?>
        <label>Email quản trị
            <input name="email" type="email" required maxlength="254" value="<?= e($email) ?>" autocomplete="username">
        </label>
        <label>Mã khôi phục
            <input name="recovery_code" type="password" required minlength="32" maxlength="128" autocomplete="off">
        </label>
        <label>Mật khẩu mới
            <input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password">
        </label>
        <label>Nhập lại mật khẩu mới
            <input name="confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password">
        </label>
        <button class="button wide">Đặt mật khẩu mới</button>
        <a href="<?= e(url('/admin/dang-nhap')) ?>">Về trang đăng nhập</a>
    </form>
</div>
