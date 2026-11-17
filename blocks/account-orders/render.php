<?php
/**
 * Khối "Tài khoản: Lịch sử đặt đơn" (tmdt/account-orders). HTML giữ như template-orders.php cũ.
 * Đơn của người thuê theo trạng thái, lọc theo dịch vụ (minh họa, tmdt_demo_account_orders()).
 * Partner/Coach: thuê theo giờ (số giờ × giá/giờ). Editor: phí kết nối, phiên chat 1 giờ (spec mục 4.4, 8.3).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_tabs = array(
	'waiting' => array( __( 'Đợi nhận đơn', 'woodmart-child' ), array( 'paid' ) ),
	'doing'   => array( __( 'Đang tiến hành', 'woodmart-child' ), array( 'in_progress', 'disputed', 'chat_open' ) ),
	'done'    => array( __( 'Đã hoàn thành', 'woodmart-child' ), array( 'completed' ) ),
	'cancel'  => array( __( 'Đã hủy', 'woodmart-child' ), array( 'cancelled' ) ),
);

$tmdt_filters = array( 'all' => __( 'Tất cả dịch vụ', 'woodmart-child' ) );
foreach ( array( 'partner', 'coach', 'editor' ) as $tmdt_type ) {
	$tmdt_filters[ $tmdt_type ] = tmdt_service_label( $tmdt_type );
}

$tmdt_orders = array();
foreach ( tmdt_demo_account_orders() as $tmdt_o ) {
	$tmdt_o['p'] = $tmdt_o['provider'] ? tmdt_get_provider( $tmdt_o['provider'] ) : null;
	if ( ! $tmdt_o['p'] ) {
		$tmdt_pick   = tmdt_get_providers( $tmdt_o['service'], array( 'limit' => 2 ) );
		$tmdt_o['p'] = $tmdt_pick ? end( $tmdt_pick ) : null;
	}
	if ( ! $tmdt_o['p'] ) {
		continue;
	}
	if ( ! $tmdt_o['total'] ) {
		$tmdt_o['total'] = $tmdt_o['p']['price'] * $tmdt_o['hours'];
	}
	$tmdt_orders[] = $tmdt_o;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-panel tmdt-panel--flush' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-tabs data-acc-filter-scope>
	<div class="tmdt-tabs tmdt-tabs--left" role="tablist">
		<?php $tmdt_first = true; ?>
		<?php foreach ( $tmdt_tabs as $tmdt_key => $tmdt_tab ) : ?>
			<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_tab[0] ); ?></button>
			<?php $tmdt_first = false; ?>
		<?php endforeach; ?>
	</div>

	<?php if ( ! empty( $attributes['showFilter'] ) ) : ?>
		<div class="tmdt-svcfilter tmdt-svcfilter--pad" role="group" aria-label="<?php esc_attr_e( 'Lọc theo dịch vụ', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_filters as $tmdt_key => $tmdt_label ) : ?>
				<button type="button" class="tmdt-chip tmdt-chip--pick<?php echo 'all' === $tmdt_key ? ' is-active' : ''; ?>" aria-pressed="<?php echo 'all' === $tmdt_key ? 'true' : 'false'; ?>" data-acc-filter="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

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
				<ul class="tmdt-orders">
					<?php foreach ( $tmdt_rows as $tmdt_o ) : ?>
						<?php
						$tmdt_p      = $tmdt_o['p'];
						$tmdt_editor = 'editor' === $tmdt_o['service'];
						$tmdt_status = $tmdt_o['status'];
						if ( $tmdt_editor && 'completed' === $tmdt_status ) {
							$tmdt_status_label = __( 'Phiên đã đóng', 'woodmart-child' );
						} else {
							$tmdt_status_label = tmdt_order_status_label( $tmdt_status );
						}
						?>
						<li class="tmdt-order tmdt-svc tmdt-svc--<?php echo esc_attr( $tmdt_o['service'] ); ?>" data-service="<?php echo esc_attr( $tmdt_o['service'] ); ?>">
							<a class="tmdt-row__who" href="<?php echo esc_url( $tmdt_p['url'] ); ?>">
								<?php echo tmdt_photo( $tmdt_p, 'tmdt-avatar tmdt-avatar--md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>
									<span class="tmdt-order__name"><strong><?php echo esc_html( $tmdt_p['name'] ); ?></strong><span class="tmdt-svc__tag"><?php echo esc_html( tmdt_service_label( $tmdt_o['service'] ) ); ?></span></span>
									<small><?php echo esc_html( '#' . $tmdt_o['code'] . ' · ' . $tmdt_o['date'] ); ?></small>
								</span>
							</a>
							<span class="tmdt-order__what">
								<?php if ( $tmdt_editor ) : ?>
									<?php esc_html_e( 'Phí kết nối · phiên chat 1 giờ', 'woodmart-child' ); ?>
									<?php if ( 'chat_open' === $tmdt_status && ! empty( $tmdt_o['left'] ) ) : ?>
										<small>
											<?php
											/* translators: %d: số phút */
											echo esc_html( sprintf( __( 'Còn %d phút', 'woodmart-child' ), $tmdt_o['left'] ) );
											?>
										</small>
									<?php endif; ?>
								<?php else : ?>
									<?php
									/* translators: 1: số giờ, 2: giá mỗi giờ */
									echo esc_html( sprintf( __( '%1$d giờ × %2$s/giờ', 'woodmart-child' ), $tmdt_o['hours'], number_format_i18n( $tmdt_o['total'] / max( 1, $tmdt_o['hours'] ) ) ) );
									?>
								<?php endif; ?>
							</span>
							<span class="tmdt-status tmdt-status--<?php echo esc_attr( $tmdt_status ); ?>"><?php echo esc_html( $tmdt_status_label ); ?></span>
							<span class="tmdt-row__amount"><?php echo tmdt_diamonds( $tmdt_o['total'], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="tmdt-order__actions">
								<?php if ( in_array( $tmdt_status, array( 'paid', 'in_progress', 'chat_open', 'disputed' ), true ) ) : ?>
									<a class="tmdt-btn tmdt-btn--outline tmdt-btn--sm" href="<?php echo esc_url( tmdt_chat_url( $tmdt_p ) ); ?>"><?php esc_html_e( 'Xem chat', 'woodmart-child' ); ?></a>
								<?php endif; ?>
								<?php if ( 'in_progress' === $tmdt_status ) : ?>
									<a class="tmdt-link tmdt-order__report" href="<?php echo esc_url( tmdt_url( 'support' ) ); ?>"><?php esc_html_e( 'Khiếu nại', 'woodmart-child' ); ?></a>
								<?php endif; ?>
								<?php if ( 'completed' === $tmdt_status && ! $tmdt_o['reviewed'] ) : ?>
									<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( $tmdt_p['url'] ); ?>"><?php esc_html_e( 'Đánh giá', 'woodmart-child' ); ?></a>
								<?php endif; ?>
								<?php if ( in_array( $tmdt_status, array( 'completed', 'cancelled' ), true ) ) : ?>
									<a class="tmdt-btn tmdt-btn--outline tmdt-btn--sm" href="<?php echo esc_url( $tmdt_p['url'] . '#dat-don' ); ?>"><?php echo $tmdt_editor ? esc_html__( 'Kết nối lại', 'woodmart-child' ) : esc_html__( 'Thuê lại', 'woodmart-child' ); ?></a>
								<?php endif; ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
				<p class="tmdt-empty-filter" hidden data-acc-filter-empty><?php echo esc_html( tmdt_block_text( $attributes, 'filterEmpty' ) ); ?></p>
			<?php else : ?>
				<?php get_template_part( 'template-parts/empty-state' ); ?>
			<?php endif; ?>
		</div>
		<?php $tmdt_first = false; ?>
	<?php endforeach; ?>
</section>
