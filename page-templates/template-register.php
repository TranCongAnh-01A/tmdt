<?php
/**
 * Template Name: GGStudio: Đăng ký
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/auth', null, array( 'mode' => 'register' ) );
get_footer( 'tmdt' );
