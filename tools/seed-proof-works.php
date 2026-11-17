<?php
/**
 * Nạp ảnh minh chứng rank (hồ sơ Coach) và video / ảnh sản phẩm (hồ sơ Editor) vào Thư viện.
 *
 *   C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe wp-content/themes/woodmart-child/tools/seed-proof-works.php "<thư mục nguồn>"
 *
 * Thư mục nguồn (mặc định: D:/01.HỌC/Thương Mại Điện Tử/img/highlight and rank) cần có
 * hinh1.png, hinh2.png, hinh3.png, video1.mp4, video2.mp4. File không đưa vào git (video nặng).
 * - hinh1..3 → meta _tmdt_seed = proof-1..3 (Minh chứng rank, cũng là 3 ảnh sản phẩm của Editor).
 * - video1..2 → meta _tmdt_seed = work-video-1..2 (2 sản phẩm đầu của Editor).
 * Chỉ thêm, không xoá. Chạy lại không tạo trùng.
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$_SERVER['HTTP_HOST']   = 'tmdt.test';
$_SERVER['REQUEST_URI'] = '/';

require dirname( __DIR__, 4 ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$admins = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
if ( $admins ) {
	wp_set_current_user( $admins[0]->ID );
}

$src_dir = isset( $argv[1] ) ? rtrim( $argv[1], '/\\' ) : 'D:/01.HỌC/Thương Mại Điện Tử/img/highlight and rank';

$items = array(
	'proof-1'      => array( 'hinh1.png', 'Minh chứng rank: Liên Minh Huyền Thoại' ),
	'proof-2'      => array( 'hinh2.png', 'Minh chứng rank: Đấu Trường Chân Lý' ),
	'proof-3'      => array( 'hinh3.png', 'Minh chứng rank: Valorant' ),
	'work-video-1' => array( 'video1.mp4', 'Sản phẩm Editor: video 1' ),
	'work-video-2' => array( 'video2.mp4', 'Sản phẩm Editor: video 2' ),
);

foreach ( $items as $seed => $item ) {
	list( $file, $title ) = $item;

	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_tmdt_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $seed, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $existing ) {
		echo 'Đã có     ' . $title . ' (#' . (int) $existing[0] . ')' . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		continue;
	}

	$path = $src_dir . '/' . $file;
	if ( ! file_exists( $path ) ) {
		echo 'THIẾU     ' . $path . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		continue;
	}

	$tmp = wp_tempnam( $file );
	copy( $path, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		0,
		$title
	);
	if ( is_wp_error( $id ) ) {
		echo 'LỖI       ' . $title . ': ' . $id->get_error_message() . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		continue;
	}
	update_post_meta( $id, '_tmdt_seed', $seed );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	echo 'Tạo mới   ' . $title . ' (#' . (int) $id . ')' . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
