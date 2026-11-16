<?php
/**
 * Thẻ Provider dạng dọc: ảnh lớn, điểm đánh giá, tên, mô tả, giá, game.
 *
 * $args: provider (mảng từ tmdt_format_provider), tone ('' | 'vip' | 'new').
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_p    = $args['provider'];
$tmdt_tone = isset( $args['tone'] ) ? $args['tone'] : '';
$tmdt_more = count( $tmdt_p['game_names'] ) - 1;
?>
<article class="tmdt-card<?php echo $tmdt_tone ? ' tmdt-card--' . esc_attr( $tmdt_tone ) : ''; ?>">
	<a class="tmdt-card__link" href="<?php echo esc_url( $tmdt_p['url'] ); ?>">
		<span class="tmdt-card__media">
			<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="tmdt-card__type"><?php echo esc_html( tmdt_service_label( $tmdt_p['type'] ) ); ?></span>
			<?php if ( $tmdt_p['online'] ) : ?>
				<span class="tmdt-dot" title="<?php esc_attr_e( 'Đang online', 'woodmart-child' ); ?>"><span class="screen-reader-text"><?php esc_html_e( 'Đang online', 'woodmart-child' ); ?></span></span>
			<?php endif; ?>
			<?php if ( $tmdt_p['reviews'] ) : ?>
				<span class="tmdt-card__rating"><?php echo tmdt_icon( 'star', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( number_format_i18n( $tmdt_p['rating'], 2 ) ); ?> <small>(<?php echo esc_html( number_format_i18n( $tmdt_p['reviews'] ) ); ?>)</small></span>
			<?php endif; ?>
		</span>
		<span class="tmdt-card__body">
			<span class="tmdt-card__name"><?php echo esc_html( $tmdt_p['name'] ); ?></span>
			<span class="tmdt-card__bio"><?php echo esc_html( $tmdt_p['bio'] ); ?></span>
			<span class="tmdt-card__foot">
				<span class="tmdt-card__price"><?php echo tmdt_price_html( $tmdt_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php if ( $tmdt_p['game_short'] ) : ?>
					<span class="tmdt-card__games" title="<?php echo esc_attr( implode( ', ', $tmdt_p['game_names'] ) ); ?>">
						<?php echo tmdt_game_tile( $tmdt_p['game'], $tmdt_p['game_short'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( $tmdt_more > 0 ) : ?>
							<span class="tmdt-gtile tmdt-gtile--more">+<?php echo (int) $tmdt_more; ?></span>
						<?php endif; ?>
					</span>
				<?php endif; ?>
			</span>
		</span>
	</a>
</article>
