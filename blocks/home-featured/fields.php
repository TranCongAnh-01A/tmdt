<?php
/**
 * Ô chỉnh của khối "Trang chủ: Nổi bật" (cột phải trình soạn thảo).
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
		'key'   => 'sub',
		'label' => __( 'Dòng phụ dưới tiêu đề', 'woodmart-child' ),
		'help'  => __( 'Để trống thì ẩn.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'showFilter',
		'label' => __( 'Hiện tab lọc theo dịch vụ', 'woodmart-child' ),
		'type'  => 'toggle',
	),
);
