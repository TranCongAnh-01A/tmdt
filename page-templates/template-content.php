<?php
/**
 * Template Name: GGStudio: Trang chữ
 *
 * Trang nội dung soạn trong trình soạn thảo (Hỗ trợ, Điều khoản, Chính sách...).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
?>
<div class="tmdt-wrap tmdt-wrap--narrow">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'tmdt-panel tmdt-prose' ); ?>>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer( 'tmdt' );
