<?php
/**
 * Ô chỉnh của khối "Ví: Giao dịch gần đây" (cột phải trình soạn thảo).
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
		'key'   => 'more',
		'label' => __( 'Chữ link (mở Lịch sử ví)', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn link.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'count',
		'label' => __( 'Số giao dịch hiện', 'woodmart-child' ),
		'type'  => 'number',
		'min' => 1,
		'max' => 20,
	),
);
