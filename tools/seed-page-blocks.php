<?php
/**
 * Ghi khối GGStudio vào nội dung các Trang, theo bố cục mặc định ở tmdt_block_layouts() (inc/blocks.php).
 *
 * Chạy (trong thư mục woodmart-child):
 *   C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe tools/seed-page-blocks.php           Ghi vào Trang chưa có khối GGStudio nào.
 *   C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe tools/seed-page-blocks.php ranking   Chỉ một bố cục (tên trong tmdt_block_layouts()).
 *   Thêm --force để ghi đè cả Trang đã có khối (dựng lại bố cục mặc định).
 *
 * - Ghi bằng wp_update_post: WordPress lưu bản cũ trong Bản sửa đổi (Trang → Sửa → Bản sửa đổi) để quay lại được.
 * - Chữ đã lưu trong Tùy biến (theme mod) được chép sang thuộc tính khối, để web trông y như cũ.
 *   Tùy chọn chưa từng lưu thì khối dùng giá trị mặc định trong block.json (cùng chữ với Tùy biến).
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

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

/**
 * Thuộc tính lấy từ Tùy biến cho từng bố cục: [ tên bố cục => [ vị trí khối => [ thuộc tính => nguồn ] ] ].
 * Nguồn là tên tùy chọn (chữ), hoặc danh sách mục [ [ ô => tên tùy chọn ] ] cho thuộc tính dạng danh sách
 * (các ô khác của mục, như icon, lấy theo mặc định của khối). Chỉ chép khi tùy chọn đã được lưu (khác mặc định).
 */
$tmdt_from_customizer = array(
	'home' => array(
		0 => array(
			'kicker' => 'tmdt_hero_kicker',
			'line1'  => 'tmdt_hero_line1',
			'line2'  => 'tmdt_hero_line2',
			'lead'   => 'tmdt_hero_lead',
		),
		1 => array(
			'items' => array(
				array( 'title' => 'tmdt_svc_partner_title', 'sub' => 'tmdt_svc_partner_sub', 'text' => 'tmdt_svc_partner_text', 'btn' => 'tmdt_svc_partner_btn' ),
				array( 'title' => 'tmdt_svc_coach_title', 'sub' => 'tmdt_svc_coach_sub', 'text' => 'tmdt_svc_coach_text', 'btn' => 'tmdt_svc_coach_btn' ),
				array( 'title' => 'tmdt_svc_editor_title', 'sub' => 'tmdt_svc_editor_sub', 'text' => 'tmdt_svc_editor_text', 'btn' => 'tmdt_svc_editor_btn' ),
			),
		),
		5 => array(
			'items' => array(
				array( 'title' => 'tmdt_step1_title', 'text' => 'tmdt_step1_text' ),
				array( 'title' => 'tmdt_step2_title', 'text' => 'tmdt_step2_text' ),
				array( 'title' => 'tmdt_step3_title', 'text' => 'tmdt_step3_text' ),
			),
		),
		7 => array(
			'items' => array(
				array( 'title' => 'tmdt_trust1_title', 'text' => 'tmdt_trust1_text' ),
				array( 'title' => 'tmdt_trust2_title', 'text' => 'tmdt_trust2_text' ),
				array( 'title' => 'tmdt_trust3_title', 'text' => 'tmdt_trust3_text' ),
			),
		),
		8 => array(
			'title' => 'tmdt_cta_title',
			'text'  => 'tmdt_cta_text',
			'items' => array(
				array( 'text' => 'tmdt_earn1_text' ),
				array( 'text' => 'tmdt_earn2_text' ),
				array( 'text' => 'tmdt_earn3_text' ),
			),
		),
	),
);

/**
 * Giá trị một thuộc tính lấy từ Tùy biến, hoặc null nếu chưa lưu gì.
 *
 * @param string       $block  Tên khối.
 * @param string       $attr   Tên thuộc tính.
 * @param string|array $source Tên tùy chọn, hoặc danh sách mục.
 * @return mixed|null
 */
function tmdt_seed_attr_from_mods( $block, $attr, $source ) {
	if ( is_string( $source ) ) {
		return get_theme_mod( $source, null );
	}

	$saved = false;
	foreach ( $source as $row ) {
		foreach ( $row as $mod ) {
			$saved = $saved || null !== get_theme_mod( $mod, null );
		}
	}
	if ( ! $saved ) {
		return null;
	}

	$type    = WP_Block_Type_Registry::get_instance()->get_registered( $block );
	$default = $type && isset( $type->attributes[ $attr ]['default'] ) ? (array) $type->attributes[ $attr ]['default'] : array();
	$items   = array();
	foreach ( $source as $i => $row ) {
		$item = isset( $default[ $i ] ) ? (array) $default[ $i ] : array();
		foreach ( $row as $key => $mod ) {
			$item[ $key ] = (string) tmdt_option( $mod );
		}
		$items[] = $item;
	}
	return $items;
}

/**
 * Thuộc tính luôn ghi (kể cả khi Tùy biến chưa lưu gì), để cột phải trình soạn thảo hiện sẵn chữ:
 * dải đầu 3 trang thuê lấy chữ đang hiển thị (tmdt_rent_hero_defaults(): Tùy biến hoặc mặc định).
 */
$tmdt_always = array(
	'partners' => array( 0 => tmdt_rent_hero_defaults( 'partner' ) ),
	'coaches'  => array( 0 => tmdt_rent_hero_defaults( 'coach' ) ),
	'editors'  => array( 0 => tmdt_rent_hero_defaults( 'editor' ) ),
);

$tmdt_args   = array_slice( $argv, 1 );
$tmdt_force  = in_array( '--force', $tmdt_args, true );
$tmdt_only   = array_values( array_diff( $tmdt_args, array( '--force' ) ) );
$tmdt_layout = tmdt_block_layouts();

foreach ( $tmdt_layout as $tmdt_key => $tmdt_def ) {
	if ( $tmdt_only && ! in_array( $tmdt_key, $tmdt_only, true ) ) {
		continue;
	}

	$tmdt_page = get_page_by_path( $tmdt_def['page'] );
	if ( ! $tmdt_page ) {
		echo "[bỏ qua] {$tmdt_key}: không có Trang /{$tmdt_def['page']}/\n";
		continue;
	}

	if ( ! $tmdt_force && false !== strpos( $tmdt_page->post_content, '<!-- wp:tmdt/' ) ) {
		echo "[giữ nguyên] {$tmdt_key}: Trang #{$tmdt_page->ID} đã có khối GGStudio (thêm --force để ghi đè)\n";
		continue;
	}

	$tmdt_attrs = array();
	if ( isset( $tmdt_from_customizer[ $tmdt_key ] ) ) {
		foreach ( $tmdt_from_customizer[ $tmdt_key ] as $tmdt_pos => $tmdt_map ) {
			foreach ( $tmdt_map as $tmdt_attr => $tmdt_mod ) {
				$tmdt_value = tmdt_seed_attr_from_mods( $tmdt_def['blocks'][ $tmdt_pos ][0], $tmdt_attr, $tmdt_mod );
				if ( null !== $tmdt_value ) {
					$tmdt_attrs[ $tmdt_pos ][ $tmdt_attr ] = $tmdt_value;
				}
			}
		}
	}

	if ( isset( $tmdt_always[ $tmdt_key ] ) ) {
		foreach ( $tmdt_always[ $tmdt_key ] as $tmdt_pos => $tmdt_values ) {
			$tmdt_attrs[ $tmdt_pos ] = array_merge( isset( $tmdt_attrs[ $tmdt_pos ] ) ? $tmdt_attrs[ $tmdt_pos ] : array(), $tmdt_values );
		}
	}

	$tmdt_result = wp_update_post(
		array(
			'ID'           => $tmdt_page->ID,
			'post_content' => tmdt_block_layout( $tmdt_key, $tmdt_attrs ),
		),
		true
	);

	if ( is_wp_error( $tmdt_result ) ) {
		echo "[lỗi] {$tmdt_key}: " . $tmdt_result->get_error_message() . "\n";
		continue;
	}

	$tmdt_count = count( $tmdt_def['blocks'] );
	echo "[đã ghi] {$tmdt_key}: Trang #{$tmdt_page->ID} \"{$tmdt_page->post_title}\", {$tmdt_count} khối\n";
}
