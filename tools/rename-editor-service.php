<?php
/**
 * Đổi tên dịch vụ "Highlight" thành "Dịch vụ Editor" trong admin (17/11/2026).
 * Chỉ chạy bằng dòng lệnh. Dùng hàm WordPress; chạy lại không gây hại.
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$_SERVER['HTTP_HOST']   = 'tmdt.test';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__, 4 ) . '/wp-load.php';

// Trang #33: tên + đường dẫn.
$page = get_page_by_path( 'highlight' );
if ( ! $page ) {
	$page = get_page_by_path( 'dich-vu-editor' );
}
if ( $page ) {
	wp_update_post( array( 'ID' => $page->ID, 'post_title' => 'Dịch vụ Editor', 'post_name' => 'dich-vu-editor' ) );
	echo "Trang {$page->ID}: Dịch vụ Editor, slug dich-vu-editor\n";
}

// Mục menu có chữ Highlight (tiêu đề tự đặt).
foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1, 'post_status' => 'any' ) ) as $item ) {
	if ( false !== stripos( $item->post_title, 'highlight' ) ) {
		wp_update_post( array( 'ID' => $item->ID, 'post_title' => 'Dịch vụ Editor' ) );
		echo "Menu item {$item->ID}: Dịch vụ Editor\n";
	}
}

// Phân loại Dịch vụ: giữ slug editor.
$term = get_term_by( 'slug', 'editor', 'tmdt_service' );
if ( $term ) {
	wp_update_term( $term->term_id, 'tmdt_service', array( 'name' => 'Editor' ) );
	echo "Term {$term->term_id}: Editor\n";
}

// Trang Quy tắc cộng đồng.
$rules = get_page_by_path( 'quy-tac-cong-dong' );
if ( $rules && false !== strpos( $rules->post_content, 'dịch vụ Highlight, Editor và người thuê được tự trao đổi công việc' ) ) {
	wp_update_post( array( 'ID' => $rules->ID, 'post_content' => str_replace( 'dịch vụ Highlight, Editor và người thuê được tự trao đổi công việc', 'dịch vụ Editor, hai bên được tự trao đổi công việc', $rules->post_content ) ) );
	echo "Quy tắc: đã sửa\n";
}
flush_rewrite_rules( false );
