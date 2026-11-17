<?php
/**
 * Ô chỉnh của khối "Kênh Provider: Nhận khách" (cột phải trình soạn thảo).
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
		'key'   => 'hint',
		'label' => __( 'Gợi ý dưới tiêu đề', 'woodmart-child' ),
		'type'  => 'textarea',
	),
);
