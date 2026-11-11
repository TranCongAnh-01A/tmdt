<?php
/**
 * Tích hợp WooCommerce.
 *
 * File này chỉ được nạp khi WooCommerce đang bật (xem functions.php).
 * Muốn đổi template của Woo: chép file từ themes/woodmart/woocommerce/... sang
 * woodmart-child/woocommerce/... (cùng đường dẫn) rồi sửa.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

// Ví dụ: đổi số sản phẩm mỗi trang ở trang shop.
// add_filter( 'loop_shop_per_page', function () {
// 	return 12;
// }, 20 );
