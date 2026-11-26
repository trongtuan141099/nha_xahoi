<section class="hero">
    <div class="container hero-inner">
        <div class="hero-copy">
            <p class="eyebrow">CỔNG THÔNG TIN NHÀ Ở XÃ HỘI</p>
            <h1>Tra cứu dự án<br><span>nhà ở xã hội</span></h1>
            <p>Xem dự án theo tỉnh thành, theo dõi lịch nhận hồ sơ, kiểm tra điều kiện mua và tính khoản vay dự kiến.</p>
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
            <div><h2><?= $isFiltered ? 'Kết quả tìm kiếm' : 'Dự án nhà ở xã hội nổi bật' ?></h2>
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
        <div class="section-heading"><h2>Cẩm nang hồ sơ và thủ tục</h2><a href="<?= e(url('/cam-nang')) ?>">Xem cẩm nang</a></div>
        <div class="guide-grid">
            <?php foreach ($guides as $guide) require __DIR__ . '/partials/guide-card.php'; ?>
        </div>
    </section>
    <?php if (!$isFiltered && $projects['page'] === 1): ?>
        <section id="cau-hoi-thuong-gap">
            <div class="section-heading"><h2>Câu hỏi thường gặp khi mua nhà ở xã hội</h2></div>
            <div class="panel article-panel prose">
                <h3>Làm sao biết dự án nào đang nhận hồ sơ?</h3>
                <p>Chọn tỉnh thành và trạng thái <strong>Đang nhận hồ sơ</strong> ở bộ lọc. Trước khi nộp, mở nguồn công bố trên trang dự án để kiểm tra đợt tiếp nhận, hạn nộp và nơi nhận hồ sơ.</p>
                <h3>Tôi có đủ điều kiện mua nhà ở xã hội không?</h3>
                <p>Điều kiện áp dụng tùy nhóm đối tượng, tình trạng nhà ở và thu nhập. Dùng <a href="<?= e(url('/cong-cu/kiem-tra-dieu-kien')) ?>">công cụ kiểm tra điều kiện mua</a> để rà soát sơ bộ trường hợp của bạn và biết giấy tờ cần đối chiếu.</p>
                <h3>Hồ sơ mua nhà ở xã hội gồm những gì?</h3>
                <p>Bắt đầu với đơn đăng ký theo mẫu và giấy tờ chứng minh nhóm đối tượng. Tùy trường hợp, bạn cần thêm giấy tờ chứng minh điều kiện về nhà ở hoặc thu nhập. Xem <a href="<?= e(url('/cam-nang/chuan-bi-ho-so-mua-nha-o-xa-hoi')) ?>">hướng dẫn chuẩn bị hồ sơ</a> trước khi lấy mẫu của đợt tiếp nhận.</p>
                <h3>Vay mua nhà ở xã hội thì trả bao nhiêu mỗi tháng?</h3>
                <p>Số tiền trả phụ thuộc giá căn hộ, phần trả trước, thời hạn và lãi suất. <a href="<?= e(url('/cong-cu/tinh-lai-vay-noxh')) ?>">Công cụ tính lãi vay nhà ở xã hội</a> cho phép so sánh hai phương pháp trả nợ và tải lịch trả góp theo tháng.</p>
            </div>
        </section>
    <?php endif ?>
</div>
