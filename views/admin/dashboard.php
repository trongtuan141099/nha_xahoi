<div class="container page">
    <header class="page-heading"><h1>Tổng quan quản trị</h1><p>Xin chào, <?= e($admin['display_name']) ?>.</p></header>
    <?php if ($flash): ?><p class="alert success" role="status"><?= e($flash) ?></p><?php endif ?>
    <form class="inline-form" method="get" action="<?= e(url('/admin')) ?>">
        <label>Khoảng thời gian
            <select name="ngay">
                <?php foreach ([7, 30, 90] as $choice): ?><option value="<?= e($choice) ?>" <?= $days === $choice ? 'selected' : '' ?>><?= e($choice) ?> ngày</option><?php endforeach ?>
            </select>
        </label>
        <label>Bot tìm kiếm
            <select name="bot">
                <option value="0" <?= $excludeBots ? 'selected' : '' ?>>Loại bot</option>
                <option value="1" <?= !$excludeBots ? 'selected' : '' ?>>Tính cả bot</option>
            </select>
        </label>
        <button class="button">Áp dụng</button>
    </form>
    <div class="stat-grid">
        <div class="panel stat"><span>Lượt xem trang</span><strong><?= e(vn_number(array_sum(array_column($daily, 'views')))) ?></strong></div>
        <div class="panel stat"><span>Khách duy nhất trong kỳ</span><strong><?= e(vn_number($visitors)) ?></strong></div>
    </div>
    <section class="panel table-panel">
        <h2>Lượt truy cập theo ngày</h2>
        <div class="line-container" hidden><canvas id="traffic-chart" role="img" aria-label="Lượt truy cập theo ngày"></canvas></div>
        <script type="application/json" id="traffic-data"><?= json_value($daily) ?></script>
        <details>
            <summary>Xem bảng dữ liệu theo ngày</summary>
            <div class="table-scroll" tabindex="0" aria-label="Bảng truy cập">
                <table><thead><tr><th>Ngày</th><th>Lượt xem</th><th>Khách duy nhất</th></tr></thead>
                    <tbody><?php foreach ($daily as $day): ?>
                        <tr><th scope="row"><?= e($day['date']) ?></th><td><?= e(vn_number($day['views'])) ?></td><td><?= e(vn_number($day['visitors'])) ?></td></tr>
                    <?php endforeach ?></tbody>
                </table>
            </div>
        </details>
        <p class="field-hint">Khách duy nhất được ước tính theo cookie trình duyệt. Bộ lọc bot dựa trên dấu hiệu trong thông tin trình duyệt.</p>
    </section>
</div>
