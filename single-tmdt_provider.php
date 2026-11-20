<?php
/**
 * Hồ sơ một Provider (dùng chung Player, Coach, Editor): dải đầu theo màu dịch vụ,
 * cột trái (ảnh + khung đặt đơn, dính khi cuộn), cột phải (giới thiệu, minh chứng, đánh giá).
 * Mỗi hành động chỉ có một chỗ chính: Trò chuyện ở dải đầu (không có với Editor), Đặt đơn / Đặt lịch / Kết nối
 * mở popup thanh toán (template-parts/checkout.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

while ( have_posts() ) :
	the_post();

	$tmdt_p       = tmdt_format_provider( get_post() );
	$tmdt_stats   = tmdt_demo_profile_stats( $tmdt_p );
	$tmdt_reviews = tmdt_demo_reviews( $tmdt_p );
	// Hồ sơ của Provider thật (tự sửa ở "Hồ sơ Provider"): chỉ dữ liệu họ nhập, không dùng ảnh/video mẫu. Hồ sơ mẫu giữ nguyên.
	$tmdt_own = tmdt_provider_is_real( $tmdt_p['id'] );
	if ( $tmdt_own ) {
		// Ảnh sản phẩm và minh chứng cũng đính kèm bài nên phải loại khỏi khung ảnh hồ sơ.
		$tmdt_skip    = array_merge( tmdt_profile_ids( $tmdt_p['id'], '_tmdt_proofs' ), tmdt_profile_ids( $tmdt_p['id'], '_tmdt_work_ids' ) );
		$tmdt_gallery = array_slice( array_values( array_diff( tmdt_provider_gallery( $tmdt_p, 40 ), $tmdt_skip ) ), 0, 5 );
	} else {
		$tmdt_gallery = tmdt_provider_gallery( $tmdt_p, 5 ); // Chỉ ảnh của chính Provider này.
	}
	// Đủ 5 ô: ảnh thật trước; thiếu thì lấy thêm góc nhìn khác (toàn thân, khuôn mặt...) của chính ảnh đại diện.
	$tmdt_shots = array();
	foreach ( $tmdt_gallery as $tmdt_img ) {
		$tmdt_shots[] = array( $tmdt_img, '' );
	}
	foreach ( array( 'full', 'face', 'mid', 'low' ) as $tmdt_view ) {
		if ( count( $tmdt_shots ) >= 5 || ! $tmdt_gallery ) {
			break;
		}
		$tmdt_shots[] = array( $tmdt_gallery[0], $tmdt_view );
	}
	$tmdt_games   = wp_get_object_terms( $tmdt_p['id'], 'tmdt_game' );
	$tmdt_games   = is_wp_error( $tmdt_games ) ? array() : $tmdt_games;
	$tmdt_all     = tmdt_get_games();
	$tmdt_editor  = 'editor' === $tmdt_p['type'];
	$tmdt_coach   = 'coach' === $tmdt_p['type'];
	$tmdt_cta     = $tmdt_editor ? __( 'Kết nối', 'woodmart-child' ) : ( $tmdt_coach ? __( 'Đặt lịch', 'woodmart-child' ) : __( 'Đặt đơn', 'woodmart-child' ) );
	// Minh chứng rank: ảnh chụp màn hình rank trong Thư viện (tools/seed-proof-works.php); chưa có thì dùng ảnh minh họa.
	if ( $tmdt_own ) {
		$tmdt_proof = array_slice( tmdt_profile_ids( $tmdt_p['id'], '_tmdt_proofs' ), 0, 3 );
	} else {
		$tmdt_proof = tmdt_seed_media( array( 'proof-1', 'proof-2', 'proof-3' ) );
		$tmdt_proof = $tmdt_proof ? $tmdt_proof : array_slice( array_reverse( tmdt_demo_gallery( $tmdt_p, 5 ) ), 0, 3 );
	}
	?>
	<div class="tmdt-wrap tmdt-profile tmdt-profile--<?php echo esc_attr( $tmdt_p['type'] ); ?>">
		<header class="tmdt-profile__band">
			<div class="tmdt-profile__who">
				<span class="tmdt-avatar-wrap">
					<?php echo tmdt_photo( $tmdt_p, 'tmdt-avatar tmdt-avatar--xl' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo $tmdt_p['online'] ? '<i class="tmdt-dot"></i>' : ''; ?>
				</span>
				<div>
					<h1><?php echo esc_html( $tmdt_p['name'] ); ?></h1>
					<span class="tmdt-idtag"><b>ID</b> <?php echo esc_html( 10000000 + $tmdt_p['id'] * 7919 ); ?></span>
					<span class="tmdt-profile__tags">
						<span class="tmdt-chip tmdt-chip--glass"><?php echo esc_html( tmdt_service_label( $tmdt_p['type'] ) ); ?></span>
						<?php if ( $tmdt_coach && $tmdt_p['rank'] ) : ?>
							<span class="tmdt-chip tmdt-chip--glass tmdt-chip--strong"><?php echo esc_html( $tmdt_p['rank'] ); ?></span>
						<?php endif; ?>
						<?php if ( $tmdt_coach && $tmdt_p['role'] ) : ?>
							<span class="tmdt-chip tmdt-chip--glass"><?php echo esc_html( $tmdt_p['role'] ); ?></span>
						<?php endif; ?>
						<?php if ( $tmdt_p['verified'] ) : ?>
							<span class="tmdt-chip tmdt-chip--glass"><?php echo tmdt_icon( 'shield', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $tmdt_coach ? esc_html__( 'Đã thẩm định rank', 'woodmart-child' ) : esc_html__( 'Đã xác minh', 'woodmart-child' ); ?></span>
						<?php endif; ?>
						<?php if ( ! $tmdt_coach ) : ?>
							<?php foreach ( array_slice( $tmdt_p['styles'], 0, 4 ) as $tmdt_s ) : ?>
								<span class="tmdt-chip tmdt-chip--glass"><?php echo esc_html( $tmdt_s ); ?></span>
							<?php endforeach; ?>
						<?php endif; ?>
					</span>
				</div>
			</div>

			<div class="tmdt-profile__side">
				<dl class="tmdt-profile__stats">
					<div><dt><?php esc_html_e( 'Theo dõi', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( number_format_i18n( $tmdt_stats['following'] ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Người hâm mộ', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( number_format_i18n( $tmdt_stats['fans'] ) ); ?></dd></div>
					<div><dt><?php echo $tmdt_editor ? esc_html__( 'Lượt kết nối', 'woodmart-child' ) : esc_html__( 'Đặt đơn', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( number_format_i18n( $tmdt_stats['orders'] ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Tỷ lệ hoàn thành', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( $tmdt_stats['complete'] ); ?>%</dd></div>
					<div><dt><?php esc_html_e( 'Điểm đánh giá', 'woodmart-child' ); ?></dt><dd><?php echo tmdt_icon( 'star', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( number_format_i18n( $tmdt_p['rating'], 2 ) ); ?></dd></div>
				</dl>
				<div class="tmdt-profile__actions">
					<button class="tmdt-btn tmdt-btn--primary" type="button" data-follow aria-pressed="false">
						<?php echo tmdt_icon( 'heart', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span data-follow-label data-on="<?php esc_attr_e( 'Đang theo dõi', 'woodmart-child' ); ?>"><?php esc_html_e( 'Theo dõi', 'woodmart-child' ); ?></span>
					</button>
					<?php // Editor: phải Kết nối (trả phí) mới chat được, nên không có nút Trò chuyện riêng. ?>
					<?php if ( ! $tmdt_editor ) : ?>
						<button class="tmdt-btn tmdt-btn--primary" type="button" data-chat-open>
							<?php echo tmdt_icon( 'message', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php esc_html_e( 'Trò chuyện', 'woodmart-child' ); ?>
						</button>
					<?php endif; ?>
					<a class="tmdt-btn tmdt-btn--white tmdt-profile__cta" href="#dat-don" data-checkout="<?php echo (int) $tmdt_p['id']; ?>"><?php echo esc_html( $tmdt_cta ); ?></a>
				</div>
			</div>
		</header>

		<div class="tmdt-profile__cols">
			<aside class="tmdt-profile__left">
				<div class="tmdt-panel tmdt-panel--flush tmdt-gallery" data-gallery>
					<div class="tmdt-gallery__main">
						<?php foreach ( $tmdt_shots as $tmdt_i => $tmdt_shot ) : ?>
							<img src="<?php echo esc_url( wp_get_attachment_image_url( $tmdt_shot[0], 'large' ) ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: 1: tên, 2: số thứ tự */ __( 'Ảnh %2$d của %1$s', 'woodmart-child' ), $tmdt_p['name'], $tmdt_i + 1 ) ); ?>" data-gallery-item="<?php echo (int) $tmdt_i; ?>"<?php echo $tmdt_shot[1] ? ' data-view="' . esc_attr( $tmdt_shot[1] ) . '"' : ''; ?><?php echo $tmdt_i ? ' hidden' : ''; ?>>
						<?php endforeach; ?>
						<span class="tmdt-gallery__tag"><?php echo esc_html( tmdt_service_label( $tmdt_p['type'] ) ); ?></span>
					</div>
					<?php if ( count( $tmdt_shots ) > 1 ) : ?>
					<div class="tmdt-gallery__thumbs">
						<?php foreach ( $tmdt_shots as $tmdt_i => $tmdt_shot ) : ?>
							<button type="button" class="<?php echo $tmdt_i ? '' : 'is-active'; ?>" data-gallery-thumb="<?php echo (int) $tmdt_i; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: số thứ tự */ __( 'Xem ảnh %d', 'woodmart-child' ), $tmdt_i + 1 ) ); ?>">
								<img src="<?php echo esc_url( wp_get_attachment_image_url( $tmdt_shot[0], 'medium_large' ) ); ?>" alt="" loading="lazy"<?php echo $tmdt_shot[1] ? ' data-view="' . esc_attr( $tmdt_shot[1] ) . '"' : ''; ?>>
							</button>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
					<p class="tmdt-gallery__meta"><span><?php esc_html_e( 'Ngày tham gia', 'woodmart-child' ); ?></span><b><?php echo esc_html( $tmdt_stats['joined'] ); ?></b></p>
				</div>

				<section class="tmdt-panel tmdt-booking" id="dat-don">
					<?php if ( $tmdt_editor ) : ?>
						<h2 class="tmdt-panel__title"><?php esc_html_e( 'Kết nối với Editor', 'woodmart-child' ); ?></h2>
						<p class="tmdt-booking__fee">
							<?php echo tmdt_diamonds( tmdt_editor_connect_fee(), 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<small><?php esc_html_e( 'mỗi lần · mở chat 1 giờ', 'woodmart-child' ); ?></small>
						</p>
						<ol class="tmdt-booking__steps">
							<?php // Các bước sửa ở Trang "Dịch vụ Editor" (khối Dải đầu trang), tmdt_rent_steps(). ?>
							<?php foreach ( tmdt_rent_steps( 'editor' ) as $tmdt_step ) : ?>
								<li><?php echo esc_html( $tmdt_step['title'] ); ?></li>
							<?php endforeach; ?>
						</ol>
						<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="button" data-checkout="<?php echo (int) $tmdt_p['id']; ?>"><?php echo esc_html( $tmdt_cta ); ?></button>
						<p class="tmdt-hint"><?php esc_html_e( 'Kết nối mở phiên chat 1 giờ để trao đổi yêu cầu dựng clip.', 'woodmart-child' ); ?></p>
					<?php else : ?>
						<?php if ( $tmdt_coach ) : ?>
							<h2 class="tmdt-panel__title"><?php esc_html_e( 'Hình thức', 'woodmart-child' ); ?></h2>
							<?php // Dạng tích chọn (radio): mỗi lựa chọn một dòng gọn, mô tả dài nằm ở trang Thuê Coach và trong title khi rê chuột. ?>
							<div class="tmdt-modepick" role="radiogroup" aria-label="<?php esc_attr_e( 'Chọn hình thức', 'woodmart-child' ); ?>">
								<?php // 2 bước đầu ở Trang "Thuê Coach" (khối Dải đầu trang) là 2 hình thức, tmdt_rent_steps(). ?>
								<?php foreach ( array_slice( tmdt_rent_steps( 'coach' ), 0, 2 ) as $tmdt_k => $tmdt_step ) : ?>
									<?php $tmdt_i = $tmdt_k + 1; ?>
									<label class="tmdt-modepick__item" title="<?php echo esc_attr( $tmdt_step['text'] ); ?>">
										<input type="radio" name="hinh-thuc" value="<?php echo (int) $tmdt_i; ?>"<?php checked( 1, $tmdt_i ); ?>>
										<span class="tmdt-modepick__tick" aria-hidden="true"><?php echo tmdt_icon( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										<strong><?php echo esc_html( $tmdt_step['title'] ); ?></strong>
									</label>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<?php // Chỉ Coach chọn game (thuê theo game). Player thuê tự do, game hai bên tự thỏa thuận qua chat. ?>
						<?php if ( $tmdt_coach ) : ?>
						<h2 class="tmdt-panel__title"><?php esc_html_e( 'Chọn game', 'woodmart-child' ); ?></h2>
						<div class="tmdt-gamepick" role="radiogroup" aria-label="<?php esc_attr_e( 'Chọn game', 'woodmart-child' ); ?>">
							<?php foreach ( $tmdt_games as $tmdt_i => $tmdt_g ) : ?>
								<?php $tmdt_short = isset( $tmdt_all[ $tmdt_g->slug ] ) ? $tmdt_all[ $tmdt_g->slug ]['short'] : strtoupper( $tmdt_g->slug ); ?>
								<button type="button" role="radio" class="tmdt-gamepick__item<?php echo $tmdt_i ? '' : ' is-active'; ?>" aria-checked="<?php echo $tmdt_i ? 'false' : 'true'; ?>" data-gamepick="<?php echo esc_attr( $tmdt_g->name ); ?>" style="--gh: <?php echo (int) ( absint( crc32( $tmdt_g->slug ) ) % 360 ); ?>">
									<?php $tmdt_icon = tmdt_game_icon_url( $tmdt_g->slug ); ?>
									<?php if ( $tmdt_icon ) : ?>
										<img class="tmdt-gamepick__icon" src="<?php echo esc_url( $tmdt_icon ); ?>" alt="" loading="lazy" decoding="async">
									<?php else : ?>
										<span class="tmdt-gamepick__short"><?php echo esc_html( $tmdt_short ); ?></span>
									<?php endif; ?>
									<span class="tmdt-gamepick__name"><?php echo esc_html( $tmdt_g->name ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
						<?php endif; ?>
						<div class="tmdt-orderline">
							<div>
								<?php if ( $tmdt_coach ) : ?>
									<h2 data-gamepick-name><?php echo esc_html( $tmdt_p['game_name'] ); ?></h2>
								<?php else : ?>
									<h2><?php esc_html_e( 'Thuê theo giờ', 'woodmart-child' ); ?></h2>
								<?php endif; ?>
								<p class="tmdt-orderline__price"><?php echo tmdt_price_html( $tmdt_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							</div>
							<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="button" data-checkout="<?php echo (int) $tmdt_p['id']; ?>"><?php echo esc_html( $tmdt_cta ); ?></button>
						</div>
						<p class="tmdt-hint">
							<?php
							echo $tmdt_coach
								? esc_html__( 'Nhắn tin với Coach để chốt giờ trước, rồi bấm Đặt lịch để thanh toán bằng kim cương. Coach không chơi hộ.', 'woodmart-child' )
								: esc_html__( 'Nhắn tin để chốt giờ chơi trước, rồi bấm Đặt đơn để thanh toán bằng kim cương.', 'woodmart-child' );
							?>
						</p>
					<?php endif; ?>
				</section>
			</aside>

			<div class="tmdt-profile__right">
				<section class="tmdt-panel">
					<h2 class="tmdt-panel__title"><?php esc_html_e( 'Thông tin cá nhân', 'woodmart-child' ); ?></h2>
					<?php if ( $tmdt_p['bio'] ) : ?>
						<p class="tmdt-profile__bio"><?php echo esc_html( $tmdt_p['bio'] ); ?></p>
					<?php else : ?>
						<?php
						/* translators: %s: tên */
						get_template_part( 'template-parts/empty-state', null, array( 'text' => sprintf( __( '%s chưa chia sẻ thông tin gì.', 'woodmart-child' ), $tmdt_p['name'] ) ) );
						?>
					<?php endif; ?>
					<dl class="tmdt-facts">
						<?php if ( $tmdt_own ) : // Provider thật: đúng giá trị họ nhập, chưa nhập thì "Chưa cập nhật". ?>
							<?php
							$tmdt_days_txt  = tmdt_profile_days_label( tmdt_profile_days( $tmdt_p['id'] ) );
							$tmdt_hours_txt = tmdt_profile_hours_label( $tmdt_p['id'] );
							$tmdt_none      = __( 'Chưa cập nhật', 'woodmart-child' );
							?>
							<div><dt><?php esc_html_e( 'Chu kỳ nhận:', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( '' !== $tmdt_days_txt ? $tmdt_days_txt : $tmdt_none ); ?></dd></div>
							<div><dt><?php esc_html_e( 'Thời gian nhận:', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( '' !== $tmdt_hours_txt ? $tmdt_hours_txt : $tmdt_none ); ?></dd></div>
						<?php elseif ( ! $tmdt_editor ) : ?>
							<div><dt><?php esc_html_e( 'Chu kỳ nhận:', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( $tmdt_stats['schedule'] ); ?></dd></div>
							<div><dt><?php esc_html_e( 'Thời gian nhận:', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( $tmdt_stats['hours'] ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $tmdt_editor && $tmdt_p['rank'] ) : // Player không hiện Rank/Vị trí; Coach hiện ở dải đầu. ?>
							<div><dt><?php esc_html_e( 'Rank:', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( $tmdt_p['rank'] ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $tmdt_editor && $tmdt_p['role'] ) : ?>
							<div><dt><?php esc_html_e( 'Vị trí:', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( $tmdt_p['role'] ); ?></dd></div>
						<?php endif; ?>
						<div><dt><?php esc_html_e( 'Nhận game:', 'woodmart-child' ); ?></dt><dd class="tmdt-chips"><?php foreach ( $tmdt_own ? array_values( array_intersect( $tmdt_p['game_names'], array_values( tmdt_profile_games() ) ) ) : $tmdt_p['game_names'] as $tmdt_n ) : ?><span class="tmdt-chip tmdt-chip--soft"><?php echo esc_html( $tmdt_n ); ?></span><?php endforeach; ?></dd></div>
					</dl>
				</section>

				<?php // Player không có mục ảnh: chỉ Editor (sản phẩm đã làm) và Coach (minh chứng rank). ?>
				<?php if ( $tmdt_editor || ( $tmdt_coach && ( ! $tmdt_own || $tmdt_proof ) ) ) : // Provider thật chưa thêm minh chứng: ẩn cả mục. ?>
				<section class="tmdt-panel">
					<?php if ( $tmdt_editor ) : ?>
						<?php
						// Sản phẩm đã làm: hiện 5 cái đầu, nút "Xem tất cả" mở phần còn lại (assets/js/pages/profile.js).
						// 2 video + 3 ảnh trong Thư viện đứng đầu (tools/seed-proof-works.php), sau đó là ảnh minh họa, tổng 12.
						if ( $tmdt_own ) {
							$tmdt_works = tmdt_profile_ids( $tmdt_p['id'], '_tmdt_work_ids' );
							$tmdt_real  = count( $tmdt_works );
						} else {
							$tmdt_works = tmdt_seed_media( array( 'work-video-1', 'work-video-2', 'proof-1', 'proof-2', 'proof-3' ) );
							$tmdt_real  = count( $tmdt_works );
							$tmdt_works = array_slice( array_merge( $tmdt_works, array_reverse( tmdt_demo_gallery( $tmdt_p, 12 ) ) ), 0, 12 );
						}
						$tmdt_first = 5;
						?>
						<div class="tmdt-panel__head tmdt-works__head">
							<h2 class="tmdt-panel__title"><?php esc_html_e( 'Sản phẩm đã làm', 'woodmart-child' ); ?></h2>
							<?php if ( count( $tmdt_works ) > $tmdt_first ) : ?>
								<button class="tmdt-btn tmdt-btn--soft tmdt-btn--sm" type="button" aria-expanded="false" aria-controls="tmdt-works" data-works-toggle data-less="<?php esc_attr_e( 'Thu gọn', 'woodmart-child' ); ?>">
									<?php
									/* translators: %d: tổng số sản phẩm */
									echo esc_html( sprintf( __( 'Xem tất cả (%d)', 'woodmart-child' ), count( $tmdt_works ) ) );
									?>
								</button>
							<?php endif; ?>
						</div><?php if ( ! $tmdt_works ) : get_template_part( 'template-parts/empty-state', null, array( 'text' => __( 'Editor chưa thêm sản phẩm.', 'woodmart-child' ) ) ); else : // Provider thật chưa thêm sản phẩm nào. ?>

						<div class="tmdt-skillpics tmdt-skillpics--portfolio tmdt-works" id="tmdt-works">
							<?php
							foreach ( $tmdt_works as $tmdt_i => $tmdt_img ) :
								$tmdt_video = 0 === strpos( (string) get_post_mime_type( $tmdt_img ), 'video/' );
								?>
								<figure class="<?php echo $tmdt_i < $tmdt_real ? 'is-real' : ''; ?>"<?php echo $tmdt_i >= $tmdt_first ? ' hidden data-works-more' : ''; ?>>
									<?php if ( $tmdt_video ) : ?>
										<a class="tmdt-zoomable tmdt-zoomable--video" href="<?php echo esc_url( wp_get_attachment_url( $tmdt_img ) ); ?>" data-zoom="video" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: tên video */ __( 'Phát %s', 'woodmart-child' ), get_the_title( $tmdt_img ) ) ); ?>">
											<video src="<?php echo esc_url( wp_get_attachment_url( $tmdt_img ) ); ?>#t=0.5" preload="metadata" muted playsinline tabindex="-1" aria-hidden="true"></video>
											<span class="tmdt-zoomable__play" aria-hidden="true"><?php echo tmdt_icon( 'play', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										</a>
										<figcaption><?php esc_html_e( 'Video', 'woodmart-child' ); ?></figcaption>
									<?php else : ?>
										<a class="tmdt-zoomable" href="<?php echo esc_url( wp_get_attachment_url( $tmdt_img ) ); ?>" data-zoom="image" aria-label="<?php esc_attr_e( 'Phóng to ảnh', 'woodmart-child' ); ?>"><img src="<?php echo esc_url( wp_get_attachment_image_url( $tmdt_img, 'medium_large' ) ); ?>" alt="<?php echo esc_attr( get_post_meta( $tmdt_img, '_wp_attachment_image_alt', true ) ); ?>" loading="lazy"></a>
									<?php endif; ?>
								</figure>
							<?php endforeach; ?>
						</div><?php endif; ?>

					<?php elseif ( $tmdt_coach ) : ?>
						<h2 class="tmdt-panel__title"><?php esc_html_e( 'Minh chứng rank', 'woodmart-child' ); ?></h2>
						<?php $tmdt_labels = array( __( 'Hình 1', 'woodmart-child' ), __( 'Hình 2', 'woodmart-child' ), __( 'Hình 3', 'woodmart-child' ) ); ?>
						<div class="tmdt-skillpics tmdt-skillpics--proof">
							<?php foreach ( $tmdt_proof as $tmdt_i => $tmdt_img ) : ?>
								<figure>
									<a class="tmdt-zoomable" href="<?php echo esc_url( wp_get_attachment_url( $tmdt_img ) ); ?>" data-zoom="image" aria-label="<?php esc_attr_e( 'Phóng to ảnh', 'woodmart-child' ); ?>"><img src="<?php echo esc_url( wp_get_attachment_image_url( $tmdt_img, 'large' ) ); ?>" alt="<?php echo esc_attr( get_post_meta( $tmdt_img, '_wp_attachment_image_alt', true ) ); ?>" loading="lazy"></a>
									<figcaption><?php echo esc_html( $tmdt_labels[ $tmdt_i ] ); ?></figcaption>
								</figure>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</section>
				<?php // Khung phóng to ảnh / video (assets/js/pages/profile.js): giữa màn hình, gần đầy, video chỉ phát ở đây. ?>
				<dialog class="tmdt-zoom" data-zoom-dialog aria-label="<?php esc_attr_e( 'Xem phóng to', 'woodmart-child' ); ?>">
					<button class="tmdt-zoom__close" type="button" data-zoom-close aria-label="<?php esc_attr_e( 'Đóng', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'close', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					<div class="tmdt-zoom__stage" data-zoom-stage></div>
				</dialog>
				<?php endif; ?>

				<section class="tmdt-panel tmdt-panel--flush">
					<h2 class="tmdt-panel__title tmdt-panel__title--pad"><?php esc_html_e( 'Điểm đánh giá', 'woodmart-child' ); ?></h2>
					<div class="tmdt-scorebox">
						<dl>
							<?php foreach ( $tmdt_reviews['criteria'] as $tmdt_label => $tmdt_stars ) : ?>
								<div><dt><?php echo esc_html( $tmdt_label ); ?>:</dt><dd class="tmdt-stars" aria-label="<?php echo esc_attr( $tmdt_stars . '/5' ); ?>"><?php echo str_repeat( tmdt_icon( 'star', 18 ), (int) $tmdt_stars ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd></div>
							<?php endforeach; ?>
						</dl>
						<ul class="tmdt-chips">
							<?php foreach ( $tmdt_reviews['tags'] as $tmdt_tag => $tmdt_n ) : ?>
								<li class="tmdt-chip tmdt-chip--line"><?php echo esc_html( $tmdt_tag . ' (' . $tmdt_n . ')' ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
					<ol class="tmdt-reviews">
						<?php foreach ( $tmdt_reviews['items'] as $tmdt_r ) : ?>
							<li class="tmdt-review">
								<span class="tmdt-photo tmdt-photo--empty tmdt-avatar" aria-hidden="true"><?php echo esc_html( tmdt_initials( $tmdt_r['name'] ) ); ?></span>
								<div class="tmdt-review__body">
									<div class="tmdt-review__top">
										<div>
											<strong><?php echo esc_html( $tmdt_r['name'] ); ?></strong>
											<time><?php echo esc_html( $tmdt_r['time'] ); ?></time>
										</div>
										<div class="tmdt-review__score">
											<span class="tmdt-stars" aria-label="<?php echo esc_attr( $tmdt_r['stars'] . '/5' ); ?>"><?php echo str_repeat( tmdt_icon( 'star', 15 ), (int) $tmdt_r['stars'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
											<small>
												<?php
												/* translators: %d: số giờ */
												echo esc_html( sprintf( __( '(Hoàn thành trong %d giờ)', 'woodmart-child' ), $tmdt_r['done'] ) );
												?>
											</small>
										</div>
									</div>
									<?php if ( $tmdt_r['tags'] ) : ?>
										<ul class="tmdt-chips">
											<?php foreach ( $tmdt_r['tags'] as $tmdt_tag ) : ?>
												<li class="tmdt-chip tmdt-chip--line"><?php echo esc_html( $tmdt_tag ); ?></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
									<?php if ( $tmdt_r['text'] ) : ?>
										<p><?php echo esc_html( $tmdt_r['text'] ); ?></p>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				</section>
			</div>
		</div>

		<?php // Thanh nút dính dưới màn hình nhỏ: giá + nút chính + nhắn tin. Ẩn trên máy tính vì khung đặt đơn đã dính. ?>
		<div class="tmdt-profile__bar">
			<p class="tmdt-profile__bar-price"><?php echo tmdt_price_html( $tmdt_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php if ( ! $tmdt_editor ) : ?>
				<button class="tmdt-btn tmdt-btn--soft" type="button" data-chat-open aria-label="<?php esc_attr_e( 'Nhắn tin', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'message', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<?php endif; ?>
			<a class="tmdt-btn tmdt-btn--primary" href="#dat-don" data-checkout="<?php echo (int) $tmdt_p['id']; ?>"><?php echo esc_html( $tmdt_cta ); ?></a>
		</div>
	</div>
	<?php
endwhile;

get_footer( 'tmdt' );
