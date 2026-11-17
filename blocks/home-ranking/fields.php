<?php
/**
 * Ô chỉnh của khối "Trang chủ: Bảng xếp hạng tháng" (cột phải trình soạn thảo).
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
		'label' => __( 'Chữ của link bên phải (mở trang Bảng xếp hạng)', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn link.', 'woodmart-child' ),
		'type'  => 'text',
	),
);
