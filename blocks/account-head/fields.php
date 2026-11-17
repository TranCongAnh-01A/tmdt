<?php
/**
 * Ô chỉnh của khối "Tài khoản: Tiêu đề trang" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'title',
		'label' => __( 'Tiêu đề', 'woodmart-child' ),
		'help'  => __( 'Để trống thì dùng tên Trang.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'desc',
		'label' => __( 'Dòng mô tả dưới tiêu đề', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn.', 'woodmart-child' ),
		'type'  => 'textarea',
	),
);
