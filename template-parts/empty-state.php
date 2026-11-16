<?php
/**
 * Trạng thái chưa có dữ liệu.
 *
 * $args: text.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="tmdt-empty">
	<svg class="tmdt-empty__art" viewBox="0 0 200 120" aria-hidden="true" focusable="false">
		<ellipse cx="100" cy="108" rx="92" ry="10" />
		<path d="M58 60 100 42l42 18v40l-42 12-42-12z" />
		<path d="M58 60l42 14 42-14M100 74v38" fill="none" />
		<circle cx="40" cy="30" r="9" /><circle cx="160" cy="22" r="11" />
	</svg>
	<p><?php echo esc_html( isset( $args['text'] ) ? $args['text'] : __( 'Hiện chưa có dữ liệu', 'woodmart-child' ) ); ?></p>
</div>
