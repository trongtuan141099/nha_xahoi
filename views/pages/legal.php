<div class="container page">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <header class="page-heading"><h1><?= e($title) ?></h1></header>
    <article class="panel article-panel prose reading">
    <?php if ($path === '/gioi-thieu'): ?>
        <p>An Cư NOXH là cổng tra cứu độc lập giúp người dân tìm thông tin dự án, chuẩn bị hồ sơ và ước tính khoản vay mua nhà ở xã hội.</p>
        <h2>Thông tin dự án đến từ đâu?</h2>
        <p>Ban biên tập tổng hợp từ cổng thông tin cơ quan quản lý và chủ đầu tư. Trang chi tiết hiển thị nguồn công bố khi có và ghi rõ những thông số đang cập nhật.</p>
        <h2 id="hinh-anh">Hình ảnh minh họa</h2>
        <p>Ảnh đô thị của Vinnie Cartabiano được đổi kích thước và chuyển sang WebP. <a href="https://commons.wikimedia.org/wiki/File:Buildings_in_HCMC,_Vietnam_(39741750094).jpg">Ảnh gốc</a> · <a href="https://creativecommons.org/licenses/by/2.0/">Giấy phép CC BY 2.0</a>.</p>
    <?php elseif ($path === '/lien-he'): ?>
        <p>Bạn có thể gửi góp ý, báo sai thông tin dự án hoặc đề nghị cập nhật nguồn công bố. Vui lòng ghi tên dự án, địa chỉ trang và nguồn thông tin đối chiếu.</p>
        <?php $email = noxh_env('NOXH_CONTACT_EMAIL'); ?>
        <?php if (filter_var($email, FILTER_VALIDATE_EMAIL)): ?>
            <p>Email ban biên tập <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>.</p>
        <?php else: ?><p>Địa chỉ email ban biên tập đang được cập nhật.</p><?php endif ?>
        <p>Vui lòng tránh gửi căn cước, giấy tờ thu nhập, mật khẩu hoặc bản chụp hồ sơ cá nhân. Câu hỏi về lịch và nơi nộp hồ sơ nên gửi đến đầu mối trong thông báo dự án.</p>
    <?php elseif ($path === '/chinh-sach-bao-mat'): ?>
        <h2>Dữ liệu của công cụ</h2>
        <p>Công cụ xử lý câu trả lời, số tiền và lịch trả nợ trong trình duyệt. Công cụ vay có thể nhận giá căn hộ mẫu qua URL. Khi tải CSV, tệp được tạo trên thiết bị của bạn.</p>
        <h2>Cookie và thống kê</h2>
        <p>Khi bật thống kê, website lưu ngày truy cập, đường dẫn trang đã bỏ tham số, phân loại bot và mã băm của mã khách ngẫu nhiên. Cookie thống kê hết hạn sau 30 ngày. Khu vực quản trị sử dụng cookie phiên và lưu tạm mã băm để giới hạn số lần thử đăng nhập. Máy chủ lưu nhật ký vận hành tùy theo cấu hình của đơn vị triển khai.</p>
        <h2>Dịch vụ bên ngoài</h2>
        <p>Website có thể tải thư viện giao diện và biểu đồ từ CDN. Nếu bật vị trí quảng cáo, đối tác được cấu hình có thể xử lý dữ liệu và sử dụng cookie theo chính sách riêng. Xem <a href="https://policies.google.com/technologies/partner-sites?hl=vi">cách Google sử dụng dữ liệu từ website đối tác</a> nếu quảng cáo Google được bật.</p>
        <p>Gửi yêu cầu hoặc câu hỏi về dữ liệu qua trang <a href="<?= e(url('/lien-he')) ?>">Liên hệ</a>.</p>
    <?php elseif ($path === '/dieu-khoan-su-dung'): ?>
        <h2>Sử dụng thông tin</h2>
        <p>Bạn có thể dùng nội dung để tìm hiểu dự án, đối chiếu giấy tờ và lập kế hoạch tài chính. Hãy kiểm tra văn bản và thông báo đang có hiệu lực trước khi gửi hồ sơ hoặc thanh toán.</p>
        <h2>Quyền đối với nội dung</h2>
        <p>Khi trích dẫn nội dung biên tập, vui lòng ghi nguồn và dẫn về trang gốc. Tài liệu, thương hiệu và hình ảnh của bên thứ ba áp dụng điều kiện của chủ sở hữu hoặc giấy phép đi kèm.</p>
    <?php else: ?>
        <h2>Thông tin dự án và kết quả rà soát</h2>
        <p>Ngày mở hồ sơ, giá, số căn và hình thức giao dịch có thể thay đổi theo từng đợt. Công cụ điều kiện cung cấp đánh giá sơ bộ. Đơn vị có thẩm quyền xem xét hồ sơ và xác nhận kết quả.</p>
        <h2>Ước tính tài chính</h2>
        <p>Lịch trả nợ sử dụng lãi suất bạn nhập và giả định lãi suất cố định trong kỳ mô phỏng. Số tiền thực tế phụ thuộc hợp đồng tín dụng, quy tắc làm tròn, ngày giải ngân, phí và điều kiện của bên cho vay.</p>
    <?php endif ?>
    </article>
</div>
