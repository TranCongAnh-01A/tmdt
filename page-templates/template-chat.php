<?php
/**
 * Template Name: GGStudio: Tin nhắn
 *
 * Trang Tin nhắn: hộp trò chuyện đầy đủ (?voi=<slug Provider> để mở sẵn một cuộc trò chuyện).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
?>
<div class="tmdt-wrap tmdt-chatpage">
	<?php get_template_part( 'template-parts/chat', null, array( 'mode' => 'page' ) ); ?>
</div>
<?php
get_footer( 'tmdt' );
