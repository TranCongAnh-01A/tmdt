# 🔎 BÁO CÁO CODE REVIEW: Ví kim cương thật, nạp qua WooCommerce (SePay), phí đăng ký Provider bằng kim cương

> **Ngày review:** 2026-11-20 · **Người review:** Opus 5.5 (phiên phụ) · **Phạm vi:** thay đổi chưa commit sau `ed74206` trong `woodmart-child`: `inc/wallet.php`, `inc/plugins/woocommerce.php`, phần sửa trong `inc/provider-apply.php`, `inc/auth.php`, `inc/customizer.php`, `inc/enqueue.php`, khối `account-topup`, `account-wallet-*`, `account-history`, `account-apply`, `template-parts/account-ledger.php`, `page-templates/template-woo.php`, `assets/js/pages/woo.js`, `tools/*.php`, `docs/misc/trien_khai_host_sepay.md`. Đối chiếu mã nguồn SePay Gateway 1.1.24 (chỉ đọc).

## 1. Tổng quan Đánh giá (Overview)
- **Mức độ an toàn:** Tốt (sau khi sửa 3 lỗi trong review này).
- **Tóm tắt:** Phần tiền làm đúng: số kim cương và giá lấy từ bảng gói ở máy chủ, sổ cái UNIQUE (type, ref) chặn cộng/trừ/hoàn trùng, số dư đổi bằng một câu SQL nguyên tử, trừ có điều kiện đủ số dư. Thử thật trên `tmdt.test`: webhook lặp và song song chỉ cộng một lần, 8 lần trừ song song không làm âm số dư. Phát hiện và đã sửa: link "Quên mật khẩu" bị WooCommerce đổi sang trang Tài khoản Woo (đã bị chuyển hướng) nên vòng về Đăng nhập; UPDATE số dư không giới hạn một dòng; bảng sổ cái không tự tạo lại khi thiếu. Tài liệu host thiếu vài bước dễ làm hỏng webhook, đã bổ sung.

## 2. Kết quả Review Chi tiết (Detailed Findings)

### 🔴 CRITICAL (Lỗi nghiêm trọng - Bắt buộc phải sửa)
Không có.

### 🟡 WARNING (Cảnh báo - Nên cân nhắc sửa)
1. **[ĐÃ SỬA] "Quên mật khẩu" không dùng được từ khi bật WooCommerce**
   - **Vị trí:** `inc/plugins/woocommerce.php` (chuyển hướng `is_account_page()`), `template-parts/auth.php` dùng `wp_lostpassword_url()`.
   - **Nguyên nhân:** WooCommerce lọc `lostpassword_url` thành `/tai-khoan/lost-password/`. Code mới chuyển mọi trang Tài khoản Woo về Thông tin cá nhân, trang này cần đăng nhập, nên người dùng bị đưa về `/dang-nhap/`. Đã thử bằng curl trước khi sửa.
   - **Cách khắc phục:** `remove_filter( 'lostpassword_url', 'wc_lostpassword_url', 10 )`, link trở lại `wp-login.php?action=lostpassword` của WordPress (trả 200).

2. **[ĐÃ SỬA] UPDATE số dư có thể đổi nhiều dòng meta**
   - **Vị trí:** `tmdt_wallet_change()` trong `inc/wallet.php`.
   - **Nguyên nhân:** meta `tmdt_balance` tạo bằng `add_user_meta(..., true)` (đọc rồi ghi, không nguyên tử), và đăng ký mới không còn tạo sẵn meta. Hai giao dịch đầu tiên cùng lúc có thể tạo hai dòng meta. Khi đó UPDATE trả 2 dòng, code coi là lỗi và xoá dòng sổ cái, **nhưng số dư đã bị cộng**. Mỗi lần hook chạy lại sẽ cộng thêm mà không có sổ cái.
   - **Cách khắc phục:** thêm `ORDER BY umeta_id ASC LIMIT 1` vào cả hai UPDATE (đúng dòng `get_user_meta` đọc). Đã thử với một dòng meta trùng tạo tay: giao dịch `ok`, chỉ dòng đầu đổi.

3. **[ĐÃ SỬA] Thiếu bảng sổ cái trên host thì ví hỏng vĩnh viễn**
   - **Vị trí:** `inc/wallet.php`.
   - **Nguyên nhân:** bảng chỉ tạo khi option `tmdt_ledger_db` khác phiên bản. Import DB thiếu bảng `wp_tmdt_ledger`, hoặc đổi tiền tố bảng mà quên bảng này, thì option vẫn là `1`: mọi giao dịch trả `error`, đơn nạp ghi "Cần xử lý tay".
   - **Cách khắc phục:** INSERT lỗi và `SHOW TABLES` không thấy bảng thì gọi `tmdt_ledger_install()` rồi ghi lại một lần. Chỉ kiểm tra `php -l` và đường chạy bình thường; nhánh tạo lại chưa thử thật (phải xoá bảng thật).

4. **Gửi hai đơn đăng ký cùng dịch vụ song song có thể bị trừ phí hai lần**
   - **Vị trí:** `tmdt_handle_apply()`: kiểm tra "đã có đơn chờ" (`tmdt_user_applications`) không nguyên tử.
   - **Hậu quả tiềm ẩn:** nếu ví đủ cho hai lần phí, hai request cùng lúc tạo hai đơn chờ và trừ hai lần. Số dư không âm (đã thử 3 đơn Coach song song với 400 kim cương: 1 đơn, 2 lần báo thiếu). Admin từ chối đơn thừa thì được hoàn.
   - **Cách khắc phục (chưa làm, cần đổi thiết kế nhỏ):** khoá theo người dùng (`GET_LOCK('tmdt_apply_<uid>')`) quanh đoạn kiểm tra và tạo đơn, hoặc ref phí theo `apply:<uid>:<service>:<lần>`.

5. **Khôi phục đơn chờ từ Thùng rác thì không thu lại phí**
   - **Vị trí:** hook `wp_trash_post` trong `inc/provider-apply.php`.
   - **Hậu quả:** gỡ đơn đang chờ thì đã hoàn phí; admin bấm "Khôi phục" thì đơn lại ở trạng thái chờ nhưng phí đã trả lại người dùng. Mức thấp vì chỉ admin làm được. Gợi ý: hook `untrashed_post` đặt đơn về "rejected", hoặc ghi chú trong hướng dẫn admin là không khôi phục đơn đã gỡ.

### 🟢 SUGGESTION (Đề xuất cải thiện - Tùy chọn)
1. `tmdt_find_pack()` tự đồng bộ lại sản phẩm khi sản phẩm gói không ở trạng thái `publish`, nên admin không ẩn được gói bằng cách sửa sản phẩm. Bảng gói trong Tùy biến mới là nơi quản lý; đã đúng thiết kế, nên ghi vào hướng dẫn admin.
2. `tools/setup-woocommerce.php` và `sync-topup-products.php` gắn cứng `HTTP_HOST = tmdt.test`. Chạy trên host vẫn đúng vì WordPress lấy địa chỉ site từ DB, nhưng nên đọc từ tham số dòng lệnh cho rõ.
3. Tắt WooCommerce: form Nạp vẫn gửi tới `admin-post.php?action=tmdt_topup_start`, không có handler nên WordPress trả trang trống 400. Không sập site; có thể ẩn nút khi `! class_exists( 'WooCommerce' )`.
4. Khi tìm ID nạp hộ (`tmdt_topup_find`), tên hiển thị của chủ ID bị lộ (có giới hạn 30 lần / 10 phút). Chấp nhận được cho tính năng nạp hộ.
5. Trường hợp "insufficient", dòng sổ cái chèn rồi xoá. Một request cùng (type, ref) đến đúng lúc đó sẽ nhận `duplicate`. Hiện không xảy ra vì mỗi ref trừ phí là duy nhất (`app:<id>`).

## 3. Kết quả kiểm tra thật trên `http://tmdt.test`
Hai tài khoản subscriber tạm (`zzreview_rvA`, `zzreview_rvB`), đăng nhập bằng form thật qua curl có cookie jar. Đổi trạng thái đơn và mô phỏng webhook bằng PHP CLI 8.3. Không cấp quyền admin cho tài khoản test; bước "admin từ chối" chạy `tmdt_save_application_review()` trong tiến trình CLI với người dùng admin có sẵn.

| Kiểm tra | Kết quả |
|---|---|
| Thiếu nonce | 403 |
| `goi` = 3000 (không có), -2000, 0, mảng; `id-nap` không tồn tại | Từ chối, quay lại trang Nạp kèm lỗi (đã thấy câu báo) |
| Khách chưa đăng nhập gửi form | Chuyển tới Đăng nhập |
| `goi=2000` gửi kèm `gems=999999&price=1` | Đơn `pending`, tổng 2.000, gems 1.000 (bỏ qua dữ liệu giả) |
| Người B mở trang trả tiền đơn của A | "Không thể thanh toán đơn hàng này", không có cổng |
| B hỏi trạng thái đơn A (nonce của A / nonce của B) | `success:false` cả hai |
| BACS → on-hold → admin đổi Đang xử lý | +1.000, 1 dòng sổ cái, đơn tự sang Hoàn thành |
| Gọi lại processing, `payment_complete()`, completed | Không cộng thêm |
| Nạp hộ A → B, webhook sai key / thiếu 1000 / thừa 3000 | Không đổi trạng thái, không cộng |
| Webhook đúng 2000 ×3 song song | 1 thành công, 2 bị khoá đơn của SePay; B +1.000 đúng một lần, A không đổi |
| Gửi lại webhook | "already been completed", không cộng |
| `tmdt_wallet_change` cùng ref ×5 song song | 1 `ok`, 4 `duplicate` |
| 8 lần trừ 300 song song, số dư 1.000 | 3 `ok`, 5 `insufficient`, còn 100 (không âm) |
| Phí Provider: 150 kim cương gửi Player (180) | Báo thiếu, không tạo đơn, không trừ |
| 400 kim cương gửi Player + Editor | 2 đơn, 2 dòng `apply_fee` (-180, -220), còn 0 |
| Admin từ chối 2 lần + gọi hoàn thêm | Hoàn 180 đúng một lần |
| Bỏ vào thùng rác đơn chờ rồi xoá hẳn | Hoàn 220 đúng một lần |
| Trang "đã nhận đơn" SePay (đơn Tạm giữ) | Có `sepay.css`, `sepay.js`, khối QR `sepay-pay-info` và thẻ kết quả GGStudio; JS SePay nhận cả `completed` là thành công |
| Lịch sử ví | Hiện dòng thật (Nạp, Phí đăng ký, Hoàn phí) |
| Header Authorization qua Apache local | Key sai dài ≥ 10 ký tự → `Invalid API Key` (đọc được header) |

**Đối chiếu SePay 1.1.24:** so `(int) $order->get_total()` với `transferAmount`. Bằng nhau thì `update_status(<cài đặt>, mặc định processing)`, hoặc `payment_complete()` nếu trạng thái lạ: cả hai đường đều gọi hook ta nghe. Thiếu/thừa chỉ ghi chú và trả `success`. Đơn đã processing/completed thì từ chối. Có `GET_LOCK` theo đơn. Mã đơn lấy bằng `str_replace(prefix, '', code)`: đổi tiền tố thì đơn cũ không khớp. Webhook tạo theo địa chỉ site lúc bấm kết nối.

**Chạy trên host:** HPOS dùng CRUD đúng (`get_meta`/`update_meta_data`/`wc_get_orders`). Không gắn cứng `tmdt.test` trong code chạy web (chỉ có trong 2 script CLI). BACS ẩn khi không phải local. `dbDelta` an toàn khi bảng đã có. Khoá UNIQUE (20+64) × 4 byte = 336 byte, dưới giới hạn 767. `LAST_INSERT_ID(expr)` chạy trên MySQL và MariaDB. Xoá cache meta nên dùng được với object cache. `woocommerce.php` chỉ nạp khi Woo bật; `wallet.php` không phụ thuộc Woo.

**Dữ liệu test đã xoá:** 2 user (ID 35, 36), đơn #352, #353, #359, đơn đăng ký #354–#356, ảnh KYC thư mục `35/`, 15 dòng sổ cái, transient giới hạn, option `wc_sepay_webhook_api_key` (API key tạm). Giữ 14 sản phẩm gói và cấu hình VND.

## 4. Đề xuất Code Mẫu (Refactored Snippets)
```php
// inc/wallet.php — đã áp dụng: chỉ đổi đúng dòng meta đầu tiên.
"UPDATE {$meta} SET meta_value = LAST_INSERT_ID( CAST(meta_value AS SIGNED) + %d ) WHERE user_id = %d AND meta_key = 'tmdt_balance' ORDER BY umeta_id ASC LIMIT 1"

// Gợi ý cho 🟡4 (chưa áp dụng): khoá theo người dùng khi gửi đơn đăng ký.
if ( 1 !== (int) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', 'tmdt_apply_' . $user->ID ) ) ) {
	tmdt_apply_back( array( 'form' => __( 'Đơn đang được gửi, hãy chờ một chút.', 'woodmart-child' ) ), $old );
}
// ... kiểm tra đơn trùng, tạo đơn, trừ phí ...
$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', 'tmdt_apply_' . $user->ID ) );
```

## 5. Checklist Hành động (Next Steps)
- [x] Sửa 3 lỗi 🟡 1–3 và thử lại (`php -l`; link Quên mật khẩu 200; giao dịch ok/duplicate/insufficient).
- [x] Bổ sung `docs/misc/trien_khai_host_sepay.md`: header Authorization / `.htaccess` / Nginx và lệnh curl thử, chỉ kết nối SePay trên host, tiền tố bảng, tắt debug, thiếu/thừa/sai mã/đổi tiền tố.
- [ ] Quyết định 🟡4 (khoá khi gửi đơn đăng ký) và 🟡5 (khôi phục đơn từ thùng rác).
- [ ] Sau khi lên host: chạy mục 4 của tài liệu với SePay thật (chưa thử được ở local).
