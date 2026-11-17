<?php
/**
 * Template Name: GGStudio: Thông tin cá nhân
 *
 * Sửa thông tin tài khoản (minh họa: chưa lưu lên máy chủ).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_user   = tmdt_demo_user();
$tmdt_groups = tmdt_game_groups();
$tmdt_games  = array();
foreach ( array_slice( $tmdt_groups, 1 ) as $tmdt_group ) {
	$tmdt_games += $tmdt_group['games'];
}
if ( ! $tmdt_games && $tmdt_groups ) {
	$tmdt_games = $tmdt_groups[0]['games'];
}
$tmdt_cities  = array( 'Hà Nội', 'TP. Hồ Chí Minh', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 'Khác' );
$tmdt_account = tmdt_demo_account();
$tmdt_langs   = array(
	'vi' => __( 'Tiếng Việt', 'woodmart-child' ),
	'en' => __( 'English', 'woodmart-child' ),
);
$tmdt_zones   = array(
	'Asia/Ho_Chi_Minh' => __( 'GMT+7 (Việt Nam)', 'woodmart-child' ),
	'Asia/Singapore'   => __( 'GMT+8 (Singapore)', 'woodmart-child' ),
	'Asia/Tokyo'       => __( 'GMT+9 (Nhật Bản)', 'woodmart-child' ),
);
$tmdt_notify  = array(
	'email' => array( __( 'Email', 'woodmart-child' ), __( 'Đơn mới, thanh toán, khiếu nại.', 'woodmart-child' ), true ),
	'push'  => array( __( 'Thông báo trên trình duyệt', 'woodmart-child' ), __( 'Tin nhắn mới khi đang mở web.', 'woodmart-child' ), true ),
	'zalo'  => array( __( 'Zalo', 'woodmart-child' ), __( 'Nhắc lịch chơi đã hẹn.', 'woodmart-child' ), false ),
	'tele'  => array( __( 'Telegram', 'woodmart-child' ), __( 'Nhắc lịch chơi đã hẹn.', 'woodmart-child' ), false ),
);

get_template_part(
	'template-parts/account-start',
	null,
	array( 'desc' => __( 'Thông tin hiện trên hồ sơ của bạn. Số điện thoại cần xác minh trước khi thanh toán hoặc nhận khách.', 'woodmart-child' ) )
);
?>
<form class="tmdt-form" data-demo-form>
	<div class="tmdt-cover" data-acc-preview="cover">
		<img class="tmdt-cover__img" alt="" hidden data-acc-preview-img>
		<label class="tmdt-cover__edit">
			<?php echo tmdt_icon( 'image', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Đổi ảnh bìa', 'woodmart-child' ); ?></span>
			<input type="file" accept="image/*" hidden data-acc-preview-input>
		</label>
		<span class="tmdt-cover__avatar" data-acc-preview="avatar">
			<span class="tmdt-photo tmdt-photo--empty tmdt-avatar tmdt-avatar--xl" aria-hidden="true"><?php echo esc_html( $tmdt_user['initials'] ); ?></span>
			<img class="tmdt-avatar tmdt-avatar--xl" alt="" hidden data-acc-preview-img>
			<label class="tmdt-cover__cam" title="<?php esc_attr_e( 'Đổi ảnh đại diện', 'woodmart-child' ); ?>">
				<?php echo tmdt_icon( 'image', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Đổi ảnh đại diện', 'woodmart-child' ); ?></span>
				<input type="file" accept="image/*" hidden data-acc-preview-input>
			</label>
		</span>
	</div>

	<section class="tmdt-panel">
		<div class="tmdt-fields">
			<label class="tmdt-field tmdt-field--inline"><span><?php esc_html_e( 'Biệt danh', 'woodmart-child' ); ?></span><input type="text" value="<?php echo esc_attr( $tmdt_user['name'] ); ?>"></label>
			<fieldset class="tmdt-field tmdt-field--inline">
				<legend><?php esc_html_e( 'Giới tính', 'woodmart-child' ); ?></legend>
				<span class="tmdt-radios">
					<label><input type="radio" name="gioi-tinh" checked> <?php esc_html_e( 'Nam', 'woodmart-child' ); ?></label>
					<label><input type="radio" name="gioi-tinh"> <?php esc_html_e( 'Nữ', 'woodmart-child' ); ?></label>
				</span>
			</fieldset>
			<label class="tmdt-field"><span class="screen-reader-text"><?php esc_html_e( 'Ngày sinh', 'woodmart-child' ); ?></span><input type="date" value="2004-06-01"></label>
			<label class="tmdt-field"><span class="screen-reader-text"><?php esc_html_e( 'Tỉnh/Thành', 'woodmart-child' ); ?></span>
				<select>
					<option value=""><?php esc_html_e( 'Tỉnh/Thành', 'woodmart-child' ); ?></option>
					<?php foreach ( $tmdt_cities as $tmdt_city ) : ?>
						<option><?php echo esc_html( $tmdt_city ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="tmdt-field"><span class="screen-reader-text"><?php esc_html_e( 'Ngôn ngữ', 'woodmart-child' ); ?></span>
				<select>
					<?php foreach ( $tmdt_langs as $tmdt_key => $tmdt_label ) : ?>
						<option value="<?php echo esc_attr( $tmdt_key ); ?>"<?php selected( $tmdt_account['language'], $tmdt_key ); ?>><?php echo esc_html( $tmdt_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="tmdt-field"><span class="screen-reader-text"><?php esc_html_e( 'Múi giờ', 'woodmart-child' ); ?></span>
				<select>
					<?php foreach ( $tmdt_zones as $tmdt_key => $tmdt_label ) : ?>
						<option value="<?php echo esc_attr( $tmdt_key ); ?>"<?php selected( $tmdt_account['timezone'], $tmdt_key ); ?>><?php echo esc_html( $tmdt_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<div class="tmdt-field tmdt-field--full tmdt-phone">
				<label class="tmdt-field tmdt-field--inline"><span><?php esc_html_e( 'Số điện thoại', 'woodmart-child' ); ?></span><input type="tel" value="<?php echo esc_attr( $tmdt_account['phone'] ); ?>"></label>
				<?php if ( $tmdt_account['phone_verified'] ) : ?>
					<span class="tmdt-phone__state is-ok"><?php echo tmdt_icon( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Đã xác minh', 'woodmart-child' ); ?></span>
				<?php else : ?>
					<span class="tmdt-phone__state"><?php echo tmdt_icon( 'alert', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Chưa xác minh', 'woodmart-child' ); ?></span>
					<button class="tmdt-btn tmdt-btn--outline tmdt-btn--sm" type="button" data-demo-action><?php esc_html_e( 'Gửi mã OTP', 'woodmart-child' ); ?></button>
				<?php endif; ?>
			</div>
			<label class="tmdt-field tmdt-field--full"><span class="screen-reader-text"><?php esc_html_e( 'Giới thiệu', 'woodmart-child' ); ?></span><textarea rows="4" maxlength="300" placeholder="<?php esc_attr_e( 'Giới thiệu', 'woodmart-child' ); ?>"></textarea></label>
		</div>
	</section>

	<?php // Người thuê chọn bao nhiêu nhãn game cũng được (không giới hạn). ?>
	<section class="tmdt-panel" data-pick-max="0">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Nhãn game', 'woodmart-child' ); ?> <small data-pick-count data-pick-unit="<?php esc_attr_e( 'đã chọn', 'woodmart-child' ); ?>"><?php esc_html_e( '0 đã chọn', 'woodmart-child' ); ?></small></h2>
		<div class="tmdt-chips">
			<?php foreach ( $tmdt_games as $tmdt_game ) : ?>
				<button type="button" class="tmdt-chip tmdt-chip--pick" aria-pressed="false" data-pick><?php echo esc_html( $tmdt_game['name'] ); ?></button>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Ảnh bìa', 'woodmart-child' ); ?> <small>0/15</small></h2>
		<p class="tmdt-hint"><?php esc_html_e( 'Hãy tải ảnh thật lên, bạn sẽ trở nên gần gũi hơn.', 'woodmart-child' ); ?></p>
		<label class="tmdt-upload"><?php echo tmdt_icon( 'plus', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Thêm ảnh', 'woodmart-child' ); ?></span><input type="file" accept="image/*" hidden></label>
	</section>

	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Cài đặt thông báo', 'woodmart-child' ); ?></h2>
		<ul class="tmdt-notify">
			<?php foreach ( $tmdt_notify as $tmdt_key => $tmdt_n ) : ?>
				<li>
					<span><strong><?php echo esc_html( $tmdt_n[0] ); ?></strong><small><?php echo esc_html( $tmdt_n[1] ); ?></small></span>
					<label class="tmdt-switch">
						<input type="checkbox" role="switch" name="thong-bao[]" value="<?php echo esc_attr( $tmdt_key ); ?>"<?php checked( $tmdt_n[2] ); ?>>
						<span class="tmdt-switch__track" aria-hidden="true"></span>
						<span class="screen-reader-text"><?php echo esc_html( $tmdt_n[0] ); ?></span>
					</label>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit"><?php esc_html_e( 'Xác nhận', 'woodmart-child' ); ?></button>
	<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Bản minh họa: thông tin chưa được lưu lên máy chủ.', 'woodmart-child' ); ?></p>
</form>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
