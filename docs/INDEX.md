# INDEX — Bản đồ Tài liệu Dự án

> File này là **mục lục trung tâm**, giúp AI (và người mới) nắm nhanh toàn bộ cấu trúc tài liệu của dự án.
> ⚠️ File nằm trong danh sách ngoại lệ (G.2) — **luôn ghi đè/cập nhật trực tiếp**, không đính kèm ngày tháng.

**Cập nhật lần cuối:** 2026-11-19

---

## 1. Tài liệu Cốt lõi (luôn phải đọc khi bootstrap)
| File | Mô tả | Link |
|---|---|---|
| Bối cảnh dự án | Mục tiêu, tech stack, kiến trúc, ràng buộc, tiến độ module | [./PROJECT_CONTEXT.md](./PROJECT_CONTEXT.md) |
| Rule cục bộ | Rule riêng, ưu tiên cao nhất (bản đầy đủ: `CLAUDE.md` ở gốc site) | [./LOCAL_RULE.md](./LOCAL_RULE.md) |
| Quy tắc làm việc | Quản lý `docs/` (tên file, link, mẫu, đồng bộ INDEX + PROJECT_CONTEXT) và làm việc theo phiên | [./WORKING_RULES.md](./WORKING_RULES.md) |
| Onboarding | Tài liệu cho thành viên mới | [./ONBOARDING.md](./ONBOARDING.md) |
| Cài đặt & chạy | Laragon, tạo dữ liệu mẫu, git, debug, công cụ thiết kế | [./tmdt_setup.md](./tmdt_setup.md) |
| Hướng dẫn bộ docs | Ý nghĩa từng file/thư mục, quy ước đặt tên | [./INTRO.md](./INTRO.md) |
| Brief dự án | Thông tin dự án theo từng giai đoạn (ý tưởng → kiểm thử) | [./brief/project_brief.md](./brief/project_brief.md) |
| Quy trình làm việc với AI | Cách phối hợp với AI, công cụ, cách kiểm tra | [./brief/ai_role_workflow.md](./brief/ai_role_workflow.md) |
| Hướng dẫn sửa nội dung trong admin | Cho giảng viên: sửa gì ở đâu, cách dùng khối GGStudio, khôi phục, trang nào có khối nào | [./misc/huong_dan_sua_noi_dung_admin.md](./misc/huong_dan_sua_noi_dung_admin.md) |
| Triển khai host + SePay | Nạp kim cương qua WooCommerce: việc trước khi upload, cấu hình SePay, cách thử, webhook không về | [./misc/trien_khai_host_sepay.md](./misc/trien_khai_host_sepay.md) |
| Quyết định thiết kế | Bảng các quyết định đã chốt kèm lý do, việc còn để ngỏ | [./misc/quyet_dinh_thiet_ke.md](./misc/quyet_dinh_thiet_ke.md) |

## 2. Rule Con theo Module (docs/local_instructions/rules/)
| File | Phạm vi áp dụng | Link |
|---|---|---|
| `woodmart_child_rule.md` | Toàn bộ child theme `woodmart-child`: cấu trúc file, cách thêm màn hình, những thứ cấm | [./local_instructions/rules/woodmart_child_rule.md](./local_instructions/rules/woodmart_child_rule.md) |

## 3. Tài liệu có ngày (không ghi đè)
| File | Ngày tạo | Ghi chú | Link |
|---|---|---|---|
| `spec/nen_tang_thue_game_spec_20261111.md` | 2026-11-11 | Spec ý tưởng sản phẩm, bản 0.4 (triển khai trên WordPress cho đồ án) | [./spec/nen_tang_thue_game_spec_20261111.md](./spec/nen_tang_thue_game_spec_20261111.md) |
| `plan/giao_dien_plan_20261111.md` | 2026-11-11 | Hệ thống thiết kế, danh sách 30 màn hình, thứ tự làm, tiến độ, nội dung nào sửa ở đâu trong admin | [./plan/giao_dien_plan_20261111.md](./plan/giao_dien_plan_20261111.md) |
| `plan/tinh_chinh_giao_dien_plan_20261116.md` | 2026-11-16 | Lộ trình tinh chỉnh / tạo giao diện chia theo trang (20 mục): file, model, cách kiểm tra, tiến độ, câu mở đầu | [./plan/tinh_chinh_giao_dien_plan_20261116.md](./plan/tinh_chinh_giao_dien_plan_20261116.md) |
| `plan/plugin_thanh_toan_ban_giao_20261117.md` | 2026-11-17 | Bàn giao cho phiên plugin thanh toán nạp kim cương: form đã giữ sẵn, luồng cần làm, ngoài phạm vi, dọn dẹp | [./plan/plugin_thanh_toan_ban_giao_20261117.md](./plan/plugin_thanh_toan_ban_giao_20261117.md) |
| `audit/giao_dien_audit_20261117.md` | 2026-11-17 | Kiểm tra toàn bộ giao diện trước khi đưa nội dung vào admin: kết quả, đã sửa (tìm kiếm, 404), việc cần quyết, nội dung còn trong code | [./audit/giao_dien_audit_20261117.md](./audit/giao_dien_audit_20261117.md) |
| `plan/dua_giao_dien_vao_admin_analysis_20261117.md` | 2026-11-17 | Phân tích vì sao Trang trong admin trống, hiện trạng quản lý, so sánh 5 hướng, đề xuất khối Gutenberg GGStudio, lộ trình, câu trả lời của người dùng, **tiến độ từng phase (mục 10)** và cách thêm một khối, đoạn báo cáo giảng viên | [./plan/dua_giao_dien_vao_admin_analysis_20261117.md](./plan/dua_giao_dien_vao_admin_analysis_20261117.md) |
| `plan/doi_ten_player_impl_20261119.md` | 2026-11-19 | Kế hoạch đổi tên hiển thị dịch vụ Partner thành Player, chuyển hướng 301 `/thue-partner/` | [./plan/doi_ten_player_impl_20261119.md](./plan/doi_ten_player_impl_20261119.md) |
| `plan/bao_cao_ppt_ban_giao_20261119.md` | 2026-11-19 | Bàn giao làm báo cáo PPT: đầu vào, câu trả lời của người dùng, mô hình doanh thu đã chốt | [./plan/bao_cao_ppt_ban_giao_20261119.md](./plan/bao_cao_ppt_ban_giao_20261119.md) |
| `misc/bao_cao_tmdt_20261119.md` | 2026-11-19 | **Nội dung báo cáo** 5 chương (8 thành phần mô hình kinh doanh, 5 mô hình doanh thu, dòng tiền, đối thủ có nguồn), đáp án ngắn **27 câu vấn đáp**, dàn ý 29 slide (Phụ lục C) | [./misc/bao_cao_tmdt_20261119.md](./misc/bao_cao_tmdt_20261119.md) |
| `plan/bao_cao_ppt_impl_20261119.md` | 2026-11-19 | Kế hoạch dựng PPT bằng skill ppt-master: chụp 7 ảnh website, 2 bước duyệt, kiểm tra; file PPT ra ở `C:\laragon\www\tmdt\_bao_cao\` | [./plan/bao_cao_ppt_impl_20261119.md](./plan/bao_cao_ppt_impl_20261119.md) |
| `misc/so_tay_thuyet_trinh_ggstudio_20261119.md` | 2026-11-19 | **Sổ tay thuyết trình** cho thành viên chưa mở website: từ điển thuật ngữ, 3 dịch vụ, hành trình từng vai, dòng tiền, tham quan 20 trang, sửa trong admin, cách mở web, đã làm/chưa làm, bảng 29 slide, kịch bản demo 5 phút, câu hỏi kỹ thuật | [./misc/so_tay_thuyet_trinh_ggstudio_20261119.md](./misc/so_tay_thuyet_trinh_ggstudio_20261119.md) |
| `log/log_20261111.md` | 2026-11-11 | Khảo sát, CLAUDE.md, khung theme, spec 0.4, giao diện bản tối rồi bản sáng, gắn ảnh | [./log/log_20261111.md](./log/log_20261111.md) |
| `log/log_20261112.md` | 2026-11-12 | Nối giao diện với admin, sắp xếp docs, bỏ lọc game ở Partner, làm đủ các trang còn thiếu | [./log/log_20261112.md](./log/log_20261112.md) |
| `log/log_20261115.md` | 2026-11-15 | Áp bộ màu "Đêm sao" và font Be Vietnam Pro | [./log/log_20261115.md](./log/log_20261115.md) |
| `log/log_20261116.md` | 2026-11-16 | Lập lộ trình theo trang; nạp ảnh nhân vật, icon game; đổi tên GGStudio; làm lại header, footer, thẻ, trang chủ theo mẫu người dùng | [./log/log_20261116.md](./log/log_20261116.md) |
| `log/log_20261117.md` | 2026-11-17 | Tinh chỉnh trang Thuê Coach: dải đầu trang, thẻ ngang, tab mobile; trang chữ: mục lục, hỏi đáp, nội dung mới; khu tài khoản (trang 10–17); rà nhất quán toàn site, popup thanh toán, Partner thuê tự do, chỉnh xếp hạng/chat/hồ sơ Editor; kiểm tra toàn bộ giao diện; khối Gutenberg phase 0–4 | [./log/log_20261117.md](./log/log_20261117.md) |
| `log/log_20261118.md` | 2026-11-18 | Khối Gutenberg phase 5: review bảo mật 28 khối, helper, template-part, sửa tại chỗ; sửa 3 lỗi nhỏ, HTML ngoài web không đổi | [./log/log_20261118.md](./log/log_20261118.md) |
| `plan/dang_ky_provider_impl_20261120.md` | 2026-11-20 | Kế hoạch triển khai đăng ký làm Provider và duyệt đơn trong admin (3 phần Player/Coach/Editor, KYC, ký hợp đồng) | [./plan/dang_ky_provider_impl_20261120.md](./plan/dang_ky_provider_impl_20261120.md) |
| `plan/sua_ho_so_provider_impl_20261120.md` | 2026-11-20 | Kế hoạch triển khai Provider tự sửa hồ sơ sau khi ký hợp đồng (trang Hồ sơ Provider, thêm sản phẩm Editor, minh chứng rank Coach, hiển thị hồ sơ công khai; giữ nguyên 62 hồ sơ mẫu) | [./plan/sua_ho_so_provider_impl_20261120.md](./plan/sua_ho_so_provider_impl_20261120.md) |
| `log/log_20261120.md` | 2026-11-20 | Đăng nhập, đăng ký thật, trạng thái khách; đăng ký Provider và duyệt admin | [./log/log_20261120.md](./log/log_20261120.md) |
| `review/review_dang_ky_provider_20261120.md` | 2026-11-20 | Review bảo mật đăng ký Provider + duyệt admin (Opus): tải ảnh KYC, chặn thư mục, quyền ký/duyệt, nonce, XSS; sửa lỗi ký hợp đồng xuất bản lại hồ sơ admin đã thu hồi; xoá KYC khi xoá đơn/tài khoản; `TMDT_KYC_DIR` cho host Nginx | [./review/review_dang_ky_provider_20261120.md](./review/review_dang_ky_provider_20261120.md) |
| `review/review_sua_ho_so_provider_20261120.md` | 2026-11-20 | Review bảo mật Provider tự sửa hồ sơ + tải video/ảnh (Opus): kiểm tra kiểu file thật, giới hạn số lượng/dung lượng, IDOR attachment/bài, thu hồi, nonce, XSS; không có lỗi cao/trung bình, hồ sơ mẫu không đổi; 7 gợi ý mức thấp | [./review/review_sua_ho_so_provider_20261120.md](./review/review_sua_ho_so_provider_20261120.md) |
| `review/review_dang_nhap_20261120.md` | 2026-11-20 | Review bảo mật đăng nhập/đăng ký (Opus): nonce, redirect, vai trò, khoá sai mật khẩu; sửa lỗi khoá bị bỏ qua qua `wp-login.php`/XML-RPC; 8 gợi ý mức thấp | [./review/review_dang_nhap_20261120.md](./review/review_dang_nhap_20261120.md) |
| `review/review_vi_nap_20261120.md` | 2026-11-20 | Review ví kim cương, nạp qua WooCommerce (SePay), phí đăng ký Provider (Opus): cộng đúng 1 lần dù webhook lặp/song song, trừ phí nguyên tử không âm, hoàn 1 lần; sửa link Quên mật khẩu bị Woo chiếm, UPDATE số dư LIMIT 1, tự tạo lại bảng sổ cái; bổ sung tài liệu host (header Authorization, kết nối SePay trên host, thiếu/thừa tiền) | [./review/review_vi_nap_20261120.md](./review/review_vi_nap_20261120.md) |
| `log/log_20261119.md` | 2026-11-19 | Đổi tên dịch vụ Partner thành Player trên code và database, chuyển hướng 301 `/thue-partner/` | [./log/log_20261119.md](./log/log_20261119.md) |

## 4. Cấu trúc Thư mục Tổng quan
`docs/` nằm trong repo git, tại `wp-content/themes/woodmart-child/docs/`. Các file `TEMPLATE_*` là mẫu trống để tạo tài liệu mới, giữ nguyên, không điền.
```
docs/
├── audit/                  # Báo cáo kiểm toán (Trigger: #audit)
│   ├── TEMPLATE_audit_YYYYMMDD.md
│   └── giao_dien_audit_20261117.md
├── brief/                  # Brief dự án, quy trình làm việc với AI
│   ├── project_brief.md
│   └── ai_role_workflow.md
├── explain/                # Giải thích logic code (Trigger: #explain)
│   └── TEMPLATE_explain.md
├── local_instructions/     # Tùy biến hành vi AI (agent, scripts, skills, workflows: file mẫu, chưa dùng)
│   ├── agent/
│   ├── rules/woodmart_child_rule.md
│   ├── scripts/
│   ├── skills/
│   └── workflows/
├── log/                    # Nhật ký hằng ngày (Trigger: #log)
│   ├── TEMPLATE_log_YYYYMMDD.md
│   ├── log_20261111.md
│   ├── log_20261112.md
│   ├── log_20261115.md
│   ├── log_20261116.md
│   └── log_20261117.md
├── misc/                   # Tài liệu khác
│   ├── TEMPLATE_file.md
│   ├── quyet_dinh_thiet_ke.md
│   └── so_tay_thuyet_trinh_ggstudio_20261119.md
├── plan/                   # Kế hoạch (Trigger: #plan)
│   ├── TEMPLATE_analysis.md
│   ├── TEMPLATE_plan.md
│   ├── dua_giao_dien_vao_admin_analysis_20261117.md
│   ├── giao_dien_plan_20261111.md
│   ├── plugin_thanh_toan_ban_giao_20261117.md
│   └── tinh_chinh_giao_dien_plan_20261116.md
├── review/                 # Báo cáo code review (Trigger: #review)
│   └── TEMPLATE_review.md
├── spec/                   # Đặc tả yêu cầu (Trigger: #spec)
│   ├── TEMPLATE_spec.md
│   └── nen_tang_thue_game_spec_20261111.md
├── INDEX.md                # [CORE] Mục lục này
├── INTRO.md                # Hướng dẫn dùng bộ docs
├── LOCAL_RULE.md           # [CORE] Quy tắc riêng của dự án
├── ONBOARDING.md           # [CORE] Cẩm nang cho thành viên mới
├── PROJECT_CONTEXT.md      # [CORE] Bối cảnh, tech stack, tiến độ (Trigger: #sync)
├── TEMPLATE_setup.md       # Mẫu hướng dẫn cài đặt
├── WORKING_RULES.md        # [CORE] Quy tắc làm việc người dùng & Claude
└── tmdt_setup.md           # Cài đặt và chạy dự án
```

## 5. Ghi chú
- Mỗi khi tạo file tài liệu mới có đính kèm ngày tháng, **bắt buộc** thêm dòng liên kết vào mục 3 ở trên.
- Nếu phát hiện mục lục này lỗi thời, hãy chạy `#sync` để cập nhật lại.
