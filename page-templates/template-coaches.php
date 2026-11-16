<?php
/**
 * Template Name: GGStudio: Thuê Coach
 *
 * Danh sách Provider dịch vụ coach. Bố cục chung ở template-parts/list-page.php.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/list-page', null, array( 'type' => 'coach' ) );
get_footer( 'tmdt' );
