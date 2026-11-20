<?php
/**
 * Khối "Tài khoản: Lịch sử ví" (tmdt/account-history). HTML giữ như template-wallet-history.php cũ.
 * Bảng giao dịch kim cương của người đang đăng nhập (sổ cái thật, tmdt_wallet_rows()), 20 dòng một trang
 * (?trang=N), lọc theo loại trên trình duyệt.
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
$tmdt_per   = 20;
$tmdt_total = tmdt_wallet_count();
$tmdt_pages = max( 1, (int) ceil( $tmdt_total / $tmdt_per ) );
$tmdt_page  = isset( $_GET['trang'] ) ? min( $tmdt_pages, max( 1, absint( $_GET['trang'] ) ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$tmdt_rows  = tmdt_wallet_rows( 0, $tmdt_per, ( $tmdt_page - 1 ) * $tmdt_per );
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
		<?php get_template_part( 'template-parts/account-ledger', null, array( 'rows' => $tmdt_rows ) ); ?>
		<?php if ( $tmdt_pages > 1 ) : ?>
			<nav class="tmdt-pager tmdt-pager--end" aria-label="<?php esc_attr_e( 'Phân trang', 'woodmart-child' ); ?>">
				<?php if ( $tmdt_page > 1 ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'trang', $tmdt_page - 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Trang trước', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevleft', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
				<?php for ( $tmdt_n = 1; $tmdt_n <= $tmdt_pages; $tmdt_n++ ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'trang', $tmdt_n ) ); ?>"<?php echo $tmdt_n === $tmdt_page ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo (int) $tmdt_n; ?></a>
				<?php endfor; ?>
				<?php if ( $tmdt_page < $tmdt_pages ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'trang', $tmdt_page + 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Trang sau', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
			</nav>
		<?php endif; ?>
	</div>
</section>
