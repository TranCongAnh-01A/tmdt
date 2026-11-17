<?php
/**
 * Khối "Trang chủ: Kêu gọi làm Provider" (tmdt/home-cta) của trang chủ. HTML giữ như front-page.php cũ.
 * Nút mở trang Trở thành Provider.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_items = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();
$tmdt_btn = tmdt_block_text( $attributes, 'btn' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-cta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="tmdt-cta-title">
	<div class="tmdt-cta__text">
		<h2 id="tmdt-cta-title"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'title' ) ); ?></h2>
		<p<?php echo tmdt_block_edit( 'text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'text' ) ); ?></p>
		<?php if ( '' !== $tmdt_btn ) : ?>
			<a class="tmdt-btn tmdt-btn--white" href="<?php echo esc_url( tmdt_url( 'apply' ) ); ?>"<?php echo tmdt_block_edit( 'btn' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo tmdt_icon( 'bolt', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tmdt_btn ); ?></a>
		<?php endif; ?>
	</div>
	<?php if ( $tmdt_items ) : ?>
		<ul class="tmdt-cta__ways">
			<?php foreach ( $tmdt_items as $tmdt_i => $tmdt_w ) : ?>
				<?php
				$tmdt_w    = wp_parse_args(
					(array) $tmdt_w,
					array(
						'icon'  => '',
						'title' => '',
						'text'  => '',
					)
				);
				$tmdt_path = 'items.' . (int) $tmdt_i . '.';
				?>
				<li>
					<span class="tmdt-cta__icon"><?php echo tmdt_icon( sanitize_key( $tmdt_w['icon'] ), 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<b<?php echo tmdt_block_edit( $tmdt_path . 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_w['title'] ); ?></b>
					<span<?php echo tmdt_block_edit( $tmdt_path . 'text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_w['text'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
