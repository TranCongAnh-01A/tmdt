<?php
/**
 * Khối "Trang chủ: Banner" (tmdt/home-hero) của trang chủ. HTML giữ như front-page.php cũ.
 * Số liệu, thẻ xoay vòng, dòng "vừa thuê" lấy từ dữ liệu (tmdt_site_stats, tmdt_home_lists, tmdt_demo_ticker).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_stats  = tmdt_site_stats();
$tmdt_spots  = ! empty( $attributes['showSpots'] ) ? tmdt_home_lists()['spots'] : array();
$tmdt_ticker = ! empty( $attributes['showTicker'] ) ? tmdt_demo_ticker() : array();
$tmdt_kicker = tmdt_block_text( $attributes, 'kicker' );
$tmdt_btn1   = tmdt_block_text( $attributes, 'btnPrimary' );
$tmdt_btn2   = tmdt_block_text( $attributes, 'btnSecondary' );
$tmdt_more   = tmdt_block_text( $attributes, 'tickerMore' );
$tmdt_dl     = array(
	array( number_format_i18n( $tmdt_stats['providers'] ), '', 'stat1' ),
	array( number_format_i18n( $tmdt_stats['rating'], 2 ), ' <span aria-hidden="true">★</span>', 'stat2' ),
	array( number_format_i18n( $tmdt_stats['games'] ), '', 'stat3' ),
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-hero' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="tmdt-hero-title">
	<div class="tmdt-hero__grid">
		<div class="tmdt-hero__text">
			<?php if ( '' !== $tmdt_kicker ) : ?>
				<p class="tmdt-hero__kicker"<?php echo tmdt_block_edit( 'kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><span class="tmdt-hero__pulse" aria-hidden="true"></span><?php echo esc_html( $tmdt_kicker ); ?></p>
			<?php endif; ?>
			<h1 id="tmdt-hero-title">
				<span<?php echo tmdt_block_edit( 'line1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'line1' ) ); ?></span>
				<strong<?php echo tmdt_block_edit( 'line2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'line2' ) ); ?></strong>
			</h1>
			<p class="tmdt-hero__lead"<?php echo tmdt_block_edit( 'lead' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'lead' ) ); ?></p>
			<?php if ( '' !== $tmdt_btn1 || '' !== $tmdt_btn2 ) : ?>
				<div class="tmdt-hero__actions">
					<?php if ( '' !== $tmdt_btn1 ) : ?>
						<a class="tmdt-btn tmdt-btn--primary" href="<?php echo esc_url( tmdt_url( 'partners' ) ); ?>"<?php echo tmdt_block_edit( 'btnPrimary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo tmdt_icon( 'game', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tmdt_btn1 ); ?></a>
					<?php endif; ?>
					<?php if ( '' !== $tmdt_btn2 ) : ?>
						<a class="tmdt-btn tmdt-btn--white" href="<?php echo esc_url( tmdt_url( 'apply' ) ); ?>"<?php echo tmdt_block_edit( 'btnSecondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo tmdt_icon( 'users', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tmdt_btn2 ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['showStats'] ) ) : ?>
				<dl class="tmdt-hero__stats">
					<?php foreach ( $tmdt_dl as $tmdt_d ) : ?>
						<div>
							<dt><?php echo esc_html( $tmdt_d[0] ) . $tmdt_d[1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $tmdt_d[1] là HTML cố định ở trên. ?></dt>
							<dd<?php echo tmdt_block_edit( $tmdt_d[2] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, $tmdt_d[2] ) ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		</div>

		<?php if ( $tmdt_spots ) : ?>
			<div class="tmdt-hero__spots" data-rotator>
				<?php foreach ( $tmdt_spots as $tmdt_i => $tmdt_spot ) : ?>
					<a class="tmdt-hero__spot<?php echo 0 === $tmdt_i ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tmdt_spot['url'] ); ?>" data-rotator-item>
						<?php echo tmdt_photo( $tmdt_spot, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="tmdt-hero__spotcard">
							<span class="tmdt-hero__spoticon"><?php echo tmdt_icon( tmdt_service_icon( $tmdt_spot['type'] ), 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="tmdt-hero__spotname">
								<b><?php echo esc_html( $tmdt_spot['name'] ); ?></b>
								<small><?php echo esc_html( trim( tmdt_service_label( $tmdt_spot['type'] ) . ' · ' . $tmdt_spot['game_name'], ' ·' ) ); ?></small>
							</span>
							<span class="tmdt-hero__spotstate"><?php esc_html_e( 'Online', 'woodmart-child' ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $tmdt_ticker ) : ?>
		<div class="tmdt-ticker" role="region" aria-label="<?php esc_attr_e( 'Đơn thuê vừa đặt', 'woodmart-child' ); ?>">
			<span class="tmdt-ticker__badge"<?php echo tmdt_block_edit( 'tickerLabel' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><span class="tmdt-hero__pulse" aria-hidden="true"></span><?php echo esc_html( tmdt_block_text( $attributes, 'tickerLabel' ) ); ?></span>
			<div class="tmdt-ticker__track">
				<ul class="tmdt-ticker__list">
					<?php foreach ( array_merge( $tmdt_ticker, $tmdt_ticker ) as $tmdt_k => $tmdt_t ) : ?>
						<li<?php echo $tmdt_k >= count( $tmdt_ticker ) ? ' aria-hidden="true"' : ''; ?>>
							<b><?php echo esc_html( $tmdt_t['who'] ); ?></b>
							<?php esc_html_e( 'vừa thuê', 'woodmart-child' ); ?>
							<a href="<?php echo esc_url( $tmdt_t['provider']['url'] ); ?>"<?php echo $tmdt_k >= count( $tmdt_ticker ) ? ' tabindex="-1"' : ''; ?>><?php echo esc_html( $tmdt_t['provider']['name'] ); ?></a>
							<?php
							/* translators: %d: số giờ */
							echo esc_html( sprintf( __( '(%d giờ)', 'woodmart-child' ), $tmdt_t['hours'] ) );
							?>
							<?php echo tmdt_diamonds( $tmdt_t['amount'], 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php if ( '' !== $tmdt_more ) : ?>
				<a class="tmdt-ticker__more" href="<?php echo esc_url( tmdt_url( 'ranking' ) ); ?>"<?php echo tmdt_block_edit( 'tickerMore' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_more ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
