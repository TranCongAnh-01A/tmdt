<?php
/**
 * Khối "Trang chủ: 3 ô dịch vụ" (tmdt/home-services) của trang chủ. HTML giữ như front-page.php cũ.
 * Mỗi ô chọn một dịch vụ: link, icon và ảnh nhỏ lấy theo dịch vụ đó.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_lists = tmdt_home_lists();
$tmdt_pages = array(
	'partner' => 'partners',
	'coach'   => 'coaches',
	'editor'  => 'editors',
);
$tmdt_items = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-services' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php esc_attr_e( 'Ba dịch vụ', 'woodmart-child' ); ?>">
	<?php foreach ( $tmdt_items as $tmdt_i => $tmdt_c ) : ?>
		<?php
		$tmdt_c     = wp_parse_args(
			(array) $tmdt_c,
			array(
				'type'  => 'partner',
				'title' => '',
				'sub'   => '',
				'text'  => '',
				'btn'   => '',
			)
		);
		$tmdt_type  = isset( $tmdt_pages[ $tmdt_c['type'] ] ) ? $tmdt_c['type'] : 'partner';
		$tmdt_icon  = tmdt_service_icon( $tmdt_type );
		$tmdt_faces = array_slice( $tmdt_lists['filters'][ $tmdt_type ], 0, 4 );
		$tmdt_rest  = max( 0, count( $tmdt_lists['filters'][ $tmdt_type ] ) - count( $tmdt_faces ) );
		$tmdt_path  = 'items.' . (int) $tmdt_i . '.';
		?>
		<article class="tmdt-service tmdt-service--<?php echo esc_attr( $tmdt_type ); ?>">
			<header class="tmdt-service__head">
				<span class="tmdt-service__icon"><?php echo tmdt_icon( $tmdt_icon, 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div>
					<h2<?php echo tmdt_block_edit( $tmdt_path . 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_c['title'] ); ?></h2>
					<p<?php echo tmdt_block_edit( $tmdt_path . 'sub' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_c['sub'] ); ?></p>
				</div>
				<span class="tmdt-service__mark" aria-hidden="true"><?php echo tmdt_icon( $tmdt_icon, 120 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</header>
			<div class="tmdt-service__body">
				<p class="tmdt-service__text"<?php echo tmdt_block_edit( $tmdt_path . 'text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_c['text'] ); ?></p>
				<?php if ( $tmdt_faces ) : ?>
					<div class="tmdt-service__faces" aria-hidden="true">
						<?php foreach ( $tmdt_faces as $tmdt_p ) : ?>
							<?php echo tmdt_photo( $tmdt_p, 'tmdt-avatar tmdt-avatar--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endforeach; ?>
						<?php if ( $tmdt_rest ) : ?>
							<span class="tmdt-service__more">+<?php echo esc_html( number_format_i18n( $tmdt_rest ) ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<a class="tmdt-service__btn" href="<?php echo esc_url( tmdt_url( $tmdt_pages[ $tmdt_type ] ) ); ?>"<?php echo tmdt_block_edit( $tmdt_path . 'btn' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_c['btn'] ); ?><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</article>
	<?php endforeach; ?>
</section>
