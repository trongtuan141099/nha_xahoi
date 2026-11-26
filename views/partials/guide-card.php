<article class="guide-card">
    <time datetime="<?= e(utc_iso($guide['published_at'])) ?>"><?= e(display_date($guide['published_at'])) ?></time>
    <h3><a href="<?= e(url('/cam-nang/' . $guide['slug'])) ?>"><?= e($guide['title']) ?></a></h3>
    <p><?= e($guide['excerpt']) ?></p>
</article>
