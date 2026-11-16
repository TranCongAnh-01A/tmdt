<?php
/**
 * Thiết lập chung cho child theme: ngôn ngữ, vị trí menu.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_setup' ) ) {
	/**
	 * Chạy sau khi theme cha đã setup.
	 */
	function tmdt_setup() {
		// Nạp file dịch của child theme (woodmart-child/languages/).
		load_child_theme_textdomain( 'woodmart-child', get_stylesheet_directory() . '/languages' );

		add_theme_support( 'post-thumbnails' );

		// Logo: Giao diện → Tùy biến → Nhận diện site → Logo. Chưa chọn logo thì header hiện chữ cái đầu của tên.
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 370,
				'width'       => 480,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		// Vị trí menu: gán menu trong Giao diện → Thiết lập Menu.
		register_nav_menus(
			array(
				'tmdt-primary'  => __( 'GGStudio: Menu chính (header)', 'woodmart-child' ),
				'tmdt-footer-1' => __( 'GGStudio: Chân trang, cột 1', 'woodmart-child' ),
				'tmdt-footer-2' => __( 'GGStudio: Chân trang, cột 2', 'woodmart-child' ),
				'tmdt-account'  => __( 'GGStudio: Menu tài khoản (cột trái + menu avatar)', 'woodmart-child' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'tmdt_setup', 20 );

if ( ! function_exists( 'tmdt_menu' ) ) {
	/**
	 * Lấy menu đã gán vào một vị trí.
	 *
	 * @param string $location Tên vị trí menu.
	 * @return array [ 'name' => tên menu, 'items' => [ [ 'title', 'url', 'current' ] ] ]; rỗng nếu chưa gán menu.
	 */
	function tmdt_menu( $location ) {
		$locations = get_nav_menu_locations();

		if ( empty( $locations[ $location ] ) ) {
			return array();
		}

		$menu  = wp_get_nav_menu_object( $locations[ $location ] );
		$items = $menu ? wp_get_nav_menu_items( $menu->term_id ) : false;

		if ( ! $menu || ! $items ) {
			return array();
		}

		$current = get_queried_object_id();
		$out     = array();

		foreach ( $items as $item ) {
			$out[] = array(
				'title'   => $item->title,
				'url'     => $item->url,
				'current' => 'post_type' === $item->type && (int) $item->object_id === (int) $current && is_singular(),
			);
		}

		return array(
			'name'  => $menu->name,
			'items' => $out,
		);
	}
}
