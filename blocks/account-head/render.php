<?php
/**
 * Khối "Tài khoản: Tiêu đề trang" (tmdt/account-head): tiêu đề + dòng mô tả ở đầu trang tài khoản.
 * HTML giữ như template-parts/account-start.php cũ (cột trái và khung trang vẫn do account-start in, với 'head' => false).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_desc = tmdt_block_text( $attributes, 'desc' );
?>
<header <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-account__head' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<h1 class="tmdt-account__title"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'title', get_the_title() ) ); ?></h1>
	<?php if ( '' !== $tmdt_desc ) : ?>
		<p class="tmdt-account__desc"<?php echo tmdt_block_edit( 'desc' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_desc ); ?></p>
	<?php endif; ?>
</header>
