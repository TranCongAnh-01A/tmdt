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
