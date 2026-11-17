<?php
/**
 * Ô chỉnh của khối "Trang chủ: Kêu gọi làm Provider" (cột phải trình soạn thảo).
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
		'key'   => 'text',
		'label' => __( 'Mô tả', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'btn',
		'label' => __( 'Chữ trên nút (mở trang Trở thành Provider)', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn nút.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'       => 'items',
		'label'     => __( 'Các cách kiếm kim cương', 'woodmart-child' ),
		'type'      => 'items',
		'itemLabel' => __( 'Cách', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm cách', 'woodmart-child' ),
		'max'       => 4,
		'fields'    => array(
			array(
				'key'     => 'icon',
				'label'   => __( 'Icon', 'woodmart-child' ),
				'type'    => 'select',
				'options' => tmdt_block_icon_options(),
				'default' => 'star',
			),
			array(
				'key'   => 'title',
				'label' => __( 'Tên', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'text',
				'label' => __( 'Mô tả', 'woodmart-child' ),
				'type'  => 'textarea',
			),
		),
	),
);
