<div class="container page">
    <form class="panel form-panel login-panel" method="post" action="<?= e(url('/admin/dang-nhap')) ?>">
        <h1>Đăng nhập quản trị</h1>
        <?php if ($flash): ?><p class="alert success" role="status"><?= e($flash) ?></p><?php endif ?>
        <?php if ($error): ?><p class="alert error" role="alert"><?= e($error) ?></p><?php endif ?>
        <?= csrf_field() ?>
        <label>Email<input name="email" type="email" required maxlength="254" value="<?= e($email) ?>" autocomplete="username"></label>
        <label>Mật khẩu<input name="password" type="password" required maxlength="72" autocomplete="current-password"></label>
        <button class="button wide">Đăng nhập</button>
        <?php if ($canRecover): ?><a href="<?= e(url('/admin/khoi-phuc-mat-khau')) ?>">Quên mật khẩu?</a><?php endif ?>
    </form>
</div>
