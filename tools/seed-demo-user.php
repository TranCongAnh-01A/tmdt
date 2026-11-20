<?php
/**
 * Tạo / cập nhật tài khoản demo cho buổi thuyết trình (20/11/2026).
 * Chỉ chạy bằng dòng lệnh. Mật khẩu KHÔNG nằm trong code: truyền qua tham số, chạy lại để đổi mật khẩu.
 *
 *   php seed-demo-user.php "<mật khẩu>"
 *
 * Tạo user `demo` (email demo@ggstudio.test, vai trò subscriber, tên "Gà Mờ Leo Rank", ID 8240517, số dư 1.910).
 * Dùng hàm WordPress; chạy lại không tạo trùng.
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$tmdt_pass = isset( $argv[1] ) ? (string) $argv[1] : '';
if ( strlen( $tmdt_pass ) < 8 || ! preg_match( '/[A-Za-z]/', $tmdt_pass ) || ! preg_match( '/\d/', $tmdt_pass ) ) {
	fwrite( STDERR, "Cần mật khẩu (ít nhất 8 ký tự, có chữ và số): php seed-demo-user.php \"<mật khẩu>\"\n" );
	exit( 1 );
}

$_SERVER['HTTP_HOST']   = 'tmdt.test';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__, 4 ) . '/wp-load.php';

$user = get_user_by( 'login', 'demo' );
if ( $user ) {
	$user_id = $user->ID;
	wp_update_user(
		array(
			'ID'           => $user_id,
			'user_pass'    => $tmdt_pass,
			'display_name' => 'Gà Mờ Leo Rank',
			'nickname'     => 'Gà Mờ Leo Rank',
		)
	);
	echo "Đã cập nhật user demo (ID {$user_id}).\n";
} else {
	$user_id = wp_insert_user(
		array(
			'user_login'   => 'demo',
			'user_pass'    => $tmdt_pass,
			'user_email'   => 'demo@ggstudio.test',
			'display_name' => 'Gà Mờ Leo Rank',
			'nickname'     => 'Gà Mờ Leo Rank',
			'role'         => 'subscriber',
		)
	);
	if ( is_wp_error( $user_id ) ) {
		fwrite( STDERR, 'Lỗi: ' . $user_id->get_error_message() . "\n" );
		exit( 1 );
	}
	echo "Đã tạo user demo (ID {$user_id}).\n";
}

update_user_meta( $user_id, 'tmdt_member_id', '8240517' );
update_user_meta( $user_id, 'tmdt_balance', 1910 );
if ( ! get_user_meta( $user_id, 'tmdt_birthday', true ) ) {
	update_user_meta( $user_id, 'tmdt_birthday', '2000-01-01' );
}
echo "Đăng nhập bằng email demo@ggstudio.test hoặc tên đăng nhập demo.\n";
