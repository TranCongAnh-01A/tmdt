<?php
/**
 * Khối "Trang chủ: Dịch vụ Editor" (tmdt/home-editors) của trang chủ. HTML giữ như front-page.php cũ.
 * Danh sách lấy từ tmdt_home_lists()['editors'].
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_editors = tmdt_home_lists()['editors'];
if ( ! $tmdt_editors ) {
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="tmdt-editor-title">
	<?php
	echo tmdt_block_head( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape trong hàm.
		array(
			'icon'     => 'clapper',
			'tone'     => 'purple',
			'id'       => 'tmdt-editor-title',
			'title'    => tmdt_block_text( $attributes, 'title' ),
			'sub'      => tmdt_block_text( $attributes, 'sub' ),
			'more_url' => tmdt_url( 'editors' ),
			'more'     => tmdt_block_text( $attributes, 'more' ),
		)
	);
	?>
	<div class="tmdt-grid tmdt-grid--editor">
		<?php
		foreach ( $tmdt_editors as $tmdt_p ) {
			get_template_part(
				'template-parts/card-provider',
				null,
				array(
					'provider' => $tmdt_p,
					'variant'  => 'editor',
				)
			);
		}
		?>
	</div>
</section>
