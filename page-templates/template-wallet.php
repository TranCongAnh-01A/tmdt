<?php
/**
 * Template Name: GGStudio: Ví
 *
 * Số dư kim cương (minh họa), số kim cương Provider có thể rút, thống kê chi tiêu.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_user  = tmdt_demo_user();
$tmdt_stats = tmdt_demo_provider_stats();
$tmdt_rate  = (int) tmdt_option( 'tmdt_payout_rate' );
$tmdt_spent = 0;
foreach ( tmdt_demo_transactions() as $tmdt_t ) {
	if ( 'spend' === $tmdt_t['type'] ) {
		$tmdt_spent += abs( $tmdt_t['amount'] );
	}
}

get_template_part( 'template-parts/account-start' );
?>
<section class="tmdt-panel">
	<div class="tmdt-walletcards">
		<div class="tmdt-walletcard tmdt-walletcard--gem">
			<span><?php esc_html_e( 'Kim cương', 'woodmart-child' ); ?></span>
			<strong><?php echo tmdt_diamonds( $tmdt_user['balance'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
			<a class="tmdt-walletcard__btn" href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>"><?php esc_html_e( 'Nạp', 'woodmart-child' ); ?></a>
		</div>
		<div class="tmdt-walletcard tmdt-walletcard--earn">
			<span><?php esc_html_e( 'Kim cương nhận được (Provider)', 'woodmart-child' ); ?></span>
			<strong><?php echo tmdt_diamonds( $tmdt_stats['earned_month'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
			<small>
				<?php
				/* translators: 1: tỷ giá, 2: số tiền */
				echo esc_html( sprintf( __( '1 kim cương = %1$s · rút được khoảng %2$s', 'woodmart-child' ), tmdt_vnd( $tmdt_rate ), tmdt_vnd( $tmdt_stats['earned_month'] * $tmdt_rate ) ) );
				?>
			</small>
			<button class="tmdt-walletcard__btn" type="button" data-demo-action><?php esc_html_e( 'Rút', 'woodmart-child' ); ?></button>
		</div>
	</div>
	<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Bản minh họa: chức năng rút tiền chưa hoạt động.', 'woodmart-child' ); ?></p>
</section>

<section class="tmdt-panel" data-tabs>
	<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Chi tiêu', 'woodmart-child' ); ?></h2>
	<div class="tmdt-filterbar">
		<div class="tmdt-daterange">
			<input type="date" aria-label="<?php esc_attr_e( 'Ngày bắt đầu', 'woodmart-child' ); ?>">
			<span aria-hidden="true">→</span>
			<input type="date" aria-label="<?php esc_attr_e( 'Ngày kết thúc', 'woodmart-child' ); ?>">
		</div>
		<div class="tmdt-btngroup" role="tablist">
			<button type="button" class="is-active" data-tab="day"><?php esc_html_e( 'Hôm nay', 'woodmart-child' ); ?></button>
			<button type="button" data-tab="week"><?php esc_html_e( 'Tuần này', 'woodmart-child' ); ?></button>
			<button type="button" data-tab="month"><?php esc_html_e( 'Tháng này', 'woodmart-child' ); ?></button>
		</div>
	</div>
	<div class="tmdt-income">
		<div>
			<?php get_template_part( 'template-parts/empty-state' ); ?>
			<p class="tmdt-center"><a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'wallet_history' ) ); ?>"><?php esc_html_e( 'Xem lịch sử giao dịch', 'woodmart-child' ); ?></a></p>
		</div>
		<div class="tmdt-sumcards">
			<div class="tmdt-sumcard"><span><?php esc_html_e( 'Tổng đã chi', 'woodmart-child' ); ?></span><?php echo tmdt_diamonds( $tmdt_spent, 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="tmdt-sumcard"><span><?php esc_html_e( 'Hôm qua', 'woodmart-child' ); ?></span><?php echo tmdt_diamonds( 0, 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
