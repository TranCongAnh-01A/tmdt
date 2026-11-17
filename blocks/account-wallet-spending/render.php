<?php
/**
 * Khối "Ví: Chi tiêu theo dịch vụ" (tmdt/account-wallet-spending). HTML giữ như phần giữa template-wallet.php cũ.
 * Chi tiêu kim cương theo 3 dịch vụ, tính từ giao dịch minh họa (tmdt_demo_ledger()). Nút ngày chạy bằng main.js ([data-tabs]).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_by_service = array(
	'partner' => 0,
	'coach'   => 0,
	'editor'  => 0,
);
foreach ( tmdt_demo_ledger() as $tmdt_t ) {
	if ( 'spend' === $tmdt_t['type'] && isset( $tmdt_by_service[ $tmdt_t['service'] ] ) ) {
		$tmdt_by_service[ $tmdt_t['service'] ] += abs( $tmdt_t['amount'] );
	}
}
$tmdt_spent = array_sum( $tmdt_by_service );
$tmdt_top   = max( 1, max( $tmdt_by_service ) );
$tmdt_note  = array(
	'partner' => 'notePartner',
	'coach'   => 'noteCoach',
	'editor'  => 'noteEditor',
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-panel' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-tabs>
	<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'title' ) ); ?></h2>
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
					<span class="tmdt-spendbars__label"><span class="tmdt-svc__tag"><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></span><small<?php echo tmdt_block_edit( $tmdt_note[ $tmdt_key ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, $tmdt_note[ $tmdt_key ] ) ); ?></small></span>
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
