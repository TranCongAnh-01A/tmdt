<?php
/**
 * Template Name: GGStudio: Thanh toán đơn (WooCommerce)
 *
 * Trang Thanh toán của WooCommerce (gồm "Thanh toán đơn" và "Đã nhận đơn") trong khung tài khoản GGStudio.
 * Template này được gán tự động cho Trang Thanh toán của Woo bằng bộ lọc get_page_template_slug
 * (inc/plugins/woocommerce.php), không cần chọn trong admin. Nội dung vẫn đi qua the_content() để shortcode của
 * Woo và mọi cổng thanh toán (SePay...) hoạt động.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/account-start', null, array( 'title' => __( 'Thanh toán nạp kim cương', 'woodmart-child' ) ) );
?>
<div class="tmdt-woo">
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</div>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
