<?php
/**
 * Đổi tên hiển thị dịch vụ "Partner" thành "Player" trong database (19/11/2026).
 * Chỉ chạy bằng dòng lệnh. Dùng hàm WordPress; chạy lại không đổi gì thêm.
 * Giữ nguyên mã nội bộ: slug `partner`, khoá thuộc tính (notePartner...), giá trị `partner` viết thường.
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$_SERVER['HTTP_HOST']   = 'tmdt.test';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__, 4 ) . '/wp-load.php';

$changes = 0;

/** Đổi "Partner" (viết hoa) thành "Player" trong một chuỗi. */
function tmdt_rp_str( $s ) {
	return str_replace( 'Partner', 'Player', $s );
}

/** Đi qua mảng/giá trị, chỉ đổi giá trị chuỗi, không đổi khoá. */
function tmdt_rp_walk( $v ) {
	if ( is_string( $v ) ) {
		return tmdt_rp_str( $v );
	}
	if ( is_array( $v ) ) {
		foreach ( $v as $k => $item ) {
			$v[ $k ] = tmdt_rp_walk( $item );
		}
	}
	return $v;
}

/** Đi qua cây khối. */
function tmdt_rp_blocks( $blocks ) {
	foreach ( $blocks as $i => $b ) {
		$blocks[ $i ]['attrs']        = tmdt_rp_walk( $b['attrs'] );
		$blocks[ $i ]['innerHTML']    = tmdt_rp_str( $b['innerHTML'] );
		$blocks[ $i ]['innerContent'] = tmdt_rp_walk( $b['innerContent'] );
		$blocks[ $i ]['innerBlocks']  = tmdt_rp_blocks( $b['innerBlocks'] );
	}
	return $blocks;
}

// 1. Thuật ngữ Dịch vụ: partner.
$term = get_term_by( 'slug', 'partner', 'tmdt_service' );
if ( $term ) {
	$args = array();
	if ( 'Player' !== $term->name ) {
		$args['name'] = 'Player';
	}
	if ( false !== strpos( $term->description, 'Partner' ) ) {
		$args['description'] = tmdt_rp_str( $term->description );
	}
	if ( $args ) {
		wp_update_term( $term->term_id, 'tmdt_service', $args );
		echo "Term {$term->term_id}: " . wp_json_encode( $args, JSON_UNESCAPED_UNICODE ) . "\n";
		$changes++;
	}
}

// 2. Trang thue-partner → thue-player.
$page = get_page_by_path( 'thue-partner' );
if ( $page ) {
	wp_update_post( array( 'ID' => $page->ID, 'post_title' => 'Thuê Player', 'post_name' => 'thue-player' ) );
	echo "Trang {$page->ID}: Thuê Player, slug thue-player\n";
	$changes++;
}

// 3. Mục menu (mọi menu).
foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1, 'post_status' => 'any' ) ) as $item ) {
	if ( false !== strpos( $item->post_title, 'Partner' ) ) {
		wp_update_post( array( 'ID' => $item->ID, 'post_title' => tmdt_rp_str( $item->post_title ) ) );
		echo "Menu item {$item->ID}: " . tmdt_rp_str( $item->post_title ) . "\n";
		$changes++;
	}
}

// 4. Nội dung mọi Trang (khối).
foreach ( get_posts( array( 'post_type' => 'page', 'numberposts' => -1, 'post_status' => 'any' ) ) as $p ) {
	if ( false === strpos( $p->post_content, 'Partner' ) ) {
		continue;
	}
	$new = serialize_blocks( tmdt_rp_blocks( parse_blocks( $p->post_content ) ) );
	if ( $new !== $p->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $new ) ) );
		echo "Trang {$p->ID} ({$p->post_name}): nội dung đã sửa\n";
		$changes++;
	}
}

// 5. Theme mods.
foreach ( (array) get_theme_mods() as $k => $v ) {
	if ( is_string( $v ) && false !== strpos( $v, 'Partner' ) ) {
		set_theme_mod( $k, tmdt_rp_str( $v ) );
		echo "Theme mod {$k}: đã sửa\n";
		$changes++;
	}
}

// 6. Mô tả ngắn Provider.
foreach ( get_posts( array( 'post_type' => 'tmdt_provider', 'numberposts' => -1, 'post_status' => 'any' ) ) as $p ) {
	if ( false !== strpos( $p->post_excerpt, 'Partner' ) ) {
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_excerpt' => tmdt_rp_str( $p->post_excerpt ) ) ) );
		echo "Provider {$p->ID}: mô tả ngắn đã sửa\n";
		$changes++;
	}
}

flush_rewrite_rules( false );
echo $changes ? "Xong: $changes thay đổi.\n" : "Không có gì thay đổi.\n";
