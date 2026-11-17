<?php
/**
 * Ô chỉnh của khối "Tài khoản: Danh sách theo dõi" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'title',
		'label' => __( 'Tiêu đề', 'woodmart-child' ),
		'help'  => __( 'Để trống thì dùng tên Trang.', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'tabFollowing',
		'label' => __( 'Tên tab 1', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'tabFans',
		'label' => __( 'Tên tab 2', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'unfollow',
		'label' => __( 'Chữ nút hủy theo dõi', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'refollow',
		'label' => __( 'Chữ nút sau khi đã hủy', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'fansEmpty',
		'label' => __( 'Chữ khi chưa có người hâm mộ', 'woodmart-child' ),
		'type'  => 'text',
	),
);
