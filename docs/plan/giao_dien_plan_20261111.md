# Thiết kế giao diện: Nền tảng thuê Game Partner, Coach & Editor

_Cập nhật 12/11/2026 · Đi kèm [Spec bản 0.4](../spec/nen_tang_thue_game_spec_20261111.md)_

> ⚠️ **Giao diện hiện tại là v2 (12/11/2026)**, dựng theo bố cục ảnh chụp PlayDuo người dùng gửi (`C:\Users\caube\Downloads\ảnh minh họa nền tảng\clone web`). Mục 1–2, 5, 6 dưới đây mô tả bản v1 đã gỡ, chỉ để tham khảo; bản v2 xem mục "Giao diện v2" cuối file. Vẫn dùng được: **danh sách màn hình (mục 3)** và **nội dung trong admin (mục 7)**. Sao lưu code v1: `C:\laragon\www\tmdt\_backup\woodmart-child_giao-dien-v1_20261112.zip`.

Tài liệu này là định hướng để thiết kế và code giao diện trong child theme `woodmart-child`. Phạm vi theo mục 2.4 của spec:
- Trang công khai: làm đầy đủ giao diện.
- Màn hình nghiệp vụ: chỉ làm giao diện, dùng dữ liệu mẫu.
- Admin: dùng wp-admin.
- Plugin thanh toán: tích hợp sau cùng.

---

## 1. Định hướng chung

- **Loại sản phẩm:** marketplace dịch vụ P2P (thuê theo giờ, chat, ví kim cương), không phải shop bán hàng.
- **Vì sao đổi hướng (11/11/2026):** bản đầu dùng nền đen + tím neon, giống PlayerDuo, E-Pal và cũng là kiểu giao diện AI hay sinh ra. Bản hiện tại làm lại theo hướng dẫn của bộ skill [impeccable](https://github.com/pbakaus/impeccable).
- **Bối cảnh sử dụng quyết định sáng/tối:** người thuê lướt danh sách giữa hai trận để so giá, rank, đánh giá rồi trả tiền thật. Việc chính là đọc và so sánh, nên chọn **nền sáng**, chữ đậm, mật độ thông tin vừa phải.
- **Chiến lược màu "Committed":** một màu thương hiệu **xanh chanh** phủ nguyên khối (hero, dải đăng ký Provider), phần còn lại là nền sáng và mực xanh đậm. Trong nhóm web cùng loại chưa ai dùng màu này (PlayerDuo, E-Pal: tím; Metafy: đen + vàng).
- **Màn hình đầu tiên là "sàn", không phải banner:** thanh tìm (chọn dịch vụ + game) và bảng người đang online nằm ngay trong hero.
- **Mỗi khối một kiểu trình bày theo nội dung:** Partner dạng thẻ, Coach dạng dòng ưu tiên chữ, ba dịch vụ dạng bảng so sánh có vạch ngăn, các bước dạng danh sách đánh số, lý do tin cậy dạng danh sách gạch ngang.
- **Bắt buộc:** responsive (375px, 768px, 1024px, 1440px), giao diện tiếng Việt. Dark mode chưa làm.

### Những thứ không dùng (theo impeccable)

- Chữ gradient, nền gradient, bóng phát sáng, kính mờ (backdrop blur).
- Dòng chữ nhỏ in hoa phía trên tiêu đề (eyebrow).
- Cụm "con số lớn + nhãn nhỏ" trong hero, và mọi số liệu tự bịa.
- Dãy thẻ cùng cỡ kiểu "icon trong ô vuông bo góc + tiêu đề + mô tả".
- Thẻ lồng trong thẻ; viền màu dày một bên.
- Hiệu ứng thẻ nhấc lên khi hover. Hover chỉ đổi màu viền, nền hoặc gạch chân.
- Khung ảnh/video giả. Chưa có ảnh thật thì dùng avatar chữ cái và ghi rõ là dữ liệu minh họa.
- Emoji làm icon. Icon là SVG tự vẽ, cùng một độ dày nét.

## 2. Hệ thống thiết kế

Toàn bộ biến nằm ở `:root` trong `assets/css/main.css`. Màu viết bằng OKLCH (độ sáng, độ đậm, sắc).

### 2.1 Màu

| Vai trò | Giá trị | Biến CSS | Dùng cho |
|---|---|---|---|
| Thương hiệu | `oklch(0.9 0.19 120)` (xanh chanh) | `--tmdt-brand` | Nền hero, dải đăng ký Provider, nền hover của link/menu, nút "+" nạp |
| Mực | `oklch(0.21 0.025 165)` | `--tmdt-ink` | Tiêu đề, nút chính, viền nhấn, nền footer |
| Nền trang | `oklch(0.975 0.006 120)` | `--tmdt-bg` | Nền chung |
| Bề mặt | `#fff` | `--tmdt-surface` | Header, thẻ, bảng trong hero |
| Chữ / chữ phụ | `oklch(0.27 0.02 165)` / `oklch(0.46 0.02 165)` | `--tmdt-text`, `--tmdt-text-muted` | Nội dung |
| Đường kẻ | `oklch(0.87 0.012 140)` | `--tmdt-line` | Viền thẻ, vạch ngăn |
| Chữ phụ trên nền thương hiệu | `oklch(0.34 0.06 140)` | `--tmdt-on-brand-muted` | Lấy theo sắc của nền, không dùng xám |
| Online / đã thẩm định | `oklch(0.52 0.15 150)` | `--tmdt-online` | Chấm online, nhãn "Đã thẩm định" |
| Sao đánh giá | `oklch(0.72 0.16 75)` | `--tmdt-star` | Icon sao |
| Cảnh báo | `oklch(0.86 0.15 90)` | `--tmdt-warn` | Tiêu đề cảnh báo an toàn ở footer |

- **Nút chính** luôn là nền mực, chữ trắng. Màu thương hiệu dành cho các khối nền, không dùng làm màu nút chính.
- **Nút phụ** là viền mực, hover thành nền mực.
- Không còn 3 màu riêng cho 3 dịch vụ; phân biệt dịch vụ bằng chữ.

### 2.2 Font

| Dùng cho | Font | Ghi chú |
|---|---|---|
| Tiêu đề | **Bricolage Grotesque** (600, 700, 800) | Có nét riêng, đủ dấu tiếng Việt |
| Nội dung | **Be Vietnam Pro** (400–700) | Thiết kế cho tiếng Việt, dấu rõ ở cỡ nhỏ |

Đã kiểm tra ngày 11/11/2026: cả hai font đều có bộ ký tự tiếng Việt trên Google Fonts. Exo 2, Chakra Petch (bản đầu) và Russo One (không có dấu tiếng Việt) đã bị loại.

### 2.3 Nguyên tắc tương tác và chuyển động

- Mọi phần tử bấm được có `cursor: pointer`, trạng thái hover và focus nhìn thấy được (viền focus 2px màu mực).
- Chuyển trạng thái 140ms, chỉ đổi màu. Chuyển động vị trí duy nhất là ngăn kéo menu mobile (260ms), tắt khi người dùng bật "giảm chuyển động".
- Màu bôi đen chữ, con trỏ nhập, thanh cuộn lấy theo bảng màu.
- Khoảng cách theo thang 4px (`--tmdt-s1` đến `--tmdt-s8`); phía trên tiêu đề rộng hơn phía dưới.

### 2.4 Thành phần dùng chung

| Thành phần | File | Nội dung |
|---|---|---|
| Header + ngăn kéo mobile | `header-tmdt.php` | Logo chữ, menu 3 dịch vụ, tìm kiếm, ô số dư kim cương, đăng nhập/đăng ký |
| Footer | `footer-tmdt.php` | Nền mực; liên kết, cảnh báo an toàn, ghi chú 18+ và "dữ liệu minh họa" |
| Thẻ Partner | `template-parts/card-provider.php` | Avatar, tên, trạng thái, game/rank/role, giá, sao, nút Nhắn tin |
| Dòng Coach | `template-parts/row-coach.php` | Rank in đậm, nhãn Đã thẩm định, phần giới thiệu, giá, sao |
| Thẻ Editor | `template-parts/card-editor.php` | Phong cách dựng làm tiêu đề, mô tả, số video mẫu, nút "Mở chat 1 giờ" kèm phí kết nối |
| Avatar chữ cái | class `tmdt-avatar` | Ô vuông bo góc, màu nhạt theo biến `--h`; thay bằng ảnh thật khi có |

## 3. Danh sách màn hình

Ưu tiên: **P1** là phải có để demo, **P2** là nên có, **P3** là nếu còn thời gian.

### A. Trang công khai

| # | Màn hình | Thành phần chính | Ưu tiên |
|---|---|---|---|
| 1 | Trang chủ | Hero giới thiệu 3 dịch vụ + CTA → game nổi bật → Provider đang online → Provider nổi bật theo game → "Cách hoạt động" 3 bước → các yếu tố tin cậy (KYC, hợp đồng, chỉ người đã thuê mới được đánh giá) → CTA đăng ký làm Provider | P1 |
| 2 | Danh sách Partner | **Không lọc theo game** (chơi game gì hai bên tự trao đổi qua chat); lọc giá, giới tính, sao, online, phong cách; sắp xếp; lưới thẻ Provider | P1 |
| 3 | Danh sách Coach | Như trang Partner, nhấn mạnh huy hiệu "Đã thẩm định rank" | P1 |
| 4 | Danh sách Editor | Lọc theo phong cách (cinematic, meme, montage, short, phân tích); hiển thị giá kết nối cố định | P1 |
| 5 | Hồ sơ Provider | Ảnh, bio, tab theo từng game (rank, role), giá, trạng thái, huy hiệu, đánh giá theo tiêu chí, nút **Nhắn tin** cố định ở cạnh dưới trên mobile. Coach có thêm khu minh chứng rank. Editor có thêm portfolio và nút **Trả X💎 để mở chat** | P1 |
| 6 | Landing theo dịch vụ / theo game | Dùng chung một template, lọc sẵn theo game | P2 |
| 7 | Bảng xếp hạng tháng | 3 tab Partner, Coach, Editor | P2 |
| 8 | Blog / cẩm nang | Dùng giao diện blog của Woodmart | P3 |
| 9 | Điều khoản, chính sách, quy tắc cộng đồng, hỗ trợ/FAQ | Trang tĩnh | P2 |

### B. Tài khoản & Client (dữ liệu mẫu)

| # | Màn hình | Thành phần chính | Ưu tiên |
|---|---|---|---|
| 10 | Đăng ký / đăng nhập | Email, SĐT (OTP), Google, Facebook, Discord; có trường ngày sinh và chặn người dưới 18 tuổi | P1 |
| 11 | Xác minh SĐT (OTP) | | P2 |
| 12 | **Chat với Provider** | Danh sách hội thoại + khung chat; **thẻ "Chốt đơn"** (số giờ × đơn giá = tổng 💎) + nút **Thanh toán**; cảnh báo khi chat có SĐT/Zalo; nút báo cáo | P1, màn quan trọng nhất |
| 13 | Phiên kết nối Editor | Chat + **đồng hồ đếm ngược 1 giờ**, trạng thái còn hiệu lực/hết hạn, nút kết nối lại | P1 |
| 14 | **Nạp kim cương** | Tìm ID → xác nhận avatar → chọn QR/ATM → lưới mệnh giá (nhãn Bonus) → chi tiết đơn → tick đồng ý → hộp xác nhận 18+ kèm cảnh báo lừa đảo | P1 (nối plugin ở giai đoạn cuối) |
| 15 | Kết quả thanh toán | Thành công / thất bại | P2 |
| 16 | Ví & lịch sử giao dịch | Số dư, lọc theo nạp/chi/nhận | P1 |
| 17 | Lịch sử đơn + chi tiết đơn | Trạng thái đơn | P2 |
| 18 | Viết đánh giá | Sao + 4 tiêu chí (thái độ, kỹ năng, đúng giờ, giao tiếp) + bình luận | P2 |
| 19 | Mở khiếu nại | Lý do, ảnh bằng chứng, chọn log chat, thời hạn 48 giờ | P2 |
| 20 | Hồ sơ cá nhân & cài đặt | Thông tin, game liên kết, thông báo, 2FA | P3 |
| 21 | Giới thiệu bạn bè / voucher | | P3 |

### C. Trở thành Provider (wizard nhiều bước, dữ liệu mẫu)

| # | Màn hình | Ưu tiên |
|---|---|---|
| 22 | Đơn đăng ký Provider: chọn dịch vụ → game & rank → minh chứng (Coach) → KYC (CCCD + selfie) → phí đăng ký → chờ duyệt | P1 |
| 23 | Trạng thái đơn: đang duyệt / từ chối (đã hoàn phí) / được duyệt | P2 |
| 24 | Ký hợp đồng điện tử: xem, ký, xác nhận | P2 |

### D. Provider (dữ liệu mẫu)

| # | Màn hình | Ưu tiên |
|---|---|---|
| 25 | Dashboard thu nhập: kim cương nhận, số đơn, sao trung bình, thời gian phản hồi | P1 |
| 26 | Quản lý hồ sơ & giá theo từng game, nút bật/tắt Online | P1 |
| 27 | Hộp tin nhắn khách thuê (dùng lại giao diện màn 12) | P2 |
| 28 | Quy đổi kim cương & rút tiền | P2 |
| 29 | Portfolio (Editor) / minh chứng (Coach) | P2 |
| 30 | Thống kê hiệu suất | P3 |

### E. Admin

Dùng **wp-admin**, không thiết kế ở frontend. Khi demo, chỉ cần thể hiện việc quản lý nội dung (Provider, game) ngay trong wp-admin.

## 4. Thứ tự thiết kế và code

1. Hệ thống thiết kế: biến CSS màu/font trong `assets/css/main.css`, header, footer, các thành phần dùng chung.
2. **Luồng Duo:** Trang chủ → Danh sách Partner → Hồ sơ → Chat có thẻ Chốt đơn → Thanh toán → Đánh giá.
3. **Luồng Coach:** dùng lại luồng Duo, thêm khu minh chứng rank.
4. **Luồng Highlight:** Danh sách Editor → Hồ sơ/portfolio → Trả kim cương kết nối → Chat có đếm ngược 1 giờ.
5. Nạp kim cương & Ví → Đăng ký Provider → Dashboard Provider.
6. Các màn P2, P3.
7. **Sau cùng:** tích hợp plugin thanh toán vào màn Nạp kim cương.

## 5. File trong child theme

| Màn hình | Template | Trang trong admin (đường dẫn) |
|---|---|---|
| Trang chủ | `front-page.php` | Trang chủ (`/`) |
| Danh sách Partner | `page-templates/template-partners.php` → `template-parts/provider-list.php` → `list-partner.php` | Thuê Partner (`/thue-partner/`) |
| Danh sách Coach | `template-coaches.php` → `list-coach.php` | Thuê Coach (`/thue-coach/`) |
| Danh sách Editor | `template-editors.php` → `list-editor.php` | Dịch vụ Editor (`/dich-vu-editor/`) |
| Hồ sơ Provider | `single-tmdt_provider.php` | Mỗi Provider (`/provider/<slug>/`) |
| Bảng xếp hạng | `template-ranking.php` | Bảng xếp hạng (`/bang-xep-hang/`) |
| Nạp kim cương | `template-topup.php` | Nạp kim cương (`/nap-kim-cuong/`) |
| Ví | `template-wallet.php` | Ví kim cương (`/vi/`) |
| Tin nhắn / phiên Editor | `template-chat.php` (`?voi=<slug Provider>`) | Tin nhắn (`/tin-nhan/`) |
| Đơn của tôi + đánh giá + khiếu nại | `template-orders.php` | Đơn của tôi (`/don-cua-toi/`) |
| Đăng nhập / Đăng ký | `template-login.php`, `template-register.php` | Đăng nhập, Đăng ký |
| Đăng ký làm Provider | `template-provider-apply.php` | Trở thành Provider (`/dang-ky-provider/`) |
| Kênh Provider | `template-provider-dashboard.php` | Kênh Provider (`/kenh-provider/`) |
| Trang chữ | `template-content.php` | Hỗ trợ, Điều khoản, Chính sách bảo mật, Quy tắc cộng đồng |

Thành phần dùng lại: `template-parts/card-provider.php` (thẻ Partner), `row-coach.php`, `card-editor.php`, `empty-state.php`, `auth-aside.php`.

Logic: `inc/setup.php` (menu), `inc/customizer.php` (Tùy biến), `inc/post-types.php` (Provider, Dịch vụ, Game), `inc/data.php` (lấy Provider, lọc, sắp xếp), `inc/demo-data.php` (số liệu minh họa: ví, giao dịch, tin nhắn, đơn, thống kê), `inc/template-helpers.php` (icon, ảnh, đường dẫn, `tmdt_chat_url()`), `inc/enqueue.php` (CSS/JS).

CSS/JS: `assets/css/main.css` (hệ thống thiết kế, trang chủ, thẻ), `assets/css/pages.css` (3 bố cục danh sách và các trang nghiệp vụ), `assets/js/main.js` (menu mobile, thanh tìm trang chủ), `assets/js/pages.js` (tương tác các trang nghiệp vụ).

## 6. Tiến độ (12/11/2026)

**Đã có giao diện cho toàn bộ sitemap phía người dùng** (spec mục 9). Các màn nghiệp vụ dùng dữ liệu minh họa, chưa có chức năng thật.

| Màn hình | Trạng thái | Ghi chú |
|---|---|---|
| Trang chủ | Xong | |
| Thuê Partner | Xong | Bố cục **mosaic**: người đầu tiên chiếm ô lớn; công tắc "chỉ người đang online", sắp xếp (phù hợp, đánh giá, giá), tìm kiếm. Không lọc theo game |
| Thuê Coach | Xong | Đầu trang **nền mực**; **hai cột**: cột trái chọn game (dính khi cuộn) + "Coach khác Partner thế nào", cột phải danh sách dòng có ảnh dọc; sắp xếp dạng tab |
| Dịch vụ Editor | Xong | Đầu trang có **khối phí kết nối**; **dải 3 bước** kết nối nền mực; lọc theo **phong cách dựng** (chip) và game; thẻ **ngang dạng portfolio** (Editor đầu tiên rộng hết hàng) |
| Hồ sơ Provider | Xong (bản cơ bản) | Chưa có tab theo game, đánh giá chi tiết, minh chứng rank, portfolio |
| Bảng xếp hạng | Xong | 3 tab Partner/Coach/Editor; bục 3 người đầu + bảng các hạng sau |
| Nạp kim cương | Xong (chưa nối cổng) | 3 bước + chi tiết đơn; bảng mệnh giá từ Tùy biến; đồng ý điều khoản mới bấm được; hộp xác nhận 18+ và cảnh báo lừa đảo |
| Ví kim cương | Xong (minh họa) | Số dư, lối tắt nạp, lịch sử lọc theo Nạp/Chi/Hoàn |
| Tin nhắn | Xong (minh họa) | Partner/Coach: thẻ **Chốt đơn** (số giờ × giá, báo thiếu kim cương), cảnh báo khi gõ số điện thoại/Zalo. Editor: **đếm ngược phiên 1 giờ**. Gửi tin chỉ hiện trên trình duyệt |
| Đơn của tôi | Xong (minh họa) | Trạng thái đơn, viết đánh giá 4 tiêu chí, mở khiếu nại (lý do, ảnh, kèm lịch sử chat) |
| Đăng nhập / Đăng ký | Xong (chưa nối xác thực) | Google/Facebook/Discord, email hoặc số điện thoại + OTP, kiểm tra đủ 18 tuổi |
| Trở thành Provider | Xong (minh họa) | 5 bước: dịch vụ (phí từ Tùy biến) → game & rank → minh chứng → giấy tờ → phí & gửi; sau khi gửi hiện tiến trình duyệt |
| Kênh Provider | Xong (minh họa) | Bật/tắt nhận khách, thu nhập tháng + biểu đồ 7 ngày, hiệu suất, khách đang nhắn, sửa giá, quy đổi và rút tiền (tỷ giá từ Tùy biến) |
| Plugin thanh toán | Chưa làm | Làm sau cùng, gắn vào form Nạp kim cương |

Ghi chú kỹ thuật:
- Trang dùng giao diện TMDT = trang chủ + mọi trang gán template `page-templates/template-*.php` + hồ sơ Provider (hàm `tmdt_is_app_page()`).
- Trên các trang này, CSS/JS của Woodmart và Slider Revolution, cùng các phần HTML Woodmart tự chèn, được gỡ trong `inc/enqueue.php`. Các trang khác vẫn dùng Woodmart.
- Ảnh Provider: 6 ảnh minh họa gốc nằm trong `assets/images/providers/`, đã đưa vào Thư viện; ảnh do script tạo có meta `_tmdt_focus` để căn theo khuôn mặt. 6 ảnh là tranh nhân vật game có bản quyền, chỉ dùng cho đồ án.
- Số liệu minh họa (ví, giao dịch, tin nhắn, đơn, thống kê Provider) nằm trong `inc/demo-data.php`; Provider, game, trang, menu, bảng mệnh giá, phí là dữ liệu thật trong admin.
- Các form nghiệp vụ không gửi dữ liệu lên máy chủ; bấm gửi chỉ hiện dòng "minh họa".
- Thuộc tính `hidden` luôn ẩn phần tử nhờ quy tắc `.tmdt-app [hidden]` trong `pages.css`.

## 7. Nội dung quản lý trong admin (cập nhật 12/11/2026)

Giao diện code trong theme, nhưng **nội dung nằm trong admin**. Template chỉ đọc và hiển thị.

| Nội dung | Chỗ sửa trong admin | Code đọc ở đâu |
|---|---|---|
| Menu header, 2 cột menu ở footer | Giao diện → Thiết lập Menu (vị trí "GGStudio: Menu chính", "Chân trang, cột 1/2") | `tmdt_menu()` trong `inc/setup.php` |
| Các màn hình | Trang. Mỗi trang gán một template "GGStudio: …" | `page-templates/template-*.php` |
| Partner / Coach / Editor | Provider (thanh bên). Tên = tiêu đề, mô tả = Tóm tắt, ảnh = Ảnh của Provider (Thư viện), số liệu = khung "Thông tin Provider" | `tmdt_get_providers()` trong `inc/data.php`; đăng ký ở `inc/post-types.php` |
| Game | Provider → Game. Ô "Mô tả" của game là tên viết tắt (LMHT, VAL…) | `tmdt_get_games()` |
| Loại dịch vụ | Provider → Dịch vụ (đường dẫn tĩnh phải là `partner`, `coach`, `editor`) | `tmdt_get_providers( $type )` |
| Tên thương hiệu, phí kết nối Editor, bảng mệnh giá nạp, phí đăng ký Provider theo dịch vụ, tỷ giá rút | Giao diện → Tùy biến → GGStudio | `tmdt_option()` trong `inc/customizer.php` |
| Bố cục và chữ trang chủ (banner, 3 ô dịch vụ, Đang online, Nổi bật, Dịch vụ Editor, Cách hoạt động, Bảng xếp hạng tháng, Vì sao an toàn, dải kêu gọi) — từ 17/11/2026 | Trang → Trang chủ → Sửa: các khối GGStudio "Trang chủ: ..." (bấm vào chữ để gõ, hoặc cột phải) | `blocks/home-*/` |
| Bố cục và chữ dải đầu 3 trang thuê (dòng nhỏ, tiêu đề, mô tả, các bước Coach/Editor — dùng chung với hồ sơ Provider và popup), cách hiện danh sách — từ 17/11/2026 | Trang → Thuê Partner / Thuê Coach / Dịch vụ Editor → Sửa: khối "Trang thuê: Dải đầu trang", "Trang thuê: Danh sách Provider" | `blocks/rent-hero/`, `blocks/rent-list/` |
| Tiêu đề, mô tả và nội dung 8 trang tài khoản (Theo dõi, Đơn, Kênh Provider, Ví, Lịch sử ví, Nạp, Thông tin cá nhân, Trở thành Provider): phương thức thanh toán, các bước đăng ký, tỉnh/thành, kênh thông báo… — từ 17/11/2026 | Trang → <tên trang> → Sửa: khối "Tài khoản: ...", "Ví: ...", "Kênh Provider: ..." (cột trái lấy từ Menu tài khoản) | `blocks/account-*/` |
| Tin nhắn, Đăng nhập, Đăng ký — từ 17/11/2026 | Trang → Tin nhắn / Đăng nhập / Đăng ký → Sửa: khối "Tin nhắn: Hộp trò chuyện", "Đăng nhập / Đăng ký" | `blocks/chat/`, `blocks/auth/` |
| Bố cục và chữ trang Bảng xếp hạng — từ 17/11/2026 | Trang → Bảng xếp hạng → Sửa: khối "Bảng xếp hạng" | `blocks/ranking/` |
| Trang chủ | Cài đặt → Đọc: trang chủ tĩnh = "Trang chủ" | `front-page.php` |

Template trang hiện có:
- `GGStudio: Danh sách Partner / Coach / Editor`: lọc theo game bằng `?game=<slug>`, tìm bằng `?q=<từ khóa>`.
- `GGStudio: Trang nội dung`: trang chữ, soạn trong trình soạn thảo.
- `single-tmdt_provider.php`: hồ sơ Provider (bản cơ bản).

Dữ liệu mẫu được tạo bằng `tools/seed-demo.php` (chỉ chạy bằng dòng lệnh, chạy lại không tạo trùng, chỉ thêm chứ không xoá). Phải dùng bản PHP 8.3.30 của Laragon vì bản 8.3.36 chưa bật MySQL:

```bash
C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe wp-content/themes/woodmart-child/tools/seed-demo.php
```

Còn viết cứng trong code (chưa đưa vào admin): bảng so sánh 3 dịch vụ, 3 bước thuê, 4 lý do tin cậy, dải đăng ký Provider trên trang chủ; chữ ở footer; số dư kim cương trên header (số minh họa). Các trang Bảng xếp hạng, Nạp kim cương, Ví, Tin nhắn, Đăng nhập, Đăng ký mới có trang trống ghi "đang xây dựng".

## Giao diện v2 (bố cục PlayDuo)

| Ảnh mẫu | Màn hình GGStudio | File |
|---|---|---|
| Trang-chủ, thanh-cuộn-bên-trái | Trang chủ | `front-page.php`, `template-parts/game-sidebar.php`, `card-provider.php` |
| (không có ảnh, dùng chung bố cục trang chủ) | Thuê Partner / Coach / Editor | `template-partners.php`, `template-coaches.php`, `template-editors.php` → `template-parts/list-page.php` |
| trang-hồ-sơ-của-người-cung-cấp (+ boxchat) | Hồ sơ Provider + hộp chat trượt | `single-tmdt_provider.php`, `template-parts/chat.php` |
| bản-xếp-hạng-dai-gia / thu-nhap | Bảng xếp hạng | `template-ranking.php` |
| giao-dien-khi-ấn-vào-icon-người-dùng | Menu avatar trên header | `header-tmdt.php` |
| trang-ho-so-tong-quan | Tổng quan (Kênh Provider) | `template-provider-dashboard.php` |
| trang-hồ-sơ-cá-nhân | Thông tin cá nhân | `template-profile-edit.php` |
| trang-ho-so-danh-sách-theo-dõi | Danh sách theo dõi | `template-following.php` |
| trang-ho-so-lịch-sử-đặt-đơn | Lịch sử đặt đơn | `template-orders.php` |
| trang-hồ-sơ-trở-thành-người-cung-cấp | Trở thành Provider | `template-provider-apply.php` |
| trang-ho-so-ví | Ví | `template-wallet.php` |
| trang-hồ-sơ-lịch-sử-ví | Lịch sử ví | `template-wallet-history.php` |
| (không có ảnh) | Nạp kim cương, Tin nhắn, Đăng nhập, Đăng ký, trang chữ | `template-topup.php`, `template-chat.php`, `template-login.php` / `template-register.php` → `template-parts/auth.php`, `template-content.php` |

Khác với ảnh mẫu (vì nghiệp vụ GGStudio khác PlayDuo):
- Không có Story, Donate, Tặng quà, Xu Gấu, Cửa hàng, Túi. "Story mới" thành hàng **Đang online**; "Donate / Tặng quà" thành **Đặt đơn / Nhắn tin**; "Xu Gấu" thành **kim cương nhận được** của Provider.
- Khối VIP / NEW / HOT thành **Nổi bật** (điểm cao), **Mới tham gia**, **Được thuê nhiều**.
- Logo, tên, hình là của GGStudio; game chưa có logo nên dùng ô màu có tên viết tắt.

Quản lý trong admin (thêm ở v2):
- **Menu "Tài khoản"** (vị trí *GGStudio: Menu tài khoản*): mục cấp 1 là nhóm (liên kết `#`), mục cấp 2 là trang. Dùng cho cột trái khu tài khoản và lưới trong menu avatar.
- **Nhóm game**: Provider → Game có game cha "Game PC", "Game Mobile"; game con thuộc nhóm nào thì hiện trong nhóm đó ở cột trái. Nhóm "Hot" tự lấy các game có nhiều Provider nhất.
- **"Trang chủ"** được thêm lên đầu Menu chính (nút đầu tiên trên header).
- Tùy biến → GGStudio: thêm ô **Chân trang: đoạn giới thiệu**.
- Trang mới: Thông tin cá nhân (`/thong-tin-ca-nhan/`), Danh sách theo dõi (`/theo-doi/`), Lịch sử ví (`/lich-su-vi/`).

Đổi màu: sửa các biến đầu file `assets/css/main.css` (`--tmdt-primary`, `--tmdt-grad*`, `--tmdt-bg*`...).
