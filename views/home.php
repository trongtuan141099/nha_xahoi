<section class="hero">
    <div class="container hero-inner">
        <div class="hero-copy">
            <p class="eyebrow">CỔNG THÔNG TIN NHÀ Ở XÃ HỘI</p>
            <h1>Tìm nhà ở xã hội<br><span>hợp với bạn.</span></h1>
            <p>Tra cứu dự án, theo dõi đợt nhận hồ sơ và ước tính khoản vay trước khi quyết định.</p>
        </div>
        <div class="hero-image">
            <img src="<?= e(url('/assets/img/city.webp')) ?>" width="960" height="640" fetchpriority="high"
                 alt="Các tòa nhà trong đô thị tại Thành phố Hồ Chí Minh">
            <a class="photo-credit" href="<?= e(url('/gioi-thieu#hinh-anh')) ?>">Ảnh minh họa</a>
        </div>
        <form class="filter-panel" method="get" action="<?= e(url('/')) ?>#du-an">
            <label>Tìm dự án
                <input name="q" maxlength="120" placeholder="Tên dự án hoặc khu vực" value="<?= e($filters['q']) ?>">
            </label>
            <label>Tỉnh / thành
                <select name="tinh"><option value="">Tất cả khu vực</option>
                    <?php foreach ($regions as $region): ?>
                        <option value="<?= e($region['slug']) ?>" <?= $filters['tinh'] === $region['slug'] ? 'selected' : '' ?>><?= e($region['name']) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <label>Trạng thái
                <select name="trang-thai"><option value="">Tất cả trạng thái</option>
                    <?php foreach (project_statuses() as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $filters['trang-thai'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <button class="button">Tìm dự án</button>
        </form>
    </div>
</section>
<div class="container home-sections">
    <section id="du-an">
        <div class="section-heading">
            <div><h2><?= $isFiltered ? 'Kết quả tìm kiếm' : 'Dự án nổi bật' ?></h2>
                <p><?= e($projects['total']) ?> dự án</p></div>
            <?php if ($isFiltered): ?><a href="<?= e(url('/#du-an')) ?>">Xóa bộ lọc</a><?php endif ?>
        </div>
        <?php if ($projects['items']): ?>
            <div class="project-grid">
                <?php foreach ($projects['items'] as $item) require __DIR__ . '/partials/project-card.php'; ?>
            </div>
        <?php else: ?><p class="empty">Chưa tìm thấy dự án phù hợp với bộ lọc này.</p><?php endif ?>
        <?php $listing = $projects; require __DIR__ . '/partials/pagination.php'; ?>
        <nav class="region-links" aria-label="Dự án theo khu vực">
            <?php foreach ($regions as $region): ?>
                <a href="<?= e(url('/tinh-thanh/' . $region['slug'])) ?>"><?= e($region['name']) ?></a>
            <?php endforeach ?>
        </nav>
    </section>
    <section id="cong-cu">
        <div class="section-heading"><h2>Công cụ &amp; hồ sơ</h2></div>
        <div class="tool-grid">
            <?php foreach ([
                ['₫', 'Tính lãi vay NOXH', 'Ước tính trả góp và tải lịch trả nợ.', '/cong-cu/tinh-lai-vay-noxh'],
                ['✓', 'Kiểm tra điều kiện', 'Rà soát trường hợp của bạn trong 5 bước.', '/cong-cu/kiem-tra-dieu-kien'],
                ['≡', 'Checklist hồ sơ', 'Đối chiếu giấy tờ trước khi nộp hồ sơ.', '/cam-nang/chuan-bi-ho-so-mua-nha-o-xa-hoi'],
            ] as [$icon, $label, $text, $link]): ?>
                <a class="tool-link" href="<?= e(url($link)) ?>"><span class="tool-icon" aria-hidden="true"><?= e($icon) ?></span>
                    <div><strong><?= e($label) ?></strong><p><?= e($text) ?></p></div>
                </a>
            <?php endforeach ?>
        </div>
    </section>
    <section>
        <div class="section-heading"><h2>Cẩm nang thủ tục</h2><a href="<?= e(url('/cam-nang')) ?>">Xem cẩm nang</a></div>
        <div class="guide-grid">
            <?php foreach ($guides as $guide) require __DIR__ . '/partials/guide-card.php'; ?>
        </div>
    </section>
</div>
