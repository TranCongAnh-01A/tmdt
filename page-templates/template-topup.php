<?php
/**
 * Template Name: GGStudio: Nạp kim cương
 *
 * Chọn gói (bảng mệnh giá ở Giao diện → Tùy biến → GGStudio) và phương thức. Chưa nối cổng thanh toán:
 * plugin thanh toán (VNPay/PayOS) sẽ gắn vào form này ở bước cuối.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_packs   = tmdt_topup_packages();
$tmdt_methods = array(
	'qr'   => __( 'Quét mã QR ngân hàng', 'woodmart-child' ),
	'atm'  => __( 'Thẻ ATM nội địa', 'woodmart-child' ),
	'card' => __( 'Thẻ Visa / Mastercard', 'woodmart-child' ),
);

get_template_part( 'template-parts/account-start' );
?>
<form class="tmdt-form" data-demo-form data-topup>
	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Chọn gói', 'woodmart-child' ); ?></h2>
		<div class="tmdt-packs" role="radiogroup" aria-label="<?php esc_attr_e( 'Gói kim cương', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_packs as $tmdt_i => $tmdt_pack ) : ?>
				<label class="tmdt-pack">
					<input type="radio" name="goi" value="<?php echo (int) $tmdt_pack['vnd']; ?>" data-gems="<?php echo (int) $tmdt_pack['diamonds']; ?>"<?php checked( 0, $tmdt_i ); ?>>
					<span class="tmdt-pack__box">
						<?php if ( $tmdt_pack['bonus'] ) : ?>
							<span class="tmdt-pack__bonus"><?php esc_html_e( 'Bonus', 'woodmart-child' ); ?></span>
						<?php endif; ?>
						<?php echo tmdt_diamonds( $tmdt_pack['diamonds'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<small><?php echo esc_html( tmdt_vnd( $tmdt_pack['vnd'] ) ); ?></small>
					</span>
				</label>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Phương thức thanh toán', 'woodmart-child' ); ?></h2>
		<div class="tmdt-methods">
			<?php foreach ( $tmdt_methods as $tmdt_key => $tmdt_label ) : ?>
				<label class="tmdt-method"><input type="radio" name="phuong-thuc" value="<?php echo esc_attr( $tmdt_key ); ?>"<?php checked( 'qr', $tmdt_key ); ?>> <span><?php echo esc_html( $tmdt_label ); ?></span></label>
			<?php endforeach; ?>
		</div>
		<label class="tmdt-check"><input type="checkbox" required data-agree> <span><?php esc_html_e( 'Tôi đủ 18 tuổi và đồng ý', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a></span></label>
		<div class="tmdt-paybar">
			<p><?php esc_html_e( 'Bạn nhận', 'woodmart-child' ); ?> <strong data-topup-gems><?php echo $tmdt_packs ? tmdt_diamonds( $tmdt_packs[0]['diamonds'], 18 ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong></p>
			<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit" disabled data-agree-target><?php esc_html_e( 'Thanh toán', 'woodmart-child' ); ?></button>
		</div>
		<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Bản minh họa: cổng thanh toán sẽ được gắn ở bước cuối.', 'woodmart-child' ); ?></p>
	</section>
</form>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
