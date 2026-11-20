<?php
/**
 * Đồng bộ bảng gói nạp (Giao diện → Tùy biến → GGStudio) sang sản phẩm WooCommerce ẩn.
 * Chỉ chạy bằng dòng lệnh, chạy lại an toàn (không tạo trùng, không xoá cứng).
 *
 *   php sync-topup-products.php
 *
 * Mỗi gói = một sản phẩm ảo, ẩn khỏi cửa hàng và tìm kiếm, SKU tmdt-pack-<VNĐ>, meta _tmdt_pack_vnd / _tmdt_pack_gems.
 * Gói bị xoá khỏi bảng thì sản phẩm chuyển "riêng tư".
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$_SERVER['HTTP_HOST']   = 'tmdt.test';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__, 4 ) . '/wp-load.php';

if ( ! function_exists( 'tmdt_sync_pack_products' ) ) {
	fwrite( STDERR, "WooCommerce chưa bật (hoặc child theme chưa kích hoạt).\n" );
	exit( 1 );
}

$stat = tmdt_sync_pack_products();
printf( "Sản phẩm gói: tạo mới %d, cập nhật %d, ẩn %d.\n", $stat['created'], $stat['updated'], $stat['hidden'] );

foreach ( tmdt_pack_product_map() as $vnd => $id ) {
	$p = wc_get_product( $id );
	printf( "  #%d  %s | %s đ | %s kim cương | %s | %s\n", $id, $p->get_sku(), number_format( (float) $p->get_regular_price(), 0, ',', '.' ), $p->get_meta( '_tmdt_pack_gems' ), $p->get_status(), $p->get_catalog_visibility() );
}
