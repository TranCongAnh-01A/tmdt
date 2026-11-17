<?php
/**
 * Khối "Trang chủ: Cách hoạt động" (tmdt/home-how) của trang chủ. HTML giữ như front-page.php cũ.
 * Mỗi bước: icon, tiêu đề, mô tả.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_items = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="tmdt-how-title">
	<?php
	echo tmdt_block_head( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape trong hàm.
		array(
			'icon'  => 'list',
			'id'    => 'tmdt-how-title',
			'title' => tmdt_block_text( $attributes, 'title' ),
			'sub'   => tmdt_block_text( $attributes, 'sub' ),
		)
	);
	?>
	<ol class="tmdt-steps">
		<?php foreach ( $tmdt_items as $tmdt_i => $tmdt_step ) : ?>
			<?php
			$tmdt_step = wp_parse_args(
				(array) $tmdt_step,
				array(
					'icon'  => '',
					'title' => '',
					'text'  => '',
				)
			);
			$tmdt_path = 'items.' . (int) $tmdt_i . '.';
			?>
			<li class="tmdt-step">
				<span class="tmdt-step__num"><?php echo (int) $tmdt_i + 1; ?></span>
				<span class="tmdt-step__icon"><?php echo tmdt_icon( sanitize_key( $tmdt_step['icon'] ), 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h3<?php echo tmdt_block_edit( $tmdt_path . 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_step['title'] ); ?></h3>
				<p<?php echo tmdt_block_edit( $tmdt_path . 'text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_step['text'] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
