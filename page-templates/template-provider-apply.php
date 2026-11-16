<?php
/**
 * Template Name: GGStudio: Trở thành Provider
 *
 * Chọn dịch vụ muốn cung cấp (phí đăng ký sửa ở Giao diện → Tùy biến → GGStudio), đồng ý điều khoản rồi gửi (minh họa).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_services = array(
	'partner' => array( 'users', __( 'Chơi game cùng người thuê, tính tiền theo giờ.', 'woodmart-child' ) ),
	'coach'   => array( 'target', __( 'Dạy kỹ năng, phân tích trận, cần minh chứng rank.', 'woodmart-child' ) ),
	'editor'  => array( 'film', __( 'Dựng highlight, montage. Người thuê trả phí kết nối để chat.', 'woodmart-child' ) ),
);
$tmdt_faces    = array_slice( tmdt_all_providers( 'rating' ), 0, 3 );

get_template_part( 'template-parts/account-start' );
?>
<form class="tmdt-panel tmdt-apply" data-demo-form>
	<p class="tmdt-apply__lead"><?php esc_html_e( 'Vui lòng chọn dịch vụ để trở thành Provider:', 'woodmart-child' ); ?></p>

	<div class="tmdt-apply__banner">
		<div class="tmdt-apply__text">
			<strong><?php esc_html_e( 'Trở thành cao thủ', 'woodmart-child' ); ?></strong>
			<span><?php esc_html_e( 'Biến đam mê thành thu nhập', 'woodmart-child' ); ?></span>
		</div>
		<div class="tmdt-banner__faces" aria-hidden="true">
			<?php foreach ( $tmdt_faces as $tmdt_p ) : ?>
				<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endforeach; ?>
		</div>
	</div>

	<fieldset class="tmdt-services">
		<legend class="screen-reader-text"><?php esc_html_e( 'Dịch vụ', 'woodmart-child' ); ?></legend>
		<?php foreach ( $tmdt_services as $tmdt_key => $tmdt_s ) : ?>
			<label class="tmdt-service">
				<input type="radio" name="dich-vu" value="<?php echo esc_attr( $tmdt_key ); ?>"<?php checked( 'partner', $tmdt_key ); ?>>
				<span class="tmdt-service__box">
					<?php echo tmdt_icon( $tmdt_s[0], 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<strong><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></strong>
					<small><?php echo esc_html( $tmdt_s[1] ); ?></small>
					<em>
						<?php
						/* translators: %s: phí */
						echo esc_html( sprintf( __( 'Phí đăng ký %s', 'woodmart-child' ), tmdt_vnd( tmdt_option( 'tmdt_fee_' . $tmdt_key ) ) ) );
						?>
					</em>
				</span>
			</label>
		<?php endforeach; ?>
	</fieldset>

	<label class="tmdt-check tmdt-check--center"><input type="checkbox" data-agree> <span><?php esc_html_e( 'Tiếp tục có nghĩa là bạn đồng ý', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a></span></label>
	<div class="tmdt-center">
		<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit" disabled data-agree-target><?php esc_html_e( 'Trở thành Provider', 'woodmart-child' ); ?></button>
	</div>
	<p class="tmdt-demo-note tmdt-center" role="status" hidden><?php esc_html_e( 'Đã gửi đăng ký (minh họa). Hồ sơ sẽ được duyệt trong 24 giờ.', 'woodmart-child' ); ?></p>
</form>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
