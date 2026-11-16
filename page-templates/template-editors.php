<?php
/**
 * Template Name: GGStudio: Dịch vụ Highlight
 *
 * Danh sách Provider dịch vụ editor. Bố cục chung ở template-parts/list-page.php.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
get_template_part( 'template-parts/list-page', null, array( 'type' => 'editor' ) );
get_footer( 'tmdt' );
