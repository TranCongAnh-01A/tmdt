<?php
/**
 * Header của giao diện DuoHub. Gọi bằng get_header( 'tmdt' ).
 *
 * Không ghi đè header.php của Woodmart. Giữ đủ wp_head(), body_class(), wp_body_open().
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

// Menu lấy từ Giao diện → Thiết lập Menu.
$tmdt_nav     = tmdt_menu( 'tmdt-primary' );
$tmdt_items   = $tmdt_nav ? $tmdt_nav['items'] : array();
$tmdt_account = tmdt_menu_tree( 'tmdt-account' );
$tmdt_user    = tmdt_demo_user();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="tmdt-skip" href="#tmdt-main"><?php esc_html_e( 'Bỏ qua, tới nội dung chính', 'woodmart-child' ); ?></a>

<header class="tmdt-header">
	<div class="tmdt-header__inner">
		<a class="tmdt-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="tmdt-logo__mark" aria-hidden="true"><?php echo esc_html( mb_substr( tmdt_brand_name(), 0, 1 ) ); ?></span>
			<span class="tmdt-logo__text"><?php echo esc_html( tmdt_brand_name() ); ?></span>
		</a>

		<?php if ( $tmdt_items ) : ?>
			<nav class="tmdt-nav" aria-label="<?php esc_attr_e( 'Menu chính', 'woodmart-child' ); ?>">
				<?php foreach ( $tmdt_items as $tmdt_item ) : ?>
					<a class="tmdt-nav__item<?php echo $tmdt_item['current'] ? ' is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_item['url'] ); ?>" title="<?php echo esc_attr( $tmdt_item['title'] ); ?>"<?php echo $tmdt_item['current'] ? ' aria-current="page"' : ''; ?>>
						<span class="tmdt-nav__icon"><?php echo tmdt_icon( tmdt_menu_icon( $tmdt_item['url'] ), 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="tmdt-nav__label"><?php echo esc_html( $tmdt_item['title'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<div class="tmdt-tools">
			<form class="tmdt-search" role="search" action="<?php echo esc_url( tmdt_url( 'partners' ) ); ?>" method="get">
				<label class="screen-reader-text" for="tmdt-search-q"><?php esc_html_e( 'Tìm Provider', 'woodmart-child' ); ?></label>
				<?php echo tmdt_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<input id="tmdt-search-q" type="search" name="tim" placeholder="<?php esc_attr_e( 'Tìm kiếm', 'woodmart-child' ); ?>">
			</form>

			<div class="tmdt-usermenu" data-dropdown>
				<button class="tmdt-avatar-btn" type="button" aria-expanded="false" aria-controls="tmdt-userpanel" data-dropdown-toggle>
					<span class="tmdt-photo tmdt-photo--empty tmdt-avatar" aria-hidden="true"><?php echo esc_html( $tmdt_user['initials'] ); ?></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Mở menu tài khoản', 'woodmart-child' ); ?></span>
				</button>

				<div class="tmdt-userpanel" id="tmdt-userpanel" hidden>
					<div class="tmdt-userpanel__head">
						<span class="tmdt-photo tmdt-photo--empty tmdt-avatar tmdt-avatar--lg" aria-hidden="true"><?php echo esc_html( $tmdt_user['initials'] ); ?></span>
						<strong><?php echo esc_html( $tmdt_user['name'] ); ?></strong>
						<span class="tmdt-idtag"><b>ID</b> <?php echo esc_html( $tmdt_user['id'] ); ?></span>
						<a class="tmdt-userpanel__logout" href="<?php echo esc_url( tmdt_url( 'login' ) ); ?>"><?php esc_html_e( 'Đăng xuất', 'woodmart-child' ); ?></a>
					</div>
					<?php if ( $tmdt_account ) : ?>
						<ul class="tmdt-userpanel__grid">
							<?php
							foreach ( $tmdt_account as $tmdt_group ) :
								$tmdt_links = $tmdt_group['children'] ? $tmdt_group['children'] : array( $tmdt_group );
								foreach ( $tmdt_links as $tmdt_link ) :
									?>
									<li>
										<a href="<?php echo esc_url( $tmdt_link['url'] ); ?>">
											<?php echo tmdt_icon( tmdt_menu_icon( $tmdt_link['url'] ), 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $tmdt_link['title'] ); ?></span>
										</a>
									</li>
									<?php
								endforeach;
							endforeach;
							?>
						</ul>
					<?php endif; ?>
				</div>
			</div>

			<a class="tmdt-balance" href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>" title="<?php esc_attr_e( 'Nạp kim cương', 'woodmart-child' ); ?>">
				<?php echo tmdt_diamonds( $tmdt_user['balance'], 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="tmdt-balance__plus" aria-hidden="true"><?php echo tmdt_icon( 'plus', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Nạp kim cương', 'woodmart-child' ); ?></span>
			</a>

			<a class="tmdt-iconbtn tmdt-hide-sm" href="<?php echo esc_url( tmdt_url( 'rules' ) ); ?>" title="<?php esc_attr_e( 'Quy tắc cộng đồng', 'woodmart-child' ); ?>">
				<?php echo tmdt_icon( 'shield', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Quy tắc cộng đồng', 'woodmart-child' ); ?></span>
			</a>
			<button class="tmdt-iconbtn" type="button" data-chat-open title="<?php esc_attr_e( 'Trò chuyện', 'woodmart-child' ); ?>">
				<?php echo tmdt_icon( 'message', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Mở hộp trò chuyện', 'woodmart-child' ); ?></span>
			</button>
		</div>
	</div>
</header>

<main id="tmdt-main" class="tmdt-main">
