<?php
/**
 * Template Name: GGStudio: Danh sách theo dõi
 *
 * Khung trang tài khoản: cột trái (template-parts/account-start.php, 'head' => false vì tiêu đề nằm trong khối)
 * + nội dung Trang (Trang → Sửa): khối "Tài khoản: Danh sách theo dõi" (tiêu đề + tab + nội dung).
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts()['following'] trong inc/blocks.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/account-start', null, array( 'head' => false ) );
tmdt_the_blocks( 'following' );
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
