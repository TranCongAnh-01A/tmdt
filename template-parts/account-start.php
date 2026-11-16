<?php
/**
 * Mở bố cục trang tài khoản: cột menu bên trái (Menu tài khoản trong Giao diện → Thiết lập Menu)
 * + vùng nội dung. Đóng bằng template-parts/account-end.php.
 *
 * $args: title (tiêu đề trang; mặc định là tên Trang), tabs (mảng [ key => nhãn ] nếu tiêu đề là các tab).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_tree = tmdt_menu_tree( 'tmdt-account' );
?>
<div class="tmdt-account">
	<aside class="tmdt-accnav" aria-label="<?php esc_attr_e( 'Menu tài khoản', 'woodmart-child' ); ?>">
		<?php foreach ( $tmdt_tree as $tmdt_group ) : ?>
			<?php if ( ! $tmdt_group['children'] ) : ?>
				<a class="tmdt-accnav__single<?php echo $tmdt_group['current'] ? ' is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_group['url'] ); ?>"<?php echo $tmdt_group['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $tmdt_group['title'] ); ?></a>
			<?php else : ?>
				<section class="tmdt-accnav__group" data-collapse>
					<button class="tmdt-accnav__head" type="button" aria-expanded="true" data-collapse-toggle>
						<span><?php echo esc_html( $tmdt_group['title'] ); ?></span>
						<?php echo tmdt_icon( 'caret', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
					<ul>
						<?php foreach ( $tmdt_group['children'] as $tmdt_link ) : ?>
							<li>
								<a class="<?php echo $tmdt_link['current'] ? 'is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_link['url'] ); ?>"<?php echo $tmdt_link['current'] ? ' aria-current="page"' : ''; ?>>
									<?php echo tmdt_icon( tmdt_menu_icon( $tmdt_link['url'] ), 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $tmdt_link['title'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		<?php endforeach; ?>
	</aside>

	<div class="tmdt-account__main">
		<?php if ( ! empty( $args['tabs'] ) ) : ?>
			<div class="tmdt-account__tabs" role="tablist">
				<?php $tmdt_first = true; ?>
				<?php foreach ( $args['tabs'] as $tmdt_key => $tmdt_label ) : ?>
					<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?></button>
					<?php $tmdt_first = false; ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<h1 class="tmdt-account__title"><?php echo esc_html( isset( $args['title'] ) ? $args['title'] : get_the_title() ); ?></h1>
		<?php endif; ?>
