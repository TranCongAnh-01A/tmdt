<?php
/**
 * Ô chỉnh của khối Bảng xếp hạng (cột phải trình soạn thảo).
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
		'key'   => 'note',
		'label' => __( 'Dòng ghi chú dưới các tab', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'     => 'board',
		'label'   => __( 'Bảng mở sẵn', 'woodmart-child' ),
		'type'    => 'select',
		'options' => array(
			array( 'value' => 'spend', 'label' => __( 'Đại gia', 'woodmart-child' ) ),
			array( 'value' => 'partner', 'label' => tmdt_service_label( 'partner' ) ),
			array( 'value' => 'coach', 'label' => tmdt_service_label( 'coach' ) ),
			array( 'value' => 'editor', 'label' => tmdt_service_label( 'editor' ) ),
		),
	),
	array(
		'key'     => 'period',
		'label'   => __( 'Khoảng thời gian mở sẵn', 'woodmart-child' ),
		'type'    => 'select',
		'options' => array(
			array( 'value' => 'week', 'label' => __( 'Tuần này', 'woodmart-child' ) ),
			array( 'value' => 'month', 'label' => __( 'Tháng này', 'woodmart-child' ) ),
			array( 'value' => 'last', 'label' => __( 'Tháng trước', 'woodmart-child' ) ),
		),
	),
);
