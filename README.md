# An Cư NOXH

Cổng tra cứu nhà ở xã hội sử dụng PHP thuần, SQLite, HTML, CSS và JavaScript. Website chạy tại chỗ trên XAMPP hoặc Apache có PHP.

## Cài đặt

1. Bật Apache trong XAMPP. Dùng PHP 8.0 trở lên với `pdo_sqlite` (SQLite 3.24+), MBString, DOM và GD có WebP. Apache cần `mod_rewrite`, `mod_dir`, `FollowSymLinks` và `AllowOverride All` cho thư mục ứng dụng.
2. Mở [trang chủ](http://localhost/nha_xahoi/). PHP tự tạo `storage/nha_xahoi.sqlite` và nạp ba dự án, hai bài cẩm nang và các vị trí quảng cáo mặc định tắt. `database.sql` chứa lược đồ SQLite, `storage/seed.sql` chứa nội dung mẫu và cả hai được nạp tự động lần đầu. PHP cần quyền ghi vào thư mục chứa tệp SQLite và chính tệp SQLite.
3. Khi đổi cấu hình, dùng cùng đường dẫn SQLite cho Apache và CLI. Khởi động lại Apache sau khi đổi cấu hình của Apache. Có thể bỏ qua biến đường dẫn khi dùng vị trí mặc định.

| Biến | Giá trị mặc định hoặc mục đích |
| --- | --- |
| NOXH_APP_URL | Mặc định web tự nhận tên miền và thư mục của `index.php`. Đặt URL HTTPS chính thức nếu cần cố định canonical hoặc sử dụng proxy đổi đường dẫn. |
| NOXH_SQLITE_PATH | Đường dẫn tuyệt đối tới tệp SQLite nếu dùng vị trí khác. Đặt thư mục lưu trữ ngoài vùng truy cập web khi triển khai công khai. |
| NOXH_CONTACT_EMAIL | Email nhận phản hồi hiển thị trên trang Liên hệ. |
| NOXH_TRAFFIC_ENABLED | 1 để bật thống kê, 0 để tắt. |
| NOXH_TAILWIND_CDN | 1 để tải Tailwind Play CDN, 0 để dùng CSS cục bộ. |
| NOXH_ADMIN_SETUP_CODE | Mã bí mật ngẫu nhiên ít nhất 24 ký tự dùng để đăng ký quản trị lần đầu qua tên miền. Bỏ trống nếu thiết lập trực tiếp trên máy XAMPP bằng localhost. |
| NOXH_ADMIN_RECOVERY_CODE | Mã khôi phục dùng một lần. Chọn chuỗi ngẫu nhiên từ 32 đến 128 ký tự gồm chữ cái, chữ số, `-` hoặc `_`. |
| NOXH_GOOGLE_SITE_VERIFICATION | Giá trị `content` của thẻ xác minh Google nếu chọn phương thức thẻ HTML. |

4. Trên máy XAMPP, mở [trang quản trị](http://localhost/nha_xahoi/admin). Khi chưa có quản trị viên, trang sẽ mở biểu mẫu đăng ký. Nhập tên, email và mật khẩu tạm, rồi đăng nhập và đổi sang mật khẩu mới để vào dashboard. Đăng ký đóng ngay sau khi tài khoản đầu tiên được tạo. Khi thiết lập qua tên miền HTTPS, cấu hình `NOXH_ADMIN_SETUP_CODE` trong môi trường Apache và nhập mã vào biểu mẫu. Xóa biến này sau khi hoàn tất thiết lập.
5. PHP cần quyền ghi vào `uploads/projects` và thư mục `upload_tmp_dir` được đặt ngoài vùng truy cập web. Để nhận ảnh tối đa 8 MB, đặt `upload_max_filesize` ít nhất 8M và `post_max_size` lớn hơn, ví dụ 10M. Bật `log_errors` và tắt `display_errors` ở máy chủ công khai.

## Quên mật khẩu quản trị

Khi chuyển tệp SQLite từ máy cũ lên hosting, tài khoản và mật khẩu gần nhất trong tệp đó tiếp tục được dùng. SQLite chỉ lưu bản băm nên khôi phục sẽ đặt mật khẩu mới. Khi dùng SQLite mới, tạo tài khoản đầu tiên theo bước cài đặt bằng `NOXH_ADMIN_SETUP_CODE`.

1. Đặt `NOXH_ADMIN_RECOVERY_CODE` trong cấu hình môi trường PHP của hosting. Nếu Apache cho phép `SetEnv` trong `.htaccess`, có thể thêm dòng sau vào **bản `.htaccess` trên hosting** và thay phần `MA_NGAU_NHIEN_CUA_BAN` bằng mã sinh từ trình quản lý mật khẩu. Giữ mã trong trình quản lý mật khẩu và tránh đưa vào kho Git.

   ```apache
   SetEnv NOXH_ADMIN_RECOVERY_CODE "MA_NGAU_NHIEN_CUA_BAN"
   ```

2. Mở trang đăng nhập Admin qua HTTPS, chọn **Quên mật khẩu?**, rồi nhập email quản trị, mã khôi phục và mật khẩu mới. Mã có hiệu lực cho tài khoản quản trị đang hoạt động trên bản cài đặt đó.
3. Đăng nhập bằng mật khẩu mới. Mã đã dùng bị đánh dấu trong SQLite, các phiên đăng nhập cũ hết hiệu lực. Xóa biến môi trường sau khi sử dụng hoặc tạo mã ngẫu nhiên khác để chuẩn bị cho lần sau.

## Chuyển dữ liệu từ MySQL hoặc MariaDB cũ

Nếu bạn đã có dữ liệu biên tập, hãy tạm dừng ghi vào website cũ và giữ bản sao CSDL nguồn. Đặt `NOXH_LEGACY_MYSQL_DSN` (ví dụ `mysql:host=127.0.0.1;port=3306;dbname=nha_xahoi;charset=utf8mb4`), `NOXH_LEGACY_MYSQL_USER`, `NOXH_LEGACY_MYSQL_PASSWORD` và `NOXH_SQLITE_PATH` trong phiên CLI. Tài khoản nguồn chỉ cần đọc. `NOXH_SQLITE_PATH` cần trỏ tới **tệp mới** chưa tồn tại.

~~~powershell
& D:/xampp/php/php.exe bin/migrate-mysql.php
~~~

Lệnh giữ dự án, địa phương, cẩm nang, cấu hình quảng cáo, lượt truy cập và tài khoản quản trị. Bộ đếm lần thử đăng nhập bắt đầu lại. Giữ nguyên thư mục `uploads/projects` vì tệp SQLite lưu đường dẫn ảnh. Sau khi đối chiếu kết quả, trỏ Apache và CLI tới tệp SQLite đã chuyển. `pdo_mysql` chỉ cần cho lệnh chuyển một lần.

## Triển khai

- Khi cài trong một thư mục con, tải cả thư mục `assets` và tệp ẩn `.htaccess` cùng cấp với `index.php`. Ví dụ, cài tại `public_html/tracuunhaoxahoi` rồi truy cập `/tracuunhaoxahoi/`. Nếu hosting đã có `NOXH_APP_URL` cũ, xóa biến để tự nhận đường dẫn hoặc cập nhật thành `https://tt-hub.io.vn/tracuunhaoxahoi` cho tên miền này.
- Dùng chứng chỉ TLS trên Apache và hostname chính thức trong virtual host. Nếu chạy sau proxy kết thúc TLS, cấu hình lớp chuyển HTTPS ở proxy và chuyển thông tin scheme chỉ qua cấu hình proxy đáng tin cậy để tránh vòng lặp. Cấu hình mặc định của .htaccess dành cho HTTPS tại Apache hoặc loopback XAMPP.
- /sitemap.xml liệt kê nội dung đã xuất bản. Canonical dùng địa chỉ tự nhận hoặc giá trị `NOXH_APP_URL` nếu đã đặt. Với cài đặt trong thư mục con, cấu hình robots.txt của toàn tên miền để khai báo sitemap của thư mục đó.
- Tailwind qua Play CDN được giữ theo yêu cầu. CSS cục bộ tải trực tiếp và bao phủ bố cục. Có thể tắt Play CDN bằng biến môi trường khi ưu tiên tốc độ lúc đưa lên production. Chart.js chỉ được tải ở trang tính vay và dashboard.
- Quảng cáo mặc định tắt. Admin hỗ trợ mã trong head, trong bài và sidebar. Chỉ dán mã của đối tác tin cậy. Khi dùng AdSense, dùng mã tài khoản thực, thiết lập ads.txt và cấu hình quyền riêng tư/cơ chế đồng ý phù hợp với đối tượng người truy cập.
- Unique Visitors dựa trên mã khách theo cookie. Bot được nhận diện theo User-Agent. Thiết lập chu kỳ dọn traffic_logs dựa trên chính sách lưu trữ của đơn vị vận hành và cập nhật chính sách bảo mật công khai tương ứng.
- Để sao lưu thủ công, tạm dừng các tiến trình đang ghi rồi sao chép tệp SQLite và thư mục `uploads/projects`. Giữ bản sao ở nơi riêng tư vì tệp chứa tài khoản, cấu hình quảng cáo và thống kê truy cập.
- Công cụ điều kiện dùng ngưỡng tham chiếu theo Nghị định 136/2026/NĐ-CP cho nhóm áp dụng. Khi quy định hoặc biểu mẫu thay đổi, cập nhật assets/js/eligibility.js và nguồn tham chiếu trong trang công cụ.

## Google Search Console và favicon

1. Với bản cài hiện tại, thêm tài sản **Tiền tố URL** `https://tt-hub.io.vn/tracuunhaoxahoi/`. Nếu Google cấp tệp HTML, tải nguyên tệp lên thư mục chứa `index.php` và mở đúng địa chỉ mà Google chỉ định trước khi bấm xác minh. Nếu chọn thẻ HTML, đặt giá trị `content` vào `NOXH_GOOGLE_SITE_VERIFICATION`. Giữ phương thức xác minh sau khi hoàn tất. [Hướng dẫn xác minh](https://support.google.com/webmasters/answer/9008080)
2. Gửi `https://tt-hub.io.vn/tracuunhaoxahoi/sitemap.xml` trong mục **Sơ đồ trang web**. Dùng **Kiểm tra URL** với trang chủ và các trang cốt lõi. Nếu quản lý thư mục gốc của tên miền, có thể thêm dòng `Sitemap: https://tt-hub.io.vn/tracuunhaoxahoi/sitemap.xml` vào `robots.txt` cấp tên miền. [Hướng dẫn sitemap](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap)
3. Icon dùng chung ở `assets/img/an-cu-noxh.png` (192 × 192). Google hỗ trợ favicon và tên website ở cấp tên miền hoặc tên miền phụ. Nếu giữ thư mục `/tracuunhaoxahoi/`, favicon trên Google dùng chung với `tt-hub.io.vn`. Để dùng icon này cho cả tên miền, trang chủ tên miền cần truy cập được và xuất thẻ `<link rel="icon" href="/tracuunhaoxahoi/assets/img/an-cu-noxh.png">`. Nếu muốn nhận diện riêng, phân phối cổng tại gốc một tên miền phụ. Khi ứng dụng ở gốc, trang chủ tự xuất `WebSite` JSON-LD. [Favicon trên Google](https://developers.google.com/search/docs/appearance/favicon-in-search) · [Tên website trên Google](https://developers.google.com/search/docs/appearance/site-names)

| Cụm truy vấn cần theo dõi | Trang ưu tiên |
| --- | --- |
| tra cứu dự án nhà ở xã hội, dự án NOXH đang nhận hồ sơ | Trang chủ |
| nhà ở xã hội Đồng Nai, nhà ở xã hội TP.HCM, nhà ở xã hội Bình Dương | Trang tỉnh hoặc khu vực tương ứng |
| điều kiện mua nhà ở xã hội | Công cụ kiểm tra điều kiện |
| hồ sơ mua nhà ở xã hội gồm những gì, thủ tục mua NOXH | Cẩm nang và bài chuẩn bị hồ sơ |
| tính lãi vay nhà ở xã hội, tính tiền trả góp NOXH | Công cụ tính vay |

Đây là các cụm theo nhu cầu người tìm. Khi báo cáo **Hiệu suất** có dữ liệu, đối chiếu truy vấn và trang đích theo lượt hiển thị, lượt nhấp và CTR để chọn nội dung cần mở rộng. Google có thể chọn tiêu đề, đoạn mô tả và cách hiển thị phù hợp với từng truy vấn. [Tiêu đề trong kết quả tìm kiếm](https://developers.google.com/search/docs/appearance/title-link) · [Đoạn mô tả](https://developers.google.com/search/docs/appearance/snippet)

## Ảnh minh họa

Ảnh đô thị “Buildings in HCMC, Vietnam” của Vinnie Cartabiano, giấy phép CC BY 2.0. Bản đi kèm được đổi kích thước, cắt cho thẻ dự án và chuyển WebP.
[Nguồn ảnh](https://commons.wikimedia.org/wiki/File:Buildings_in_HCMC,_Vietnam_(39741750094).jpg) · [Giấy phép](https://creativecommons.org/licenses/by/2.0/)
