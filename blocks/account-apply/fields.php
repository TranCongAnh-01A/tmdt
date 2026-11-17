<?php
/**
 * Ô chỉnh của khối "Tài khoản: Đăng ký Provider" (cột phải trình soạn thảo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'   => 'bannerTitle',
		'label' => __( 'Banner: tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'bannerSub',
		'label' => __( 'Banner: dòng phụ', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'steps',
		'label' => __( 'Các bước trở thành Provider', 'woodmart-child' ),
		'type'  => 'items',
		'max' => 8,
		'itemLabel' => __( 'Bước', 'woodmart-child' ),
		'addLabel'  => __( 'Thêm bước', 'woodmart-child' ),
		'fields'    => array(
			array(
				'key'   => 'text',
				'label' => __( 'Tên bước', 'woodmart-child' ),
				'type'  => 'text',
			),
		),
	),
	array(
		'key'   => 'svcTitle',
		'label' => __( 'Phần chọn dịch vụ: tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'svcNote',
		'label' => __( 'Phần chọn dịch vụ: chữ nhỏ cạnh tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'partnerText',
		'label' => __( 'Mô tả ô Partner', 'woodmart-child' ),
		'help'  => __( 'Phí đăng ký từng dịch vụ sửa ở Tùy biến → GGStudio.', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'coachText',
		'label' => __( 'Mô tả ô Coach', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'editorText',
		'label' => __( 'Mô tả ô Editor', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'coachTitle',
		'label' => __( 'Phần Coach: tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'coachHint',
		'label' => __( 'Phần Coach: gợi ý', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'editorTitle',
		'label' => __( 'Phần Editor: tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'kycTitle',
		'label' => __( 'Phần KYC: tiêu đề', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'kycHint',
		'label' => __( 'Phần KYC: gợi ý', 'woodmart-child' ),
		'type'  => 'textarea',
	),
	array(
		'key'   => 'refundHint',
		'label' => __( 'Dòng hoàn phí', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'submit',
		'label' => __( 'Chữ nút gửi', 'woodmart-child' ),
		'type'  => 'text',
	),
	array(
		'key'   => 'doneNote',
		'label' => __( 'Thông báo sau khi gửi (minh họa)', 'woodmart-child' ),
		'type'  => 'textarea',
	),
);
