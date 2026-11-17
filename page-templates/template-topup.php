<?php
/**
 * Template Name: GGStudio: Nạp kim cương
 *
 * Khung trang tài khoản: cột trái (template-parts/account-start.php, 'head' => false vì tiêu đề nằm trong khối)
 * + nội dung Trang (Trang → Sửa): khối "Tài khoản: Tiêu đề trang", "Tài khoản: Nạp kim cương" (form nạp; plugin thanh toán gắn vào <form data-topup>, name="goi", name="phuong-thuc").
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts()['topup'] trong inc/blocks.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/account-start', null, array( 'head' => false ) );
tmdt_the_blocks( 'topup' );
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
