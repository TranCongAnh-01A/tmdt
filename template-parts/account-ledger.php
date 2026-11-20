<?php
/**
 * Bảng giao dịch ví (trang Ví và Lịch sử ví). Trên mobile mỗi dòng thành một thẻ (account.css).
 * Dòng có data-type để tab lọc của main.js ([data-filter-table]) ẩn/hiện.
 *
 * $args: rows (mảng từ tmdt_wallet_rows() hoặc tmdt_demo_ledger()); rỗng thì hiện trạng thái trống.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_rows  = isset( $args['rows'] ) ? $args['rows'] : array();
$tmdt_types = array(
	'topup'   => __( 'Nạp', 'woodmart-child' ),
	'spend'   => __( 'Chi', 'woodmart-child' ),
	'receive' => __( 'Nhận', 'woodmart-child' ),
	'refund'  => __( 'Hoàn', 'woodmart-child' ),
);
$tmdt_col   = array(
	'type'    => __( 'Loại', 'woodmart-child' ),
	'service' => __( 'Dịch vụ', 'woodmart-child' ),
	'title'   => __( 'Nội dung', 'woodmart-child' ),
	'amount'  => __( 'Kim cương', 'woodmart-child' ),
	'date'    => __( 'Thời gian', 'woodmart-child' ),
	'note'    => __( 'Ghi chú', 'woodmart-child' ),
);
if ( ! $tmdt_rows ) {
	get_template_part( 'template-parts/empty-state', null, array( 'text' => __( 'Chưa có giao dịch kim cương nào. Nạp kim cương để bắt đầu.', 'woodmart-child' ) ) );
	return;
}
?>
<div class="tmdt-tablewrap tmdt-ledger">
	<table class="tmdt-table">
		<thead>
			<tr>
				<?php foreach ( $tmdt_col as $tmdt_label ) : ?>
					<th scope="col"><?php echo esc_html( $tmdt_label ); ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $tmdt_rows as $tmdt_t ) : ?>
				<tr data-type="<?php echo esc_attr( $tmdt_t['type'] ); ?>" data-service="<?php echo esc_attr( $tmdt_t['service'] ); ?>">
					<td data-label="<?php echo esc_attr( $tmdt_col['type'] ); ?>"><span class="tmdt-status tmdt-status--<?php echo esc_attr( $tmdt_t['type'] ); ?>"><?php echo esc_html( isset( $tmdt_types[ $tmdt_t['type'] ] ) ? $tmdt_types[ $tmdt_t['type'] ] : $tmdt_t['type'] ); ?></span></td>
					<td data-label="<?php echo esc_attr( $tmdt_col['service'] ); ?>">
						<?php if ( $tmdt_t['service'] ) : ?>
							<span class="tmdt-svc tmdt-svc--<?php echo esc_attr( $tmdt_t['service'] ); ?>"><span class="tmdt-svc__tag"><?php echo esc_html( tmdt_service_label( $tmdt_t['service'] ) ); ?></span></span>
						<?php else : ?>
							<span class="tmdt-muted">—</span>
						<?php endif; ?>
					</td>
					<td class="tmdt-ledger__title" data-label="<?php echo esc_attr( $tmdt_col['title'] ); ?>"><?php echo esc_html( $tmdt_t['title'] ); ?></td>
					<td class="tmdt-ledger__amount <?php echo $tmdt_t['amount'] < 0 ? 'is-minus' : 'is-plus'; ?>" data-label="<?php echo esc_attr( $tmdt_col['amount'] ); ?>"><?php echo esc_html( ( $tmdt_t['amount'] > 0 ? '+' : '' ) . number_format_i18n( $tmdt_t['amount'] ) ); ?></td>
					<td data-label="<?php echo esc_attr( $tmdt_col['date'] ); ?>"><?php echo esc_html( $tmdt_t['date'] ); ?></td>
					<td data-label="<?php echo esc_attr( $tmdt_col['note'] ); ?>"><?php echo esc_html( $tmdt_t['note'] ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
