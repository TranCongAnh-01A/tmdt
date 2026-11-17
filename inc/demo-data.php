<?php
/**
 * Dữ liệu minh họa cho các màn nghiệp vụ chưa có chức năng thật (spec mục 2.4):
 * ví, giao dịch, tin nhắn, đơn hàng, thống kê của Provider.
 *
 * Provider, game, trang, menu là dữ liệu thật trong admin; chỉ phần ở file này là số liệu minh họa.
 * Khi làm chức năng thật, thay các hàm này bằng dữ liệu lấy từ database.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_topup_packages' ) ) {
	/**
	 * Bảng mệnh giá nạp, đọc từ Giao diện → Tùy biến → GGStudio.
	 *
	 * @return array [ [ vnd, diamonds, bonus ] ]
	 */
	function tmdt_topup_packages() {
		$out = array();

		foreach ( preg_split( '/\r\n|\r|\n/', (string) tmdt_option( 'tmdt_packages' ) ) as $line ) {
			$parts = array_map( 'trim', explode( '|', $line ) );

			if ( count( $parts ) < 2 || ! absint( $parts[0] ) || ! absint( $parts[1] ) ) {
				continue;
			}

			$out[] = array(
				'vnd'      => absint( $parts[0] ),
				'diamonds' => absint( $parts[1] ),
				'bonus'    => isset( $parts[2] ) && '' !== $parts[2],
			);
		}

		return $out;
	}
}

if ( ! function_exists( 'tmdt_vnd' ) ) {
	/**
	 * Định dạng số tiền VNĐ: 20.000đ.
	 *
	 * @param int $amount Số tiền.
	 * @return string
	 */
	function tmdt_vnd( $amount ) {
		return number_format( (float) $amount, 0, ',', '.' ) . 'đ';
	}
}

if ( ! function_exists( 'tmdt_demo_user' ) ) {
	/**
	 * Người dùng minh họa (người đang đăng nhập phía người thuê).
	 *
	 * @return array
	 */
	function tmdt_demo_user() {
		return array(
			'id'       => '8240517',
			'name'     => 'Gà Mờ Leo Rank',
			'initials' => 'GM',
			'balance'  => tmdt_wallet_balance(),
		);
	}
}

if ( ! function_exists( 'tmdt_demo_transactions' ) ) {
	/**
	 * Lịch sử giao dịch ví (minh họa). type: topup | spend | receive | refund.
	 *
	 * @return array
	 */
	function tmdt_demo_transactions() {
		return array(
			array( 'date' => '12/11/2026 21:40', 'type' => 'spend', 'title' => 'Thuê Mây Lười · 2 giờ', 'amount' => -240, 'note' => 'Đơn #DH10482' ),
			array( 'date' => '12/11/2026 20:05', 'type' => 'topup', 'title' => 'Nạp qua QR (VietQR)', 'amount' => 1910, 'note' => '500.000đ · gói Bonus' ),
			array( 'date' => '11/11/2026 22:15', 'type' => 'spend', 'title' => 'Kết nối Editor Kai Montage', 'amount' => -15, 'note' => 'Phiên chat 1 giờ' ),
			array( 'date' => '10/11/2026 19:30', 'type' => 'spend', 'title' => 'Thuê Coach Thảo Vy · 1 giờ', 'amount' => -300, 'note' => 'Đơn #DH10377' ),
			array( 'date' => '09/11/2026 23:00', 'type' => 'refund', 'title' => 'Hoàn 100% đơn #DH10301', 'amount' => 180, 'note' => 'Partner hủy đơn' ),
			array( 'date' => '09/11/2026 21:10', 'type' => 'spend', 'title' => 'Thuê Vy Jett · 1 giờ', 'amount' => -180, 'note' => 'Đơn #DH10301' ),
			array( 'date' => '08/11/2026 18:45', 'type' => 'topup', 'title' => 'Nạp qua thẻ ATM', 'amount' => 755, 'note' => '200.000đ' ),
		);
	}
}

if ( ! function_exists( 'tmdt_demo_orders' ) ) {
	/**
	 * Đơn của người thuê (minh họa). status: paid | in_progress | completed | cancelled | disputed.
	 *
	 * @return array
	 */
	function tmdt_demo_orders() {
		return array(
			array( 'code' => 'DH10482', 'provider' => 'may-luoi', 'service' => 'partner', 'hours' => 2, 'total' => 240, 'date' => '12/11/2026 21:40', 'status' => 'in_progress', 'reviewed' => false ),
			array( 'code' => 'DH10377', 'provider' => 'coach-thao-vy', 'service' => 'coach', 'hours' => 1, 'total' => 300, 'date' => '10/11/2026 19:30', 'status' => 'completed', 'reviewed' => false ),
			array( 'code' => 'KN20155', 'provider' => 'kai-montage', 'service' => 'editor', 'hours' => 0, 'total' => 15, 'date' => '11/11/2026 22:15', 'status' => 'completed', 'reviewed' => true ),
			array( 'code' => 'DH10301', 'provider' => 'vy-jett', 'service' => 'partner', 'hours' => 1, 'total' => 180, 'date' => '09/11/2026 21:10', 'status' => 'cancelled', 'reviewed' => false ),
			array( 'code' => 'DH10210', 'provider' => 'bong-bong', 'service' => 'partner', 'hours' => 3, 'total' => 270, 'date' => '05/11/2026 20:00', 'status' => 'disputed', 'reviewed' => false ),
		);
	}
}

if ( ! function_exists( 'tmdt_order_status_label' ) ) {
	/**
	 * Nhãn trạng thái đơn.
	 *
	 * @param string $status Mã trạng thái.
	 * @return string
	 */
	function tmdt_order_status_label( $status ) {
		$labels = array(
			'paid'        => __( 'Đã thanh toán', 'woodmart-child' ),
			'in_progress' => __( 'Đang chơi', 'woodmart-child' ),
			'completed'   => __( 'Hoàn thành', 'woodmart-child' ),
			'cancelled'   => __( 'Đã hủy, đã hoàn tiền', 'woodmart-child' ),
			'disputed'    => __( 'Đang khiếu nại', 'woodmart-child' ),
			'chat_open'   => __( 'Phiên chat đang mở', 'woodmart-child' ),
		);

		return isset( $labels[ $status ] ) ? $labels[ $status ] : $status;
	}
}

if ( ! function_exists( 'tmdt_demo_messages' ) ) {
	/**
	 * Tin nhắn mẫu trong một cuộc trò chuyện. from: me | them | system.
	 *
	 * @param array $provider Provider đang chat.
	 * @return array
	 */
	function tmdt_demo_messages( $provider ) {
		if ( 'editor' === $provider['type'] ) {
			return array(
				array( 'from' => 'system', 'text' => sprintf( 'Bạn đã trả %d kim cương. Phiên chat với %s mở trong 1 giờ.', tmdt_editor_connect_fee(), $provider['name'] ), 'time' => '22:15' ),
				array( 'from' => 'me', 'text' => 'Chào bạn, mình có khoảng 20 clip Valorant muốn dựng thành montage 1 phút cho TikTok.', 'time' => '22:16' ),
				array( 'from' => 'them', 'text' => 'Ok bạn. Bạn thích nhịp nhanh hay chậm, có nhạc chọn sẵn chưa?', 'time' => '22:17' ),
				array( 'from' => 'me', 'text' => 'Nhịp nhanh, nhạc bạn chọn giúp mình nhé.', 'time' => '22:18' ),
				array( 'from' => 'them', 'text' => 'Phí dựng mình tính riêng ngoài web nha. Bạn gửi footage qua Google Drive, mình để link nhận ở đây.', 'time' => '22:19' ),
			);
		}

		return array(
			array( 'from' => 'me', 'text' => 'Chào bạn, tối nay khoảng 21h bạn rảnh không?', 'time' => '20:52' ),
			array( 'from' => 'them', 'text' => 'Có nè. Bạn muốn chơi mấy giờ, chơi vui hay leo rank?', 'time' => '20:54' ),
			array( 'from' => 'me', 'text' => 'Leo rank khoảng 2 tiếng nha.', 'time' => '20:55' ),
			array( 'from' => 'them', 'text' => sprintf( 'Ok, %d kim cương/giờ, 2 tiếng là %d. Bạn bấm Thuê trên trang của mình, chọn 2 giờ là mình vào trận luôn.', $provider['price'], $provider['price'] * 2 ), 'time' => '20:56' ),
		);
	}
}

if ( ! function_exists( 'tmdt_demo_provider_stats' ) ) {
	/**
	 * Số liệu minh họa cho Kênh Provider.
	 *
	 * @return array
	 */
	function tmdt_demo_provider_stats() {
		return array(
			'earned_month' => 8640,
			'earned_all'   => 41230,
			'orders_month' => 46,
			'hours_month'  => 72,
			'rating'       => 4.9,
			'reviews'      => 312,
			'reply_time'   => 4,
			'chat_to_paid' => 61,
			'week'         => array( 960, 1320, 720, 1680, 1200, 1920, 840 ),
		);
	}
}

if ( ! function_exists( 'tmdt_demo_provider_inbox' ) ) {
	/**
	 * Hộp tin nhắn khách thuê (minh họa) cho Kênh Provider.
	 *
	 * @return array
	 */
	function tmdt_demo_provider_inbox() {
		return array(
			array( 'name' => 'Gà Mờ Leo Rank', 'text' => 'Tối nay 21h bạn rảnh không?', 'time' => '2 phút', 'unread' => true, 'state' => 'Đang trao đổi' ),
			array( 'name' => 'Bé Mèo Ú', 'text' => 'Mình chờ bạn xong trận nha.', 'time' => '15 phút', 'unread' => true, 'state' => 'Đang chờ' ),
			array( 'name' => 'Rừng Xanh 2k3', 'text' => 'Đã thanh toán 3 giờ.', 'time' => '1 giờ', 'unread' => false, 'state' => 'Đã thanh toán' ),
			array( 'name' => 'Tâm Sự Đêm Khuya', 'text' => 'Cảm ơn bạn, hôm nay vui lắm!', 'time' => 'Hôm qua', 'unread' => false, 'state' => 'Hoàn thành' ),
		);
	}
}

if ( ! function_exists( 'tmdt_demo_profile_stats' ) ) {
	/**
	 * Số liệu minh họa trên đầu trang hồ sơ Provider (theo dõi, người hâm mộ, tỷ lệ hoàn thành).
	 * Tính từ số đánh giá để mỗi Provider có số khác nhau nhưng cố định.
	 *
	 * @param array $p Provider.
	 * @return array
	 */
	function tmdt_demo_profile_stats( $p ) {
		$seed = absint( crc32( $p['name'] ) );

		return array(
			'following' => $seed % 40,
			'fans'      => (int) round( $p['reviews'] * 1.7 ) + $seed % 90,
			'orders'    => max( $p['reviews'], $p['works'] ) + $seed % 60,
			'complete'  => 92 + $seed % 9,
			'joined'    => sprintf( '%02d-%02d-%d', 1 + $seed % 28, 1 + $seed % 12, 2021 + $seed % 5 ),
			'schedule'  => __( 'Thứ 2 đến Chủ nhật', 'woodmart-child' ),
			'hours'     => 0 === $seed % 2 ? '19:00 - 02:00' : '09:00 - 23:30',
		);
	}
}

if ( ! function_exists( 'tmdt_demo_reviews' ) ) {
	/**
	 * Đánh giá minh họa của người thuê (spec mục 4.6: 4 tiêu chí + nhận xét).
	 *
	 * @param array $p Provider.
	 * @return array [ criteria => [ nhãn => sao ], tags => [ nhãn => số lần ], items => [...] ]
	 */
	function tmdt_demo_reviews( $p ) {
		if ( 'editor' === $p['type'] ) {
			$criteria = array( __( 'Chất lượng clip', 'woodmart-child' ) => 5, __( 'Đúng hẹn', 'woodmart-child' ) => 5, __( 'Trao đổi', 'woodmart-child' ) => 5 );
			$tags     = array( 'Dựng mượt' => 41, 'Chọn nhạc hay' => 33, 'Giao đúng hẹn' => 29, 'Sửa nhiệt tình' => 18 );
		} elseif ( 'coach' === $p['type'] ) {
			// Coach không chơi hộ: nhãn nói về chỉ lỗi, giải thích, luyện tập (không dùng "Gánh trận", "Hài hước").
			$criteria = array( __( 'Chuyên môn', 'woodmart-child' ) => 5, __( 'Dễ hiểu', 'woodmart-child' ) => 5, __( 'Thái độ', 'woodmart-child' ) => 5 );
			$tags     = array( 'Chỉ lỗi đúng' => 130, 'Giải thích dễ hiểu' => 118, 'Lên rank thật' => 97, 'Bài tập hợp lý' => 88, 'Kiên nhẫn' => 76, 'Phản hồi nhanh' => 64 );
		} else {
			$criteria = array( __( 'Trình độ', 'woodmart-child' ) => 5, __( 'Thái độ', 'woodmart-child' ) => 5, __( 'Chất giọng', 'woodmart-child' ) => 5 );
			$tags     = array( 'Cao thủ' => 130, 'EQ rất cao' => 118, 'Gánh trận' => 97, 'Phối hợp tốt' => 88, 'Hài hước' => 76, 'Phản hồi nhanh' => 64 );
		}

		$items = array(
			array( 'name' => 'Người dùng ẩn danh', 'time' => '20:09 08-11-2026', 'stars' => 5, 'done' => 1, 'tags' => array( 'Cao thủ', 'EQ rất cao', 'Phản hồi nhanh' ), 'text' => 'Quá tuyệt vời, lần sau thuê tiếp.' ),
			array( 'name' => 'Gà Mờ Leo Rank', 'time' => '15:24 08-11-2026', 'stars' => 5, 'done' => 2, 'tags' => array( 'Gánh trận', 'Phối hợp tốt' ), 'text' => 'Leo được 2 bậc trong tối nay.' ),
			array( 'name' => 'Rừng Xanh 2k3', 'time' => '14:00 07-11-2026', 'stars' => 4, 'done' => 3, 'tags' => array( 'Hài hước' ), 'text' => '' ),
			array( 'name' => 'Người dùng ẩn danh', 'time' => '06:52 05-11-2026', 'stars' => 5, 'done' => 1, 'tags' => array( 'EQ rất cao', 'Hài hước', 'Phản hồi nhanh' ), 'text' => 'Nói chuyện dễ thương, chơi chill.' ),
			array( 'name' => 'Bé Mèo Ú', 'time' => '23:53 29-10-2026', 'stars' => 5, 'done' => 1, 'tags' => array( 'Cao thủ' ), 'text' => 'Đáng tiền.' ),
		);

		if ( 'editor' === $p['type'] ) {
			foreach ( $items as $i => $item ) {
				$items[ $i ]['tags'] = array_slice( array_keys( $tags ), $i % 2, 2 );
			}
		} elseif ( 'coach' === $p['type'] ) {
			$coach_items = array(
				array( array( 'Chỉ lỗi đúng', 'Giải thích dễ hiểu', 'Phản hồi nhanh' ), 'Chỉ ra đúng chỗ mình hay chết, nghe xong là hiểu.' ),
				array( array( 'Lên rank thật', 'Bài tập hợp lý' ), 'Leo được 2 bậc sau 3 buổi luyện cùng.' ),
				array( array( 'Kiên nhẫn' ), '' ),
				array( array( 'Giải thích dễ hiểu', 'Kiên nhẫn', 'Phản hồi nhanh' ), 'Chơi cùng rất nghiêm túc, vừa chơi vừa chỉ.' ),
				array( array( 'Chỉ lỗi đúng' ), 'Đáng tiền.' ),
			);
			foreach ( $items as $i => $item ) {
				$items[ $i ]['tags'] = $coach_items[ $i ][0];
				$items[ $i ]['text'] = $coach_items[ $i ][1];
			}
		}

		return array(
			'criteria' => $criteria,
			'tags'     => $tags,
			'items'    => $items,
		);
	}
}

if ( ! function_exists( 'tmdt_demo_rankings' ) ) {
	/**
	 * Bảng xếp hạng minh họa (spec 4.9: xếp hạng Partner / Coach / Editor theo tháng).
	 * - spend (đại gia): người thuê chi nhiều kim cương nhất; stat = số đơn.
	 * - partner / coach: Provider thật của từng dịch vụ, nhận nhiều kim cương nhất.
	 *   stat = số giờ chơi (Partner), số buổi (Coach); kim cương = stat × giá.
	 * - editor: xếp theo số lượt kết nối (stat), amount = 0 vì phí kết nối thuộc về nền tảng,
	 *   Editor không nhận kim cương trên web (spec 4.4, 5); phí dựng hai bên tự thỏa thuận ngoài web.
	 * Kỳ: week (tuần này), month (tháng này), last (tháng trước).
	 *
	 * @return array [ board => [ period => [ [ name, amount, stat, provider|null ] ] ] ]
	 */
	function tmdt_demo_rankings() {
		$users = array( 'Hứa Mộc', 'Gà Mờ Leo Rank', 'Minh An', 'NBKT', '52Hz', 'Rừng Xanh 2k3', 'Bé Mèo Ú', 'Tâm Sự Đêm Khuya', 'Đức Gaming', 'Đậu Hũ' );

		$periods = array(
			'week'  => 1,
			'month' => 3.6,
			'last'  => 4.3,
		);

		$sort = function ( $a, $b ) {
			return array( $b['amount'], $b['stat'] ) <=> array( $a['amount'], $a['stat'] );
		};

		$out = array( 'spend' => array() );
		$pro = array();
		foreach ( array( 'partner', 'coach', 'editor' ) as $type ) {
			$out[ $type ] = array();
			$pro[ $type ] = tmdt_get_providers( $type );
		}

		foreach ( $periods as $key => $factor ) {
			$shift = array_search( $key, array_keys( $periods ), true );
			$list  = array();

			foreach ( $users as $i => $name ) {
				$list[] = array(
					'name'     => $name,
					'amount'   => (int) round( ( 1800 - 150 * $i ) * $factor * ( 1 + ( ( $i + $shift ) % 3 ) * 0.04 ) ),
					'stat'     => (int) round( ( 14 - $i ) * $factor * ( 1 + ( ( $i + $shift ) % 2 ) * 0.1 ) ),
					'provider' => null,
				);
			}
			usort( $list, $sort );
			$out['spend'][ $key ] = $list;

			foreach ( $pro as $type => $items ) {
				$list = array();
				foreach ( $items as $i => $p ) {
					$base = 'editor' === $type ? 3 + $p['reviews'] * 0.08 : 6 + $p['reviews'] * 0.12;
					$stat = max( 1, (int) round( $base * $factor * ( 1 + ( ( $i + $shift ) % 4 ) * 0.09 ) ) );

					$list[] = array(
						'name'     => $p['name'],
						'amount'   => 'editor' === $type ? 0 : $stat * (int) $p['price'],
						'stat'     => $stat,
						'provider' => $p,
					);
				}
				usort( $list, $sort );
				$out[ $type ][ $key ] = array_slice( $list, 0, 10 );
			}
		}

		return $out;
	}
}

if ( ! function_exists( 'tmdt_demo_ticker' ) ) {
	/**
	 * Dòng chạy "vừa thuê" trên trang chủ (minh họa), dựng từ Provider thật.
	 *
	 * @return array [ [ who, provider, hours, amount ] ]
	 */
	function tmdt_demo_ticker() {
		$who  = array( 'Gà Mờ Leo Rank', 'Người dùng ẩn danh', 'Bé Mèo Ú', 'Rừng Xanh 2k3', 'Tâm Sự Đêm Khuya', 'Minh An' );
		$pros = array_merge( tmdt_get_providers( 'partner', array( 'limit' => 4 ) ), tmdt_get_providers( 'coach', array( 'limit' => 2 ) ) );
		$out  = array();

		foreach ( $pros as $i => $p ) {
			$hours = 1 + $i % 3;
			$out[] = array(
				'who'      => $who[ $i % count( $who ) ],
				'provider' => $p,
				'hours'    => $hours,
				'amount'   => $p['price'] * $hours,
			);
		}

		return $out;
	}
}

/*
 * Khu tài khoản (trang 10–17, thêm 17/11/2026): số liệu minh họa riêng cho tài khoản, ví, đơn.
 */

if ( ! function_exists( 'tmdt_demo_account' ) ) {
	/**
	 * Thông tin thêm của người dùng minh họa (spec mục 4.1): điện thoại, ngôn ngữ, múi giờ,
	 * các dịch vụ Provider đã đăng ký và trạng thái duyệt.
	 *
	 * @return array
	 */
	function tmdt_demo_account() {
		return array(
			'phone'          => '0912 345 678',
			'phone_verified' => false,
			'language'       => 'vi',
			'timezone'       => 'Asia/Ho_Chi_Minh',
			// Dịch vụ Provider: approved | pending | none.
			'services'       => array(
				'partner' => 'approved',
				'coach'   => 'pending',
				'editor'  => 'none',
			),
			'accepting'      => true,
		);
	}
}

if ( ! function_exists( 'tmdt_demo_income_by_service' ) ) {
	/**
	 * Thu nhập tháng này của Provider theo dịch vụ (minh họa, cộng lại bằng tmdt_demo_provider_stats()).
	 * Editor không có thu nhập trên web: phí kết nối thuộc về nền tảng (spec mục 4.4, 5).
	 *
	 * @return array [ service => [ diamonds, hours, orders ] ]
	 */
	function tmdt_demo_income_by_service() {
		return array(
			'partner' => array( 'diamonds' => 6240, 'hours' => 52, 'orders' => 38 ),
			'coach'   => array( 'diamonds' => 2400, 'hours' => 20, 'orders' => 8 ),
			'editor'  => array( 'diamonds' => 0, 'hours' => 0, 'orders' => 0 ),
		);
	}
}

if ( ! function_exists( 'tmdt_demo_ledger' ) ) {
	/**
	 * Sổ giao dịch ví cho trang Ví và Lịch sử ví: như tmdt_demo_transactions() nhưng có thêm dịch vụ
	 * (partner | coach | editor | '') và các lần nhận kim cương của Provider (type receive).
	 *
	 * @return array
	 */
	function tmdt_demo_ledger() {
		return array(
			array( 'date' => '12/11/2026 23:10', 'type' => 'receive', 'service' => 'partner', 'title' => 'Nhận từ Rừng Xanh 2k3 · 3 giờ', 'amount' => 360, 'note' => 'Đơn #DH10490' ),
			array( 'date' => '12/11/2026 21:40', 'type' => 'spend', 'service' => 'partner', 'title' => 'Thuê Mây Lười · 2 giờ', 'amount' => -240, 'note' => 'Đơn #DH10482' ),
			array( 'date' => '12/11/2026 20:05', 'type' => 'topup', 'service' => '', 'title' => 'Nạp qua QR (VietQR)', 'amount' => 1910, 'note' => '500.000đ · gói Bonus' ),
			array( 'date' => '11/11/2026 22:15', 'type' => 'spend', 'service' => 'editor', 'title' => 'Kết nối Editor Kai Montage', 'amount' => -15, 'note' => 'Phiên chat 1 giờ' ),
			array( 'date' => '11/11/2026 19:00', 'type' => 'receive', 'service' => 'partner', 'title' => 'Nhận từ Bé Mèo Ú · 1 giờ', 'amount' => 120, 'note' => 'Đơn #DH10455' ),
			array( 'date' => '10/11/2026 19:30', 'type' => 'spend', 'service' => 'coach', 'title' => 'Thuê Coach Thảo Vy · 1 giờ', 'amount' => -300, 'note' => 'Đơn #DH10377' ),
			array( 'date' => '09/11/2026 23:00', 'type' => 'refund', 'service' => 'partner', 'title' => 'Hoàn 100% đơn #DH10301', 'amount' => 180, 'note' => 'Partner hủy đơn' ),
			array( 'date' => '09/11/2026 21:10', 'type' => 'spend', 'service' => 'partner', 'title' => 'Thuê Vy Jett · 1 giờ', 'amount' => -180, 'note' => 'Đơn #DH10301' ),
			array( 'date' => '08/11/2026 18:45', 'type' => 'topup', 'service' => '', 'title' => 'Nạp qua thẻ ATM', 'amount' => 755, 'note' => '200.000đ' ),
		);
	}
}

if ( ! function_exists( 'tmdt_demo_account_orders' ) ) {
	/**
	 * Đơn cho trang Lịch sử đặt đơn: tmdt_demo_orders() thêm một đơn chờ nhận và một phiên kết nối Editor đang mở.
	 * Editor: chat_open (phiên 1 giờ còn hiệu lực) hoặc completed (phiên đã đóng).
	 *
	 * @return array
	 */
	function tmdt_demo_account_orders() {
		$orders = tmdt_demo_orders();

		array_unshift(
			$orders,
			array( 'code' => 'KN20171', 'provider' => '', 'service' => 'editor', 'hours' => 0, 'total' => tmdt_editor_connect_fee(), 'date' => '13/11/2026 20:30', 'status' => 'chat_open', 'reviewed' => false, 'left' => 42 ),
			array( 'code' => 'DH10501', 'provider' => '', 'service' => 'partner', 'hours' => 2, 'total' => 0, 'date' => '13/11/2026 20:05', 'status' => 'paid', 'reviewed' => false )
		);

		return $orders;
	}
}
