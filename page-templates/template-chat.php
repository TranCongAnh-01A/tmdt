<?php
/**
 * Template Name: GGStudio: Tin nhắn
 *
 * Nội dung Trang (Trang → Sửa): khối "Tin nhắn: Hộp trò chuyện" (?voi=<slug Provider> để mở sẵn một cuộc trò chuyện).
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts()['chat'] trong inc/blocks.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
tmdt_the_blocks( 'chat' );
get_footer( 'tmdt' );
