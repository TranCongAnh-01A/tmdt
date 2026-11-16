<?php
/**
 * Khung đăng nhập / đăng ký (minh họa, chưa nối xác thực).
 *
 * $args: mode (login | register).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_register = 'register' === $args['mode'];
$tmdt_faces    = array_slice( tmdt_all_providers( 'rating' ), 0, 3 );
?>
<div class="tmdt-wrap tmdt-auth">
	<div class="tmdt-auth__art">
		<strong><?php echo esc_html( tmdt_option( 'tmdt_hero_line1' ) ); ?></strong>
		<span><?php echo esc_html( tmdt_option( 'tmdt_hero_line2' ) ); ?></span>
		<div class="tmdt-banner__faces" aria-hidden="true">
			<?php foreach ( $tmdt_faces as $tmdt_p ) : ?>
				<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endforeach; ?>
		</div>
	</div>

	<form class="tmdt-panel tmdt-auth__form tmdt-form" data-demo-form>
		<h1><?php the_title(); ?></h1>
		<div class="tmdt-auth__social">
			<button class="tmdt-btn tmdt-btn--outline" type="button">Google</button>
			<button class="tmdt-btn tmdt-btn--outline" type="button">Facebook</button>
			<button class="tmdt-btn tmdt-btn--outline" type="button">Discord</button>
		</div>
		<p class="tmdt-auth__or"><span><?php esc_html_e( 'hoặc', 'woodmart-child' ); ?></span></p>
		<?php if ( $tmdt_register ) : ?>
			<label class="tmdt-field"><span><?php esc_html_e( 'Biệt danh', 'woodmart-child' ); ?></span><input type="text" autocomplete="nickname"></label>
		<?php endif; ?>
		<label class="tmdt-field"><span><?php esc_html_e( 'Email hoặc số điện thoại', 'woodmart-child' ); ?></span><input type="text" autocomplete="username"></label>
		<label class="tmdt-field"><span><?php esc_html_e( 'Mật khẩu', 'woodmart-child' ); ?></span><input type="password" autocomplete="<?php echo $tmdt_register ? 'new-password' : 'current-password'; ?>"></label>
		<?php if ( $tmdt_register ) : ?>
			<label class="tmdt-field"><span><?php esc_html_e( 'Ngày sinh (phải đủ 18 tuổi)', 'woodmart-child' ); ?></span><input type="date"></label>
			<label class="tmdt-check"><input type="checkbox" data-agree> <span><?php esc_html_e( 'Tôi đồng ý', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a></span></label>
		<?php endif; ?>
		<button class="tmdt-btn tmdt-btn--primary" type="submit"<?php echo $tmdt_register ? ' disabled data-agree-target' : ''; ?>><?php echo $tmdt_register ? esc_html__( 'Tạo tài khoản', 'woodmart-child' ) : esc_html__( 'Đăng nhập', 'woodmart-child' ); ?></button>
		<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Bản minh họa: chưa nối chức năng đăng nhập.', 'woodmart-child' ); ?></p>
		<p class="tmdt-auth__switch">
			<?php if ( $tmdt_register ) : ?>
				<?php esc_html_e( 'Đã có tài khoản?', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'login' ) ); ?>"><?php esc_html_e( 'Đăng nhập', 'woodmart-child' ); ?></a>
			<?php else : ?>
				<?php esc_html_e( 'Chưa có tài khoản?', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'register' ) ); ?>"><?php esc_html_e( 'Đăng ký', 'woodmart-child' ); ?></a>
			<?php endif; ?>
		</p>
	</form>
</div>
