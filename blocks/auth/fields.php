<?php
/**
 * Ô chỉnh của khối "Đăng nhập / Đăng ký" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'mode',
		'label' => __( 'Chế độ', 'woodmart-child' ),
		'type'  => 'select',
		'options' => array( array( 'value' => 'login', 'label' => __( 'Đăng nhập', 'woodmart-child' ) ), array( 'value' => 'register', 'label' => __( 'Đăng ký', 'woodmart-child' ) ) ),
	),
	array(
		'key'   => 'title',
		'label' => __( 'Tiêu đề form', 'woodmart-child' ),
		'help'  => __( 'Để trống thì dùng tên Trang.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'submit',
		'label' => __( 'Chữ nút gửi', 'woodmart-child' ),
		'help'  => __( 'Để trống: "Đăng nhập" hoặc "Tạo tài khoản".', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'artTitle',
		'label' => __( 'Cột giới thiệu: tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'services',
		'label' => __( 'Cột giới thiệu: các dịch vụ', 'woodmart-child' ),
		'type'  => 'items',
		'max' => 4,
		'itemLabel' => __( 'Dịch vụ', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm dòng', 'woodmart-child' ),
		'fields'    => array(
			array(
				'key'   => 'type',
				'label' => __( 'Dịch vụ', 'woodmart-child' ),
				'type'  => 'select',
				'options' => array( array( 'value' => 'partner', 'label' => __( 'Partner', 'woodmart-child' ) ), array( 'value' => 'coach', 'label' => __( 'Coach', 'woodmart-child' ) ), array( 'value' => 'editor', 'label' => __( 'Editor', 'woodmart-child' ) ) ),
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
		),
	),
	array(
		'key'   => 'walletTitle',
		'label' => __( 'Cột giới thiệu: tiêu đề ví', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'walletText',
		'label' => __( 'Cột giới thiệu: mô tả ví', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'safe',
		'label' => __( 'Dòng an toàn dưới nút', 'woodmart-child' ),
		'help'  => __( 'Viết {thuong_hieu} để chèn tên thương hiệu (Tùy biến → GGStudio).', 'woodmart-child' ),
		'type'  => 'textarea',
	),
);
