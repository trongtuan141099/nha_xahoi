<div class="container page">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <header class="page-heading"><h1>Tính lãi vay nhà ở xã hội</h1><p>So sánh cách trả nợ và xem số tiền dự kiến phải trả mỗi tháng.</p></header>
    <div class="detail-grid tool-layout">
        <form class="panel form-panel" id="loan-form">
            <h2>Thông tin khoản vay</h2>
            <label>Giá trị căn hộ (VNĐ)
                <input id="loan-price" name="price" type="number" min="1" max="1000000000000" step="1" required
                       value="<?= e($prefilled ?: 1000000000) ?>">
            </label>
            <?php if ($prefilled): ?><p class="field-hint">Đã điền giá căn hộ mẫu của dự án. Bạn có thể chỉnh lại.</p><?php endif ?>
            <div class="form-grid">
                <label>Trả trước (%)
                    <input name="down" type="number" min="0" max="100" step="0.1" value="20" required>
                </label>
                <label>Thời hạn vay (năm)
                    <input name="years" type="number" min="5" max="25" step="1" value="15" required>
                </label>
                <label>Lãi suất (%/năm)
                    <input name="rate" type="number" min="0" max="100" step="0.01" value="5" required>
                </label>
                <label>Phương pháp
                    <select name="method">
                        <option value="declining">Dư nợ giảm dần</option>
                        <option value="annuity">Trả đều hàng tháng</option>
                    </select>
                </label>
            </div>
            <p class="field-hint">Lãi suất mặc định dùng để minh họa. Hãy nhập lãi suất trong phương án vay của bạn.</p>
            <button class="button" type="submit">Tính khoản vay</button>
        </form>
        <aside class="panel summary-panel loan-summary">
            <h2>Gốc và lãi</h2>
            <div class="pie-container"><canvas id="loan-chart" role="img" aria-label="Biểu đồ tỷ lệ tiền gốc và tiền lãi"></canvas></div>
            <dl class="summary-facts">
                <div><dt>Tiền gốc</dt><dd id="chart-principal">—</dd></div>
                <div><dt>Tổng lãi</dt><dd id="chart-interest">—</dd></div>
            </dl>
        </aside>
    </div>
    <noscript><p class="empty">Bật JavaScript để tính khoản vay và tạo lịch trả nợ.</p></noscript>
    <p class="alert error" id="loan-error" role="alert" hidden>Vui lòng kiểm tra các giá trị đã nhập.</p>
    <section id="loan-results" class="result-section" hidden>
        <div class="stat-grid" aria-live="polite">
            <div class="panel stat"><span>Trả tháng đầu</span><strong id="loan-first"></strong></div>
            <div class="panel stat"><span>Tổng tiền lãi</span><strong id="loan-interest"></strong></div>
            <div class="panel stat"><span>Tổng gốc và lãi</span><strong id="loan-total"></strong></div>
        </div>
        <div class="panel table-panel">
            <div class="section-heading"><h2>Lịch trả nợ hàng tháng</h2><button type="button" class="button secondary" id="loan-download">Tải CSV cho Excel</button></div>
            <div class="table-scroll" tabindex="0" aria-label="Bảng lịch trả nợ, có thể cuộn">
                <table>
                    <thead><tr><th scope="col">Tháng</th><th scope="col">Tiền gốc</th><th scope="col">Tiền lãi</th><th scope="col">Phải trả</th><th scope="col">Dư nợ cuối kỳ</th></tr></thead>
                    <tbody id="loan-schedule"></tbody>
                </table>
            </div>
        </div>
        <p class="field-hint">Ước tính theo lãi suất cố định, làm tròn tới 1 VNĐ mỗi kỳ. Phí và bảo hiểm phụ thuộc hợp đồng vay.</p>
    </section>
</div>
