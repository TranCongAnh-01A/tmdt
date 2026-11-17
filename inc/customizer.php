<?php
/**
 * Tùy chọn trong Giao diện → Tùy biến → GGStudio.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_home_fields' ) ) {
	/**
	 * Chữ của các khối trang chủ sửa được ở Tùy biến → "GGStudio: nội dung trang chủ".
	 * Mỗi mục: tên tùy chọn => [ nhãn, kiểu ô nhập, giá trị mặc định ].
	 *
	 * @return array
	 */
	function tmdt_home_fields() {
		$fields = array();

		$services = array(
			'partner' => array( 'Partner', 'Chơi cùng bạn', 'Chơi vui, giải trí hoặc trò chuyện khi chơi. Hẹn giờ qua chat rồi mới thanh toán.', 'Thuê Partner' ),
			'coach'   => array( 'Coach', 'Dạy và chơi cùng bạn luyện', 'Rank được thẩm định. Coach xem lại trận chỉ lỗi, hoặc chơi cùng bạn kiểu tryhard để luyện, không chơi hộ.', 'Đặt lịch Coach' ),
			'editor'  => array( 'Editor', 'Dựng clip cho bạn', 'Trả phí kết nối cố định để mở chat 1 giờ với Editor, phí dựng hai bên tự thỏa thuận.', 'Xem Editor' ),
		);
		foreach ( $services as $key => $s ) {
			$fields[ 'tmdt_svc_' . $key . '_title' ] = array( 'Ô dịch vụ ' . $s[0] . ': tên', 'text', $s[0] );
			$fields[ 'tmdt_svc_' . $key . '_sub' ]   = array( 'Ô dịch vụ ' . $s[0] . ': dòng phụ', 'text', $s[1] );
			$fields[ 'tmdt_svc_' . $key . '_text' ]  = array( 'Ô dịch vụ ' . $s[0] . ': mô tả', 'textarea', $s[2] );
			$fields[ 'tmdt_svc_' . $key . '_btn' ]   = array( 'Ô dịch vụ ' . $s[0] . ': chữ trên nút', 'text', $s[3] );
		}

		$steps = array(
			array( 'Nạp kim cương', 'Nạp vào ví bằng chuyển khoản hoặc ví điện tử. Mọi giao dịch trên nền tảng đều dùng kim cương.' ),
			array( 'Nhắn tin trước', 'Chọn người phù hợp, nhắn tin để hẹn giờ và nói rõ yêu cầu. Chưa mất kim cương nào.' ),
			array( 'Trả khi đồng ý', 'Chốt xong, bạn bấm Thuê / Đặt lịch trên trang của Provider để thanh toán bằng kim cương. Có vấn đề thì mở khiếu nại trong 48 giờ.' ),
		);
		foreach ( $steps as $i => $s ) {
			$n = $i + 1;
			$fields[ 'tmdt_step' . $n . '_title' ] = array( 'Cách hoạt động, bước ' . $n . ': tiêu đề', 'text', $s[0] );
			$fields[ 'tmdt_step' . $n . '_text' ]  = array( 'Cách hoạt động, bước ' . $n . ': mô tả', 'textarea', $s[1] );
		}

		$trust = array(
			array( 'Provider được duyệt', 'Mỗi Provider qua bước xác minh danh tính, được quản trị viên duyệt và ký hợp đồng cộng tác trên nền tảng.' ),
			array( 'Coach được thẩm định rank', 'Coach nộp minh chứng rank và được kiểm tra trước khi nhận khách, nên rank hiển thị là rank thật. Coach chơi cùng để bạn tự giỏi lên, không chơi hộ.' ),
			array( 'Đánh giá từ người đã thuê', 'Chỉ người đã hoàn thành đơn mới được đánh giá, điểm số không thể mua hay tự chấm.' ),
		);
		foreach ( $trust as $i => $s ) {
			$n = $i + 1;
			$fields[ 'tmdt_trust' . $n . '_title' ] = array( 'Vì sao an toàn, mục ' . $n . ': tiêu đề', 'text', $s[0] );
			$fields[ 'tmdt_trust' . $n . '_text' ]  = array( 'Vì sao an toàn, mục ' . $n . ': mô tả', 'textarea', $s[1] );
		}

		$fields['tmdt_cta_title']  = array( 'Dải kêu gọi Provider: tiêu đề', 'text', 'Kiếm kim cương từ điều bạn giỏi' );
		$fields['tmdt_cta_text']   = array( 'Dải kêu gọi Provider: mô tả', 'textarea', 'Đăng ký làm Provider, được duyệt rồi mở hồ sơ cho thuê ngay trên nền tảng.' );
		$fields['tmdt_earn1_text'] = array( 'Dải kêu gọi: dòng về Partner', 'text', 'Chơi cùng, giao lưu và kiếm kim cương theo giờ.' );
		$fields['tmdt_earn2_text'] = array( 'Dải kêu gọi: dòng về Coach', 'text', 'Dạy game: xem lại trận hoặc chơi cùng luyện tryhard, thu nhập theo từng buổi.' );
		$fields['tmdt_earn3_text'] = array( 'Dải kêu gọi: dòng về Editor', 'text', 'Dựng highlight, nhận khách và tự thỏa thuận giá dựng.' );

		return $fields;
	}
}

if ( ! function_exists( 'tmdt_customizer_defaults' ) ) {
	/**
	 * Giá trị mặc định của các tùy chọn.
	 *
	 * @return array
	 */
	function tmdt_customizer_defaults() {
		return array_merge(
			wp_list_pluck( tmdt_home_fields(), 2 ),
			array(
			'tmdt_brand'       => 'GGStudio',
			'tmdt_hero_line1'  => 'Chơi cùng, học hỏi, dựng clip.',
			'tmdt_hero_line2'  => 'Nhắn tin trước, trả tiền sau.',
			'tmdt_hero_lead'   => 'Thuê Partner chơi cùng cho vui, Coach xem lại trận hoặc chơi cùng để luyện tryhard, Editor dựng highlight. Một tài khoản, một ví kim cương cho cả ba dịch vụ.',
			// Dòng chữ nhỏ trên tiêu đề banner.
			'tmdt_hero_kicker' => 'Partner · Coach · Editor trong một nền tảng',
			// Hộp khuyến mãi cuối cột game bên trái (để trống tiêu đề thì ẩn hộp).
			'tmdt_promo_title' => 'Quà chào đón thành viên',
			'tmdt_promo_text'  => 'Nạp lần đầu tặng thêm 20% kim cương.',
			'tmdt_promo_btn'   => 'Nạp ngay',
			// Dải đầu trang Thuê Partner.
				'tmdt_partner_kicker' => 'Giải trí · Kéo rank · Tâm sự',
				'tmdt_partner_title'  => 'Tìm bạn chơi cùng',
				'tmdt_partner_lead'   => 'Chọn người hợp tính cách, nhắn tin làm quen rồi mới thuê. Có người vui vẻ, có người nghiêm túc kéo rank, có người chỉ cần ngồi nghe bạn kể chuyện.',
				'tmdt_partner_styles' => 'Vui vẻ, Kéo rank, Tâm sự, Chỉ chơi',
				'tmdt_coach_kicker'   => 'Học để tự leo rank',
				'tmdt_coach_title'    => 'Lên rank bằng kỹ năng của chính bạn',
				'tmdt_coach_lead'     => 'Coach không chơi hộ. Họ xem lại trận và chỉ lỗi, hoặc vào trận chơi cùng bạn theo kiểu tryhard để luyện, có nhận xét sau trận. Rank của Coach do Admin thẩm định.',
				'tmdt_coach_step1_title' => 'Xem lại trận, chỉ lỗi',
				'tmdt_coach_step1_text'  => 'Coach xem lại hoặc theo dõi trận của bạn, chỉ rõ chỗ sai về vị trí, nhịp độ và cách ra quyết định.',
				'tmdt_coach_step2_title' => 'Chơi cùng, luyện tryhard',
				'tmdt_coach_step2_text'  => 'Coach vào trận chơi cùng bạn, nghiêm túc và vừa chơi vừa chỉ. Không chơi vui như Partner, không chơi hộ.',
				'tmdt_coach_step3_title' => 'Bài tập và tư duy',
				'tmdt_coach_step3_text'  => 'Giao bài luyện riêng và cách nghĩ để bạn tự áp dụng.',
				'tmdt_editor_kicker'   => 'Montage · Cinematic · Meme',
				'tmdt_editor_title'    => 'Chọn Editor theo portfolio',
				'tmdt_editor_lead'     => 'Xem video mẫu và phong cách dựng của từng Editor rồi mới kết nối. Trả một khoản phí kết nối cố định để mở chat 1 giờ; giá dựng do hai bên tự thỏa thuận, web không xử lý video.',
				'tmdt_editor_step1_title' => 'Chọn Editor theo portfolio',
				'tmdt_editor_step1_text'  => 'Xem video mẫu, phong cách dựng và đánh giá, chọn người hợp với clip của bạn.',
				'tmdt_editor_step2_title' => 'Trả phí kết nối',
				'tmdt_editor_step2_text'  => 'Một khoản kim cương cố định, như nhau với mọi Editor, để mở phiên chat.',
				'tmdt_editor_step3_title' => 'Chat 1 giờ bàn yêu cầu',
				'tmdt_editor_step3_text'  => 'Gửi footage, chốt ý tưởng và giá dựng với Editor. Hai bên tự thỏa thuận, ngoài nền tảng.',
				'tmdt_connect_fee' => 15,
			// Bảng mệnh giá nạp (spec mục 4.5): mỗi dòng "số tiền VNĐ | số kim cương | bonus (có/để trống)".
			'tmdt_packages'    => "2000|7|\n20000|73|bonus\n50000|185|\n100000|375|bonus\n200000|755|\n500000|1910|bonus\n1000000|3830|\n2000000|7680|\n5000000|19220|\n8000000|30750|\n10000000|38450|\n20000000|76910|\n50000000|192300|\n100000000|384600|",
			// Phí đăng ký Provider theo dịch vụ (spec mục 13: chưa chốt số tiền, đây là số minh họa).
			'tmdt_fee_partner' => 50000,
			'tmdt_fee_coach'   => 100000,
			'tmdt_fee_editor'  => 50000,
			// Tỷ giá quy đổi kim cương → VNĐ khi Provider rút (thấp hơn tỷ giá nạp; spec mục 13: chưa chốt).
			'tmdt_payout_rate' => 230,
			// Chân trang: đoạn giới thiệu ngắn dưới logo.
			'tmdt_footer_text' => 'Nền tảng thuê Partner chơi cùng, Coach dạy và chơi cùng để luyện, Editor dựng highlight. Thanh toán bằng kim cương, nhắn tin trước khi thuê.',
			// Chân trang: dòng bản quyền (sau "© năm Tên thương hiệu.").
			'tmdt_footer_note' => 'Mọi quyền được bảo lưu. Nhãn hiệu và hình ảnh game thuộc quyền sở hữu của các nhà phát hành tương ứng.',
			// Mạng xã hội ở chân trang: để trống thì không hiện.
			'tmdt_social_discord'  => '',
			'tmdt_social_facebook' => '',
			'tmdt_social_tiktok'   => '',
			'tmdt_social_youtube'  => '',
			)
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
			'tmdt_partner_kicker' => array( __( 'Thuê Partner: dòng chữ nhỏ trên tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_partner_title'  => array( __( 'Thuê Partner: tiêu đề dải đầu trang', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_partner_lead'   => array( __( 'Thuê Partner: đoạn mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_partner_styles' => array( __( 'Thuê Partner: các ô phong cách (cách nhau bằng dấu phẩy, khớp phong cách ghi ở Provider)', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_coach_kicker'   => array( __( 'Thuê Coach: dòng chữ nhỏ trên tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_coach_title'    => array( __( 'Thuê Coach: tiêu đề dải đầu trang', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_coach_lead'     => array( __( 'Thuê Coach: đoạn mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_coach_step1_title' => array( __( 'Thuê Coach: bước 1, tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_coach_step1_text'  => array( __( 'Thuê Coach: bước 1, mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_coach_step2_title' => array( __( 'Thuê Coach: bước 2, tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_coach_step2_text'  => array( __( 'Thuê Coach: bước 2, mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_coach_step3_title' => array( __( 'Thuê Coach: bước 3, tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_coach_step3_text'  => array( __( 'Thuê Coach: bước 3, mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_editor_kicker'   => array( __( 'Dịch vụ Editor: dòng chữ nhỏ trên tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_editor_title'    => array( __( 'Dịch vụ Editor: tiêu đề dải đầu trang', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_editor_lead'     => array( __( 'Dịch vụ Editor: đoạn mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_editor_step1_title' => array( __( 'Dịch vụ Editor: bước 1, tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_editor_step1_text'  => array( __( 'Dịch vụ Editor: bước 1, mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_editor_step2_title' => array( __( 'Dịch vụ Editor: bước 2, tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_editor_step2_text'  => array( __( 'Dịch vụ Editor: bước 2, mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
			'tmdt_editor_step3_title' => array( __( 'Dịch vụ Editor: bước 3, tiêu đề', 'woodmart-child' ), 'text', 'sanitize_text_field' ),
			'tmdt_editor_step3_text'  => array( __( 'Dịch vụ Editor: bước 3, mô tả', 'woodmart-child' ), 'textarea', 'sanitize_textarea_field' ),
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

		$wp_customize->add_section(
			'tmdt_home',
			array(
				'title'       => __( 'GGStudio: nội dung trang chủ', 'woodmart-child' ),
				'description' => __( 'Chữ của 3 ô dịch vụ, Cách hoạt động, Vì sao an toàn và dải kêu gọi Provider.', 'woodmart-child' ),
				'priority'    => 21,
			)
		);

		foreach ( tmdt_home_fields() as $key => $field ) {
			$wp_customize->add_setting(
				$key,
				array(
					'default'           => $field[2],
					'sanitize_callback' => 'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field',
				)
			);

			$wp_customize->add_control(
				$key,
				array(
					'label'   => $field[0],
					'section' => 'tmdt_home',
					'type'    => $field[1],
				)
			);
		}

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
