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
$tmdt_cities = array( 'Hà Nội', 'TP. Hồ Chí Minh', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 'Khác' );

get_template_part( 'template-parts/account-start' );
?>
<form class="tmdt-form" data-demo-form>
	<div class="tmdt-cover">
		<span class="tmdt-photo tmdt-photo--empty tmdt-avatar tmdt-avatar--xl" aria-hidden="true"><?php echo esc_html( $tmdt_user['initials'] ); ?></span>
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
			<label class="tmdt-field tmdt-field--full"><span class="screen-reader-text"><?php esc_html_e( 'Giới thiệu', 'woodmart-child' ); ?></span><textarea rows="4" maxlength="300" placeholder="<?php esc_attr_e( 'Giới thiệu', 'woodmart-child' ); ?>"></textarea></label>
		</div>
	</section>

	<section class="tmdt-panel" data-pick-max="3">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Nhãn game', 'woodmart-child' ); ?> <small data-pick-count>0/3</small></h2>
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

	<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit"><?php esc_html_e( 'Xác nhận', 'woodmart-child' ); ?></button>
	<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Bản minh họa: thông tin chưa được lưu lên máy chủ.', 'woodmart-child' ); ?></p>
</form>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
