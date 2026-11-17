<?php
/**
 * Ô chỉnh của khối "Tài khoản: Lịch sử đặt đơn" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'showFilter',
		'label' => __( 'Hiện hàng lọc theo dịch vụ', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'   => 'filterEmpty',
		'label' => __( 'Chữ khi dịch vụ đang lọc không có đơn', 'woodmart-child' ),
		'type'  => 'text',
	),
);
