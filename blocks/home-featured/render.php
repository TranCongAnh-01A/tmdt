<?php
/**
 * Khối "Trang chủ: Nổi bật" (tmdt/home-featured) của trang chủ. HTML giữ như front-page.php cũ.
 * 4 người điểm cao nhất của mỗi bộ lọc (tmdt_home_lists()['featured']); tab lọc chạy bằng main.js ([data-feature]).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_filter = '';
if ( ! empty( $attributes['showFilter'] ) ) {
	$tmdt_filter = '<div class="tmdt-segment" role="group" aria-label="' . esc_attr__( 'Lọc khối nổi bật', 'woodmart-child' ) . '">'
		. '<button type="button" class="is-active" aria-pressed="true" data-feature-filter="all">' . esc_html__( 'Tất cả', 'woodmart-child' ) . '</button>'
		. '<button type="button" aria-pressed="false" data-feature-filter="partner">' . esc_html__( 'Partner', 'woodmart-child' ) . '</button>'
		. '<button type="button" aria-pressed="false" data-feature-filter="coach">' . esc_html__( 'Coach', 'woodmart-child' ) . '</button>'
		. '<button type="button" aria-pressed="false" data-feature-filter="editor">' . esc_html__( 'Editor', 'woodmart-child' ) . '</button>'
		. '</div>';
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="tmdt-top-title" data-feature>
	<?php
	echo tmdt_block_head( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape trong hàm.
		array(
			'icon'  => 'crown',
			'tone'  => 'amber',
			'id'    => 'tmdt-top-title',
			'title' => tmdt_block_text( $attributes, 'title' ),
			'sub'   => tmdt_block_text( $attributes, 'sub' ),
			'extra' => $tmdt_filter,
		)
	);
	?>
	<div class="tmdt-grid tmdt-grid--feature">
		<?php
		foreach ( tmdt_home_lists()['featured'] as $tmdt_f ) {
			get_template_part(
				'template-parts/card-provider',
				null,
				array(
					'provider' => $tmdt_f['provider'],
					'variant'  => 'feature',
					'groups'   => implode( ' ', $tmdt_f['groups'] ),
				)
			);
		}
		?>
	</div>
</section>
