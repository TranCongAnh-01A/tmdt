<?php
/**
 * Footer của giao diện GGStudio. Gọi bằng get_footer( 'tmdt' ).
 *
 * Link lấy từ 2 menu chân trang (Giao diện → Thiết lập Menu); chữ và link mạng xã hội sửa ở Tùy biến → GGStudio.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_col1   = tmdt_menu( 'tmdt-footer-1' );
$tmdt_col2   = tmdt_menu( 'tmdt-footer-2' );
$tmdt_social = array_filter(
	array(
		'discord'  => array( 'Discord', tmdt_option( 'tmdt_social_discord' ) ),
		'facebook' => array( 'Facebook', tmdt_option( 'tmdt_social_facebook' ) ),
		'tiktok'   => array( 'TikTok', tmdt_option( 'tmdt_social_tiktok' ) ),
		'youtube'  => array( 'YouTube', tmdt_option( 'tmdt_social_youtube' ) ),
	),
	function ( $s ) {
		return '' !== $s[1];
	}
);
?>
</main>

<footer class="tmdt-footer">
	<div class="tmdt-footer__inner">
		<div class="tmdt-footer__top">
			<?php echo tmdt_logo( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<?php if ( $tmdt_col1 ) : ?>
				<nav class="tmdt-footer__nav" aria-label="<?php echo esc_attr( $tmdt_col1['name'] ); ?>">
					<strong><?php echo esc_html( $tmdt_col1['name'] ); ?>:</strong>
					<?php foreach ( $tmdt_col1['items'] as $tmdt_item ) : ?>
						<a href="<?php echo esc_url( $tmdt_item['url'] ); ?>"><?php echo esc_html( $tmdt_item['title'] ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<?php if ( $tmdt_social ) : ?>
				<div class="tmdt-footer__social">
					<?php foreach ( $tmdt_social as $tmdt_key => $tmdt_s ) : ?>
						<a href="<?php echo esc_url( $tmdt_s[1] ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $tmdt_s[0] ); ?>">
							<?php echo tmdt_icon( $tmdt_key, 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="screen-reader-text"><?php echo esc_html( $tmdt_s[0] ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="tmdt-footer__about">
			<p class="tmdt-footer__text"><?php echo esc_html( tmdt_option( 'tmdt_footer_text' ) ); ?></p>
			<p class="tmdt-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . tmdt_brand_name() . '. ' . tmdt_option( 'tmdt_footer_note' ) ); ?></p>
		</div>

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
// Không có hộp chat ở trang Tin nhắn (đã có chat đầy đủ) và trang Đăng nhập / Đăng ký (khách chưa đăng nhập).
if ( ! is_page_template( array( 'page-templates/template-chat.php', 'page-templates/template-login.php', 'page-templates/template-register.php' ) ) ) {
	get_template_part( 'template-parts/chat', null, array( 'mode' => 'drawer' ) );
	?>
	<button class="tmdt-chatfab" type="button" data-chat-open>
		<?php echo tmdt_icon( 'message', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Mở hộp trò chuyện', 'woodmart-child' ); ?></span>
	</button>
	<?php
}

// Popup thanh toán Thuê / Đặt lịch / Kết nối (cần cho mọi trang có nút thuê, kể cả trang Tin nhắn).
if ( ! is_page_template( array( 'page-templates/template-login.php', 'page-templates/template-register.php' ) ) ) {
	get_template_part( 'template-parts/checkout' );
}

wp_footer();
?>
</body>
</html>
