<?php
/**
 * Provider tự sửa hồ sơ công khai sau khi đã ký hợp đồng (trang "Hồ sơ Provider", slug ho-so-provider).
 *
 * - Chỉ sửa được bài `tmdt_provider` do chính người đó làm chủ (meta _tmdt_owner = post_author, xem tmdt_provider_is_real())
 *   và đang xuất bản. 62 hồ sơ mẫu không có _tmdt_owner nên không bao giờ bị chạm tới.
 * - Mỗi dịch vụ đang `active` một tab; mỗi lần gửi form lưu một tab (admin-post.php, action tmdt_provider_profile_save).
 * - File tải lên vào Thư viện (media_handle_sideload, post_parent = bài Provider) sau khi kiểm tra quyền sở hữu, kiểu file thật
 *   và dung lượng. Không cấp quyền upload_files cho vai trò nào.
 * - Meta: _tmdt_proofs (ID ảnh minh chứng rank, Coach), _tmdt_work_ids (ID sản phẩm theo thứ tự, Editor).
 *   Không dùng _tmdt_works vì đó là ô "Số video mẫu" (số) của khung Provider trong admin, lưu lại sẽ ghi đè.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

const TMDT_PP_GALLERY_MAX = 4;
const TMDT_PP_PROOF_MAX   = 3;
const TMDT_PP_WORKS_MAX   = 12;
const TMDT_PP_VIDEO_BYTES = 50 * MB_IN_BYTES;

/* ---------- Dữ liệu ---------- */

if ( ! function_exists( 'tmdt_profile_player_styles' ) ) {
	/**
	 * Phong cách chơi Player được chọn (cùng 4 nhãn đang dùng ở các Player mẫu).
	 *
	 * @return string[]
	 */
	function tmdt_profile_player_styles() {
		return apply_filters( 'tmdt_profile_player_styles', array( 'Vui vẻ', 'Kéo rank', 'Tâm sự', 'Chỉ chơi' ) );
	}
}

if ( ! function_exists( 'tmdt_profile_posts' ) ) {
	/**
	 * Hồ sơ Provider mà người dùng được sửa: mỗi dịch vụ đã ký hợp đồng một bài, đang xuất bản, đúng chủ.
	 *
	 * @param int $user_id Mặc định: người đang đăng nhập.
	 * @return array service => WP_Post
	 */
	function tmdt_profile_posts( $user_id = 0 ) {
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		$map     = $user_id ? get_user_meta( $user_id, 'tmdt_provider_services', true ) : array();
		$out     = array();
		if ( ! is_array( $map ) ) {
			return $out;
		}
		foreach ( tmdt_app_services() as $service ) {
			if ( empty( $map[ $service ] ) ) {
				continue;
			}
			$post = get_post( (int) $map[ $service ] );
			if ( ! $post || 'publish' !== $post->post_status || (int) $post->post_author !== $user_id || ! tmdt_provider_is_real( $post->ID ) ) {
				continue;
			}
			if ( ! has_term( $service, 'tmdt_service', $post ) ) {
				continue;
			}
			$out[ $service ] = $post;
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_profile_games' ) ) {
	/**
	 * Game chọn được: chỉ game thật (thuật ngữ không có con), không có nhóm cha "Game PC" / "Game Mobile".
	 *
	 * @return array slug => tên
	 */
	function tmdt_profile_games() {
		$terms = get_terms(
			array(
				'taxonomy'   => 'tmdt_game',
				'hide_empty' => false,
				'childless'  => true,
				'orderby'    => 'term_id',
			)
		);
		$out   = array();
		foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
			$out[ $term->slug ] = $term->name;
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_profile_day_names' ) ) {
	/**
	 * Ngày trong tuần: 1 = Thứ 2 … 7 = Chủ nhật.
	 *
	 * @return array số => [ tên đầy đủ, tên ngắn ]
	 */
	function tmdt_profile_day_names() {
		return array(
			1 => array( __( 'Thứ 2', 'woodmart-child' ), 'T2' ),
			2 => array( __( 'Thứ 3', 'woodmart-child' ), 'T3' ),
			3 => array( __( 'Thứ 4', 'woodmart-child' ), 'T4' ),
			4 => array( __( 'Thứ 5', 'woodmart-child' ), 'T5' ),
			5 => array( __( 'Thứ 6', 'woodmart-child' ), 'T6' ),
			6 => array( __( 'Thứ 7', 'woodmart-child' ), 'T7' ),
			7 => array( __( 'Chủ nhật', 'woodmart-child' ), 'CN' ),
		);
	}
}

if ( ! function_exists( 'tmdt_profile_days' ) ) {
	/**
	 * Các ngày đã lưu của hồ sơ (meta _tmdt_days "1,2,3") thành mảng số hợp lệ, tăng dần.
	 *
	 * @param int $post_id ID bài Provider.
	 * @return int[]
	 */
	function tmdt_profile_days( $post_id ) {
		$days = array();
		foreach ( explode( ',', (string) get_post_meta( $post_id, '_tmdt_days', true ) ) as $d ) {
			$d = (int) $d;
			if ( $d >= 1 && $d <= 7 ) {
				$days[ $d ] = $d;
			}
		}
		ksort( $days );
		return array_values( $days );
	}
}

if ( ! function_exists( 'tmdt_profile_days_label' ) ) {
	/**
	 * Chữ gọn cho chu kỳ nhận: dãy liên tục từ 3 ngày thành "Thứ 2 đến Thứ 6", ngày lẻ thì liệt kê.
	 *
	 * @param int[] $days Ngày (1–7, tăng dần).
	 * @return string Trống nếu chưa chọn ngày nào.
	 */
	function tmdt_profile_days_label( $days ) {
		$names = tmdt_profile_day_names();
		$parts = array();
		$i     = 0;
		$n     = count( $days );
		while ( $i < $n ) {
			$j = $i;
			while ( $j + 1 < $n && $days[ $j + 1 ] === $days[ $j ] + 1 ) {
				++$j;
			}
			if ( $j - $i >= 2 ) {
				/* translators: 1: ngày đầu, 2: ngày cuối */
				$parts[] = sprintf( __( '%1$s đến %2$s', 'woodmart-child' ), $names[ $days[ $i ] ][0], $names[ $days[ $j ] ][0] );
			} else {
				for ( $k = $i; $k <= $j; $k++ ) {
					$parts[] = $names[ $days[ $k ] ][0];
				}
			}
			$i = $j + 1;
		}
		return implode( ', ', $parts );
	}
}

if ( ! function_exists( 'tmdt_profile_hours_label' ) ) {
	/**
	 * Chữ cho thời gian nhận "19:00 - 02:00" (qua đêm cũng được). Trống nếu chưa nhập đủ 2 giờ.
	 *
	 * @param int $post_id ID bài Provider.
	 * @return string
	 */
	function tmdt_profile_hours_label( $post_id ) {
		$from = (string) get_post_meta( $post_id, '_tmdt_time_from', true );
		$to   = (string) get_post_meta( $post_id, '_tmdt_time_to', true );
		return ( '' !== $from && '' !== $to ) ? $from . ' - ' . $to : '';
	}
}

if ( ! function_exists( 'tmdt_profile_ids' ) ) {
	/**
	 * Danh sách ID file lưu trong meta của hồ sơ (chỉ giữ file còn tồn tại).
	 *
	 * @param int    $post_id ID bài Provider.
	 * @param string $key     _tmdt_proofs | _tmdt_work_ids.
	 * @return int[]
	 */
	function tmdt_profile_ids( $post_id, $key ) {
		$ids = get_post_meta( $post_id, $key, true );
		$out = array();
		foreach ( is_array( $ids ) ? $ids : array() as $id ) {
			$id = (int) $id;
			if ( $id > 0 && 'attachment' === get_post_type( $id ) && ! in_array( $id, $out, true ) ) {
				$out[] = $id;
			}
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_profile_gallery_ids' ) ) {
	/**
	 * Ảnh hồ sơ thêm (ngoài ảnh đại diện): ảnh đính kèm bài, trừ ảnh minh chứng và sản phẩm.
	 *
	 * @param int $post_id ID bài Provider.
	 * @return int[]
	 */
	function tmdt_profile_gallery_ids( $post_id ) {
		$skip = array_merge( tmdt_profile_ids( $post_id, '_tmdt_proofs' ), tmdt_profile_ids( $post_id, '_tmdt_work_ids' ), array( (int) get_post_thumbnail_id( $post_id ) ) );
		$all  = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_mime_type' => 'image',
				'post_status'    => 'inherit',
				'post_parent'    => (int) $post_id,
				'posts_per_page' => 60,
				'fields'         => 'ids',
				'orderby'        => 'menu_order ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);
		return array_values( array_diff( array_map( 'intval', $all ), $skip ) );
	}
}

/* ---------- Kiểm tra và lưu file ---------- */

if ( ! function_exists( 'tmdt_profile_files' ) ) {
	/**
	 * File tải lên của một ô nhiều file (name="x[]"), bỏ ô trống.
	 *
	 * @param string $key Tên ô.
	 * @return array[] Phần tử kiểu $_FILES.
	 */
	function tmdt_profile_files( $key ) {
		$out = array();
		if ( empty( $_FILES[ $key ] ) || ! is_array( $_FILES[ $key ] ) || ! isset( $_FILES[ $key ]['name'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce đã kiểm tra ở handler.
			return $out;
		}
		$f = $_FILES[ $key ]; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( ! is_array( $f['name'] ) ) {
			return UPLOAD_ERR_NO_FILE === (int) $f['error'] ? $out : array( $f );
		}
		$count = min( count( $f['name'] ), 30 );
		for ( $i = 0; $i < $count; $i++ ) {
			if ( isset( $f['error'][ $i ] ) && UPLOAD_ERR_NO_FILE === (int) $f['error'][ $i ] ) {
				continue;
			}
			$out[] = array(
				'name'     => $f['name'][ $i ],
				'type'     => $f['type'][ $i ],
				'tmp_name' => $f['tmp_name'][ $i ],
				'error'    => $f['error'][ $i ],
				'size'     => $f['size'][ $i ],
			);
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_profile_check_video' ) ) {
	/**
	 * Kiểm tra file là video MP4/WEBM đúng kiểu thật, tối đa 50 MB.
	 *
	 * @param array $file Phần tử kiểu $_FILES.
	 * @return array|string [ 'mime' => ... ] hoặc câu báo lỗi.
	 */
	function tmdt_profile_check_video( $file ) {
		if ( ! is_array( $file ) || ! isset( $file['error'], $file['tmp_name'], $file['size'], $file['name'] ) || is_array( $file['error'] ) ) {
			return __( 'Chưa chọn video.', 'woodmart-child' );
		}
		if ( UPLOAD_ERR_INI_SIZE === (int) $file['error'] || UPLOAD_ERR_FORM_SIZE === (int) $file['error'] || (int) $file['size'] > TMDT_PP_VIDEO_BYTES ) {
			return __( 'Video quá lớn (tối đa 50 MB).', 'woodmart-child' );
		}
		if ( UPLOAD_ERR_OK !== (int) $file['error'] || ! is_uploaded_file( $file['tmp_name'] ) || (int) $file['size'] <= 0 ) {
			return __( 'Tải video lên chưa thành công, hãy thử lại.', 'woodmart-child' );
		}
		$allowed = array(
			'mp4'  => 'video/mp4',
			'webm' => 'video/webm',
		);
		$check   = wp_check_filetype_and_ext( $file['tmp_name'], sanitize_file_name( $file['name'] ), $allowed );
		if ( empty( $check['ext'] ) || empty( $check['type'] ) || ! isset( $allowed[ $check['ext'] ] ) ) {
			return __( 'Chỉ nhận video MP4 hoặc WEBM.', 'woodmart-child' );
		}
		// Đọc vài byte đầu: MP4 có "ftyp" ở byte 4, WEBM bắt đầu bằng 1A 45 DF A3. Chặn file khác đổi đuôi.
		$head = '';
		$fh   = fopen( $file['tmp_name'], 'rb' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
		if ( $fh ) {
			$head = (string) fread( $fh, 12 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread
			fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		}
		$is_mp4  = 'mp4' === $check['ext'] && 'ftyp' === substr( $head, 4, 4 );
		$is_webm = 'webm' === $check['ext'] && "\x1A\x45\xDF\xA3" === substr( $head, 0, 4 );
		if ( ! $is_mp4 && ! $is_webm ) {
			return __( 'Chỉ nhận video MP4 hoặc WEBM.', 'woodmart-child' );
		}
		return array( 'mime' => $allowed[ $check['ext'] ] );
	}
}

if ( ! function_exists( 'tmdt_profile_check_file' ) ) {
	/**
	 * Kiểm tra một file tải lên.
	 *
	 * @param array  $file Phần tử kiểu $_FILES.
	 * @param string $kind image | work (ảnh hoặc video).
	 * @return string|true Câu báo lỗi hoặc true.
	 */
	function tmdt_profile_check_file( $file, $kind ) {
		$label = is_array( $file ) && isset( $file['name'] ) && is_string( $file['name'] ) ? sanitize_file_name( $file['name'] ) : '';
		$pre   = $label ? $label . ': ' : '';
		$img   = tmdt_check_image_upload( $file );
		if ( is_array( $img ) ) {
			return true;
		}
		if ( 'work' !== $kind ) {
			return $pre . $img;
		}
		$vid = tmdt_profile_check_video( $file );
		if ( is_array( $vid ) ) {
			return true;
		}
		$ext = strtolower( pathinfo( $label, PATHINFO_EXTENSION ) );
		if ( in_array( $ext, array( 'mp4', 'webm' ), true ) ) {
			return $pre . $vid;
		}
		if ( in_array( $ext, array( 'jpg', 'jpeg', 'png', 'webp' ), true ) ) {
			return $pre . $img;
		}
		return $pre . __( 'Chỉ nhận video MP4/WEBM (tối đa 50 MB) hoặc ảnh JPG/PNG/WEBP (tối đa 5 MB).', 'woodmart-child' );
	}
}

if ( ! function_exists( 'tmdt_profile_sideload' ) ) {
	/**
	 * Như media_handle_sideload() nhưng chỉ nhận đúng các đuôi cho phép, rồi ghi meta loại file.
	 *
	 * @param array  $file    Phần tử kiểu $_FILES.
	 * @param int    $post_id ID bài Provider.
	 * @param int    $user_id Chủ hồ sơ.
	 * @param string $kind    avatar | photo | proof | work.
	 * @return int|WP_Error
	 */
	function tmdt_profile_sideload( $file, $post_id, $user_id, $kind ) {
		$mimes = array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
		);
		if ( 'work' === $kind ) {
			$mimes['mp4']  = 'video/mp4';
			$mimes['webm'] = 'video/webm';
		}
		$limit = function () use ( $mimes ) {
			return $mimes;
		};
		// Giới hạn kiểu file chỉ trong lần tải này.
		add_filter( 'upload_mimes', $limit, 99 );
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$att = media_handle_sideload( $file, (int) $post_id, null, array( 'post_author' => (int) $user_id ) );
		remove_filter( 'upload_mimes', $limit, 99 );
		if ( is_wp_error( $att ) ) {
			return $att;
		}
		update_post_meta( $att, '_tmdt_pp_kind', $kind );
		return (int) $att;
	}
}

/* ---------- Gửi form ---------- */

if ( ! function_exists( 'tmdt_profile_back' ) ) {
	/**
	 * Quay lại trang Hồ sơ Provider (đúng tab) kèm lỗi và dữ liệu cũ (đọc bằng tmdt_auth_state()).
	 *
	 * @param string $service Tab.
	 * @param array  $errors  Câu báo lỗi.
	 * @param array  $old     Dữ liệu cũ.
	 */
	function tmdt_profile_back( $service, $errors, $old ) {
		$token = wp_generate_password( 14, false );
		set_transient(
			'tmdt_auth_' . $token,
			array(
				'errors' => $errors,
				'old'    => $old,
			),
			5 * MINUTE_IN_SECONDS
		);
		wp_safe_redirect(
			add_query_arg(
				array(
					'tab'   => $service,
					'tmdt_e' => $token,
				),
				tmdt_url( 'provider_profile' )
			)
		);
		exit;
	}
}

add_action(
	'admin_post_nopriv_tmdt_provider_profile_save',
	function () {
		wp_safe_redirect( tmdt_login_url( tmdt_url( 'provider_profile' ) ) );
		exit;
	}
);
add_action( 'admin_post_tmdt_provider_profile_save', 'tmdt_handle_profile_save' );

if ( ! function_exists( 'tmdt_handle_profile_save' ) ) {
	/**
	 * Lưu một tab hồ sơ Provider.
	 */
	function tmdt_handle_profile_save() {
		tmdt_auth_check_nonce( 'tmdt_pprofile' );

		$user = wp_get_current_user();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- đã kiểm tra nonce phía trên.
		$service = isset( $_POST['service'] ) && is_string( $_POST['service'] ) ? sanitize_key( wp_unslash( $_POST['service'] ) ) : '';
		$posted  = isset( $_POST['pid'] ) ? absint( $_POST['pid'] ) : 0;
		$posts   = tmdt_profile_posts( $user->ID );
		// Chỉ sửa đúng bài của chính mình, đúng dịch vụ.
		if ( ! in_array( $service, tmdt_app_services(), true ) || empty( $posts[ $service ] ) || ( $posted && $posted !== (int) $posts[ $service ]->ID ) ) {
			wp_die( esc_html__( 'Bạn không có quyền sửa hồ sơ này.', 'woodmart-child' ), '', array( 'response' => 403 ) );
		}
		$post = $posts[ $service ];
		$pid  = (int) $post->ID;

		$text = function ( $key, $max ) {
			$v = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
			return mb_substr( $v, 0, $max );
		};
		$ids  = function ( $key ) {
			$out = array();
			if ( isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ) {
				foreach ( wp_unslash( $_POST[ $key ] ) as $v ) {
					if ( is_scalar( $v ) && absint( $v ) ) {
						$out[] = absint( $v );
					}
				}
			}
			return array_values( array_unique( $out ) );
		};
		$name   = $text( 'name', 200 );
		$bio    = isset( $_POST['bio'] ) && is_string( $_POST['bio'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bio'] ) ) : '';
		$online = ! empty( $_POST['online'] );
		$price  = isset( $_POST['price'] ) && is_scalar( $_POST['price'] ) ? trim( (string) wp_unslash( $_POST['price'] ) ) : '';
		$rank   = $text( 'rank', 100 );
		$role   = $text( 'role', 100 );
		$games  = array();
		$valid_games = tmdt_profile_games();
		$days   = array();
		if ( isset( $_POST['days'] ) && is_array( $_POST['days'] ) ) {
			foreach ( wp_unslash( $_POST['days'] ) as $d ) {
				if ( is_scalar( $d ) && preg_match( '/^[1-7]$/', (string) $d ) ) {
					$days[ (int) $d ] = (int) $d;
				}
			}
			ksort( $days );
			$days = array_values( $days );
		}
		$t_from = $text( 'time_from', 5 );
		$t_to   = $text( 'time_to', 5 );
		if ( isset( $_POST['games'] ) && is_array( $_POST['games'] ) ) {
			foreach ( wp_unslash( $_POST['games'] ) as $g ) {
				$g = is_string( $g ) ? sanitize_title( $g ) : '';
				if ( '' !== $g && ! in_array( $g, $games, true ) && isset( $valid_games[ $g ] ) ) {
					$games[] = $g;
				}
			}
		}
		$styles = array();
		if ( isset( $_POST['styles'] ) && is_array( $_POST['styles'] ) && 'coach' !== $service ) {
			$known = 'editor' === $service ? tmdt_editor_styles() : tmdt_profile_player_styles();
			foreach ( wp_unslash( $_POST['styles'] ) as $s ) {
				$s = is_string( $s ) ? sanitize_text_field( $s ) : '';
				if ( '' !== $s && in_array( $s, $known, true ) && ! in_array( $s, $styles, true ) ) {
					$styles[] = $s;
				}
			}
		}
		$rm_photo = $ids( 'remove_photo' );
		$rm_proof = $ids( 'remove_proof' );
		$rm_work  = $ids( 'remove_work' );
		$order    = $ids( 'work_order' );
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		$old    = array(
			'service' => $service,
			'name'    => $name,
			'bio'     => $bio,
			'online'  => $online ? 1 : 0,
			'price'   => $price,
			'rank'    => $rank,
			'role'    => $role,
			'games'   => $games,
			'days'    => $days,
			'time_from' => $t_from,
			'time_to' => $t_to,
			'styles'  => $styles,
		);
		$errors = array();

		$name_len = mb_strlen( $name );
		if ( $name_len < 2 || $name_len > 40 ) {
			$errors['name'] = __( 'Tên hiển thị cần từ 2 đến 40 ký tự.', 'woodmart-child' );
		}
		if ( mb_strlen( $bio ) > 300 ) {
			$errors['bio'] = __( 'Giới thiệu tối đa 300 ký tự.', 'woodmart-child' );
		}
		$time_re = '/^([01]\d|2[0-3]):[0-5]\d$/';
		if ( ( '' !== $t_from && ! preg_match( $time_re, $t_from ) ) || ( '' !== $t_to && ! preg_match( $time_re, $t_to ) ) ) {
			$errors['time'] = __( 'Giờ nhận khách cần đúng dạng HH:MM, ví dụ 19:00.', 'woodmart-child' );
		} elseif ( ( '' === $t_from ) !== ( '' === $t_to ) ) {
			$errors['time'] = __( 'Hãy nhập cả giờ bắt đầu và giờ kết thúc.', 'woodmart-child' );
		} elseif ( '' !== $t_from && $t_from === $t_to ) {
			$errors['time'] = __( 'Giờ bắt đầu và giờ kết thúc không được trùng nhau.', 'woodmart-child' );
		}
		if ( count( $games ) > 5 ) {
			$errors['games'] = __( 'Chọn tối đa 5 game.', 'woodmart-child' );
		}
		if ( 'coach' === $service && ! $games ) {
			$errors['games'] = __( 'Coach cần chọn ít nhất một game.', 'woodmart-child' );
		}
		$price_val = '';
		if ( in_array( $service, array( 'partner', 'coach' ), true ) ) {
			if ( ! preg_match( '/^\d{1,5}$/', $price ) || (int) $price < 10 || (int) $price > 10000 ) {
				$errors['price'] = __( 'Giá cần là số nguyên từ 10 đến 10.000 kim cương/giờ.', 'woodmart-child' );
			} else {
				$price_val = (int) $price;
			}
		}
		if ( 'coach' === $service && '' === $rank ) {
			$errors['rank'] = __( 'Coach cần nhập rank.', 'woodmart-child' );
		}
		if ( 'editor' === $service && count( $styles ) > 3 ) {
			$errors['styles'] = __( 'Chọn tối đa 3 phong cách.', 'woodmart-child' );
		}

		// Danh sách hiện có; chỉ xoá những ID thật sự nằm trong hồ sơ này.
		$cur_gallery = tmdt_profile_gallery_ids( $pid );
		$cur_proofs  = tmdt_profile_ids( $pid, '_tmdt_proofs' );
		$cur_works   = tmdt_profile_ids( $pid, '_tmdt_work_ids' );
		$rm_photo    = array_values( array_intersect( $rm_photo, $cur_gallery ) );
		$rm_proof    = 'coach' === $service ? array_values( array_intersect( $rm_proof, $cur_proofs ) ) : array();
		$rm_work     = 'editor' === $service ? array_values( array_intersect( $rm_work, $cur_works ) ) : array();

		// File mới: kiểm tra kiểu thật, dung lượng và số lượng trước khi lưu bất cứ thứ gì.
		$avatar = tmdt_profile_files( 'avatar' );
		$photos = tmdt_profile_files( 'photos' );
		$proofs = 'coach' === $service ? tmdt_profile_files( 'proofs' ) : array();
		$works  = 'editor' === $service ? tmdt_profile_files( 'works' ) : array();
		foreach ( array_slice( $avatar, 0, 1 ) as $f ) {
			$r = tmdt_profile_check_file( $f, 'image' );
			if ( true !== $r ) {
				$errors['avatar'] = __( 'Ảnh đại diện', 'woodmart-child' ) . ' - ' . $r;
			}
		}
		if ( count( $avatar ) > 1 ) {
			$errors['avatar'] = __( 'Chỉ chọn một ảnh đại diện.', 'woodmart-child' );
		}
		$limits = array(
			array( $photos, 'image', 'photos', count( $cur_gallery ) - count( $rm_photo ), TMDT_PP_GALLERY_MAX, __( 'Ảnh hồ sơ', 'woodmart-child' ) ),
			array( $proofs, 'image', 'proofs', count( $cur_proofs ) - count( $rm_proof ), TMDT_PP_PROOF_MAX, __( 'Minh chứng rank', 'woodmart-child' ) ),
			array( $works, 'work', 'works', count( $cur_works ) - count( $rm_work ), TMDT_PP_WORKS_MAX, __( 'Sản phẩm đã làm', 'woodmart-child' ) ),
		);
		foreach ( $limits as $lim ) {
			list( $files, $kind, $key, $have, $max, $label ) = $lim;
			if ( ! $files ) {
				continue;
			}
			if ( $have + count( $files ) > $max ) {
				/* translators: 1: tên phần, 2: số tối đa */
				$errors[ $key ] = sprintf( __( '%1$s: tối đa %2$d, hãy xoá bớt hoặc chọn ít file hơn.', 'woodmart-child' ), $label, $max );
				continue;
			}
			foreach ( $files as $i => $f ) {
				$r = tmdt_profile_check_file( $f, $kind );
				if ( true !== $r ) {
					$errors[ $key . $i ] = $label . ' - ' . $r;
				}
			}
		}

		if ( $errors ) {
			tmdt_profile_back( $service, $errors, $old );
		}

		// Tải file lên. Lỗi giữa chừng: xoá file vừa tải, giữ nguyên hồ sơ.
		$new     = array(
			'avatar' => array(),
			'photo'  => array(),
			'proof'  => array(),
			'work'   => array(),
		);
		$failed  = false;
		$queue   = array();
		foreach ( array_slice( $avatar, 0, 1 ) as $f ) {
			$queue[] = array( $f, 'avatar' );
		}
		foreach ( $photos as $f ) {
			$queue[] = array( $f, 'photo' );
		}
		foreach ( $proofs as $f ) {
			$queue[] = array( $f, 'proof' );
		}
		foreach ( $works as $f ) {
			$queue[] = array( $f, 'work' );
		}
		foreach ( $queue as $item ) {
			$att = tmdt_profile_sideload( $item[0], $pid, $user->ID, $item[1] );
			if ( is_wp_error( $att ) ) {
				$failed = true;
				break;
			}
			$new[ $item[1] ][] = $att;
		}
		if ( $failed ) {
			foreach ( $new as $list ) {
				foreach ( $list as $att ) {
					wp_delete_attachment( $att, true );
				}
			}
			tmdt_profile_back( $service, array( 'form' => __( 'Chưa tải được file lên. Hãy thử lại sau.', 'woodmart-child' ) ), $old );
		}

		// Lưu chữ.
		wp_update_post(
			array(
				'ID'           => $pid,
				'post_title'   => wp_slash( $name ),
				'post_excerpt' => wp_slash( $bio ),
			)
		);
		wp_set_object_terms( $pid, $games, 'tmdt_game' );
		update_post_meta( $pid, '_tmdt_online', $online ? '1' : '' );
		update_post_meta( $pid, '_tmdt_days', implode( ',', $days ) );
		update_post_meta( $pid, '_tmdt_time_from', $t_from );
		update_post_meta( $pid, '_tmdt_time_to', $t_to );
		if ( 'partner' === $service || 'coach' === $service ) {
			update_post_meta( $pid, '_tmdt_price', $price_val );
		}
		if ( 'coach' === $service ) {
			update_post_meta( $pid, '_tmdt_rank', $rank );
			update_post_meta( $pid, '_tmdt_role', $role );
		} else {
			update_post_meta( $pid, '_tmdt_styles', implode( ', ', $styles ) );
		}

		// Xoá ảnh bỏ đi: file do chính người dùng tải thì xoá hẳn, file của người khác chỉ gỡ khỏi hồ sơ.
		$drop = function ( $att_id ) use ( $user ) {
			$att = get_post( $att_id );
			if ( $att && 'attachment' === $att->post_type && (int) $att->post_author === (int) $user->ID ) {
				wp_delete_attachment( $att_id, true );
			} elseif ( $att && 'attachment' === $att->post_type ) {
				wp_update_post(
					array(
						'ID'          => $att_id,
						'post_parent' => 0,
					)
				);
			}
		};
		foreach ( $rm_photo as $att_id ) {
			$drop( $att_id );
		}

		// Ảnh đại diện.
		if ( $new['avatar'] ) {
			$old_thumb = (int) get_post_thumbnail_id( $pid );
			set_post_thumbnail( $pid, $new['avatar'][0] );
			if ( $old_thumb && $old_thumb !== $new['avatar'][0] && 'avatar' === get_post_meta( $old_thumb, '_tmdt_pp_kind', true ) && (int) get_post_field( 'post_author', $old_thumb ) === (int) $user->ID && (int) get_post_field( 'post_parent', $old_thumb ) === $pid ) {
				wp_delete_attachment( $old_thumb, true );
			}
		}

		// Minh chứng rank (Coach).
		if ( 'coach' === $service ) {
			foreach ( $rm_proof as $att_id ) {
				$drop( $att_id );
			}
			update_post_meta( $pid, '_tmdt_proofs', array_values( array_merge( array_diff( $cur_proofs, $rm_proof ), $new['proof'] ) ) );
		}

		// Sản phẩm đã làm (Editor): bỏ file xoá, sắp theo thứ tự gửi lên, file mới nối vào cuối.
		if ( 'editor' === $service ) {
			foreach ( $rm_work as $att_id ) {
				$drop( $att_id );
			}
			$keep   = array_values( array_diff( $cur_works, $rm_work ) );
			$sorted = array_values( array_intersect( $order, $keep ) );
			$sorted = array_merge( $sorted, array_diff( $keep, $sorted ), $new['work'] );
			update_post_meta( $pid, '_tmdt_work_ids', array_slice( $sorted, 0, TMDT_PP_WORKS_MAX ) );
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'tab'        => $service,
					'tmdt_saved' => 1,
				),
				tmdt_url( 'provider_profile' )
			)
		);
		exit;
	}
}
