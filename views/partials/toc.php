<?php if ($toc): ?>
<nav class="toc" aria-label="Mục lục">
    <strong>Nội dung trên trang</strong>
    <ul>
        <?php foreach ($toc as [$id, $heading, $level]): ?>
            <li class="toc-<?= e($level) ?>"><a href="#<?= e($id) ?>"><?= e($heading) ?></a></li>
        <?php endforeach ?>
    </ul>
</nav>
<?php endif ?>
