<?php
/**
 * Khối "Ví: Số dư và tỷ giá" (tmdt/account-wallet-cards). HTML giữ như phần đầu template-wallet.php cũ.
 * Hai loại kim cương (minh họa): đang có để thuê, và Provider nhận được để rút. Tỷ giá nạp lấy từ bảng mệnh giá,
 * tỷ giá rút ở Giao diện → Tùy biến → GGStudio.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_user  = tmdt_current_member();
$tmdt_stats = tmdt_demo_provider_stats();
$tmdt_rate  = (int) tmdt_option( 'tmdt_payout_rate' );

// Tỷ giá nạp tốt nhất (đ/kim cương) từ bảng mệnh giá, để so với tỷ giá rút.
$tmdt_buy = 0;
foreach ( tmdt_topup_packages() as $tmdt_pack ) {
	$tmdt_unit = $tmdt_pack['vnd'] / $tmdt_pack['diamonds'];
	$tmdt_buy  = $tmdt_buy ? min( $tmdt_buy, $tmdt_unit ) : $tmdt_unit;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-panel' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="tmdt-walletcards">
		<div class="tmdt-walletcard tmdt-walletcard--gem">
			<span<?php echo tmdt_block_edit( 'gemTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'gemTitle' ) ); ?></span>
			<strong><?php echo tmdt_diamonds( $tmdt_user['balance'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
			<small<?php echo tmdt_block_edit( 'gemText' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'gemText' ) ); ?></small>
			<a class="tmdt-walletcard__btn" href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>"<?php echo tmdt_block_edit( 'gemBtn' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'gemBtn' ) ); ?></a>
		</div>
		<div class="tmdt-walletcard tmdt-walletcard--earn">
			<span<?php echo tmdt_block_edit( 'earnTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'earnTitle' ) ); ?></span>
			<strong><?php echo tmdt_diamonds( $tmdt_stats['earned_month'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
			<small>
				<?php
				/* translators: %s: số tiền */
				echo esc_html( sprintf( __( 'Rút được khoảng %s', 'woodmart-child' ), tmdt_vnd( $tmdt_stats['earned_month'] * $tmdt_rate ) ) );
				?>
			</small>
			<button class="tmdt-walletcard__btn" type="button" data-demo-action<?php echo tmdt_block_edit( 'earnBtn' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'earnBtn' ) ); ?></button>
		</div>
	</div>
	<ul class="tmdt-rates">
		<li>
			<span><?php esc_html_e( 'Tỷ giá nạp', 'woodmart-child' ); ?></span>
			<strong>
				<?php
				/* translators: %s: số tiền */
				echo esc_html( sprintf( __( 'từ %s / kim cương', 'woodmart-child' ), tmdt_vnd( round( $tmdt_buy ) ) ) );
				?>
			</strong>
		</li>
		<li>
			<span><?php esc_html_e( 'Tỷ giá rút', 'woodmart-child' ); ?></span>
			<strong>
				<?php
				/* translators: %s: số tiền */
				echo esc_html( sprintf( __( '%s / kim cương', 'woodmart-child' ), tmdt_vnd( $tmdt_rate ) ) );
				?>
			</strong>
		</li>
		<li>
			<span><?php esc_html_e( 'Rút tiền', 'woodmart-child' ); ?></span>
			<strong<?php echo tmdt_block_edit( 'payout' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'payout' ) ); ?></strong>
		</li>
	</ul>
	<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Bản minh họa: chức năng rút tiền chưa hoạt động.', 'woodmart-child' ); ?></p>
</section>
