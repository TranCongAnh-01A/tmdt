# Kế hoạch tinh chỉnh giao diện — chia theo trang

**Ngày lập:** 16/11/2026 · **Sửa lần 2:** 16/11/2026 (đổi từ chia theo phiên sang chia theo trang; đổi tên thương hiệu DuoHub → **GGStudio**) · **Áp dụng cho:** giao diện v2 (bố cục PlayDuo, bộ màu "Đêm sao")

Người dùng sẽ tự chỉnh từng trang theo ý mình. Mỗi **trang** là một cuộc trò chuyện mới với Claude Code: người dùng nói từng chỗ muốn chỉnh, Claude sửa, kiểm tra, ghi nhật ký rồi đóng. Số trang cần chỉnh do người dùng quyết định, không bắt buộc làm hết.

---

## 1. Trạng thái khi bắt đầu

- Giao diện v2 đã có đủ các trang (bảng ở mục 2). Chi tiết file ở mục "Giao diện v2" của `docs/plan/giao_dien_plan_20261111.md`.
- Thương hiệu: **GGStudio** (đổi tên 16/11/2026). Tên lấy từ Giao diện → Tùy biến → GGStudio; chữ cái ở logo tự lấy từ chữ đầu của tên.
- Màu: bộ **"Đêm sao"**, toàn bộ màu nằm trong khối `:root` đầu file `assets/css/main.css`. Font: Be Vietnam Pro.
- **Chưa có chế độ tối**: CSS còn khoảng 70 chỗ ghi thẳng `#fff`.
- Dữ liệu nghiệp vụ (ví, đơn, tin nhắn, đánh giá, xếp hạng) là **số minh họa** trong `inc/demo-data.php`. Provider, game, trang, menu, mệnh giá, phí là dữ liệu thật trong admin.
- Dữ liệu mẫu 16/11/2026: 62 Provider lấy ảnh nhân vật (`tools/seed-zzz.php`; 40 Partner, 13 Coach, 9 Editor), game có icon (meta `tmdt_icon`), đã bỏ PUBG và Free Fire. Ảnh nhân vật chỉ cắt vừa khung, không căn khuôn mặt.

---

## 2. Danh sách trang (làm theo thứ tự tùy người dùng)

Mỗi dòng là một "trang" để chỉnh. Khi chỉnh một trang mà phải sửa phần **dùng chung** (cột "Dùng chung"), Claude báo trước, sửa, rồi kiểm tra lại các trang khác đang dùng phần đó.

| # | Trang | File chính | Dùng chung |
|---|---|---|---|
| 0 | Nền tảng: nút, chip, ô nhập, panel, header + menu avatar, footer, nút chat nổi | `assets/css/main.css` mục 1–5, `header-tmdt.php`, `footer-tmdt.php` | Mọi trang |
| 1 | Trang chủ | `front-page.php`, `main.css` mục 8 | Thẻ Provider, cột game, hộp chat |
| 2 | Thuê Partner | `page-templates/template-partners.php` → `template-parts/list-page.php` | Thẻ Provider, `list-page.php` (cả 3 trang thuê) |
| 3 | Thuê Coach | `template-coaches.php` → `list-page.php` | Như trên, cột game |
| 4 | Dịch vụ Editor (trước là Highlight) | `template-editors.php` → `list-page.php` | Như trên, cột game |
| 5 | Hồ sơ Provider | `single-tmdt_provider.php`, `main.css` mục 10 | Hộp chat |
| 6 | Tin nhắn | `template-chat.php`, `template-parts/chat.php`, `main.js` ("Hộp trò chuyện") | Hộp chat trượt trên mọi trang |
| 7 | Bảng xếp hạng | `template-ranking.php`, `main.css` mục 12, `main.js` | — |
| 8 | Đăng nhập | `template-login.php`, `template-parts/auth.php` | Đăng ký |
| 9 | Đăng ký | `template-register.php`, `template-parts/auth.php` | Đăng nhập |
| 10 | Tổng quan (Kênh Provider) | `template-provider-dashboard.php` | Khung tài khoản |
| 11 | Thông tin cá nhân | `template-profile-edit.php` | Khung tài khoản |
| 12 | Danh sách theo dõi | `template-following.php` | Khung tài khoản, thẻ Provider |
| 13 | Lịch sử đặt đơn | `template-orders.php` | Khung tài khoản |
| 14 | Ví | `template-wallet.php` | Khung tài khoản |
| 15 | Lịch sử ví | `template-wallet-history.php` | Khung tài khoản |
| 16 | Nạp kim cương | `template-topup.php` (giữ `<form data-topup>`, `name="goi"`, `name="phuong-thuc"`) | Khung tài khoản; làm **sau cùng** vì cần gắn plugin |
| 17 | Trở thành Provider | `template-provider-apply.php` | Khung tài khoản |
| 18 | Trang chữ (Điều khoản, Chính sách, Hỗ trợ, Quy tắc) | `template-content.php`, `main.css` mục 14 | — |
| 19 | Plugin thanh toán | `inc/plugin-<tên>.php` | Nạp kim cương, Ví |

Khung tài khoản: `template-parts/account-start.php`, `account-end.php`, `main.css` mục 13. Menu trái lấy từ admin: Giao diện → Thiết lập Menu → "Tài khoản".

Gợi ý: chỉnh trang 0 trước (nền tảng), rồi trang đầu tiên của từng nhóm (1, 8, 10) để chốt phần dùng chung, các trang còn lại trong nhóm sẽ nhanh hơn. Làm trang riêng trước rồi mới sửa phần chung thì có thể phải sửa lại.

---

## 3. Quy tắc mỗi lần chỉnh một trang

- Model: Sonnet, effort medium, plugin `impeccable` (Trang 8, 9, 18: Sonnet, low, không cần plugin). Trang 19: Sonnet làm, **Opus review** (thanh toán).
- Hạn mức tuần trên 50%: vẫn dùng Sonnet. Trên 80%: chỉ Sonnet/Haiku, chạy một phiên một lúc.
- Bố cục và màu đã do người dùng chốt (giống ảnh PlayDuo). Khi bật `impeccable`, chỉ dùng nó để kiểm tra khoảng cách, tương phản, khả năng truy cập; **không** tự đổi bố cục, gradient hay chữ VIP/NEW mờ (CLAUDE.md: yêu cầu giống ảnh mẫu được ưu tiên).
- Hỏi người dùng muốn chỉnh gì trước khi sửa. Không tự đổi bố cục hay màu đã chốt.
- Xong: kiểm tra (mục 5), ghi nhật ký `docs/log/log_YYYYMMDD.md`, đánh dấu ở mục 6, đề xuất commit (chỉ commit khi người dùng đồng ý, hỏi trước khi push).

---

## 4. Tạo màn hình mới (khi cần thêm trang)

1. Tạo `page-templates/template-<ten>.php` có dòng `Template Name: GGStudio: <Tên>`, gọi `get_header( 'tmdt' )` / `get_footer( 'tmdt' )`. Trang thuộc khu tài khoản thì bọc nội dung giữa `get_template_part( 'template-parts/account-start' )` và `account-end`.
2. Lấy dữ liệu qua hàm trong `inc/data.php`, `inc/template-helpers.php`, `inc/demo-data.php`. Template không tự truy vấn.
3. Thêm slug vào `tmdt_url()` (`inc/template-helpers.php`) nếu trang khác cần link tới. Thêm icon menu ở `tmdt_menu_icon()` nếu trang nằm trong menu.
4. Tạo Trang trong admin: thêm vào mảng `$pages` của `tools/seed-demo.php` rồi chạy `C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe tools/seed-demo.php` (chỉ thêm, không xóa). Gắn vào menu cần thiết.
5. CSS mới viết vào `main.css` đúng mục, dùng biến `--tmdt-*`, không ghi thẳng mã màu.

---

## 5. Kiểm tra sau mỗi lần chỉnh

- `php -l` từng file PHP đã sửa (PHP 8.3.30).
- Mở trang vừa chỉnh và các trang dùng chung phần đã sửa (cột "Dùng chung") trên desktop và mobile 375px; console không lỗi JS.
- Không tràn ngang: nếu khung trình duyệt của app bị ẩn và không chụp được ảnh, đo bằng iframe trong JS (cách đã dùng ngày 12/11).
- Nút, tab, ô chọn vẫn hoạt động: hộp chat, menu avatar, tab, thư viện ảnh, form minh họa.

## 6. Tiến độ

| # | Trang | Trạng thái | Ngày | Ghi chú |
|---|---|---|---|---|
| 0 | Nền tảng | Gần xong | 16/11 | Đổi tên GGStudio, nạp ảnh/icon; header, footer, logo, thẻ Provider, cột game làm lại theo mẫu của người dùng; chưa chỉnh riêng nút, chip, ô nhập |
| 1 | Trang chủ | Xong | 16/11 | Áp mẫu người dùng; sau đó thành trang tổng hợp 3 dịch vụ (3 ô dịch vụ, cách hoạt động, xếp hạng tháng, vì sao an toàn, kêu gọi Provider) |
| 2 | Thuê Partner | Xong | 16/11 | Sửa lỗi bố cục; dải đầu trang + ô phong cách; thẻ hiện phong cách; Xem thêm; bỏ nhóm HOT. Chưa làm: lọc giá/giới tính/đánh giá, hàng online |
| 3 | Thuê Coach | Xong | 17/11 | Dải đầu trang màu Coach + 3 bước; thẻ ngang có rank, vị trí, dấu thẩm định; bỏ nhóm HOT; tab sắp xếp 2x2 trên mobile. Chưa làm: lọc vị trí/rank, Coach nổi bật theo game |
| 4 | Dịch vụ Editor | Xong | 17/11 | Đổi tên Highlight → Dịch vụ Editor (slug `/dich-vu-editor/`); dải đầu trang màu Editor + 3 bước + phí kết nối; ô phong cách to có số Editor; thẻ portfolio 16:9; bỏ nhóm HOT. Chưa làm: lọc theo giá trị khác, video mẫu thật |
| 5 | Hồ sơ Provider | Xong | 17/11 | Dải đầu theo màu dịch vụ; khung đặt đơn dính cột trái; Coach: rank + hình thức + minh chứng rank; Editor: khung kết nối + portfolio 5 mục + Xem tất cả; Partner không chọn game, không ảnh kỹ năng; nút Thuê/Đặt lịch/Kết nối mở popup thanh toán; thanh nút dính mobile. Chưa làm: ô link video Editor |
| 6 | Tin nhắn | Xong | 17/11 | Mobile: danh sách và khung chat thành 2 màn, có nút quay lại; mở thẳng khung chat khi đã biết người. Khung chat Editor khóa tới khi trả phí kết nối; bỏ thẻ Đặt đơn trong chat. Chưa làm: thẻ đầu khung theo dịch vụ, lọc dịch vụ |
| 7 | Bảng xếp hạng | Xong | 17/11 | 4 tab Đại gia/Partner/Coach/Editor theo màu dịch vụ; kỳ Tuần này/Tháng này/Tháng trước; sao + chỉ số riêng dịch vụ + nút Thuê/Kết nối (mở popup); Editor xếp theo lượt kết nối; nhãn TOP không bị che; gọn mobile |
| 8 | Đăng nhập | Xong | 17/11 | Khối giới thiệu 3 dịch vụ + một ví; nút hiện/ẩn mật khẩu; báo lỗi dưới ô, focus rõ; Quên mật khẩu, nhắc an toàn; mobile form lên trước. Form vẫn minh họa |
| 9 | Đăng ký | Xong | 17/11 | Như trang 8 + kiểm tra đủ 18 tuổi, ô xác nhận 18+, đồng ý Điều khoản + Chính sách; mật khẩu ≥ 8 ký tự có chữ và số |
| 10 | Tổng quan | Xong | 17/11 | Khung chung: thẻ người dùng + chuyển Người thuê/Provider, mô tả trang, menu thành hàng cuộn trên mobile. Trang: Nhận khách + trạng thái 3 dịch vụ, 5 chỉ số, thu nhập theo dịch vụ, tin nhắn khách |
| 11 | Thông tin cá nhân | Xong | 17/11 | Đổi ảnh bìa/đại diện, ngôn ngữ, múi giờ, SĐT + xác minh OTP (minh họa), cài đặt thông báo; nhãn game không giới hạn |
| 12 | Danh sách theo dõi | Xong | 17/11 | Thẻ Provider có sẵn, lọc theo dịch vụ, Hủy/Theo dõi lại |
| 13 | Lịch sử đặt đơn | Xong | 17/11 | Thẻ đơn theo màu dịch vụ; giờ × giá vs phí kết nối Editor (phiên 1 giờ); lọc dịch vụ; Xem chat, Khiếu nại, Thuê lại |
| 14 | Ví | Xong | 17/11 | Tách kim cương để thuê / để rút, tỷ giá nạp-rút, chi tiêu theo dịch vụ, giao dịch gần đây |
| 15 | Lịch sử ví | Xong | 17/11 | Thêm loại Nhận, cột Dịch vụ; bảng thành thẻ trên mobile |
| 16 | Nạp kim cương | Xong (giao diện) | 17/11 | Xác nhận ID, chi tiết đơn hàng, đơn giá mỗi gói, Thỏa thuận nạp, lưu ý an toàn. Giữ form `data-topup`, `goi`, `phuong-thuc`; plugin làm ở trang 19 |
| 17 | Trở thành Provider | Xong | 17/11 | 5 bước, chọn nhiều dịch vụ (phí cộng dồn), Coach: minh chứng rank, Editor: portfolio + phong cách, KYC |
| 18 | Trang chữ | Xong | 17/11 | Mục lục cột phải dính (mobile gập ở đầu trang), tô mục đang đọc; Hỗ trợ dạng hỏi đáp mở/đóng (block Chi tiết); viết lại nội dung 4 trang theo spec (`tools/seed-content-pages.php`), Chính sách bảo mật thay văn bản mẫu WordPress. Chưa làm: thanh chuyển 4 trang |
| 19 | Plugin thanh toán | Chưa làm | | Opus review |

## 7. Câu mở đầu cho mỗi lần chỉnh

Dán vào ô nhắn của phiên mới, đổi tên trang:

> Đọc `docs/plan/tinh_chinh_giao_dien_plan_20261116.md` và chỉnh **trang <tên trang>** (số thứ tự trong mục 2). Tôi sẽ nói từng chỗ muốn chỉnh. Xong thì kiểm tra theo mục 5, ghi nhật ký, cập nhật bảng tiến độ ở mục 6.
