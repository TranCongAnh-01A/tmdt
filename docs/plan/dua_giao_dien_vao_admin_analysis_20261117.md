# Phân tích: đưa giao diện GGStudio vào quản lý trong admin

> **Ngày phân tích:** 2026-11-17 · **Model phân tích:** Claude Opus 5.5, effort cao
> Dựa trên: [báo cáo kiểm tra giao diện](../audit/giao_dien_audit_20261117.md), `CLAUDE.md` (quy tắc 5 và 7), spec mục 2.4.
> File có ngày, không ghi đè. Phân tích lại thì tạo bản mới (`_v2`).

---

## 1. Vấn đề
Mở **Trang → Bảng xếp hạng** (và hầu hết các trang khác) trong admin thì trình soạn thảo **trống**, dù ngoài web trang có đầy đủ giao diện. Giảng viên nhìn admin sẽ thấy như chưa có gì, và không biết sửa nội dung ở đâu.

## 2. Vì sao trang trong admin trống
WordPress có hai cách dựng giao diện:

| Cách | Giao diện nằm ở đâu | Trình soạn thảo của Trang |
|---|---|---|
| **Theme cổ điển** (classic theme), cách dự án đang làm | File PHP trong theme. Mỗi Trang chỉ chọn một **Mẫu trang** (page template) | Chỉ chứa phần "nội dung" (`post_content`), và chỉ hiện ra ngoài web nếu template gọi `the_content()` |
| **Khối / page builder** (Gutenberg, Elementor…) | Nằm ngay trong nội dung của Trang | Thấy và sửa được từng khối |

Dự án dùng cách thứ nhất. Đó là cách chuẩn của WordPress cho theme cổ điển như Woodmart: Woodmart Child là theme cổ điển, không phải block theme. Cụ thể:
- 20 Trang đều đã có **Mẫu trang** riêng: ô "Mẫu trang: GGStudio: Bảng xếp hạng" ở cột phải của ảnh chụp. Template vẽ toàn bộ giao diện.
- Chỉ **1 template** gọi `the_content()`: `template-content.php`, dùng cho 4 trang chữ (Điều khoản, Chính sách, Hỗ trợ, Quy tắc). Vì vậy 4 trang này là 4 trang duy nhất có chữ trong trình soạn thảo.
- 4 trang khác có nội dung trong admin nhưng **không được hiển thị**: Thuê Partner, Thuê Coach, Dịch vụ Editor (170–210 ký tự) và Trở thành Provider (578 ký tự). Chữ ở dải đầu các trang thuê thật ra lấy từ Tùy biến. Đây là chỗ dễ gây nhầm: sửa trong Trang mà web không đổi.
- 12 trang còn lại có nội dung rỗng (0 ký tự).
- Theme chưa khai báo hỗ trợ khối: không có `register_block_type`, `editor-styles`, mẫu khối.

Về dòng **"This theme requires the following plugin: Elementor"** trong ảnh: đây là thông báo của **theme cha Woodmart**, vì Woodmart dựng các trang demo bằng Elementor/WPBakery. Ngày 11/11 dự án đã chốt không dùng page builder ([quyết định thiết kế](../misc/quyet_dinh_thiet_ke.md)). Các mục menu **Layouts, HTML Blocks, Slides, Sidebars, Projects** cũng là của Woodmart và không dùng trong GGStudio. Thông báo có thể bấm "Dismiss this notice".

## 3. Hiện trạng: cái gì đã sửa được trong admin
| Nội dung | Sửa ở đâu trong admin | Trạng thái |
|---|---|---|
| 62 Partner/Coach/Editor: tên, ảnh, mô tả ngắn, giá, rank, vị trí, phong cách, online, thẩm định… (9 trường) | **Provider** (loại nội dung riêng), khung "Thông tin Provider" | Có |
| Dịch vụ (3), Game (11, nhóm PC/Mobile, icon) | Provider → Dịch vụ / Game | Có |
| Menu chính, 2 menu chân trang, menu Tài khoản | Giao diện → Menu (4 vị trí) | Có |
| 20 Trang, đường dẫn, Mẫu trang | Trang | Có (nhưng nội dung trống, mục 2) |
| Nội dung 4 trang chữ | Trang (trình soạn thảo khối) | Có |
| 71 tùy chọn: tên thương hiệu, chữ trang chủ, chữ dải đầu 3 trang thuê, phí kết nối, bảng gói nạp, tỷ giá rút, chân trang… | Giao diện → Tùy biến → "GGStudio" và "GGStudio: nội dung trang chủ" | Có, nhưng **khó tìm** và không gắn với Trang tương ứng |
| Ảnh, video (gồm minh chứng rank, sản phẩm Editor) | Thư viện | Có |
| **Bố cục từng trang** (thứ tự khối, thêm/bớt khối) | — | **Không**: cố định trong PHP |
| Danh sách cố định: phương thức thanh toán, 5 bước đăng ký Provider, tỉnh/thành, khối "vì sao an toàn"… | — | **Không**: viết trong template |
| Số liệu nghiệp vụ mẫu (số dư, đơn, ví, chat, xếp hạng, đánh giá) | — | Minh họa trong `inc/demo-data.php` (bản thật cần hệ thống đơn/ví, ngoài phạm vi đồ án) |

**Kết luận:** dữ liệu đã nằm trong admin khá đầy đủ. Cái thiếu là **giao diện của từng Trang không hiện và không sắp xếp được trong trình soạn thảo**, và chữ của các khối bị tách sang Tùy biến, xa Trang chứa chúng.

## 4. Các hướng giải quyết
| Hướng | Cách làm | Ưu | Nhược | Đánh giá |
|---|---|---|---|---|
| **A. Giữ nguyên, viết tài liệu** | Bảng "sửa cái gì ở đâu", hiện ghi chú trong trình soạn thảo "Trang này dùng mẫu GGStudio, sửa chữ ở Tùy biến…" | Nhanh, không rủi ro | Trình soạn thảo vẫn trống; không đáp ứng yêu cầu "giao diện quản lý trong admin" | Chỉ làm khi thiếu thời gian |
| **B. Khối GGStudio (Gutenberg) — đề xuất** | Mỗi phần giao diện thành một **khối** do child theme đăng ký. Nội dung Trang = chuỗi khối. Template chỉ còn khung + `the_content()` | Mở Trang là thấy đủ giao diện (xem trước trực tiếp), kéo thả thứ tự, thêm/bớt, sửa chữ ngay tại chỗ. Gutenberg có sẵn trong WordPress, không cần plugin. Dùng lại code PHP hiện có. Đúng `CLAUDE.md` quy tắc 5 (`the_content()`) và 7 (không viết cứng nội dung) | Khối lượng vừa phải (khoảng 25 khối, 20 trang); cần chỉnh để trình soạn thảo hiện đúng màu và font | **Nên làm** |
| C. Elementor (Woodmart gợi ý) | Cài Elementor, dựng lại toàn bộ trang bằng widget | Kéo thả trực quan | Phải làm lại từ đầu; thêm plugin nặng; trái quyết định 11/11 và phạm vi "chỉ plugin thanh toán"; giao diện hiện tại không chuyển sang được | Không nên |
| D. Block theme (Site Editor) | Bỏ Woodmart Child, viết theme khối mới | Sửa cả header/footer trong admin | Bỏ hết nền tảng hiện có; trái quy định dùng Woodmart | Không nên |
| E. Khung nhập (meta box) cho từng Trang | Thêm ô nhập chữ dưới trình soạn thảo cho từng template | Không cần JS | Trình soạn thảo vẫn trống, chỉ có ô nhập rời; không sắp xếp bố cục được | Kém hơn B |

## 5. Đề xuất chi tiết: hướng B
### 5.1 Nguyên tắc
- **Ba lớp, mỗi thứ sửa ở đúng một chỗ:**
  1. **Toàn site** (tên, logo, menu, chân trang, phí kết nối, bảng gói nạp, tỷ giá): giữ ở **Tùy biến** và **Menu**.
  2. **Dữ liệu** (Provider, Game, Dịch vụ, ảnh): giữ như hiện nay.
  3. **Bố cục và chữ của từng Trang**: chuyển vào **khối trong Trang**. Chữ đang ở mục "GGStudio: nội dung trang chủ" và chữ dải đầu 3 trang thuê chuyển sang thuộc tính của khối, rồi gỡ khỏi Tùy biến để không sửa hai nơi.
- **Hai loại khối:**
  - **Khối tĩnh** (chữ, nút, ảnh: "Cách hoạt động", "Vì sao an toàn", "Kêu gọi Provider"…): dùng khối có sẵn của WordPress (Tiêu đề, Đoạn văn, Cột, Nút) gom thành **Mẫu khối GGStudio** (block pattern) và kiểu khối (block style) mang class `tmdt-…`. Sửa chữ trực tiếp như soạn văn bản.
  - **Khối động** (lấy dữ liệu: lưới Provider, xếp hạng, ví, chat, form nạp…): **khối GGStudio** tự viết, render bằng PHP (dynamic block, `render_callback` gọi lại `template-parts/` hiện có). Trình soạn thảo hiện bản xem trước thật (`ServerSideRender`). Cột phải có ô chỉnh (tiêu đề, dịch vụ, số lượng, sắp xếp…).
- **Không cần công cụ build:** JS trình soạn thảo viết thuần (`wp.blocks`, `wp.element`, `wp.serverSideRender`), một file `assets/js/editor-blocks.js`. Mỗi khối một thư mục `blocks/<tên>/block.json`.
- **Trình soạn thảo giống ngoài web:** `add_theme_support( 'editor-styles' )` + `add_editor_style()` nạp `main.css` và font, để khối trong admin cùng màu, cùng font.
- **An toàn khi chuyển dần:** template kiểm tra, nếu Trang chưa có khối nào thì vẫn vẽ giao diện cũ. Chuyển trang nào xong trang đó, web không bị trống giữa chừng.

### 5.2 Danh sách khối dự kiến
| Trang | Khối |
|---|---|
| Trang chủ (9 phần) | `hero` (banner + ô tìm), `services` (3 ô dịch vụ), `online-row`, `provider-row` (dùng cho Nổi bật / Mới / Editor, chọn dịch vụ và tiêu chí), `ranking-top`, mẫu khối tĩnh "Cách hoạt động", "Vì sao an toàn", "Kêu gọi Provider" |
| Thuê Partner / Coach / Dịch vụ Editor | `page-hero` (dòng nhỏ, tiêu đề, mô tả, 3 bước, theo màu dịch vụ), `provider-list` (chọn dịch vụ: lưới Partner, thẻ ngang Coach, portfolio Editor, kèm lọc) |
| Bảng xếp hạng | `ranking` |
| Tin nhắn | `chat` |
| Đăng nhập / Đăng ký | `auth` (chọn chế độ) |
| Khu tài khoản (8 trang) | Khung cột trái giữ trong template; nội dung mỗi trang là một khối: `account-dashboard`, `profile-form`, `following`, `orders`, `wallet`, `wallet-history`, `topup`, `provider-apply`, kèm đoạn mô tả đầu trang sửa được |
| 4 trang chữ | Giữ như hiện nay (đã là khối) |
| Hồ sơ Provider | Giữ template (mỗi Provider là một bài của loại nội dung Provider, dữ liệu đã ở khung nhập). Có thể bật trình soạn thảo cho phần "Giới thiệu" của từng Provider |
| Header, footer | Giữ (Menu + Tùy biến); thêm **Logo** theo chuẩn WordPress (`custom-logo`) nếu chưa có |

Khoảng **22 khối động + 4–5 mẫu khối tĩnh**. Các danh sách đang viết cứng (phương thức thanh toán, 5 bước đăng ký…) trở thành thuộc tính của khối tương ứng.

### 5.3 Chuyển nội dung
- Script `tools/seed-page-blocks.php` (chạy dòng lệnh, giống các script hiện có) ghi chuỗi khối vào nội dung của từng Trang bằng `wp_update_post` (có lưu bản sửa đổi, quay lại được). Script chép giá trị đang có trong Tùy biến vào thuộc tính khối, để web trông y như cũ. Script chỉ ghi vào Trang còn trống, hoặc vào Trang có nội dung không hiển thị (3 trang thuê, Trở thành Provider: nội dung cũ được giữ trong bản sửa đổi).
- Template mỗi trang rút gọn: `get_header` → khung (nếu có) → `the_content()` → `get_footer`.

## 6. Rủi ro và cách giảm
| Rủi ro | Cách giảm |
|---|---|
| Quy tắc "không thêm công cụ lạ vào admin" | Khối nằm **trong trình soạn thảo Trang** có sẵn, nhóm "GGStudio" trong bảng chèn khối; không thêm menu, nút hay trang cài đặt. **Cần người dùng xác nhận** (câu hỏi 2) |
| Giảng viên xoá nhầm khối, trang vỡ | Bản sửa đổi của WordPress (khôi phục được); script dựng lại; template có phương án dự phòng khi Trang trống |
| Xem trước trong trình soạn thảo khác ngoài web | Nạp `main.css` vào trình soạn thảo; kiểm tra từng khối ở cả hai nơi |
| JS tương tác (lọc, tab, popup) không chạy trong bản xem trước | Bản xem trước chỉ để nhìn; tương tác kiểm tra ngoài web |
| Popup thanh toán, hộp chat, header phụ thuộc trang | Giữ trong footer/header như hiện nay, không chuyển thành khối |
| Phiên dài, nhiều file | Làm theo phase, mỗi phase một phiên, commit sau mỗi phase |

## 7. Lộ trình
| Phase | Việc | Model gợi ý | Xong khi |
|---|---|---|---|
| 0. Nền tảng | `inc/blocks.php`, khung `blocks/`, `editor-blocks.js`, editor styles, cơ chế dự phòng; làm mẫu 1 trang (**Bảng xếp hạng**) | Sonnet, medium | Mở Trang Bảng xếp hạng trong admin thấy khối xem trước; web không đổi |
| 1. Trang chủ | 5 khối động + 3 mẫu khối tĩnh; chuyển chữ từ Tùy biến | Sonnet, medium | Sắp xếp/sửa được mọi phần trang chủ trong admin |
| 2. 3 trang thuê | `page-hero`, `provider-list` | Sonnet, medium | Như trên |
| 3. Tin nhắn, Đăng nhập/Đăng ký, khu tài khoản (8 trang) | 11 khối | Sonnet, medium | 20 Trang đều có khối |
| 4. Dọn và tài liệu | Gỡ chữ trùng khỏi Tùy biến; cập nhật `giao_dien_plan` mục 7 "sửa ở đâu"; hướng dẫn cho giảng viên | Sonnet, low | Tài liệu khớp admin |
| 5. Review | Kiểm tra bảo mật đầu ra khối (escape thuộc tính), toàn site 1440/375 | Opus, high | Không lỗi |

Plugin thanh toán vẫn làm **sau cùng**, sau phase 5. Khối `topup` giữ nguyên `<form data-topup>`, `name="goi"`, `name="phuong-thuc"` như [ghi chú bàn giao](./plugin_thanh_toan_ban_giao_20261117.md).

## 8. Câu hỏi cần trả lời trước khi làm
1. Chọn **hướng B** (khối GGStudio trong trình soạn thảo), hay **hướng A** (giữ nguyên, chỉ làm tài liệu)?
2. Thêm nhóm khối "GGStudio" vào **bảng chèn khối** của trình soạn thảo Trang có được tính là "công cụ lạ" theo quy tắc dự án không? (Đề xuất: không, vì đó là chỗ WordPress vốn có.)
3. Giảng viên cần mức nào: chỉ **sửa chữ/ảnh**, hay cả **sắp xếp, thêm/bớt khối**? (Hướng B làm được cả hai.)
4. Bấm "Dismiss" thông báo Elementor của Woodmart, hay để nguyên và giải thích trong báo cáo?

**Người dùng trả lời (17/11):**
1. Chọn **hướng B**, chuyển **toàn bộ** giao diện sang khối.
2. Nhóm khối "GGStudio" trong bảng chèn khối của trình soạn thảo Trang **được chấp nhận**. Không thêm menu, nút hay trang cài đặt mới trong admin.
3. Cần **cả hai**: sửa chữ/ảnh và sắp xếp, thêm/bớt khối.
4. Chưa trả lời (để nguyên thông báo, giải thích trong báo cáo nếu được hỏi).
- Thêm: **không cài plugin** (không Elementor, không ACF), **không công cụ build**; JS trình soạn thảo viết thuần.
- Điều chỉnh khi làm phase 0: phần chữ tĩnh cũng làm thành khối GGStudio render bằng PHP (không dùng khối có sẵn như mục 5.1) để web giữ y như cũ; bù lại có **sửa chữ trực tiếp trên bản xem trước**. Lý do ở [quyết định thiết kế](../misc/quyet_dinh_thiet_ke.md).

## 9. Đoạn tóm tắt để báo cáo giảng viên
> Website dùng theme Woodmart với child theme tự viết theo kiểu **theme cổ điển**: giao diện là các mẫu trang (page template) bằng PHP, còn **dữ liệu** quản lý trong admin: loại nội dung Provider (62 bài, 9 trường), phân loại Dịch vụ và Game, 4 menu, 71 tùy chọn trong Tùy biến, Thư viện ảnh/video, và 20 Trang gắn mẫu trang. Vì giao diện nằm trong mẫu trang nên trình soạn thảo của Trang đang trống. Bước tiếp theo, nhóm chuyển từng phần giao diện thành **khối Gutenberg** của theme (khối động render bằng PHP, dùng lại code hiện có). Khi đó mở Trang trong admin sẽ thấy và sắp xếp được các phần, sửa chữ ngay tại chỗ, không cần cài page builder (Elementor) hay plugin nào thêm.

## 10. Tiến độ thực hiện
| Phase | Trạng thái | Ghi chú |
|---|---|---|
| 0. Nền tảng + Bảng xếp hạng | Xong 17/11 (commit `cf762ef`) | `inc/blocks.php`, `blocks/ranking/`, `assets/js/editor-blocks.js`, `assets/css/editor.css`, `tools/seed-page-blocks.php`. Trang Bảng xếp hạng = khối `tmdt/ranking` |
| 1. Trang chủ | Xong 17/11 (commit `1c8100c`) | 9 khối `blocks/home-*` (banner, 3 ô dịch vụ, Đang online, Nổi bật, Dịch vụ Editor, Cách hoạt động, Bảng xếp hạng tháng, Vì sao an toàn, Kêu gọi Provider). Cột game trái giữ trong `front-page.php`. Danh sách Provider tính chung ở `tmdt_home_lists()` để không lặp người dù đổi thứ tự khối. Mục "GGStudio: nội dung trang chủ" và 4 ô banner đã gỡ khỏi Tùy biến |
| 2. 3 trang thuê | Xong 17/11 (commit `d483d1c`) | 2 khối dùng chung, chọn dịch vụ trong khối: `blocks/rent-hero` (dòng nhỏ, tiêu đề, mô tả, các bước, phí kết nối Editor) và `blocks/rent-list` (số người, sắp xếp, ô phong cách, lưới thẻ, Xem thêm; bộ lọc vẫn qua đường dẫn). Cột game trái giữ trong `template-parts/list-page.php`. Các bước Coach/Editor đọc lại ở hồ sơ Provider và popup thanh toán qua `tmdt_rent_steps()`. Gỡ 21 ô chữ dải đầu khỏi Tùy biến |
| 3. Tin nhắn, Đăng nhập/Đăng ký, khu tài khoản | Xong 17/11 (commit `daab1d7`) | 16 khối: `account-head` (tiêu đề + mô tả, dùng chung 7 trang), `account-following` (có tab), `account-orders`, `account-history`, `account-topup` (form nạp, phương thức sửa được), `account-profile` (danh sách tỉnh/thành, ngôn ngữ, múi giờ, kênh thông báo sửa được), `account-apply` (5 bước, mô tả dịch vụ sửa được), 3 khối Ví, 4 khối Kênh Provider, `chat`, `auth` (chọn Đăng nhập/Đăng ký). Cột trái giữ trong `account-start.php` (`'head' => false`). 20/20 Trang có khối |
| 4. Dọn + tài liệu cho giảng viên | Xong 17/11 (chờ commit) | Gỡ ô `tmdt_partner_styles` không dùng và 4 giá trị mặc định banner không còn đọc; Tùy biến còn 16 ô dùng chung, có dòng mô tả trỏ sang khối. Viết [hướng dẫn cho giảng viên](../misc/huong_dan_sua_noi_dung_admin.md) (có đoạn tóm tắt báo cáo thay mục 9); viết lại `giao_dien_plan` mục 7; sửa ONBOARDING, LOCAL_RULE |
| 5. Review (Opus) | Xong 18/11 (chờ commit) | Escape đầu ra 28 khối, helper, `auth`/`chat`/`account-start`, sửa tại chỗ trong `editor-blocks.js`: đạt (không khối nào nhận URL từ thuộc tính; giá trị chọn có danh sách cho phép). Sửa 3 lỗi nhỏ: `tmdt_block_item()` chống ô danh sách bị sửa thành mảng (in "Array"), chặn chia 0 ở `account-dash-income`, Esc ở bản xem trước không làm mất icon. HTML ngoài web không đổi. Chi tiết: [log 18/11](../log/log_20261118.md) |

### Cách thêm một khối (cho phase sau)
1. Tạo `blocks/<tên>/block.json` (`"name": "tmdt/<tên>"`, `"category": "tmdt"`, `"apiVersion": 3`, `"editorScript": "tmdt-editor-blocks"`, `"render": "file:./render.php"`, thuộc tính kèm giá trị mặc định = chữ đang có).
2. `render.php`: chép HTML từ template cũ, đổi chữ cố định thành `$attributes[...]`, bọc ngoài cùng bằng `get_block_wrapper_attributes()`. Chữ nào muốn sửa trực tiếp thì thêm `tmdt_block_edit( 'tên' )` vào thẻ chỉ chứa chữ đó.
3. `fields.php`: trả mảng ô chỉnh (`text`, `textarea`, `number`, `select`, `toggle`, `media`, `items`). Không cần sửa JS.
   Hàm phụ: `tmdt_block_text()` (chữ, có giá trị dự phòng), `tmdt_block_items()` (danh sách mục), `tmdt_block_item()` (một mục đặt ngoài danh sách, vd lặp thẳng `$attributes['items']`), `tmdt_brand_text()` (`{thuong_hieu}`), `tmdt_block_edit_span()` (chữ sửa trực tiếp nằm chung thẻ với thứ khác), `tmdt_block_head()` (đầu khối trang chủ).
4. Thêm khối vào bố cục của Trang trong `tmdt_block_layouts()`; template của Trang gọi `tmdt_the_blocks( '<bố cục>' )`.
5. Chép chữ từ Tùy biến: thêm vào `$tmdt_from_customizer` trong `tools/seed-page-blocks.php`, chạy script; xong thì gỡ ô đó khỏi Tùy biến (phase 4).
6. Kiểm tra: `php -l`, `node --check`; mở Trang trong admin (bản xem trước, sửa trực tiếp, cột phải); ngoài web 1440/375 so với HTML cũ.

