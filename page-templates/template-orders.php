<?php
/**
 * Template Name: GGStudio: Lịch sử đặt đơn
 *
 * Đơn của người thuê theo trạng thái (minh họa).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_tabs = array(
	'waiting' => array( __( 'Đợi nhận đơn', 'woodmart-child' ), array( 'paid' ) ),
	'doing'   => array( __( 'Đang tiến hành', 'woodmart-child' ), array( 'in_progress', 'disputed' ) ),
	'done'    => array( __( 'Đã hoàn thành', 'woodmart-child' ), array( 'completed' ) ),
	'cancel'  => array( __( 'Đã hủy', 'woodmart-child' ), array( 'cancelled' ) ),
);

$tmdt_orders = array();
foreach ( tmdt_demo_orders() as $tmdt_o ) {
	$tmdt_o['p'] = tmdt_get_provider( $tmdt_o['provider'] );
	if ( $tmdt_o['p'] ) {
		$tmdt_orders[] = $tmdt_o;
	}
}

get_template_part( 'template-parts/account-start' );
?>
<section class="tmdt-panel tmdt-panel--flush" data-tabs>
	<div class="tmdt-tabs tmdt-tabs--left" role="tablist">
		<?php $tmdt_first = true; ?>
		<?php foreach ( $tmdt_tabs as $tmdt_key => $tmdt_tab ) : ?>
			<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_tab[0] ); ?></button>
			<?php $tmdt_first = false; ?>
		<?php endforeach; ?>
	</div>

	<?php $tmdt_first = true; ?>
	<?php foreach ( $tmdt_tabs as $tmdt_key => $tmdt_tab ) : ?>
		<?php
		$tmdt_rows = array_filter(
			$tmdt_orders,
			function ( $o ) use ( $tmdt_tab ) {
				return in_array( $o['status'], $tmdt_tab[1], true );
			}
		);
		?>
		<div class="tmdt-panel__body" data-tab-panel="<?php echo esc_attr( $tmdt_key ); ?>"<?php echo $tmdt_first ? '' : ' hidden'; ?>>
			<?php if ( $tmdt_rows ) : ?>
				<ul class="tmdt-rows">
					<?php foreach ( $tmdt_rows as $tmdt_o ) : ?>
						<li class="tmdt-row tmdt-row--order">
							<a class="tmdt-row__who" href="<?php echo esc_url( $tmdt_o['p']['url'] ); ?>">
								<?php echo tmdt_photo( $tmdt_o['p'], 'tmdt-avatar tmdt-avatar--md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>
									<strong><?php echo esc_html( $tmdt_o['p']['name'] ); ?></strong>
									<small>
										<?php
										echo esc_html( '#' . $tmdt_o['code'] . ' · ' . $tmdt_o['date'] . ' · ' );
										if ( $tmdt_o['hours'] ) {
											/* translators: %d: số giờ */
											echo esc_html( sprintf( __( '%d giờ', 'woodmart-child' ), $tmdt_o['hours'] ) );
										} else {
											esc_html_e( 'Kết nối Editor', 'woodmart-child' );
										}
										?>
									</small>
								</span>
							</a>
							<span class="tmdt-status tmdt-status--<?php echo esc_attr( $tmdt_o['status'] ); ?>"><?php echo esc_html( tmdt_order_status_label( $tmdt_o['status'] ) ); ?></span>
							<span class="tmdt-row__amount"><?php echo tmdt_diamonds( $tmdt_o['total'], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php if ( 'completed' === $tmdt_o['status'] && ! $tmdt_o['reviewed'] ) : ?>
								<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( $tmdt_o['p']['url'] ); ?>"><?php esc_html_e( 'Đánh giá', 'woodmart-child' ); ?></a>
							<?php elseif ( 'in_progress' === $tmdt_o['status'] ) : ?>
								<a class="tmdt-btn tmdt-btn--outline tmdt-btn--sm" href="<?php echo esc_url( tmdt_chat_url( $tmdt_o['p'] ) ); ?>"><?php esc_html_e( 'Nhắn tin', 'woodmart-child' ); ?></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<?php get_template_part( 'template-parts/empty-state' ); ?>
			<?php endif; ?>
		</div>
		<?php $tmdt_first = false; ?>
	<?php endforeach; ?>
</section>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
