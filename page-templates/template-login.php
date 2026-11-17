<?php
/**
 * Template Name: GGStudio: Đăng nhập
 *
 * Nội dung Trang (Trang → Sửa): khối "Đăng nhập / Đăng ký" (chế độ Đăng nhập).
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts()['login'] trong inc/blocks.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
tmdt_the_blocks( 'login' );
get_footer( 'tmdt' );
