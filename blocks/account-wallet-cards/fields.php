<?php
/**
 * Ô chỉnh của khối "Ví: Số dư và tỷ giá" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'gemTitle',
		'label' => __( 'Thẻ 1: tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'gemText',
		'label' => __( 'Thẻ 1: dòng phụ', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'gemBtn',
		'label' => __( 'Thẻ 1: chữ nút (mở Nạp kim cương)', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'earnTitle',
		'label' => __( 'Thẻ 2: tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'earnBtn',
		'label' => __( 'Thẻ 2: chữ nút', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'payout',
		'label' => __( 'Dòng điều kiện rút tiền', 'woodmart-child' ),
		'type'  => 'text',
	),
);
