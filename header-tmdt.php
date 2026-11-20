<?php
/**
 * Header của giao diện GGStudio. Gọi bằng get_header( 'tmdt' ).
 *
 * Không ghi đè header.php của Woodmart. Giữ đủ wp_head(), body_class(), wp_body_open().
 * Logo: Tùy biến → Nhận diện site → Logo. Menu: Giao diện → Thiết lập Menu.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

// Menu lấy từ Giao diện → Thiết lập Menu.
$tmdt_nav     = tmdt_menu( 'tmdt-primary' );
$tmdt_items   = $tmdt_nav ? $tmdt_nav['items'] : array();
$tmdt_account = tmdt_menu_tree( 'tmdt-account' );
$tmdt_user    = tmdt_current_member();

// Chưa đăng nhập: hiện nút Đăng nhập / Đăng ký, không hiện số dư, thông báo, chat, avatar.
$tmdt_guest   = ! is_user_logged_in();
$tmdt_on_auth = is_page_template( array( 'page-templates/template-login.php', 'page-templates/template-register.php' ) );

// Hồ sơ Provider: sáng mục menu của dịch vụ tương ứng (Thuê Player / Thuê Coach / Dịch vụ Editor).
if ( is_singular( 'tmdt_provider' ) ) {
	$tmdt_svc_terms = wp_get_object_terms( get_the_ID(), 'tmdt_service', array( 'fields' => 'slugs' ) );
	$tmdt_svc_page  = array(
		'partner' => 'partners',
		'coach'   => 'coaches',
		'editor'  => 'editors',
	);
	if ( ! is_wp_error( $tmdt_svc_terms ) && $tmdt_svc_terms && isset( $tmdt_svc_page[ $tmdt_svc_terms[0] ] ) ) {
		$tmdt_svc_url = untrailingslashit( tmdt_url( $tmdt_svc_page[ $tmdt_svc_terms[0] ] ) );
		foreach ( $tmdt_items as $tmdt_i => $tmdt_item ) {
			if ( untrailingslashit( $tmdt_item['url'] ) === $tmdt_svc_url ) {
				$tmdt_items[ $tmdt_i ]['current'] = true;
			}
		}
	}
}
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
		<?php echo tmdt_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<?php if ( $tmdt_items ) : ?>
			<nav class="tmdt-nav" aria-label="<?php esc_attr_e( 'Menu chính', 'woodmart-child' ); ?>">
				<?php foreach ( $tmdt_items as $tmdt_item ) : ?>
					<a class="tmdt-nav__item<?php echo $tmdt_item['current'] ? ' is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_item['url'] ); ?>" title="<?php echo esc_attr( $tmdt_item['title'] ); ?>"<?php echo $tmdt_item['current'] ? ' aria-current="page"' : ''; ?>>
						<span class="tmdt-nav__icon"><?php echo tmdt_icon( tmdt_menu_icon( $tmdt_item['url'] ), 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="tmdt-nav__label"><?php echo esc_html( $tmdt_item['title'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<form class="tmdt-search" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
			<label class="screen-reader-text" for="tmdt-search-q"><?php esc_html_e( 'Tìm Provider', 'woodmart-child' ); ?></label>
			<?php echo tmdt_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<input id="tmdt-search-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Tìm Player, Coach, Editor…', 'woodmart-child' ); ?>">
		</form>

		<?php if ( $tmdt_guest ) : ?>
		<div class="tmdt-tools">
			<a class="tmdt-btn tmdt-btn--outline tmdt-btn--sm<?php echo is_page_template( 'page-templates/template-login.php' ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_on_auth ? tmdt_url( 'login' ) : tmdt_login_url() ); ?>"><?php esc_html_e( 'Đăng nhập', 'woodmart-child' ); ?></a>
			<?php if ( get_option( 'users_can_register' ) ) : // Admin tắt đăng ký thì ẩn nút. ?>
				<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( $tmdt_on_auth ? tmdt_url( 'register' ) : tmdt_login_url( '', 'register' ) ); ?>"><?php esc_html_e( 'Đăng ký', 'woodmart-child' ); ?></a>
			<?php endif; ?>
		</div>
		<?php else : ?>
		<div class="tmdt-tools">
			<a class="tmdt-balance" href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>" title="<?php esc_attr_e( 'Nạp kim cương', 'woodmart-child' ); ?>">
				<?php echo tmdt_diamonds( $tmdt_user['balance'], 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="tmdt-balance__label"><?php esc_html_e( 'Kim cương', 'woodmart-child' ); ?></span>
				<span class="tmdt-balance__plus" aria-hidden="true"><?php echo tmdt_icon( 'plus', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Nạp kim cương', 'woodmart-child' ); ?></span>
			</a>

			<a class="tmdt-iconbtn tmdt-hide-sm" href="<?php echo esc_url( tmdt_url( 'orders' ) ); ?>" title="<?php esc_attr_e( 'Thông báo đơn', 'woodmart-child' ); ?>">
				<?php echo tmdt_icon( 'bell', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="tmdt-iconbtn__dot tmdt-iconbtn__dot--alert" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Thông báo đơn', 'woodmart-child' ); ?></span>
			</a>
			<button class="tmdt-iconbtn" type="button" data-chat-open title="<?php esc_attr_e( 'Trò chuyện', 'woodmart-child' ); ?>">
				<?php echo tmdt_icon( 'message', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="tmdt-iconbtn__dot" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Mở hộp trò chuyện', 'woodmart-child' ); ?></span>
			</button>

			<?php $tmdt_is_provider = tmdt_member_is_provider(); ?>
			<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm tmdt-header__cta" href="<?php echo esc_url( tmdt_url( $tmdt_is_provider ? 'dashboard' : 'apply' ) ); ?>">
				<?php echo tmdt_icon( 'bolt', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo $tmdt_is_provider ? esc_html__( 'Kênh Provider', 'woodmart-child' ) : esc_html__( 'Trở thành Provider', 'woodmart-child' ); ?></span>
			</a>

			<div class="tmdt-usermenu" data-dropdown>
				<button class="tmdt-avatar-btn" type="button" aria-expanded="false" aria-controls="tmdt-userpanel" data-dropdown-toggle>
					<span class="tmdt-photo tmdt-photo--empty tmdt-avatar" aria-hidden="true"><?php echo esc_html( $tmdt_user['initials'] ); ?></span>
					<span class="tmdt-avatar-btn__dot" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Mở menu tài khoản', 'woodmart-child' ); ?></span>
				</button>

				<div class="tmdt-userpanel" id="tmdt-userpanel" hidden>
					<div class="tmdt-userpanel__head">
						<span class="tmdt-photo tmdt-photo--empty tmdt-avatar tmdt-avatar--lg" aria-hidden="true"><?php echo esc_html( $tmdt_user['initials'] ); ?></span>
						<strong><?php echo esc_html( $tmdt_user['name'] ); ?></strong>
						<span class="tmdt-idtag"><b>ID</b> <?php echo esc_html( $tmdt_user['id'] ); ?></span>
						<a class="tmdt-userpanel__logout" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Đăng xuất', 'woodmart-child' ); ?></a>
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
		</div>
		<?php endif; ?>
	</div>
</header>

<main id="tmdt-main" class="tmdt-main">
