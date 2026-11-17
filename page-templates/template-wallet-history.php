<?php
/**
 * Template Name: GGStudio: Lịch sử ví
 *
 * Bảng giao dịch kim cương (minh họa, tmdt_demo_ledger()), lọc theo loại trên trình duyệt.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_types = array(
	'all'     => __( 'Tất cả', 'woodmart-child' ),
	'topup'   => __( 'Nạp', 'woodmart-child' ),
	'spend'   => __( 'Chi', 'woodmart-child' ),
	'receive' => __( 'Nhận', 'woodmart-child' ),
	'refund'  => __( 'Hoàn', 'woodmart-child' ),
);

get_template_part(
	'template-parts/account-start',
	null,
	array( 'desc' => __( 'Nạp, chi cho từng dịch vụ, kim cương nhận được khi làm Provider và tiền hoàn.', 'woodmart-child' ) )
);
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
		<?php get_template_part( 'template-parts/account-ledger', null, array( 'rows' => tmdt_demo_ledger() ) ); ?>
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
