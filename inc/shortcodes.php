<?php
/**
 * Shortcode tự viết (dùng được trong trang/bài viết: [tmdt_ten_shortcode]).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

// Ví dụ:
// add_shortcode( 'tmdt_hello', function ( $atts ) {
// 	$atts = shortcode_atts( array( 'name' => 'bạn' ), $atts, 'tmdt_hello' );
// 	return '<p class="tmdt-hello">' . esc_html( sprintf( __( 'Xin chào %s', 'woodmart-child' ), $atts['name'] ) ) . '</p>';
// } );
