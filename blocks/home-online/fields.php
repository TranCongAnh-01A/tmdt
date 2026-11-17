<?php
/**
 * Ô chỉnh của khối "Trang chủ: Đang online" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'title',
		'label' => __( 'Tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'sub',
		'label' => __( 'Dòng phụ dưới tiêu đề', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'more',
		'label' => __( 'Chữ của link bên phải (mở Thuê Partner, lọc đang online)', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn link.', 'woodmart-child' ),
		'type'  => 'text',
	),
);
