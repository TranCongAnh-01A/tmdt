<?php
/**
 * Mở bố cục trang tài khoản: cột trái (thẻ người dùng + Menu tài khoản trong Giao diện → Thiết lập Menu)
 * + vùng nội dung. Đóng bằng template-parts/account-end.php.
 *
 * $args: title (tiêu đề trang; mặc định là tên Trang), desc (một dòng mô tả dưới tiêu đề),
 *        tabs (mảng [ key => nhãn ] nếu tiêu đề là các tab),
 *        head (false: không in tiêu đề vì khối GGStudio của Trang đã in, xem blocks/account-head).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_tree = tmdt_menu_tree( 'tmdt-account' );
$tmdt_user = tmdt_current_member();

// Chế độ Người thuê / Provider (spec mục 3: một người có thể vừa là Client vừa là Provider).
$tmdt_provider_mode = is_page_template( array( 'page-templates/template-provider-dashboard.php', 'page-templates/template-provider-profile.php' ) );
$tmdt_modes         = array(
	'client'   => array( __( 'Người thuê', 'woodmart-child' ), tmdt_url( 'orders' ), ! $tmdt_provider_mode ),
	'provider' => array( __( 'Provider', 'woodmart-child' ), tmdt_url( tmdt_member_is_provider() ? 'dashboard' : 'apply' ), $tmdt_provider_mode ),
);
?>
<div class="tmdt-account">
	<aside class="tmdt-accside">
		<div class="tmdt-accuser">
			<div class="tmdt-accuser__who">
				<span class="tmdt-photo tmdt-photo--empty tmdt-avatar tmdt-avatar--md" aria-hidden="true"><?php echo esc_html( $tmdt_user['initials'] ); ?></span>
				<span>
					<strong><?php echo esc_html( $tmdt_user['name'] ); ?></strong>
					<small>
						<?php
						/* translators: %s: ID tài khoản */
						echo esc_html( sprintf( __( 'ID %s', 'woodmart-child' ), $tmdt_user['id'] ) );
						?>
					</small>
				</span>
			</div>
			<div class="tmdt-accuser__wallet">
				<a href="<?php echo esc_url( tmdt_url( 'wallet' ) ); ?>" aria-label="<?php esc_attr_e( 'Số dư kim cương', 'woodmart-child' ); ?>"><?php echo tmdt_diamonds( $tmdt_user['balance'], 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>"><?php echo tmdt_icon( 'plus', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Nạp', 'woodmart-child' ); ?></a>
			</div>
			<nav class="tmdt-accmode" aria-label="<?php esc_attr_e( 'Chế độ tài khoản', 'woodmart-child' ); ?>">
				<?php foreach ( $tmdt_modes as $tmdt_key => $tmdt_mode ) : ?>
					<a class="<?php echo $tmdt_mode[2] ? 'is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_mode[1] ); ?>"<?php echo $tmdt_mode[2] ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $tmdt_mode[0] ); ?></a>
				<?php endforeach; ?>
			</nav>
		</div>

		<nav class="tmdt-accnav" aria-label="<?php esc_attr_e( 'Menu tài khoản', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_tree as $tmdt_group ) : ?>
				<?php if ( ! $tmdt_group['children'] ) : ?>
					<a class="tmdt-accnav__single<?php echo $tmdt_group['current'] ? ' is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_group['url'] ); ?>"<?php echo $tmdt_group['current'] ? ' aria-current="page"' : ''; ?>><?php echo tmdt_icon( 'chart', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $tmdt_group['title'] ); ?></span></a>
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
		</nav>
	</aside>

	<div class="tmdt-account__main">
		<?php if ( isset( $args['head'] ) && false === $args['head'] ) : ?>
			<?php // Tiêu đề do khối "Tài khoản: Tiêu đề trang" (hoặc khối có tab) trong nội dung Trang in ra. ?>
		<?php elseif ( ! empty( $args['tabs'] ) ) : ?>
			<?php // Trang có tab vẫn có tiêu đề trang như mọi trang tài khoản khác. ?>
			<h1 class="tmdt-account__title"><?php echo esc_html( isset( $args['title'] ) ? $args['title'] : get_the_title() ); ?></h1>
			<div class="tmdt-account__tabs" role="tablist">
				<?php $tmdt_first = true; ?>
				<?php foreach ( $args['tabs'] as $tmdt_key => $tmdt_label ) : ?>
					<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?></button>
					<?php $tmdt_first = false; ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<header class="tmdt-account__head">
				<h1 class="tmdt-account__title"><?php echo esc_html( isset( $args['title'] ) ? $args['title'] : get_the_title() ); ?></h1>
				<?php if ( ! empty( $args['desc'] ) ) : ?>
					<p class="tmdt-account__desc"><?php echo esc_html( $args['desc'] ); ?></p>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<?php if ( ! is_page_template( array( 'page-templates/template-profile-edit.php', 'page-templates/template-topup.php', 'page-templates/template-wallet-history.php', 'page-templates/template-woo.php' ) ) ) : ?>
			<?php // Tên, ID, số dư và lịch sử ví là thật; đơn, tin nhắn, chi tiêu theo dịch vụ, thu nhập Provider vẫn là dữ liệu mẫu. ?>
			<p class="tmdt-demo-note" role="note"><?php esc_html_e( 'Dữ liệu minh họa: đơn hàng, tin nhắn, chi tiêu theo dịch vụ và thu nhập dưới đây là số liệu mẫu. Tên, ID, số dư và lịch sử ví kim cương là của tài khoản bạn.', 'woodmart-child' ); ?></p>
		<?php endif; ?>
