<?php
/**
 * Loại nội dung "Provider" (Partner / Coach / Editor) và hai phân loại "Dịch vụ", "Game".
 *
 * Trong admin: mục Provider ở thanh bên. Tên = tiêu đề, mô tả ngắn = ô Tóm tắt,
 * ảnh = Ảnh đại diện (chọn từ Thư viện), các số liệu = khung "Thông tin Provider".
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_register_content_types' ) ) {
	/**
	 * Đăng ký post type và taxonomy.
	 */
	function tmdt_register_content_types() {
		register_post_type(
			'tmdt_provider',
			array(
				'labels'        => array(
					'name'                  => __( 'Provider', 'woodmart-child' ),
					'singular_name'         => __( 'Provider', 'woodmart-child' ),
					'add_new'               => __( 'Thêm mới', 'woodmart-child' ),
					'add_new_item'          => __( 'Thêm Provider', 'woodmart-child' ),
					'edit_item'             => __( 'Sửa Provider', 'woodmart-child' ),
					'new_item'              => __( 'Provider mới', 'woodmart-child' ),
					'view_item'             => __( 'Xem hồ sơ', 'woodmart-child' ),
					'search_items'          => __( 'Tìm Provider', 'woodmart-child' ),
					'not_found'             => __( 'Chưa có Provider nào.', 'woodmart-child' ),
					'all_items'             => __( 'Tất cả Provider', 'woodmart-child' ),
					'featured_image'        => __( 'Ảnh của Provider', 'woodmart-child' ),
					'set_featured_image'    => __( 'Chọn ảnh', 'woodmart-child' ),
					'remove_featured_image' => __( 'Bỏ ảnh', 'woodmart-child' ),
				),
				'public'        => true,
				'has_archive'   => false,
				'menu_position' => 21,
				'menu_icon'     => 'dashicons-groups',
				'supports'      => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
				'rewrite'       => array( 'slug' => 'provider' ),
				'show_in_rest'  => false,
			)
		);

		register_taxonomy(
			'tmdt_service',
			'tmdt_provider',
			array(
				'labels'            => array(
					'name'          => __( 'Dịch vụ', 'woodmart-child' ),
					'singular_name' => __( 'Dịch vụ', 'woodmart-child' ),
					'add_new_item'  => __( 'Thêm dịch vụ', 'woodmart-child' ),
					'edit_item'     => __( 'Sửa dịch vụ', 'woodmart-child' ),
					'search_items'  => __( 'Tìm dịch vụ', 'woodmart-child' ),
				),
				'public'            => false,
				'show_ui'           => true,
				'hierarchical'      => true,
				'show_admin_column' => true,
			)
		);

		register_taxonomy(
			'tmdt_game',
			'tmdt_provider',
			array(
				'labels'            => array(
					'name'          => __( 'Game', 'woodmart-child' ),
					'singular_name' => __( 'Game', 'woodmart-child' ),
					'add_new_item'  => __( 'Thêm game', 'woodmart-child' ),
					'edit_item'     => __( 'Sửa game', 'woodmart-child' ),
					'search_items'  => __( 'Tìm game', 'woodmart-child' ),
				),
				'public'            => false,
				'show_ui'           => true,
				'hierarchical'      => true,
				'show_admin_column' => true,
			)
		);
	}
}
add_action( 'init', 'tmdt_register_content_types' );

if ( ! function_exists( 'tmdt_provider_fields' ) ) {
	/**
	 * Các trường trong khung "Thông tin Provider".
	 *
	 * @return array key => [ nhãn, kiểu, ghi chú ]
	 */
	function tmdt_provider_fields() {
		return array(
			'rank'     => array( __( 'Rank', 'woodmart-child' ), 'text', __( 'Ví dụ: Kim Cương II, Immortal 1', 'woodmart-child' ) ),
			'role'     => array( __( 'Vị trí / vai trò', 'woodmart-child' ), 'text', __( 'Ví dụ: Hỗ trợ, Duelist', 'woodmart-child' ) ),
			'price'    => array( __( 'Giá (kim cương/giờ)', 'woodmart-child' ), 'number', __( 'Editor để trống: phí kết nối do nền tảng quy định.', 'woodmart-child' ) ),
			'rating'   => array( __( 'Điểm đánh giá (1–5)', 'woodmart-child' ), 'decimal', '' ),
			'reviews'  => array( __( 'Số lượt đánh giá', 'woodmart-child' ), 'number', '' ),
			'styles'   => array( __( 'Phong cách (Partner: tính cách chơi; Editor: kiểu dựng)', 'woodmart-child' ), 'text', __( 'Cách nhau bằng dấu phẩy. Partner: Vui vẻ, Kéo rank, Tâm sự, Chỉ chơi. Editor: Montage, Cinematic', 'woodmart-child' ) ),
			'works'    => array( __( 'Số video mẫu (Editor)', 'woodmart-child' ), 'number', '' ),
			'online'   => array( __( 'Đang online', 'woodmart-child' ), 'checkbox', '' ),
			'verified' => array( __( 'Đã thẩm định rank (Coach)', 'woodmart-child' ), 'checkbox', '' ),
		);
	}
}

/**
 * Khung nhập "Thông tin Provider".
 */
add_action(
	'add_meta_boxes_tmdt_provider',
	function () {
		add_meta_box( 'tmdt_provider_info', __( 'Thông tin Provider', 'woodmart-child' ), 'tmdt_render_provider_box', 'tmdt_provider', 'normal', 'high' );
	}
);

if ( ! function_exists( 'tmdt_render_provider_box' ) ) {
	/**
	 * In khung nhập.
	 *
	 * @param WP_Post $post Provider đang sửa.
	 */
	function tmdt_render_provider_box( $post ) {
		wp_nonce_field( 'tmdt_save_provider', 'tmdt_provider_nonce' );

		echo '<table class="form-table" role="presentation"><tbody>';

		foreach ( tmdt_provider_fields() as $key => $field ) {
			list( $label, $type, $hint ) = $field;

			$id    = 'tmdt_' . $key;
			$value = get_post_meta( $post->ID, '_tmdt_' . $key, true );

			echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';

			if ( 'checkbox' === $type ) {
				echo '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="1" ' . checked( '1', $value, false ) . '>';
			} elseif ( 'text' === $type ) {
				echo '<input type="text" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $value ) . '">';
			} else {
				$step = 'decimal' === $type ? '0.1' : '1';
				$max  = 'decimal' === $type ? ' max="5"' : '';
				echo '<input type="number" class="small-text" min="0"' . $max . ' step="' . esc_attr( $step ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $value ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $max là chuỗi cố định.
			}

			if ( $hint ) {
				echo '<p class="description">' . esc_html( $hint ) . '</p>';
			}

			echo '</td></tr>';
		}

		echo '</tbody></table>';
		echo '<p class="description">' . esc_html__( 'Tên hiển thị nhập ở ô tiêu đề. Mô tả ngắn nhập ở ô Tóm tắt. Ảnh chọn ở khung "Ảnh của Provider".', 'woodmart-child' ) . '</p>';
	}
}

if ( ! function_exists( 'tmdt_save_provider' ) ) {
	/**
	 * Lưu các trường khi bấm Cập nhật.
	 *
	 * @param int $post_id ID Provider.
	 */
	function tmdt_save_provider( $post_id ) {
		if ( ! isset( $_POST['tmdt_provider_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tmdt_provider_nonce'] ) ), 'tmdt_save_provider' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( tmdt_provider_fields() as $key => $field ) {
			$name = 'tmdt_' . $key;
			$raw  = isset( $_POST[ $name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $name ] ) ) : '';

			if ( 'checkbox' === $field[1] ) {
				$value = '1' === $raw ? '1' : '';
			} elseif ( 'number' === $field[1] ) {
				$value = '' === $raw ? '' : absint( $raw );
			} elseif ( 'decimal' === $field[1] ) {
				$value = '' === $raw ? '' : min( 5, max( 0, round( (float) str_replace( ',', '.', $raw ), 1 ) ) );
			} else {
				$value = $raw;
			}

			update_post_meta( $post_id, '_tmdt_' . $key, $value );
		}
	}
}
add_action( 'save_post_tmdt_provider', 'tmdt_save_provider' );

/**
 * Chữ gợi ý ở ô tiêu đề khi thêm Provider.
 */
add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		return 'tmdt_provider' === $post->post_type ? __( 'Tên hoặc biệt danh của Provider', 'woodmart-child' ) : $text;
	},
	10,
	2
);

/**
 * Thêm cột Giá và Online vào danh sách Provider trong admin.
 */
add_filter(
	'manage_tmdt_provider_posts_columns',
	function ( $columns ) {
		$columns['tmdt_price']  = __( 'Giá (kim cương/giờ)', 'woodmart-child' );
		$columns['tmdt_online'] = __( 'Online', 'woodmart-child' );
		return $columns;
	}
);

add_action(
	'manage_tmdt_provider_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'tmdt_price' === $column ) {
			$price = get_post_meta( $post_id, '_tmdt_price', true );
			echo '' === $price ? '—' : esc_html( number_format_i18n( (int) $price ) );
		} elseif ( 'tmdt_online' === $column ) {
			echo get_post_meta( $post_id, '_tmdt_online', true ) ? esc_html__( 'Có', 'woodmart-child' ) : '—';
		}
	},
	10,
	2
);
