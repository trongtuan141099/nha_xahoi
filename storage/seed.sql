INSERT INTO provinces (name, slug, meta_title, meta_description) VALUES
    ('Đồng Nai', 'dong-nai', 'Dự án nhà ở xã hội Đồng Nai', 'Tra cứu dự án NOXH, quy mô và thông tin nộp hồ sơ tại Đồng Nai.'),
    ('TP. Hồ Chí Minh', 'tphcm', 'Dự án nhà ở xã hội TP.HCM', 'Tra cứu dự án NOXH tại TP.HCM, bao gồm các khu vực sau sắp xếp địa giới.'),
    ('Hà Nội', 'ha-noi', 'Dự án nhà ở xã hội Hà Nội', 'Tra cứu dự án NOXH và thông tin nộp hồ sơ tại Hà Nội.')
ON CONFLICT(slug) DO NOTHING;

-- Bình Dương cũ là vùng tra cứu con của TP.HCM theo Nghị quyết 202/2025/QH15.
INSERT INTO provinces (parent_id, name, slug, meta_title, meta_description)
SELECT city.id, 'Bình Dương (khu vực cũ)', 'binh-duong', 'Dự án nhà ở xã hội khu vực Bình Dương',
    'Tra cứu dự án NOXH tại địa bàn Bình Dương trước sáp nhập, nay thuộc TP.HCM.'
FROM provinces AS city WHERE city.slug = 'tphcm'
ON CONFLICT(slug) DO NOTHING;

INSERT INTO projects (
    province_id, name, slug, locality, address, developer, status, unit_count,
    excerpt, body_html, source_url, source_checked_on, meta_title, meta_description,
    is_featured, published_at
) VALUES
(
    (SELECT id FROM provinces WHERE slug = 'dong-nai'),
    'Nhà ở xã hội A6–A7', 'nha-o-xa-hoi-a6-a7', 'Phường Trấn Biên',
    'Đường Nguyễn Ái Quốc, phường Trấn Biên, Đồng Nai', 'Công ty Cổ phần Kinh doanh nhà Đồng Nai',
    'completed', 435,
    'Dự án nhà ở xã hội tại Quang Vinh, Biên Hòa trước đây, có 435 căn và đã bàn giao kỹ thuật.',
    '<h2>Vị trí và quy mô</h2><p>Dự án nằm trên đường Nguyễn Ái Quốc, tại phường Trấn Biên, khu vực phường Quang Vinh, thành phố Biên Hòa trước đây. Quy mô gồm 348 căn để bán và 87 căn cho thuê.</p><h2>Tiến độ và hồ sơ</h2><p>Lễ bàn giao kỹ thuật diễn ra ngày 24/12/2024. Tại thời điểm đó, chủ đầu tư đã ký hợp đồng mua bán với 348 người đủ điều kiện. Hãy tra cứu thông báo của chủ đầu tư hoặc Sở Xây dựng Đồng Nai nếu cần thông tin về căn cho thuê.</p>',
    'https://dongnai.gov.vn/vi/news/chuong-trinh-ke-hoach-phat-trien-ktxh/ban-giao-ky-thuat-435-can-nha-o-xa-hoi-a6-a7-tai-thanh-pho-bien-hoa-49928.html',
    '2026-11-26', 'Nhà ở xã hội A6–A7 Đồng Nai | 435 căn',
    'Thông tin nhà ở xã hội A6–A7 tại phường Trấn Biên, Đồng Nai, quy mô 435 căn và mốc bàn giao kỹ thuật.',
    1, '2026-11-26 00:00:00'
),
(
    (SELECT id FROM provinces WHERE slug = 'binh-duong'),
    'Nhà ở an sinh xã hội Becamex – Khu 3 Định Hòa', 'becamex-khu-3-dinh-hoa', 'Phường Chánh Hiệp',
    'Phường Chánh Hiệp, TP.HCM (khu vực Thủ Dầu Một, Bình Dương cũ)', 'Becamex IDC',
    'under_construction', 1178,
    'Giai đoạn 1 của Khu 3 Định Hòa dự kiến cung cấp 1.178 căn hộ tại khu vực Bình Dương cũ.',
    '<h2>Vị trí và phạm vi</h2><p>Khu 3 Định Hòa thuộc phường Chánh Hiệp, TP.HCM. Số căn trên trang áp dụng cho giai đoạn 1 của Khu 3.</p><h2>Quy mô công bố</h2><p>Becamex giới thiệu ba khối chung cư cao 20 tầng, với 1.178 căn hộ. Hãy đối chiếu thông báo chính thức của chủ đầu tư khi cần biết hình thức giao dịch, giá và lịch nhận hồ sơ.</p>',
    'https://nhaoxahoibecamex.com.vn/bai-viet/nha-o-an-sinh-xa-hoi-khu-3-dinh-hoa',
    '2026-11-26', 'NOXH Becamex Khu 3 Định Hòa, Bình Dương cũ',
    'Thông tin 1.178 căn hộ giai đoạn 1 tại Khu 3 Định Hòa, phường Chánh Hiệp, TP.HCM, thuộc khu vực Bình Dương cũ.',
    1, '2026-11-26 00:00:00'
),
(
    (SELECT id FROM provinces WHERE slug = 'tphcm'),
    'Nhà ở xã hội Lê Thành Tân Kiên', 'le-thanh-tan-kien', 'Xã Tân Nhựt',
    'Đường Nguyễn Cửu Phú, xã Tân Nhựt, TP.HCM', 'Công ty TNHH Thương mại Xây dựng Lê Thành',
    'under_construction', 1445,
    'Chủ đầu tư công bố dự án tại xã Tân Nhựt có 1.445 căn NOXH.',
    '<h2>Vị trí và quy mô</h2><p>Dự án nằm tại khu vực đường Nguyễn Cửu Phú và Võ Văn Kiệt nối dài. Theo chủ đầu tư, dự án có bốn khối NOXH và hai khối thương mại dịch vụ. Quy mô 1.445 căn là phần NOXH.</p><h2>Theo dõi thông báo</h2><p>Hãy kiểm tra hình thức giao dịch, số căn từng đợt và thời gian nhận hồ sơ qua kênh công bố chính thức của dự án.</p>',
    'https://lethanh.com.vn/chung-cu-le-thanh-tan-kien-1',
    '2026-11-26', 'Nhà ở xã hội Lê Thành Tân Kiên | TP.HCM',
    'Vị trí dự án Lê Thành Tân Kiên tại xã Tân Nhựt, TP.HCM và quy mô 1.445 căn nhà ở xã hội theo chủ đầu tư.',
    1, '2026-11-26 00:00:00'
)
ON CONFLICT(slug) DO NOTHING;

INSERT INTO posts (title, slug, excerpt, body_html, meta_title, meta_description, published_at) VALUES
(
    'Chuẩn bị hồ sơ đăng ký mua nhà ở xã hội', 'chuan-bi-ho-so-mua-nha-o-xa-hoi',
    'Các bước xác định nhóm đối tượng, tìm đúng biểu mẫu và kiểm tra hồ sơ trước ngày nộp.',
    '<h2>Đọc thông báo của đợt nhận hồ sơ</h2><p>Ghi lại tên dự án, loại giao dịch, khoảng thời gian, địa điểm và phương thức tiếp nhận. Tải biểu mẫu từ kênh được nêu trong thông báo và kiểm tra ngày cập nhật của mẫu.</p><h2>Xác định giấy tờ theo trường hợp của bạn</h2><p>Chuẩn bị đơn đăng ký theo mẫu và giấy tờ chứng minh nhóm đối tượng. Đối chiếu danh mục về tình trạng nhà ở và thu nhập theo nhóm của mình. Nếu thông báo yêu cầu xác nhận, hãy kiểm tra đơn vị có thẩm quyền và thời hạn của giấy xác nhận.</p><h2>Kiểm tra trước khi nộp</h2><p>Đối chiếu họ tên và thông tin định danh giữa các giấy tờ. Lưu bản sao bộ hồ sơ và chứng từ tiếp nhận để bổ sung hoặc tra cứu khi cần.</p><p>Tra cứu <a href="https://vanban.chinhphu.vn/?docid=210760&amp;pageid=27160">Nghị định 100/2024/NĐ-CP</a> và các văn bản sửa đổi, trong đó có <a href="https://vanban.chinhphu.vn/?docid=217605&amp;pageid=27160">Nghị định 136/2026/NĐ-CP</a>.</p>',
    'Hồ sơ mua nhà ở xã hội | Các bước chuẩn bị',
    'Cách tìm thông báo nhận hồ sơ, xác định giấy tờ theo nhóm đối tượng và rà soát hồ sơ mua NOXH trước khi nộp.',
    '2026-11-26 00:00:00'
),
(
    'Cách đọc thông báo tiếp nhận hồ sơ nhà ở xã hội', 'cach-doc-thong-bao-tiep-nhan-ho-so-noxh',
    'Cách kiểm tra thông tin một đợt nhận hồ sơ và tránh nhầm giữa các đợt hoặc các loại giao dịch.',
    '<h2>Kiểm tra đơn vị công bố và số đợt</h2><p>Tìm thông báo trên kênh chính thức của chủ đầu tư hoặc cơ quan quản lý. So tên pháp lý của dự án, số đợt, ngày phát hành và thông báo điều chỉnh nếu có.</p><h2>Kiểm tra loại giao dịch và số căn</h2><p>Ghi lại số căn của riêng đợt này và xác định hồ sơ dành cho mua, thuê hay thuê mua. Nếu thông báo ghi giá dự kiến, hãy ghi lại đơn vị tính và đọc phần giải thích về các khoản chi phí đi kèm.</p><h2>Ghi rõ hạn nộp và cách liên hệ</h2><p>Đối chiếu giờ nhận hồ sơ, địa chỉ hoặc cổng tiếp nhận trực tuyến. Khi có yêu cầu đặt cọc hoặc chuyển tiền, hãy xác minh tài khoản và căn cứ thanh toán qua đầu mối được ghi trong thông báo chính thức.</p>',
    'Cách đọc thông báo tiếp nhận hồ sơ NOXH',
    'Hướng dẫn kiểm tra thông báo chính thức, phân biệt mua, thuê và thuê mua, xác định hạn và nơi nộp hồ sơ NOXH.',
    '2026-11-26 00:00:00'
)
ON CONFLICT(slug) DO NOTHING;

INSERT INTO ads_settings (placement, label) VALUES
    ('header', 'Header'), ('in_article', 'Trong bài viết'), ('sidebar', 'Sidebar')
ON CONFLICT(placement) DO NOTHING;
