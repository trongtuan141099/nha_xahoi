<div class="container page">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <header class="page-heading"><h1>Kiểm tra điều kiện mua nhà ở xã hội</h1><p>Rà soát sơ bộ trường hợp của bạn và nhận danh sách giấy tờ cần đối chiếu.</p></header>
    <noscript><p class="empty">Bật JavaScript để thực hiện bài kiểm tra 5 bước.</p></noscript>
    <form class="panel form-panel reading wizard" id="eligibility-form" hidden>
        <div class="wizard-progress"><p id="wizard-position" aria-live="polite">Bước 1 / 5</p><progress id="wizard-progress" value="1" max="5" aria-label="Tiến độ trả lời"></progress></div>
        <fieldset data-step>
            <legend tabindex="-1">Bạn thuộc nhóm đối tượng nào?</legend>
            <?php foreach ([
                'income' => 'Người thu nhập thấp tại đô thị, người lao động tại doanh nghiệp hoặc hợp tác xã, cán bộ, công chức hoặc viên chức',
                'merit' => 'Người có công hoặc thân nhân liệt sĩ thuộc diện hỗ trợ cải thiện nhà ở',
                'urban-poor' => 'Hộ nghèo hoặc cận nghèo tại khu vực đô thị',
                'forces' => 'Người thuộc nhóm lực lượng vũ trang theo Luật Nhà ở',
                'public' => 'Đã trả lại nhà ở công vụ theo trường hợp luật định',
                'displaced' => 'Bị thu hồi đất hoặc phải giải tỏa và chưa được bồi thường bằng nhà ở, đất ở',
                'other' => 'Trường hợp khác hoặc chưa xác định được nhóm',
            ] as $value => $label): ?>
                <label class="option"><input type="radio" name="group" value="<?= e($value) ?>" required><span><?= e($label) ?></span></label>
            <?php endforeach ?>
        </fieldset>
        <fieldset data-step hidden>
            <legend tabindex="-1">Tình trạng nhà ở của bạn tại tỉnh hoặc thành phố có dự án?</legend>
            <p class="field-hint">Hãy xét cả người đứng đơn và vợ hoặc chồng, nếu có.</p>
            <label class="option"><input type="radio" name="housing" value="none" required><span>Chưa có nhà ở thuộc sở hữu tại địa phương có dự án</span></label>
            <label class="option"><input type="radio" name="housing" value="small" required><span>Có nhà ở, diện tích bình quân dưới 15 m²/người</span></label>
            <label class="option"><input type="radio" name="housing" value="large" required><span>Có nhà ở, diện tích bình quân từ 15 m²/người trở lên</span></label>
            <label class="option"><input type="radio" name="housing" value="unknown" required><span>Chưa rõ hoặc có trường hợp nhà ở công vụ</span></label>
        </fieldset>
        <fieldset data-step hidden>
            <legend tabindex="-1">Bạn đã được hỗ trợ nhà ở ở địa phương có dự án chưa?</legend>
            <label class="option"><input type="radio" name="support" value="no" required><span>Chưa từng mua, thuê mua NOXH hoặc nhận hỗ trợ về nhà ở tại địa phương này</span></label>
            <label class="option"><input type="radio" name="support" value="yes" required><span>Đã mua, thuê mua NOXH hoặc đã hưởng chính sách hỗ trợ nhà ở tại địa phương này</span></label>
            <label class="option"><input type="radio" name="support" value="unknown" required><span>Chưa xác định</span></label>
        </fieldset>
        <fieldset data-step hidden>
            <legend tabindex="-1">Bạn dự kiến xin giấy xác nhận qua đâu?</legend>
            <p class="field-hint">Cư trú và BHXH giúp xác định đầu mối giấy tờ. Công cụ dùng thông tin này để gợi ý nơi đối chiếu, không chấm điều kiện cư trú.</p>
            <label class="option"><input type="radio" name="proof" value="employer" required><span>Có cơ quan, đơn vị hoặc doanh nghiệp xác nhận</span></label>
            <label class="option"><input type="radio" name="proof" value="pension" required><span>Đang hưởng lương hưu do cơ quan BHXH chi trả</span></label>
            <label class="option"><input type="radio" name="proof" value="residence" required><span>Không có hợp đồng lao động, cần đối chiếu theo nơi ở</span></label>
            <label class="option"><input type="radio" name="proof" value="unknown" required><span>Chưa biết đầu mối xác nhận</span></label>
        </fieldset>
        <fieldset data-step hidden>
            <legend tabindex="-1">Thu nhập thực nhận của bạn thuộc trường hợp nào?</legend>
            <p class="field-hint">Dùng thu nhập thực nhận bình quân tháng, theo thời gian xác định áp dụng cho hồ sơ. Nếu đã kết hôn, nhập tổng thu nhập của hai vợ chồng.</p>
            <div class="form-grid">
                <label>Trường hợp
                    <select name="family" required>
                        <option value="">Chọn trường hợp</option>
                        <option value="single">Độc thân</option>
                        <option value="parent">Độc thân, đang nuôi con chưa thành niên</option>
                        <option value="married">Đã kết hôn</option>
                        <option value="unknown">Chưa rõ hoặc dùng điều kiện riêng của nhóm</option>
                    </select>
                </label>
                <label>Thu nhập thực nhận (VNĐ/tháng)
                    <input name="income" type="number" min="0" max="1000000000000" step="1" placeholder="Có thể để trống nếu chưa rõ">
                </label>
            </div>
        </fieldset>
        <div class="wizard-actions">
            <button type="button" class="button secondary" id="wizard-back" hidden>Quay lại</button>
            <button type="submit" class="button" id="wizard-next">Tiếp tục</button>
        </div>
    </form>
    <section class="panel article-panel prose reading" id="eligibility-result" tabindex="-1" hidden>
        <h2 id="eligibility-verdict"></h2>
        <ul id="eligibility-reasons"></ul>
        <h3>Giấy tờ cần chuẩn bị hoặc đối chiếu</h3>
        <ul id="eligibility-documents"></ul>
        <button class="button secondary" type="button" id="wizard-reset">Kiểm tra lại</button>
    </section>
    <aside class="reading source-note">
        <p>Kết quả có tính tham khảo. Kiểm tra thông báo dự án và quy định của tỉnh hoặc thành phố về thu nhập, giấy tờ và ưu tiên trước khi nộp.</p>
        <p><a href="https://vanban.chinhphu.vn/?docid=209627&amp;pageid=27160">Luật Nhà ở 2023</a> ·
            <a href="https://vanban.chinhphu.vn/?docid=217605&amp;pageid=27160">Nghị định 136/2026/NĐ-CP</a> ·
            <a href="https://chinhsachonline.chinhphu.vn/dang-ky-mua-nha-o-xa-hoi-bieu-mau-da-duoc-cap-nhat-89863.htm">Biểu mẫu cập nhật</a></p>
    </aside>
</div>
