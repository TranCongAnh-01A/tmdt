# RULE — Child theme `woodmart-child`

> File này nằm trong `docs/local_instructions/rules/`, là rule con của dự án theo module/phạm vi cụ thể.
> Ưu tiên áp dụng: cao hơn Global Rule, ngang hàng với `docs/LOCAL_RULE.md` (xem A.2).

**Phạm vi áp dụng:** toàn bộ `wp-content/themes/woodmart-child/`
**Cập nhật lần cuối:** 2026-11-17

---

> ⚠️ Giao diện hiện tại là **v2** (12/11/2026, bố cục PlayDuo). File: `header-tmdt.php`, `footer-tmdt.php`, `front-page.php`, `single-tmdt_provider.php`, `page-templates/template-*.php` (18 file), `template-parts/` (card-provider, game-sidebar, list-page, chat, account-start/end, auth, empty-state), `inc/template-helpers.php` (`tmdt_url`, `tmdt_icon`, `tmdt_photo`, `tmdt_game_groups`, `tmdt_menu_tree`, `tmdt_all_providers`), `inc/enqueue.php` (gỡ asset Woodmart trên trang GGStudio), `assets/css/main.css` (màu ở `:root`), `assets/js/main.js`. Người dùng yêu cầu giống ảnh PlayDuo nên mục C về gradient và chữ mờ trang trí được nới cho v2.

## A. Bối cảnh Module
- Chức năng: toàn bộ giao diện của GGStudio và phần đăng ký nội dung (Provider, Game, Dịch vụ, menu, Tùy biến) để quản lý trong wp-admin.
- Các file/thư mục:
  - `functions.php`: chỉ `require_once` các file trong `inc/`.
  - `inc/setup.php` (menu, `tmdt_menu()`), `inc/customizer.php` (`tmdt_option()`), `inc/post-types.php` (Provider, khung nhập), `inc/data.php` (`tmdt_get_providers()`, `tmdt_get_games()`), `inc/template-helpers.php` (`tmdt_url()`, `tmdt_icon()`, `tmdt_photo()`), `inc/enqueue.php` (CSS/JS, gỡ asset của Woodmart).
  - `front-page.php`, `header-tmdt.php`, `footer-tmdt.php`, `single-tmdt_provider.php`.
  - `page-templates/template-*.php`, `template-parts/*.php`.
  - `assets/css/main.css` (biến thiết kế ở `:root`), `assets/js/main.js`: phần dùng chung.
  - `assets/css/pages/<nhóm>.css`, `assets/js/pages/<nhóm>.js`: phần riêng theo nhóm trang (`messages`, `auth`, `account`, `content`, `checkout`, `profile`), tự nạp trong `inc/enqueue.php` nếu file tồn tại. Thêm nhóm mới thì thêm tên vào mảng trong vòng nạp.
  - Popup thanh toán: `template-parts/checkout.php` + `pages/checkout.js|css`, dữ liệu `tmdt_checkout_data()` (`window.tmdtCheckout`). Nút mở popup chỉ cần `data-checkout="<id Provider>"`.
  - Bố cục: lề `--tmdt-gutter`; độ rộng `--tmdt-w-wide` / `--tmdt-w-main` / `--tmdt-w-narrow`; cỡ tiêu đề `--tmdt-fs-page` / `--tmdt-fs-section`.
  - `tools/*.php`: script dòng lệnh tạo dữ liệu mẫu (thứ tự chạy ở `docs/tmdt_setup.md`).
  - Khối Gutenberg (từ 17/11, đang chuyển dần): `inc/blocks.php` (đăng ký, nhóm GGStudio, mẫu khối, `tmdt_block_layouts()`, `tmdt_the_blocks()`, `tmdt_block_edit()`), `blocks/<tên>/` (`block.json`, `render.php`, `fields.php`), `assets/js/editor-blocks.js` (dùng chung, không sửa khi thêm khối), `assets/css/editor.css` (chỉ trình soạn thảo). Cách thêm khối: mục 10 của `docs/plan/dua_giao_dien_vao_admin_analysis_20261117.md`.

## B. Quy tắc Bắt buộc
- Template **không truy vấn trực tiếp**: lấy dữ liệu qua hàm trong `inc/data.php`, `inc/setup.php`, `inc/customizer.php`.
- Màn hình mới = một file `page-templates/template-<ten>.php` có dòng `Template Name: GGStudio: <tên>`, gọi `get_header( 'tmdt' )` / `get_footer( 'tmdt' )`, rồi tạo Trang tương ứng trong admin (thêm vào `tools/seed-demo.php` để dựng lại được).
- Đường dẫn tới màn hình khác dùng `tmdt_url( '<tên>' )`, không viết cứng URL.
- Trang đã chuyển sang khối (mọi Trang GGStudio từ 17/11): template chỉ còn `get_header( 'tmdt' )` → `tmdt_the_blocks( '<bố cục>' )` → `get_footer( 'tmdt' )` (trang tài khoản thêm `account-start` với `'head' => false` và `account-end` quanh nó); chữ và bố cục nằm trong khối, không đặt lại vào template hay Tùy biến. `render.php` escape mọi thuộc tính khi in (thuộc tính do người sửa Trang nhập).
- Màu, font, khoảng cách dùng biến `--tmdt-*` trong `main.css`; khoảng cách theo thang 4px (`--tmdt-s1` … `--tmdt-s8`).
- Mọi phần tử bấm được có hover, focus nhìn thấy được và `cursor: pointer`.
- Escape khi in ra; sanitize khi đọc `$_GET` / `$_POST`; nonce cho form lưu dữ liệu.
- Sau khi sửa: `php -l` (PHP 8.3.30), mở trang ở desktop và mobile 375px, kiểm tra console.

## C. Quy tắc Cấm
- Không gradient trang trí, bóng phát sáng, kính mờ, chữ gradient, dòng chữ nhỏ in hoa trên tiêu đề, hiệu ứng thẻ nhấc lên khi hover, số liệu tự bịa (theo impeccable).
- Không thêm nút, trang cài đặt hay công cụ lạ vào admin.
- Không sửa `themes/woodmart/`, code plugin, lõi WordPress.
- Không nạp lại CSS/JS của Woodmart trên trang dùng giao diện TMDT.

## D. Ví dụ Chuẩn / Không Chuẩn
```php
// ✅ Chuẩn: lấy dữ liệu qua hàm, link qua tmdt_url(), escape khi in
$tmdt_list = tmdt_get_providers( 'coach', array( 'limit' => 4 ) );
echo '<a href="' . esc_url( tmdt_url( 'coaches' ) ) . '">' . esc_html__( 'Tất cả Coach', 'woodmart-child' ) . '</a>';

// ❌ Không chuẩn: viết cứng nội dung và đường dẫn, không escape
$coaches = array( array( 'name' => 'Coach A', 'price' => 300 ) );
echo '<a href="/thue-coach/">Tất cả Coach</a>';
```

## 5. Ghi chú Bổ sung
- Chạy script dòng lệnh bằng `C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe`; bản 8.3.36 chưa bật MySQL.
- Ảnh do script đưa vào Thư viện có meta `_tmdt_focus` để căn theo khuôn mặt; ảnh tải lên thường được cắt vừa khung.
