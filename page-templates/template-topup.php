<?php
/**
 * Template Name: GGStudio: Nạp kim cương
 *
 * Luồng nạp theo spec mục 4.5: xác nhận ID → phương thức → gói → chi tiết đơn → đồng ý → thanh toán.
 * Bảng mệnh giá ở Giao diện → Tùy biến → GGStudio. Chưa nối cổng thanh toán:
 * plugin thanh toán (VNPay/PayOS) sẽ gắn vào form này ở bước cuối. Giữ nguyên <form data-topup>, name="goi", name="phuong-thuc".
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_user    = tmdt_demo_user();
$tmdt_packs   = tmdt_topup_packages();
$tmdt_first   = $tmdt_packs ? $tmdt_packs[0] : null;
$tmdt_methods = array(
	'qr'   => array( 'grid', __( 'Quét mã QR ngân hàng', 'woodmart-child' ), __( 'VietQR, mọi ngân hàng', 'woodmart-child' ) ),
	'atm'  => array( 'wallet', __( 'Thẻ ATM nội địa', 'woodmart-child' ), __( 'Có Internet Banking', 'woodmart-child' ) ),
	'card' => array( 'coin', __( 'Thẻ Visa / Mastercard', 'woodmart-child' ), __( 'Thẻ quốc tế', 'woodmart-child' ) ),
);

get_template_part(
	'template-parts/account-start',
	null,
	array( 'desc' => __( 'Nạp tiền để nhận kim cương, dùng thuê Partner, Coach và kết nối Editor.', 'woodmart-child' ) )
);
?>
<form class="tmdt-form tmdt-topup" data-demo-form data-topup>
	<div class="tmdt-topup__main">
		<section class="tmdt-panel">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( '1. Tài khoản nhận kim cương', 'woodmart-child' ); ?></h2>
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
			<p class="tmdt-topup__miss" role="status" hidden data-acc-topup-miss><?php esc_html_e( 'Không tìm thấy ID này (minh họa: chỉ có ID của bạn).', 'woodmart-child' ); ?></p>
		</section>

		<section class="tmdt-panel">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( '2. Phương thức thanh toán', 'woodmart-child' ); ?></h2>
			<div class="tmdt-methods">
				<?php foreach ( $tmdt_methods as $tmdt_key => $tmdt_m ) : ?>
					<label class="tmdt-method">
						<input type="radio" name="phuong-thuc" value="<?php echo esc_attr( $tmdt_key ); ?>" data-label="<?php echo esc_attr( $tmdt_m[1] ); ?>"<?php checked( 'qr', $tmdt_key ); ?>>
						<?php echo tmdt_icon( $tmdt_m[0], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><strong><?php echo esc_html( $tmdt_m[1] ); ?></strong><small><?php echo esc_html( $tmdt_m[2] ); ?></small></span>
					</label>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="tmdt-panel">
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( '3. Chọn gói', 'woodmart-child' ); ?></h2>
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
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Chi tiết đơn hàng', 'woodmart-child' ); ?></h2>
			<dl>
				<div><dt><?php esc_html_e( 'Tài khoản', 'woodmart-child' ); ?></dt><dd><?php echo esc_html( $tmdt_user['name'] ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Phương thức', 'woodmart-child' ); ?></dt><dd data-acc-sum="method"><?php echo esc_html( $tmdt_methods['qr'][1] ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Gói', 'woodmart-child' ); ?></dt><dd data-acc-sum="pack"><?php echo $tmdt_first ? esc_html( '1 × ' . tmdt_vnd( $tmdt_first['vnd'] ) ) : ''; ?></dd></div>
				<div><dt><?php esc_html_e( 'Đơn giá', 'woodmart-child' ); ?></dt><dd data-acc-sum="unit"><?php echo $tmdt_first ? esc_html( sprintf( /* translators: %s: đơn giá */ __( '%s/kim cương', 'woodmart-child' ), tmdt_vnd( round( $tmdt_first['vnd'] / $tmdt_first['diamonds'] ) ) ) ) : ''; ?></dd></div>
				<div class="tmdt-ordersum__gems"><dt><?php esc_html_e( 'Bạn nhận', 'woodmart-child' ); ?></dt><dd data-topup-gems><?php echo $tmdt_first ? tmdt_diamonds( $tmdt_first['diamonds'], 18 ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd></div>
				<div class="tmdt-ordersum__total"><dt><?php esc_html_e( 'Tổng thanh toán', 'woodmart-child' ); ?></dt><dd data-acc-sum="total"><?php echo $tmdt_first ? esc_html( tmdt_vnd( $tmdt_first['vnd'] ) ) : ''; ?></dd></div>
			</dl>
			<label class="tmdt-check"><input type="checkbox" required data-agree> <span><?php esc_html_e( 'Tôi đủ 18 tuổi và đồng ý Thỏa thuận nạp: giao dịch không hoàn hủy, tuân thủ', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a> <?php esc_html_e( 'và', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'privacy' ) ); ?>"><?php esc_html_e( 'Chính sách bảo mật', 'woodmart-child' ); ?></a>.</span></label>
			<button class="tmdt-btn tmdt-btn--primary tmdt-btn--wide" type="submit" disabled data-agree-target><?php esc_html_e( 'Thanh toán ngay', 'woodmart-child' ); ?></button>
			<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Bản minh họa: cổng thanh toán sẽ được gắn ở bước cuối.', 'woodmart-child' ); ?></p>
		</section>
		<div class="tmdt-warnbox" role="note">
			<?php echo tmdt_icon( 'shield', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div>
				<strong><?php esc_html_e( 'Lưu ý an toàn', 'woodmart-child' ); ?></strong>
				<ul>
					<li><?php esc_html_e( 'Chỉ người từ 18 tuổi trở lên được nạp.', 'woodmart-child' ); ?></li>
					<li>
						<?php
						/* translators: %s: tên thương hiệu */
						echo esc_html( sprintf( __( '%s không bao giờ yêu cầu bạn chuyển tiền cho cá nhân.', 'woodmart-child' ), tmdt_brand_name() ) );
						?>
					</li>
					<li><?php esc_html_e( 'Không ai được hỏi mật khẩu hay mã xác minh (OTP) của bạn.', 'woodmart-child' ); ?></li>
				</ul>
			</div>
		</div>
	</aside>
</form>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
