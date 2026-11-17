# PROJECT CONTEXT — Bối cảnh Dự án

> ⚠️ File nằm trong danh sách ngoại lệ (G.2) — **luôn ghi đè/cập nhật trực tiếp**, không đính kèm ngày tháng.

**Cập nhật lần cuối:** 2026-11-17

---

## 1. Tổng quan Dự án
- **Tên dự án:** `tmdt`, thương hiệu tạm thời **GGStudio**: nền tảng thuê Game Partner, Coach và dịch vụ Editor.
- **Mục tiêu chính:** đồ án môn học. Triển khai ý tưởng trong [spec](./spec/nen_tang_thue_game_spec_20261111.md) thành website **WordPress** để **giảng viên xem xét**.
- **Đối tượng người dùng:** game thủ Việt Nam từ 18 tuổi (người thuê); Partner, Coach, Editor (người cung cấp dịch vụ); đội vận hành (admin).
- **Trạng thái hiện tại:** giao diện v2 (bố cục PlayDuo) đã đủ các trang; bộ màu "Đêm sao" + font Be Vietnam Pro áp ngày 15/11/2026. Ngày 16/11/2026 header, footer, cột game, thẻ Provider và trang chủ làm lại theo mẫu người dùng tự dựng (logo GGStudio, banner tối). Ngày 17/11/2026 **đã tinh chỉnh xong cả 18 trang** theo [lộ trình](./plan/tinh_chinh_giao_dien_plan_20261116.md), rà nhất quán toàn site và thêm popup thanh toán (Thuê / Đặt lịch / Kết nối). **Việc còn lại: plugin thanh toán nạp kim cương** (trang 19), xem [ghi chú bàn giao](./plan/plugin_thanh_toan_ban_giao_20261117.md). Admin: Provider, Game (nhóm Game PC / Game Mobile), Dịch vụ, 20 trang, 4 menu, mục GGStudio trong Tùy biến.

## 2. Tech Stack
| Tầng | Công nghệ | Phiên bản | Ghi chú |
|---|---|---|---|
| Nền tảng | WordPress | 6.9 | Chạy local bằng Laragon, site `http://tmdt.test` |
| Theme | Woodmart (cha) + **Woodmart Child** | 8.2.7 | Chỉ code trong child theme; không sửa theme cha |
| Giao diện | PHP template, CSS (biến OKLCH), JavaScript thuần | — | Font Be Vietnam Pro (Google Fonts) |
| Backend | PHP | 8.3.30 | Bản 8.3.36 trong Laragon chưa bật MySQL, không dùng để chạy script |
| Database | MySQL | — | DB `tmdt`, prefix `wp_` |
| Thanh toán | Plugin VNPay/PayOS | chưa cài | Làm **sau cùng**, cho luồng nạp kim cương |
| Quản lý mã nguồn | Git + GitHub (repo riêng tư) | — | Chỉ thư mục `woodmart-child` |

## 3. Kiến trúc Tổng quan
- **Mô hình:** child theme WordPress. Template chỉ lo phần hiển thị; **nội dung nằm trong admin** để giảng viên kiểm tra và sửa được.
- **Luồng chính:**
```mermaid
flowchart LR
    A[Admin: Trang (khối GGStudio), Menu, Provider, Game, Tùy biến] --> B[(MySQL)]
    B --> C[inc/data.php, inc/setup.php, inc/customizer.php]
    C --> D[Template: front-page, page-templates, single-tmdt_provider; khối blocks/*/render.php]
    D --> E[Trình duyệt]
```
- Chi tiết nội dung nào sửa ở đâu: mục 7 của [plan giao diện](./plan/giao_dien_plan_20261111.md).

## 4. Ràng buộc Kỹ thuật & Nghiệp vụ
- **Kỹ thuật:** chỉ code trong `wp-content/themes/woodmart-child/`. Không sửa lõi WordPress, theme cha, code plugin, `uploads/`. Không thêm nút hay trang cài đặt lạ vào admin. Chi tiết trong `CLAUDE.md` ở gốc site và [LOCAL_RULE.md](./LOCAL_RULE.md).
- **Phạm vi đồ án:** trang công khai làm đủ giao diện; các màn nghiệp vụ (chat, ví, nạp kim cương, dashboard Provider) chỉ cần giao diện với dữ liệu mẫu. Ngoài plugin thanh toán, không cài plugin chức năng nào khác.
- **Nghiệp vụ:** thanh toán bằng kim cương; Partner/Coach thuê theo giờ, nhắn tin chốt trước rồi bấm Thuê / Đặt lịch trên web để trả qua **popup** (không trả trong chat); Partner thuê tự do (không chọn game), Coach chọn game + hình thức (có chơi cùng kiểu tryhard); Editor không có nút chat ở ngoài, trả phí kết nối cố định thì mở chat 1 giờ; chỉ người từ 18 tuổi. Các quyết định lệch spec ghi ở [quyết định thiết kế](./misc/quyet_dinh_thiet_ke.md). Xem [spec](./spec/nen_tang_thue_game_spec_20261111.md).
- **Bản quyền:** 6 ảnh minh họa Provider là tranh nhân vật game thương mại, chỉ dùng cho đồ án chạy local.

## 5. Quy ước Đặt tên & Cấu trúc Thư mục
```
tmdt/                              # Gốc site WordPress
├── CLAUDE.md                      # Quy tắc làm việc cho AI
└── wp-content/themes/woodmart-child/   # Toàn bộ code + tài liệu (git repo riêng, GitHub TranCongAnh-01A/tmdt)
    ├── docs/              # Tài liệu (cấu trúc theo MCP agents-mcp-server)
    ├── front-page.php, header-tmdt.php, footer-tmdt.php, single-tmdt_provider.php
    ├── inc/               # setup, customizer, post-types, data, template-helpers, enqueue, blocks (khối Gutenberg)
    ├── blocks/            # Khối GGStudio: mỗi khối block.json + render.php + fields.php
    ├── page-templates/    # 18 template trang (template-*.php)
    ├── template-parts/    # card-provider, list-page, chat, checkout (popup thanh toán), account-start/end, account-ledger, auth...
    ├── assets/css/main.css, assets/js/main.js   # Dùng chung; biến thiết kế ở :root
    ├── assets/css|js/pages/  # Riêng theo nhóm: messages, auth, account, content, checkout, profile
    └── tools/             # Script dòng lệnh tạo dữ liệu mẫu (thứ tự chạy: tmdt_setup.md)
```
- Hàm, hook, class, handle tự viết có tiền tố `tmdt_`; class CSS có tiền tố `tmdt-`; text domain `woodmart-child`.

## 6. Danh sách Module/Tính năng Chính
| Module | Mô tả | Trạng thái |
|---|---|---|
| Hệ thống thiết kế | Màu (biến trong `:root`), font Be Vietnam Pro, nút, thẻ, header icon + menu avatar, footer tối | Xong (v2) |
| Trang chủ | Cột game trái, banner, dòng "vừa thuê", hàng Đang online, khối Nổi bật / Mới tham gia / Được thuê nhiều | Xong (v2) |
| Danh sách Partner / Coach / Editor | Partner lưới rộng, không lọc game; Coach và Editor có cột game trái; Editor lọc phong cách (ô phong cách, thẻ portfolio) | Xong (v2) |
| Hồ sơ Provider | Dải đầu theo màu dịch vụ, khung đặt đơn dính, Coach: rank + hình thức + minh chứng; Editor: portfolio 5 mục + Xem tất cả; đánh giá; hộp chat trượt | Xong (tinh chỉnh 17/11) |
| Popup thanh toán | `<dialog>` dùng chung cho Thuê / Đặt lịch / Kết nối; Editor mở khóa chat sau khi trả phí | Xong (minh họa, không trừ kim cương thật) |
| Trang nội dung | Điều khoản, chính sách, hỗ trợ, quy tắc cộng đồng | Xong (v2) |
| Nội dung trong admin | Provider, Game, Dịch vụ, Menu, Tùy biến | Xong |
| Giao diện dạng khối trong admin | Mỗi phần giao diện là một khối GGStudio trong trình soạn thảo Trang (xem trước thật, sửa chữ trực tiếp, sắp xếp, thêm/bớt); [phân tích + tiến độ](./plan/dua_giao_dien_vao_admin_analysis_20261117.md) | Xong phase 0–4: 20/20 Trang có khối (28 khối GGStudio), [hướng dẫn cho giảng viên](./misc/huong_dan_sua_noi_dung_admin.md); còn phase 5 (Opus review) |
| Bảng xếp hạng, Nạp kim cương, Ví, Lịch sử ví, Tin nhắn, Lịch sử đặt đơn, Theo dõi, Thông tin cá nhân, Đăng nhập/Đăng ký, Trở thành Provider, Tổng quan (Kênh Provider) | Giao diện với dữ liệu minh họa | Xong (v2); khu tài khoản (trang 10–17) tinh chỉnh 17/11 |
| Plugin thanh toán | VNPay/PayOS cho nạp kim cương | Chưa làm (làm sau cùng, Opus review); [bàn giao](./plan/plugin_thanh_toan_ban_giao_20261117.md) |

## 7. Liên kết Liên quan
- Xem thêm tại [Bản đồ tài liệu](./INDEX.md)
- Rule cục bộ: [./LOCAL_RULE.md](./LOCAL_RULE.md); rule con: [local_instructions/rules/woodmart_child_rule.md](./local_instructions/rules/woodmart_child_rule.md)
- Brief: [brief/project_brief.md](./brief/project_brief.md); quyết định thiết kế: [misc/quyet_dinh_thiet_ke.md](./misc/quyet_dinh_thiet_ke.md)
- Cài đặt và chạy: [./tmdt_setup.md](./tmdt_setup.md)
