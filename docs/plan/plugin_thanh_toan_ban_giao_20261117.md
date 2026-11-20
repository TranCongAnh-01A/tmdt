# Bàn giao: plugin thanh toán nạp kim cương (trang 19)

**Ngày lập:** 2026-11-17 · **Trạng thái:** đã làm 20/11/2026 bằng WooCommerce + SePay Gateway (không VNPay/PayOS): xem [kế hoạch](./vi_kim_cuong_nap_impl_20261120.md) và [triển khai host](../misc/trien_khai_host_sepay.md). Form Nạp giờ gửi thật tới `tmdt_topup_start`, các ghi chú bên dưới về cách gắn plugin là bản cũ · **Đọc trước:** `CLAUDE.md` ở gốc site (mục "Quy tắc gắn plugin"), [PROJECT_CONTEXT](../PROJECT_CONTEXT.md), spec mục 4.5 (nạp, rút) và mục 7 (bảo mật).

---

## 1. Phần giao diện đã có (không làm lại)
- Toàn bộ 18 trang giao diện đã tinh chỉnh xong ngày 17/11/2026 ([tiến độ](./tinh_chinh_giao_dien_plan_20261116.md) mục 6). Phiên plugin **chỉ** gắn thanh toán, không sửa giao diện khác nếu người dùng chưa yêu cầu.
- Trang **Nạp kim cương**: slug `/nap-kim-cuong/` (`tmdt_url( 'topup' )`). **Từ 17/11/2026 form nằm trong khối GGStudio** "Tài khoản: Nạp kim cương": HTML ở `blocks/account-topup/render.php` (`page-templates/template-topup.php` chỉ còn khung cột trái + `tmdt_the_blocks( 'topup' )`). Plugin bám vào các phần đã giữ sẵn:

| Phần | Giá trị |
|---|---|
| Form | `<form class="tmdt-form tmdt-topup" data-demo-form data-topup>`. Bỏ `data-demo-form` khi gắn thật (thuộc tính này chặn gửi và hiện dòng "Bản minh họa") |
| ID tài khoản nhận | `name="id-nap"` |
| Gói | `name="goi"`, `value` = số VNĐ, kèm `data-gems`, `data-unit` |
| Phương thức | `name="phuong-thuc"`: `qr` (VietQR), `atm` (thẻ nội địa), `card` (Visa/Mastercard). Danh sách sửa được trong khối (Trang → Nạp kim cương → Sửa → cột phải "Phương thức thanh toán", ô "Mã" là `value`); phương thức đầu tiên được chọn sẵn. Khi gắn plugin, đặt mã khớp với cổng thanh toán |
| Đồng ý | ô `data-agree` mở khóa nút `data-agree-target` "Thanh toán ngay" |

- **Bảng mệnh giá**: Tùy biến → GGStudio → `tmdt_packages` (mỗi dòng `VNĐ|kim cương|bonus`), đọc qua `tmdt_topup_packages()` trong `inc/demo-data.php`. Máy chủ phải **tra lại số kim cương từ bảng này theo `goi`**, không tin `data-gems` gửi lên. Dòng đầu `2000|7|` là **gói test 2.000đ** (thêm 17/11 để thử cổng thanh toán với số tiền nhỏ, đang được chọn sẵn); xong thì xoá dòng đó trong Tùy biến hoặc trong mặc định `inc/customizer.php`.
- Tỷ giá rút: `tmdt_payout_rate` (Tùy biến). Rút tiền không nằm trong phạm vi plugin.
- Số dư hiện đang là dữ liệu mẫu (`tmdt_demo_user()['balance']`, dùng ở header, ví, popup `tmdt_checkout_data()`). Lịch sử ví là `tmdt_demo_ledger()`.
- JS: đoạn `[data-topup]` trong `assets/js/main.js` và phần nạp trong `assets/js/pages/account.js` (cập nhật khung "Chi tiết đơn hàng"). Giữ chúng chạy được.

## 2. Việc của phiên plugin
1. Người dùng chọn cổng (VNPay sandbox hoặc PayOS). Kiểm tra trên wordpress.org có plugin chính hãng không. Nếu plugin cần WooCommerce thì hỏi người dùng trước khi cài.
2. Code tích hợp đặt ở `inc/plugins/<tên>.php`, thêm tên vào mảng nạp plugin trong `functions.php` (chỉ nạp khi plugin bật). Không sửa code trong `wp-content/plugins/`.
3. Luồng tối thiểu: gửi form (có nonce) → máy chủ kiểm tra gói, ID, đăng nhập → tạo đơn nạp → chuyển sang cổng → trang trả về / IPN **kiểm tra chữ ký** → cộng kim cương **một lần** (chống gọi lặp) → hiện kết quả trên trang Nạp kim cương.
4. Nơi lưu số dư và đơn nạp (user meta, bảng riêng hay đơn WooCommerce) là quyết định thiết kế: hỏi người dùng, ghi vào [quyết định thiết kế](../misc/quyet_dinh_thiet_ke.md).
5. Khóa API sandbox để trong `wp-config.php` hoặc cài đặt của plugin, **không** đưa vào git. Sửa `wp-config.php` phải được người dùng đồng ý.
6. **Opus review** trước khi gộp (thanh toán là việc bắt buộc Opus). Ghi kết quả ở `docs/review/`.

## 3. Ngoài phạm vi (giữ minh họa)
- Popup Thuê / Đặt lịch / Kết nối (`template-parts/checkout.php`, `assets/js/pages/checkout.js`) trừ kim cương **giả** ("Bản minh họa: không trừ kim cương thật"). Chỉ nối với số dư thật nếu người dùng yêu cầu.
- Đăng nhập / Đăng ký, chat, KYC, rút tiền: vẫn là giao diện minh họa.

## 4. Dọn dẹp khi xong giao diện
- Tắt plugin impeccable của Claude Code cho dự án: chạy trong `C:\laragon\www\tmdt`: `claude plugin disable impeccable@impeccable --scope local` (không có `claude` trên PATH thì dùng `claude.exe` trong `%APPDATA%\Claude\claude-code\<phiên bản>\<id>\`).
- Dọn code cũ còn sót (ghi trong [nhật ký 17/11](../log/log_20261117.md)): đoạn "Bảng xếp hạng" và `[data-unfollow]` trong `main.js`, luật sticky của `.tmdt-accnav` trong `main.css` (vị trí dính giờ do `.tmdt-accside` lo). Việc này không bắt buộc, chỉ làm khi người dùng đồng ý.
