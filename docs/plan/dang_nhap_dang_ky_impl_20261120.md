# 🛠️ KẾ HOẠCH TRIỂN KHAI: Đăng nhập, đăng ký thật và trạng thái khách

> **Ngày:** 2026-11-20 · **Phiên chính:** Opus 5.5 · **Triển khai bằng:** phiên phụ, Sonnet, effort medium
> **Nhánh git:** `main` của repo `wp-content/themes/woodmart-child` · **Bật:** không cần
> Người triển khai làm đúng file này. Chỗ nào không làm được hoặc phải làm khác: ghi vào báo cáo, không tự đổi hướng.
> Việc sau (không làm ở đây): WooCommerce + cổng ePay cho nạp kim cương, cần tài khoản thật.

## 1. Mục tiêu
- **Xong khi:**
  - Vào web khi chưa đăng nhập: header hiện nút **Đăng nhập / Đăng ký**, không hiện số dư, chuông, tin nhắn, ảnh đại diện. Xem được trang chủ, 3 trang thuê, hồ sơ Provider, bảng xếp hạng, trang chữ, tìm kiếm.
  - Form **Đăng ký** tạo tài khoản WordPress thật, sau đó tự đăng nhập. Form **Đăng nhập** đăng nhập thật. Có **Đăng xuất**.
  - Khách bấm Thuê / Đặt lịch / Kết nối / Nạp / Theo dõi / chat, hoặc vào trang tài khoản → chuyển tới `/dang-nhap/?redirect_to=<trang đang xem>`; đăng nhập xong quay lại đúng trang đó.
  - Người dùng mới hiện trong **wp-admin → Người dùng**. Header hiện tên thật, chữ cái đầu và số dư thật (bắt đầu 0).
- **Không làm:** thanh toán, WooCommerce, trừ kim cương thật, đăng nhập Google/Facebook/Discord (để "dự kiến"), OTP/KYC thật, sửa giao diện ngoài các chỗ nêu dưới.

## 2. Quyết định đã chốt
- Dùng **tài khoản người dùng có sẵn của WordPress**: `wp_insert_user`, `wp_signon`, `wp_logout`, quên mật khẩu bằng `wp_lostpassword_url()`. Không cài plugin. Vai trò `subscriber`.
- Người dùng thường **không vào wp-admin** (chuyển về `/thong-tin-ca-nhan/`, trừ AJAX), và **không thấy thanh admin** ngoài web. Admin vẫn như cũ.
- Đăng ký: tên hiển thị (biệt danh), email, mật khẩu (≥ 8 ký tự, có chữ và số), ngày sinh (đủ **18 tuổi**), ô xác nhận 18+ và ô đồng ý Điều khoản. Giữ đúng các ô và kiểm tra phía trình duyệt đang có trong `template-parts/auth.php` + `assets/js/pages/auth.js`. **Máy chủ kiểm tra lại toàn bộ.** `user_login` sinh từ phần trước @ của email (thêm số nếu trùng). Lưu meta: `tmdt_birthday`, `tmdt_balance` = 0, `tmdt_member_id` (số 7 chữ số, không trùng, hiện ở chỗ đang hiện "ID").
- Đăng nhập bằng email **hoặc** tên đăng nhập, có ô "Ghi nhớ". Báo lỗi chung "Email/tên đăng nhập hoặc mật khẩu không đúng", không lộ tài khoản có tồn tại hay không.
- Chống dò mật khẩu: sai **5 lần trong 15 phút** (theo IP + tài khoản, lưu bằng transient) thì khoá 15 phút, báo rõ thời gian chờ.
- Form gửi tới `admin-post.php` (action `tmdt_login`, `tmdt_register`, cả `nopriv`) **có nonce**, sanitize dữ liệu. Lỗi và dữ liệu cũ (trừ mật khẩu) trả về form qua transient ngắn hạn hoặc tham số an toàn, hiện dưới đúng ô (giữ kiểu báo lỗi hiện có). `redirect_to` chỉ nhận đường dẫn nội bộ (`wp_validate_redirect`).
- Đã đăng nhập mà vào `/dang-nhap/` hoặc `/dang-ky/` → chuyển về trang chủ hoặc `redirect_to`.
- **Nguồn dữ liệu người dùng:** thêm `tmdt_current_member()` (trong `inc/data.php` hoặc file mới `inc/auth.php`), trả về cùng dạng mảng với `tmdt_demo_user()` (`name`, `initials`, `id`, `balance`…) từ người dùng đang đăng nhập. Các chỗ đang gọi `tmdt_demo_user()` cho **người đang xem** (header, account-start, khối account-profile, account-topup, account-wallet-cards, checkout data) chuyển sang hàm mới. `tmdt_demo_user()` giữ lại cho dữ liệu mẫu khác.
- **Dữ liệu còn lại vẫn là mẫu** (đơn, chat, lịch sử ví, thu nhập Provider), thêm nhãn nhỏ "Dữ liệu minh họa" ở đầu các khu đó trong trang tài khoản. Số dư lấy từ `tmdt_balance` thật (0 với tài khoản mới).
- **Tài khoản demo cho thuyết trình:** script tạo user `demo` (email `demo@ggstudio.test`, số dư 1.910, tên "Gà Mờ Leo Rank"). **Mật khẩu không ghi trong code hay docs:** script nhận mật khẩu qua tham số dòng lệnh; người dùng tự đặt khi chạy.
- Đăng nhập Google/Facebook/Discord: giữ nút, bấm thì hiện "Sắp có" (đang là dòng minh họa).
- Giữ class, data-attribute, khối Gutenberg `tmdt/auth` (chữ vẫn sửa được trong admin). Form chỉ đổi phần xử lý (bỏ `data-demo-form`, thêm `action`, `method="post"`, `name` cho các ô).

## 3. File được sửa
| File | Việc | Ghi chú |
|---|---|---|
| `inc/auth.php` | tạo | Xử lý đăng ký/đăng nhập/đăng xuất, chống dò, chặn wp-admin, ẩn admin bar, chuyển hướng khách, `tmdt_current_member()`, `tmdt_login_url( $back )` |
| `functions.php` | sửa | `require` thêm `inc/auth.php` |
| `template-parts/auth.php`, `blocks/auth/render.php` (nếu form nằm ở đây) | sửa | form thật: `action`, `method`, `name`, nonce, `redirect_to`, hiện lỗi máy chủ, giữ dữ liệu cũ |
| `assets/js/pages/auth.js` | sửa | bỏ chặn gửi khi hợp lệ (vẫn kiểm tra trước) |
| `header-tmdt.php` | sửa | dùng `is_user_logged_in()` thay cho cách nhận biết khách hiện tại; menu avatar có Đăng xuất (`wp_logout_url`) |
| `template-parts/account-start.php`, `blocks/account-profile/render.php`, `blocks/account-topup/render.php`, `blocks/account-wallet-cards/render.php`, `inc/template-helpers.php` (`tmdt_checkout_data`) | sửa | dùng `tmdt_current_member()`; nhãn "Dữ liệu minh họa" ở các khu dữ liệu mẫu |
| `assets/js/pages/checkout.js` (và chỗ mở chat / theo dõi trong `main.js` nếu cần) | sửa | khách bấm nút cần đăng nhập → tới `tmdt_login_url` (truyền qua `window.tmdtCheckout`) |
| `assets/css/pages/auth.css` | sửa | kiểu hiển thị lỗi máy chủ (nếu cần) |
| `tools/seed-demo-user.php` | tạo | tạo/cập nhật user demo; mật khẩu từ tham số |
| `docs/log/log_20261120.md`, `docs/INDEX.md`, `docs/misc/quyet_dinh_thiet_ke.md`, `docs/misc/huong_dan_sua_noi_dung_admin.md`, `docs/tmdt_setup.md` | tạo/sửa | nhật ký; quyết định; mục "Người dùng" trong hướng dẫn admin; thêm script vào bảng |

> Chỉ sửa các file trong bảng. Cần sửa file khác: hỏi phiên chính trước.

## 4. Các bước
1. [ ] `git status`: có thay đổi docs chưa commit từ phiên trước (sổ tay thuyết trình, sửa phiên bản WordPress). Hỏi người dùng có commit trước không.
2. [ ] Kiểm tra Laragon đang chạy (`curl http://tmdt.test/` → 200). Nếu không, nhờ người dùng bấm Start All.
3. [ ] Đọc `template-parts/auth.php`, `blocks/auth/`, `assets/js/pages/auth.js`, `header-tmdt.php`, `tmdt_demo_user()`, `tmdt_checkout_data()` để hiểu hiện trạng.
4. [ ] Viết `inc/auth.php` theo mục 2.
5. [ ] Nối form, header, khu tài khoản, popup như bảng mục 3.
6. [ ] Viết `tools/seed-demo-user.php`. Hướng dẫn người dùng tự chạy với mật khẩu của họ; không chạy hộ bằng mật khẩu tự nghĩ ra rồi ghi vào chat.
7. [ ] Cập nhật docs.

## 5. Kiểm tra trước khi báo xong
- [ ] `php -l` mọi file PHP đã sửa; `node --check` mọi file JS đã sửa.
- [ ] Bằng `curl` (giữ cookie trong file tạm), chưa đăng nhập:
  - Trang chủ có nút Đăng nhập/Đăng ký, không có số dư.
  - `/vi/`, `/don-cua-toi/`, `/tin-nhan/`, `/nap-kim-cuong/` → 302 tới `/dang-nhap/?redirect_to=...`.
- [ ] Đăng ký một tài khoản test (email `test+<số>@ggstudio.test`, mật khẩu ngẫu nhiên sinh trong lệnh, không in ra):
  - User mới có trong DB, vai trò subscriber, meta đúng.
  - Tự đăng nhập; header hiện tên và số dư 0.
  - Gửi lại cùng email → báo trùng. Dưới 18 tuổi, mật khẩu yếu, thiếu nonce → bị từ chối.
- [ ] Đăng nhập sai 5 lần → bị khoá; đúng → vào được và quay về `redirect_to`. `redirect_to` trỏ ra ngoài (`https://example.com`) → không chuyển ra ngoài.
- [ ] Đăng xuất → về trạng thái khách. Subscriber vào `/wp-admin/` → bị chuyển đi; không có thanh admin.
- [ ] Trình duyệt 1440px và 375px: header khách, form đăng nhập/đăng ký (cả báo lỗi máy chủ), header đã đăng nhập, trang Ví. Không tràn, console sạch.
- [ ] Xoá tài khoản test đã tạo khi kiểm tra (`wp_delete_user`), ghi vào báo cáo.

## 6. Báo cáo (dòng đầu đúng mẫu)
`XONG: Đăng nhập đăng ký thật | File: <file đã đổi> | Kiểm tra: <đã chạy gì: kết quả> | Khác kế hoạch: <không / gì> | Còn lại: <không / gì>`

Chưa commit; hỏi người dùng. Sau đó phiên chính sẽ cho review bằng Opus (phần đăng nhập là bảo mật).
