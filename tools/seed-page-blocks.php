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
 * Thuộc tính lấy từ Tùy biến cho từng bố cục: [ tên bố cục => [ vị trí khối => [ thuộc tính => tên tùy chọn ] ] ].
 * Chỉ chép khi tùy chọn đã được lưu (khác mặc định).
 */
$tmdt_from_customizer = array();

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
				$tmdt_value = get_theme_mod( $tmdt_mod, null );
				if ( null !== $tmdt_value ) {
					$tmdt_attrs[ $tmdt_pos ][ $tmdt_attr ] = $tmdt_value;
				}
			}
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
