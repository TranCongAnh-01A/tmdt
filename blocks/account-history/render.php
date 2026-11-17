<?php
/**
 * Khối "Tài khoản: Lịch sử ví" (tmdt/account-history). HTML giữ như template-wallet-history.php cũ.
 * Bảng giao dịch kim cương (minh họa, tmdt_demo_ledger()), lọc theo loại trên trình duyệt.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_types = array(
	'all'     => __( 'Tất cả', 'woodmart-child' ),
	'topup'   => __( 'Nạp', 'woodmart-child' ),
	'spend'   => __( 'Chi', 'woodmart-child' ),
	'receive' => __( 'Nhận', 'woodmart-child' ),
	'refund'  => __( 'Hoàn', 'woodmart-child' ),
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-panel tmdt-panel--flush' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-tabs data-filter-table>
	<div class="tmdt-tabs tmdt-tabs--left" role="tablist">
		<?php $tmdt_first = true; ?>
		<?php foreach ( $tmdt_types as $tmdt_key => $tmdt_label ) : ?>
			<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?></button>
			<?php $tmdt_first = false; ?>
		<?php endforeach; ?>
	</div>
	<div class="tmdt-panel__body">
		<?php if ( ! empty( $attributes['showDates'] ) ) : ?>
			<div class="tmdt-filterbar">
				<div class="tmdt-daterange">
					<input type="date" aria-label="<?php esc_attr_e( 'Ngày bắt đầu', 'woodmart-child' ); ?>">
					<span aria-hidden="true">→</span>
					<input type="date" aria-label="<?php esc_attr_e( 'Ngày kết thúc', 'woodmart-child' ); ?>">
				</div>
				<button class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" type="button"<?php echo tmdt_block_edit( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'search' ) ); ?></button>
			</div>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/account-ledger', null, array( 'rows' => tmdt_demo_ledger() ) ); ?>
		<nav class="tmdt-pager tmdt-pager--end" aria-label="<?php esc_attr_e( 'Phân trang', 'woodmart-child' ); ?>">
			<button type="button" disabled aria-label="<?php esc_attr_e( 'Trang trước', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevleft', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<button type="button" class="is-active" aria-current="page">1</button>
			<button type="button" disabled aria-label="<?php esc_attr_e( 'Trang sau', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</nav>
	</div>
</section>
