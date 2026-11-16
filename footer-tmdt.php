<?php
/**
 * Footer của giao diện DuoHub. Gọi bằng get_footer( 'tmdt' ).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_col1 = tmdt_menu( 'tmdt-footer-1' );
$tmdt_col2 = tmdt_menu( 'tmdt-footer-2' );
?>
</main>

<footer class="tmdt-footer">
	<div class="tmdt-footer__inner">
		<div class="tmdt-footer__top">
			<a class="tmdt-logo tmdt-logo--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="tmdt-logo__mark" aria-hidden="true"><?php echo esc_html( mb_substr( tmdt_brand_name(), 0, 1 ) ); ?></span>
				<span class="tmdt-logo__text"><?php echo esc_html( tmdt_brand_name() ); ?></span>
			</a>
			<?php if ( $tmdt_col1 ) : ?>
				<nav class="tmdt-footer__chips" aria-label="<?php echo esc_attr( $tmdt_col1['name'] ); ?>">
					<strong><?php echo esc_html( $tmdt_col1['name'] ); ?>:</strong>
					<?php foreach ( $tmdt_col1['items'] as $tmdt_item ) : ?>
						<a href="<?php echo esc_url( $tmdt_item['url'] ); ?>"><?php echo esc_html( $tmdt_item['title'] ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>

		<p class="tmdt-footer__text"><?php echo esc_html( tmdt_option( 'tmdt_footer_text' ) ); ?></p>
		<p class="tmdt-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . tmdt_brand_name() ); ?></p>

		<?php if ( $tmdt_col2 ) : ?>
			<nav class="tmdt-footer__links" aria-label="<?php echo esc_attr( $tmdt_col2['name'] ); ?>">
				<?php foreach ( $tmdt_col2['items'] as $tmdt_item ) : ?>
					<a href="<?php echo esc_url( $tmdt_item['url'] ); ?>"><?php echo esc_html( $tmdt_item['title'] ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</div>
</footer>

<?php
if ( ! is_page_template( 'page-templates/template-chat.php' ) ) {
	get_template_part( 'template-parts/chat', null, array( 'mode' => 'drawer' ) );
	?>
	<button class="tmdt-chatfab" type="button" data-chat-open>
		<?php echo tmdt_icon( 'message', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Mở hộp trò chuyện', 'woodmart-child' ); ?></span>
	</button>
	<?php
}

wp_footer();
?>
</body>
</html>
