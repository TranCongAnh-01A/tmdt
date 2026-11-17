<?php
/**
 * Ô chỉnh của khối "Trang thuê: Dải đầu trang" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'     => 'type',
		'label'   => __( 'Dịch vụ (màu dải, chữ mặc định)', 'woodmart-child' ),
		'type'    => 'select',
		'options' => array(
			array( 'value' => 'partner', 'label' => tmdt_service_label( 'partner' ) ),
			array( 'value' => 'coach', 'label' => tmdt_service_label( 'coach' ) ),
			array( 'value' => 'editor', 'label' => tmdt_service_label( 'editor' ) ),
		),
	),
	array(
		'key'   => 'kicker',
		'label' => __( 'Dòng chữ nhỏ trên tiêu đề', 'woodmart-child' ),
		'help'  => __( 'Xoá hết chữ thì ẩn dòng này.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'title',
		'label' => __( 'Tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'lead',
		'label' => __( 'Đoạn mô tả', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'showFee',
		'label' => __( 'Hiện dòng phí kết nối (chỉ Dịch vụ Editor; số kim cương sửa ở Tùy biến → GGStudio)', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'       => 'steps',
		'label'     => __( 'Các bước', 'woodmart-child' ),
		'help'      => __( 'Dùng chung với hồ sơ Provider và popup thanh toán: 2 bước đầu của Coach là 2 hình thức khi Đặt lịch; các bước của Editor hiện ở khung Kết nối.', 'woodmart-child' ),
		'type'      => 'items',
		'itemLabel' => __( 'Bước', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm bước', 'woodmart-child' ),
		'max'       => 4,
		'fields'    => array(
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
