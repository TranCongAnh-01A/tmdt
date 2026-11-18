<?php
/**
 * Template Name: GGStudio: Thuê Player
 *
 * Danh sách Provider dịch vụ Player. Bố cục chung ở template-parts/list-page.php.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/list-page', null, array( 'type' => 'partner' ) );
get_footer( 'tmdt' );
