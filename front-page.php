<?php
/**
 * Trang chủ: cột game bên trái + banner, dòng "vừa thuê", người đang online và 3 khối Provider.
 *
 * Chữ trên banner sửa ở Giao diện → Tùy biến → DuoHub. Provider lấy từ mục Provider trong admin.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_top     = tmdt_all_providers( 'rating', 4 );
$tmdt_new     = tmdt_all_providers( 'newest', 5 );
$tmdt_hot     = tmdt_all_providers( 'reviews', 10 );
$tmdt_online  = array_values(
	array_filter(
		tmdt_all_providers( 'reviews' ),
		function ( $p ) {
			return $p['online'];
		}
	)
);
$tmdt_banner  = array_slice( tmdt_all_providers( 'rating' ), 0, 3 );
$tmdt_ticker  = tmdt_demo_ticker();
?>
<div class="tmdt-home">
	<?php
	get_template_part(
		'template-parts/game-sidebar',
		null,
		array(
			'base'      => tmdt_url( 'coaches' ),
			'all_label' => __( 'Tất cả Coach', 'woodmart-child' ),
		)
	);
	?>

	<div class="tmdt-home__main">
		<section class="tmdt-banner" aria-labelledby="tmdt-banner-title">
			<div class="tmdt-banner__text">
				<h1 id="tmdt-banner-title">
					<span><?php echo esc_html( tmdt_option( 'tmdt_hero_line1' ) ); ?></span>
					<strong><?php echo esc_html( tmdt_option( 'tmdt_hero_line2' ) ); ?></strong>
				</h1>
				<p><?php echo esc_html( tmdt_option( 'tmdt_hero_lead' ) ); ?></p>
				<div class="tmdt-banner__actions">
					<a class="tmdt-btn tmdt-btn--light" href="<?php echo esc_url( tmdt_url( 'partners' ) ); ?>"><?php esc_html_e( 'Thuê ngay', 'woodmart-child' ); ?></a>
					<a class="tmdt-btn tmdt-btn--ghost-light" href="<?php echo esc_url( tmdt_url( 'apply' ) ); ?>"><?php esc_html_e( 'Trở thành Provider', 'woodmart-child' ); ?></a>
				</div>
			</div>
			<div class="tmdt-banner__faces" aria-hidden="true">
				<?php foreach ( $tmdt_banner as $tmdt_p ) : ?>
					<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endforeach; ?>
			</div>
		</section>

		<?php if ( $tmdt_ticker ) : ?>
			<section class="tmdt-ticker" aria-label="<?php esc_attr_e( 'Đơn thuê gần đây', 'woodmart-child' ); ?>">
				<span class="tmdt-ticker__badge"><?php echo tmdt_icon( 'flame', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="tmdt-ticker__track">
					<ul class="tmdt-ticker__list">
						<?php foreach ( array_merge( $tmdt_ticker, $tmdt_ticker ) as $tmdt_k => $tmdt_t ) : ?>
							<li<?php echo $tmdt_k >= count( $tmdt_ticker ) ? ' aria-hidden="true"' : ''; ?>>
								<b><?php echo esc_html( $tmdt_t['who'] ); ?></b>
								<?php esc_html_e( 'vừa thuê', 'woodmart-child' ); ?>
								<a href="<?php echo esc_url( $tmdt_t['provider']['url'] ); ?>"<?php echo $tmdt_k >= count( $tmdt_ticker ) ? ' tabindex="-1"' : ''; ?>><?php echo esc_html( $tmdt_t['provider']['name'] ); ?></a>
								<?php
								/* translators: %d: số giờ */
								echo esc_html( sprintf( __( '%d giờ', 'woodmart-child' ), $tmdt_t['hours'] ) );
								?>
								<?php echo tmdt_diamonds( $tmdt_t['amount'], 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
				<a class="tmdt-ticker__more" href="<?php echo esc_url( tmdt_url( 'ranking' ) ); ?>"><?php esc_html_e( 'Xem tất cả', 'woodmart-child' ); ?></a>
			</section>
		<?php endif; ?>

		<section class="tmdt-block" aria-labelledby="tmdt-online-title">
			<header class="tmdt-block__head">
				<h2 id="tmdt-online-title"><?php esc_html_e( 'Đang online', 'woodmart-child' ); ?></h2>
				<a class="tmdt-pill" href="<?php echo esc_url( add_query_arg( 'online', '1', tmdt_url( 'partners' ) ) ); ?>"><?php esc_html_e( 'Xem thêm', 'woodmart-child' ); ?></a>
			</header>
			<div class="tmdt-stories" data-scroller>
				<a class="tmdt-story tmdt-story--cta" href="<?php echo esc_url( tmdt_url( 'apply' ) ); ?>">
					<span class="tmdt-story__icon"><?php echo tmdt_icon( 'game', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="tmdt-story__btn"><?php echo tmdt_icon( 'plus', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Trở thành Provider', 'woodmart-child' ); ?></span>
				</a>
				<?php foreach ( $tmdt_online as $tmdt_p ) : ?>
					<a class="tmdt-story" href="<?php echo esc_url( $tmdt_p['url'] ); ?>">
						<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="tmdt-story__tag"><?php echo esc_html( tmdt_service_label( $tmdt_p['type'] ) ); ?></span>
						<span class="tmdt-story__name"><i class="tmdt-dot"></i><?php echo esc_html( $tmdt_p['name'] ); ?></span>
					</a>
				<?php endforeach; ?>
				<button class="tmdt-scroller__next" type="button" data-scroll-next aria-label="<?php esc_attr_e( 'Xem tiếp', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevron', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
		</section>

		<section class="tmdt-block" aria-labelledby="tmdt-top-title">
			<header class="tmdt-block__head">
				<h2 id="tmdt-top-title"><?php esc_html_e( 'Nổi bật', 'woodmart-child' ); ?></h2>
			</header>
			<div class="tmdt-grid tmdt-grid--4">
				<?php
				foreach ( $tmdt_top as $tmdt_p ) {
					get_template_part( 'template-parts/card-provider', null, array( 'provider' => $tmdt_p, 'tone' => 'vip' ) );
				}
				?>
			</div>
		</section>

		<section class="tmdt-block" aria-labelledby="tmdt-new-title">
			<header class="tmdt-block__head">
				<h2 id="tmdt-new-title"><?php esc_html_e( 'Mới tham gia', 'woodmart-child' ); ?></h2>
				<a class="tmdt-pill" href="<?php echo esc_url( tmdt_url( 'partners' ) ); ?>"><?php esc_html_e( 'Xem thêm', 'woodmart-child' ); ?></a>
			</header>
			<div class="tmdt-grid tmdt-grid--5">
				<?php
				foreach ( $tmdt_new as $tmdt_p ) {
					get_template_part( 'template-parts/card-provider', null, array( 'provider' => $tmdt_p, 'tone' => 'new' ) );
				}
				?>
			</div>
		</section>

		<section class="tmdt-block" aria-labelledby="tmdt-hot-title">
			<header class="tmdt-block__head">
				<h2 id="tmdt-hot-title"><?php esc_html_e( 'Được thuê nhiều', 'woodmart-child' ); ?></h2>
				<a class="tmdt-pill" href="<?php echo esc_url( add_query_arg( 'sap-xep', 'reviews', tmdt_url( 'partners' ) ) ); ?>"><?php echo tmdt_icon( 'filter', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Lọc', 'woodmart-child' ); ?></a>
			</header>
			<div class="tmdt-grid tmdt-grid--5">
				<?php
				foreach ( $tmdt_hot as $tmdt_p ) {
					get_template_part( 'template-parts/card-provider', null, array( 'provider' => $tmdt_p ) );
				}
				?>
			</div>
			<div class="tmdt-more">
				<a class="tmdt-btn tmdt-btn--outline" href="<?php echo esc_url( tmdt_url( 'partners' ) ); ?>"><?php esc_html_e( 'Xem thêm', 'woodmart-child' ); ?></a>
			</div>
		</section>
	</div>
</div>
<?php
get_footer( 'tmdt' );
