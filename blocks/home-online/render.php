<?php
/**
 * Khối "Trang chủ: Đang online" (tmdt/home-online) của trang chủ. HTML giữ như front-page.php cũ.
 * Danh sách lấy từ tmdt_home_lists()['online']; không có ai online thì khối không hiện.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_online = tmdt_home_lists()['online'];
if ( ! $tmdt_online ) {
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="tmdt-online-title">
	<?php
	echo tmdt_block_head( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape trong hàm.
		array(
			'icon'     => 'users',
			'tone'     => 'green',
			'id'       => 'tmdt-online-title',
			'title'    => tmdt_block_text( $attributes, 'title' ),
			'sub'      => tmdt_block_text( $attributes, 'sub' ),
			'more_url' => add_query_arg( 'online', '1', tmdt_url( 'partners' ) ),
			'more'     => tmdt_block_text( $attributes, 'more' ),
		)
	);
	?>
	<div class="tmdt-stories" data-scroller>
		<?php foreach ( $tmdt_online as $tmdt_p ) : ?>
			<a class="tmdt-story" href="<?php echo esc_url( $tmdt_p['url'] ); ?>">
				<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="tmdt-story__tag tmdt-story__tag--<?php echo esc_attr( $tmdt_p['type'] ); ?>"><?php echo esc_html( tmdt_service_label( $tmdt_p['type'] ) ); ?></span>
				<span class="tmdt-story__name"><i class="tmdt-dot"></i><?php echo esc_html( $tmdt_p['name'] ); ?></span>
			</a>
		<?php endforeach; ?>
		<button class="tmdt-scroller__next" type="button" data-scroll-next aria-label="<?php esc_attr_e( 'Xem tiếp', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevron', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
</section>
