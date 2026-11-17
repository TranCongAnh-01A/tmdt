<?php
/**
 * Khối "Tài khoản: Đăng ký Provider" (tmdt/account-apply). HTML giữ như template-provider-apply.php cũ.
 *
 * Đơn đăng ký Provider (minh họa, spec mục 3, 4.1, 4.3, 4.4): chọn một hoặc nhiều dịch vụ (phí đăng ký cộng dồn,
 * sửa ở Giao diện → Tùy biến → GGStudio), thông tin riêng cho Coach (minh chứng rank) và Editor (portfolio), KYC, rồi gửi.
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
?>
<form <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-form tmdt-apply' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-demo-form data-acc-apply>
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

	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php echo tmdt_block_edit_span( 'svcTitle', tmdt_block_text( $attributes, 'svcTitle' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php if ( '' !== $tmdt_svc_note ) : ?> <small<?php echo tmdt_block_edit( 'svcNote' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_svc_note ); ?></small><?php endif; ?></h2>
		<fieldset class="tmdt-services">
			<legend class="screen-reader-text"><?php esc_html_e( 'Dịch vụ', 'woodmart-child' ); ?></legend>
			<?php foreach ( $tmdt_services as $tmdt_key => $tmdt_s ) : ?>
				<?php $tmdt_fee = (int) tmdt_option( 'tmdt_fee_' . $tmdt_key ); ?>
				<label class="tmdt-service tmdt-svc tmdt-svc--<?php echo esc_attr( $tmdt_key ); ?>">
					<input type="checkbox" name="dich-vu[]" value="<?php echo esc_attr( $tmdt_key ); ?>" data-fee="<?php echo esc_attr( $tmdt_fee ); ?>"<?php checked( 'partner', $tmdt_key ); ?>>
					<span class="tmdt-service__box">
						<span class="tmdt-service__tick" aria-hidden="true"><?php echo tmdt_icon( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php echo tmdt_icon( $tmdt_s[0], 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<strong><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></strong>
						<small<?php echo tmdt_block_edit( $tmdt_s[2] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_s[1] ); ?></small>
						<em>
							<?php
							/* translators: %s: phí */
							echo esc_html( sprintf( __( 'Phí đăng ký %s', 'woodmart-child' ), tmdt_vnd( $tmdt_fee ) ) );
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
						<option value="<?php echo esc_attr( $tmdt_slug ); ?>"><?php echo esc_html( $tmdt_game['name'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="tmdt-field"><span><?php esc_html_e( 'Rank cao nhất', 'woodmart-child' ); ?></span><input type="text" name="coach-rank" placeholder="<?php esc_attr_e( 'Ví dụ: Cao Thủ 600 điểm', 'woodmart-child' ); ?>"></label>
			<label class="tmdt-field"><span><?php esc_html_e( 'Vị trí sở trường', 'woodmart-child' ); ?></span><input type="text" name="coach-role" placeholder="<?php esc_attr_e( 'Ví dụ: Đi rừng, Hỗ trợ', 'woodmart-child' ); ?>"></label>
			<label class="tmdt-field"><span><?php esc_html_e( 'Số năm chơi', 'woodmart-child' ); ?></span><input type="number" name="coach-years" min="0" max="30" value="3"></label>
			<label class="tmdt-field tmdt-field--full"><span><?php esc_html_e( 'Cách bạn tìm lỗi và truyền đạt', 'woodmart-child' ); ?></span><textarea name="coach-intro" rows="3" maxlength="500" placeholder="<?php esc_attr_e( 'Bạn xem lại trận thế nào, chỉ lỗi ra sao, luyện cùng người thuê kiểu gì...', 'woodmart-child' ); ?>"></textarea></label>
		</div>
		<p class="tmdt-field__label"><?php esc_html_e( 'Minh chứng rank (ảnh chụp rank, lịch sử trận, thành tích)', 'woodmart-child' ); ?></p>
		<div class="tmdt-uploads" data-acc-files>
			<label class="tmdt-upload"><?php echo tmdt_icon( 'plus', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Thêm ảnh minh chứng', 'woodmart-child' ); ?></span><input type="file" accept="image/*" multiple hidden></label>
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
		<div class="tmdt-fields">
			<label class="tmdt-field tmdt-field--full"><span><?php esc_html_e( 'Link video mẫu (YouTube, TikTok, Google Drive)', 'woodmart-child' ); ?></span><input type="url" name="editor-portfolio" placeholder="https://"></label>
		</div>
		<?php if ( $tmdt_styles ) : ?>
			<div data-pick-max="3">
				<p class="tmdt-field__label"><?php esc_html_e( 'Phong cách', 'woodmart-child' ); ?> <small data-pick-count>0/3</small></p>
				<div class="tmdt-chips">
					<?php foreach ( $tmdt_styles as $tmdt_style ) : ?>
						<button type="button" class="tmdt-chip tmdt-chip--pick" aria-pressed="false" data-pick><?php echo esc_html( $tmdt_style ); ?></button>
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
					<input type="file" accept="image/*" name="kyc-<?php echo esc_attr( $tmdt_key ); ?>" hidden data-acc-preview-input>
				</label>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="tmdt-panel tmdt-applysum">
		<div class="tmdt-applysum__row">
			<span><?php esc_html_e( 'Phí đăng ký', 'woodmart-child' ); ?> <small data-acc-apply-list><?php echo esc_html( tmdt_service_label( 'partner' ) ); ?></small></span>
			<strong data-acc-apply-total><?php echo esc_html( tmdt_vnd( tmdt_option( 'tmdt_fee_partner' ) ) ); ?></strong>
		</div>
		<p class="tmdt-hint"<?php echo tmdt_block_edit( 'refundHint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'refundHint' ) ); ?></p>
		<label class="tmdt-check"><input type="checkbox" data-acc-apply-agree> <span><?php esc_html_e( 'Tôi đủ 18 tuổi và đồng ý', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a></span></label>
		<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit" disabled data-acc-apply-submit<?php echo tmdt_block_edit( 'submit' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'submit' ) ); ?></button>
		<p class="tmdt-demo-note" role="status" hidden><?php echo esc_html( tmdt_block_text( $attributes, 'doneNote' ) ); ?></p>
	</section>
</form>
