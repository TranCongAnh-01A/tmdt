<?php
/**
 * Khối "Tài khoản: Đăng ký Provider" (tmdt/account-apply). HTML giữ như template-provider-apply.php cũ.
 *
 * Đơn đăng ký Provider (gửi thật tới admin-post.php?action=tmdt_apply, xử lý ở inc/provider-apply.php): chọn một hoặc
 * nhiều dịch vụ (mỗi dịch vụ một đơn), thông tin riêng cho Coach (minh chứng rank) và Editor (phong cách dựng; sản phẩm thêm sau ở "Hồ sơ Provider"), KYC, rồi gửi.
 * Phía trên form: thẻ trạng thái từng đơn (thanh 5 bước, lý do từ chối, ký hợp đồng, link hồ sơ).
 * Chữ, các bước và mô tả dịch vụ sửa trong khối.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_services = array(
	'partner' => array( 'users', tmdt_block_text( $attributes, 'partnerText' ), 'partnerText' ),
	'coach'   => array( 'target', tmdt_block_text( $attributes, 'coachText' ), 'coachText' ),
	'editor'  => array( 'film', tmdt_block_text( $attributes, 'editorText' ), 'editorText' ),
);
$tmdt_steps    = tmdt_block_items( $attributes, 'steps', array( 'text' => '' ) );
$tmdt_faces    = array_slice( tmdt_all_providers( 'rating' ), 0, 3 );
$tmdt_groups   = tmdt_game_groups();
$tmdt_games    = array();
foreach ( array_slice( $tmdt_groups, 1 ) as $tmdt_group ) {
	$tmdt_games += $tmdt_group['games'];
}
if ( ! $tmdt_games && $tmdt_groups ) {
	$tmdt_games = $tmdt_groups[0]['games'];
}
$tmdt_styles   = tmdt_editor_styles();
$tmdt_svc_note = tmdt_block_text( $attributes, 'svcNote' );

// Đơn của người đang xem, lỗi và dữ liệu cũ của lần gửi trước.
$tmdt_apps    = is_user_logged_in() ? tmdt_user_applications() : array();
$tmdt_state   = tmdt_auth_state();
$tmdt_old     = $tmdt_state['old'];
$tmdt_errs    = array_filter( array_map( 'strval', (array) $tmdt_state['errors'] ) );
$tmdt_avail   = array();
foreach ( array_keys( $tmdt_services ) as $tmdt_key ) {
	if ( ! tmdt_app_blocked( isset( $tmdt_apps[ $tmdt_key ] ) ? $tmdt_apps[ $tmdt_key ] : null ) ) {
		$tmdt_avail[] = $tmdt_key;
	}
}
$tmdt_checked = ( ! empty( $tmdt_old['services'] ) && is_array( $tmdt_old['services'] ) ) ? array_values( array_intersect( $tmdt_old['services'], $tmdt_avail ) ) : array_slice( $tmdt_avail, 0, 1 );
$tmdt_val     = function ( $key, $default = '' ) use ( $tmdt_old ) {
	return isset( $tmdt_old[ $key ] ) && is_scalar( $tmdt_old[ $key ] ) ? (string) $tmdt_old[ $key ] : $default;
};
$tmdt_balance = is_user_logged_in() ? tmdt_wallet_balance() : 0;
$tmdt_total_fee = 0;
foreach ( $tmdt_checked as $tmdt_c ) {
	$tmdt_total_fee += tmdt_app_fee( $tmdt_c );
}
$tmdt_picked  = ( ! empty( $tmdt_old['styles'] ) && is_array( $tmdt_old['styles'] ) ) ? $tmdt_old['styles'] : array();
$tmdt_sent    = isset( $_GET['tmdt_sent'] ) ? absint( $_GET['tmdt_sent'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$tmdt_signed  = isset( $_GET['tmdt_signed'] ) ? sanitize_key( wp_unslash( $_GET['tmdt_signed'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-apply' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="tmdt-panel">
		<div class="tmdt-apply__banner">
			<div class="tmdt-apply__text">
				<strong<?php echo tmdt_block_edit( 'bannerTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'bannerTitle' ) ); ?></strong>
				<span<?php echo tmdt_block_edit( 'bannerSub' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'bannerSub' ) ); ?></span>
			</div>
			<div class="tmdt-banner__faces" aria-hidden="true">
				<?php foreach ( $tmdt_faces as $tmdt_p ) : ?>
					<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endforeach; ?>
			</div>
		</div>
		<?php if ( $tmdt_steps ) : ?>
			<ol class="tmdt-steps" aria-label="<?php esc_attr_e( 'Các bước trở thành Provider', 'woodmart-child' ); ?>">
				<?php foreach ( $tmdt_steps as $tmdt_i => $tmdt_step ) : ?>
					<li class="<?php echo 0 === $tmdt_i ? 'is-current' : ''; ?>"><b><?php echo esc_html( $tmdt_i + 1 ); ?></b><span<?php echo tmdt_block_edit( 'steps.' . (int) $tmdt_i . '.text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_step['text'] ); ?></span></li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>

	<?php if ( $tmdt_sent ) : ?>
		<p class="tmdt-apply__notice tmdt-apply__notice--ok" role="status">
			<?php
			/* translators: %d: số đơn */
			echo esc_html( sprintf( _n( 'Đã gửi %d đơn. Admin sẽ xem ảnh KYC và duyệt; bạn theo dõi tiến độ ngay bên dưới.', 'Đã gửi %d đơn. Admin sẽ xem ảnh KYC và duyệt từng đơn; bạn theo dõi tiến độ ngay bên dưới.', $tmdt_sent, 'woodmart-child' ), $tmdt_sent ) );
			?>
		</p>
	<?php endif; ?>
	<?php if ( $tmdt_signed && in_array( $tmdt_signed, array_keys( $tmdt_services ), true ) ) : ?>
		<p class="tmdt-apply__notice tmdt-apply__notice--ok" role="status">
			<?php
			/* translators: %s: tên dịch vụ */
			echo esc_html( sprintf( __( 'Đã ký hợp đồng. Hồ sơ %s của bạn đã mở và xem được ngoài web.', 'woodmart-child' ), tmdt_service_label( $tmdt_signed ) ) );
			?>
		</p>
	<?php endif; ?>
	<?php if ( $tmdt_errs ) : ?>
		<div class="tmdt-apply__notice tmdt-apply__notice--error" role="alert">
			<strong><?php esc_html_e( 'Chưa gửi được:', 'woodmart-child' ); ?></strong>
			<ul>
				<?php foreach ( $tmdt_errs as $tmdt_err ) : ?>
					<li><?php echo esc_html( $tmdt_err ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ( $tmdt_apps ) : ?>
		<section class="tmdt-panel tmdt-appcards">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Đơn của bạn', 'woodmart-child' ); ?></h2>
			<?php foreach ( $tmdt_services as $tmdt_key => $tmdt_s ) : ?>
				<?php
				if ( empty( $tmdt_apps[ $tmdt_key ] ) ) {
					continue;
				}
				$tmdt_app      = $tmdt_apps[ $tmdt_key ];
				$tmdt_status   = tmdt_app_status( $tmdt_app->ID );
				$tmdt_progress = tmdt_app_progress( $tmdt_app->ID );
				$tmdt_prov_id  = (int) get_post_meta( $tmdt_app->ID, '_tmdt_app_provider_id', true );
				?>
				<article class="tmdt-appcard tmdt-appcard--<?php echo esc_attr( $tmdt_status ); ?>">
					<header class="tmdt-appcard__head">
						<strong><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></strong>
						<span class="tmdt-appcard__state"><?php echo esc_html( tmdt_app_status_label( $tmdt_status ) ); ?></span>
						<small>
							<?php
							/* translators: %s: ngày */
							echo esc_html( sprintf( __( 'Gửi ngày %s', 'woodmart-child' ), get_the_date( 'd/m/Y', $tmdt_app ) ) );
							?>
						</small>
					</header>
					<ol class="tmdt-steps" aria-label="<?php esc_attr_e( 'Tiến độ đơn', 'woodmart-child' ); ?>">
						<?php foreach ( $tmdt_steps as $tmdt_i => $tmdt_step ) : ?>
							<?php $tmdt_st = isset( $tmdt_progress[ $tmdt_i ] ) ? $tmdt_progress[ $tmdt_i ] : 'todo'; ?>
							<li class="is-<?php echo esc_attr( $tmdt_st ); ?>"<?php echo 'current' === $tmdt_st ? ' aria-current="step"' : ''; ?>><b><?php echo esc_html( $tmdt_i + 1 ); ?></b><span><?php echo esc_html( $tmdt_step['text'] ); ?></span></li>
						<?php endforeach; ?>
					</ol>

					<?php if ( 'pending' === $tmdt_status ) : ?>
						<p class="tmdt-hint"><?php esc_html_e( 'Admin đang xem đơn và ảnh KYC của bạn. Khi có kết quả, trạng thái sẽ đổi ở đây.', 'woodmart-child' ); ?></p>
					<?php elseif ( 'rejected' === $tmdt_status ) : ?>
						<p class="tmdt-appcard__reason"><b><?php esc_html_e( 'Lý do từ chối:', 'woodmart-child' ); ?></b> <?php echo esc_html( (string) get_post_meta( $tmdt_app->ID, '_tmdt_app_reason', true ) ); ?></p>
						<p class="tmdt-hint"><?php esc_html_e( 'Bạn có thể sửa thông tin và gửi lại đơn ở form bên dưới.', 'woodmart-child' ); ?></p>
					<?php elseif ( 'approved' === $tmdt_status ) : ?>
						<form class="tmdt-contract" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="tmdt_sign">
							<input type="hidden" name="app_id" value="<?php echo esc_attr( $tmdt_app->ID ); ?>">
							<input type="hidden" name="tmdt_nonce" value="<?php echo esc_attr( wp_create_nonce( 'tmdt_sign_' . $tmdt_app->ID ) ); ?>">
							<h3><?php esc_html_e( 'Hợp đồng cộng tác', 'woodmart-child' ); ?></h3>
							<p class="tmdt-hint"><?php esc_html_e( 'Admin đã duyệt đơn của bạn. Đọc tóm tắt điều khoản, đồng ý và ký để mở hồ sơ.', 'woodmart-child' ); ?></p>
							<ul class="tmdt-contract__terms">
								<?php foreach ( tmdt_app_contract_terms( $tmdt_key ) as $tmdt_term ) : ?>
									<li><?php echo esc_html( $tmdt_term ); ?></li>
								<?php endforeach; ?>
							</ul>
							<label class="tmdt-check"><input type="checkbox" name="agree" value="1" required> <span><?php esc_html_e( 'Tôi đã đọc và đồng ý với hợp đồng cộng tác', 'woodmart-child' ); ?></span></label>
							<button class="tmdt-btn tmdt-btn--primary" type="submit"><?php esc_html_e( 'Ký và mở hồ sơ', 'woodmart-child' ); ?></button>
						</form>
					<?php elseif ( 'active' === $tmdt_status ) : ?>
						<p class="tmdt-appcard__links">
							<?php if ( $tmdt_prov_id && 'publish' === get_post_status( $tmdt_prov_id ) ) : ?>
								<a class="tmdt-btn tmdt-btn--outline tmdt-btn--sm" href="<?php echo esc_url( get_permalink( $tmdt_prov_id ) ); ?>"><?php esc_html_e( 'Xem hồ sơ', 'woodmart-child' ); ?></a>
								<a class="tmdt-btn tmdt-btn--outline tmdt-btn--sm" href="<?php echo esc_url( add_query_arg( 'tab', $tmdt_key, tmdt_url( 'provider_profile' ) ) ); ?>"><?php esc_html_e( 'Sửa hồ sơ', 'woodmart-child' ); ?></a>
								<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( tmdt_url( 'dashboard' ) ); ?>"><?php esc_html_e( 'Vào Kênh Provider', 'woodmart-child' ); ?></a>
							<?php else : ?>
								<span class="tmdt-hint"><?php esc_html_e( 'Hồ sơ đang được admin tạm ẩn.', 'woodmart-child' ); ?></span>
							<?php endif; ?>
						</p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</section>
	<?php endif; ?>

	<?php if ( ! $tmdt_avail ) : ?>
		<p class="tmdt-panel tmdt-hint"><?php esc_html_e( 'Bạn đã gửi đơn cho cả 3 dịch vụ. Theo dõi tiến độ ở phần "Đơn của bạn" phía trên.', 'woodmart-child' ); ?></p>
	<?php else : ?>
	<form class="tmdt-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" data-acc-apply data-balance="<?php echo esc_attr( $tmdt_balance ); ?>">
	<input type="hidden" name="action" value="tmdt_apply">
	<input type="hidden" name="tmdt_nonce" value="<?php echo esc_attr( wp_create_nonce( 'tmdt_apply' ) ); ?>">
	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php echo tmdt_block_edit_span( 'svcTitle', tmdt_block_text( $attributes, 'svcTitle' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php if ( '' !== $tmdt_svc_note ) : ?> <small<?php echo tmdt_block_edit( 'svcNote' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_svc_note ); ?></small><?php endif; ?></h2>
		<fieldset class="tmdt-services">
			<legend class="screen-reader-text"><?php esc_html_e( 'Dịch vụ', 'woodmart-child' ); ?></legend>
			<?php foreach ( $tmdt_services as $tmdt_key => $tmdt_s ) : ?>
				<?php
					if ( ! in_array( $tmdt_key, $tmdt_avail, true ) ) {
						continue; // Đã có đơn chờ duyệt / đã duyệt / đã mở.
					}
					$tmdt_fee = tmdt_app_fee( $tmdt_key );
					?>
				<label class="tmdt-service tmdt-svc tmdt-svc--<?php echo esc_attr( $tmdt_key ); ?>">
					<input type="checkbox" name="dich-vu[]" value="<?php echo esc_attr( $tmdt_key ); ?>" data-fee="<?php echo esc_attr( $tmdt_fee ); ?>"<?php checked( in_array( $tmdt_key, $tmdt_checked, true ) ); ?>>
					<span class="tmdt-service__box">
						<span class="tmdt-service__tick" aria-hidden="true"><?php echo tmdt_icon( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php echo tmdt_icon( $tmdt_s[0], 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<strong><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></strong>
						<small<?php echo tmdt_block_edit( $tmdt_s[2] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_s[1] ); ?></small>
						<em>
							<?php
							/* translators: %s: phí */
							echo esc_html( sprintf( __( 'Phí đăng ký %s kim cương', 'woodmart-child' ), number_format_i18n( $tmdt_fee ) ) );
							?>
						</em>
					</span>
				</label>
			<?php endforeach; ?>
		</fieldset>
	</section>

	<section class="tmdt-panel tmdt-svc tmdt-svc--coach" data-acc-extra="coach" hidden>
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php echo tmdt_block_edit_span( 'coachTitle', tmdt_block_text( $attributes, 'coachTitle' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <span class="tmdt-svc__tag"><?php esc_html_e( 'Admin thẩm định', 'woodmart-child' ); ?></span></h2>
		<p class="tmdt-hint"<?php echo tmdt_block_edit( 'coachHint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'coachHint' ) ); ?></p>
		<div class="tmdt-fields">
			<label class="tmdt-field"><span><?php esc_html_e( 'Game', 'woodmart-child' ); ?></span>
				<select name="coach-game">
					<?php foreach ( $tmdt_games as $tmdt_slug => $tmdt_game ) : ?>
						<option value="<?php echo esc_attr( $tmdt_slug ); ?>"<?php selected( $tmdt_val( 'coach-game' ), $tmdt_slug ); ?>><?php echo esc_html( $tmdt_game['name'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="tmdt-field"><span><?php esc_html_e( 'Rank cao nhất', 'woodmart-child' ); ?></span><input type="text" name="coach-rank" maxlength="100" value="<?php echo esc_attr( $tmdt_val( 'coach-rank' ) ); ?>" placeholder="<?php esc_attr_e( 'Ví dụ: Cao Thủ 600 điểm', 'woodmart-child' ); ?>"></label>
			<label class="tmdt-field"><span><?php esc_html_e( 'Vị trí sở trường', 'woodmart-child' ); ?></span><input type="text" name="coach-role" maxlength="100" value="<?php echo esc_attr( $tmdt_val( 'coach-role' ) ); ?>" placeholder="<?php esc_attr_e( 'Ví dụ: Đi rừng, Hỗ trợ', 'woodmart-child' ); ?>"></label>
			<label class="tmdt-field"><span><?php esc_html_e( 'Số năm chơi', 'woodmart-child' ); ?></span><input type="number" name="coach-years" min="0" max="30" value="<?php echo esc_attr( $tmdt_val( 'coach-years', '3' ) ); ?>"></label>
			<label class="tmdt-field tmdt-field--full"><span><?php esc_html_e( 'Cách bạn tìm lỗi và truyền đạt', 'woodmart-child' ); ?></span><textarea name="coach-intro" rows="3" maxlength="500" placeholder="<?php esc_attr_e( 'Bạn xem lại trận thế nào, chỉ lỗi ra sao, luyện cùng người thuê kiểu gì...', 'woodmart-child' ); ?>"><?php echo esc_textarea( $tmdt_val( 'coach-intro' ) ); ?></textarea></label>
		</div>
		<p class="tmdt-field__label"><?php esc_html_e( 'Minh chứng rank (ảnh chụp rank, lịch sử trận, thành tích)', 'woodmart-child' ); ?></p>
		<div class="tmdt-uploads" data-acc-files>
			<label class="tmdt-upload"><?php echo tmdt_icon( 'plus', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Thêm ảnh minh chứng', 'woodmart-child' ); ?></span><input type="file" name="coach-proof[]" accept="image/jpeg,image/png,image/webp" multiple hidden></label>
		</div>
	</section>

	<section class="tmdt-panel tmdt-svc tmdt-svc--editor" data-acc-extra="editor" hidden>
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'editorTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'editorTitle' ) ); ?></h2>
		<p class="tmdt-hint">
			<?php
			/* translators: %d: số kim cương */
			echo esc_html( sprintf( __( 'Editor không tự đặt giá: người thuê trả %d kim cương phí kết nối cho nền tảng để chat với bạn trong 1 giờ.', 'woodmart-child' ), tmdt_editor_connect_fee() ) );
			?>
		</p>
		<?php if ( $tmdt_styles ) : ?>
			<div data-pick-max="3">
				<p class="tmdt-field__label"><?php esc_html_e( 'Phong cách', 'woodmart-child' ); ?> <small data-pick-count>0/3</small></p>
				<div class="tmdt-chips">
					<?php foreach ( $tmdt_styles as $tmdt_style ) : ?>
						<?php $tmdt_on = in_array( $tmdt_style, $tmdt_picked, true ); ?>
						<button type="button" class="tmdt-chip tmdt-chip--pick<?php echo $tmdt_on ? ' is-active' : ''; ?>" aria-pressed="<?php echo $tmdt_on ? 'true' : 'false'; ?>" data-pick><?php echo esc_html( $tmdt_style ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</section>

	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'kycTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'kycTitle' ) ); ?></h2>
		<p class="tmdt-hint"<?php echo tmdt_block_edit( 'kycHint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'kycHint' ) ); ?></p>
		<div class="tmdt-kyc">
			<?php
			$tmdt_kyc = array(
				'front'  => __( 'CCCD mặt trước', 'woodmart-child' ),
				'back'   => __( 'CCCD mặt sau', 'woodmart-child' ),
				'selfie' => __( 'Ảnh selfie cầm CCCD', 'woodmart-child' ),
			);
			foreach ( $tmdt_kyc as $tmdt_key => $tmdt_label ) :
				?>
				<label class="tmdt-kyc__item" data-acc-preview="kyc">
					<img alt="" hidden data-acc-preview-img>
					<span class="tmdt-kyc__empty"><?php echo tmdt_icon( 'image', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tmdt_label ); ?></span>
					<input type="file" accept="image/jpeg,image/png,image/webp" name="kyc-<?php echo esc_attr( $tmdt_key ); ?>" required hidden data-acc-preview-input>
				</label>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="tmdt-panel tmdt-applysum">
		<div class="tmdt-applysum__row">
			<span><?php esc_html_e( 'Phí đăng ký', 'woodmart-child' ); ?> <small data-acc-apply-list><?php echo esc_html( tmdt_service_label( $tmdt_checked ? $tmdt_checked[0] : 'partner' ) ); ?></small></span>
			<strong data-acc-apply-total><?php echo esc_html( number_format_i18n( $tmdt_total_fee ) . ' ' . __( 'kim cương', 'woodmart-child' ) ); ?></strong>
		</div>
		<p class="tmdt-hint tmdt-applysum__balance"><?php esc_html_e( 'Số dư ví hiện tại:', 'woodmart-child' ); ?> <strong><?php echo esc_html( number_format_i18n( $tmdt_balance ) ); ?></strong> <?php esc_html_e( 'kim cương', 'woodmart-child' ); ?></p>
		<p class="tmdt-hint tmdt-applysum__short" role="status" data-acc-apply-short<?php echo $tmdt_total_fee > $tmdt_balance ? '' : ' hidden'; ?>><?php esc_html_e( 'Số dư chưa đủ trả phí đăng ký. Hãy nạp thêm kim cương trước khi gửi đơn.', 'woodmart-child' ); ?></p>
		<p class="tmdt-hint"<?php echo tmdt_block_edit( 'refundHint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'refundHint' ) ); ?></p>
		<label class="tmdt-check"><input type="checkbox" name="agree" value="1" data-acc-apply-agree> <span><?php esc_html_e( 'Tôi đủ 18 tuổi và đồng ý', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a></span></label>
		<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit" disabled data-acc-apply-submit<?php echo tmdt_block_edit( 'submit' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'submit' ) ); ?></button>
		<a class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>" data-acc-apply-topup hidden><?php esc_html_e( 'Nạp thêm kim cương', 'woodmart-child' ); ?></a>
		<p class="tmdt-hint"><?php esc_html_e( 'Phí đăng ký được trừ vào ví kim cương khi bạn gửi đơn.', 'woodmart-child' ); ?></p>
	</section>
	</form>
	<?php endif; ?>
</div>
