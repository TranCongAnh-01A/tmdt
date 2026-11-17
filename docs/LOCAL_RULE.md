**Cập nhật lần cuối:** 2026-11-16

---

> Bản đầy đủ của quy tắc dự án nằm trong `CLAUDE.md` ở gốc site (`C:\laragon\www\tmdt\CLAUDE.md`). File này tóm tắt những điểm dự án làm khác Global Rule và các quy tắc riêng.

## A. Ngoại lệ / Ghi đè so với Global Rule

| Mục Global Rule | Nội dung Global Rule | Ngoại lệ áp dụng cho dự án này | Lý do |
|---|---|---|---|
| Cấu trúc code | Code nằm trong thư mục mã nguồn của dự án | Chỉ code trong `wp-content/themes/woodmart-child/`; không sửa lõi WordPress, theme cha, plugin | Cập nhật WordPress/Woodmart/plugin sẽ ghi đè |
| Database | Không tự ý ghi database | Được **thêm và sửa nội dung** (trang, menu, Provider, game, Thư viện, tùy chọn theme) qua hàm WordPress hoặc WP-CLI; phải báo lại đã tạo/sửa gì | Giảng viên kiểm tra nội dung trong admin |
| Git | Repo ở gốc dự án | Repo chỉ bao thư mục `woodmart-child`; `docs/` nằm trong repo tại `woodmart-child/docs/` | Không đưa lõi WordPress lên git |

## B. Quy tắc Riêng của Dự án
- Không gắn cứng nội dung vào PHP: menu lấy từ Thiết lập Menu, màn hình là Trang gán template, Partner/Coach/Editor là post type **Provider**, chữ và bố cục từng trang nằm trong khối GGStudio của Trang (từ 17/11/2026), thiết lập chung (tên thương hiệu, phí, gói nạp…) nằm trong Tùy biến.
- Không thêm nút, trang cài đặt hay công cụ lạ vào admin; chỉ dùng chỗ WordPress vốn có.
- Plugin: chỉ plugin thanh toán (VNPay/PayOS), làm sau cùng. Code tích hợp mỗi plugin để riêng một file `inc/plugin-<tên>.php`, bọc kiểm tra plugin đang bật.
- Thiết kế: bám theo [plan giao diện](./plan/giao_dien_plan_20261111.md); mặc định không dùng gradient, bóng phát sáng, kính mờ, eyebrow, số liệu tự bịa. **Ngoại lệ:** yêu cầu giống ảnh mẫu PlayDuo của người dùng (gradient, chữ VIP/NEW mờ...) được ưu tiên, theo `CLAUDE.md`.
- Ngôn ngữ giao tiếp và giao diện: tiếng Việt.
- Chỉ commit khi người dùng yêu cầu.

## C. Ràng buộc Bảo mật Đặc thù
- Escape khi in ra, sanitize khi nhận, nonce cho mọi form lưu dữ liệu.
- Vẫn phải hỏi trước khi: chạy SQL thô, xoá nội dung có sẵn, chạy lệnh có tính phá huỷ (`db reset`, `plugin delete`, `search-replace`).

## D. Rule Con theo Module
> Các rule chi tiết hơn theo từng module nằm trong thư mục `docs/local_instructions/rules/`, xem mục lục tại [INDEX.md](./INDEX.md). Hiện có: [woodmart_child_rule.md](./local_instructions/rules/woodmart_child_rule.md).

## E. Ghi chú
- Những gì không nêu ở đây áp dụng theo Global Rule và `CLAUDE.md`.
