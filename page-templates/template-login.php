<?php
/**
 * Template Name: GGStudio: Đăng nhập
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/auth', null, array( 'mode' => 'login' ) );
get_footer( 'tmdt' );
