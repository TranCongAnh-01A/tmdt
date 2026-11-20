<?php
/**
 * Tạo Trang "Hồ sơ Provider" (slug ho-so-provider, template page-templates/template-provider-profile.php, nội dung là khối
 * GGStudio theo tmdt_block_layouts()['provider_profile']) và thêm mục "Hồ sơ Provider" vào nhóm "Provider" của Menu Tài khoản.
 * Chỉ thêm: chạy lại không tạo trùng Trang hay mục menu, không sửa gì đã có.
 *
 * Chạy (trong thư mục woodmart-child):
 *   C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe tools/seed-provider-profile-page.php
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$_SERVER['HTTP_HOST']   = 'tmdt.test';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__, 4 ) . '/wp-load.php';

// Chạy với quyền quản trị viên để WordPress không lọc bớt thuộc tính khối.
$tmdt_admins = get_users(
	array(
		'role'   => 'administrator',
		'number' => 1,
		'fields' => 'ID',
	)
);
if ( $tmdt_admins ) {
	wp_set_current_user( (int) $tmdt_admins[0] );
}

$tmdt_page = get_page_by_path( 'ho-so-provider' );
if ( $tmdt_page ) {
	$tmdt_page_id = $tmdt_page->ID;
	echo "Trang Hồ sơ Provider đã có (ID {$tmdt_page_id}), giữ nguyên.\n";
} else {
	$tmdt_page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Hồ sơ Provider',
			'post_name'    => 'ho-so-provider',
			'post_content' => tmdt_block_layout( 'provider_profile' ),
			'meta_input'   => array( '_wp_page_template' => 'page-templates/template-provider-profile.php' ),
		),
		true
	);
	if ( is_wp_error( $tmdt_page_id ) ) {
		fwrite( STDERR, 'Lỗi tạo Trang: ' . $tmdt_page_id->get_error_message() . "\n" );
		exit( 1 );
	}
	echo "Đã tạo Trang Hồ sơ Provider (ID {$tmdt_page_id}).\n";
}

$tmdt_locations = get_nav_menu_locations();
if ( empty( $tmdt_locations['tmdt-account'] ) ) {
	echo "Chưa có Menu gán vị trí Tài khoản, bỏ qua bước thêm mục menu.\n";
	exit( 0 );
}
$tmdt_menu_id = (int) $tmdt_locations['tmdt-account'];
$tmdt_items   = wp_get_nav_menu_items( $tmdt_menu_id );
$tmdt_group   = 0;
foreach ( (array) $tmdt_items as $tmdt_item ) {
	if ( 'post_type' === $tmdt_item->type && (int) $tmdt_item->object_id === (int) $tmdt_page_id ) {
		echo "Menu Tài khoản đã có mục Hồ sơ Provider (ID {$tmdt_item->ID}), giữ nguyên.\n";
		exit( 0 );
	}
	if ( ! $tmdt_item->menu_item_parent && 'Provider' === trim( $tmdt_item->title ) ) {
		$tmdt_group = (int) $tmdt_item->ID;
	}
}
if ( ! $tmdt_group ) {
	echo "Menu Tài khoản chưa có nhóm \"Provider\", bỏ qua bước thêm mục menu.\n";
	exit( 0 );
}
// Xếp ngay sau mục cuối của nhóm Provider.
$tmdt_pos = 0;
foreach ( (array) $tmdt_items as $tmdt_item ) {
	if ( (int) $tmdt_item->menu_item_parent === $tmdt_group ) {
		$tmdt_pos = max( $tmdt_pos, (int) $tmdt_item->menu_order );
	}
}
$tmdt_new = wp_update_nav_menu_item(
	$tmdt_menu_id,
	0,
	array(
		'menu-item-title'     => 'Hồ sơ Provider',
		'menu-item-object'    => 'page',
		'menu-item-object-id' => $tmdt_page_id,
		'menu-item-type'      => 'post_type',
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => $tmdt_group,
		'menu-item-position'  => $tmdt_pos + 1,
	)
);
echo is_wp_error( $tmdt_new ) ? 'Lỗi thêm mục menu: ' . $tmdt_new->get_error_message() . "\n" : "Đã thêm mục Hồ sơ Provider vào nhóm Provider của Menu Tài khoản (mục {$tmdt_new}).\n";
