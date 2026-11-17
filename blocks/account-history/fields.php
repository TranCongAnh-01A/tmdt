<?php
/**
 * Ô chỉnh của khối "Tài khoản: Lịch sử ví" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'showDates',
		'label' => __( 'Hiện ô chọn khoảng ngày', 'woodmart-child' ),
		'type'  => 'toggle',
	),
	array(
		'key'   => 'search',
		'label' => __( 'Chữ nút tìm', 'woodmart-child' ),
		'type'  => 'text',
	),
);
