<?php
/**
 * Ô chỉnh của khối "Trang thuê: Danh sách Provider" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'     => 'type',
		'label'   => __( 'Dịch vụ', 'woodmart-child' ),
		'help'    => __( 'Partner: lưới thẻ dọc; Coach: thẻ ngang; Editor: thẻ portfolio kèm ô phong cách.', 'woodmart-child' ),
		'type'    => 'select',
		'options' => array(
			array( 'value' => 'partner', 'label' => tmdt_service_label( 'partner' ) ),
			array( 'value' => 'coach', 'label' => tmdt_service_label( 'coach' ) ),
			array( 'value' => 'editor', 'label' => tmdt_service_label( 'editor' ) ),
		),
	),
	array(
		'key'   => 'showHeading',
		'label' => __( 'Hiện tên Trang làm tiêu đề (bật khi bỏ khối Dải đầu trang)', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'   => 'showSort',
		'label' => __( 'Hiện thanh sắp xếp (Partner, Coach)', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'   => 'showStyles',
		'label' => __( 'Hiện ô phong cách dựng (Editor)', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'   => 'perPage',
		'label' => __( 'Partner: số thẻ mỗi lần bấm "Xem thêm"', 'woodmart-child' ),
		'type'  => 'number',
		'min'   => 4,
		'max'   => 48,
	),
	array(
		'key'   => 'empty',
		'label' => __( 'Chữ khi không có ai khớp bộ lọc', 'woodmart-child' ),
		'type'  => 'text',
	),
);
