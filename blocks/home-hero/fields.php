<?php
/**
 * Ô chỉnh của khối "Trang chủ: Banner" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'kicker',
		'label' => __( 'Dòng chữ nhỏ trên tiêu đề', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'line1',
		'label' => __( 'Tiêu đề, dòng 1', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'line2',
		'label' => __( 'Tiêu đề, dòng 2 (màu nổi bật)', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'lead',
		'label' => __( 'Đoạn mô tả', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'btnPrimary',
		'label' => __( 'Nút chính (mở trang Thuê Partner)', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn nút.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'btnSecondary',
		'label' => __( 'Nút phụ (mở trang Trở thành Provider)', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn nút.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'showStats',
		'label' => __( 'Hiện 3 số liệu', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'   => 'stat1',
		'label' => __( 'Số liệu 1: nhãn', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'stat2',
		'label' => __( 'Số liệu 2: nhãn', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'stat3',
		'label' => __( 'Số liệu 3: nhãn', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'showSpots',
		'label' => __( 'Hiện thẻ Provider xoay vòng bên phải', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'   => 'showTicker',
		'label' => __( 'Hiện dòng "đơn thuê vừa đặt"', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'   => 'tickerLabel',
		'label' => __( 'Dòng vừa đặt: nhãn', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'tickerMore',
		'label' => __( 'Dòng vừa đặt: chữ link (mở Bảng xếp hạng)', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn link.', 'woodmart-child' ),
		'type'  => 'text',
	),
);
