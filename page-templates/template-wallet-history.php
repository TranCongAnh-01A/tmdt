<?php
/**
 * Template Name: GGStudio: Lịch sử ví
 *
 * Bảng giao dịch kim cương (minh họa), lọc theo loại trên trình duyệt.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_types = array(
	'all'    => __( 'Tất cả', 'woodmart-child' ),
	'topup'  => __( 'Nạp', 'woodmart-child' ),
	'spend'  => __( 'Chi', 'woodmart-child' ),
	'refund' => __( 'Hoàn', 'woodmart-child' ),
);

get_template_part( 'template-parts/account-start' );
?>
<section class="tmdt-panel tmdt-panel--flush" data-tabs data-filter-table>
	<div class="tmdt-tabs tmdt-tabs--left" role="tablist">
		<?php $tmdt_first = true; ?>
		<?php foreach ( $tmdt_types as $tmdt_key => $tmdt_label ) : ?>
			<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?></button>
			<?php $tmdt_first = false; ?>
		<?php endforeach; ?>
	</div>
	<div class="tmdt-panel__body">
		<div class="tmdt-filterbar">
			<div class="tmdt-daterange">
				<input type="date" aria-label="<?php esc_attr_e( 'Ngày bắt đầu', 'woodmart-child' ); ?>">
				<span aria-hidden="true">→</span>
				<input type="date" aria-label="<?php esc_attr_e( 'Ngày kết thúc', 'woodmart-child' ); ?>">
			</div>
			<button class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" type="button"><?php esc_html_e( 'Tìm kiếm', 'woodmart-child' ); ?></button>
		</div>
		<div class="tmdt-tablewrap">
			<table class="tmdt-table">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Loại', 'woodmart-child' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Nội dung', 'woodmart-child' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Kim cương', 'woodmart-child' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Thời gian', 'woodmart-child' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Ghi chú', 'woodmart-child' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( tmdt_demo_transactions() as $tmdt_t ) : ?>
						<tr data-type="<?php echo esc_attr( $tmdt_t['type'] ); ?>">
							<td><span class="tmdt-status tmdt-status--<?php echo esc_attr( $tmdt_t['type'] ); ?>"><?php echo esc_html( isset( $tmdt_types[ $tmdt_t['type'] ] ) ? $tmdt_types[ $tmdt_t['type'] ] : $tmdt_t['type'] ); ?></span></td>
							<td><?php echo esc_html( $tmdt_t['title'] ); ?></td>
							<td class="<?php echo $tmdt_t['amount'] < 0 ? 'is-minus' : 'is-plus'; ?>"><?php echo esc_html( ( $tmdt_t['amount'] > 0 ? '+' : '' ) . number_format_i18n( $tmdt_t['amount'] ) ); ?></td>
							<td><?php echo esc_html( $tmdt_t['date'] ); ?></td>
							<td><?php echo esc_html( $tmdt_t['note'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<nav class="tmdt-pager tmdt-pager--end" aria-label="<?php esc_attr_e( 'Phân trang', 'woodmart-child' ); ?>">
			<button type="button" disabled aria-label="<?php esc_attr_e( 'Trang trước', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevleft', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<button type="button" class="is-active" aria-current="page">1</button>
			<button type="button" disabled aria-label="<?php esc_attr_e( 'Trang sau', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</nav>
	</div>
</section>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
