<?php
/**
 * Ô chỉnh của khối "Kênh Provider: Tin nhắn khách thuê" (cột phải trình soạn thảo).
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
		'label' => __( 'Chữ link (mở trang Tin nhắn)', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn link.', 'woodmart-child' ),
		'type'  => 'text',
	),
);
