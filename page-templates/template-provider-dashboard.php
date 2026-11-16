<?php
/**
 * Template Name: GGStudio: Tổng quan (Kênh Provider)
 *
 * Tổng quan tài khoản Provider: xếp hạng, thu nhập theo khoảng thời gian (số liệu minh họa).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_stats = tmdt_demo_provider_stats();
$tmdt_max   = max( $tmdt_stats['week'] );
$tmdt_days  = array( 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN' );

get_template_part( 'template-parts/account-start' );
?>
<section class="tmdt-panel">
	<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Xếp hạng', 'woodmart-child' ); ?></h2>
	<div class="tmdt-statcards">
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Xếp hạng thu nhập trong 30 ngày gần đây', 'woodmart-child' ); ?></p>
			<a href="<?php echo esc_url( tmdt_url( 'ranking' ) ); ?>"><?php esc_html_e( 'Chưa lên bảng xếp hạng', 'woodmart-child' ); ?></a>
		</div>
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Điểm đánh giá', 'woodmart-child' ); ?></p>
			<strong><?php echo tmdt_icon( 'star', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( number_format_i18n( $tmdt_stats['rating'], 1 ) ); ?></strong>
			<small>
				<?php
				/* translators: %d: số đánh giá */
				echo esc_html( sprintf( __( '%d đánh giá', 'woodmart-child' ), $tmdt_stats['reviews'] ) );
				?>
			</small>
		</div>
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Đơn tháng này', 'woodmart-child' ); ?></p>
			<strong><?php echo esc_html( number_format_i18n( $tmdt_stats['orders_month'] ) ); ?></strong>
			<small>
				<?php
				/* translators: %d: số giờ */
				echo esc_html( sprintf( __( '%d giờ chơi', 'woodmart-child' ), $tmdt_stats['hours_month'] ) );
				?>
			</small>
		</div>
	</div>
</section>

<section class="tmdt-panel" data-tabs>
	<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Thu nhập', 'woodmart-child' ); ?></h2>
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
</section>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
