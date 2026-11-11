<?php
/**
 * Thiết lập chung cho child theme: ngôn ngữ, theme support, menu, kích thước ảnh.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_setup' ) ) {
	/**
	 * Chạy sau khi theme cha đã setup.
	 */
	function tmdt_setup() {
		// Nạp file dịch của child theme (woodmart-child/languages/).
		load_child_theme_textdomain( 'woodmart-child', get_stylesheet_directory() . '/languages' );

		// Đăng ký thêm vị trí menu riêng nếu cần (Woodmart đã có sẵn main-menu, mobile-menu...).
		// register_nav_menus(
		// 	array(
		// 		'tmdt-footer-menu' => __( 'Menu chân trang (TMDT)', 'woodmart-child' ),
		// 	)
		// );

		// Thêm kích thước ảnh riêng nếu cần.
		// add_image_size( 'tmdt-card', 600, 400, true );
	}
}
add_action( 'after_setup_theme', 'tmdt_setup', 20 );
