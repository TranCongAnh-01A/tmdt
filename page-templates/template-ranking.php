<?php
/**
 * Template Name: GGStudio: Bảng xếp hạng
 *
 * Nội dung Trang là các khối (Trang → Sửa): khối "Bảng xếp hạng" ở blocks/ranking/.
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts() trong inc/blocks.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
tmdt_the_blocks( 'ranking' );
get_footer( 'tmdt' );
