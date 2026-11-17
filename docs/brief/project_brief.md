# Brief dự án: Nền tảng thuê Game Partner, Coach & Highlight (GGStudio)

> Thông tin đã cung cấp cho AI agent theo từng giai đoạn. Chi tiết nghiệp vụ nằm trong [spec](../spec/nen_tang_thue_game_spec_20261111.md), chi tiết giao diện trong [plan giao diện](../plan/giao_dien_plan_20261111.md).

**Cập nhật lần cuối:** 2026-11-12

---

## Giai đoạn 0: Ý tưởng

### a. Vấn đề & giá trị
- **Vấn đề:** game thủ khó tìm đồng đội hợp ý; người muốn lên rank thiếu nơi tìm coach uy tín, giá rõ ràng; người có clip hay không có thời gian dựng; người chơi giỏi, coach, editor thiếu nơi kiếm thu nhập chuyên nghiệp và hay gặp lừa đảo khi giao dịch qua Facebook/Discord.
- **Giá trị cốt lõi:** một tài khoản, một ví kim cương, một hệ thống đánh giá uy tín cho 3 dịch vụ: chơi cùng, học để giỏi lên, dựng clip.

### b. Người dùng mục tiêu
- Người thuê: game thủ Việt Nam từ 18 tuổi (LMHT, Valorant, Liên Quân, PUBG, Free Fire, CS2…).
- Người cung cấp: Partner (chơi cùng), Coach (huấn luyện), Editor (dựng highlight).
- Đội vận hành: duyệt Provider, xử lý tranh chấp, kiểm duyệt.

### c. Bối cảnh & thị trường
- Đối thủ tham khảo: PlayerDuo, E-Pal, Metafy.
- Khác biệt: gộp 3 dịch vụ; Coach được thẩm định rank; Provider được duyệt và ký hợp đồng; chỉ người đã thuê và thanh toán mới được đánh giá; không thu hoa hồng trên đơn thuê.

### d. Mục tiêu & ràng buộc
- **Mục tiêu:** đồ án môn học, triển khai ý tưởng thành website WordPress để **giảng viên xem xét**.
- **Tiêu chí thành công:** giao diện hoàn chỉnh, đúng nghiệp vụ, nội dung quản lý được trong wp-admin, luồng nạp kim cương chạy được với plugin thanh toán (sandbox).
- **Ràng buộc:** chỉ thị trường Việt Nam, giao diện tiếng Việt, chỉ người từ 18 tuổi.

## Giai đoạn 1: Cách hoạt động sơ bộ

### a. Luồng vận hành tổng quát
- **Partner / Coach:** xem hồ sơ → nhắn tin hẹn giờ → bấm Thanh toán trong chat (đơn giá × số giờ, trả bằng kim cương) → chơi → đánh giá.
- **Highlight:** chọn Editor → trả phí kết nối cố định → mở chat 1 giờ → hai bên tự thỏa thuận phí dựng và cách gửi video ngoài nền tảng.
- **Trở thành Provider:** đăng ký tài khoản → gửi đơn (dịch vụ, game, giấy tờ, phí) → admin duyệt → ký hợp đồng → mở hồ sơ.

### b. Vai trò & quyền hạn
Khách, Client, Provider (Partner/Coach/Editor), Moderator, Admin. Chi tiết ở spec mục 3.

### c. Dữ liệu vào/ra
Hồ sơ Provider, game/rank/role, giá kim cương, đánh giá, tin nhắn, giao dịch ví. Trong đồ án: Provider, game, dịch vụ là dữ liệu thật trong WordPress; ví, đơn, tin nhắn là dữ liệu minh họa.

### d. Tài khoản & lưu trữ
Trong đồ án dùng tài khoản WordPress cho admin; màn Đăng nhập/Đăng ký phía người dùng chỉ làm giao diện.

### e. Tích hợp bên ngoài
Chỉ cổng thanh toán VNPay/PayOS (QR, thẻ ATM) qua plugin, tích hợp sau cùng.

## Giai đoạn 2: Yêu cầu chức năng

### a. Phạm vi tính năng
- **Làm đủ:** trang chủ, danh sách Partner/Coach/Editor, hồ sơ Provider, bảng xếp hạng, trang chính sách.
- **Giao diện + dữ liệu mẫu:** chat, ví, nạp kim cương, đăng ký Provider, dashboard Provider, khiếu nại.
- **Ngoài phạm vi:** chat thời gian thực, KYC thật, ký hợp đồng thật, rút tiền thật, ứng dụng mobile.

### b. Quy tắc nghiệp vụ
Kim cương chuyển ngay cho Provider khi thanh toán, không hoa hồng; phí kết nối Editor thuộc nền tảng; hủy đơn ≥ 2 giờ trước giờ hẹn hoàn 100%, < 2 giờ hoàn 50%; khiếu nại trong 48 giờ. Chi tiết ở spec mục 4–6.

### c. Yêu cầu phi chức năng
Responsive mobile-first, trang tải nhanh (không dùng hiệu ứng nặng), tương phản chữ ≥ 4.5:1, điều hướng được bằng bàn phím.

### d. Ngôn ngữ & bản địa hóa
Tiếng Việt; font phải có đủ dấu tiếng Việt; chuỗi hiển thị bọc trong hàm dịch với text domain `woodmart-child`.

## Giai đoạn 3: Công nghệ & kiến trúc

### a. Nền tảng chính
WordPress 6.9 + theme Woodmart 8.2.7, code trong child theme `woodmart-child`. Không dùng page builder (Elementor/WPBakery).

### b. Dịch vụ & tích hợp
Google Fonts (Be Vietnam Pro); plugin thanh toán (sau cùng).

### c. Hạ tầng & triển khai
Chạy local bằng Laragon (Apache, PHP 8.3.30, MySQL), tên miền `http://tmdt.test`. Chưa có kế hoạch đưa lên mạng.

### d. Quản lý code & quy chuẩn
Git cho thư mục `woodmart-child`, GitHub riêng tư. Quy chuẩn trong `CLAUDE.md` và [LOCAL_RULE.md](../LOCAL_RULE.md).

### e. Lý do lựa chọn
- WordPress: yêu cầu của môn học; giảng viên kiểm tra cả phần admin.
- Code thay vì kéo thả: kiểm soát giao diện hoàn toàn, nhưng nội dung vẫn phải quản lý được trong admin.

## Giai đoạn 4: Luồng hoạt động chi tiết

### b. Cấu trúc dữ liệu ở mức khái niệm (bản WordPress)
| Thực thể | Cách lưu trong WordPress |
|---|---|
| Provider | Post type `tmdt_provider`: tiêu đề = tên, Tóm tắt = mô tả, Ảnh đại diện = ảnh; meta `_tmdt_rank`, `_tmdt_role`, `_tmdt_price`, `_tmdt_rating`, `_tmdt_reviews`, `_tmdt_online`, `_tmdt_verified`, `_tmdt_styles`, `_tmdt_works` |
| Dịch vụ | Taxonomy `tmdt_service`: `partner`, `coach`, `editor` |
| Game | Taxonomy `tmdt_game`; ô Mô tả là tên viết tắt |
| Màn hình | Trang (page) gán template `page-templates/template-*.php` |
| Menu | 3 vị trí: `tmdt-primary`, `tmdt-footer-1`, `tmdt-footer-2` |
| Tùy chọn | theme_mod: `tmdt_brand`, `tmdt_connect_fee`, bảng gói nạp, phí đăng ký, tỷ giá rút, chân trang (chữ trang chủ đã chuyển vào khối của Trang "Trang chủ", 17/11/2026) |

### c. Trạng thái đơn
Chat/thỏa thuận → Paid → InProgress → Completed; nhánh Cancelled, Expired, Disputed → Resolved. Highlight: Paid → ChatOpened (hết hạn sau 1 giờ). Xem spec mục 8.3.

## Giai đoạn 5: Thiết kế giao diện

### a. Định hướng phong cách chung
Nền sáng, màu thương hiệu xanh chanh phủ nguyên khối, mực xanh đậm; tránh các dấu hiệu giao diện "AI" theo bộ hướng dẫn impeccable. Xem [plan giao diện](../plan/giao_dien_plan_20261111.md) mục 1–2.

### b. Yêu cầu kỹ thuật giao diện
Responsive 375 / 768 / 1024 / 1440px; focus nhìn thấy được; tôn trọng "giảm chuyển động"; icon SVG, không dùng emoji.

### c. Chi tiết từng màn hình
30 màn hình chia theo nhóm, có mức ưu tiên P1/P2/P3: [plan giao diện](../plan/giao_dien_plan_20261111.md) mục 3.

### d. Nội dung mẫu
15 Provider, 6 game, 6 ảnh minh họa (tranh nhân vật game, chỉ dùng cho đồ án chạy local), tạo bằng `tools/seed-demo.php`.

## Giai đoạn 6: Phát triển

### a. Kế hoạch triển khai code
Thứ tự: hệ thống thiết kế → luồng Duo → Coach → Highlight → Nạp kim cương & Ví → Đăng ký Provider → Dashboard Provider → màn P2/P3 → plugin thanh toán. Tiến độ ở plan mục 6.

### b. Môi trường & dữ liệu làm việc
Xem [tmdt_setup.md](../tmdt_setup.md).

### c. Quy tắc & chuẩn code
`CLAUDE.md`, [LOCAL_RULE.md](../LOCAL_RULE.md), [rule con của child theme](../local_instructions/rules/woodmart_child_rule.md).

### d. Cách làm việc với agent
Xem [quy trình làm việc với AI](./ai_role_workflow.md).

## Giai đoạn 7: Kiểm thử
- Sau mỗi thay đổi: `php -l` cho file PHP, mở trang trên trình duyệt ở desktop và mobile 375px, kiểm tra console không lỗi, không tràn ngang.
- Trang admin: người dùng tự kiểm tra (cần đăng nhập).
- Plugin thanh toán: chạy ở chế độ sandbox.

## Giai đoạn 8–9: Triển khai, vận hành
Chưa áp dụng: đồ án chạy local để trình bày cho giảng viên. Nếu đưa lên mạng cần thay 6 ảnh minh họa bằng ảnh được phép dùng.
