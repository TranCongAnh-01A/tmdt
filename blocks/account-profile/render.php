<?php
/**
 * Khối "Tài khoản: Thông tin cá nhân" (tmdt/account-profile). HTML giữ như template-profile-edit.php cũ.
 * Sửa thông tin tài khoản (minh họa: chưa lưu lên máy chủ). Danh sách tỉnh/thành, ngôn ngữ, múi giờ,
 * kênh thông báo sửa trong khối.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_user   = tmdt_current_member();
$tmdt_groups = tmdt_game_groups();
$tmdt_games  = array();
foreach ( array_slice( $tmdt_groups, 1 ) as $tmdt_group ) {
	$tmdt_games += $tmdt_group['games'];
}
if ( ! $tmdt_games && $tmdt_groups ) {
	$tmdt_games = $tmdt_groups[0]['games'];
}
$tmdt_account = tmdt_demo_account();
$tmdt_cities  = tmdt_block_items( $attributes, 'cities', array( 'name' => '' ) );
$tmdt_langs   = tmdt_block_items( $attributes, 'langs', array( 'value' => '', 'label' => '' ) );
$tmdt_zones   = tmdt_block_items( $attributes, 'zones', array( 'value' => '', 'label' => '' ) );
$tmdt_notify  = tmdt_block_items( $attributes, 'notify', array( 'value' => '', 'title' => '', 'text' => '', 'on' => false ) );
?>
<form <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-form' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-demo-form>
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
						<option><?php echo esc_html( $tmdt_city['name'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="tmdt-field"><span class="screen-reader-text"><?php esc_html_e( 'Ngôn ngữ', 'woodmart-child' ); ?></span>
				<select>
					<?php foreach ( $tmdt_langs as $tmdt_l ) : ?>
						<option value="<?php echo esc_attr( $tmdt_l['value'] ); ?>"<?php selected( $tmdt_account['language'], $tmdt_l['value'] ); ?>><?php echo esc_html( $tmdt_l['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="tmdt-field"><span class="screen-reader-text"><?php esc_html_e( 'Múi giờ', 'woodmart-child' ); ?></span>
				<select>
					<?php foreach ( $tmdt_zones as $tmdt_z ) : ?>
						<option value="<?php echo esc_attr( $tmdt_z['value'] ); ?>"<?php selected( $tmdt_account['timezone'], $tmdt_z['value'] ); ?>><?php echo esc_html( $tmdt_z['label'] ); ?></option>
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
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php echo tmdt_block_edit_span( 'gamesTitle', tmdt_block_text( $attributes, 'gamesTitle' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <small data-pick-count data-pick-unit="<?php esc_attr_e( 'đã chọn', 'woodmart-child' ); ?>"><?php esc_html_e( '0 đã chọn', 'woodmart-child' ); ?></small></h2>
		<div class="tmdt-chips">
			<?php foreach ( $tmdt_games as $tmdt_game ) : ?>
				<button type="button" class="tmdt-chip tmdt-chip--pick" aria-pressed="false" data-pick><?php echo esc_html( $tmdt_game['name'] ); ?></button>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php echo tmdt_block_edit_span( 'coverTitle', tmdt_block_text( $attributes, 'coverTitle' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <small>0/15</small></h2>
		<p class="tmdt-hint"<?php echo tmdt_block_edit( 'coverHint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'coverHint' ) ); ?></p>
		<label class="tmdt-upload"><?php echo tmdt_icon( 'plus', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Thêm ảnh', 'woodmart-child' ); ?></span><input type="file" accept="image/*" hidden></label>
	</section>

	<section class="tmdt-panel">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'notifyTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'notifyTitle' ) ); ?></h2>
		<ul class="tmdt-notify">
			<?php foreach ( $tmdt_notify as $tmdt_i => $tmdt_n ) : ?>
				<li>
					<span><strong<?php echo tmdt_block_edit( 'notify.' . (int) $tmdt_i . '.title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_n['title'] ); ?></strong><small<?php echo tmdt_block_edit( 'notify.' . (int) $tmdt_i . '.text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_n['text'] ); ?></small></span>
					<label class="tmdt-switch">
						<input type="checkbox" role="switch" name="thong-bao[]" value="<?php echo esc_attr( sanitize_key( $tmdt_n['value'] ) ); ?>"<?php checked( ! empty( $tmdt_n['on'] ) ); ?>>
						<span class="tmdt-switch__track" aria-hidden="true"></span>
						<span class="screen-reader-text"><?php echo esc_html( $tmdt_n['title'] ); ?></span>
					</label>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit"<?php echo tmdt_block_edit( 'submit' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'submit' ) ); ?></button>
	<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Bản minh họa: thông tin chưa được lưu lên máy chủ.', 'woodmart-child' ); ?></p>
</form>
