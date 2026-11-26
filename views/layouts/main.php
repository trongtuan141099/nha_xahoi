<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $pageTitle = $title === NOXH_SITE_NAME ? $title : $title . ' | ' . NOXH_SITE_NAME; ?>
    <title><?= e($pageTitle) ?></title>
    <?php if ($description !== ''): ?><meta name="description" content="<?= e($description) ?>"><?php endif ?>
    <?php if ($admin): ?><meta name="robots" content="noindex, nofollow">
    <?php elseif ($noindex): ?><meta name="robots" content="noindex, follow">
    <?php else: ?><meta name="robots" content="max-image-preview:large"><?php endif ?>
    <link rel="icon" type="image/png" sizes="192x192" href="<?= e(url(NOXH_LOGO)) ?>">
    <link rel="apple-touch-icon" href="<?= e(url(NOXH_LOGO)) ?>">
    <?php if (!$admin && !$noindex && $path === '/' && ($verificationToken = google_verification_token())): ?>
        <meta name="google-site-verification" content="<?= e($verificationToken) ?>">
    <?php endif ?>
    <?php if ($path && !$admin): ?>
        <link rel="canonical" href="<?= e(absolute_url($path)) ?>">
        <meta property="og:type" content="<?= $openGraphType === 'article' ? 'article' : 'website' ?>">
        <meta property="og:site_name" content="<?= e(NOXH_SITE_NAME) ?>">
        <meta property="og:locale" content="vi_VN">
        <meta property="og:title" content="<?= e($title) ?>">
        <meta property="og:description" content="<?= e($description) ?>">
        <meta property="og:url" content="<?= e(absolute_url($path)) ?>">
        <?php if ($image): ?><meta property="og:image" content="<?= e(absolute_url($image)) ?>"><?php endif ?>
    <?php endif ?>
    <meta name="theme-color" content="#0F4C81">
    <link rel="stylesheet" href="<?= e(url('/assets/css/site.css')) ?>">
    <?php if (noxh_env('NOXH_TAILWIND_CDN', '1') === '1'): ?>
        <script async src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <?php endif ?>
    <?php foreach ($schema as $entry): ?><script type="application/ld+json"><?= json_value($entry) ?></script><?php endforeach ?>
    <?php foreach ($scripts as $script): ?>
        <script defer src="<?= e($script[0] === '/' ? url($script) : $script) ?>"></script>
    <?php endforeach ?>
    <?php if (!$admin && $path && isset($ads['header'])): ?><?= $ads['header'] ?><?php endif ?>
</head>
<body class="antialiased">
<a class="skip-link" href="#noi-dung">Chuyển đến nội dung</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url()) ?>">
            <img class="brand-icon" src="<?= e(url(NOXH_LOGO)) ?>" width="38" height="38" alt="">
            <span>An Cư <strong>NOXH</strong></span>
        </a>
        <nav class="main-nav" aria-label="<?= $admin ? 'Điều hướng quản trị' : 'Điều hướng chính' ?>">
            <?php if ($admin): ?>
                <a href="<?= e(url('/admin')) ?>">Quản trị</a>
                <?php if (!empty($_SESSION['admin_id'])): ?>
                    <?php if (empty($_SESSION['admin_change_required'])): ?>
                        <a href="<?= e(url('/admin/du-an')) ?>">Dự án</a>
                        <a href="<?= e(url('/admin/bai-viet')) ?>">Bài viết</a>
                        <a href="<?= e(url('/admin/quang-cao')) ?>">Quảng cáo</a>
                        <a href="<?= e(url('/admin/doi-mat-khau')) ?>">Đổi mật khẩu</a>
                    <?php endif ?>
                    <form method="post" action="<?= e(url('/admin/dang-xuat')) ?>">
                        <?= csrf_field() ?><button class="text-button">Đăng xuất</button>
                    </form>
                <?php endif ?>
            <?php else: ?>
                <a href="<?= e(url('/#du-an')) ?>">Dự án</a>
                <a href="<?= e(url('/#cong-cu')) ?>">Công cụ</a>
                <a href="<?= e(url('/cam-nang')) ?>">Cẩm nang</a>
                <a class="nav-action" href="<?= e(url('/cong-cu/kiem-tra-dieu-kien')) ?>">Kiểm tra điều kiện</a>
            <?php endif ?>
        </nav>
    </div>
</header>
<main id="noi-dung">
    <?= $content ?>
</main>
<?php if (!$admin): ?>
<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <a class="brand" href="<?= e(url()) ?>"><img class="brand-icon" src="<?= e(url(NOXH_LOGO)) ?>" width="38" height="38" alt=""><span>An Cư <strong>NOXH</strong></span></a>
            <p>Tra cứu dự án và chuẩn bị hồ sơ nhà ở xã hội.</p>
        </div>
        <nav class="footer-links" aria-label="Thông tin website">
            <?php foreach (legal_pages() as $legalPath => [$label]): ?>
                <a href="<?= e(url($legalPath)) ?>"><?= e($label) ?></a>
            <?php endforeach ?>
        </nav>
    </div>
</footer>
<?php endif ?>
</body>
</html>
