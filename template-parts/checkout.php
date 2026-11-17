<?php
/**
 * Popup thanh toán: mở khi bấm Thuê ngay / Thuê nhanh / Đặt đơn (Partner), Đặt lịch (Coach), Kết nối (Editor)
 * ở thẻ Provider, hồ sơ, bảng xếp hạng hay khung chat (thuộc tính data-checkout="<id Provider>").
 *
 * Luồng (theo người dùng, 17/11/2026):
 * - Partner: nhắn tin chốt giờ trước, rồi bấm Thuê → popup chọn số giờ → thanh toán (game hai bên tự thỏa thuận).
 * - Coach: như Partner, thêm chọn hình thức và game (Coach thuê theo game).
 * - Editor: trả phí kết nối cố định → mở chat 1 giờ (trước đó không chat được).
 * Nội dung trong popup do assets/js/pages/checkout.js điền từ window.tmdtCheckout (tmdt_checkout_data()).
 * Bản minh họa: không trừ kim cương thật, không gửi dữ liệu lên máy chủ.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;
?>
<dialog class="tmdt-checkout" id="tmdt-checkout" aria-labelledby="tmdt-checkout-title" data-checkout-dialog>
	<form class="tmdt-checkout__box" method="dialog" data-checkout-form novalidate>
		<header class="tmdt-checkout__head">
			<img class="tmdt-checkout__photo" src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="" data-co-photo>
			<div>
				<h2 id="tmdt-checkout-title" data-co-title></h2>
				<span class="tmdt-checkout__svc" data-co-svc></span>
			</div>
			<button class="tmdt-checkout__close" type="button" data-co-close aria-label="<?php esc_attr_e( 'Đóng', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</header>

		<div class="tmdt-checkout__body" data-co-step="pay">
			<p class="tmdt-checkout__notice" data-co-only="hire">
				<?php echo tmdt_icon( 'message', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'Hãy nhắn tin chốt giờ và yêu cầu với Provider trước khi thanh toán.', 'woodmart-child' ); ?></span>
				<button class="tmdt-checkout__link" type="button" data-co-chat><?php esc_html_e( 'Nhắn tin trước', 'woodmart-child' ); ?></button>
			</p>

			<fieldset class="tmdt-checkout__group" data-co-only="coach">
				<legend><?php esc_html_e( 'Hình thức', 'woodmart-child' ); ?></legend>
				<div class="tmdt-checkout__options" data-co-modes></div>
			</fieldset>

			<?php // Chỉ Coach chọn game (thuê theo game). Partner thuê tự do: chơi game gì hai bên tự thỏa thuận qua chat. ?>
			<fieldset class="tmdt-checkout__group" data-co-only="coach">
				<legend><?php esc_html_e( 'Game', 'woodmart-child' ); ?></legend>
				<div class="tmdt-checkout__options tmdt-checkout__options--chips" data-co-games></div>
			</fieldset>

			<div class="tmdt-checkout__group" data-co-only="hire">
				<label class="tmdt-checkout__label" for="tmdt-co-hours"><?php esc_html_e( 'Số giờ', 'woodmart-child' ); ?></label>
				<div class="tmdt-checkout__stepper">
					<button type="button" data-co-hours="-1" aria-label="<?php esc_attr_e( 'Bớt 1 giờ', 'woodmart-child' ); ?>">−</button>
					<input id="tmdt-co-hours" type="number" min="1" max="12" value="1" inputmode="numeric" data-co-hours-input>
					<button type="button" data-co-hours="1" aria-label="<?php esc_attr_e( 'Thêm 1 giờ', 'woodmart-child' ); ?>">+</button>
				</div>
			</div>

			<div class="tmdt-checkout__group" data-co-only="editor">
				<ol class="tmdt-checkout__steps" data-co-steps></ol>
			</div>

			<dl class="tmdt-checkout__sum">
				<div data-co-only="hire"><dt><?php esc_html_e( 'Đơn giá', 'woodmart-child' ); ?></dt><dd data-co-price></dd></div>
				<div data-co-only="editor"><dt><?php esc_html_e( 'Phí kết nối (mở chat 1 giờ)', 'woodmart-child' ); ?></dt><dd data-co-fee></dd></div>
				<div class="tmdt-checkout__total"><dt><?php esc_html_e( 'Tổng thanh toán', 'woodmart-child' ); ?></dt><dd data-co-total></dd></div>
				<div><dt><?php esc_html_e( 'Số dư ví', 'woodmart-child' ); ?></dt><dd data-co-balance></dd></div>
			</dl>

			<p class="tmdt-checkout__short" data-co-short hidden>
				<?php esc_html_e( 'Số dư không đủ.', 'woodmart-child' ); ?>
				<a href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>"><?php esc_html_e( 'Nạp kim cương', 'woodmart-child' ); ?></a>
			</p>

			<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit" data-co-pay></button>
			<p class="tmdt-checkout__hint"><?php esc_html_e( 'Bản minh họa: không trừ kim cương thật.', 'woodmart-child' ); ?></p>
		</div>

		<div class="tmdt-checkout__body tmdt-checkout__done" data-co-step="done" hidden>
			<span class="tmdt-checkout__ok" aria-hidden="true"><?php echo tmdt_icon( 'check', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<p role="status" data-co-done></p>
			<div class="tmdt-checkout__actions">
				<a class="tmdt-btn tmdt-btn--outline" href="<?php echo esc_url( tmdt_url( 'orders' ) ); ?>" data-co-only="hire"><?php esc_html_e( 'Xem đơn của tôi', 'woodmart-child' ); ?></a>
				<button class="tmdt-btn tmdt-btn--primary" type="button" data-co-openchat><?php esc_html_e( 'Mở khung chat', 'woodmart-child' ); ?></button>
			</div>
		</div>
	</form>
	<?php // Nút ẩn để mở hộp chat đúng người (main.js gắn sự kiện lúc tải trang cho mọi [data-chat-open]). ?>
	<button type="button" hidden data-chat-open data-chat-with="" data-co-chatbtn></button>
</dialog>
