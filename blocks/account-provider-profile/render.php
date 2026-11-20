<?php
/**
 * Khối "Tài khoản: Hồ sơ Provider" (tmdt/account-provider-profile).
 *
 * Mỗi dịch vụ Provider đã mở một tab (liên kết ?tab=partner|coach|editor, đọc lại trang cho đơn giản). Mỗi tab là một form
 * gửi tới admin-post.php?action=tmdt_provider_profile_save (xử lý ở inc/provider-profile.php).
 * Chữ hướng dẫn sửa trong khối; dữ liệu hồ sơ lấy từ bài Provider của chính người đang đăng nhập.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_posts = is_user_logged_in() ? tmdt_profile_posts() : array();
$tmdt_wrap  = get_block_wrapper_attributes( array( 'class' => 'tmdt-pprofile' ) );

if ( ! $tmdt_posts ) :
	?>
	<div <?php echo $tmdt_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="tmdt-panel">
			<p class="tmdt-hint"><?php esc_html_e( 'Bạn chưa có hồ sơ Provider nào đang mở. Gửi đơn ở trang "Trở thành Provider", sau khi Admin duyệt và bạn ký hợp đồng thì hồ sơ sẽ sửa được ở đây.', 'woodmart-child' ); ?></p>
			<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( tmdt_url( 'apply' ) ); ?>"><?php esc_html_e( 'Trở thành Provider', 'woodmart-child' ); ?></a>
		</div>
	</div>
	<?php
	return;
endif;

$tmdt_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( ! isset( $tmdt_posts[ $tmdt_tab ] ) ) {
	$tmdt_tab = (string) key( $tmdt_posts );
}
$tmdt_post  = $tmdt_posts[ $tmdt_tab ];
$tmdt_pid   = (int) $tmdt_post->ID;
$tmdt_state = tmdt_auth_state();
$tmdt_old   = ( ! empty( $tmdt_state['old']['service'] ) && $tmdt_state['old']['service'] === $tmdt_tab ) ? $tmdt_state['old'] : array();
$tmdt_errs  = array_filter( array_map( 'strval', (array) $tmdt_state['errors'] ) );
$tmdt_saved = isset( $_GET['tmdt_saved'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$tmdt_p      = tmdt_format_provider( $tmdt_post );
$tmdt_val    = function ( $key, $current ) use ( $tmdt_old ) {
	return array_key_exists( $key, $tmdt_old ) ? $tmdt_old[ $key ] : $current;
};
$tmdt_games  = tmdt_profile_games();
$tmdt_picked = (array) $tmdt_val( 'games', wp_list_pluck( $tmdt_p['games'], 'slug' ) );
$tmdt_styles = 'editor' === $tmdt_tab ? tmdt_editor_styles() : tmdt_profile_player_styles();
// Chọn phong cách mà Provider đã có nhưng chưa nằm trong danh sách (do admin nhập) vẫn giữ được.
$tmdt_style_on = (array) $tmdt_val( 'styles', $tmdt_p['styles'] );
$tmdt_days     = array_map( 'intval', (array) $tmdt_val( 'days', tmdt_profile_days( $tmdt_pid ) ) );
$tmdt_t_from   = (string) $tmdt_val( 'time_from', (string) get_post_meta( $tmdt_pid, '_tmdt_time_from', true ) );
$tmdt_t_to     = (string) $tmdt_val( 'time_to', (string) get_post_meta( $tmdt_pid, '_tmdt_time_to', true ) );
$tmdt_gallery  = tmdt_profile_gallery_ids( $tmdt_pid );
$tmdt_proofs   = tmdt_profile_ids( $tmdt_pid, '_tmdt_proofs' );
$tmdt_works    = tmdt_profile_ids( $tmdt_pid, '_tmdt_work_ids' );
$tmdt_img_acc  = 'image/jpeg,image/png,image/webp';
?>
<div <?php echo $tmdt_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="tmdt-panel">
		<p class="tmdt-hint"<?php echo tmdt_block_edit( 'intro' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'intro' ) ); ?></p>
		<nav class="tmdt-pprofile__tabs" aria-label="<?php esc_attr_e( 'Dịch vụ', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_posts as $tmdt_key => $tmdt_item ) : ?>
				<a class="<?php echo $tmdt_key === $tmdt_tab ? 'is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'tab', $tmdt_key, tmdt_url( 'provider_profile' ) ) ); ?>"<?php echo $tmdt_key === $tmdt_tab ? ' aria-current="page"' : ''; ?>><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>

	<?php if ( $tmdt_saved ) : ?>
		<p class="tmdt-apply__notice tmdt-apply__notice--ok" role="status"><?php esc_html_e( 'Đã lưu hồ sơ.', 'woodmart-child' ); ?></p>
	<?php endif; ?>
	<?php if ( $tmdt_errs ) : ?>
		<div class="tmdt-apply__notice tmdt-apply__notice--error" role="alert">
			<strong><?php esc_html_e( 'Chưa lưu được:', 'woodmart-child' ); ?></strong>
			<ul>
				<?php foreach ( $tmdt_errs as $tmdt_err ) : ?>
					<li><?php echo esc_html( $tmdt_err ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<form class="tmdt-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" data-acc-pprofile>
		<input type="hidden" name="action" value="tmdt_provider_profile_save">
		<input type="hidden" name="tmdt_nonce" value="<?php echo esc_attr( wp_create_nonce( 'tmdt_pprofile' ) ); ?>">
		<input type="hidden" name="service" value="<?php echo esc_attr( $tmdt_tab ); ?>">
		<input type="hidden" name="pid" value="<?php echo esc_attr( $tmdt_pid ); ?>">

		<section class="tmdt-panel">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar">
				<?php
				/* translators: %s: tên dịch vụ */
				echo esc_html( sprintf( __( 'Hồ sơ %s', 'woodmart-child' ), tmdt_service_label( $tmdt_tab ) ) );
				?>
			</h2>
			<p class="tmdt-pprofile__view"><a class="tmdt-link" href="<?php echo esc_url( get_permalink( $tmdt_pid ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Xem hồ sơ công khai', 'woodmart-child' ); ?></a></p>
			<div class="tmdt-fields">
				<label class="tmdt-field"><span><?php esc_html_e( 'Tên hiển thị (2–40 ký tự)', 'woodmart-child' ); ?></span><input type="text" name="name" minlength="2" maxlength="40" required value="<?php echo esc_attr( (string) $tmdt_val( 'name', $tmdt_p['name'] ) ); ?>"></label>
				<?php if ( 'coach' !== $tmdt_tab ) : ?>
					<?php if ( 'partner' === $tmdt_tab ) : ?>
						<label class="tmdt-field"><span><?php esc_html_e( 'Giá (kim cương/giờ, 10–10.000)', 'woodmart-child' ); ?></span><input type="number" name="price" min="10" max="10000" step="1" required value="<?php echo esc_attr( (string) $tmdt_val( 'price', $tmdt_p['price'] ) ); ?>"></label>
					<?php endif; ?>
				<?php else : ?>
					<label class="tmdt-field"><span><?php esc_html_e( 'Giá (kim cương/giờ, 10–10.000)', 'woodmart-child' ); ?></span><input type="number" name="price" min="10" max="10000" step="1" required value="<?php echo esc_attr( (string) $tmdt_val( 'price', $tmdt_p['price'] ) ); ?>"></label>
					<label class="tmdt-field"><span><?php esc_html_e( 'Rank', 'woodmart-child' ); ?></span><input type="text" name="rank" maxlength="100" required value="<?php echo esc_attr( (string) $tmdt_val( 'rank', $tmdt_p['rank'] ) ); ?>" placeholder="<?php esc_attr_e( 'Ví dụ: Cao Thủ 600 điểm', 'woodmart-child' ); ?>"></label>
					<label class="tmdt-field"><span><?php esc_html_e( 'Vị trí sở trường', 'woodmart-child' ); ?></span><input type="text" name="role" maxlength="100" value="<?php echo esc_attr( (string) $tmdt_val( 'role', $tmdt_p['role'] ) ); ?>" placeholder="<?php esc_attr_e( 'Ví dụ: Đi rừng, Hỗ trợ', 'woodmart-child' ); ?>"></label>
				<?php endif; ?>
				<?php if ( 'editor' === $tmdt_tab ) : ?>
					<p class="tmdt-hint tmdt-field--full">
						<?php
						/* translators: %d: số kim cương */
						echo esc_html( sprintf( __( 'Editor không tự đặt giá: người thuê trả %d kim cương phí kết nối cho nền tảng.', 'woodmart-child' ), tmdt_editor_connect_fee() ) );
						?>
					</p>
				<?php endif; ?>
				<label class="tmdt-field tmdt-field--full"><span><?php esc_html_e( 'Giới thiệu (tối đa 300 ký tự)', 'woodmart-child' ); ?></span><textarea name="bio" rows="4" maxlength="300"><?php echo esc_textarea( (string) $tmdt_val( 'bio', $tmdt_post->post_excerpt ) ); ?></textarea></label>
			</div>

			<?php if ( 'partner' === $tmdt_tab || 'editor' === $tmdt_tab ) : ?>
				<?php if ( $tmdt_styles ) : ?>
					<p class="tmdt-field__label"><?php echo 'editor' === $tmdt_tab ? esc_html__( 'Phong cách dựng (tối đa 3)', 'woodmart-child' ) : esc_html__( 'Phong cách chơi', 'woodmart-child' ); ?></p>
					<div class="tmdt-pprofile__checks" <?php echo 'editor' === $tmdt_tab ? 'data-pp-max="3"' : ''; ?>>
						<?php foreach ( array_values( array_unique( array_merge( $tmdt_styles, $tmdt_style_on ) ) ) as $tmdt_style ) : ?>
							<label class="tmdt-check"><input type="checkbox" name="styles[]" value="<?php echo esc_attr( $tmdt_style ); ?>"<?php checked( in_array( $tmdt_style, $tmdt_style_on, true ) ); ?>> <span><?php echo esc_html( $tmdt_style ); ?></span></label>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( $tmdt_games ) : ?>
				<p class="tmdt-field__label"><?php echo 'coach' === $tmdt_tab ? esc_html__( 'Game bạn huấn luyện (chọn 1–5)', 'woodmart-child' ) : esc_html__( 'Game nhận (tối đa 5)', 'woodmart-child' ); ?></p>
				<div class="tmdt-pprofile__checks" data-pp-max="5">
					<?php foreach ( $tmdt_games as $tmdt_slug => $tmdt_game_name ) : ?>
						<label class="tmdt-check"><input type="checkbox" name="games[]" value="<?php echo esc_attr( $tmdt_slug ); ?>"<?php checked( in_array( $tmdt_slug, $tmdt_picked, true ) ); ?>> <span><?php echo esc_html( $tmdt_game_name ); ?></span></label>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<p class="tmdt-field__label"><?php esc_html_e( 'Chu kỳ nhận (chọn các ngày)', 'woodmart-child' ); ?></p>
			<div class="tmdt-pprofile__checks">
				<?php foreach ( tmdt_profile_day_names() as $tmdt_d => $tmdt_dn ) : ?>
					<label class="tmdt-check"><input type="checkbox" name="days[]" value="<?php echo (int) $tmdt_d; ?>"<?php checked( in_array( $tmdt_d, $tmdt_days, true ) ); ?>> <span><?php echo esc_html( $tmdt_dn[1] ); ?></span></label>
				<?php endforeach; ?>
			</div>
			<div class="tmdt-fields">
				<label class="tmdt-field"><span><?php esc_html_e( 'Giờ bắt đầu', 'woodmart-child' ); ?></span><input type="time" name="time_from" value="<?php echo esc_attr( $tmdt_t_from ); ?>"></label>
				<label class="tmdt-field"><span><?php esc_html_e( 'Giờ kết thúc (qua đêm cũng được, ví dụ 19:00 – 02:00)', 'woodmart-child' ); ?></span><input type="time" name="time_to" value="<?php echo esc_attr( $tmdt_t_to ); ?>"></label>
			</div>

			<label class="tmdt-check tmdt-pprofile__online"><input type="checkbox" name="online" value="1"<?php checked( (bool) $tmdt_val( 'online', $tmdt_p['online'] ) ); ?>> <span><?php esc_html_e( 'Đang nhận khách', 'woodmart-child' ); ?></span></label>
		</section>

		<section class="tmdt-panel">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Ảnh hồ sơ', 'woodmart-child' ); ?></h2>
			<p class="tmdt-hint"<?php echo tmdt_block_edit( 'galleryHint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'galleryHint' ) ); ?></p>
			<p class="tmdt-field__label"><?php esc_html_e( 'Ảnh đại diện', 'woodmart-child' ); ?></p>
			<div class="tmdt-pprofile__avatar">
				<label class="tmdt-kyc__item<?php echo $tmdt_p['thumb_id'] ? ' has-image' : ''; ?>" data-acc-preview="avatar">
					<img alt="" src="<?php echo $tmdt_p['thumb_id'] ? esc_url( (string) wp_get_attachment_image_url( $tmdt_p['thumb_id'], 'medium' ) ) : ''; ?>"<?php echo $tmdt_p['thumb_id'] ? '' : ' hidden'; ?> data-acc-preview-img>
					<span class="tmdt-kyc__empty"><?php echo tmdt_icon( 'image', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Chọn ảnh', 'woodmart-child' ); ?></span>
					<input type="file" name="avatar" accept="<?php echo esc_attr( $tmdt_img_acc ); ?>" hidden data-acc-preview-input>
				</label>
			</div>
			<p class="tmdt-field__label">
				<?php
				/* translators: %d: số ảnh tối đa */
				echo esc_html( sprintf( __( 'Ảnh thêm (tối đa %d)', 'woodmart-child' ), TMDT_PP_GALLERY_MAX ) );
				?>
			</p>
			<?php if ( $tmdt_gallery ) : ?>
				<ul class="tmdt-pprofile__items">
					<?php foreach ( $tmdt_gallery as $tmdt_att ) : ?>
						<li>
							<?php echo wp_get_attachment_image( $tmdt_att, 'thumbnail', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<label class="tmdt-check"><input type="checkbox" name="remove_photo[]" value="<?php echo (int) $tmdt_att; ?>"> <span><?php esc_html_e( 'Xoá', 'woodmart-child' ); ?></span></label>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<div class="tmdt-uploads" data-acc-files>
				<label class="tmdt-upload"><?php echo tmdt_icon( 'plus', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Thêm ảnh', 'woodmart-child' ); ?></span><input type="file" name="photos[]" accept="<?php echo esc_attr( $tmdt_img_acc ); ?>" multiple hidden></label>
			</div>
		</section>

		<?php if ( 'coach' === $tmdt_tab ) : ?>
			<section class="tmdt-panel">
				<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Minh chứng rank', 'woodmart-child' ); ?></h2>
				<p class="tmdt-hint"<?php echo tmdt_block_edit( 'proofHint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'proofHint' ) ); ?></p>
				<?php if ( $tmdt_proofs ) : ?>
					<ul class="tmdt-pprofile__items">
						<?php foreach ( $tmdt_proofs as $tmdt_att ) : ?>
							<li>
								<?php echo wp_get_attachment_image( $tmdt_att, 'medium', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<label class="tmdt-check"><input type="checkbox" name="remove_proof[]" value="<?php echo (int) $tmdt_att; ?>"> <span><?php esc_html_e( 'Xoá', 'woodmart-child' ); ?></span></label>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="tmdt-hint"><?php esc_html_e( 'Chưa có ảnh minh chứng. Hồ sơ công khai sẽ ẩn mục này cho tới khi bạn thêm ảnh.', 'woodmart-child' ); ?></p>
				<?php endif; ?>
				<div class="tmdt-uploads" data-acc-files>
					<label class="tmdt-upload"><?php echo tmdt_icon( 'plus', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Thêm ảnh minh chứng', 'woodmart-child' ); ?></span><input type="file" name="proofs[]" accept="<?php echo esc_attr( $tmdt_img_acc ); ?>" multiple hidden></label>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( 'editor' === $tmdt_tab ) : ?>
			<section class="tmdt-panel">
				<h2 class="tmdt-panel__title tmdt-panel__title--bar">
					<?php
					/* translators: %d: số sản phẩm tối đa */
					echo esc_html( sprintf( __( 'Sản phẩm đã làm (tối đa %d)', 'woodmart-child' ), TMDT_PP_WORKS_MAX ) );
					?>
				</h2>
				<p class="tmdt-hint"<?php echo tmdt_block_edit( 'worksHint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'worksHint' ) ); ?></p>
				<?php if ( $tmdt_works ) : ?>
					<ol class="tmdt-pprofile__items tmdt-pprofile__works" data-pp-works>
						<?php foreach ( $tmdt_works as $tmdt_att ) : ?>
							<?php $tmdt_video = 0 === strpos( (string) get_post_mime_type( $tmdt_att ), 'video/' ); ?>
							<li data-pp-work>
								<input type="hidden" name="work_order[]" value="<?php echo (int) $tmdt_att; ?>">
								<?php if ( $tmdt_video ) : ?>
									<video src="<?php echo esc_url( (string) wp_get_attachment_url( $tmdt_att ) ); ?>#t=0.5" preload="metadata" muted playsinline></video>
									<small><?php esc_html_e( 'Video', 'woodmart-child' ); ?></small>
								<?php else : ?>
									<?php echo wp_get_attachment_image( $tmdt_att, 'medium', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<small><?php esc_html_e( 'Ảnh', 'woodmart-child' ); ?></small>
								<?php endif; ?>
								<span class="tmdt-pprofile__move" hidden data-pp-move-box>
									<button type="button" class="tmdt-btn tmdt-btn--soft tmdt-btn--sm" data-pp-move="-1" aria-label="<?php esc_attr_e( 'Đưa lên', 'woodmart-child' ); ?>">&uarr;</button>
									<button type="button" class="tmdt-btn tmdt-btn--soft tmdt-btn--sm" data-pp-move="1" aria-label="<?php esc_attr_e( 'Đưa xuống', 'woodmart-child' ); ?>">&darr;</button>
								</span>
								<label class="tmdt-check"><input type="checkbox" name="remove_work[]" value="<?php echo (int) $tmdt_att; ?>"> <span><?php esc_html_e( 'Xoá', 'woodmart-child' ); ?></span></label>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php else : ?>
					<p class="tmdt-hint"><?php esc_html_e( 'Chưa có sản phẩm nào. Hồ sơ công khai sẽ ghi "Editor chưa thêm sản phẩm".', 'woodmart-child' ); ?></p>
				<?php endif; ?>
				<div class="tmdt-uploads" data-acc-files>
					<label class="tmdt-upload"><?php echo tmdt_icon( 'plus', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Thêm video hoặc ảnh', 'woodmart-child' ); ?></span><input type="file" name="works[]" accept="video/mp4,video/webm,<?php echo esc_attr( $tmdt_img_acc ); ?>" multiple hidden></label>
				</div>
			</section>
		<?php endif; ?>

		<section class="tmdt-panel">
			<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit" data-acc-pprofile-submit<?php echo tmdt_block_edit( 'submit' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'submit' ) ); ?></button>
		</section>
	</form>
</div>
