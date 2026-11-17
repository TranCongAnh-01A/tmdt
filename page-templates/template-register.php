<?php
/**
 * Template Name: GGStudio: Đăng ký
 *
 * Nội dung Trang (Trang → Sửa): khối "Đăng nhập / Đăng ký" (chế độ Đăng ký).
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts()['register'] trong inc/blocks.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
tmdt_the_blocks( 'register' );
get_footer( 'tmdt' );
