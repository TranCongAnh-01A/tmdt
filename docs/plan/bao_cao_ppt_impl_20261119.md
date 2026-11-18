# 🛠️ KẾ HOẠCH TRIỂN KHAI: Dựng báo cáo PPT bằng ppt-master

> **Ngày:** 2026-11-19 · **Phiên chính:** Opus 5.5 · **Triển khai bằng:** phiên phụ, Sonnet, effort medium
> **Nhánh git:** không commit (chỉ commit khi người dùng yêu cầu) · **Bật:** skill `ppt-master` (đã bật cho `C:\laragon\www\tmdt`, bản 6.9.0 từ github.com/hugohe3/ppt-master; thư viện Python đã có sẵn)
> Người triển khai làm đúng file này. Chỗ nào không làm được hoặc phải làm khác: ghi vào báo cáo, không tự đổi hướng.

## 1. Mục tiêu
- **Xong khi:**
  - Có file `C:\laragon\www\tmdt\_bao_cao\GGStudio_bao_cao_TMDT_20261119.pptx`, **tiếng Việt**, đúng dàn ý **Phụ lục C** của [nội dung báo cáo](../misc/bao_cao_tmdt_20261119.md) (29 slide, được ±2 nhưng tổng 20–30), mở được bằng PowerPoint, chữ sửa được (không phải ảnh dán).
  - Mỗi slide có **ghi chú người nói** tiếng Việt (1,5–2 phút), lấy ý từ các chương của báo cáo.
  - Có 7 ảnh chụp website trong `_bao_cao/anh/`, được dùng ở slide 20, 23, 24, 25.
  - Phần **dự kiến** (cổng VNPay/PayOS, ví thật, chat thật, quảng cáo, VIP) luôn gắn nhãn "Dự kiến", không trình bày như đã làm.
  - Bước kiểm tra cuối của ppt-master (`svg_quality_checker --stage final`) 0 lỗi; xuất PPTX báo `passed` hoặc `passed-with-warnings`.
- **Không làm:**
  - Không sửa code theme, database, nội dung WordPress. Chụp ảnh admin chỉ **xem**, không bấm Lưu/Cập nhật.
  - Không đổi số liệu, không thêm số liệu thị trường/đối thủ mới không có nguồn. Nội dung lấy từ `bao_cao_tmdt_20261119.md`.
  - Không tạo ảnh bằng AI, không tìm ảnh trên mạng (ppt-master: nguồn ảnh chỉ `user`).
  - Không lồng tiếng, không xuất video, không hiệu ứng động riêng từng đối tượng (chuyển slide `fade` hoặc không).

## 2. Quyết định đã chốt
- **Nguồn nội dung duy nhất:** `wp-content/themes/woodmart-child/docs/misc/bao_cao_tmdt_20261119.md`. Phụ lục C là danh sách slide bắt buộc; Phụ lục B (27 câu vấn đáp) **không** thành slide.
- **Tên dịch vụ:** "Player" (không dùng "Partner"). Tên thương hiệu GGStudio.
- **Nhóm:** Trần Công Anh, Phạm Chí Bình, Nguyễn Thịnh Khang, Hà Tấn Minh, Nguyễn Minh Thái Bảo. **Không** ghi vai trò từng người.
- **Khổ:** `ppt169` (16:9, 1280×720). Mật độ chữ vừa phải để trình chiếu (cỡ chữ thân ≥ 20).
- **Nhận diện:** theo website: màu chính `#6063ed`, đậm `#353691` / `#24246a`, nền nhạt `#f9faff` / `#eff2ff`, chữ tiêu đề `#16182d`, nhấn `#22d3ee`; màu dịch vụ: Player `#6063ed`, Coach `#0891b2`, Editor `#9333ea`. Nhãn "Đã làm" màu xanh lá, "Dự kiến" màu cam/xám. Logo: `wp-content/themes/woodmart-child/assets/images/brand/logo-gg.png`.
- **Font:** **Segoe UI** (có sẵn trên Windows, đủ dấu tiếng Việt). Không dùng Be Vietnam Pro vì máy chiếu ở lớp có thể không cài.
- **ppt-master:** route **Generate PPTX — Default** (`workflows/generate-pptx.md`), **free design** (không dùng template), `generation_mode: continuous`, Speaker Notes **bật**, Custom Animations **tắt**, Narration **tắt**, `refine_spec` tắt trừ khi người dùng muốn.
- **Hai bước duyệt của ppt-master** (Stage 1, Stage 2) là của **người dùng**: trình bày rồi chờ người dùng trả lời trong phiên này, không tự xác nhận thay. Dùng nhánh chat nếu Confirm UI không tiện.
- **Thư mục làm việc** (ngoài git, cạnh `_backup/`): `C:\laragon\www\tmdt\_bao_cao\` (dự án ppt-master `bao_cao_ggstudio`, ảnh `anh/`, script `tools/`).

## 3. File được tạo / sửa
| File | Việc | Ghi chú |
|---|---|---|
| `C:\laragon\www\tmdt\_bao_cao\tools\chup_anh.py` | tạo | Script chụp ảnh (bước 1) |
| `C:\laragon\www\tmdt\_bao_cao\anh\*.png` | tạo | 7 ảnh chụp |
| `C:\laragon\www\tmdt\_bao_cao\bao_cao_ggstudio\` | tạo | Dự án ppt-master (`project_manager.py init ... --dir C:/laragon/www/tmdt/_bao_cao`) |
| `C:\laragon\www\tmdt\_bao_cao\GGStudio_bao_cao_TMDT_20261119.pptx` | tạo | Bản chép từ `exports/` của dự án |
| `wp-content/themes/woodmart-child/docs/log/log_20261119.md` | sửa | Thêm mục "Dựng báo cáo PPT" (3–5 dòng) |
| `wp-content/themes/woodmart-child/docs/plan/bao_cao_ppt_impl_20261119.md` | sửa | Chỉ tích ô [x] ở mục 4, 5 |

> Chỉ sửa các file trong bảng. Cần sửa file khác: nhắn phiên chính trước.

## 4. Các bước
1. [x] **Chụp ảnh website** (site `http://tmdt.test` đang chạy bằng Laragon). Công cụ: Chrome headless (`C:/Program Files/Google/Chrome/Application/chrome.exe --headless=new --remote-debugging-port=<cổng> --user-data-dir=<thư mục tạm>`) điều khiển qua CDP bằng Python + thư viện `websockets` (đã cài; `playwright`, `selenium` không có). Viewport 1440×900, `deviceScaleFactor` 1, chờ trang tải xong + 1 giây, chụp vùng nhìn thấy (không chụp cả trang dài). Lưu PNG vào `_bao_cao/anh/`:
   | File | Trang | Ghi chú |
   |---|---|---|
   | `01_trang_chu.png` | `http://tmdt.test/` | |
   | `02_thue_player.png` | `http://tmdt.test/thue-player/` | |
   | `03_ho_so_coach.png` | `http://tmdt.test/provider/coach-minh-thu/` | |
   | `04_popup_thanh_toan.png` | cùng trang hồ sơ Coach | Bấm nút đầu tiên có thuộc tính `data-checkout` (nút Đặt lịch) → chờ `<dialog data-checkout-dialog>` mở → chụp |
   | `05_nap_kim_cuong.png` | `http://tmdt.test/nap-kim-cuong/` | |
   | `06_admin_khoi.png` | wp-admin: sửa Trang "Trang chủ" (slug `trang-chu`, `post.php?post=<ID>&action=edit`) | Đóng hộp "Chào mừng" của trình soạn thảo nếu có. **Không lưu** |
   | `07_admin_provider.png` | `http://tmdt.test/wp-admin/edit.php?post_type=tmdt_provider` | |
   - Đăng nhập wp-admin: dùng tài khoản **thử nghiệm** trong `C:\laragon\www\tmdt\test-admin.local.txt` (site local `.test`). **Không in, không chép giá trị đăng nhập** vào log, báo cáo, file nào khác. Đăng nhập qua form `wp-login.php` trong Chrome headless.
   - Ảnh nào không chụp được: ghi lý do vào báo cáo, dựng slide với ảnh còn lại (không dùng ảnh giả).
2. [x] **Nạp skill:** đọc `C:\laragon\www\tmdt\.claude\skills\ppt-master\SKILL.md`, đặt `SKILL_DIR` = thư mục đó, chạy `python "${SKILL_DIR}/scripts/attribution_guard.py"` (Windows: dùng `python`, không phải `python3`), đọc `workflows/routing.md` → chọn **Generate PPTX Default** → đọc `workflows/generate-pptx.md` và làm đúng Step 1–7 của nó.
3. [x] **Step 1–2 (nguồn + dự án):** nguồn là file Markdown `bao_cao_tmdt_20261119.md` (đọc trực tiếp). `project_manager.py init bao_cao_ggstudio --dir C:/laragon/www/tmdt/_bao_cao --format ppt169`, rồi `import-sources` file Markdown đó. Chép 7 ảnh + `logo-gg.png` vào `<project>/images/`, chạy `analyze_images.py`.
4. [x] **Step 3–4 (Strategist + 2 bước duyệt):** Stage 1: trình bày hợp đồng truyền đạt (khán giả: giảng viên chấm đồ án; mục đích: bảo vệ đồ án 45–60 phút; 29 slide; 16:9; free design) → **chờ người dùng duyệt**. Stage 2: phương án cả bộ (màu, font Segoe UI, bố cục, nguồn ảnh `user`, ghi chú người nói bật) theo mục 2 → **chờ người dùng duyệt**. Viết `design_spec.md` (§IX đúng 29 slide theo Phụ lục C), `spec_lock.md`, `project_manager.py validate`.
5. [x] **Step 6 (vẽ slide):** theo `executor-base.md`; kiểm tra sớm sau P05, kiểm tra cuối sau slide cuối (0 lỗi). Ghi chú người nói vào `notes/total.md`. Nhãn "Đã làm" / "Dự kiến" đúng mục 1. Chân slide 10, 11 ghi nguồn + "xem 19/11/2026".
6. [x] **Step 7 (xuất):** `total_md_split.py` → `finalize_svg.py` → `svg_to_pptx.py <project>` (có ghi chú). Chép file `exports/*.pptx` mới nhất thành `C:\laragon\www\tmdt\_bao_cao\GGStudio_bao_cao_TMDT_20261119.pptx`.
7. [x] Ghi nhật ký vào `docs/log/log_20261119.md` (mục "Dựng báo cáo PPT": đường dẫn file, số slide, ảnh dùng, cảnh báo còn lại).

## 5. Kiểm tra trước khi báo xong
- [x] `svg_quality_checker.py <project> --canonical-authoring --stage final --json`: 0 lỗi.
- [x] `svg_to_pptx.py` in `[POSTFLIGHT]` `passed` / `passed-with-warnings`; ghi lại các cảnh báo đáng kể.
- [x] Python (`python-pptx`) mở file PPTX cuối: đếm số slide (20–30, khớp §IX), mỗi slide có ghi chú, không còn chữ "Partner", có đủ tên 5 thành viên ở slide 1, slide 8 có đủ 5 mô hình doanh thu, slide 6 có đủ 8 thành phần.
- [x] Xem `svg_final/` (hoặc xuất ảnh xem trước) slide 1, 9, 11, 19, 24: chữ không tràn khung, tiếng Việt đủ dấu, ảnh không méo.

## 6. Báo cáo (dòng đầu đúng mẫu)
`XONG: Dựng PPT báo cáo TMĐT | File: _bao_cao/GGStudio_bao_cao_TMDT_20261119.pptx, _bao_cao/anh/*.png, docs/log/log_20261119.md | Kiểm tra: <checker / postflight / python-pptx: kết quả> | Khác kế hoạch: <không / gì> | Còn lại: <không / gì>`

Khi xong: tắt skill nếu người dùng đồng ý (`powershell -NoProfile -ExecutionPolicy Bypass -File C:/Users/caube/.claude/kho.ps1 off ppt-master -Project C:/laragon/www/tmdt`), dừng Chrome headless và máy chủ xem trước của ppt-master (`svg_editor/server.py`, `confirm_ui/server.py --shutdown`).
