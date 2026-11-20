<?php
/**
 * Tích hợp WooCommerce: nạp kim cương.
 *
 * File này chỉ được nạp khi WooCommerce đang bật (xem functions.php).
 *
 * LUỒNG NẠP (chỉ dựa vào sự kiện chuẩn của WooCommerce, không phụ thuộc cổng thanh toán nào, kể cả SePay):
 *   Trang Nạp → admin-post tmdt_topup_start (tạo đơn Woo "pending" cho đúng gói, không qua giỏ hàng)
 *   → trang thanh toán đơn của Woo (khách chọn cổng) → cổng (SePay qua webhook / BACS giả lập trên local)
 *   chuyển đơn sang processing / completed → ta cộng kim cương đúng MỘT lần (sổ cái có UNIQUE (type, ref))
 *   → đơn tự chuyển completed (đơn nạp không cần giao hàng).
 *
 * Muốn đổi template của Woo: chép file từ themes/woodmart/woocommerce/... sang woodmart-child/woocommerce/... rồi sửa.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Môi trường ---------- */

if ( ! function_exists( 'tmdt_is_local_env' ) ) {
	/**
	 * Đang chạy trên máy local (Laragon .test, WP_ENVIRONMENT_TYPE local/development) hay không.
	 * Dùng để chỉ bật cổng giả lập "Chuyển khoản ngân hàng" (BACS) trên local, không bao giờ bật trên host.
	 *
	 * @return bool
	 */
	function tmdt_is_local_env() {
		if ( in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ) {
			return true;
		}
		$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		return (bool) preg_match( '/(^localhost$|\.test$|\.localhost$|^127\.0\.0\.1$)/i', $host );
	}
}

// Tiền tệ luôn là VND, không số lẻ: SePay so (int) tổng đơn với số tiền chuyển khoản (VNĐ).
// tools/setup-woocommerce.php cũng ghi cài đặt tương ứng để trang Cài đặt của Woo hiển thị đúng.
add_filter(
	'woocommerce_currency',
	function () {
		return 'VND';
	},
	99
);
add_filter(
	'wc_get_price_decimals',
	function () {
		return 0;
	},
	99
);

// Woo mới cài mặc định ở chế độ "Sắp ra mắt": khách (không phải admin) vào trang Thanh toán chỉ thấy trang chờ,
// không trả tiền được. Luồng nạp cần trang Thanh toán mở công khai, nên luôn tắt chế độ này.
add_filter(
	'option_woocommerce_coming_soon',
	function () {
		return 'no';
	},
	99
);

// Cổng giả lập BACS chỉ có trên local (muốn bật trên host: define( 'TMDT_ALLOW_BACS', true ) trong wp-config.php).
add_filter(
	'woocommerce_available_payment_gateways',
	function ( $gateways ) {
		if ( isset( $gateways['bacs'] ) && ! tmdt_is_local_env() && ! ( defined( 'TMDT_ALLOW_BACS' ) && TMDT_ALLOW_BACS ) ) {
			unset( $gateways['bacs'] );
		}
		return $gateways;
	}
);

/* ---------- Gói nạp = sản phẩm Woo ẩn ---------- */

if ( ! function_exists( 'tmdt_pack_product_map' ) ) {
	/**
	 * Sản phẩm gói nạp đã có: [ số VNĐ => ID sản phẩm ].
	 *
	 * @return int[]
	 */
	function tmdt_pack_product_map() {
		$ids = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_tmdt_pack_vnd', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'orderby'        => 'ID',
				'order'          => 'ASC',
			)
		);
		$map = array();
		foreach ( $ids as $id ) {
			$vnd = (int) get_post_meta( $id, '_tmdt_pack_vnd', true );
			if ( $vnd > 0 && ! isset( $map[ $vnd ] ) ) {
				$map[ $vnd ] = (int) $id;
			}
		}
		return $map;
	}
}

if ( ! function_exists( 'tmdt_sync_pack_products' ) ) {
	/**
	 * Đồng bộ bảng gói nạp (Tùy biến → GGStudio) sang sản phẩm Woo: mỗi gói một sản phẩm ảo, ẩn khỏi cửa hàng
	 * và tìm kiếm. Gói bị xoá khỏi bảng thì sản phẩm chuyển "riêng tư" (không xoá cứng). Chạy lại an toàn.
	 *
	 * @return array { created, updated, hidden }
	 */
	function tmdt_sync_pack_products() {
		$stat = array(
			'created' => 0,
			'updated' => 0,
			'hidden'  => 0,
		);
		if ( ! class_exists( 'WC_Product_Simple' ) ) {
			return $stat;
		}

		$map  = tmdt_pack_product_map();
		$seen = array();

		foreach ( tmdt_topup_packages() as $pack ) {
			$vnd  = (int) $pack['vnd'];
			$gems = (int) $pack['diamonds'];
			if ( $vnd <= 0 || $gems <= 0 || isset( $seen[ $vnd ] ) ) {
				continue;
			}
			$seen[ $vnd ] = true;

			$product = isset( $map[ $vnd ] ) ? wc_get_product( $map[ $vnd ] ) : false;
			$is_new  = ! $product;
			if ( ! $product ) {
				$product = new WC_Product_Simple();
			}

			/* translators: %s: số kim cương */
			$product->set_name( sprintf( __( 'Nạp %s kim cương', 'woodmart-child' ), number_format_i18n( $gems ) ) );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'hidden' );
			$product->set_virtual( true );
			$product->set_downloadable( false );
			$product->set_sold_individually( true );
			$product->set_manage_stock( false );
			$product->set_tax_status( 'none' );
			$product->set_regular_price( (string) $vnd );
			$product->set_sale_price( '' );
			$product->set_price( (string) $vnd );

			$sku = 'tmdt-pack-' . $vnd;
			if ( $product->get_sku() !== $sku ) {
				$other = wc_get_product_id_by_sku( $sku );
				if ( ! $other || (int) $other === (int) $product->get_id() ) {
					$product->set_sku( $sku );
				}
			}

			$product->update_meta_data( '_tmdt_pack_vnd', $vnd );
			$product->update_meta_data( '_tmdt_pack_gems', $gems );
			$product->save();

			$stat[ $is_new ? 'created' : 'updated' ]++;
		}

		foreach ( $map as $vnd => $id ) {
			if ( isset( $seen[ $vnd ] ) ) {
				continue;
			}
			$product = wc_get_product( $id );
			if ( $product && 'private' !== $product->get_status() ) {
				$product->set_status( 'private' );
				$product->save();
				$stat['hidden']++;
			}
		}

		return $stat;
	}
}
add_action( 'customize_save_after', 'tmdt_sync_pack_products' );

// Sản phẩm gói không có trang riêng, không hiện trong tìm kiếm của site.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_search() && ! $query->get( 'post_type' ) ) {
			$types = array_values( array_diff( get_post_types( array( 'exclude_from_search' => false ) ), array( 'product' ) ) );
			$query->set( 'post_type', $types );
		}
	}
);

if ( ! function_exists( 'tmdt_find_pack' ) ) {
	/**
	 * Tra gói nạp theo số VNĐ từ bảng gói ở máy chủ (không tin số kim cương gửi lên).
	 *
	 * @param int $vnd Số VNĐ.
	 * @return array|null { vnd, diamonds, product_id }
	 */
	function tmdt_find_pack( $vnd ) {
		$vnd = (int) $vnd;
		if ( $vnd <= 0 ) {
			return null;
		}
		foreach ( tmdt_topup_packages() as $pack ) {
			if ( (int) $pack['vnd'] !== $vnd ) {
				continue;
			}
			$map = tmdt_pack_product_map();
			if ( ! isset( $map[ $vnd ] ) || 'publish' !== get_post_status( $map[ $vnd ] ) ) {
				tmdt_sync_pack_products();
				$map = tmdt_pack_product_map();
			}
			if ( ! isset( $map[ $vnd ] ) || 'publish' !== get_post_status( $map[ $vnd ] ) ) {
				return null;
			}
			return array(
				'vnd'        => $vnd,
				'diamonds'   => (int) $pack['diamonds'],
				'product_id' => (int) $map[ $vnd ],
			);
		}
		return null;
	}
}

/* ---------- Bắt đầu nạp: tạo đơn Woo ---------- */

if ( ! function_exists( 'tmdt_topup_back' ) ) {
	/**
	 * Quay lại trang Nạp kim cương kèm câu báo lỗi (đọc bằng tmdt_auth_state()).
	 *
	 * @param string $message Câu báo lỗi.
	 */
	function tmdt_topup_back( $message ) {
		$token = wp_generate_password( 14, false );
		set_transient(
			'tmdt_auth_' . $token,
			array(
				'errors' => array( 'form' => $message ),
				'old'    => array(),
			),
			5 * MINUTE_IN_SECONDS
		);
		wp_safe_redirect( add_query_arg( 'tmdt_e', $token, tmdt_url( 'topup' ) ) );
		exit;
	}
}

if ( ! function_exists( 'tmdt_find_member_by_id' ) ) {
	/**
	 * Tìm người dùng theo ID thành viên (8 chữ số, meta tmdt_member_id).
	 *
	 * @param string $member_id ID thành viên.
	 * @return WP_User|null
	 */
	function tmdt_find_member_by_id( $member_id ) {
		$member_id = preg_replace( '/\D/', '', (string) $member_id );
		if ( '' === $member_id || strlen( $member_id ) > 20 ) {
			return null;
		}
		$users = get_users(
			array(
				'meta_key'   => 'tmdt_member_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value' => $member_id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'number'     => 1,
			)
		);
		return $users ? $users[0] : null;
	}
}

add_action(
	'admin_post_nopriv_tmdt_topup_start',
	function () {
		wp_safe_redirect( tmdt_login_url( tmdt_url( 'topup' ) ) );
		exit;
	}
);
add_action( 'admin_post_tmdt_topup_start', 'tmdt_handle_topup_start' );
if ( ! function_exists( 'tmdt_handle_topup_start' ) ) {
	/**
	 * Bấm "Thanh toán ngay": tạo đơn Woo cho đúng người và gói rồi chuyển sang trang thanh toán của đơn.
	 */
	function tmdt_handle_topup_start() {
		tmdt_auth_check_nonce( 'tmdt_topup' );

		$user = wp_get_current_user();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- đã kiểm tra nonce phía trên.
		$vnd    = isset( $_POST['goi'] ) && is_scalar( $_POST['goi'] ) && preg_match( '/^\d{1,12}$/', (string) wp_unslash( $_POST['goi'] ) ) ? (int) wp_unslash( $_POST['goi'] ) : 0;
		$target = isset( $_POST['id-nap'] ) && is_string( $_POST['id-nap'] ) ? sanitize_text_field( wp_unslash( $_POST['id-nap'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		$pack = tmdt_find_pack( $vnd );
		if ( ! $pack ) {
			tmdt_topup_back( __( 'Gói nạp không hợp lệ. Hãy chọn lại một gói trong danh sách.', 'woodmart-child' ) );
		}

		// Người nhận: mặc định là chính mình; nạp hộ thì tra theo ID thành viên.
		$receiver = $user;
		$own_id   = (string) tmdt_current_member()['id'];
		$digits   = preg_replace( '/\D/', '', $target );
		if ( '' !== $digits && $digits !== $own_id ) {
			$receiver = tmdt_find_member_by_id( $digits );
			if ( ! $receiver ) {
				tmdt_topup_back( __( 'Không tìm thấy tài khoản có ID này. Hãy kiểm tra lại ID nạp tiền.', 'woodmart-child' ) );
			}
		}

		// Chống tạo hàng loạt đơn chờ: tối đa 20 đơn / giờ / người.
		$rl_key = 'tmdt_topup_rl_' . $user->ID;
		$count  = (int) get_transient( $rl_key );
		if ( $count >= 20 ) {
			tmdt_topup_back( __( 'Bạn tạo quá nhiều đơn nạp trong thời gian ngắn. Hãy thử lại sau ít phút.', 'woodmart-child' ) );
		}
		set_transient( $rl_key, $count + 1, HOUR_IN_SECONDS );

		$product = wc_get_product( $pack['product_id'] );
		if ( ! $product ) {
			tmdt_topup_back( __( 'Chưa tạo được đơn nạp. Hãy thử lại sau.', 'woodmart-child' ) );
		}

		$order = wc_create_order(
			array(
				'customer_id' => $user->ID,
				'status'      => 'pending',
			)
		);
		if ( is_wp_error( $order ) || ! $order ) {
			tmdt_topup_back( __( 'Chưa tạo được đơn nạp. Hãy thử lại sau.', 'woodmart-child' ) );
		}

		$order->add_product(
			$product,
			1,
			array(
				'subtotal' => $pack['vnd'],
				'total'    => $pack['vnd'],
			)
		);
		$order->set_billing_first_name( $user->display_name );
		$order->set_billing_email( $user->user_email );
		$order->update_meta_data( '_tmdt_topup_gems', $pack['diamonds'] );
		$order->update_meta_data( '_tmdt_topup_vnd', $pack['vnd'] );
		$order->update_meta_data( '_tmdt_topup_user', (int) $receiver->ID );
		$order->update_meta_data( '_tmdt_topup_credited', '' );
		$order->calculate_totals( false );
		$order->save();

		if ( (int) $receiver->ID !== (int) $user->ID ) {
			/* translators: 1: tên người trả, 2: tên người nhận */
			$order->add_order_note( sprintf( __( 'Nạp hộ: %1$s trả tiền, kim cương cộng cho %2$s.', 'woodmart-child' ), $user->display_name, $receiver->display_name ) );
		}

		wp_safe_redirect( $order->get_checkout_payment_url() );
		exit;
	}
}

/* ---------- Cộng kim cương khi đơn được thanh toán ---------- */

if ( ! function_exists( 'tmdt_topup_credit' ) ) {
	/**
	 * Cộng kim cương cho đơn nạp đã thanh toán. Gọi nhiều lần vẫn chỉ cộng một lần (sổ cái UNIQUE (topup, wc_order:<id>)).
	 *
	 * @param int           $order_id ID đơn.
	 * @param WC_Order|null $order    Đơn (nếu hook đã đưa sẵn thì dùng đúng đối tượng đó).
	 */
	function tmdt_topup_credit( $order_id, $order = null ) {
		$order = $order instanceof WC_Order && (int) $order->get_id() === (int) $order_id ? $order : wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}
		$gems = (int) $order->get_meta( '_tmdt_topup_gems' );
		if ( $gems <= 0 || ! $order->has_status( array( 'processing', 'completed' ) ) ) {
			return;
		}

		$target = (int) $order->get_meta( '_tmdt_topup_user' );
		$vnd    = (int) $order->get_meta( '_tmdt_topup_vnd' );

		// Đơn bị sửa tổng xuống thấp hơn giá gói thì không tự cộng.
		if ( $vnd > 0 && (int) $order->get_total() < $vnd ) {
			if ( ! $order->get_meta( '_tmdt_topup_flagged' ) ) {
				$order->update_meta_data( '_tmdt_topup_flagged', time() );
				$order->save();
				$order->add_order_note( __( 'Chưa cộng kim cương: tổng đơn thấp hơn giá gói. Cần xử lý tay (Điều chỉnh số dư).', 'woodmart-child' ) );
			}
			return;
		}

		/* translators: %s: mã đơn */
		$note = sprintf( __( 'Nạp kim cương, đơn #%s', 'woodmart-child' ), $order->get_order_number() );
		$res  = tmdt_wallet_change( $target, $gems, 'topup', 'wc_order:' . (int) $order->get_id(), $note );

		if ( 'ok' === $res['status'] ) {
			$order->update_meta_data( '_tmdt_topup_credited', time() );
			$order->save();
			/* translators: %s: số kim cương */
			$order->add_order_note( sprintf( __( 'Đã cộng %s kim cương vào ví.', 'woodmart-child' ), number_format_i18n( $gems ) ) );
		} elseif ( 'duplicate' === $res['status'] ) {
			if ( ! $order->get_meta( '_tmdt_topup_credited' ) ) {
				$order->update_meta_data( '_tmdt_topup_credited', time() );
				$order->save();
			}
		} else {
			$order->add_order_note( __( 'Chưa cộng được kim cương (lỗi ví hoặc người nhận không còn). Cần xử lý tay.', 'woodmart-child' ) );
			return;
		}

		// Đơn nạp không cần giao hàng: xong thì chuyển hoàn tất.
		if ( $order->has_status( 'processing' ) ) {
			$order->update_status( 'completed', __( 'Đơn nạp kim cương, không cần giao hàng.', 'woodmart-child' ) );
		}
	}
}

add_action(
	'woocommerce_order_status_changed',
	function ( $order_id, $from, $to, $order = null ) {
		if ( in_array( $to, array( 'processing', 'completed' ), true ) ) {
			tmdt_topup_credit( $order_id, $order );
		} elseif ( in_array( $to, array( 'refunded', 'cancelled', 'failed' ), true ) ) {
			tmdt_topup_flag_reversal( $order_id, $order );
		}
	},
	20,
	4
);
add_action(
	'woocommerce_payment_complete',
	function ( $order_id ) {
		tmdt_topup_credit( $order_id );
	},
	20
);
add_action(
	'woocommerce_order_refunded',
	function ( $order_id ) {
		tmdt_topup_flag_reversal( $order_id );
	},
	20
);

if ( ! function_exists( 'tmdt_topup_flag_reversal' ) ) {
	/**
	 * Đơn đã cộng kim cương rồi bị hoàn tiền / huỷ: KHÔNG tự trừ ví, chỉ ghi chú để admin xử lý tay
	 * (dùng loại "adjust" trong sổ cái).
	 *
	 * @param int           $order_id ID đơn.
	 * @param WC_Order|null $order    Đơn.
	 */
	function tmdt_topup_flag_reversal( $order_id, $order = null ) {
		$order = $order instanceof WC_Order && (int) $order->get_id() === (int) $order_id ? $order : wc_get_order( $order_id );
		if ( ! $order || ! $order->get_meta( '_tmdt_topup_credited' ) || $order->get_meta( '_tmdt_topup_flagged' ) ) {
			return;
		}
		$order->update_meta_data( '_tmdt_topup_flagged', time() );
		$order->save();
		$order->add_order_note( __( 'CẦN XỬ LÝ TAY: đơn đã cộng kim cương nhưng bị hoàn tiền / huỷ. Hệ thống không tự trừ lại kim cương trong ví.', 'woodmart-child' ) );
	}
}

/* ---------- Trang Woo dùng giao diện GGStudio ---------- */

// Trang Thanh toán của Woo (gồm "Thanh toán đơn" và "Đã nhận đơn") dùng template GGStudio mà không cần gán trong admin:
// WordPress đọc template của Trang từ meta _wp_page_template (get_page_template_slug() không có bộ lọc riêng),
// nên khi Trang chưa gán template thì trả về template GGStudio qua get_post_metadata.
add_filter(
	'get_post_metadata',
	function ( $value, $object_id, $meta_key, $single ) {
		if ( '_wp_page_template' !== $meta_key || is_admin() || (int) $object_id !== (int) wc_get_page_id( 'checkout' ) ) {
			return $value;
		}
		return $single ? 'page-templates/template-woo.php' : array( 'page-templates/template-woo.php' );
	},
	10,
	4
);

// Giỏ hàng, cửa hàng, sản phẩm, tài khoản của Woo không dùng: chuyển về trang GGStudio tương ứng.
add_action(
	'template_redirect',
	function () {
		if ( is_cart() ) {
			wp_safe_redirect( tmdt_url( 'topup' ) );
			exit;
		}
		if ( is_shop() || is_product_taxonomy() || is_singular( 'product' ) ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
		if ( is_account_page() ) {
			wp_safe_redirect( tmdt_url( 'profile' ) );
			exit;
		}
	},
	1
);

// Woo đổi link "Quên mật khẩu" (wp_lostpassword_url) sang Tài khoản Woo → lost-password, mà Tài khoản Woo bị chuyển hướng
// ở trên, nên người dùng bị đưa vòng về trang Đăng nhập. Trả link về trang đặt lại mật khẩu của WordPress.
remove_filter( 'lostpassword_url', 'wc_lostpassword_url', 10 );

/* ---------- Kết quả sau thanh toán ---------- */

add_action(
	'woocommerce_thankyou',
	function ( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order || ! $order->get_meta( '_tmdt_topup_gems' ) || (int) $order->get_customer_id() !== get_current_user_id() ) {
			return;
		}
		$gems     = (int) $order->get_meta( '_tmdt_topup_gems' );
		$credited = (bool) $order->get_meta( '_tmdt_topup_credited' );
		$failed   = $order->has_status( array( 'cancelled', 'failed', 'refunded' ) ) && ! $credited;
		$state    = $credited ? 'done' : ( $failed ? 'failed' : 'pending' );
		?>
		<div class="tmdt-panel tmdt-topupcard is-<?php echo esc_attr( $state ); ?>" role="status" data-tmdt-topup-card
			data-order="<?php echo (int) $order_id; ?>"
			data-nonce="<?php echo esc_attr( wp_create_nonce( 'tmdt_topup_status_' . $order_id ) ); ?>"
			data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
			data-state="<?php echo esc_attr( $state ); ?>"
			data-gems="<?php echo esc_attr( number_format_i18n( $gems ) ); ?>">
			<strong data-topup-title>
				<?php
				if ( 'done' === $state ) {
					/* translators: %s: số kim cương */
					echo esc_html( sprintf( __( 'Đã cộng %s kim cương vào ví.', 'woodmart-child' ), number_format_i18n( $gems ) ) );
				} elseif ( 'failed' === $state ) {
					esc_html_e( 'Đơn nạp không thành công.', 'woodmart-child' );
				} else {
					esc_html_e( 'Đang chờ thanh toán.', 'woodmart-child' );
				}
				?>
			</strong>
			<span data-topup-text>
				<?php
				if ( 'pending' === $state ) {
					/* translators: %s: số kim cương */
					echo esc_html( sprintf( __( 'Thanh toán xong, %s kim cương sẽ được cộng tự động vào ví. Trang này tự kiểm tra mỗi 5 giây.', 'woodmart-child' ), number_format_i18n( $gems ) ) );
				}
				?>
			</span>
			<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( tmdt_url( 'wallet' ) ); ?>"<?php echo 'done' === $state ? '' : ' hidden'; ?> data-topup-wallet><?php esc_html_e( 'Về Ví kim cương', 'woodmart-child' ); ?></a>
		</div>
		<?php
	},
	5
);

// Trang đã nhận đơn tự hỏi trạng thái mỗi 5 giây: chỉ chủ đơn (người trả) được xem.
add_action(
	'wp_ajax_tmdt_topup_status',
	function () {
		$order_id = isset( $_POST['order'] ) ? absint( $_POST['order'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- kiểm tra ngay dưới.
		$nonce    = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! $order_id || ! wp_verify_nonce( $nonce, 'tmdt_topup_status_' . $order_id ) ) {
			wp_send_json_error( null, 403 );
		}
		$order = wc_get_order( $order_id );
		if ( ! $order || ! $order->get_meta( '_tmdt_topup_gems' ) || (int) $order->get_customer_id() !== get_current_user_id() ) {
			wp_send_json_error( null, 403 );
		}
		$credited = (bool) $order->get_meta( '_tmdt_topup_credited' );
		wp_send_json_success(
			array(
				'status'   => $order->get_status(),
				'credited' => $credited,
				'failed'   => ! $credited && $order->has_status( array( 'cancelled', 'failed', 'refunded' ) ),
				'gems'     => number_format_i18n( (int) $order->get_meta( '_tmdt_topup_gems' ) ),
				'balance'  => number_format_i18n( tmdt_wallet_balance() ),
			)
		);
	}
);

// Tìm tài khoản theo ID nạp tiền (nút "Tìm kiếm" trên trang Nạp): chỉ trả tên hiển thị.
add_action(
	'wp_ajax_tmdt_topup_find',
	function () {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! wp_verify_nonce( $nonce, 'tmdt_topup_find' ) ) {
			wp_send_json_error( null, 403 );
		}
		// Chống dò ID hàng loạt: 30 lần tìm / 10 phút / người.
		$key   = 'tmdt_topup_find_' . get_current_user_id();
		$count = (int) get_transient( $key );
		if ( $count >= 30 ) {
			wp_send_json_error( null, 429 );
		}
		set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );

		$member = isset( $_POST['id'] ) && is_string( $_POST['id'] ) ? tmdt_find_member_by_id( sanitize_text_field( wp_unslash( $_POST['id'] ) ) ) : null; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! $member ) {
			wp_send_json_success( array( 'found' => false ) );
		}
		wp_send_json_success(
			array(
				'found'    => true,
				'name'     => $member->display_name,
				'initials' => tmdt_member_initials( $member->display_name ),
				'self'     => (int) $member->ID === get_current_user_id(),
			)
		);
	}
);
