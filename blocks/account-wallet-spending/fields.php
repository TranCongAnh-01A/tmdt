<?php
/**
 * Ô chỉnh của khối "Ví: Chi tiêu theo dịch vụ" (cột phải trình soạn thảo).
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
		'key'   => 'notePartner',
		'label' => __( 'Chữ nhỏ cạnh Partner', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'noteCoach',
		'label' => __( 'Chữ nhỏ cạnh Coach', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'noteEditor',
		'label' => __( 'Chữ nhỏ cạnh Editor', 'woodmart-child' ),
		'type'  => 'text',
	),
);
