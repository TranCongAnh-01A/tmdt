<?php
/**
 * Đăng ký làm Provider và duyệt đơn trong admin.
 *
 * - Tài khoản mới là người thuê. Muốn làm Provider phải gửi đơn ở trang "Trở thành Provider" (mỗi dịch vụ một đơn).
 * - Đơn là loại nội dung `tmdt_application` (Đơn đăng ký Provider), 3 mục duyệt: Đơn Player / Coach / Editor.
 * - Admin mở đơn, xem thông tin + ảnh KYC, bấm Duyệt hoặc Từ chối. Duyệt: tạo bài Provider (nháp).
 * - Người dùng ký hợp đồng thì bài Provider được xuất bản và tài khoản trở thành Provider.
 * - Ảnh KYC (CCCD, selfie) lưu ở wp-content/uploads/tmdt-kyc/<user_id>/, chặn truy cập trực tiếp,
 *   admin xem qua admin-post.php?action=tmdt_kyc_view (kiểm tra quyền + nonce).
 *
 * Trạng thái đơn (meta _tmdt_app_status): pending → approved → active, hoặc rejected.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

const TMDT_KYC_MAX_BYTES = 5 * MB_IN_BYTES;

/* ---------- Hằng và hàm dùng chung ---------- */

if ( ! function_exists( 'tmdt_app_services' ) ) {
	/**
	 * Slug dịch vụ được phép đăng ký.
	 *
	 * @return string[]
	 */
	function tmdt_app_services() {
		return array( 'partner', 'coach', 'editor' );
	}
}

if ( ! function_exists( 'tmdt_app_status_label' ) ) {
	/**
	 * Nhãn trạng thái đơn.
	 *
	 * @param string $status pending | approved | rejected | active.
	 * @return string
	 */
	function tmdt_app_status_label( $status ) {
		$labels = array(
			'pending'  => __( 'Chờ duyệt', 'woodmart-child' ),
			'approved' => __( 'Đã duyệt, chờ ký hợp đồng', 'woodmart-child' ),
			'rejected' => __( 'Từ chối', 'woodmart-child' ),
			'active'   => __( 'Đã ký, hồ sơ đã mở', 'woodmart-child' ),
		);
		return isset( $labels[ $status ] ) ? $labels[ $status ] : $status;
	}
}

if ( ! function_exists( 'tmdt_app_default_price' ) ) {
	/**
	 * Giá mặc định (kim cương/giờ) khi tạo hồ sơ Provider. Editor: để trống (phí kết nối do nền tảng quy định).
	 *
	 * @param string $service Dịch vụ.
	 * @return int|string
	 */
	function tmdt_app_default_price( $service ) {
		$prices = apply_filters(
			'tmdt_app_default_prices',
			array(
				'partner' => 100,
				'coach'   => 300,
				'editor'  => '',
			)
		);
		return isset( $prices[ $service ] ) ? $prices[ $service ] : '';
	}
}

if ( ! function_exists( 'tmdt_app_fee' ) ) {
	/**
	 * Phí đăng ký Provider của một dịch vụ, tính bằng kim cương (Giao diện → Tùy biến → GGStudio).
	 *
	 * @param string $service partner | coach | editor.
	 * @return int
	 */
	function tmdt_app_fee( $service ) {
		return in_array( $service, tmdt_app_services(), true ) ? max( 0, (int) tmdt_option( 'tmdt_fee_' . $service ) ) : 0;
	}
}

if ( ! function_exists( 'tmdt_app_refund_fee' ) ) {
	/**
	 * Hoàn phí đăng ký của một đơn về ví người gửi: đúng số đã trừ (meta _tmdt_app_fee), đúng một lần
	 * (sổ cái có UNIQUE (apply_refund, app:<id>)).
	 *
	 * @param int    $app_id ID đơn.
	 * @param string $note   Ghi chú trong sổ cái.
	 * @return bool Đã hoàn (hoặc đã hoàn từ trước) hay không có gì để hoàn.
	 */
	function tmdt_app_refund_fee( $app_id, $note ) {
		$app = get_post( $app_id );
		$fee = (int) get_post_meta( $app_id, '_tmdt_app_fee', true );
		if ( ! $app || 'tmdt_application' !== $app->post_type || $fee <= 0 ) {
			return true;
		}
		$res = tmdt_wallet_change( (int) $app->post_author, $fee, 'apply_refund', 'app:' . (int) $app_id, $note );
		if ( in_array( $res['status'], array( 'ok', 'duplicate' ), true ) ) {
			if ( ! get_post_meta( $app_id, '_tmdt_app_refunded', true ) ) {
				update_post_meta( $app_id, '_tmdt_app_refunded', time() );
			}
			return true;
		}
		return false;
	}
}

if ( ! function_exists( 'tmdt_app_contract_terms' ) ) {
	/**
	 * Tóm tắt điều khoản "Hợp đồng cộng tác".
	 *
	 * @param string $service Dịch vụ.
	 * @return string[]
	 */
	function tmdt_app_contract_terms( $service ) {
		$terms = array(
			__( 'Bạn cung cấp dịch vụ đúng như mô tả trên hồ sơ và tuân thủ Quy tắc cộng đồng của GGStudio.', 'woodmart-child' ),
			__( 'Thông tin và giấy tờ bạn đã gửi là của chính bạn và chính xác.', 'woodmart-child' ),
			__( 'Nền tảng giữ kim cương của người thuê và chỉ chuyển cho bạn sau khi đơn hoàn thành.', 'woodmart-child' ),
			__( 'Nền tảng thu phí dịch vụ trên mỗi đơn hoàn thành và có quyền tạm khóa hồ sơ khi vi phạm.', 'woodmart-child' ),
		);
		if ( 'editor' === $service ) {
			$terms[] = __( 'Editor không tự đặt giá: người thuê trả phí kết nối cố định cho nền tảng để chat với bạn.', 'woodmart-child' );
		}
		return apply_filters( 'tmdt_app_contract_terms', $terms, $service );
	}
}

if ( ! function_exists( 'tmdt_member_is_provider' ) ) {
	/**
	 * Người dùng đã là Provider (có hồ sơ đã xuất bản) chưa.
	 *
	 * @param int    $user_id Mặc định: người đang đăng nhập.
	 * @param string $service partner | coach | editor; trống = bất kỳ dịch vụ nào.
	 * @return bool
	 */
	function tmdt_member_is_provider( $user_id = 0, $service = '' ) {
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		if ( ! $user_id ) {
			return false;
		}
		$map = get_user_meta( $user_id, 'tmdt_provider_services', true );
		if ( ! is_array( $map ) ) {
			return false;
		}
		foreach ( $map as $key => $provider_id ) {
			if ( '' !== $service && $key !== $service ) {
				continue;
			}
			if ( 'publish' === get_post_status( (int) $provider_id ) ) {
				return true;
			}
		}
		return false;
	}
}

if ( ! function_exists( 'tmdt_provider_is_real' ) ) {
	/**
	 * Hồ sơ Provider này do người dùng thật tạo (admin duyệt đơn → _tmdt_owner = tác giả), khác 62 hồ sơ mẫu của demo.
	 * Chỉ hồ sơ "thật" mới tự sửa được và hiện dữ liệu do chính Provider nhập.
	 *
	 * @param int $post_id ID bài Provider.
	 * @return bool
	 */
	function tmdt_provider_is_real( $post_id ) {
		$post = get_post( (int) $post_id );
		if ( ! $post || 'tmdt_provider' !== $post->post_type ) {
			return false;
		}
		$owner = (int) get_post_meta( $post->ID, '_tmdt_owner', true );
		return $owner > 0 && $owner === (int) $post->post_author;
	}
}

if ( ! function_exists( 'tmdt_user_applications' ) ) {
	/**
	 * Đơn mới nhất của người dùng theo từng dịch vụ.
	 *
	 * @param int $user_id Mặc định: người đang đăng nhập.
	 * @return array service => WP_Post
	 */
	function tmdt_user_applications( $user_id = 0 ) {
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		$out     = array();
		if ( ! $user_id ) {
			return $out;
		}
		$posts = get_posts(
			array(
				'post_type'      => 'tmdt_application',
				'post_status'    => 'private',
				'author'         => $user_id,
				'posts_per_page' => 50,
				'orderby'        => 'date ID',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);
		foreach ( $posts as $post ) {
			$service = (string) get_post_meta( $post->ID, '_tmdt_app_service', true );
			if ( in_array( $service, tmdt_app_services(), true ) && ! isset( $out[ $service ] ) ) {
				$out[ $service ] = $post;
			}
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_app_status' ) ) {
	/**
	 * Trạng thái của đơn.
	 *
	 * @param int $app_id ID đơn.
	 * @return string
	 */
	function tmdt_app_status( $app_id ) {
		$status = (string) get_post_meta( $app_id, '_tmdt_app_status', true );
		return in_array( $status, array( 'pending', 'approved', 'rejected', 'active' ), true ) ? $status : 'pending';
	}
}

if ( ! function_exists( 'tmdt_app_progress' ) ) {
	/**
	 * Trạng thái 5 bước của đơn: Gửi đơn, KYC, Admin duyệt, Ký hợp đồng, Mở hồ sơ.
	 *
	 * @param int $app_id ID đơn.
	 * @return string[] 5 giá trị: done | current | bad | todo
	 */
	function tmdt_app_progress( $app_id ) {
		$status = tmdt_app_status( $app_id );
		$kyc    = get_post_meta( $app_id, '_tmdt_app_kyc', true );
		$has    = is_array( $kyc ) && ! empty( $kyc['front'] ) && ! empty( $kyc['back'] ) && ! empty( $kyc['selfie'] );
		if ( ! $has ) {
			return array( 'done', 'current', 'todo', 'todo', 'todo' );
		}
		switch ( $status ) {
			case 'rejected':
				return array( 'done', 'done', 'bad', 'todo', 'todo' );
			case 'approved':
				return array( 'done', 'done', 'done', 'current', 'todo' );
			case 'active':
				$pid = (int) get_post_meta( $app_id, '_tmdt_app_provider_id', true );
				return 'publish' === get_post_status( $pid )
					? array( 'done', 'done', 'done', 'done', 'done' )
					: array( 'done', 'done', 'done', 'done', 'current' );
			default:
				return array( 'done', 'done', 'current', 'todo', 'todo' );
		}
	}
}

/* ---------- Loại nội dung "Đơn đăng ký Provider" ---------- */

if ( ! function_exists( 'tmdt_register_application_type' ) ) {
	/**
	 * Đăng ký loại nội dung đơn đăng ký (không công khai, chỉ có trong admin).
	 */
	function tmdt_register_application_type() {
		register_post_type(
			'tmdt_application',
			array(
				'labels'              => array(
					'name'               => __( 'Đơn đăng ký Provider', 'woodmart-child' ),
					'singular_name'      => __( 'Đơn đăng ký Provider', 'woodmart-child' ),
					'menu_name'          => __( 'Đơn đăng ký Provider', 'woodmart-child' ),
					'all_items'          => __( 'Tất cả đơn', 'woodmart-child' ),
					'edit_item'          => __( 'Duyệt đơn', 'woodmart-child' ),
					'view_item'          => __( 'Xem đơn', 'woodmart-child' ),
					'search_items'       => __( 'Tìm đơn', 'woodmart-child' ),
					'not_found'          => __( 'Chưa có đơn nào.', 'woodmart-child' ),
					'not_found_in_trash' => __( 'Thùng rác trống.', 'woodmart-child' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'menu_position'       => 22,
				'menu_icon'           => 'dashicons-id-alt',
				'supports'            => array( 'title' ),
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'map_meta_cap'        => true,
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			)
		);
		register_taxonomy_for_object_type( 'tmdt_service', 'tmdt_application' );
	}
}
add_action( 'init', 'tmdt_register_application_type', 11 );

/* ---------- Admin: 3 mục duyệt, cột danh sách, lọc ---------- */

if ( ! function_exists( 'tmdt_app_pending_count' ) ) {
	/**
	 * Số đơn chờ duyệt của một dịch vụ.
	 *
	 * @param string $service Dịch vụ.
	 * @return int
	 */
	function tmdt_app_pending_count( $service ) {
		static $cache = array();
		if ( ! isset( $cache[ $service ] ) ) {
			$query = new WP_Query(
				array(
					'post_type'      => 'tmdt_application',
					'post_status'    => 'private',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
						array(
							'taxonomy' => 'tmdt_service',
							'field'    => 'slug',
							'terms'    => $service,
						),
					),
					'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						array(
							'key'   => '_tmdt_app_status',
							'value' => 'pending',
						),
					),
				)
			);
			$cache[ $service ] = (int) $query->found_posts;
		}
		return $cache[ $service ];
	}
}

add_action(
	'admin_menu',
	function () {
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			return;
		}
		$parent = 'edit.php?post_type=tmdt_application';
		foreach ( tmdt_app_services() as $service ) {
			$n     = tmdt_app_pending_count( $service );
			$label = sprintf(
				/* translators: %s: tên dịch vụ */
				__( 'Đơn %s', 'woodmart-child' ),
				tmdt_service_label( $service )
			);
			if ( $n > 0 ) {
				$label .= ' <span class="awaiting-mod">' . (int) $n . '</span>';
			}
			add_submenu_page( $parent, $label, $label, 'edit_others_posts', $parent . '&tmdt_service=' . $service );
		}
	},
	20
);

// Sáng đúng mục con khi đang xem danh sách đã lọc theo dịch vụ.
add_filter(
	'submenu_file',
	function ( $submenu_file ) {
		global $typenow;
		if ( 'tmdt_application' === $typenow && isset( $_GET['tmdt_service'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$service = sanitize_key( wp_unslash( $_GET['tmdt_service'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( in_array( $service, tmdt_app_services(), true ) ) {
				return 'edit.php?post_type=tmdt_application&tmdt_service=' . $service;
			}
		}
		return $submenu_file;
	}
);

// Lọc danh sách đơn theo dịch vụ / trạng thái (taxonomy không công khai nên cần tự thêm điều kiện).
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || 'tmdt_application' !== $query->get( 'post_type' ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['tmdt_service'] ) ) {
			$service = sanitize_key( wp_unslash( $_GET['tmdt_service'] ) );
			if ( in_array( $service, tmdt_app_services(), true ) ) {
				$query->set(
					'tax_query', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						array(
							'taxonomy' => 'tmdt_service',
							'field'    => 'slug',
							'terms'    => $service,
						),
					)
				);
			}
		}
		if ( isset( $_GET['tmdt_app_status'] ) ) {
			$status = sanitize_key( wp_unslash( $_GET['tmdt_app_status'] ) );
			if ( in_array( $status, array( 'pending', 'approved', 'rejected', 'active' ), true ) ) {
				$query->set(
					'meta_query', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						array(
							'key'   => '_tmdt_app_status',
							'value' => $status,
						),
					)
				);
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		if ( ! $query->get( 'post_status' ) ) {
			$query->set( 'post_status', 'private' );
		}
	}
);

add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( 'tmdt_application' !== $post_type ) {
			return;
		}
		$current = isset( $_GET['tmdt_app_status'] ) ? sanitize_key( wp_unslash( $_GET['tmdt_app_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<select name="tmdt_app_status"><option value="">' . esc_html__( 'Mọi trạng thái', 'woodmart-child' ) . '</option>';
		foreach ( array( 'pending', 'approved', 'rejected', 'active' ) as $status ) {
			echo '<option value="' . esc_attr( $status ) . '"' . selected( $current, $status, false ) . '>' . esc_html( tmdt_app_status_label( $status ) ) . '</option>';
		}
		echo '</select>';
	}
);

add_filter(
	'manage_tmdt_application_posts_columns',
	function () {
		return array(
			'cb'          => '<input type="checkbox">',
			'title'       => __( 'Người gửi', 'woodmart-child' ),
			'tmdt_svc'    => __( 'Dịch vụ', 'woodmart-child' ),
			'tmdt_status' => __( 'Trạng thái', 'woodmart-child' ),
			'date'        => __( 'Ngày gửi', 'woodmart-child' ),
		);
	},
	20
);

add_action(
	'manage_tmdt_application_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'tmdt_svc' === $column ) {
			echo esc_html( tmdt_service_label( (string) get_post_meta( $post_id, '_tmdt_app_service', true ) ) );
		} elseif ( 'tmdt_status' === $column ) {
			$status = tmdt_app_status( $post_id );
			echo '<strong>' . esc_html( tmdt_app_status_label( $status ) ) . '</strong>';
		}
	},
	10,
	2
);

// Bỏ chữ "Riêng tư" cạnh tên và nút Sửa nhanh (đơn chỉ để duyệt).
add_filter(
	'display_post_states',
	function ( $states, $post ) {
		if ( 'tmdt_application' === $post->post_type ) {
			unset( $states['private'] );
		}
		return $states;
	},
	10,
	2
);

add_filter(
	'post_row_actions',
	function ( $actions, $post ) {
		if ( 'tmdt_application' === $post->post_type ) {
			unset( $actions['inline hide-if-no-js'], $actions['view'] );
			if ( isset( $actions['edit'] ) ) {
				$actions['edit'] = '<a href="' . esc_url( get_edit_post_link( $post->ID ) ) . '">' . esc_html__( 'Xem / duyệt', 'woodmart-child' ) . '</a>';
			}
		}
		return $actions;
	},
	10,
	2
);

add_filter(
	'bulk_actions-edit-tmdt_application',
	function ( $actions ) {
		unset( $actions['edit'] );
		return $actions;
	}
);

/* ---------- Admin: khung "Duyệt đơn" ---------- */

add_action(
	'add_meta_boxes_tmdt_application',
	function () {
		remove_meta_box( 'submitdiv', 'tmdt_application', 'side' );
		remove_meta_box( 'tmdt_servicediv', 'tmdt_application', 'side' );
		add_meta_box( 'tmdt_app_info', __( 'Thông tin đơn', 'woodmart-child' ), 'tmdt_render_app_info_box', 'tmdt_application', 'normal', 'high' );
		add_meta_box( 'tmdt_app_review', __( 'Duyệt đơn', 'woodmart-child' ), 'tmdt_render_app_review_box', 'tmdt_application', 'normal', 'high' );
	}
);

if ( ! function_exists( 'tmdt_kyc_view_url' ) ) {
	/**
	 * Địa chỉ xem ảnh KYC cho admin (có nonce, gắn với đơn và loại ảnh).
	 *
	 * @param int    $app_id ID đơn.
	 * @param string $which  front | back | selfie.
	 * @return string
	 */
	function tmdt_kyc_view_url( $app_id, $which ) {
		return wp_nonce_url(
			add_query_arg(
				array(
					'action' => 'tmdt_kyc_view',
					'app'    => (int) $app_id,
					'f'      => $which,
				),
				admin_url( 'admin-post.php' )
			),
			'tmdt_kyc_' . (int) $app_id . '_' . $which
		);
	}
}

if ( ! function_exists( 'tmdt_render_app_info_box' ) ) {
	/**
	 * Thông tin đơn (chỉ đọc) và ảnh KYC.
	 *
	 * @param WP_Post $post Đơn.
	 */
	function tmdt_render_app_info_box( $post ) {
		$user    = get_userdata( $post->post_author );
		$service = (string) get_post_meta( $post->ID, '_tmdt_app_service', true );
		$data    = get_post_meta( $post->ID, '_tmdt_app_data', true );
		$data    = is_array( $data ) ? $data : array();
		$kyc     = get_post_meta( $post->ID, '_tmdt_app_kyc', true );
		$kyc     = is_array( $kyc ) ? $kyc : array();
		$proofs  = get_post_meta( $post->ID, '_tmdt_app_proof', true );
		$proofs  = is_array( $proofs ) ? $proofs : array();

		$rows = array(
			__( 'Người gửi', 'woodmart-child' )  => $user ? $user->display_name . ' (' . $user->user_email . ')' : __( '(tài khoản đã bị xóa)', 'woodmart-child' ),
			__( 'ID tài khoản', 'woodmart-child' ) => $user ? (string) get_user_meta( $user->ID, 'tmdt_member_id', true ) : '',
			__( 'Dịch vụ', 'woodmart-child' )    => tmdt_service_label( $service ),
			__( 'Ngày gửi', 'woodmart-child' )   => get_the_date( 'd/m/Y H:i', $post ),
			__( 'Phí đăng ký', 'woodmart-child' ) => __( 'Thanh toán sau khi tích hợp cổng thanh toán', 'woodmart-child' ),
		);
		if ( 'coach' === $service ) {
			$game = ! empty( $data['game'] ) ? get_term_by( 'slug', $data['game'], 'tmdt_game' ) : false;
			$rows[ __( 'Game', 'woodmart-child' ) ]                   = $game ? $game->name : '';
			$rows[ __( 'Rank cao nhất', 'woodmart-child' ) ]          = isset( $data['rank'] ) ? $data['rank'] : '';
			$rows[ __( 'Vị trí sở trường', 'woodmart-child' ) ]       = isset( $data['role'] ) ? $data['role'] : '';
			$rows[ __( 'Số năm chơi', 'woodmart-child' ) ]            = isset( $data['years'] ) ? $data['years'] : '';
			$rows[ __( 'Cách tìm lỗi và truyền đạt', 'woodmart-child' ) ] = isset( $data['intro'] ) ? $data['intro'] : '';
		} elseif ( 'editor' === $service ) {
			if ( ! empty( $data['portfolio'] ) ) { // Đơn gửi trước khi bỏ ô này.
				$rows[ __( 'Link video mẫu', 'woodmart-child' ) ] = $data['portfolio'];
			}
			$rows[ __( 'Phong cách', 'woodmart-child' ) ] = ! empty( $data['styles'] ) ? implode( ', ', (array) $data['styles'] ) : '';
		}

		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( $rows as $label => $value ) {
			echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>';
			if ( 'editor' === $service && __( 'Link video mẫu', 'woodmart-child' ) === $label && $value ) {
				echo '<a href="' . esc_url( $value ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $value ) . '</a>';
			} else {
				echo nl2br( esc_html( (string) $value ) );
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';

		echo '<h4>' . esc_html__( 'Ảnh KYC (chỉ admin xem được)', 'woodmart-child' ) . '</h4><p style="display:flex;flex-wrap:wrap;gap:12px;">';
		$names = array(
			'front'  => __( 'CCCD mặt trước', 'woodmart-child' ),
			'back'   => __( 'CCCD mặt sau', 'woodmart-child' ),
			'selfie' => __( 'Ảnh selfie cầm CCCD', 'woodmart-child' ),
		);
		foreach ( $names as $which => $label ) {
			if ( empty( $kyc[ $which ] ) ) {
				echo '<span>' . esc_html( $label ) . ': ' . esc_html__( '(chưa có)', 'woodmart-child' ) . '</span>';
				continue;
			}
			$url = tmdt_kyc_view_url( $post->ID, $which );
			echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" style="text-align:center"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $label ) . '" style="max-width:220px;max-height:160px;display:block;border:1px solid #c3c4c7"><span>' . esc_html( $label ) . '</span></a>';
		}
		echo '</p>';

		if ( $proofs ) {
			echo '<h4>' . esc_html__( 'Ảnh minh chứng rank (Thư viện)', 'woodmart-child' ) . '</h4><p style="display:flex;flex-wrap:wrap;gap:12px;">';
			foreach ( $proofs as $att_id ) {
				$full = wp_get_attachment_url( (int) $att_id );
				if ( $full ) {
					echo '<a href="' . esc_url( $full ) . '" target="_blank" rel="noopener noreferrer">' . wp_get_attachment_image( (int) $att_id, array( 220, 160 ) ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
			}
			echo '</p>';
		}
	}
}

if ( ! function_exists( 'tmdt_render_app_review_box' ) ) {
	/**
	 * Khung Duyệt / Từ chối.
	 *
	 * @param WP_Post $post Đơn.
	 */
	function tmdt_render_app_review_box( $post ) {
		$status = tmdt_app_status( $post->ID );
		$reason = (string) get_post_meta( $post->ID, '_tmdt_app_reason', true );
		echo '<p><strong>' . esc_html__( 'Trạng thái:', 'woodmart-child' ) . '</strong> ' . esc_html( tmdt_app_status_label( $status ) ) . '</p>';

		if ( 'pending' === $status ) {
			wp_nonce_field( 'tmdt_review_app_' . $post->ID, 'tmdt_review_nonce' );
			echo '<input type="hidden" name="post_status" value="private">';
			echo '<p><label><input type="radio" name="tmdt_decision" value="approve"> <strong>' . esc_html__( 'Duyệt', 'woodmart-child' ) . '</strong> ' . esc_html__( '(tạo hồ sơ Provider ở dạng nháp, chờ người dùng ký hợp đồng)', 'woodmart-child' ) . '</label></p>';
			echo '<p><label><input type="radio" name="tmdt_decision" value="reject"> <strong>' . esc_html__( 'Từ chối', 'woodmart-child' ) . '</strong></label></p>';
			echo '<p><label for="tmdt_reason">' . esc_html__( 'Lý do (bắt buộc khi từ chối, người dùng sẽ thấy)', 'woodmart-child' ) . '</label><br>';
			echo '<textarea id="tmdt_reason" name="tmdt_reason" rows="3" class="large-text" maxlength="500">' . esc_textarea( $reason ) . '</textarea></p>';
			echo '<p><button type="submit" class="button button-primary button-large">' . esc_html__( 'Lưu', 'woodmart-child' ) . '</button></p>';
			return;
		}

		if ( '' !== $reason ) {
			echo '<p><strong>' . esc_html__( 'Lý do / ghi chú:', 'woodmart-child' ) . '</strong> ' . esc_html( $reason ) . '</p>';
		}
		$by = (int) get_post_meta( $post->ID, '_tmdt_app_reviewed_by', true );
		$at = (int) get_post_meta( $post->ID, '_tmdt_app_reviewed_at', true );
		$u  = $by ? get_userdata( $by ) : false;
		if ( $at ) {
			echo '<p>' . esc_html(
				sprintf(
					/* translators: 1: tên admin, 2: thời gian */
					__( 'Duyệt bởi %1$s lúc %2$s.', 'woodmart-child' ),
					$u ? $u->display_name : '—',
					wp_date( 'd/m/Y H:i', $at )
				)
			) . '</p>';
		}
		$pid = (int) get_post_meta( $post->ID, '_tmdt_app_provider_id', true );
		if ( $pid && get_post( $pid ) ) {
			echo '<p><a href="' . esc_url( get_edit_post_link( $pid ) ) . '">' . esc_html__( 'Mở hồ sơ Provider', 'woodmart-child' ) . '</a> (' . esc_html( get_post_status( $pid ) ) . ')</p>';
		}
		echo '<p class="description">' . esc_html__( 'Đơn đã xử lý, không đổi được quyết định.', 'woodmart-child' ) . '</p>';
	}
}

if ( ! function_exists( 'tmdt_application_approve' ) ) {
	/**
	 * Tạo hồ sơ Provider (nháp) cho đơn được duyệt.
	 *
	 * @param int $app_id ID đơn.
	 * @return int ID bài Provider, 0 nếu lỗi.
	 */
	function tmdt_application_approve( $app_id ) {
		$app     = get_post( $app_id );
		$user    = $app ? get_userdata( $app->post_author ) : false;
		$service = (string) get_post_meta( $app_id, '_tmdt_app_service', true );
		if ( ! $user || ! in_array( $service, tmdt_app_services(), true ) ) {
			return 0;
		}
		$data  = get_post_meta( $app_id, '_tmdt_app_data', true );
		$data  = is_array( $data ) ? $data : array();
		$price = tmdt_app_default_price( $service );
		$meta  = array(
			'_tmdt_price'  => $price,
			'_tmdt_online' => '',
			'_tmdt_owner'  => (int) $user->ID, // Đánh dấu hồ sơ thật (tmdt_provider_is_real()).
		);
		$post  = array(
			'post_type'   => 'tmdt_provider',
			'post_status' => 'draft',
			'post_author' => $user->ID,
			'post_title'  => wp_slash( $user->display_name ),
		);
		if ( 'coach' === $service ) {
			$meta['_tmdt_rank'] = isset( $data['rank'] ) ? $data['rank'] : '';
			$meta['_tmdt_role'] = isset( $data['role'] ) ? $data['role'] : '';
			// Ảnh minh chứng rank trong đơn mang sang hồ sơ (Coach sửa tiếp ở "Hồ sơ Provider").
			$proofs = get_post_meta( $app_id, '_tmdt_app_proof', true );
			$proofs = is_array( $proofs ) ? array_slice( array_values( array_filter( array_map( 'absint', $proofs ) ) ), 0, 3 ) : array();
			if ( $proofs ) {
				$meta['_tmdt_proofs'] = $proofs;
			}
			if ( ! empty( $data['intro'] ) ) {
				$post['post_excerpt'] = wp_slash( $data['intro'] );
			}
		} elseif ( 'editor' === $service && ! empty( $data['styles'] ) ) {
			$meta['_tmdt_styles'] = implode( ', ', (array) $data['styles'] );
		}
		$post['meta_input'] = $meta;

		$provider_id = wp_insert_post( $post, true );
		if ( is_wp_error( $provider_id ) || ! $provider_id ) {
			return 0;
		}
		wp_set_object_terms( $provider_id, $service, 'tmdt_service' );
		if ( 'coach' === $service && ! empty( $data['game'] ) ) {
			wp_set_object_terms( $provider_id, $data['game'], 'tmdt_game' );
		}
		return (int) $provider_id;
	}
}

add_action(
	'admin_notices',
	function () {
		$key = 'tmdt_app_err_' . get_current_user_id();
		$msg = get_transient( $key );
		if ( $msg ) {
			delete_transient( $key );
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
		}
	}
);

if ( ! function_exists( 'tmdt_save_application_review' ) ) {
	/**
	 * Lưu quyết định Duyệt / Từ chối.
	 *
	 * @param int $post_id ID đơn.
	 */
	function tmdt_save_application_review( $post_id ) {
		$nonce = isset( $_POST['tmdt_review_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['tmdt_review_nonce'] ) ) : '';
		if ( ! $nonce || ! wp_verify_nonce( $nonce, 'tmdt_review_app_' . $post_id ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_others_posts' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( 'pending' !== tmdt_app_status( $post_id ) ) {
			return;
		}
		$decision = isset( $_POST['tmdt_decision'] ) ? sanitize_key( wp_unslash( $_POST['tmdt_decision'] ) ) : '';
		$reason   = isset( $_POST['tmdt_reason'] ) ? sanitize_textarea_field( wp_unslash( $_POST['tmdt_reason'] ) ) : '';
		$reason   = mb_substr( $reason, 0, 500 );
		$err      = 'tmdt_app_err_' . get_current_user_id();

		if ( 'reject' === $decision ) {
			if ( '' === $reason ) {
				set_transient( $err, __( 'Từ chối cần nhập lý do. Đơn chưa được lưu quyết định.', 'woodmart-child' ), MINUTE_IN_SECONDS );
				return;
			}
			// Hoàn phí đăng ký (kim cương) về ví trước; hoàn không được thì chưa lưu quyết định để không mất kim cương của người dùng.
			if ( ! tmdt_app_refund_fee( $post_id, __( 'Hoàn phí đăng ký Provider: đơn bị từ chối', 'woodmart-child' ) ) ) {
				set_transient( $err, __( 'Chưa hoàn được phí đăng ký về ví người dùng. Đơn chưa được lưu quyết định, hãy thử lại.', 'woodmart-child' ), MINUTE_IN_SECONDS );
				return;
			}
			update_post_meta( $post_id, '_tmdt_app_status', 'rejected' );
		} elseif ( 'approve' === $decision ) {
			$pid = tmdt_application_approve( $post_id );
			if ( ! $pid ) {
				set_transient( $err, __( 'Chưa tạo được hồ sơ Provider. Đơn chưa được duyệt.', 'woodmart-child' ), MINUTE_IN_SECONDS );
				return;
			}
			update_post_meta( $post_id, '_tmdt_app_provider_id', $pid );
			update_post_meta( $post_id, '_tmdt_app_status', 'approved' );
		} else {
			return;
		}
		update_post_meta( $post_id, '_tmdt_app_reason', $reason );
		update_post_meta( $post_id, '_tmdt_app_reviewed_by', get_current_user_id() );
		update_post_meta( $post_id, '_tmdt_app_reviewed_at', time() );
	}
}
add_action( 'save_post_tmdt_application', 'tmdt_save_application_review' );

// Admin bỏ vào thùng rác / xoá một đơn còn đang chờ duyệt: hoàn phí đăng ký để người dùng không mất kim cương.
add_action(
	'wp_trash_post',
	function ( $post_id ) {
		if ( 'tmdt_application' === get_post_type( $post_id ) && 'pending' === tmdt_app_status( $post_id ) ) {
			tmdt_app_refund_fee( $post_id, __( 'Hoàn phí đăng ký Provider: đơn bị gỡ', 'woodmart-child' ) );
		}
	}
);
add_action(
	'before_delete_post',
	function ( $post_id ) {
		if ( 'tmdt_application' === get_post_type( $post_id ) && 'pending' === tmdt_app_status( $post_id ) ) {
			tmdt_app_refund_fee( $post_id, __( 'Hoàn phí đăng ký Provider: đơn bị gỡ', 'woodmart-child' ) );
		}
	},
	5
);

/* ---------- Thư mục và ảnh KYC ---------- */

if ( ! function_exists( 'tmdt_kyc_base_dir' ) ) {
	/**
	 * Thư mục gốc chứa ảnh KYC.
	 *
	 * @return string
	 */
	function tmdt_kyc_base_dir() {
		// Host Nginx (không đọc .htaccess): đặt define( 'TMDT_KYC_DIR', '/đường/dẫn/ngoài/web-root/tmdt-kyc' ) trong wp-config.php.
		if ( defined( 'TMDT_KYC_DIR' ) && TMDT_KYC_DIR ) {
			return untrailingslashit( wp_normalize_path( TMDT_KYC_DIR ) );
		}
		$up = wp_upload_dir( null, false );
		return wp_normalize_path( trailingslashit( $up['basedir'] ) . 'tmdt-kyc' );
	}
}

if ( ! function_exists( 'tmdt_kyc_delete_files' ) ) {
	/**
	 * Xoá ảnh KYC của một đơn khi đơn bị xoá vĩnh viễn (ảnh dùng chung cho các đơn cùng lần gửi: chỉ xoá khi không đơn nào khác còn dùng).
	 *
	 * @param int $post_id ID bài sắp xoá.
	 */
	function tmdt_kyc_delete_files( $post_id ) {
		if ( 'tmdt_application' !== get_post_type( $post_id ) ) {
			return;
		}
		$kyc = get_post_meta( $post_id, '_tmdt_app_kyc', true );
		foreach ( is_array( $kyc ) ? $kyc : array() as $rel ) {
			if ( ! is_string( $rel ) || ! preg_match( '#^\d+/[a-f0-9]{32}\.(jpg|png|webp)$#', $rel ) ) {
				continue;
			}
			$others = get_posts(
				array(
					'post_type'      => 'tmdt_application',
					'post_status'    => 'any',
					'post__not_in'   => array( (int) $post_id ),
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						array(
							'key'     => '_tmdt_app_kyc',
							'value'   => $rel,
							'compare' => 'LIKE',
						),
					),
				)
			);
			if ( ! $others ) {
				wp_delete_file( tmdt_kyc_base_dir() . '/' . $rel );
			}
		}
	}
}
add_action( 'before_delete_post', 'tmdt_kyc_delete_files' );

// Xoá tài khoản: xoá cả thư mục KYC của người đó.
add_action(
	'deleted_user',
	function ( $user_id ) {
		$dir = tmdt_kyc_base_dir() . '/' . (int) $user_id;
		if ( (int) $user_id > 0 && is_dir( $dir ) ) {
			foreach ( (array) glob( $dir . '/*' ) as $file ) {
				wp_delete_file( $file );
			}
			@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
		}
	}
);

if ( ! function_exists( 'tmdt_kyc_prepare_dir' ) ) {
	/**
	 * Tạo thư mục KYC của người dùng, kèm .htaccess chặn truy cập trực tiếp và index.php trống.
	 *
	 * @param int $user_id ID người dùng.
	 * @return string|false Đường dẫn thư mục hoặc false.
	 */
	function tmdt_kyc_prepare_dir( $user_id ) {
		$base = tmdt_kyc_base_dir();
		$dir  = $base . '/' . (int) $user_id;
		if ( ! wp_mkdir_p( $dir ) ) {
			return false;
		}
		$htaccess = "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n";
		if ( ! file_exists( $base . '/.htaccess' ) ) {
			file_put_contents( $base . '/.htaccess', $htaccess ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		}
		foreach ( array( $base, $dir ) as $d ) {
			if ( ! file_exists( $d . '/index.php' ) ) {
				file_put_contents( $d . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			}
		}
		return $dir;
	}
}

if ( ! function_exists( 'tmdt_check_image_upload' ) ) {
	/**
	 * Kiểm tra một file tải lên là ảnh JPG/PNG/WEBP, tối đa 5 MB, đúng kiểu thật của file.
	 *
	 * @param array $file Phần tử của $_FILES.
	 * @return array|string [ 'ext' => ..., 'mime' => ... ] hoặc câu báo lỗi.
	 */
	function tmdt_check_image_upload( $file ) {
		if ( ! is_array( $file ) || ! isset( $file['error'], $file['tmp_name'], $file['size'], $file['name'] ) || is_array( $file['error'] ) ) {
			return __( 'Chưa chọn ảnh.', 'woodmart-child' );
		}
		if ( UPLOAD_ERR_NO_FILE === (int) $file['error'] ) {
			return __( 'Chưa chọn ảnh.', 'woodmart-child' );
		}
		if ( UPLOAD_ERR_INI_SIZE === (int) $file['error'] || UPLOAD_ERR_FORM_SIZE === (int) $file['error'] || (int) $file['size'] > TMDT_KYC_MAX_BYTES ) {
			return __( 'Ảnh quá lớn (tối đa 5 MB).', 'woodmart-child' );
		}
		if ( UPLOAD_ERR_OK !== (int) $file['error'] || ! is_uploaded_file( $file['tmp_name'] ) || (int) $file['size'] <= 0 ) {
			return __( 'Tải ảnh lên chưa thành công, hãy thử lại.', 'woodmart-child' );
		}
		$allowed = array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
		);
		$check   = wp_check_filetype_and_ext( $file['tmp_name'], sanitize_file_name( $file['name'] ), $allowed );
		$info    = getimagesize( $file['tmp_name'] );
		$map     = array(
			'image/jpeg' => 'jpg',
			'image/png'  => 'png',
			'image/webp' => 'webp',
		);
		if ( empty( $check['ext'] ) || empty( $check['type'] ) || ! $info || empty( $info['mime'] ) || ! isset( $map[ $info['mime'] ] ) || $info['mime'] !== $check['type'] ) {
			return __( 'Chỉ nhận ảnh JPG, PNG hoặc WEBP.', 'woodmart-child' );
		}
		return array(
			'ext'  => $map[ $info['mime'] ],
			'mime' => $info['mime'],
		);
	}
}

add_action(
	'admin_post_tmdt_kyc_view',
	function () {
		$app_id = isset( $_GET['app'] ) ? absint( $_GET['app'] ) : 0;
		$which  = isset( $_GET['f'] ) ? sanitize_key( wp_unslash( $_GET['f'] ) ) : '';
		$nonce  = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
		if ( ! in_array( $which, array( 'front', 'back', 'selfie' ), true ) || ! $app_id || ! wp_verify_nonce( $nonce, 'tmdt_kyc_' . $app_id . '_' . $which ) ) {
			wp_die( esc_html__( 'Liên kết không hợp lệ hoặc đã hết hạn.', 'woodmart-child' ), '', array( 'response' => 403 ) );
		}
		if ( ! current_user_can( 'edit_others_posts' ) || 'tmdt_application' !== get_post_type( $app_id ) ) {
			wp_die( esc_html__( 'Bạn không có quyền xem ảnh này.', 'woodmart-child' ), '', array( 'response' => 403 ) );
		}
		$kyc = get_post_meta( $app_id, '_tmdt_app_kyc', true );
		$rel = is_array( $kyc ) && isset( $kyc[ $which ] ) ? (string) $kyc[ $which ] : '';
		if ( ! preg_match( '#^\d+/[a-f0-9]{32}\.(jpg|png|webp)$#', $rel ) ) {
			wp_die( esc_html__( 'Không tìm thấy ảnh.', 'woodmart-child' ), '', array( 'response' => 404 ) );
		}
		$base = realpath( tmdt_kyc_base_dir() );
		$path = realpath( tmdt_kyc_base_dir() . '/' . $rel );
		if ( ! $base || ! $path || 0 !== strpos( wp_normalize_path( $path ), trailingslashit( wp_normalize_path( $base ) ) ) || ! is_file( $path ) ) {
			wp_die( esc_html__( 'Không tìm thấy ảnh.', 'woodmart-child' ), '', array( 'response' => 404 ) );
		}
		$types = array(
			'jpg'  => 'image/jpeg',
			'png'  => 'image/png',
			'webp' => 'image/webp',
		);
		$ext   = pathinfo( $path, PATHINFO_EXTENSION );
		nocache_headers();
		header( 'Content-Type: ' . $types[ $ext ] );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'X-Content-Type-Options: nosniff' );
		header( "Content-Security-Policy: default-src 'none'; img-src 'self'; sandbox" );
		header( 'Cache-Control: private, no-store' );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
		exit;
	}
);

/* ---------- Gửi đơn ---------- */

if ( ! function_exists( 'tmdt_apply_back' ) ) {
	/**
	 * Quay lại trang đăng ký Provider kèm lỗi và dữ liệu cũ (đọc bằng tmdt_auth_state()).
	 *
	 * @param array $errors Câu báo lỗi.
	 * @param array $old    Dữ liệu cũ.
	 */
	function tmdt_apply_back( $errors, $old ) {
		$token = wp_generate_password( 14, false );
		set_transient(
			'tmdt_auth_' . $token,
			array(
				'errors' => $errors,
				'old'    => $old,
			),
			5 * MINUTE_IN_SECONDS
		);
		wp_safe_redirect( add_query_arg( 'tmdt_e', $token, tmdt_url( 'apply' ) ) );
		exit;
	}
}

if ( ! function_exists( 'tmdt_app_blocked' ) ) {
	/**
	 * Dịch vụ này đang có đơn chờ duyệt / đã duyệt / đã mở (không gửi thêm được).
	 *
	 * @param WP_Post|null $app Đơn mới nhất của dịch vụ.
	 * @return bool
	 */
	function tmdt_app_blocked( $app ) {
		return $app && in_array( tmdt_app_status( $app->ID ), array( 'pending', 'approved', 'active' ), true );
	}
}

add_action(
	'admin_post_nopriv_tmdt_apply',
	function () {
		wp_safe_redirect( tmdt_login_url( tmdt_url( 'apply' ) ) );
		exit;
	}
);
add_action( 'admin_post_tmdt_apply', 'tmdt_handle_apply' );
if ( ! function_exists( 'tmdt_handle_apply' ) ) {
	/**
	 * Xử lý form "Trở thành Provider": kiểm tra, lưu ảnh, tạo đơn (mỗi dịch vụ một đơn).
	 */
	function tmdt_handle_apply() {
		tmdt_auth_check_nonce( 'tmdt_apply' );

		$user = wp_get_current_user();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- đã kiểm tra nonce phía trên.
		$services = array();
		if ( isset( $_POST['dich-vu'] ) && is_array( $_POST['dich-vu'] ) ) {
			foreach ( wp_unslash( $_POST['dich-vu'] ) as $s ) {
				$s = is_string( $s ) ? sanitize_key( $s ) : '';
				if ( in_array( $s, tmdt_app_services(), true ) && ! in_array( $s, $services, true ) ) {
					$services[] = $s;
				}
			}
		}
		$text = function ( $key, $max ) {
			$v = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
			return mb_substr( $v, 0, $max );
		};
		$intro = isset( $_POST['coach-intro'] ) && is_string( $_POST['coach-intro'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['coach-intro'] ) ), 0, 500 ) : '';
		$game  = $text( 'coach-game', 100 );
		$rank  = $text( 'coach-rank', 100 );
		$role  = $text( 'coach-role', 100 );
		$years = isset( $_POST['coach-years'] ) ? min( 30, max( 0, (int) $_POST['coach-years'] ) ) : 0;
		$picks = array();
		if ( isset( $_POST['editor-styles'] ) && is_array( $_POST['editor-styles'] ) ) {
			$known = tmdt_editor_styles();
			foreach ( wp_unslash( $_POST['editor-styles'] ) as $s ) {
				$s = is_string( $s ) ? sanitize_text_field( $s ) : '';
				if ( '' !== $s && in_array( $s, $known, true ) && ! in_array( $s, $picks, true ) ) {
					$picks[] = $s;
				}
			}
			$picks = array_slice( $picks, 0, 3 );
		}
		$agree = ! empty( $_POST['agree'] );
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		$old    = array(
			'services'    => $services,
			'coach-game'  => $game,
			'coach-rank'  => $rank,
			'coach-role'  => $role,
			'coach-years' => $years,
			'coach-intro' => $intro,
			'styles'      => $picks,
		);
		$errors = array();

		if ( ! $services ) {
			$errors['services'] = __( 'Hãy chọn ít nhất một dịch vụ.', 'woodmart-child' );
		}
		$existing = tmdt_user_applications( $user->ID );
		foreach ( $services as $s ) {
			if ( tmdt_app_blocked( isset( $existing[ $s ] ) ? $existing[ $s ] : null ) ) {
				/* translators: %s: tên dịch vụ */
				$errors[ 'dup_' . $s ] = sprintf( __( 'Bạn đã có đơn %s đang chờ duyệt hoặc đã được duyệt, không gửi thêm được.', 'woodmart-child' ), tmdt_service_label( $s ) );
			}
		}
		if ( ! $agree ) {
			$errors['agree'] = __( 'Hãy xác nhận bạn đủ 18 tuổi và đồng ý Điều khoản sử dụng.', 'woodmart-child' );
		}
		if ( in_array( 'coach', $services, true ) ) {
			if ( '' === $rank ) {
				$errors['coach-rank'] = __( 'Coach cần nhập rank cao nhất.', 'woodmart-child' );
			}
			if ( '' === $game || ! get_term_by( 'slug', $game, 'tmdt_game' ) ) {
				$errors['coach-game'] = __( 'Coach cần chọn game.', 'woodmart-child' );
			}
		}

		// KYC: đủ 3 ảnh.
		$kyc_names = array(
			'front'  => __( 'CCCD mặt trước', 'woodmart-child' ),
			'back'   => __( 'CCCD mặt sau', 'woodmart-child' ),
			'selfie' => __( 'Ảnh selfie cầm CCCD', 'woodmart-child' ),
		);
		$kyc_ok    = array();
		foreach ( $kyc_names as $which => $label ) {
			$res = tmdt_check_image_upload( isset( $_FILES[ 'kyc-' . $which ] ) ? $_FILES[ 'kyc-' . $which ] : null ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( is_string( $res ) ) {
				$errors[ 'kyc-' . $which ] = $label . ': ' . $res;
			} else {
				$kyc_ok[ $which ] = $res;
			}
		}

		// Ảnh minh chứng rank của Coach (công khai, tối đa 6 ảnh, không bắt buộc).
		$proof_files = array();
		if ( in_array( 'coach', $services, true ) && isset( $_FILES['coach-proof'] ) && is_array( $_FILES['coach-proof']['name'] ) ) {
			$proof = $_FILES['coach-proof']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$count = min( count( $proof['name'] ), 6 );
			for ( $i = 0; $i < $count; $i++ ) {
				if ( isset( $proof['error'][ $i ] ) && UPLOAD_ERR_NO_FILE === (int) $proof['error'][ $i ] ) {
					continue;
				}
				$file = array(
					'name'     => $proof['name'][ $i ],
					'type'     => $proof['type'][ $i ],
					'tmp_name' => $proof['tmp_name'][ $i ],
					'error'    => $proof['error'][ $i ],
					'size'     => $proof['size'][ $i ],
				);
				$res  = tmdt_check_image_upload( $file );
				if ( is_string( $res ) ) {
					$errors[ 'proof' . $i ] = __( 'Ảnh minh chứng rank', 'woodmart-child' ) . ': ' . $res;
				} else {
					$proof_files[] = $file;
				}
			}
		}

		// Phí đăng ký tính ở máy chủ (kim cương). Kiểm tra sớm để không lưu ảnh khi thiếu kim cương;
		// lần trừ thật bên dưới mới là lần kiểm tra chính thức (nguyên tử, không thể âm).
		$total_fee = 0;
		foreach ( $services as $s ) {
			$total_fee += tmdt_app_fee( $s );
		}
		if ( $services && ! isset( $errors['services'] ) && tmdt_wallet_balance( $user->ID ) < $total_fee ) {
			/* translators: 1: phí cần, 2: số dư */
			$errors['funds'] = sprintf( __( 'Không đủ kim cương: phí đăng ký %1$s, ví của bạn có %2$s. Hãy nạp thêm kim cương rồi gửi lại.', 'woodmart-child' ), number_format_i18n( $total_fee ), number_format_i18n( tmdt_wallet_balance( $user->ID ) ) );
		}

		if ( $errors ) {
			tmdt_apply_back( $errors, $old );
		}

		// Lưu ảnh KYC một lần, dùng chung cho các đơn của lần gửi này.
		$dir = tmdt_kyc_prepare_dir( $user->ID );
		if ( ! $dir ) {
			tmdt_apply_back( array( 'form' => __( 'Chưa lưu được ảnh. Hãy thử lại sau.', 'woodmart-child' ) ), $old );
		}
		$kyc_saved = array();
		foreach ( $kyc_ok as $which => $res ) {
			$name = bin2hex( random_bytes( 16 ) ) . '.' . $res['ext'];
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( ! move_uploaded_file( $_FILES[ 'kyc-' . $which ]['tmp_name'], $dir . '/' . $name ) ) {
				foreach ( $kyc_saved as $rel ) {
					wp_delete_file( tmdt_kyc_base_dir() . '/' . $rel );
				}
				tmdt_apply_back( array( 'form' => __( 'Chưa lưu được ảnh. Hãy thử lại sau.', 'woodmart-child' ) ), $old );
			}
			$kyc_saved[ $which ] = $user->ID . '/' . $name;
		}

		// Tạo đơn.
		$created = array();
		foreach ( $services as $s ) {
			$data = array();
			if ( 'coach' === $s ) {
				$data = array(
					'game'  => $game,
					'rank'  => $rank,
					'role'  => $role,
					'years' => $years,
					'intro' => $intro,
				);
			} elseif ( 'editor' === $s ) {
				$data = array(
					'styles' => $picks,
				);
			}
			$app_id = wp_insert_post(
				array(
					'post_type'   => 'tmdt_application',
					'post_status' => 'private',
					'post_author' => $user->ID,
					'post_title'  => wp_slash( $user->display_name . ' — ' . tmdt_service_label( $s ) ),
					'meta_input'  => array(
						'_tmdt_app_status'  => 'pending',
						'_tmdt_app_service' => $s,
						'_tmdt_app_data'    => $data,
						'_tmdt_app_kyc'     => $kyc_saved,
					),
				),
				true
			);
			if ( is_wp_error( $app_id ) || ! $app_id ) {
				continue;
			}

			// Trừ phí đăng ký ngay sau khi có ID đơn (mỗi dịch vụ một dòng sổ cái, ref app:<id>).
			$fee = tmdt_app_fee( $s );
			if ( $fee > 0 ) {
				/* translators: %s: tên dịch vụ */
				$res = tmdt_wallet_change( $user->ID, -$fee, 'apply_fee', 'app:' . (int) $app_id, sprintf( __( 'Phí đăng ký %s', 'woodmart-child' ), tmdt_service_label( $s ) ) );
				if ( 'ok' !== $res['status'] ) {
					// Không trừ được (hết kim cương giữa chừng hoặc lỗi): gỡ đơn này và cả các đơn đã tạo ở lần gửi này, hoàn phí đã trừ.
					$created[ $s ] = (int) $app_id;
					foreach ( $created as $done_id ) {
						tmdt_app_refund_fee( $done_id, __( 'Hoàn phí đăng ký Provider: gửi đơn không thành công', 'woodmart-child' ) );
						wp_delete_post( $done_id, true );
					}
					foreach ( $kyc_saved as $rel ) {
						wp_delete_file( tmdt_kyc_base_dir() . '/' . $rel );
					}
					$msg = 'insufficient' === $res['status']
						? __( 'Không đủ kim cương để trả phí đăng ký. Hãy nạp thêm rồi gửi lại.', 'woodmart-child' )
						: __( 'Chưa gửi được đơn. Hãy thử lại sau.', 'woodmart-child' );
					tmdt_apply_back( array( 'form' => $msg ), $old );
				}
				update_post_meta( $app_id, '_tmdt_app_fee', $fee );
			}

			wp_set_object_terms( $app_id, $s, 'tmdt_service' );
			$created[ $s ] = (int) $app_id;
		}

		// Ảnh minh chứng rank vào Thư viện (công khai), gắn vào đơn Coach.
		if ( isset( $created['coach'] ) && $proof_files ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$ids = array();
			foreach ( $proof_files as $file ) {
				$att = media_handle_sideload( $file, $created['coach'], null, array( 'test_form' => false ) );
				if ( ! is_wp_error( $att ) ) {
					$ids[] = (int) $att;
				}
			}
			update_post_meta( $created['coach'], '_tmdt_app_proof', $ids );
		}

		if ( ! $created ) {
			foreach ( $kyc_saved as $rel ) {
				wp_delete_file( tmdt_kyc_base_dir() . '/' . $rel );
			}
			tmdt_apply_back( array( 'form' => __( 'Chưa gửi được đơn. Hãy thử lại sau.', 'woodmart-child' ) ), $old );
		}

		wp_safe_redirect( add_query_arg( 'tmdt_sent', count( $created ), tmdt_url( 'apply' ) ) );
		exit;
	}
}

/* ---------- Ký hợp đồng ---------- */

add_action(
	'admin_post_nopriv_tmdt_sign',
	function () {
		wp_safe_redirect( tmdt_login_url( tmdt_url( 'apply' ) ) );
		exit;
	}
);
add_action( 'admin_post_tmdt_sign', 'tmdt_handle_sign' );
if ( ! function_exists( 'tmdt_handle_sign' ) ) {
	/**
	 * Người dùng ký hợp đồng: đơn đã duyệt → active, hồ sơ Provider được xuất bản.
	 */
	function tmdt_handle_sign() {
		$app_id = isset( $_POST['app_id'] ) ? absint( $_POST['app_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- kiểm tra ngay dưới.
		tmdt_auth_check_nonce( 'tmdt_sign_' . $app_id );

		$user = wp_get_current_user();
		$app  = $app_id ? get_post( $app_id ) : null;
		// Chỉ đúng chủ đơn.
		if ( ! $app || 'tmdt_application' !== $app->post_type || (int) $app->post_author !== (int) $user->ID ) {
			wp_die( esc_html__( 'Bạn không có quyền ký đơn này.', 'woodmart-child' ), '', array( 'response' => 403 ) );
		}
		if ( 'approved' !== tmdt_app_status( $app_id ) ) {
			tmdt_apply_back( array( 'form' => __( 'Đơn này chưa ở bước ký hợp đồng.', 'woodmart-child' ) ), array() );
		}
		if ( empty( $_POST['agree'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			tmdt_apply_back( array( 'form' => __( 'Hãy tích "Tôi đồng ý" với hợp đồng để ký.', 'woodmart-child' ) ), array() );
		}

		$service = (string) get_post_meta( $app_id, '_tmdt_app_service', true );
		$pid     = (int) get_post_meta( $app_id, '_tmdt_app_provider_id', true );
		$prov    = $pid ? get_post( $pid ) : null;
		// Chỉ xuất bản đúng bài nháp admin tạo khi duyệt. Admin đã xoá / bỏ vào thùng rác / đổi tác giả = thu hồi, không tự tạo lại.
		if ( ! $prov || 'tmdt_provider' !== $prov->post_type || (int) $prov->post_author !== (int) $user->ID || ! in_array( $prov->post_status, array( 'draft', 'pending' ), true ) ) {
			tmdt_apply_back( array( 'form' => __( 'Hồ sơ Provider của đơn này chưa sẵn sàng. Hãy liên hệ admin.', 'woodmart-child' ) ), array() );
		}
		wp_update_post(
			array(
				'ID'          => $pid,
				'post_status' => 'publish',
			)
		);

		update_post_meta( $app_id, '_tmdt_app_status', 'active' );
		update_post_meta( $app_id, '_tmdt_app_signed_at', time() );
		$map             = get_user_meta( $user->ID, 'tmdt_provider_services', true );
		$map             = is_array( $map ) ? $map : array();
		$map[ $service ] = $pid;
		update_user_meta( $user->ID, 'tmdt_provider_services', $map );

		wp_safe_redirect( add_query_arg( 'tmdt_signed', $service, tmdt_url( 'apply' ) ) );
		exit;
	}
}
