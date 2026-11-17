<?php
/**
 * Khối "Kênh Provider: Chỉ số" (tmdt/account-dash-stats). HTML giữ như template-provider-dashboard.php cũ.
 * 5 thẻ chỉ số (minh họa, tmdt_demo_provider_stats()).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_stats = tmdt_demo_provider_stats();
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-panel' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'title' ) ); ?></h2>
	<div class="tmdt-statcards tmdt-statcards--5">
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Xếp hạng thu nhập 30 ngày', 'woodmart-child' ); ?></p>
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
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Thời gian trả lời', 'woodmart-child' ); ?></p>
			<strong>
				<?php
				/* translators: %d: số phút */
				echo esc_html( sprintf( __( '%d phút', 'woodmart-child' ), $tmdt_stats['reply_time'] ) );
				?>
			</strong>
			<small><?php esc_html_e( 'Trung bình', 'woodmart-child' ); ?></small>
		</div>
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Chat thành đơn', 'woodmart-child' ); ?></p>
			<strong><?php echo esc_html( $tmdt_stats['chat_to_paid'] . '%' ); ?></strong>
			<small><?php esc_html_e( 'Khách nhắn tin rồi thanh toán', 'woodmart-child' ); ?></small>
		</div>
	</div>
</section>
