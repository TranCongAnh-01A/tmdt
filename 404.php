<?php
/**
 * Trang không tồn tại (404) theo giao diện GGStudio.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
?>
<div class="tmdt-wrap tmdt-wrap--narrow tmdt-searchpage tmdt-notfound">
	<h1 class="tmdt-account__title"><?php esc_html_e( 'Không tìm thấy trang', 'woodmart-child' ); ?></h1>
	<?php get_template_part( 'template-parts/empty-state', null, array( 'text' => __( 'Trang bạn tìm không tồn tại hoặc đã được chuyển đi.', 'woodmart-child' ) ) ); ?>
	<p class="tmdt-searchpage__links">
		<a class="tmdt-btn tmdt-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Về trang chủ', 'woodmart-child' ); ?></a>
		<a class="tmdt-btn tmdt-btn--soft" href="<?php echo esc_url( tmdt_url( 'partners' ) ); ?>"><?php esc_html_e( 'Thuê Partner', 'woodmart-child' ); ?></a>
		<a class="tmdt-btn tmdt-btn--soft" href="<?php echo esc_url( tmdt_url( 'coaches' ) ); ?>"><?php esc_html_e( 'Thuê Coach', 'woodmart-child' ); ?></a>
		<a class="tmdt-btn tmdt-btn--soft" href="<?php echo esc_url( tmdt_url( 'editors' ) ); ?>"><?php esc_html_e( 'Dịch vụ Editor', 'woodmart-child' ); ?></a>
	</p>
</div>
<?php
get_footer( 'tmdt' );
