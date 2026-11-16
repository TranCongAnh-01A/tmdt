<?php
/**
 * Tùy chọn trong Giao diện → Tùy biến → GGStudio.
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
			'tmdt_brand'       => 'GGStudio',
			'tmdt_hero_line1'  => 'Thuê người chơi cùng.',
			'tmdt_hero_line2'  => 'Nhắn tin trước, trả tiền sau.',
			'tmdt_hero_lead'   => 'Partner để chơi cùng, Coach để giỏi lên, Editor để dựng clip. Một tài khoản và một ví kim cương cho cả ba.',
			// Dòng chữ nhỏ trên tiêu đề banner.
			'tmdt_hero_kicker' => 'Nền tảng dịch vụ game số 1 Việt Nam',
			// Hộp khuyến mãi cuối cột game bên trái (để trống tiêu đề thì ẩn hộp).
			'tmdt_promo_title' => 'Quà chào đón thành viên',
			'tmdt_promo_text'  => 'Nạp lần đầu tặng thêm 20% kim cương.',
			'tmdt_promo_btn'   => 'Nạp ngay',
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
			// Chân trang: dòng bản quyền (sau "© năm Tên thương hiệu.").
			'tmdt_footer_note' => 'Mọi quyền được bảo lưu. Nhãn hiệu và hình ảnh game thuộc quyền sở hữu của các nhà phát hành tương ứng.',
			// Mạng xã hội ở chân trang: để trống thì không hiện.
			'tmdt_social_discord'  => '',
			'tmdt_social_facebook' => '',
			'tmdt_social_tiktok'   => '',
			'tmdt_social_youtube'  => '',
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
	 * Đăng ký mục "GGStudio" trong Customizer.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer.
	 */
	function tmdt_customize_register( $wp_customize ) {
		$defaults = tmdt_customizer_defaults();

		$wp_customize->add_section(
			'tmdt_site',
			array(
				'title'    => __( 'GGStudio', 'woodmart-child' ),
				'priority' => 20,
			)
		);

		$controls = array(
			'tmdt_brand'       => array( __( 'Tên thương hiệu', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_hero_line1'  => array( __( 'Trang chủ: tiêu đề dòng 1', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_hero_line2'  => array( __( 'Trang chủ: tiêu đề dòng 2', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_hero_lead'   => array( __( 'Trang chủ: đoạn mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_hero_kicker' => array( __( 'Trang chủ: dòng chữ nhỏ trên tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_promo_title' => array( __( 'Hộp khuyến mãi (cột game): tiêu đề, để trống thì ẩn hộp', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_promo_text'  => array( __( 'Hộp khuyến mãi: nội dung', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_promo_btn'   => array( __( 'Hộp khuyến mãi: chữ trên nút (mở trang Nạp kim cương)', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_connect_fee' => array( __( 'Phí kết nối Editor (kim cương/lần)', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_packages'    => array( __( 'Bảng mệnh giá nạp (mỗi dòng: VNĐ | kim cương | bonus)', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_fee_partner' => array( __( 'Phí đăng ký Partner (VNĐ)', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_fee_coach'   => array( __( 'Phí đăng ký Coach (VNĐ)', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_fee_editor'  => array( __( 'Phí đăng ký Editor (VNĐ)', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_payout_rate' => array( __( 'Tỷ giá rút: 1 kim cương = ? VNĐ', 'woodmart-child' ), 'number', 'absint' ),
			'tmdt_footer_text' => array( __( 'Chân trang: đoạn giới thiệu', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_footer_note' => array( __( 'Chân trang: dòng bản quyền', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_social_discord'  => array( __( 'Chân trang: link Discord', 'woodmart-child' ), 'url', 'esc_url_raw' ),
			'tmdt_social_facebook' => array( __( 'Chân trang: link Facebook', 'woodmart-child' ), 'url', 'esc_url_raw' ),
			'tmdt_social_tiktok'   => array( __( 'Chân trang: link TikTok', 'woodmart-child' ), 'url', 'esc_url_raw' ),
			'tmdt_social_youtube'  => array( __( 'Chân trang: link YouTube', 'woodmart-child' ), 'url', 'esc_url_raw' ),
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
