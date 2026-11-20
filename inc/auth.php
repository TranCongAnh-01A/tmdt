<?php
/**
 * Đăng nhập, đăng ký thật bằng tài khoản người dùng của WordPress.
 *
 * - Form (template-parts/auth.php) gửi tới admin-post.php: action tmdt_login / tmdt_register, có nonce.
 * - Chống dò mật khẩu: sai 5 lần / 15 phút (theo IP + tài khoản) thì khóa 15 phút (transient).
 * - Khách vào trang tài khoản bị chuyển tới trang Đăng nhập (kèm redirect_to).
 * - Người dùng thường (subscriber) không vào wp-admin, không thấy thanh admin.
 * - tmdt_current_member(): dữ liệu người đang xem (header, ví, tài khoản).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

const TMDT_AUTH_MAX_FAILS = 5;
const TMDT_AUTH_WINDOW    = 15 * MINUTE_IN_SECONDS;

if ( ! defined( 'TMDT_REGISTER_LIMIT' ) ) {
	define( 'TMDT_REGISTER_LIMIT', 0 ); // Số tài khoản tối đa mỗi IP trong 1 giờ; 0 = không giới hạn (đồ án demo, người dùng chọn 20/11/2026).
}

if ( ! function_exists( 'tmdt_current_url' ) ) {
	/**
	 * Địa chỉ trang đang xem (nội bộ).
	 *
	 * @return string
	 */
	function tmdt_current_url() {
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		return esc_url_raw( home_url( $uri ) );
	}
}

if ( ! function_exists( 'tmdt_login_url' ) ) {
	/**
	 * Địa chỉ trang Đăng nhập; đăng nhập xong quay lại $back (mặc định: trang đang xem).
	 *
	 * @param string $back Địa chỉ nội bộ.
	 * @param string $screen login | register.
	 * @return string
	 */
	function tmdt_login_url( $back = '', $screen = 'login' ) {
		$back = '' !== $back ? $back : tmdt_current_url();
		$back = wp_validate_redirect( $back, '' );
		$url  = tmdt_url( 'register' === $screen ? 'register' : 'login' );
		return $back ? add_query_arg( 'redirect_to', $back, $url ) : $url;
	}
}

if ( ! function_exists( 'tmdt_member_initials' ) ) {
	/**
	 * Chữ cái đầu (tối đa 2) của tên hiển thị.
	 *
	 * @param string $name Tên.
	 * @return string
	 */
	function tmdt_member_initials( $name ) {
		$words = preg_split( '/\s+/u', trim( (string) $name ), -1, PREG_SPLIT_NO_EMPTY );
		if ( ! $words ) {
			return '?';
		}
		$out = mb_substr( $words[0], 0, 1 );
		if ( count( $words ) > 1 ) {
			$out .= mb_substr( end( $words ), 0, 1 );
		}
		return mb_strtoupper( $out );
	}
}

if ( ! function_exists( 'tmdt_new_member_id' ) ) {
	/**
	 * Số ID 7 chữ số chưa ai dùng.
	 *
	 * @return string
	 */
	function tmdt_new_member_id() {
		for ( $i = 0; $i < 20; $i++ ) {
			$id    = (string) wp_rand( 1000000, 9999999 );
			$found = get_users(
				array(
					'meta_key'   => 'tmdt_member_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value' => $id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'fields'     => 'ID',
					'number'     => 1,
				)
			);
			if ( ! $found ) {
				return $id;
			}
		}
		return (string) wp_rand( 10000000, 99999999 );
	}
}

if ( ! function_exists( 'tmdt_current_member' ) ) {
	/**
	 * Người đang xem, cùng dạng với tmdt_demo_user(): id, name, initials, balance (khách: tên trống, số dư 0).
	 *
	 * @return array
	 */
	function tmdt_current_member() {
		$user = wp_get_current_user();
		if ( ! $user->exists() ) {
			return array(
				'id'       => '',
				'name'     => '',
				'initials' => '',
				'balance'  => 0,
			);
		}
		$id = (string) get_user_meta( $user->ID, 'tmdt_member_id', true );
		if ( '' === $id ) {
			$id = tmdt_new_member_id();
			update_user_meta( $user->ID, 'tmdt_member_id', $id );
		}
		return array(
			'id'       => $id,
			'name'     => $user->display_name,
			'initials' => tmdt_member_initials( $user->display_name ),
			'balance'  => tmdt_wallet_balance( $user->ID ),
		);
	}
}

/* ---------- Khách / chặn wp-admin / thanh admin ---------- */

add_action(
	'template_redirect',
	function () {
		if ( is_user_logged_in() ) {
			if ( is_page_template( array( 'page-templates/template-login.php', 'page-templates/template-register.php' ) ) ) {
				$to = isset( $_GET['redirect_to'] ) ? wp_validate_redirect( wp_unslash( $_GET['redirect_to'] ), home_url( '/' ) ) : home_url( '/' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				wp_safe_redirect( $to );
				exit;
			}
			// Kênh Provider chỉ dành cho người đã có hồ sơ Provider được mở; người khác về trang đăng ký.
			if ( is_page_template( array( 'page-templates/template-provider-dashboard.php', 'page-templates/template-provider-profile.php' ) ) && function_exists( 'tmdt_member_is_provider' ) && ! tmdt_member_is_provider() ) {
				wp_safe_redirect( tmdt_url( 'apply' ) );
				exit;
			}
			return;
		}

		// Trang chỉ dành cho người đã đăng nhập.
		$private = array(
			'page-templates/template-chat.php',
			'page-templates/template-following.php',
			'page-templates/template-orders.php',
			'page-templates/template-profile-edit.php',
			'page-templates/template-provider-apply.php',
			'page-templates/template-provider-dashboard.php',
			'page-templates/template-provider-profile.php',
			'page-templates/template-topup.php',
			'page-templates/template-wallet.php',
			'page-templates/template-wallet-history.php',
		);
		if ( is_page_template( $private ) ) {
			wp_safe_redirect( tmdt_login_url() );
			exit;
		}
	}
);

add_action(
	'admin_init',
	function () {
		if ( ! is_user_logged_in() || current_user_can( 'edit_posts' ) || wp_doing_ajax() ) {
			return;
		}
		$script = isset( $_SERVER['SCRIPT_NAME'] ) ? basename( wp_unslash( $_SERVER['SCRIPT_NAME'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( in_array( $script, array( 'admin-post.php', 'admin-ajax.php' ), true ) ) {
			return;
		}
		wp_safe_redirect( tmdt_url( 'profile' ) );
		exit;
	}
);

add_filter(
	'show_admin_bar',
	function ( $show ) {
		return current_user_can( 'edit_posts' ) ? $show : false;
	}
);

/* ---------- Lỗi và dữ liệu cũ của form ---------- */

if ( ! function_exists( 'tmdt_auth_state' ) ) {
	/**
	 * Lỗi máy chủ và dữ liệu cũ (không gồm mật khẩu) của lần gửi form gần nhất.
	 *
	 * @return array { errors: [ ô => câu báo lỗi ], old: [ ô => giá trị ] }
	 */
	function tmdt_auth_state() {
		static $state = null;
		if ( null !== $state ) {
			return $state;
		}
		$state = array(
			'errors' => array(),
			'old'    => array(),
		);
		$token = isset( $_GET['tmdt_e'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['tmdt_e'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( '' !== $token ) {
			$saved = get_transient( 'tmdt_auth_' . $token );
			if ( is_array( $saved ) ) {
				$state = array_merge( $state, $saved );
				delete_transient( 'tmdt_auth_' . $token );
			}
		}
		return $state;
	}
}

if ( ! function_exists( 'tmdt_auth_back' ) ) {
	/**
	 * Quay lại form kèm lỗi (lưu 5 phút trong transient).
	 *
	 * @param string $screen   login | register.
	 * @param array  $errors   ô => câu lỗi.
	 * @param array  $old      ô => giá trị cũ.
	 * @param string $redirect redirect_to đã kiểm tra.
	 */
	function tmdt_auth_back( $screen, $errors, $old, $redirect ) {
		$token = wp_generate_password( 14, false );
		set_transient(
			'tmdt_auth_' . $token,
			array(
				'errors' => $errors,
				'old'    => $old,
			),
			5 * MINUTE_IN_SECONDS
		);
		$url = tmdt_url( 'register' === $screen ? 'register' : 'login' );
		if ( $redirect ) {
			$url = add_query_arg( 'redirect_to', $redirect, $url );
		}
		wp_safe_redirect( add_query_arg( 'tmdt_e', $token, $url ) );
		exit;
	}
}

if ( ! function_exists( 'tmdt_auth_redirect_target' ) ) {
	/**
	 * redirect_to từ form: chỉ nhận địa chỉ nội bộ, không quay lại trang đăng nhập/đăng ký.
	 *
	 * @return string
	 */
	function tmdt_auth_redirect_target() {
		$raw = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$to  = $raw ? wp_validate_redirect( $raw, '' ) : '';
		if ( $to ) {
			$path = untrailingslashit( (string) wp_parse_url( $to, PHP_URL_PATH ) );
			foreach ( array( 'login', 'register' ) as $screen ) {
				if ( untrailingslashit( (string) wp_parse_url( tmdt_url( $screen ), PHP_URL_PATH ) ) === $path ) {
					return '';
				}
			}
		}
		return $to;
	}
}

if ( ! function_exists( 'tmdt_auth_check_nonce' ) ) {
	/**
	 * Dừng nếu nonce sai hoặc thiếu.
	 *
	 * @param string $action Tên nonce.
	 */
	function tmdt_auth_check_nonce( $action ) {
		$nonce = isset( $_POST['tmdt_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['tmdt_nonce'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! $nonce || ! wp_verify_nonce( $nonce, $action ) ) {
			wp_die( esc_html__( 'Phiên làm việc đã hết hạn. Hãy quay lại, tải lại trang rồi thử lại.', 'woodmart-child' ), '', array( 'response' => 403, 'back_link' => true ) );
		}
	}
}

/* ---------- Đăng nhập ---------- */

if ( ! function_exists( 'tmdt_login_key' ) ) {
	/**
	 * Khóa đếm lần sai: IP + tài khoản. Email và tên đăng nhập của cùng một người dùng chung một bộ đếm.
	 *
	 * @param string $login Email hoặc tên đăng nhập người dùng gõ.
	 * @return string
	 */
	function tmdt_login_key( $login ) {
		$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$user = is_email( $login ) ? get_user_by( 'email', $login ) : get_user_by( 'login', $login );
		$who  = $user ? 'u' . $user->ID : strtolower( $login );
		return 'tmdt_lk_' . md5( $ip . '|' . $who );
	}
}

/*
 * Khóa áp dụng cho MỌI đường đăng nhập (form của theme, wp-login.php, XML-RPC, REST),
 * không chỉ form tmdt_login — nếu không, kẻ dò mật khẩu chỉ cần gửi thẳng tới wp-login.php.
 */
add_filter(
	'authenticate',
	function ( $user, $username ) {
		if ( '' === (string) $username ) {
			return $user;
		}
		$lock = get_transient( tmdt_login_key( $username ) );
		if ( is_array( $lock ) && ! empty( $lock['until'] ) && $lock['until'] > time() ) {
			return new WP_Error( 'tmdt_locked', tmdt_lock_message( $lock['until'] ) );
		}
		return $user;
	},
	99,
	2
);

add_action(
	'wp_login_failed',
	function ( $username, $error = null ) {
		if ( is_wp_error( $error ) && 'tmdt_locked' === $error->get_error_code() ) {
			return; // Đang khóa: không kéo dài thêm.
		}
		$key  = tmdt_login_key( (string) $username );
		$lock = get_transient( $key );
		$n    = ( is_array( $lock ) && isset( $lock['n'] ) ? (int) $lock['n'] : 0 ) + 1;
		$data = array( 'n' => $n );
		if ( $n >= TMDT_AUTH_MAX_FAILS ) {
			$data['until'] = time() + TMDT_AUTH_WINDOW;
		}
		set_transient( $key, $data, TMDT_AUTH_WINDOW );
	},
	10,
	2
);

add_action(
	'wp_login',
	function ( $user_login ) {
		delete_transient( tmdt_login_key( (string) $user_login ) );
	}
);

add_action( 'admin_post_nopriv_tmdt_login', 'tmdt_handle_login' );
add_action( 'admin_post_tmdt_login', 'tmdt_handle_login' );
if ( ! function_exists( 'tmdt_handle_login' ) ) {
	/**
	 * Xử lý form Đăng nhập.
	 */
	function tmdt_handle_login() {
		tmdt_auth_check_nonce( 'tmdt_login' );

		$redirect = tmdt_auth_redirect_target();
		$login    = isset( $_POST['log'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['log'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$pass     = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- mật khẩu giữ nguyên.
		$old      = array( 'log' => $login );

		if ( '' === $login || '' === $pass ) {
			tmdt_auth_back(
				'login',
				array(
					'log' => '' === $login ? __( 'Nhập email hoặc tên đăng nhập.', 'woodmart-child' ) : '',
					'pwd' => '' === $pass ? __( 'Nhập mật khẩu.', 'woodmart-child' ) : '',
				),
				$old,
				$redirect
			);
		}

		// Đếm lần sai và khóa nằm ở filter authenticate / wp_login_failed phía trên.
		$user = wp_signon(
			array(
				'user_login'    => $login,
				'user_password' => $pass,
				'remember'      => ! empty( $_POST['remember'] ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
			),
			is_ssl()
		);

		if ( is_wp_error( $user ) ) {
			$lock = get_transient( tmdt_login_key( $login ) );
			$msg  = ( is_array( $lock ) && ! empty( $lock['until'] ) && $lock['until'] > time() )
				? tmdt_lock_message( $lock['until'] )
				: __( 'Email/tên đăng nhập hoặc mật khẩu không đúng.', 'woodmart-child' );
			tmdt_auth_back( 'login', array( 'form' => $msg ), $old, $redirect );
		}

		wp_safe_redirect( $redirect ? $redirect : home_url( '/' ) );
		exit;
	}
}

if ( ! function_exists( 'tmdt_lock_message' ) ) {
	/**
	 * Câu báo bị khóa, nêu số phút phải chờ.
	 *
	 * @param int $until Thời điểm mở khóa (timestamp).
	 * @return string
	 */
	function tmdt_lock_message( $until ) {
		$min = max( 1, (int) ceil( ( $until - time() ) / MINUTE_IN_SECONDS ) );
		/* translators: %d: số phút */
		return sprintf( __( 'Bạn đã nhập sai quá nhiều lần. Hãy thử lại sau %d phút.', 'woodmart-child' ), $min );
	}
}

/* ---------- Đăng ký ---------- */

add_action( 'admin_post_nopriv_tmdt_register', 'tmdt_handle_register' );
add_action( 'admin_post_tmdt_register', 'tmdt_handle_register' );
if ( ! function_exists( 'tmdt_handle_register' ) ) {
	/**
	 * Xử lý form Đăng ký: kiểm tra lại toàn bộ ở máy chủ, tạo user (subscriber), tự đăng nhập.
	 */
	function tmdt_handle_register() {
		tmdt_auth_check_nonce( 'tmdt_register' );

		$redirect = tmdt_auth_redirect_target();

		// Admin tắt "Bất kỳ ai cũng có thể đăng ký" (Cài đặt → Tổng quan) thì không nhận đăng ký mới.
		if ( ! get_option( 'users_can_register' ) ) {
			tmdt_auth_back( 'register', array( 'form' => __( 'Đăng ký tài khoản mới đang tạm đóng.', 'woodmart-child' ) ), array(), $redirect );
		}

		// Chống tạo tài khoản rác: tối đa TMDT_REGISTER_LIMIT tài khoản mỗi IP trong 1 giờ.
		$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$reg_key  = 'tmdt_reg_' . md5( $ip );
		$reg_seen = (int) get_transient( $reg_key );
		if ( TMDT_REGISTER_LIMIT > 0 && $reg_seen >= TMDT_REGISTER_LIMIT ) {
			tmdt_auth_back( 'register', array( 'form' => __( 'Bạn đã tạo quá nhiều tài khoản. Hãy thử lại sau 1 giờ.', 'woodmart-child' ) ), array(), $redirect );
		}
		$nick     = isset( $_POST['nick'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['nick'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$email    = isset( $_POST['email'] ) ? trim( sanitize_email( wp_unslash( $_POST['email'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$pass     = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$birth    = isset( $_POST['birth'] ) ? sanitize_text_field( wp_unslash( $_POST['birth'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$old      = array(
			'nick'  => $nick,
			'email' => $email,
			'birth' => $birth,
		);
		$errors   = array();

		$len = mb_strlen( $nick );
		if ( '' === $nick ) {
			$errors['nick'] = __( 'Nhập biệt danh để mọi người gọi bạn.', 'woodmart-child' );
		} elseif ( $len < 2 || $len > 20 ) {
			$errors['nick'] = __( 'Biệt danh dài từ 2 đến 20 ký tự.', 'woodmart-child' );
		}

		if ( '' === $email ) {
			$errors['email'] = __( 'Nhập email.', 'woodmart-child' );
		} elseif ( ! is_email( $email ) ) {
			$errors['email'] = __( 'Email chưa đúng dạng (ten@gmail.com).', 'woodmart-child' );
		} elseif ( email_exists( $email ) ) {
			$errors['email'] = __( 'Email này đã có tài khoản. Hãy đăng nhập hoặc dùng email khác.', 'woodmart-child' );
		}

		if ( '' === $pass ) {
			$errors['pwd'] = __( 'Nhập mật khẩu.', 'woodmart-child' );
		} elseif ( strlen( $pass ) < 8 || ! preg_match( '/[A-Za-z]/', $pass ) || ! preg_match( '/\d/', $pass ) || strlen( $pass ) > 100 ) {
			$errors['pwd'] = __( 'Mật khẩu cần ít nhất 8 ký tự, có cả chữ và số.', 'woodmart-child' );
		}

		$birth_ok = false;
		if ( '' === $birth ) {
			$errors['birth'] = __( 'Nhập ngày sinh.', 'woodmart-child' );
		} else {
			$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $birth, wp_timezone() );
			$last = DateTimeImmutable::getLastErrors();
			if ( ! $date || ( $last && ( $last['warning_count'] || $last['error_count'] ) ) ) {
				$errors['birth'] = __( 'Ngày sinh chưa đúng.', 'woodmart-child' );
			} else {
				$age = $date->diff( new DateTimeImmutable( 'now', wp_timezone() ) );
				if ( $age->invert || $age->y >= 120 ) {
					$errors['birth'] = __( 'Ngày sinh chưa đúng.', 'woodmart-child' );
				} elseif ( $age->y < 18 ) {
					$errors['birth'] = __( 'Bạn chưa đủ 18 tuổi nên chưa thể tạo tài khoản.', 'woodmart-child' );
				} else {
					$birth_ok = true;
				}
			}
		}

		if ( empty( $_POST['adult'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$errors['adult'] = __( 'Hãy xác nhận bạn đã đủ 18 tuổi.', 'woodmart-child' );
		}
		if ( empty( $_POST['terms'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$errors['terms'] = __( 'Hãy đồng ý Điều khoản sử dụng để tạo tài khoản.', 'woodmart-child' );
		}

		if ( $errors ) {
			tmdt_auth_back( 'register', $errors, $old, $redirect );
		}

		// user_login: phần trước @ của email, thêm số nếu trùng.
		$base = sanitize_user( strstr( $email, '@', true ), true );
		$base = '' !== $base ? substr( $base, 0, 50 ) : 'user';
		$name = $base;
		for ( $i = 1; username_exists( $name ); $i++ ) {
			$name = $base . $i;
		}

		$user_id = wp_insert_user(
			array(
				'user_login'   => $name,
				'user_pass'    => $pass,
				'user_email'   => $email,
				'display_name' => $nick,
				'nickname'     => $nick,
				'role'         => 'subscriber',
			)
		);
		if ( is_wp_error( $user_id ) ) {
			tmdt_auth_back( 'register', array( 'form' => __( 'Chưa tạo được tài khoản. Hãy thử lại sau.', 'woodmart-child' ) ), $old, $redirect );
		}

		set_transient( $reg_key, $reg_seen + 1, HOUR_IN_SECONDS );
		update_user_meta( $user_id, 'tmdt_birthday', $birth_ok ? $birth : '' );
		// Số dư ví do inc/wallet.php quản lý (meta tmdt_balance được tạo khi có giao dịch đầu tiên), không đặt ở đây.
		update_user_meta( $user_id, 'tmdt_member_id', tmdt_new_member_id() );

		$user = wp_signon(
			array(
				'user_login'    => $name,
				'user_password' => $pass,
				'remember'      => true,
			),
			is_ssl()
		);
		wp_safe_redirect( $redirect ? $redirect : home_url( '/' ) );
		exit;
	}
}
