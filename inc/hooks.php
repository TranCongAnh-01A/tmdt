<?php
/**
 * Các hook/filter tùy biến giao diện (thêm, bớt, đổi vị trí phần tử của Woodmart/WordPress).
 *
 * Ưu tiên dùng hook ở đây thay vì override cả file template.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

// Ví dụ: thêm class vào thẻ <body>.
// add_filter( 'body_class', function ( $classes ) {
// 	$classes[] = 'tmdt-site';
// 	return $classes;
// } );

// Ví dụ: chèn nội dung ngay sau thẻ <body> (hook của Woodmart).
// add_action( 'woodmart_after_body_open', function () {
// 	get_template_part( 'template-parts/announcement-bar' );
// } );

// Link cũ /highlight/ (dịch vụ đã đổi tên thành Dịch vụ Editor, 17/11/2026) chuyển sang trang mới.
if ( ! function_exists( 'tmdt_redirect_old_highlight' ) ) {
	/**
	 * Chuyển hướng 301 từ /highlight/ sang trang Dịch vụ Editor.
	 *
	 * @return void
	 */
	function tmdt_redirect_old_highlight() {
		if ( ! is_404() ) {
			return;
		}
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
		if ( 'highlight' === $path ) {
			wp_safe_redirect( tmdt_url( 'editors' ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'tmdt_redirect_old_highlight' );
