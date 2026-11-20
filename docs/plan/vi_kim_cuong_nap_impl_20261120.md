# 🛠️ KẾ HOẠCH TRIỂN KHAI: Ví kim cương thật, nạp qua WooCommerce (sẵn cho SePay), phí đăng ký Provider bằng kim cương

> **Ngày:** 2026-11-20 · **Phiên chính:** Opus 5.5 · **Triển khai bằng:** phiên phụ, Sonnet, effort medium
> **Nhánh git:** `main` của repo `wp-content/themes/woodmart-child` · **Bật:** không cần
> Người triển khai làm đúng file này. Chỗ nào không làm được hoặc phải làm khác: ghi vào báo cáo, không tự đổi hướng.
> **Yêu cầu quan trọng nhất của người dùng:** code phải chạy đúng ngay khi đưa lên host và gắn SePay, vì lỗi thì phải upload lại từ đầu. Vì vậy phần nạp **chỉ dựa vào sự kiện chuẩn của WooCommerce**, không phụ thuộc chi tiết riêng của SePay, và phải thử đủ trên local bằng một cổng giả lập trước.

## 1. Hiện trạng đã kiểm tra (19–20/11)
- Đã bật **WooCommerce 11.3.1** (HPOS bật) và **SePay Gateway 1.1.24** (chưa cấu hình). Plugin SePay khi nhận webhook (`/wp-json/sepay-gateway/v2/add-payment`):
  - Kiểm tra header `Authorization: Apikey <key>`, tách mã đơn từ nội dung chuyển khoản theo tiền tố `pay_code_prefix`.
  - So `(int) $order->get_total()` với `transferAmount` (**VNĐ**). Bằng nhau thì `$order->update_status( <trạng thái cấu hình, mặc định processing> )`. Thiếu hoặc thừa tiền thì chỉ ghi chú, không đổi trạng thái.
- **Tiền tệ WooCommerce đang là USD** → phải đổi sang **VND, 0 chữ số thập phân**, nếu không tổng đơn không khớp số tiền chuyển khoản.
- Số dư hiện lưu ở user meta `tmdt_balance` (`inc/auth.php`); lịch sử ví là dữ liệu mẫu. Phí đăng ký Provider đang tính bằng VNĐ (Tùy biến `tmdt_fee_partner/coach/editor`), chưa thu.

## 2. Mục tiêu
- **Xong khi:**
  1. Gói test **2.000đ → 1.000 kim cương** (mặc định trong `inc/customizer.php` và giá trị Tùy biến nếu đã lưu).
  2. **Phí đăng ký Provider tính bằng kim cương:** Player **180**, Coach **350**, Editor **220**. Thu bằng cách **trừ số dư ví** khi gửi đơn; thiếu thì báo lỗi kèm nút Nạp. **Hoàn lại** khi admin từ chối.
  3. **Ví thật:** mọi thay đổi số dư (nạp, trừ phí, hoàn) ghi vào **sổ cái**; trang Ví và Lịch sử ví của người dùng thật hiện dữ liệu thật.
  4. **Nạp kim cương qua WooCommerce:**
     - Bấm "Thanh toán ngay" thì tạo đơn WooCommerce cho đúng người và gói, rồi chuyển sang trang thanh toán của đơn.
     - Đơn được thanh toán (bất kỳ cổng nào chuyển đơn sang processing/completed) thì cộng kim cương **đúng một lần**.
     - Trang Nạp hiện kết quả.
  5. **Chạy thử trọn vẹn trên local** bằng cổng giả lập (mục 3), đúng đường đi mà SePay sẽ dùng trên host.
  6. Có **tài liệu triển khai lên host** từng bước, gồm cấu hình SePay.
- **Không làm:** trừ kim cương khi Thuê/Đặt lịch/Kết nối (vẫn minh họa), rút tiền, cấu hình SePay thật (cần host + tài khoản người dùng).

## 3. Quyết định đã chốt
### 3.1 Sổ cái ví
- **Bảng riêng** `{$wpdb->prefix}tmdt_ledger`, tạo bằng `dbDelta` khi `get_option('tmdt_ledger_db')` khác phiên bản hiện tại. Không tạo lại nếu đã có, để an toàn khi lên host.
- Cột: `id` BIGINT AI, `user_id` BIGINT, `type` VARCHAR(20) (`topup`, `apply_fee`, `apply_refund`, `adjust`), `amount` BIGINT (+ cộng, − trừ), `balance_after` BIGINT, `ref` VARCHAR(64) (ví dụ `wc_order:123`, `app:45`), `note` VARCHAR(255), `created_at` DATETIME (giờ GMT).
- **UNIQUE (`type`, `ref`)** để chống cộng hay trừ trùng.
- **Hàm duy nhất được đổi số dư:** `tmdt_wallet_change( $user_id, $amount, $type, $ref, $note )` trong `inc/wallet.php`:
  - Chèn dòng sổ cái trước; nếu trùng UNIQUE thì trả về "đã xử lý", không đổi số dư.
  - Rồi cập nhật số dư **nguyên tử** bằng SQL:
    - Cộng: `UPDATE usermeta SET meta_value = meta_value + X`.
    - Trừ: `… - X WHERE CAST(meta_value AS SIGNED) >= X`; không đủ thì xoá dòng vừa chèn và trả lỗi `insufficient`.
  - Đảm bảo meta `tmdt_balance` tồn tại (thêm 0 nếu thiếu) trước khi UPDATE.
  - Ghi `balance_after`, rồi `clean_user_cache` / `wp_cache_delete` cho meta.
- `tmdt_wallet_balance( $user_id )`; `tmdt_wallet_history( $user_id, $limit, $offset )`.
- **Tài khoản demo** (`tools/seed-demo-user.php`) đổi sang ghi một dòng `adjust` 1.910 qua hàm trên (ref `seed:demo`), không set meta trực tiếp.

### 3.2 Gói nạp → sản phẩm WooCommerce
- Mỗi dòng bảng gói (Tùy biến `tmdt_packages`) là một **sản phẩm ảo, ẩn khỏi cửa hàng và tìm kiếm** (`virtual`, `catalog_visibility = hidden`, `sold_individually`), meta `_tmdt_pack_vnd`, `_tmdt_pack_gems`, SKU `tmdt-pack-<vnd>`.
- **Đồng bộ** bằng `tmdt_sync_pack_products()` khi lưu Tùy biến (`customize_save_after`) và khi chạy `tools/sync-topup-products.php`. Gói bị xoá khỏi bảng thì sản phẩm chuyển `private`, không xoá cứng.
- Tạo đơn: **không qua giỏ hàng**.
  - Handler `admin-post.php` action `tmdt_topup_start` (đã đăng nhập, có nonce) nhận `goi` = số VNĐ (đúng `name="goi"` hiện có).
  - **Tra gói từ bảng máy chủ**, không tin số kim cương hay giá gửi lên.
  - `wc_create_order( [ 'customer_id' => user ] )`, thêm sản phẩm, set billing email/tên từ tài khoản, `calculate_totals()`.
  - Lưu meta đơn bằng **CRUD** (HPOS): `_tmdt_topup_gems`, `_tmdt_topup_user`, `_tmdt_topup_credited` = ''.
  - Trạng thái `pending`, rồi `wp_safe_redirect( $order->get_checkout_payment_url() )`.
- **Ô "ID nạp tiền"** (`name="id-nap"`): nạp cho chính mình là mặc định. Nạp hộ người khác: tra người nhận theo `tmdt_member_id`, lưu `_tmdt_topup_user` = người nhận và ghi chú người trả. Không tìm thấy thì báo lỗi.
- Ô "Phương thức thanh toán" trên trang Nạp (`name="phuong-thuc"`) chỉ để hiển thị; cổng thật chọn ở trang thanh toán của WooCommerce. Đổi nhãn cho rõ ("Chuyển khoản QR (SePay)" là phương thức chính).

### 3.3 Cộng kim cương khi đơn được thanh toán
- Hook `woocommerce_order_status_changed` (`$to` ∈ `processing`, `completed`) và `woocommerce_payment_complete`.
- Chỉ xử lý đơn có `_tmdt_topup_gems`. Gọi `tmdt_wallet_change( user, gems, 'topup', 'wc_order:<id>', … )`; UNIQUE chống cộng hai lần dù hook chạy nhiều lần.
- Đánh dấu `_tmdt_topup_credited` = thời điểm, ghi chú đơn "Đã cộng N kim cương".
- Đơn nạp **không cần giao hàng**: tự chuyển `completed` sau khi cộng.
- Đơn bị hoàn tiền hoặc huỷ **sau khi đã cộng**: **không tự trừ**, chỉ ghi chú đơn "Cần xử lý tay" (admin dùng `adjust`). Ghi rõ trong tài liệu.
- **Không phụ thuộc SePay:** không gọi hàm hay dùng meta riêng của plugin SePay.

### 3.4 Trang thanh toán và kết quả
- Trang "Thanh toán đơn" và "Đã nhận đơn" của WooCommerce dùng header/footer GGStudio, gói gọn trong khung tài khoản nếu được; tối thiểu không vỡ giao diện. Ẩn Giỏ hàng, Cửa hàng, Tài khoản Woo: chuyển hướng về trang GGStudio tương ứng.
- Sau thanh toán (trang "đã nhận đơn"): hiện thẻ trạng thái "Đang chờ thanh toán / Đã cộng N kim cương", tự kiểm tra mỗi 5 giây (endpoint REST hoặc `admin-ajax` có nonce, chỉ chủ đơn xem được), và nút về Ví.
- **Không được làm hỏng** trang thanh toán của SePay: QR, thông tin chuyển khoản và đoạn JS kiểm tra của plugin phải hiện đủ. Không bóc CSS/JS của plugin SePay và WooCommerce trên các trang đó (sửa `tmdt_is_parent_asset` / `tmdt_strip_parent_assets` nếu cần).

### 3.5 Phí đăng ký Provider bằng kim cương
- Tùy biến đổi thành **kim cương**: `tmdt_fee_partner` = 180, `tmdt_fee_coach` = 350, `tmdt_fee_editor` = 220, nhãn "(kim cương)". Ghi cả mặc định và giá trị đã lưu bằng `set_theme_mod` trong script, báo người dùng.
- Form `/dang-ky-provider/` hiện phí bằng kim cương, tổng theo dịch vụ đã chọn, số dư hiện tại; thiếu thì nút gửi đổi thành "Nạp thêm kim cương". Bỏ dòng "thanh toán sau khi tích hợp cổng thanh toán".
- Handler `tmdt_apply`: tính tổng phí ở máy chủ, **trừ một lần cho cả lô** trước khi tạo đơn:
  - Mỗi dịch vụ một dòng `apply_fee` với ref `app:<id>`. Nếu tạo đơn được ID sau, thì trừ theo từng đơn ngay sau khi tạo.
  - Lỗi giữa chừng thì hoàn các khoản đã trừ.
  - Không đủ kim cương thì không tạo đơn nào.
- Admin **từ chối** đơn → `apply_refund` ref `app:<id>` (hoàn đúng số đã trừ, lưu ở meta đơn `_tmdt_app_fee`). Gửi lại sau khi bị từ chối thì thu lại phí.

### 3.6 Ví và lịch sử
- Khối Ví (`blocks/account-wallet-*`) và Lịch sử ví (`template-wallet-history`, `template-parts/account-ledger.php`) dùng `tmdt_wallet_history()` cho người dùng thật; chưa có giao dịch thì hiện trạng thái trống.
- Bỏ nhãn "Dữ liệu minh họa" ở phần đã là dữ liệu thật; giữ nhãn ở phần chi tiêu theo dịch vụ (vẫn minh họa).

### 3.7 Cấu hình WooCommerce (bằng script, có báo cáo)
- `tools/setup-woocommerce.php`, chạy lại an toàn:
  - Tiền tệ **VND**, `woocommerce_price_num_decimals` = 0.
  - Tắt guest checkout; tắt hiển thị các trang Woo trong menu; đồng bộ sản phẩm gói.
  - Bật cổng **"Chuyển khoản ngân hàng" (BACS) chỉ trên local** làm cổng giả lập (kiểm tra `wp_get_environment_type()` hoặc `home_url` chứa `.test`).
  - Đặt `WP_ENVIRONMENT_TYPE` thì hỏi người dùng (sửa `wp-config.php` cần đồng ý); nếu không thì dùng điều kiện `.test`.

### 3.8 Tài liệu triển khai lên host
Tạo `docs/misc/trien_khai_host_sepay.md`:
- Danh sách việc trước khi upload: export DB, thay URL `tmdt.test` → domain thật (WP-CLI `search-replace` hoặc plugin chính hãng; nhắc làm trên bản sao).
- Kiểm tra PHP ≥ 8.1, `upload_max_filesize` ≥ 64M cho video Editor; Nginx thì đặt `TMDT_KYC_DIR` ngoài web root.
- Bật HTTPS; tắt cổng BACS giả lập.
- Cấu hình SePay theo [hướng dẫn chính thức](https://developer.sepay.vn/en/plugin/woocommerce):
  - Liên kết ngân hàng, API key, tiền tố mã thanh toán.
  - Trạng thái khi thành công = Đang xử lý.
  - URL webhook `https://<domain>/wp-json/sepay-gateway/v2/add-payment`.
- Thử gói 2.000đ, kiểm tra số dư, và cách xử lý khi webhook không về (đơn ở "Tạm giữ" → admin kiểm tra tài khoản ngân hàng rồi bấm "Đang xử lý" thì cũng được cộng, đúng một lần).

## 4. File được sửa
| File | Việc |
|---|---|
| `inc/wallet.php` | tạo: bảng sổ cái, `tmdt_wallet_change/balance/history` |
| `inc/plugins/woocommerce.php` | sửa: sản phẩm gói, tạo đơn, cộng kim cương, trang Woo, kiểm tra trạng thái |
| `functions.php` | require `inc/wallet.php` |
| `inc/auth.php` | `tmdt_current_member()` lấy số dư qua `tmdt_wallet_balance()`; đăng ký mới không set meta trực tiếp (để 0 qua hàm ví hoặc để trống) |
| `inc/provider-apply.php`, `blocks/account-apply/render.php`, `assets/js/pages/account.js` | phí kim cương, trừ/hoàn |
| `blocks/account-topup/render.php` (+ JS nạp trong `account.js`/`main.js` nếu cần) | form gửi `tmdt_topup_start`, giữ `data-topup`, `name="goi"`, `name="id-nap"`, `name="phuong-thuc"` |
| `blocks/account-wallet-*/render.php`, `template-parts/account-ledger.php`, `page-templates/template-wallet-history.php` | lịch sử thật |
| `inc/customizer.php` | gói 2.000đ = 1.000 kim cương; phí đăng ký Provider đơn vị kim cương (180/350/220) |
| `inc/enqueue.php` | không bóc CSS/JS của WooCommerce/SePay trên trang thanh toán |
| `tools/setup-woocommerce.php`, `tools/sync-topup-products.php`, `tools/seed-demo-user.php` | tạo/sửa |
| `docs/misc/trien_khai_host_sepay.md` + log, INDEX, quyết định thiết kế, hướng dẫn admin, `tmdt_setup.md`, bàn giao thanh toán | tạo/sửa |

> Chỉ sửa các file trong bảng. Cần sửa file khác: hỏi phiên chính trước.

## 5. Kiểm tra trước khi báo xong
- [ ] `php -l`, `node --check`.
- [ ] Chạy `tools/setup-woocommerce.php`: tiền tệ VND, 14 sản phẩm gói ẩn đúng giá/kim cương (gói 2.000đ = 1.000).
- [ ] **Luồng nạp trên local** (tài khoản test):
  - Trang Nạp → chọn 2.000đ → tạo đơn `pending` đúng tổng 2.000 → trang thanh toán WooCommerce hiện cổng.
  - Chọn BACS → đơn `on-hold`. Chuyển `processing` bằng `$order->update_status('processing')` qua PHP CLI (đúng cách SePay làm) → số dư +1.000, sổ cái 1 dòng, đơn `completed`.
  - Gọi `update_status('processing')` / `payment_complete()` thêm lần nữa → **không cộng thêm**.
- [ ] **Mô phỏng webhook SePay**:
  - Đặt tạm một API key test trong cài đặt SePay (giá trị ngẫu nhiên local, xoá sau), POST đúng định dạng plugin mong đợi tới `/wp-json/sepay-gateway/v2/add-payment` với `code` = tiền tố + mã đơn, `transferAmount` = 2000 → đơn chuyển trạng thái và được cộng đúng một lần.
  - Gửi lại webhook → không cộng thêm. `transferAmount` = 1000 → không cộng.
  - Ghi rõ định dạng payload đã dùng vào tài liệu triển khai.
- [ ] Gửi `goi` không có trong bảng / số âm / gói đã ẩn → từ chối. Thiếu nonce → 403. Người khác xem trạng thái đơn → bị từ chối.
- [ ] **Phí Provider:**
  - Đủ kim cương → trừ đúng tổng, sổ cái từng dòng. Thiếu → không tạo đơn, không trừ.
  - Admin từ chối (PHP CLI) → hoàn đúng một lần.
  - Gửi đồng thời 2 request trừ phí → số dư không âm.
- [ ] Trang Ví và Lịch sử ví hiện giao dịch thật. 1440px và 375px không tràn, console sạch. Trang thanh toán WooCommerce không vỡ giao diện.
- [ ] Xoá dữ liệu test (user, đơn Woo, dòng sổ cái test, API key test). **Giữ** sản phẩm gói và cấu hình VND. Báo cáo những gì đã ghi vào DB.

## 6. Báo cáo (dòng đầu đúng mẫu)
`XONG: Ví kim cương + nạp WooCommerce | File: <file đã đổi> | Kiểm tra: <đã chạy gì: kết quả> | Khác kế hoạch: <không / gì> | Còn lại: <không / gì>`

Chưa commit; hỏi người dùng. Sau đó phiên chính cho **review bằng Opus** (thanh toán).
