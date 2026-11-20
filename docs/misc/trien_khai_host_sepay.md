# Triển khai lên host và gắn SePay (nạp kim cương)

> Ngày 2026-11-20. Code nạp: `inc/wallet.php`, `inc/plugins/woocommerce.php`. Cổng thanh toán: plugin **SePay Gateway** (WooCommerce).

## 1. Luồng nạp (để hiểu khi lỗi)
Trang Nạp → "Thanh toán ngay" → tạo đơn WooCommerce `pending` (không qua giỏ hàng) → trang **Thanh toán đơn** của Woo → khách chọn SePay, thấy QR → chuyển khoản → SePay gọi webhook → plugin SePay đổi đơn sang **Đang xử lý** → code của ta thấy sự kiện chuẩn của Woo (`woocommerce_order_status_changed` / `woocommerce_payment_complete`) → cộng kim cương **đúng một lần** (bảng `wp_tmdt_ledger` có UNIQUE (type, ref)) → đơn tự chuyển **Hoàn thành**.
Code của ta **không gọi hàm hay dùng dữ liệu riêng của SePay**: cổng nào đưa đơn sang processing/completed cũng được cộng.

## 2. Trước khi upload
1. Làm trên **bản sao**: export DB local (`wp db export` hoặc phpMyAdmin).
2. Đổi URL `http://tmdt.test` → domain thật trong DB (WP-CLI `wp search-replace 'http://tmdt.test' 'https://<domain>' --dry-run` trước, rồi chạy thật; hoặc plugin Better Search Replace). Không dùng SQL tay.
3. Host: PHP ≥ 8.1; `upload_max_filesize`/`post_max_size` ≥ 64M (video Editor). Nginx: đặt `TMDT_KYC_DIR` ngoài web root (ảnh CCCD).
4. Bật **HTTPS** (SePay chỉ gọi được webhook công khai; Woo cần https cho trang trả tiền).
5. Upload child theme `woodmart-child` (có `inc/wallet.php`, `inc/plugins/woocommerce.php`, `page-templates/template-woo.php`, `assets/*/pages/woo.*`), plugin WooCommerce và SePay Gateway.
6. Chạy **một lần** trên host (WP-CLI/PHP CLI): `php wp-content/themes/woodmart-child/tools/setup-woocommerce.php`. Script: đặt tiền tệ VND không số lẻ, tắt "Sắp ra mắt" của Woo, tắt guest checkout, gán template GGStudio cho trang Thanh toán, **tắt** cổng BACS giả lập (vì không phải local), tạo/đồng bộ 14 sản phẩm gói ẩn. (Script có dòng `HTTP_HOST = tmdt.test`; trên host sửa thành domain thật hoặc chạy bằng `wp eval-file`.)
7. Không có shell trên host: đã import DB local thì các cài đặt trên đã nằm trong DB. Code cũng tự bảo vệ: tiền tệ luôn VND, "Sắp ra mắt" luôn tắt, BACS bị ẩn ngoài local (muốn bật: `define('TMDT_ALLOW_BACS', true);`).
8. Tắt cổng giả lập: **WooCommerce → Cài đặt → Thanh toán → Chuyển khoản ngân hàng → tắt**.
9. **Đường dẫn đẹp và header Authorization** (thiếu thì webhook SePay luôn báo `Invalid API Key format`, không đơn nào được cộng):
   - Apache: file `.htaccess` ở gốc phải có khối `# BEGIN WordPress` như bản local (gồm dòng `RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]`). Cách chắc nhất: sau khi upload vào **Cài đặt → Đường dẫn tĩnh → Lưu** để WordPress tự ghi lại.
   - Nginx: cần `location / { try_files $uri $uri/ /index.php?$args; }` (host WordPress thường có sẵn). Nginx tự chuyển header Authorization cho PHP-FPM.
   - Thử từ máy ngoài: `curl -X POST https://<domain>/wp-json/sepay-gateway/v2/add-payment -H "Authorization: Apikey thukeysai1234567" -H "Content-Type: application/json" -d "{}"` phải trả `{"success":false,"message":"Invalid API Key"}` (đọc được header, chỉ sai key). Ra `Invalid API Key format` = header bị host chặn; ra 404 = đường dẫn đẹp chưa chạy; ra trang HTML / 403 = tường lửa (Cloudflare, plugin bảo mật) chặn `/wp-json/`, phải mở cho đường dẫn này.
10. **Tiền tố bảng** (`$table_prefix` trong `wp-config.php`): giữ `wp_` như local là đơn giản nhất. Nếu đổi thì phải đổi tên **mọi** bảng, kể cả `wp_tmdt_ledger` (sổ cái ví). Thiếu bảng sổ cái thì code tự tạo bảng rỗng ở giao dịch đầu tiên, nhưng lịch sử cũ mất và số dư không còn khớp sổ cái.
11. Bỏ chế độ debug nếu đã bật (`WP_DEBUG` = false) để lỗi PHP không in ra trang thanh toán.

## 3. Cấu hình SePay
> **Chỉ kết nối SePay trên host, sau khi đã đổi sang domain thật.** Khi bấm kết nối, plugin tự tạo webhook theo địa chỉ site lúc đó; kết nối ở local thì webhook trỏ về `tmdt.test` và SePay không gọi tới được. Lỡ kết nối ở local rồi: trên host vào trang cài đặt SePay → Ngắt kết nối → kết nối lại, rồi kiểm tra URL webhook trong my.sepay.vn đúng domain thật.

Theo [hướng dẫn chính thức](https://developer.sepay.vn/en/plugin/woocommerce) (WooCommerce → Cài đặt → Thanh toán → SePay):
- Kết nối tài khoản SePay, **liên kết ngân hàng** (ngân hàng của người dùng), nhận **API key** (plugin tự tạo webhook và điền API key khi bấm kết nối).
- **Tiền tố mã thanh toán** (`pay_code_prefix`, ví dụ `DH`) phải trùng cấu hình mã thanh toán trong my.sepay.vn.
- **Trạng thái đơn hàng sau thanh toán = Đang xử lý** (`processing`).
- URL webhook: `https://<domain>/wp-json/sepay-gateway/v2/add-payment` (kiểu xác thực **API Key**, header `Authorization: Apikey <key>`; JSON).
- Bật cổng SePay. Permalink phải là dạng "Tên bài viết" (đang dùng) để `/wp-json/` chạy.

## 4. Thử sau khi lên host
1. Đăng ký tài khoản thường → Nạp → gói **2.000đ** (1.000 kim cương) → Thanh toán ngay → chọn SePay → chuyển khoản đúng số tiền và đúng nội dung (mã `DH<mã đơn>`).
2. Vài giây đến vài phút: trang "Đã nhận đơn" tự báo "Đã cộng 1.000 kim cương" (kiểm tra mỗi 5 giây); Ví và Lịch sử ví có 1 dòng "Nạp".
3. Kiểm tra: đơn ở **Hoàn thành**, ghi chú đơn có "Đã cộng 1.000 kim cương vào ví".

## 5. Khi webhook không về
Đơn nằm ở **Tạm giữ** (on-hold). Admin kiểm tra tiền đã vào tài khoản ngân hàng, rồi mở đơn (WooCommerce → Đơn hàng) → đổi trạng thái **Đang xử lý** → lưu. Hệ thống cộng kim cương **đúng một lần** dù bấm nhiều lần hoặc webhook về muộn (đã thử: đổi tay rồi gửi webhook, gọi lại processing / payment_complete / completed đều không cộng thêm).

Các trường hợp SePay **không tự chuyển trạng thái** (chỉ ghi chú vào đơn, webhook vẫn trả `success`, SePay không gửi lại):
- **Chuyển thiếu** (ghi chú "THIẾU"): mỗi lần chuyển được so riêng với tổng đơn, **không cộng dồn**. Khách chuyển bù lần hai vẫn không khớp. Admin cộng hai khoản trong ngân hàng, đủ thì đổi đơn sang **Đang xử lý**; không đủ thì hoàn tiền cho khách ngoài hệ thống.
- **Chuyển thừa** (ghi chú "THỪA"): đổi đơn sang **Đang xử lý** thì khách nhận đúng số kim cương của gói; phần tiền thừa hoàn cho khách ngoài hệ thống.
- **Sai nội dung / mã đơn** (thiếu tiền tố, gõ sai số): webhook báo "Order not found", đơn giữ nguyên. Admin đối chiếu số tiền + giờ chuyển rồi đổi tay.
- **Đổi tiền tố mã thanh toán** sau khi đã có đơn chờ: các đơn cũ (nội dung chuyển khoản theo tiền tố cũ) không còn khớp, phải xử lý tay như trên. Nên chốt tiền tố một lần, không đổi khi còn đơn Tạm giữ.

## 6. Hoàn tiền / huỷ sau khi đã cộng
Hệ thống **không tự trừ lại** kim cương. Đơn có ghi chú "CẦN XỬ LÝ TAY". Admin trừ ví bằng một dòng `adjust` trong sổ cái (hàm `tmdt_wallet_change( $user_id, -N, 'adjust', 'refund:<mã>', 'lý do' )` qua WP-CLI `wp eval`), không sửa tay meta `tmdt_balance`.

## 7. Phí đăng ký Provider (kim cương)
Player 180, Coach 350, Editor 220 (Tùy biến → GGStudio). Trừ ví khi gửi đơn (mỗi dịch vụ một dòng `apply_fee`, ref `app:<id>`), thiếu kim cương thì không tạo đơn; **hoàn** khi admin từ chối hoặc gỡ đơn đang chờ duyệt. Mọi thay đổi số dư nằm ở bảng `wp_tmdt_ledger`.

## 8. Định dạng webhook đã dùng để thử trên local
POST `http://tmdt.test/wp-json/sepay-gateway/v2/add-payment`, header `Authorization: Apikey <key tạm>` và `Content-Type: application/json`, thân:
```json
{"id":92704,"gateway":"MBBank","transactionDate":"2026-11-20 10:00:00","accountNumber":"0123456789",
 "code":"DH<mã đơn>","content":"DH<mã đơn> nap kim cuong","transferType":"in","transferAmount":2000,
 "accumulated":0,"subAccount":null,"referenceCode":"FT26324","description":"test"}
```
Kết quả đã thử (đơn gói 2.000đ): sai API key → `Invalid API Key`; `transferAmount` 1000 → `success` nhưng đơn giữ nguyên, không cộng; 2000 → đơn Hoàn thành, +1.000 kim cương; gửi lại → "đã hoàn tất trước đó", không cộng thêm. Đây là bản mô phỏng theo mã nguồn plugin SePay 1.1.24; **chưa thử với SePay thật** (cần host).

## 9. Lưu ý
- Email của Woo (Đang xử lý, Hoàn thành, Đơn mới) vẫn gửi cho khách/admin; tắt trong WooCommerce → Cài đặt → Email nếu không muốn.
- Đơn Woo chỉ để thu tiền; Giỏ hàng, Cửa hàng, Tài khoản Woo tự chuyển về trang GGStudio.
