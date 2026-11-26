<div class="container page">
    <form class="panel form-panel login-panel" method="post" action="<?= e(url('/admin/dang-ky')) ?>">
        <h1>Đăng ký quản trị</h1>
        <p>Tạo quản trị viên đầu tiên. Sau khi đăng nhập bằng mật khẩu tạm, bạn sẽ đặt mật khẩu mới.</p>
        <?php if ($error): ?><p class="alert error" role="alert"><?= e($error) ?></p><?php endif ?>
        <?= csrf_field() ?>
        <label>Tên hiển thị<input name="display_name" required maxlength="100" value="<?= e($name) ?>" autocomplete="name"></label>
        <label>Email<input name="email" type="email" required maxlength="254" value="<?= e($email) ?>" autocomplete="username"></label>
        <?php if ($mode === 'code'): ?>
            <label>Mã thiết lập<input name="setup_code" type="password" required autocomplete="off"></label>
        <?php endif ?>
        <label>Mật khẩu tạm<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
        <label>Nhập lại mật khẩu tạm<input name="confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
        <button class="button wide">Tạo tài khoản quản trị</button>
    </form>
</div>
