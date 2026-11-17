<?php
/**
 * Ô chỉnh của khối "Tài khoản: Thông tin cá nhân" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'gamesTitle',
		'label' => __( 'Tiêu đề phần nhãn game', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'coverTitle',
		'label' => __( 'Tiêu đề phần ảnh bìa', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'coverHint',
		'label' => __( 'Gợi ý ở phần ảnh bìa', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'notifyTitle',
		'label' => __( 'Tiêu đề phần thông báo', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'submit',
		'label' => __( 'Chữ nút lưu', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'cities',
		'label' => __( 'Danh sách Tỉnh/Thành', 'woodmart-child' ),
		'type'  => 'items',
		'max' => 70,
		'itemLabel' => __( 'Tỉnh/Thành', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm tỉnh/thành', 'woodmart-child' ),
		'fields'    => array(
			array(
				'key'   => 'name',
				'label' => __( 'Tên', 'woodmart-child' ),
				'type'  => 'text',
			),
		),
	),
	array(
		'key'   => 'langs',
		'label' => __( 'Ngôn ngữ', 'woodmart-child' ),
		'type'  => 'items',
		'max' => 10,
		'itemLabel' => __( 'Ngôn ngữ', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm ngôn ngữ', 'woodmart-child' ),
		'fields'    => array(
			array(
				'key'   => 'value',
				'label' => __( 'Mã (vd vi, en)', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'label',
				'label' => __( 'Tên hiển thị', 'woodmart-child' ),
				'type'  => 'text',
			),
		),
	),
	array(
		'key'   => 'zones',
		'label' => __( 'Múi giờ', 'woodmart-child' ),
		'type'  => 'items',
		'max' => 12,
		'itemLabel' => __( 'Múi giờ', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm múi giờ', 'woodmart-child' ),
		'fields'    => array(
			array(
				'key'   => 'value',
				'label' => __( 'Mã múi giờ (vd Asia/Ho_Chi_Minh)', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'label',
				'label' => __( 'Tên hiển thị', 'woodmart-child' ),
				'type'  => 'text',
			),
		),
	),
	array(
		'key'   => 'notify',
		'label' => __( 'Kênh thông báo', 'woodmart-child' ),
		'type'  => 'items',
		'max' => 8,
		'itemLabel' => __( 'Kênh', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm kênh', 'woodmart-child' ),
		'fields'    => array(
			array(
				'key'   => 'value',
				'label' => __( 'Mã (chữ thường, không dấu)', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'title',
				'label' => __( 'Tên', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'text',
				'label' => __( 'Mô tả', 'woodmart-child' ),
				'type'  => 'text',
			),
			array(
				'key'   => 'on',
				'label' => __( 'Bật sẵn', 'woodmart-child' ),
				'type'  => 'toggle',
			),
		),
	),
);
