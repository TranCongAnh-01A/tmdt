<?php
/**
 * Khối "Trang chủ: Vì sao an toàn" (tmdt/home-trust) của trang chủ. HTML giữ như front-page.php cũ.
 * Mỗi ý: icon, tiêu đề, mô tả.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_items = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="tmdt-trust-title">
	<?php
	echo tmdt_block_head( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape trong hàm.
		array(
			'icon'  => 'shield',
			'tone'  => 'green',
			'id'    => 'tmdt-trust-title',
			'title' => tmdt_block_text( $attributes, 'title' ),
			'sub'   => tmdt_block_text( $attributes, 'sub' ),
		)
	);
	?>
	<ul class="tmdt-trust">
		<?php foreach ( $tmdt_items as $tmdt_i => $tmdt_t ) : ?>
			<?php
			$tmdt_t    = wp_parse_args(
				(array) $tmdt_t,
				array(
					'icon'  => '',
					'title' => '',
					'text'  => '',
				)
			);
			$tmdt_path = 'items.' . (int) $tmdt_i . '.';
			?>
			<li>
				<span class="tmdt-trust__icon"><?php echo tmdt_icon( sanitize_key( $tmdt_t['icon'] ), 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div>
					<h3<?php echo tmdt_block_edit( $tmdt_path . 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_t['title'] ); ?></h3>
					<p<?php echo tmdt_block_edit( $tmdt_path . 'text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_t['text'] ); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
