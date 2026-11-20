<?php
/**
 * Ví kim cương thật: số dư (user meta `tmdt_balance`) + sổ cái (bảng `{prefix}tmdt_ledger`).
 *
 * QUY TẮC: mọi thay đổi số dư đi qua MỘT hàm duy nhất, tmdt_wallet_change(). Không gọi update_user_meta() trực tiếp lên
 * `tmdt_balance` ở bất kỳ đâu khác.
 *
 * - Chống trùng: bảng có UNIQUE (type, ref). Cùng một (loại, mã tham chiếu) chỉ ghi được một lần, nên webhook gọi
 *   nhiều lần, admin bấm hai lần hay hai request song song cũng không cộng/trừ hai lần.
 * - Cập nhật số dư nguyên tử bằng SQL (không đọc-rồi-ghi), trừ thì có điều kiện "đủ số dư" nên không bao giờ âm.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'TMDT_LEDGER_DB_VERSION' ) ) {
	define( 'TMDT_LEDGER_DB_VERSION', '1' );
}

if ( ! function_exists( 'tmdt_ledger_table' ) ) {
	/**
	 * Tên bảng sổ cái (có tiền tố của WordPress).
	 *
	 * @return string
	 */
	function tmdt_ledger_table() {
		global $wpdb;
		return $wpdb->prefix . 'tmdt_ledger';
	}
}

if ( ! function_exists( 'tmdt_ledger_install' ) ) {
	/**
	 * Tạo / cập nhật bảng sổ cái bằng dbDelta (chạy lại an toàn, không mất dữ liệu).
	 */
	function tmdt_ledger_install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table   = tmdt_ledger_table();
		$charset = $wpdb->get_charset_collate();

		dbDelta(
			"CREATE TABLE {$table} (
	id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	user_id BIGINT(20) UNSIGNED NOT NULL,
	type VARCHAR(20) NOT NULL,
	amount BIGINT(20) NOT NULL,
	balance_after BIGINT(20) NOT NULL DEFAULT 0,
	ref VARCHAR(64) NOT NULL,
	note VARCHAR(255) NOT NULL DEFAULT '',
	created_at DATETIME NOT NULL,
	PRIMARY KEY  (id),
	UNIQUE KEY type_ref (type,ref),
	KEY user_id (user_id,id)
) {$charset};"
		);

		update_option( 'tmdt_ledger_db', TMDT_LEDGER_DB_VERSION );
	}
}

/**
 * Tạo bảng khi chưa có (hoặc phiên bản cũ). Đã có rồi thì không làm gì.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'tmdt_ledger_db' ) !== TMDT_LEDGER_DB_VERSION ) {
			tmdt_ledger_install();
		}
	},
	1
);

if ( ! function_exists( 'tmdt_wallet_balance' ) ) {
	/**
	 * Số dư kim cương của một người dùng.
	 *
	 * @param int $user_id ID người dùng; 0 = người đang đăng nhập.
	 * @return int
	 */
	function tmdt_wallet_balance( $user_id = 0 ) {
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		if ( $user_id <= 0 ) {
			return 0;
		}
		return max( 0, (int) get_user_meta( $user_id, 'tmdt_balance', true ) );
	}
}

if ( ! function_exists( 'tmdt_wallet_adopt_legacy' ) ) {
	/**
	 * Số dư có sẵn từ trước khi có sổ cái (chưa có dòng nào): ghi một dòng "adjust" bằng đúng số dư đó
	 * để tổng sổ cái luôn khớp số dư. KHÔNG đổi số dư.
	 *
	 * @param int $user_id ID người dùng.
	 */
	function tmdt_wallet_adopt_legacy( $user_id ) {
		global $wpdb;
		$table   = tmdt_ledger_table();
		$balance = tmdt_wallet_balance( $user_id );
		if ( $balance <= 0 ) {
			return;
		}
		$has = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE user_id = %d LIMIT 1", $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( $has ) {
			return;
		}
		$wpdb->query( // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$wpdb->prepare(
				"INSERT IGNORE INTO {$table} (user_id, type, amount, balance_after, ref, note, created_at) VALUES (%d, 'adjust', %d, %d, %s, %s, %s)",
				$user_id,
				$balance,
				$balance,
				'legacy:' . $user_id,
				'Số dư có sẵn trước khi dùng sổ cái',
				gmdate( 'Y-m-d H:i:s' )
			)
		);
	}
}

if ( ! function_exists( 'tmdt_wallet_change' ) ) {
	/**
	 * Hàm DUY NHẤT được đổi số dư ví.
	 *
	 * @param int    $user_id ID người dùng.
	 * @param int    $amount  Số kim cương: dương = cộng, âm = trừ (khác 0).
	 * @param string $type    topup | apply_fee | apply_refund | adjust.
	 * @param string $ref     Mã tham chiếu, ví dụ wc_order:123, app:45. (type, ref) là duy nhất.
	 * @param string $note    Ghi chú hiển thị cho người dùng.
	 * @return array { status: ok|duplicate|insufficient|error, balance: int, id: int }
	 */
	function tmdt_wallet_change( $user_id, $amount, $type, $ref, $note = '' ) {
		global $wpdb;

		$user_id = (int) $user_id;
		$amount  = (int) $amount;
		$type    = substr( sanitize_key( $type ), 0, 20 );
		$ref     = substr( (string) $ref, 0, 64 );
		$note    = mb_substr( (string) $note, 0, 255 );
		$result  = array(
			'status'  => 'error',
			'balance' => 0,
			'id'      => 0,
		);

		if ( $user_id <= 0 || 0 === $amount || '' === $type || '' === $ref || ! get_userdata( $user_id ) ) {
			return $result;
		}

		$table = tmdt_ledger_table();
		$meta  = $wpdb->usermeta;

		// Có meta số dư thì UPDATE bên dưới mới có dòng để cộng/trừ. add_user_meta(unique) không đè nếu đã có.
		add_user_meta( $user_id, 'tmdt_balance', 0, true );
		tmdt_wallet_adopt_legacy( $user_id );

		// 1. Ghi sổ cái trước. Trùng (type, ref) thì không làm gì thêm.
		$insert_sql = $wpdb->prepare( // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			"INSERT IGNORE INTO {$table} (user_id, type, amount, balance_after, ref, note, created_at) VALUES (%d, %s, %d, 0, %s, %s, %s)",
			$user_id,
			$type,
			$amount,
			$ref,
			$note,
			gmdate( 'Y-m-d H:i:s' )
		);
		$inserted   = $wpdb->query( $insert_sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		if ( false === $inserted && $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) !== $table ) {
			// Bảng sổ cái chưa có (vd lên host import thiếu bảng hoặc đổi tiền tố bảng nhưng option tmdt_ledger_db vẫn còn): tạo rồi ghi lại.
			tmdt_ledger_install();
			$inserted = $wpdb->query( $insert_sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		}
		if ( false === $inserted ) {
			return $result;
		}
		if ( 0 === (int) $inserted ) {
			$result['status']  = 'duplicate';
			$result['balance'] = tmdt_wallet_balance( $user_id );
			return $result;
		}
		$ledger_id = (int) $wpdb->insert_id;

		// 2. Đổi số dư nguyên tử. LAST_INSERT_ID(expr) giữ số dư sau khi đổi, đọc lại không bị lẫn request khác.
		// LIMIT 1 (dòng meta đầu tiên, đúng dòng get_user_meta đọc): nếu hai request đầu tiên cùng lúc tạo trùng meta
		// tmdt_balance, UPDATE vẫn chỉ đổi một dòng, không cộng/trừ vào dòng thừa.
		if ( $amount > 0 ) {
			$updated = $wpdb->query( // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$wpdb->prepare(
					"UPDATE {$meta} SET meta_value = LAST_INSERT_ID( CAST(meta_value AS SIGNED) + %d ) WHERE user_id = %d AND meta_key = 'tmdt_balance' ORDER BY umeta_id ASC LIMIT 1",
					$amount,
					$user_id
				)
			);
		} else {
			$updated = $wpdb->query( // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$wpdb->prepare(
					"UPDATE {$meta} SET meta_value = LAST_INSERT_ID( CAST(meta_value AS SIGNED) - %d ) WHERE user_id = %d AND meta_key = 'tmdt_balance' AND CAST(meta_value AS SIGNED) >= %d ORDER BY umeta_id ASC LIMIT 1",
					-$amount,
					$user_id,
					-$amount
				)
			);
		}

		if ( 1 !== (int) $updated ) {
			// Không đủ số dư (hoặc lỗi): gỡ dòng sổ cái vừa ghi.
			$wpdb->delete( $table, array( 'id' => $ledger_id ), array( '%d' ) );
			wp_cache_delete( $user_id, 'user_meta' );
			$result['status']  = $amount < 0 && 0 === (int) $updated ? 'insufficient' : 'error';
			$result['balance'] = tmdt_wallet_balance( $user_id );
			return $result;
		}

		$balance_after = (int) $wpdb->get_var( 'SELECT LAST_INSERT_ID()' );
		$wpdb->update( $table, array( 'balance_after' => $balance_after ), array( 'id' => $ledger_id ), array( '%d' ), array( '%d' ) );

		// 3. Xoá cache meta để lần đọc sau thấy số dư mới.
		wp_cache_delete( $user_id, 'user_meta' );
		clean_user_cache( $user_id );

		$result['status']  = 'ok';
		$result['balance'] = $balance_after;
		$result['id']      = $ledger_id;

		/**
		 * Sau khi số dư đã đổi (chỉ chạy một lần cho mỗi (type, ref)).
		 */
		do_action( 'tmdt_wallet_changed', $user_id, $amount, $type, $ref, $balance_after );

		return $result;
	}
}

if ( ! function_exists( 'tmdt_wallet_history' ) ) {
	/**
	 * Các dòng sổ cái của một người dùng, mới nhất trước.
	 *
	 * @param int $user_id ID người dùng; 0 = người đang đăng nhập.
	 * @param int $limit   Số dòng.
	 * @param int $offset  Bỏ qua bao nhiêu dòng.
	 * @return array[] Mỗi dòng: id, type, amount, balance_after, ref, note, created_at (GMT).
	 */
	function tmdt_wallet_history( $user_id = 0, $limit = 20, $offset = 0 ) {
		global $wpdb;
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		if ( $user_id <= 0 ) {
			return array();
		}
		$table = tmdt_ledger_table();
		$rows  = $wpdb->get_results( // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$wpdb->prepare( "SELECT id, type, amount, balance_after, ref, note, created_at FROM {$table} WHERE user_id = %d ORDER BY id DESC LIMIT %d OFFSET %d", $user_id, max( 1, (int) $limit ), max( 0, (int) $offset ) ),
			ARRAY_A
		);
		return is_array( $rows ) ? $rows : array();
	}
}

if ( ! function_exists( 'tmdt_wallet_count' ) ) {
	/**
	 * Tổng số dòng sổ cái của một người dùng.
	 *
	 * @param int $user_id ID người dùng; 0 = người đang đăng nhập.
	 * @return int
	 */
	function tmdt_wallet_count( $user_id = 0 ) {
		global $wpdb;
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		if ( $user_id <= 0 ) {
			return 0;
		}
		$table = tmdt_ledger_table();
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE user_id = %d", $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
}

if ( ! function_exists( 'tmdt_wallet_rows' ) ) {
	/**
	 * Sổ cái ở dạng bảng Ví / Lịch sử ví (template-parts/account-ledger.php): date, type, service, title, amount, note.
	 * Loại hiển thị: topup (Nạp), spend (Chi), receive (Nhận), refund (Hoàn).
	 *
	 * @param int $user_id ID người dùng; 0 = người đang đăng nhập.
	 * @param int $limit   Số dòng.
	 * @param int $offset  Bỏ qua bao nhiêu dòng.
	 * @return array[]
	 */
	function tmdt_wallet_rows( $user_id = 0, $limit = 20, $offset = 0 ) {
		$out = array();
		foreach ( tmdt_wallet_history( $user_id, $limit, $offset ) as $row ) {
			$amount  = (int) $row['amount'];
			$service = '';
			$title   = '';
			$type    = 'topup';

			switch ( $row['type'] ) {
				case 'topup':
					$type  = 'topup';
					$title = __( 'Nạp kim cương', 'woodmart-child' );
					break;
				case 'apply_fee':
				case 'apply_refund':
					$type  = 'apply_fee' === $row['type'] ? 'spend' : 'refund';
					$title = 'apply_fee' === $row['type'] ? __( 'Phí đăng ký Provider', 'woodmart-child' ) : __( 'Hoàn phí đăng ký Provider', 'woodmart-child' );
					if ( 0 === strpos( (string) $row['ref'], 'app:' ) ) {
						$app_id  = (int) substr( (string) $row['ref'], 4 );
						$service = $app_id ? (string) get_post_meta( $app_id, '_tmdt_app_service', true ) : '';
						$service = in_array( $service, array( 'partner', 'coach', 'editor' ), true ) ? $service : '';
					}
					break;
				default:
					$type  = $amount < 0 ? 'spend' : 'topup';
					$title = __( 'Điều chỉnh số dư', 'woodmart-child' );
			}

			$out[] = array(
				'date'    => wp_date( 'd/m/Y H:i', strtotime( $row['created_at'] . ' UTC' ) ),
				'type'    => $type,
				'service' => $service,
				'title'   => $title,
				'amount'  => $amount,
				'note'    => (string) $row['note'],
			);
		}
		return $out;
	}
}
