<?php
/**
 * Ô chỉnh của khối "Trang chủ: 3 ô dịch vụ" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'       => 'items',
		'label'     => __( 'Các ô dịch vụ', 'woodmart-child' ),
		'type'      => 'items',
		'itemLabel' => __( 'Ô', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm ô dịch vụ', 'woodmart-child' ),
		'max'       => 3,
		'fields'    => array(
			array(
				'key'     => 'type',
				'label'   => __( 'Dịch vụ (link, icon, ảnh nhỏ)', 'woodmart-child' ),
				'type'    => 'select',
				'options' => array(
					array( 'value' => 'partner', 'label' => tmdt_service_label( 'partner' ) ),
					array( 'value' => 'coach', 'label' => tmdt_service_label( 'coach' ) ),
					array( 'value' => 'editor', 'label' => tmdt_service_label( 'editor' ) ),
				),
				'default' => 'partner',
			),
			array(
				'key'   => 'title',
				'label' => __( 'Tên', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'sub',
				'label' => __( 'Dòng phụ', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'text',
				'label' => __( 'Mô tả', 'woodmart-child' ),
				'type'  => 'textarea',
			),
			array(
				'key'   => 'btn',
				'label' => __( 'Chữ trên nút', 'woodmart-child' ),
				'type'  => 'text',
			),
		),
	),
);
