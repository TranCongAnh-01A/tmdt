<?php
/**
 * Khối "Kênh Provider: Thu nhập" (tmdt/account-dash-income). HTML giữ như template-provider-dashboard.php cũ.
 * Biểu đồ 7 ngày, tổng nhận, thu nhập tháng này theo dịch vụ (minh họa). Nút ngày chạy bằng main.js ([data-tabs]).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_stats  = tmdt_demo_provider_stats();
$tmdt_income = tmdt_demo_income_by_service();
$tmdt_max    = max( 1, max( $tmdt_stats['week'] ) );
$tmdt_days   = array( 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN' );
$tmdt_sub    = tmdt_block_text( $attributes, 'subtitle' );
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
			<button type="button" class="is-active" data-tab="day"><?php esc_html_e( 'Hôm nay', 'woodmart-child' ); ?></button>
			<button type="button" data-tab="week"><?php esc_html_e( 'Tuần này', 'woodmart-child' ); ?></button>
			<button type="button" data-tab="month"><?php esc_html_e( 'Tháng này', 'woodmart-child' ); ?></button>
		</div>
	</div>
	<div class="tmdt-income">
		<div class="tmdt-bars" role="img" aria-label="<?php esc_attr_e( 'Thu nhập 7 ngày gần nhất', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_stats['week'] as $tmdt_i => $tmdt_v ) : ?>
				<span class="tmdt-bars__col">
					<span class="tmdt-bars__bar" style="--v: <?php echo esc_attr( round( $tmdt_v / $tmdt_max * 100 ) ); ?>%"><b><?php echo esc_html( number_format_i18n( $tmdt_v ) ); ?></b></span>
					<small><?php echo esc_html( $tmdt_days[ $tmdt_i ] ); ?></small>
				</span>
			<?php endforeach; ?>
		</div>
		<div class="tmdt-sumcards">
			<div class="tmdt-sumcard"><span><?php esc_html_e( 'Tổng kim cương nhận', 'woodmart-child' ); ?></span><?php echo tmdt_diamonds( $tmdt_stats['earned_all'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="tmdt-sumcard"><span><?php esc_html_e( 'Tháng này', 'woodmart-child' ); ?></span><?php echo tmdt_diamonds( $tmdt_stats['earned_month'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
	</div>

	<?php if ( '' !== $tmdt_sub ) : ?>
		<h3 class="tmdt-subtitle"<?php echo tmdt_block_edit( 'subtitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_sub ); ?></h3>
	<?php endif; ?>
	<div class="tmdt-svcincome">
		<?php foreach ( $tmdt_income as $tmdt_key => $tmdt_row ) : ?>
			<div class="tmdt-svc tmdt-svc--<?php echo esc_attr( $tmdt_key ); ?> tmdt-svcincome__card">
				<span class="tmdt-svc__tag"><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></span>
				<?php if ( 'editor' === $tmdt_key ) : ?>
					<strong class="tmdt-svcincome__none"><?php esc_html_e( 'Không tính trên web', 'woodmart-child' ); ?></strong>
					<small<?php echo tmdt_block_edit( 'editorNote' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'editorNote' ) ); ?></small>
				<?php else : ?>
					<strong><?php echo tmdt_diamonds( $tmdt_row['diamonds'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					<small>
						<?php
						/* translators: 1: số đơn, 2: số giờ */
						echo esc_html( sprintf( __( '%1$d đơn · %2$d giờ · nhận đủ, không hoa hồng', 'woodmart-child' ), $tmdt_row['orders'], $tmdt_row['hours'] ) );
						?>
					</small>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
