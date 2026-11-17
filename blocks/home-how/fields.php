<?php
/**
 * Ô chỉnh của khối "Trang chủ: Cách hoạt động" (cột phải trình soạn thảo).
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
		'key'       => 'items',
		'label'     => __( 'Các bước', 'woodmart-child' ),
		'type'      => 'items',
		'itemLabel' => __( 'Bước', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm bước', 'woodmart-child' ),
		'max'       => 6,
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
				'label' => __( 'Tiêu đề', 'woodmart-child' ),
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
