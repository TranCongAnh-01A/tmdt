<?php
/**
 * Ô chỉnh của khối "Tài khoản: Hồ sơ Provider" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'intro',
		'label' => __( 'Dòng hướng dẫn đầu trang', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'galleryHint',
		'label' => __( 'Gợi ý phần ảnh hồ sơ', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'worksHint',
		'label' => __( 'Gợi ý phần sản phẩm đã làm (Editor)', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'proofHint',
		'label' => __( 'Gợi ý phần minh chứng rank (Coach)', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'submit',
		'label' => __( 'Chữ nút lưu', 'woodmart-child' ),
		'type'  => 'text',
	),
);
