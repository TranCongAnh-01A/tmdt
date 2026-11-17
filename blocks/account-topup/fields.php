<?php
/**
 * Ô chỉnh của khối "Tài khoản: Nạp kim cương" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'step1',
		'label' => __( 'Tiêu đề phần 1', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'step2',
		'label' => __( 'Tiêu đề phần 2', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'step3',
		'label' => __( 'Tiêu đề phần 3', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'summary',
		'label' => __( 'Tiêu đề khung chi tiết đơn', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'submit',
		'label' => __( 'Chữ nút thanh toán', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'warnTitle',
		'label' => __( 'Tiêu đề hộp lưu ý', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'methods',
		'label' => __( 'Phương thức thanh toán', 'woodmart-child' ),
		'help'  => __( 'Mã gửi cùng form (name="phuong-thuc"); plugin thanh toán dựa vào mã này. Phương thức đầu tiên được chọn sẵn.', 'woodmart-child' ),
		'type'  => 'items',
		'max' => 6,
		'itemLabel' => __( 'Phương thức', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm phương thức', 'woodmart-child' ),
		'fields'    => array(
			array(
				'key'   => 'value',
				'label' => __( 'Mã (chữ thường, không dấu)', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'icon',
				'label' => __( 'Icon', 'woodmart-child' ),
				'type'  => 'select',
				'options' => tmdt_block_icon_options(),
				'default' => 'star',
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
		),
	),
	array(
		'key'   => 'warns',
		'label' => __( 'Các dòng lưu ý', 'woodmart-child' ),
		'help'  => __( 'Viết {thuong_hieu} để chèn tên thương hiệu (Tùy biến → GGStudio).', 'woodmart-child' ),
		'type'  => 'items',
		'max' => 6,
		'itemLabel' => __( 'Dòng', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm dòng', 'woodmart-child' ),
		'fields'    => array(
			array(
				'key'   => 'text',
				'label' => __( 'Nội dung', 'woodmart-child' ),
				'type'  => 'textarea',
			),
		),
	),
);
