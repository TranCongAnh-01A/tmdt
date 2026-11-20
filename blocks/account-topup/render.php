<?php
/**
 * Khối "Tài khoản: Nạp kim cương" (tmdt/account-topup). HTML giữ như template-topup.php cũ.
 *
 * Luồng nạp theo spec mục 4.5: xác nhận ID → phương thức → gói → chi tiết đơn → đồng ý → thanh toán.
 * Bảng mệnh giá ở Giao diện → Tùy biến → GGStudio. Form gửi thật tới admin-post.php?action=tmdt_topup_start
 * (inc/plugins/woocommerce.php): tạo đơn WooCommerce đúng gói rồi chuyển sang trang thanh toán của đơn, nơi khách chọn
 * cổng (SePay...). Ô "Phương thức" chỉ để hiển thị. GIỮ NGUYÊN <form data-topup>, name="goi", name="id-nap",
 * name="phuong-thuc" (mã phương thức là ô "Mã" của từng phương thức trong khối).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_user    = tmdt_current_member();
$tmdt_packs   = tmdt_topup_packages();
$tmdt_first   = $tmdt_packs ? $tmdt_packs[0] : null;
$tmdt_methods = array();
foreach ( tmdt_block_items( $attributes, 'methods', array( 'value' => '', 'icon' => '', 'title' => '', 'sub' => '' ) ) as $tmdt_i => $tmdt_m ) {
	$tmdt_key = sanitize_key( $tmdt_m['value'] );
	if ( '' === $tmdt_key ) {
		$tmdt_key = 'pt' . ( $tmdt_i + 1 );
	}
	$tmdt_methods[ $tmdt_i ] = array( $tmdt_key, sanitize_key( $tmdt_m['icon'] ), (string) $tmdt_m['title'], (string) $tmdt_m['sub'] );
}
$tmdt_method0 = $tmdt_methods ? reset( $tmdt_methods ) : array( '', '', '', '' );
$tmdt_warns   = tmdt_block_items( $attributes, 'warns', array( 'text' => '' ) );
$tmdt_errs    = array_filter( array_map( 'strval', (array) tmdt_auth_state()['errors'] ) );
?>
<form <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-form tmdt-topup' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-topup data-find-nonce="<?php echo esc_attr( wp_create_nonce( 'tmdt_topup_find' ) ); ?>" data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
	<input type="hidden" name="action" value="tmdt_topup_start">
	<input type="hidden" name="tmdt_nonce" value="<?php echo esc_attr( wp_create_nonce( 'tmdt_topup' ) ); ?>">
	<div class="tmdt-topup__main">
		<?php if ( $tmdt_errs ) : ?>
			<div class="tmdt-apply__notice tmdt-apply__notice--error" role="alert">
				<strong><?php esc_html_e( 'Chưa tạo được đơn nạp:', 'woodmart-child' ); ?></strong>
				<ul>
					<?php foreach ( $tmdt_errs as $tmdt_err ) : ?>
						<li><?php echo esc_html( $tmdt_err ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
		<section class="tmdt-panel">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'step1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'step1' ) ); ?></h2>
			<div class="tmdt-topup__id">
				<label class="tmdt-field"><span class="screen-reader-text"><?php esc_html_e( 'ID nạp tiền', 'woodmart-child' ); ?></span><input type="text" inputmode="numeric" name="id-nap" value="<?php echo esc_attr( $tmdt_user['id'] ); ?>" data-acc-topup-id></label>
				<button class="tmdt-btn tmdt-btn--outline" type="button" data-acc-topup-find><?php echo tmdt_icon( 'search', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Tìm kiếm', 'woodmart-child' ); ?></button>
			</div>
			<div class="tmdt-topup__who" data-acc-topup-who>
				<span class="tmdt-photo tmdt-photo--empty tmdt-avatar tmdt-avatar--md" aria-hidden="true"><?php echo esc_html( $tmdt_user['initials'] ); ?></span>
				<span><strong><?php echo esc_html( $tmdt_user['name'] ); ?></strong><small>
					<?php
					/* translators: %s: ID */
					echo esc_html( sprintf( __( 'ID %s · đúng tài khoản của bạn', 'woodmart-child' ), $tmdt_user['id'] ) );
					?>
				</small></span>
				<?php echo tmdt_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<p class="tmdt-topup__miss" role="status" hidden data-acc-topup-miss><?php esc_html_e( 'Không tìm thấy tài khoản có ID này.', 'woodmart-child' ); ?></p>
		</section>

		<section class="tmdt-panel">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'step2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'step2' ) ); ?></h2>
			<div class="tmdt-methods">
				<?php foreach ( $tmdt_methods as $tmdt_i => $tmdt_m ) : ?>
					<label class="tmdt-method">
						<input type="radio" name="phuong-thuc" value="<?php echo esc_attr( $tmdt_m[0] ); ?>" data-label="<?php echo esc_attr( $tmdt_m[2] ); ?>"<?php checked( $tmdt_method0[0], $tmdt_m[0] ); ?>>
						<?php echo tmdt_icon( $tmdt_m[1], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><strong<?php echo tmdt_block_edit( 'methods.' . (int) $tmdt_i . '.title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_m[2] ); ?></strong><small<?php echo tmdt_block_edit( 'methods.' . (int) $tmdt_i . '.sub' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_m[3] ); ?></small></span>
					</label>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="tmdt-panel">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'step3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'step3' ) ); ?></h2>
			<div class="tmdt-packs" role="radiogroup" aria-label="<?php esc_attr_e( 'Gói kim cương', 'woodmart-child' ); ?>">
				<?php foreach ( $tmdt_packs as $tmdt_i => $tmdt_pack ) : ?>
					<?php $tmdt_unit = (int) round( $tmdt_pack['vnd'] / $tmdt_pack['diamonds'] ); ?>
					<label class="tmdt-pack">
						<input type="radio" name="goi" value="<?php echo (int) $tmdt_pack['vnd']; ?>" data-gems="<?php echo (int) $tmdt_pack['diamonds']; ?>" data-unit="<?php echo esc_attr( $tmdt_unit ); ?>"<?php checked( 0, $tmdt_i ); ?>>
						<span class="tmdt-pack__box">
							<?php if ( $tmdt_pack['bonus'] ) : ?>
								<span class="tmdt-pack__bonus"><?php esc_html_e( 'Bonus', 'woodmart-child' ); ?></span>
							<?php endif; ?>
							<?php echo tmdt_diamonds( $tmdt_pack['diamonds'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<small><?php echo esc_html( tmdt_vnd( $tmdt_pack['vnd'] ) ); ?></small>
							<em>
								<?php
								/* translators: %s: đơn giá */
								echo esc_html( sprintf( __( '%s/kim cương', 'woodmart-child' ), tmdt_vnd( $tmdt_unit ) ) );
								?>
							</em>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</section>
	</div>

	<aside class="tmdt-topup__side">
		<section class="tmdt-panel tmdt-ordersum">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'summary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'summary' ) ); ?></h2>
			<dl>
				<div><dt><?php esc_html_e( 'Tài khoản', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( $tmdt_user['name'] ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Phương thức', 'woodmart-child' ); ?></dt><dd data-acc-sum="method"><?php echo esc_html( $tmdt_method0[2] ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Gói', 'woodmart-child' ); ?></dt><dd data-acc-sum="pack"><?php echo $tmdt_first ? esc_html( '1 × ' . tmdt_vnd( $tmdt_first['vnd'] ) ) : ''; ?></dd></div>
				<div><dt><?php esc_html_e( 'Đơn giá', 'woodmart-child' ); ?></dt><dd data-acc-sum="unit"><?php echo $tmdt_first ? esc_html( sprintf( /* translators: %s: đơn giá */ __( '%s/kim cương', 'woodmart-child' ), tmdt_vnd( round( $tmdt_first['vnd'] / $tmdt_first['diamonds'] ) ) ) ) : ''; ?></dd></div>
				<div class="tmdt-ordersum__gems"><dt><?php esc_html_e( 'Bạn nhận', 'woodmart-child' ); ?></dt><dd data-topup-gems><?php echo $tmdt_first ? tmdt_diamonds( $tmdt_first['diamonds'], 18 ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd></div>
				<div class="tmdt-ordersum__total"><dt><?php esc_html_e( 'Tổng thanh toán', 'woodmart-child' ); ?></dt><dd data-acc-sum="total"><?php echo $tmdt_first ? esc_html( tmdt_vnd( $tmdt_first['vnd'] ) ) : ''; ?></dd></div>
			</dl>
			<label class="tmdt-check"><input type="checkbox" required data-agree> <span><?php esc_html_e( 'Tôi đủ 18 tuổi và đồng ý Thỏa thuận nạp: giao dịch không hoàn hủy, tuân thủ', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a> <?php esc_html_e( 'và', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'privacy' ) ); ?>"><?php esc_html_e( 'Chính sách bảo mật', 'woodmart-child' ); ?></a>.</span></label>
			<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit" disabled data-agree-target<?php echo tmdt_block_edit( 'submit' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'submit' ) ); ?></button>
			<p class="tmdt-hint"><?php esc_html_e( 'Bấm Thanh toán ngay để tạo đơn, rồi chọn cách thanh toán ở bước tiếp theo. Kim cương được cộng tự động ngay khi nhận được tiền.', 'woodmart-child' ); ?></p>
		</section>
		<?php if ( $tmdt_warns ) : ?>
			<div class="tmdt-warnbox" role="note">
				<?php echo tmdt_icon( 'shield', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div>
					<strong<?php echo tmdt_block_edit( 'warnTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'warnTitle' ) ); ?></strong>
					<ul>
						<?php foreach ( $tmdt_warns as $tmdt_w ) : ?>
							<?php // Không sửa trực tiếp: chữ có thể chứa {thuong_hieu}, sửa ở cột phải. ?>
							<li><?php echo esc_html( tmdt_brand_text( $tmdt_w['text'] ) ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php endif; ?>
	</aside>
</form>
