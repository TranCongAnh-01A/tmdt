# Bàn giao: báo cáo thuyết trình (PPT) môn Xây dựng & Triển khai Ứng dụng TMĐT

**Ngày:** 2026-11-19 · **Trạng thái:** chưa bắt đầu, làm **sau** khi đổi tên Partner → Player xong ([kế hoạch đổi tên](./doi_ten_player_impl_20261119.md)).

## 1. Đầu vào
- Yêu cầu của giảng viên: `C:\Users\caube\Downloads\Bo_yeu_cau_bao_cao_TMDT_va_van_dap.md`. Gồm 12 mục báo cáo, 27 câu hỏi vấn đáp, đề cương 5 chương. **Bắt buộc theo slide:** 8 thành phần mô hình kinh doanh và 5 mô hình doanh thu.
- Nguồn nội dung dự án:
  - [spec](../spec/nen_tang_thue_game_spec_20261111.md), [PROJECT_CONTEXT](../PROJECT_CONTEXT.md), [quyết định thiết kế](../misc/quyet_dinh_thiet_ke.md).
  - Nhật ký `docs/log/`, [kiểm tra giao diện](../audit/giao_dien_audit_20261117.md), [phân tích đưa giao diện vào admin](./dua_giao_dien_vao_admin_analysis_20261117.md), [bàn giao plugin thanh toán](./plugin_thanh_toan_ban_giao_20261117.md).

## 2. Người dùng đã trả lời
| Câu hỏi | Trả lời |
|---|---|
| Nhóm | 5 người: **Trần Công Anh, Phạm Chí Bình, Nguyễn Thịnh Khang, Hà Tấn Minh, Nguyễn Minh Thái Bảo**. **Không** cần ghi vai trò từng người |
| Đối thủ | Thuê Player: đối thủ lớn nhất là **PlayerDuo**. Coach và Editor: thị trường Việt Nam hạn chế, chưa có website nổi bật cho 2 mảng này (đây là điểm khác biệt). Số liệu đối thủ phải có nguồn và ngày xem; không bịa số |
| Thời lượng | 45 phút đến 1 tiếng, **20–30 slide** |
| Ảnh minh họa | **Vài ảnh tiêu biểu** của website (không chụp hết) |
| Mô hình doanh thu | Giữ như hiện nay, không đổi (mục 3) |
| Tên dịch vụ | Dùng **"Player"** thay cho "Partner" trong cả báo cáo |

## 3. Mô hình doanh thu đã chốt
- **Chính: phí giao dịch.**
  - Chênh lệch tỷ giá kim cương: nạp khoảng 260–286đ/kim cương theo gói (Tùy biến → bảng gói nạp); rút 230đ/kim cương (`tmdt_payout_rate`).
  - Phí kết nối Editor: **300 kim cương** mỗi lần (đổi từ 15 ngày 19/11) (mở chat 1 giờ), thuộc về nền tảng.
- **Phụ:** phí đăng ký Provider (Tùy biến: `tmdt_fee_partner`, `tmdt_fee_coach`, `tmdt_fee_editor`).
- Player và Coach nhận đủ kim cương, nền tảng không lấy hoa hồng trên giờ thuê.
- **Hướng mở rộng (chưa làm, ghi là dự kiến):** quảng cáo (vị trí nổi bật cho Provider), gói VIP định kỳ.
- Người dùng (người thuê) là người trả tiền chính; Provider trả phí đăng ký.

## 4. Sản phẩm cần làm
1. File `.pptx` 20–30 slide, tiếng Việt, theo đề cương 5 chương của file yêu cầu: tổng quan → 8 thành phần mô hình kinh doanh → hoạt động TMĐT (dòng tiền khách hàng / nền tảng / Provider) → thiết kế và triển khai (WordPress, Woodmart Child, khối Gutenberg, quản lý trong admin, vài ảnh) → đánh giá, kết luận. Phân biệt rõ **đã làm** và **dự kiến** (thanh toán VNPay/PayOS, chat thật, ví thật chưa có).
2. Bản nội dung báo cáo dạng Markdown trong `docs/` (ví dụ `docs/misc/bao_cao_tmdt_20261119.md`), kèm **đáp án ngắn (30–60 giây) cho 27 câu hỏi vấn đáp**.
3. Thêm cả hai vào `docs/INDEX.md`.

## 5. Cách làm gợi ý
- Phiên chính mới (Opus) đọc file này, lập dàn ý từng slide (tiêu đề, ý chính, ảnh nào) thành file kế hoạch, cho người dùng duyệt. Sau đó phiên phụ (Sonnet) dựng `.pptx` bằng skill `anthropic-skills:pptx`.
- Tìm thông tin PlayerDuo trên web: giá, tính năng, mô hình thu tiền. Ghi nguồn và ngày xem trong slide hoặc ghi chú.
- Chụp ảnh website (đã đổi tên Player): trang chủ, trang thuê, hồ sơ Provider, popup thanh toán, trang nạp, admin (trình soạn thảo khối, Provider).
