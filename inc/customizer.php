<?php
/**
 * Tùy chọn trong Giao diện → Tùy biến → DuoHub.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_customizer_defaults' ) ) {
	/**
	 * Giá trị mặc định của các tùy chọn.
	 *
	 * @return array
	 */
	function tmdt_customizer_defaults() {
		return array(
			'tmdt_brand'       => 'DuoHub',
			'tmdt_hero_line1'  => 'Thuê người chơi cùng.',
			'tmdt_hero_line2'  => 'Nhắn tin trước, trả tiền sau.',
			'tmdt_hero_lead'   => 'Partner để chơi cùng, Coach để giỏi lên, Editor để dựng clip. Một tài khoản và một ví kim cương cho cả ba.',
			'tmdt_connect_fee' => 15,
			// Bảng mệnh giá nạp (spec mục 4.5): mỗi dòng "số tiền VNĐ | số kim cương | bonus (có/để trống)".
			'tmdt_packages'    => "20000|73|bonus\n50000|185|\n100000|375|bonus\n200000|755|\n500000|1910|bonus\n1000000|3830|\n2000000|7680|\n5000000|19220|\n8000000|30750|\n10000000|38450|\n20000000|76910|\n50000000|192300|\n100000000|384600|",
			// Phí đăng ký Provider theo dịch vụ (spec mục 13: chưa chốt số tiền, đây là số minh họa).
			'tmdt_fee_partner' => 50000,
			'tmdt_fee_coach'   => 100000,
			'tmdt_fee_editor'  => 50000,
			// Tỷ giá quy đổi kim cương → VNĐ khi Provider rút (thấp hơn tỷ giá nạp; spec mục 13: chưa chốt).
			'tmdt_payout_rate' => 230,
			// Chân trang: đoạn giới thiệu ngắn dưới logo.
			'tmdt_footer_text' => 'Nền tảng thuê Partner chơi cùng, Coach dạy game và Editor dựng highlight. Thanh toán bằng kim cương, nhắn tin trước khi thuê.',
		);
	}
}

if ( ! function_exists( 'tmdt_option' ) ) {
	/**
	 * Lấy một tùy chọn (có giá trị mặc định).
	 *
	 * @param string $key Tên tùy chọn.
	 * @return mixed
	 */
	function tmdt_option( $key ) {
		$defaults = tmdt_customizer_defaults();
		return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
	}
}

if ( ! function_exists( 'tmdt_customize_register' ) ) {
	/**
	 * Đăng ký mục "DuoHub" trong Customizer.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer.
	 */
	function tmdt_customize_register( $wp_customize ) {
		$defaults = tmdt_customizer_defaults();

		$wp_customize->add_section(
			'tmdt_site',
			array(
				'title'    => __( 'DuoHub', 'woodmart-child' ),
				'priority' => 20,
			)
		);

		$controls = array(
			'tmdt_brand'       => array( __( 'Tên thương hiệu', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_hero_line1'  => array( __( 'Trang chủ: tiêu đề dòng 1', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_hero_line2'  => array( __( 'Trang chủ: tiêu đề dòng 2', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_hero_lead'   => array( __( 'Trang chủ: đoạn mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_connect_fee' => array( __( 'Phí kết nối Editor (kim cương/lần)', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_packages'    => array( __( 'Bảng mệnh giá nạp (mỗi dòng: VNĐ | kim cương | bonus)', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_fee_partner' => array( __( 'Phí đăng ký Partner (VNĐ)', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_fee_coach'   => array( __( 'Phí đăng ký Coach (VNĐ)', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_fee_editor'  => array( __( 'Phí đăng ký Editor (VNĐ)', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_payout_rate' => array( __( 'Tỷ giá rút: 1 kim cương = ? VNĐ', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_footer_text' => array( __( 'Chân trang: đoạn giới thiệu', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
		);

		foreach ( $controls as $key => $control ) {
			$wp_customize->add_setting(
				$key,
				array(
					'default'           => $defaults[ $key ],
					'sanitize_callback' => $control[2],
				)
			);

			$wp_customize->add_control(
				$key,
				array(
					'label'   => $control[0],
					'section' => 'tmdt_site',
					'type'    => $control[1],
				)
			);
		}
	}
}
add_action( 'customize_register', 'tmdt_customize_register' );
