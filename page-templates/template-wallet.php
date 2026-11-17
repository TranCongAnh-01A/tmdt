<?php
/**
 * Template Name: GGStudio: Ví
 *
 * Hai loại kim cương (minh họa): kim cương đang có để thuê, và kim cương Provider nhận được để rút.
 * Chi tiêu theo 3 dịch vụ và giao dịch gần đây.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_user   = tmdt_demo_user();
$tmdt_stats  = tmdt_demo_provider_stats();
$tmdt_rate   = (int) tmdt_option( 'tmdt_payout_rate' );
$tmdt_ledger = tmdt_demo_ledger();

// Tỷ giá nạp tốt nhất (đ/kim cương) từ bảng mệnh giá, để so với tỷ giá rút.
$tmdt_buy = 0;
foreach ( tmdt_topup_packages() as $tmdt_pack ) {
	$tmdt_unit = $tmdt_pack['vnd'] / $tmdt_pack['diamonds'];
	$tmdt_buy  = $tmdt_buy ? min( $tmdt_buy, $tmdt_unit ) : $tmdt_unit;
}

$tmdt_by_service = array(
	'partner' => 0,
	'coach'   => 0,
	'editor'  => 0,
);
foreach ( $tmdt_ledger as $tmdt_t ) {
	if ( 'spend' === $tmdt_t['type'] && isset( $tmdt_by_service[ $tmdt_t['service'] ] ) ) {
		$tmdt_by_service[ $tmdt_t['service'] ] += abs( $tmdt_t['amount'] );
	}
}
$tmdt_spent = array_sum( $tmdt_by_service );
$tmdt_top   = max( 1, max( $tmdt_by_service ) );
$tmdt_note  = array(
	'partner' => __( 'Theo giờ', 'woodmart-child' ),
	'coach'   => __( 'Theo giờ', 'woodmart-child' ),
	'editor'  => __( 'Phí kết nối 1 giờ', 'woodmart-child' ),
);

get_template_part(
	'template-parts/account-start',
	null,
	array( 'desc' => __( 'Kim cương nạp dùng để thuê. Kim cương nhận được khi làm Provider thì rút về ngân hàng.', 'woodmart-child' ) )
);
?>
<section class="tmdt-panel">
	<div class="tmdt-walletcards">
		<div class="tmdt-walletcard tmdt-walletcard--gem">
			<span><?php esc_html_e( 'Kim cương đang có', 'woodmart-child' ); ?></span>
			<strong><?php echo tmdt_diamonds( $tmdt_user['balance'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
			<small><?php esc_html_e( 'Dùng để thuê Partner, Coach và kết nối Editor.', 'woodmart-child' ); ?></small>
			<a class="tmdt-walletcard__btn" href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>"><?php esc_html_e( 'Nạp', 'woodmart-child' ); ?></a>
		</div>
		<div class="tmdt-walletcard tmdt-walletcard--earn">
			<span><?php esc_html_e( 'Kim cương nhận được (Provider)', 'woodmart-child' ); ?></span>
			<strong><?php echo tmdt_diamonds( $tmdt_stats['earned_month'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
			<small>
				<?php
				/* translators: %s: số tiền */
				echo esc_html( sprintf( __( 'Rút được khoảng %s', 'woodmart-child' ), tmdt_vnd( $tmdt_stats['earned_month'] * $tmdt_rate ) ) );
				?>
			</small>
			<button class="tmdt-walletcard__btn" type="button" data-demo-action><?php esc_html_e( 'Rút', 'woodmart-child' ); ?></button>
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
			<strong><?php esc_html_e( 'Cần KYC · xử lý 1–3 ngày làm việc', 'woodmart-child' ); ?></strong>
		</li>
	</ul>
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
			<button type="button" data-tab="day"><?php esc_html_e( 'Hôm nay', 'woodmart-child' ); ?></button>
			<button type="button" data-tab="week"><?php esc_html_e( 'Tuần này', 'woodmart-child' ); ?></button>
			<button type="button" class="is-active" data-tab="month"><?php esc_html_e( 'Tháng này', 'woodmart-child' ); ?></button>
		</div>
	</div>
	<div class="tmdt-income">
		<ul class="tmdt-spendbars">
			<?php foreach ( $tmdt_by_service as $tmdt_key => $tmdt_v ) : ?>
				<li class="tmdt-svc tmdt-svc--<?php echo esc_attr( $tmdt_key ); ?>">
					<span class="tmdt-spendbars__label"><span class="tmdt-svc__tag"><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></span><small><?php echo esc_html( $tmdt_note[ $tmdt_key ] ); ?></small></span>
					<span class="tmdt-spendbars__track"><span style="--v: <?php echo esc_attr( round( $tmdt_v / $tmdt_top * 100 ) ); ?>%"></span></span>
					<?php echo tmdt_diamonds( $tmdt_v, 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="tmdt-sumcards">
			<div class="tmdt-sumcard"><span><?php esc_html_e( 'Tổng đã chi', 'woodmart-child' ); ?></span><?php echo tmdt_diamonds( $tmdt_spent, 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="tmdt-sumcard"><span><?php esc_html_e( 'Hôm qua', 'woodmart-child' ); ?></span><?php echo tmdt_diamonds( 0, 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
	</div>
</section>

<section class="tmdt-panel">
	<div class="tmdt-panel__head">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Giao dịch gần đây', 'woodmart-child' ); ?></h2>
		<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'wallet_history' ) ); ?>"><?php esc_html_e( 'Xem tất cả', 'woodmart-child' ); ?></a>
	</div>
	<?php get_template_part( 'template-parts/account-ledger', null, array( 'rows' => array_slice( $tmdt_ledger, 0, 5 ) ) ); ?>
</section>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
