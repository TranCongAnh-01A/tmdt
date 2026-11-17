<?php
/**
 * Trang chủ: nơi tổng hợp 3 dịch vụ (Partner, Coach, Editor).
 * Thứ tự: banner (kèm dòng "vừa thuê") → 3 ô dịch vụ → Đang online → Nổi bật (lọc theo dịch vụ) →
 * Dịch vụ Editor → Cách hoạt động → Bảng xếp hạng tháng → Vì sao an toàn → Kêu gọi làm Provider.
 *
 * Chữ banner, hộp khuyến mãi, phí kết nối Editor sửa ở Giao diện → Tùy biến → GGStudio.
 * Provider, game lấy từ admin. Mỗi người chỉ xuất hiện một lần trong các khối trừ bảng xếp hạng.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_stats    = tmdt_site_stats();
$tmdt_ticker   = tmdt_demo_ticker();
$tmdt_ranking  = tmdt_home_ranking();

// Khối "Nổi bật": 4 người điểm cao nhất của mỗi bộ lọc. Gộp lại, mỗi thẻ ghi nó thuộc bộ lọc nào.
$tmdt_featured = array();
$tmdt_filters  = array(
	'all'     => tmdt_all_providers( 'rating' ),
	'partner' => tmdt_get_providers( 'partner', array( 'sort' => 'rating' ) ),
	'coach'   => tmdt_get_providers( 'coach', array( 'sort' => 'rating' ) ),
	'editor'  => tmdt_get_providers( 'editor', array( 'sort' => 'rating' ) ),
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
$tmdt_shown = array_keys( $tmdt_featured );

// Dịch vụ Editor: các Editor chưa xuất hiện ở khối "Nổi bật".
$tmdt_editors = array_slice(
	array_values(
		array_filter(
			tmdt_get_providers( 'editor', array( 'sort' => 'reviews' ) ),
			function ( $p ) use ( $tmdt_shown ) {
				return ! in_array( $p['id'], $tmdt_shown, true );
			}
		)
	),
	0,
	5
);
$tmdt_shown = array_merge( $tmdt_shown, wp_list_pluck( $tmdt_editors, 'id' ) );

// Đang online: người đang online chưa nằm trong khối "Nổi bật" và "Dịch vụ Editor".
$tmdt_online = array_values(
	array_filter(
		tmdt_all_providers( 'reviews' ),
		function ( $p ) use ( $tmdt_shown ) {
			return $p['online'] && ! in_array( $p['id'], $tmdt_shown, true );
		}
	)
);

// Thẻ bên phải banner xoay vòng giữa một Partner, một Coach và một Editor (người online, có ảnh, điểm cao nhất).
$tmdt_spots = array();
foreach ( array( 'partner', 'coach', 'editor' ) as $tmdt_type ) {
	foreach ( $tmdt_filters[ $tmdt_type ] as $tmdt_p ) {
		if ( $tmdt_p['online'] && $tmdt_p['thumb_id'] ) {
			$tmdt_spots[] = $tmdt_p;
			break;
		}
	}
}

// 3 ô dịch vụ. Chữ sửa ở Tùy biến → GGStudio: nội dung trang chủ.
$tmdt_cards = array();
foreach ( array(
	'partner' => array( 'partners', 'users', __( '/giờ', 'woodmart-child' ) ),
	'coach'   => array( 'coaches', 'cap', __( '/giờ', 'woodmart-child' ) ),
	'editor'  => array( 'editors', 'film', __( '/lần kết nối', 'woodmart-child' ) ),
) as $tmdt_type => $tmdt_def ) {
	$tmdt_cards[ $tmdt_type ] = array(
		'title' => tmdt_option( 'tmdt_svc_' . $tmdt_type . '_title' ),
		'sub'   => tmdt_option( 'tmdt_svc_' . $tmdt_type . '_sub' ),
		'text'  => tmdt_option( 'tmdt_svc_' . $tmdt_type . '_text' ),
		'btn'   => tmdt_option( 'tmdt_svc_' . $tmdt_type . '_btn' ),
		'url'   => tmdt_url( $tmdt_def[0] ),
		'icon'  => $tmdt_def[1],
		'unit'  => $tmdt_def[2],
	);
}

$tmdt_steps = array();
foreach ( array( 1 => 'gem', 2 => 'message', 3 => 'check' ) as $tmdt_n => $tmdt_icon ) {
	$tmdt_steps[] = array( $tmdt_icon, tmdt_option( 'tmdt_step' . $tmdt_n . '_title' ), tmdt_option( 'tmdt_step' . $tmdt_n . '_text' ) );
}

$tmdt_trust = array();
foreach ( array( 1 => 'shield', 2 => 'trophy', 3 => 'star' ) as $tmdt_n => $tmdt_icon ) {
	$tmdt_trust[] = array( $tmdt_icon, tmdt_option( 'tmdt_trust' . $tmdt_n . '_title' ), tmdt_option( 'tmdt_trust' . $tmdt_n . '_text' ) );
}

$tmdt_earn = array(
	array( 'users', $tmdt_cards['partner']['title'], tmdt_option( 'tmdt_earn1_text' ) ),
	array( 'cap', $tmdt_cards['coach']['title'], tmdt_option( 'tmdt_earn2_text' ) ),
	array( 'film', __( 'Editor', 'woodmart-child' ), tmdt_option( 'tmdt_earn3_text' ) ),
);
?>
<div class="tmdt-home">
	<?php
	get_template_part(
		'template-parts/game-sidebar',
		null,
		array(
			'base' => tmdt_url( 'partners' ),
			'home' => true,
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

				<?php if ( $tmdt_spots ) : ?>
					<div class="tmdt-hero__spots" data-rotator>
						<?php foreach ( $tmdt_spots as $tmdt_i => $tmdt_spot ) : ?>
							<a class="tmdt-hero__spot<?php echo 0 === $tmdt_i ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tmdt_spot['url'] ); ?>" data-rotator-item>
								<?php echo tmdt_photo( $tmdt_spot, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span class="tmdt-hero__spotcard">
									<span class="tmdt-hero__spoticon"><?php echo tmdt_icon( $tmdt_cards[ $tmdt_spot['type'] ]['icon'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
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

		<section class="tmdt-services" aria-label="<?php esc_attr_e( 'Ba dịch vụ', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_cards as $tmdt_type => $tmdt_c ) : ?>
				<?php
				$tmdt_faces = array_slice( $tmdt_filters[ $tmdt_type ], 0, 4 );
				$tmdt_rest  = max( 0, count( $tmdt_filters[ $tmdt_type ] ) - count( $tmdt_faces ) );
				?>
				<article class="tmdt-service tmdt-service--<?php echo esc_attr( $tmdt_type ); ?>">
					<header class="tmdt-service__head">
						<span class="tmdt-service__icon"><?php echo tmdt_icon( $tmdt_c['icon'], 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div>
							<h2><?php echo esc_html( $tmdt_c['title'] ); ?></h2>
							<p><?php echo esc_html( $tmdt_c['sub'] ); ?></p>
						</div>
						<span class="tmdt-service__mark" aria-hidden="true"><?php echo tmdt_icon( $tmdt_c['icon'], 120 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</header>
					<div class="tmdt-service__body">
						<p class="tmdt-service__text"><?php echo esc_html( $tmdt_c['text'] ); ?></p>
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
						<a class="tmdt-service__btn" href="<?php echo esc_url( $tmdt_c['url'] ); ?>"><?php echo esc_html( $tmdt_c['btn'] ); ?><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					</div>
				</article>
			<?php endforeach; ?>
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
					<button type="button" aria-pressed="false" data-feature-filter="partner"><?php esc_html_e( 'Partner', 'woodmart-child' ); ?></button>
					<button type="button" aria-pressed="false" data-feature-filter="coach"><?php esc_html_e( 'Coach', 'woodmart-child' ); ?></button>
					<button type="button" aria-pressed="false" data-feature-filter="editor"><?php esc_html_e( 'Editor', 'woodmart-child' ); ?></button>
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
						<h2 id="tmdt-editor-title"><?php esc_html_e( 'Dịch vụ Editor', 'woodmart-child' ); ?></h2>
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

		<section class="tmdt-block" aria-labelledby="tmdt-how-title">
			<header class="tmdt-block__head">
				<span class="tmdt-block__icon"><?php echo tmdt_icon( 'list', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="tmdt-block__title">
					<h2 id="tmdt-how-title"><?php esc_html_e( 'Cách hoạt động', 'woodmart-child' ); ?></h2>
					<p><?php esc_html_e( 'Ba bước, nhắn tin trước rồi mới trả tiền', 'woodmart-child' ); ?></p>
				</div>
			</header>
			<ol class="tmdt-steps">
				<?php foreach ( $tmdt_steps as $tmdt_i => $tmdt_step ) : ?>
					<li class="tmdt-step">
						<span class="tmdt-step__num"><?php echo (int) $tmdt_i + 1; ?></span>
						<span class="tmdt-step__icon"><?php echo tmdt_icon( $tmdt_step[0], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3><?php echo esc_html( $tmdt_step[1] ); ?></h3>
						<p><?php echo esc_html( $tmdt_step[2] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>

		<section class="tmdt-block" aria-labelledby="tmdt-rank-title">
			<header class="tmdt-block__head">
				<span class="tmdt-block__icon tmdt-block__icon--amber"><?php echo tmdt_icon( 'trophy', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="tmdt-block__title">
					<h2 id="tmdt-rank-title"><?php esc_html_e( 'Bảng xếp hạng tháng', 'woodmart-child' ); ?></h2>
					<p><?php esc_html_e( 'Top 3 tháng này: Partner, Coach theo kim cương nhận được; Editor theo lượt kết nối', 'woodmart-child' ); ?></p>
				</div>
				<a class="tmdt-block__more" href="<?php echo esc_url( tmdt_url( 'ranking' ) ); ?>"><?php esc_html_e( 'Xem đầy đủ', 'woodmart-child' ); ?><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</header>
			<div class="tmdt-toplists">
				<?php foreach ( $tmdt_ranking as $tmdt_type => $tmdt_rows ) : ?>
					<?php if ( ! $tmdt_rows ) { continue; } ?>
					<div class="tmdt-toplist tmdt-toplist--<?php echo esc_attr( $tmdt_type ); ?>">
						<h3><?php echo tmdt_icon( $tmdt_cards[ $tmdt_type ]['icon'], 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tmdt_cards[ $tmdt_type ]['title'] ); ?></h3>
						<ol>
							<?php foreach ( $tmdt_rows as $tmdt_i => $tmdt_row ) : ?>
								<li>
									<span class="tmdt-toplist__pos"><?php echo (int) $tmdt_i + 1; ?></span>
									<?php echo tmdt_photo( $tmdt_row['provider'], 'tmdt-avatar tmdt-avatar--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<a href="<?php echo esc_url( $tmdt_row['provider']['url'] ); ?>"><?php echo esc_html( $tmdt_row['provider']['name'] ); ?></a>
									<span class="tmdt-toplist__metric"><?php echo $tmdt_row['metric']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="tmdt-block" aria-labelledby="tmdt-trust-title">
			<header class="tmdt-block__head">
				<span class="tmdt-block__icon tmdt-block__icon--green"><?php echo tmdt_icon( 'shield', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="tmdt-block__title">
					<h2 id="tmdt-trust-title"><?php esc_html_e( 'Vì sao an toàn', 'woodmart-child' ); ?></h2>
					<p><?php esc_html_e( 'Người thuê và Provider đều được bảo vệ', 'woodmart-child' ); ?></p>
				</div>
			</header>
			<ul class="tmdt-trust">
				<?php foreach ( $tmdt_trust as $tmdt_t ) : ?>
					<li>
						<span class="tmdt-trust__icon"><?php echo tmdt_icon( $tmdt_t[0], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div>
							<h3><?php echo esc_html( $tmdt_t[1] ); ?></h3>
							<p><?php echo esc_html( $tmdt_t[2] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="tmdt-cta" aria-labelledby="tmdt-cta-title">
			<div class="tmdt-cta__text">
				<h2 id="tmdt-cta-title"><?php echo esc_html( tmdt_option( 'tmdt_cta_title' ) ); ?></h2>
				<p><?php echo esc_html( tmdt_option( 'tmdt_cta_text' ) ); ?></p>
				<a class="tmdt-btn tmdt-btn--white" href="<?php echo esc_url( tmdt_url( 'apply' ) ); ?>"><?php echo tmdt_icon( 'bolt', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Trở thành Provider', 'woodmart-child' ); ?></a>
			</div>
			<ul class="tmdt-cta__ways">
				<?php foreach ( $tmdt_earn as $tmdt_w ) : ?>
					<li>
						<span class="tmdt-cta__icon"><?php echo tmdt_icon( $tmdt_w[0], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<b><?php echo esc_html( $tmdt_w[1] ); ?></b>
						<span><?php echo esc_html( $tmdt_w[2] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	</div>
</div>
<?php
get_footer( 'tmdt' );
