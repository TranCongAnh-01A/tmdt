<?php
/**
 * Template Name: GGStudio: Hồ sơ Provider
 *
 * Khung trang tài khoản: cột trái (template-parts/account-start.php, 'head' => false vì tiêu đề nằm trong khối)
 * + nội dung Trang (Trang → Sửa): khối "Tài khoản: Tiêu đề trang", "Tài khoản: Hồ sơ Provider".
 * Chỉ Provider đã ký hợp đồng vào được (inc/auth.php chuyển người khác đi).
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts()['provider_profile'] trong inc/blocks.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/account-start', null, array( 'head' => false ) );
tmdt_the_blocks( 'provider_profile' );
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
