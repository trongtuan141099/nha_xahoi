<?php if ($crumbs): ?>
<nav class="breadcrumb" aria-label="Đường dẫn trang">
    <ol>
        <?php foreach ($crumbs as $i => [$label, $href]): ?>
            <li>
                <?php if ($i === count($crumbs) - 1): ?>
                    <span aria-current="page"><?= e($label) ?></span>
                <?php else: ?><a href="<?= e(url($href)) ?>"><?= e($label) ?></a><?php endif ?>
            </li>
        <?php endforeach ?>
    </ol>
</nav>
<?php endif ?>
