<?php
/**
 * Cấu hình WooCommerce cho GGStudio (nạp kim cương). Chỉ chạy bằng dòng lệnh, chạy lại an toàn.
 *
 *   php setup-woocommerce.php
 *
 * Việc làm (qua hàm WordPress/WooCommerce, in ra từng việc đã ghi):
 *  - Tiền tệ VND, 0 chữ số thập phân (SePay so (int) tổng đơn với số tiền chuyển khoản, tính bằng VNĐ).
 *  - Tắt thuế, tắt thanh toán không cần đăng nhập, tắt chế độ "Sắp ra mắt" của Woo (chế độ này chặn khách vào trang Thanh toán).
 *  - Gán template GGStudio cho Trang Thanh toán của Woo (inc/plugins/woocommerce.php cũng tự trả template này khi chưa gán).
 *  - Cổng giả lập "Chuyển khoản ngân hàng" (BACS): BẬT chỉ khi đang ở local (.test / localhost), TẮT ở nơi khác.
 *  - Đồng bộ sản phẩm gói nạp (tmdt_sync_pack_products).
 *  - Phí đăng ký Provider (kim cương) 180 / 350 / 220 và gói thử 2.000đ = 1.000 kim cương: ghi vào Tùy biến
 *    (theme_mod) nếu đã có giá trị lưu từ trước.
 *  - Báo các mục menu đang trỏ tới trang Giỏ hàng / Cửa hàng / Tài khoản của Woo (không xoá).
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$_SERVER['HTTP_HOST']   = 'tmdt.test';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__, 4 ) . '/wp-load.php';

if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'tmdt_sync_pack_products' ) ) {
	fwrite( STDERR, "WooCommerce chưa bật (hoặc child theme chưa kích hoạt).\n" );
	exit( 1 );
}

$set = function ( $key, $value ) {
	$old = get_option( $key );
	if ( (string) $old === (string) $value ) {
		echo "  = $key đã là '$value'\n";
		return;
	}
	update_option( $key, $value );
	echo "  + $key: '" . ( is_array( $old ) ? 'mảng' : $old ) . "' → '$value'\n";
};

// Bộ lọc của child theme luôn trả 'no' cho "Sắp ra mắt"; gỡ ra để script đọc và ghi đúng giá trị trong database.
remove_all_filters( 'option_woocommerce_coming_soon' );

echo "Tiền tệ và thanh toán:\n";
$set( 'woocommerce_currency', 'VND' );
$set( 'woocommerce_price_num_decimals', 0 );
$set( 'woocommerce_price_thousand_sep', '.' );
$set( 'woocommerce_price_decimal_sep', ',' );
$set( 'woocommerce_currency_pos', 'right_space' );
$set( 'woocommerce_calc_taxes', 'no' );
$set( 'woocommerce_enable_guest_checkout', 'no' );
$set( 'woocommerce_coming_soon', 'no' ); // "Sắp ra mắt" chặn khách vào trang Thanh toán
$set( 'woocommerce_enable_signup_and_login_from_checkout', 'no' );

$checkout_id = wc_get_page_id( 'checkout' );
remove_all_filters( 'get_post_metadata' );
if ( $checkout_id > 0 && 'page-templates/template-woo.php' !== (string) get_post_meta( $checkout_id, '_wp_page_template', true ) ) {
	update_post_meta( $checkout_id, '_wp_page_template', 'page-templates/template-woo.php' );
	echo "  + Trang Thanh toán (#{$checkout_id}): template GGStudio\n";
}

echo "Cổng giả lập BACS (chỉ local):\n";
$bacs = get_option( 'woocommerce_bacs_settings', array() );
$bacs = is_array( $bacs ) ? $bacs : array();
$want = tmdt_is_local_env() ? 'yes' : 'no';
if ( ( isset( $bacs['enabled'] ) ? $bacs['enabled'] : 'no' ) !== $want || ( tmdt_is_local_env() && empty( $bacs['title'] ) ) ) {
	$bacs['enabled'] = $want;
	if ( 'yes' === $want ) {
		$bacs['title']       = 'Chuyển khoản ngân hàng (giả lập, chỉ local)';
		$bacs['description'] = 'Cổng giả lập để thử trên máy local. Đơn ở trạng thái Tạm giữ; chuyển sang Đang xử lý để cộng kim cương.';
	}
	update_option( 'woocommerce_bacs_settings', $bacs );
	echo "  + BACS enabled = $want\n";
} else {
	echo "  = BACS enabled đã là $want\n";
}

echo "Sản phẩm gói nạp:\n";
$stat = tmdt_sync_pack_products();
printf( "  tạo mới %d, cập nhật %d, ẩn %d\n", $stat['created'], $stat['updated'], $stat['hidden'] );

echo "Tùy biến GGStudio (chỉ ghi giá trị đã lưu từ trước; chưa lưu thì dùng mặc định trong inc/customizer.php):\n";
$fees = array(
	'tmdt_fee_partner' => 180,
	'tmdt_fee_coach'   => 350,
	'tmdt_fee_editor'  => 220,
);
foreach ( $fees as $key => $value ) {
	if ( false !== get_theme_mod( $key, false ) && (int) get_theme_mod( $key ) !== $value ) {
		echo "  + $key: " . get_theme_mod( $key ) . " → $value\n";
		set_theme_mod( $key, $value );
	} else {
		echo "  = $key dùng " . tmdt_option( $key ) . "\n";
	}
}
$packs = get_theme_mod( 'tmdt_packages', false );
if ( is_string( $packs ) && '' !== $packs ) {
	$new = preg_replace( '/^2000\|\d+\|/m', '2000|1000|', $packs, 1 );
	if ( $new !== $packs ) {
		set_theme_mod( 'tmdt_packages', $new );
		echo "  + tmdt_packages: gói 2.000đ → 1.000 kim cương\n";
		tmdt_sync_pack_products();
	} else {
		echo "  = tmdt_packages không cần đổi\n";
	}
} else {
	echo "  = tmdt_packages dùng mặc định (2.000đ = 1.000 kim cương)\n";
}

echo "Mục menu trỏ tới trang Woo (không xoá, chỉ báo):\n";
$woo_pages = array_filter( array( wc_get_page_id( 'cart' ), wc_get_page_id( 'shop' ), wc_get_page_id( 'myaccount' ) ) );
$found     = 0;
foreach ( wp_get_nav_menus() as $menu ) {
	foreach ( (array) wp_get_nav_menu_items( $menu ) as $item ) {
		if ( in_array( (int) $item->object_id, $woo_pages, true ) ) {
			echo "  ! Menu '{$menu->name}': '{$item->title}' (mục #{$item->ID}) trỏ tới trang Woo\n";
			++$found;
		}
	}
}
if ( ! $found ) {
	echo "  không có\n";
}

printf( "Môi trường: %s, local = %s\n", home_url(), tmdt_is_local_env() ? 'có' : 'không' );
