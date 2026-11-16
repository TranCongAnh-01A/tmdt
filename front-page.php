<?php
/**
 * Trang chủ: cột game bên trái + banner (kèm dòng "vừa thuê"), Đang online, Nổi bật (lọc Partner/Coach),
 * Editor & Highlight, Được thuê nhiều nhất.
 *
 * Chữ trên banner sửa ở Giao diện → Tùy biến → GGStudio. Provider lấy từ mục Provider trong admin.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_by_rating = tmdt_all_providers( 'rating' );
$tmdt_hot       = tmdt_all_providers( 'reviews', 10 );
$tmdt_editors   = tmdt_get_providers( 'editor', array( 'sort' => 'rating', 'limit' => 5 ) );
$tmdt_stats     = tmdt_site_stats();
$tmdt_ticker    = tmdt_demo_ticker();
$tmdt_online    = array_values(
	array_filter(
		tmdt_all_providers( 'reviews' ),
		function ( $p ) {
			return $p['online'];
		}
	)
);

// Khối "Nổi bật": 4 người điểm cao nhất của mỗi bộ lọc (Tất cả / Partner / Coach). Gộp lại, mỗi thẻ ghi nó thuộc bộ lọc nào.
$tmdt_featured = array();
$tmdt_filters  = array(
	'all'     => $tmdt_by_rating,
	'partner' => tmdt_get_providers( 'partner', array( 'sort' => 'rating' ) ),
	'coach'   => tmdt_get_providers( 'coach', array( 'sort' => 'rating' ) ),
);
foreach ( $tmdt_filters as $tmdt_key => $tmdt_list ) {
	foreach ( array_slice( $tmdt_list, 0, 4 ) as $tmdt_p ) {
		if ( ! isset( $tmdt_featured[ $tmdt_p['id'] ] ) ) {
			$tmdt_featured[ $tmdt_p['id'] ] = array(
				'provider' => $tmdt_p,
				'groups'   => array(),
			);
		}
		$tmdt_featured[ $tmdt_p['id'] ]['groups'][] = $tmdt_key;
	}
}

// Ảnh lớn trên banner: người điểm cao nhất đang online.
$tmdt_spot = null;
foreach ( $tmdt_by_rating as $tmdt_p ) {
	if ( $tmdt_p['online'] && $tmdt_p['thumb_id'] ) {
		$tmdt_spot = $tmdt_p;
		break;
	}
}

$tmdt_more = max( 0, $tmdt_stats['providers'] - count( $tmdt_hot ) );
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
		<section class="tmdt-hero" aria-labelledby="tmdt-hero-title">
			<div class="tmdt-hero__grid">
				<div class="tmdt-hero__text">
					<?php if ( tmdt_option( 'tmdt_hero_kicker' ) ) : ?>
						<p class="tmdt-hero__kicker"><span class="tmdt-hero__pulse" aria-hidden="true"></span><?php echo esc_html( tmdt_option( 'tmdt_hero_kicker' ) ); ?></p>
					<?php endif; ?>
					<h1 id="tmdt-hero-title">
						<span><?php echo esc_html( tmdt_option( 'tmdt_hero_line1' ) ); ?></span>
						<strong><?php echo esc_html( tmdt_option( 'tmdt_hero_line2' ) ); ?></strong>
					</h1>
					<p class="tmdt-hero__lead"><?php echo esc_html( tmdt_option( 'tmdt_hero_lead' ) ); ?></p>
					<div class="tmdt-hero__actions">
						<a class="tmdt-btn tmdt-btn--primary" href="<?php echo esc_url( tmdt_url( 'partners' ) ); ?>"><?php echo tmdt_icon( 'game', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Thuê ngay hôm nay', 'woodmart-child' ); ?></a>
						<a class="tmdt-btn tmdt-btn--white" href="<?php echo esc_url( tmdt_url( 'apply' ) ); ?>"><?php echo tmdt_icon( 'users', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Trở thành Provider', 'woodmart-child' ); ?></a>
					</div>
					<dl class="tmdt-hero__stats">
						<div>
							<dt><?php echo esc_html( number_format_i18n( $tmdt_stats['providers'] ) ); ?></dt>
							<dd><?php esc_html_e( 'Provider đang hoạt động', 'woodmart-child' ); ?></dd>
						</div>
						<div>
							<dt><?php echo esc_html( number_format_i18n( $tmdt_stats['rating'], 2 ) ); ?> <span aria-hidden="true">★</span></dt>
							<dd><?php esc_html_e( 'Điểm đánh giá trung bình', 'woodmart-child' ); ?></dd>
						</div>
						<div>
							<dt><?php echo esc_html( number_format_i18n( $tmdt_stats['games'] ) ); ?></dt>
							<dd><?php esc_html_e( 'Game đang hỗ trợ', 'woodmart-child' ); ?></dd>
						</div>
					</dl>
				</div>

				<?php if ( $tmdt_spot ) : ?>
					<a class="tmdt-hero__spot" href="<?php echo esc_url( $tmdt_spot['url'] ); ?>">
						<?php echo tmdt_photo( $tmdt_spot, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="tmdt-hero__spotcard">
							<span class="tmdt-hero__spoticon"><?php echo tmdt_icon( 'shield', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="tmdt-hero__spotname">
								<b><?php echo esc_html( $tmdt_spot['name'] ); ?></b>
								<small><?php echo esc_html( trim( tmdt_service_label( $tmdt_spot['type'] ) . ' · ' . $tmdt_spot['game_name'], ' ·' ) ); ?></small>
							</span>
							<span class="tmdt-hero__spotstate"><?php esc_html_e( 'Online', 'woodmart-child' ); ?></span>
						</span>
					</a>
				<?php endif; ?>
			</div>

			<?php if ( $tmdt_ticker ) : ?>
				<div class="tmdt-ticker" role="region" aria-label="<?php esc_attr_e( 'Đơn thuê vừa đặt', 'woodmart-child' ); ?>">
					<span class="tmdt-ticker__badge"><span class="tmdt-hero__pulse" aria-hidden="true"></span><?php esc_html_e( 'Đơn thuê vừa đặt:', 'woodmart-child' ); ?></span>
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
					<a class="tmdt-ticker__more" href="<?php echo esc_url( tmdt_url( 'ranking' ) ); ?>"><?php esc_html_e( 'Xem tất cả', 'woodmart-child' ); ?></a>
				</div>
			<?php endif; ?>
		</section>

		<?php if ( $tmdt_online ) : ?>
			<section class="tmdt-block" aria-labelledby="tmdt-online-title">
				<header class="tmdt-block__head">
					<span class="tmdt-block__icon tmdt-block__icon--green"><?php echo tmdt_icon( 'users', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="tmdt-block__title">
						<h2 id="tmdt-online-title"><?php esc_html_e( 'Đang online', 'woodmart-child' ); ?></h2>
						<p><?php esc_html_e( 'Nhắn tin ngay, thường trả lời trong vài phút', 'woodmart-child' ); ?></p>
					</div>
					<a class="tmdt-block__more" href="<?php echo esc_url( add_query_arg( 'online', '1', tmdt_url( 'partners' ) ) ); ?>"><?php esc_html_e( 'Xem thêm', 'woodmart-child' ); ?><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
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
		<?php endif; ?>

		<section class="tmdt-block" aria-labelledby="tmdt-top-title" data-feature>
			<header class="tmdt-block__head">
				<span class="tmdt-block__icon tmdt-block__icon--amber"><?php echo tmdt_icon( 'crown', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="tmdt-block__title">
					<h2 id="tmdt-top-title"><?php esc_html_e( 'Nổi bật nhất hôm nay', 'woodmart-child' ); ?></h2>
					<p><?php esc_html_e( 'Điểm đánh giá cao nhất từ cộng đồng', 'woodmart-child' ); ?></p>
				</div>
				<div class="tmdt-segment" role="group" aria-label="<?php esc_attr_e( 'Lọc khối nổi bật', 'woodmart-child' ); ?>">
					<button type="button" class="is-active" aria-pressed="true" data-feature-filter="all"><?php esc_html_e( 'Tất cả', 'woodmart-child' ); ?></button>
					<button type="button" aria-pressed="false" data-feature-filter="coach"><?php esc_html_e( 'Coach', 'woodmart-child' ); ?></button>
					<button type="button" aria-pressed="false" data-feature-filter="partner"><?php esc_html_e( 'Partner', 'woodmart-child' ); ?></button>
				</div>
			</header>
			<div class="tmdt-grid tmdt-grid--feature">
				<?php
				foreach ( $tmdt_featured as $tmdt_f ) {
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

		<?php if ( $tmdt_editors ) : ?>
			<section class="tmdt-block" aria-labelledby="tmdt-editor-title">
				<header class="tmdt-block__head">
					<span class="tmdt-block__icon tmdt-block__icon--purple"><?php echo tmdt_icon( 'clapper', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="tmdt-block__title">
						<h2 id="tmdt-editor-title"><?php esc_html_e( 'Editor & Highlight', 'woodmart-child' ); ?></h2>
						<p><?php esc_html_e( 'Dựng montage, clip ngắn TikTok/Reels, video phân tích trận đấu', 'woodmart-child' ); ?></p>
					</div>
					<a class="tmdt-block__more" href="<?php echo esc_url( tmdt_url( 'editors' ) ); ?>"><?php esc_html_e( 'Xem thêm', 'woodmart-child' ); ?><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</header>
				<div class="tmdt-grid tmdt-grid--editor">
					<?php
					foreach ( $tmdt_editors as $tmdt_p ) {
						get_template_part( 'template-parts/card-provider', null, array( 'provider' => $tmdt_p, 'variant' => 'editor' ) );
					}
					?>
				</div>
			</section>
		<?php endif; ?>

		<section class="tmdt-block" aria-labelledby="tmdt-hot-title">
			<header class="tmdt-block__head">
				<span class="tmdt-block__icon"><?php echo tmdt_icon( 'chart', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="tmdt-block__title">
					<h2 id="tmdt-hot-title"><?php esc_html_e( 'Được thuê nhiều nhất', 'woodmart-child' ); ?></h2>
					<p><?php esc_html_e( 'Được cộng đồng tin tưởng và đặt lịch liên tục', 'woodmart-child' ); ?></p>
				</div>
			</header>
			<div class="tmdt-grid tmdt-grid--5">
				<?php
				foreach ( $tmdt_hot as $tmdt_p ) {
					get_template_part( 'template-parts/card-provider', null, array( 'provider' => $tmdt_p ) );
				}
				?>
			</div>
			<div class="tmdt-more">
				<a class="tmdt-btn tmdt-btn--white tmdt-more__btn" href="<?php echo esc_url( add_query_arg( 'sap-xep', 'reviews', tmdt_url( 'partners' ) ) ); ?>">
					<?php
					/* translators: %s: số Provider còn lại */
					echo esc_html( $tmdt_more ? sprintf( __( 'Xem thêm %s Provider khác', 'woodmart-child' ), number_format_i18n( $tmdt_more ) ) : __( 'Xem tất cả', 'woodmart-child' ) );
					?>
					<?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</section>
	</div>
</div>
<?php
get_footer( 'tmdt' );
