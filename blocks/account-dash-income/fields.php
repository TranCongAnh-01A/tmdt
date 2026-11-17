<?php
/**
 * Ô chỉnh của khối "Kênh Provider: Thu nhập" (cột phải trình soạn thảo).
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
		'key'   => 'subtitle',
		'label' => __( 'Tiêu đề phần theo dịch vụ', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'editorNote',
		'label' => __( 'Ghi chú ở ô Editor', 'woodmart-child' ),
		'type'  => 'textarea',
	),
);
