<?php
/**
 * Khối "Ví: Giao dịch gần đây" (tmdt/account-wallet-recent). HTML giữ như phần cuối template-wallet.php cũ.
 * Vài giao dịch mới nhất của người đang đăng nhập (sổ cái thật, tmdt_wallet_rows()) và link tới trang Lịch sử ví.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_count = max( 1, (int) ( isset( $attributes['count'] ) ? $attributes['count'] : 5 ) );
$tmdt_more  = tmdt_block_text( $attributes, 'more' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-panel' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="tmdt-panel__head">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'title' ) ); ?></h2>
		<?php if ( '' !== $tmdt_more ) : ?>
			<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'wallet_history' ) ); ?>"<?php echo tmdt_block_edit( 'more' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_more ); ?></a>
		<?php endif; ?>
	</div>
	<?php get_template_part( 'template-parts/account-ledger', null, array( 'rows' => tmdt_wallet_rows( 0, $tmdt_count ) ) ); ?>
</section>
