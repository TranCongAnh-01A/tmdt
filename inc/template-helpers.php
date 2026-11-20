<?php
/**
 * Hàm hỗ trợ cho các template giao diện GGStudio (giao diện v2, bố cục tham khảo PlayDuo).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_brand_name' ) ) {
	/**
	 * Tên thương hiệu. Sửa trong Giao diện → Tùy biến → GGStudio.
	 *
	 * @return string
	 */
	function tmdt_brand_name() {
		return (string) tmdt_option( 'tmdt_brand' );
	}
}

if ( ! function_exists( 'tmdt_logo' ) ) {
	/**
	 * Logo + tên thương hiệu, có link về trang chủ.
	 * Ảnh logo chọn ở Giao diện → Tùy biến → Nhận diện site → Logo; chưa có thì dùng chữ cái đầu của tên.
	 *
	 * @param bool $light true: chữ trắng (chân trang).
	 * @return string
	 */
	function tmdt_logo( $light = false ) {
		$name    = tmdt_brand_name();
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$img     = $logo_id ? wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'tmdt-logo__img', 'alt' => '' ) ) : '';
		$mark    = $img ? $img : '<span class="tmdt-logo__mark" aria-hidden="true">' . esc_html( mb_substr( $name, 0, 1 ) ) . '</span>';

		return '<a class="tmdt-logo' . ( $light ? ' tmdt-logo--light' : '' ) . '" href="' . esc_url( home_url( '/' ) ) . '">' . $mark . '<span class="tmdt-logo__text">' . esc_html( $name ) . '</span></a>';
	}
}

if ( ! function_exists( 'tmdt_is_app_page' ) ) {
	/**
	 * Trang hiện tại có dùng giao diện GGStudio không: trang chủ, hồ sơ Provider
	 * và mọi Trang gán template trong page-templates/.
	 *
	 * @return bool
	 */
	function tmdt_is_app_page() {
		if ( is_front_page() || is_singular( 'tmdt_provider' ) || is_search() || is_404() ) {
			return true;
		}

		return is_page() && 0 === strpos( (string) get_page_template_slug(), 'page-templates/template-' );
	}
}

add_filter(
	'body_class',
	function ( $classes ) {
		if ( tmdt_is_app_page() ) {
			$classes[] = 'tmdt-app';
		}
		return $classes;
	}
);

if ( ! function_exists( 'tmdt_url' ) ) {
	/**
	 * Đường dẫn tới một màn hình: tìm Trang trong admin theo đường dẫn tĩnh (slug).
	 * Đổi slug của trang trong admin thì sửa bảng dưới đây cho khớp.
	 *
	 * @param string $screen Tên màn hình.
	 * @return string
	 */
	function tmdt_url( $screen ) {
		static $cache = array();

		$slugs = array(
			'partners'       => 'thue-player',
			'coaches'        => 'thue-coach',
			'editors'        => 'dich-vu-editor',
			'ranking'        => 'bang-xep-hang',
			'topup'          => 'nap-kim-cuong',
			'wallet'         => 'vi',
			'wallet_history' => 'lich-su-vi',
			'chat'           => 'tin-nhan',
			'login'          => 'dang-nhap',
			'register'       => 'dang-ky',
			'apply'          => 'dang-ky-provider',
			'dashboard'      => 'kenh-provider',
			'provider_profile' => 'ho-so-provider',
			'orders'         => 'don-cua-toi',
			'profile'        => 'thong-tin-ca-nhan',
			'following'      => 'theo-doi',
			'support'        => 'ho-tro',
			'terms'          => 'dieu-khoan',
			'privacy'        => 'chinh-sach-bao-mat',
			'rules'          => 'quy-tac-cong-dong',
		);

		if ( ! isset( $slugs[ $screen ] ) ) {
			return home_url( '/' );
		}

		if ( ! isset( $cache[ $screen ] ) ) {
			$page             = get_page_by_path( $slugs[ $screen ] );
			$cache[ $screen ] = $page ? get_permalink( $page ) : home_url( '/' . $slugs[ $screen ] . '/' );
		}

		return $cache[ $screen ];
	}
}

if ( ! function_exists( 'tmdt_icon' ) ) {
	/**
	 * Icon SVG nét (24x24).
	 *
	 * @param string $name Tên icon.
	 * @param int    $size Kích thước px.
	 * @return string
	 */
	function tmdt_icon( $name, $size = 20 ) {
		$paths = array(
			'home'     => '<path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
			'gem'      => '<path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20M9 3 7 9l5 12 5-12-2-6"/>',
			'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
			'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
			'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
			'message'  => '<path d="M21 12a8 8 0 0 1-11.8 7L4 20l1.1-4.6A8 8 0 1 1 21 12z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/>',
			'shield'   => '<path d="M12 3 4 6v6c0 4.5 3.2 7.9 8 9 4.8-1.1 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
			'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17.5" cy="9" r="2.5"/><path d="M17 14.5a5 5 0 0 1 4.5 5"/>',
			'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
			'target'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
			'play'     => '<path d="M8 5.5v13l11-6.5z"/>',
			'film'     => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 4v16M16 4v16M3 9h5M3 15h5M16 9h5M16 15h5"/>',
			'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
			'trophy'   => '<path d="M8 4h8v6a4 4 0 0 1-8 0z"/><path d="M8 6H4v1a4 4 0 0 0 4 4M16 6h4v1a4 4 0 0 1-4 4M12 14v4M8 21h8M9 18h6"/>',
			'wallet'   => '<path d="M3 7a2 2 0 0 1 2-2h13v4"/><path d="M3 7v11a2 2 0 0 0 2 2h15V9H5a2 2 0 0 1-2-2z"/><path d="M16 14.5h.5"/>',
			'plus'     => '<path d="M12 5v14M5 12h14"/>',
			'heart'    => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
			'list'     => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
			'receipt'  => '<path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
			'game'     => '<rect x="2" y="7" width="20" height="11" rx="5"/><path d="M7 11v3M5.5 12.5h3M15 12h.01M18 13h.01"/>',
			'history'  => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
			'grid'     => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
			'chevron'  => '<path d="m9 6 6 6-6 6"/>',
			'chevleft' => '<path d="m15 6-6 6 6 6"/>',
			'caret'    => '<path d="m6 15 6-6 6 6"/>',
			'send'     => '<path d="M21 3 10 14"/><path d="m21 3-7 18-4-7-7-4z"/>',
			'image'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/>',
			'smile'    => '<circle cx="12" cy="12" r="9"/><path d="M8.5 14a4 4 0 0 0 7 0M9 9.5h.01M15 9.5h.01"/>',
			'more'     => '<path d="M5 12h.01M12 12h.01M19 12h.01"/>',
			'filter'   => '<path d="M3 5h18l-7 8v6l-4 2v-8z"/>',
			'flame'    => '<path d="M12 21a7 7 0 0 0 7-7c0-4-3-6-4-10-2 2-3 4-3 6-1-1-2-2-2-4-3 3-5 5-5 8a7 7 0 0 0 7 7z"/>',
			'monitor'  => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',
			'phone'    => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
			'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
			'mic'      => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/>',
			'logout'   => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h11"/>',
			'settings' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/>',
			'check'    => '<path d="m5 12 5 5 9-10"/>',
			'coin'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.5h4a1.5 1.5 0 0 1 0 3h-3a1.5 1.5 0 0 0 0 3h4"/>',
			'crown'    => '<path d="m3 8 4.5 4L12 5l4.5 7L21 8l-2 11H5z"/>',
			'bolt'     => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
			'bell'     => '<path d="M6 16v-5a6 6 0 0 1 12 0v5l2 2H4z"/><path d="M10 21h4"/>',
			'chart'    => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 6-7"/>',
			'clapper'  => '<path d="M4 10h16v10H4z"/><path d="m4 10-.6-3.2L19 4l.6 3.2zM8.5 6.2l2.2 3.1M13.5 5.3l2.2 3.1"/>',
			'gift'     => '<rect x="3" y="8" width="18" height="5" rx="1"/><path d="M5 13v8h14v-8M12 8v13M12 8S10 3 7.5 4.5 9 8 12 8zM12 8s2-5 4.5-3.5S15 8 12 8z"/>',
			'cap'      => '<path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5M22 9v6"/>',
			'discord'  => '<path d="M8 7a14 14 0 0 1 8 0l1.5-1.5A15 15 0 0 1 21 17a9 9 0 0 1-4 2l-1-2M8 7 6.5 5.5A15 15 0 0 0 3 17a9 9 0 0 0 4 2l1-2M7 16.5a11 11 0 0 0 10 0"/><circle cx="9" cy="12.5" r="1"/><circle cx="15" cy="12.5" r="1"/>',
			'facebook' => '<path d="M15 3h-2.5A3.5 3.5 0 0 0 9 6.5V10H6.5v3.5H9V21h3.5v-7.5H15l.5-3.5h-3V7a1 1 0 0 1 1-1H15z"/>',
			'tiktok'   => '<path d="M14 3v12a4 4 0 1 1-4-4"/><path d="M14 3a5 5 0 0 0 5 5"/>',
			'youtube'  => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3z"/>',
			'google'   => '<path d="M20.5 12.2c0-.6-.1-1.2-.2-1.7H12v3.3h4.8a4.1 4.1 0 0 1-1.8 2.7"/><path d="M15 16.5A6 6 0 1 1 16 7.6"/>',
			'eye'      => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
			'eye-off'  => '<path d="M10.6 5.1A10 10 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-2.2 3.1M6.6 6.6A17 17 0 0 0 2 12s3.6 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2M3 3l18 18"/>',
			'alert'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5M12 16.5h.01"/>',
		);

		if ( ! isset( $paths[ $name ] ) ) {
			return '';
		}

		$size = absint( $size );

		return '<svg class="tmdt-icon tmdt-icon--' . esc_attr( $name ) . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}
}

if ( ! function_exists( 'tmdt_initials' ) ) {
	/**
	 * 1-2 chữ cái đầu của tên (avatar thay thế khi chưa có ảnh).
	 *
	 * @param string $name Tên.
	 * @return string
	 */
	function tmdt_initials( $name ) {
		$words = array_slice( array_filter( preg_split( '/\s+/u', trim( $name ) ) ), -2 );
		$out   = '';

		foreach ( $words as $word ) {
			$out .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
		}

		return $out;
	}
}

if ( ! function_exists( 'tmdt_photo' ) ) {
	/**
	 * Ảnh của Provider trong một khung.
	 * Ảnh có meta _tmdt_focus (ảnh minh họa toàn thân) được phóng to và căn theo khuôn mặt;
	 * ảnh thường thì cắt vừa khung; chưa có ảnh thì hiện chữ cái đầu.
	 *
	 * @param array  $provider Dữ liệu Provider (cần name, thumb_id).
	 * @param string $class    Class của khung: tmdt-photo--card | tmdt-photo--wide | tmdt-avatar ...
	 * @param bool   $decor    true nếu tên đã hiện ngay cạnh ảnh.
	 * @return string
	 */
	function tmdt_photo( $provider, $class = 'tmdt-avatar', $decor = true ) {
		$thumb_id = isset( $provider['thumb_id'] ) ? (int) $provider['thumb_id'] : 0;
		$src      = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : '';

		if ( ! $src ) {
			return '<span class="tmdt-photo tmdt-photo--empty ' . esc_attr( $class ) . '" aria-hidden="true">' . esc_html( tmdt_initials( $provider['name'] ) ) . '</span>';
		}

		/* translators: %s: tên Provider */
		$alt   = $decor ? '' : sprintf( __( 'Ảnh của %s', 'woodmart-child' ), $provider['name'] );
		$focus = get_post_meta( $thumb_id, '_tmdt_focus', true );
		$style = '';

		if ( is_array( $focus ) && isset( $focus['fx'], $focus['fy'] ) ) {
			$style = sprintf(
				'--fx: %d%%; --fy: %d%%; --z: %s',
				$focus['fx'],
				$focus['fy'],
				isset( $focus['z'] ) ? (float) $focus['z'] : 1
			);
		} else {
			$class .= ' tmdt-photo--cover';
		}

		return '<span class="tmdt-photo ' . esc_attr( $class ) . '" style="' . esc_attr( $style ) . '"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async"></span>';
	}
}

if ( ! function_exists( 'tmdt_diamonds' ) ) {
	/**
	 * Số kim cương kèm icon.
	 *
	 * @param int $amount Số kim cương.
	 * @param int $size   Kích thước icon.
	 * @return string
	 */
	function tmdt_diamonds( $amount, $size = 16 ) {
		return '<span class="tmdt-gem">' . tmdt_icon( 'gem', $size ) . '<span>' . esc_html( number_format_i18n( $amount ) ) . '</span></span>';
	}
}

if ( ! function_exists( 'tmdt_service_label' ) ) {
	/**
	 * Tên hiển thị của loại dịch vụ.
	 *
	 * @param string $type partner | coach | editor.
	 * @return string
	 */
	function tmdt_service_label( $type ) {
		$labels = array(
			'partner' => __( 'Player', 'woodmart-child' ),
			'coach'   => __( 'Coach', 'woodmart-child' ),
			'editor'  => __( 'Editor', 'woodmart-child' ),
		);

		return isset( $labels[ $type ] ) ? $labels[ $type ] : $type;
	}
}

if ( ! function_exists( 'tmdt_price_html' ) ) {
	/**
	 * Giá của Provider: Player/Coach theo giờ, Editor theo phí kết nối.
	 *
	 * @param array $p Provider.
	 * @return string
	 */
	function tmdt_price_html( $p ) {
		if ( 'editor' === $p['type'] ) {
			return tmdt_diamonds( tmdt_editor_connect_fee() ) . '<small>' . esc_html__( '/lần kết nối', 'woodmart-child' ) . '</small>';
		}

		return tmdt_diamonds( $p['price'] ) . '<small>' . esc_html__( '/giờ', 'woodmart-child' ) . '</small>';
	}
}

if ( ! function_exists( 'tmdt_chat_url' ) ) {
	/**
	 * Đường dẫn mở cuộc trò chuyện với một Provider (trang Tin nhắn, ?voi=<slug>).
	 *
	 * @param array $provider Provider.
	 * @return string
	 */
	function tmdt_chat_url( $provider ) {
		$slug = isset( $provider['id'] ) ? get_post_field( 'post_name', $provider['id'] ) : '';
		return $slug ? add_query_arg( 'voi', $slug, tmdt_url( 'chat' ) ) : tmdt_url( 'chat' );
	}
}

if ( ! function_exists( 'tmdt_game_icon_url' ) ) {
	/**
	 * Địa chỉ ảnh icon của game (ảnh trong Thư viện, ID lưu ở meta "tmdt_icon" của game).
	 *
	 * @param string $slug Slug game.
	 * @return string Rỗng nếu game chưa có icon.
	 */
	function tmdt_game_icon_url( $slug ) {
		static $cache = array();

		if ( ! isset( $cache[ $slug ] ) ) {
			$cache[ $slug ] = '';
			$term           = get_term_by( 'slug', $slug, 'tmdt_game' );
			$icon_id        = $term ? (int) get_term_meta( $term->term_id, 'tmdt_icon', true ) : 0;

			if ( $icon_id ) {
				$url            = wp_get_attachment_image_url( $icon_id, 'thumbnail' );
				$cache[ $slug ] = $url ? $url : '';
			}
		}

		return $cache[ $slug ];
	}
}

if ( ! function_exists( 'tmdt_game_tile' ) ) {
	/**
	 * Ô vuông nhỏ đại diện cho game: icon game nếu có, không thì tên viết tắt trên nền màu riêng.
	 *
	 * @param string $slug  Slug game.
	 * @param string $short Tên viết tắt.
	 * @return string
	 */
	function tmdt_game_tile( $slug, $short ) {
		$icon = tmdt_game_icon_url( $slug );

		if ( $icon ) {
			return '<span class="tmdt-gtile tmdt-gtile--img" aria-hidden="true"><img src="' . esc_url( $icon ) . '" alt="" loading="lazy" decoding="async"></span>';
		}

		$hue = absint( crc32( $slug ) ) % 360;
		return '<span class="tmdt-gtile" style="--gh: ' . (int) $hue . '" aria-hidden="true">' . esc_html( mb_substr( $short, 0, 4 ) ) . '</span>';
	}
}

if ( ! function_exists( 'tmdt_game_groups' ) ) {
	/**
	 * Nhóm game cho cột trái: "Hot" (nhiều Provider nhất) + mỗi game cha (vd Game PC, Game Mobile)
	 * trong Provider → Game. Game cha chỉ để nhóm, không gắn cho Provider.
	 *
	 * @return array [ [ 'title', 'icon', 'games' => [ slug => [ name, short ] ] ] ]
	 */
	function tmdt_game_groups() {
		$terms = get_terms(
			array(
				'taxonomy'   => 'tmdt_game',
				'hide_empty' => false,
				'orderby'    => 'term_id',
			)
		);

		if ( is_wp_error( $terms ) || ! $terms ) {
			return array();
		}

		$parents  = array();
		$children = array();

		foreach ( $terms as $term ) {
			if ( $term->parent ) {
				$children[ $term->parent ][] = $term;
			}
		}

		foreach ( $terms as $term ) {
			if ( ! $term->parent && isset( $children[ $term->term_id ] ) ) {
				$parents[] = $term;
			}
		}

		$leaf = array_filter(
			$terms,
			function ( $t ) use ( $children ) {
				return ! isset( $children[ $t->term_id ] );
			}
		);

		$pack = function ( $list ) {
			$out = array();
			foreach ( $list as $t ) {
				$out[ $t->slug ] = array(
					'name'  => $t->name,
					'short' => '' !== trim( $t->description ) ? trim( $t->description ) : strtoupper( $t->slug ),
					'count' => (int) $t->count,
				);
			}
			return $out;
		};

		$hot = $leaf;
		usort(
			$hot,
			function ( $a, $b ) {
				return $b->count <=> $a->count;
			}
		);

		$groups = array(
			array(
				'title' => __( 'Hot', 'woodmart-child' ),
				'icon'  => 'flame',
				'games' => $pack( array_slice( $hot, 0, 6 ) ),
			),
		);

		foreach ( $parents as $parent ) {
			$groups[] = array(
				'title' => $parent->name,
				'icon'  => false !== stripos( $parent->slug, 'mobile' ) ? 'phone' : 'monitor',
				'games' => $pack( $children[ $parent->term_id ] ),
			);
		}

		if ( ! $parents ) {
			$groups[] = array(
				'title' => __( 'Tất cả game', 'woodmart-child' ),
				'icon'  => 'grid',
				'games' => $pack( $leaf ),
			);
		}

		return $groups;
	}
}

if ( ! function_exists( 'tmdt_menu_tree' ) ) {
	/**
	 * Menu có cấp cha/con (dùng cho Menu tài khoản). Mục cấp 1 là nhóm, mục cấp 2 là trang.
	 *
	 * @param string $location Vị trí menu.
	 * @return array [ [ title, url, current, children => [ [ title, url, current ] ] ] ]
	 */
	function tmdt_menu_tree( $location ) {
		$locations = get_nav_menu_locations();

		if ( empty( $locations[ $location ] ) ) {
			return array();
		}

		$items = wp_get_nav_menu_items( $locations[ $location ] );

		if ( ! $items ) {
			return array();
		}

		$current = is_singular() ? get_queried_object_id() : 0;
		$tree    = array();

		foreach ( $items as $item ) {
			$node = array(
				'title'    => $item->title,
				'url'      => $item->url,
				'current'  => 'post_type' === $item->type && (int) $item->object_id === (int) $current,
				'children' => array(),
			);

			if ( ! $item->menu_item_parent ) {
				$tree[ $item->ID ] = $node;
			} elseif ( isset( $tree[ $item->menu_item_parent ] ) ) {
				$tree[ $item->menu_item_parent ]['children'][] = $node;
			}
		}

		return array_values( $tree );
	}
}

if ( ! function_exists( 'tmdt_menu_icon' ) ) {
	/**
	 * Chọn icon cho một mục menu dựa vào đường dẫn (không bắt buộc, chỉ để trang trí).
	 *
	 * @param string $url Đường dẫn của mục menu.
	 * @return string Tên icon.
	 */
	function tmdt_menu_icon( $url ) {
		$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
		$map  = array(
			''                  => 'home',
			'thue-player'      => 'users',
			'thue-coach'        => 'target',
			'dich-vu-editor'    => 'film',
			'bang-xep-hang'     => 'trophy',
			'kenh-provider'     => 'grid',
			'thong-tin-ca-nhan' => 'user',
			'theo-doi'          => 'heart',
			'don-cua-toi'       => 'receipt',
			'dang-ky-provider'  => 'game',
			'vi'                => 'wallet',
			'lich-su-vi'        => 'history',
			'nap-kim-cuong'     => 'gem',
			'tin-nhan'          => 'message',
		);

		return isset( $map[ $path ] ) ? $map[ $path ] : 'chevron';
	}
}

if ( ! function_exists( 'tmdt_demo_gallery' ) ) {
	/**
	 * Ảnh minh họa cho phần "Ảnh" trên hồ sơ Provider: ảnh của Provider + các ảnh minh họa khác
	 * trong Thư viện (ảnh do script tạo, có meta _tmdt_focus). Khi có chức năng thật, Provider tự tải ảnh lên.
	 *
	 * @param array $provider Provider.
	 * @param int   $limit    Số ảnh tối đa.
	 * @return array Danh sách ID ảnh.
	 */
	function tmdt_demo_gallery( $provider, $limit = 5 ) {
		$ids = $provider['thumb_id'] ? array( (int) $provider['thumb_id'] ) : array();

		$more = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => $limit + 1,
				'fields'         => 'ids',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => '_tmdt_seed',
						'value'   => 'zzz-',
						'compare' => 'LIKE',
					),
				),
				'orderby'        => 'ID',
				'order'          => 'DESC',
			)
		);

		foreach ( $more as $id ) {
			if ( ! in_array( (int) $id, $ids, true ) ) {
				$ids[] = (int) $id;
			}
		}

		return array_slice( $ids, 0, $limit );
	}
}

if ( ! function_exists( 'tmdt_seed_media' ) ) {
	/**
	 * ID các file trong Thư viện theo mã _tmdt_seed (giữ đúng thứ tự, bỏ mã chưa có).
	 * Dùng cho ảnh minh chứng rank và video / ảnh sản phẩm mẫu (tools/seed-proof-works.php).
	 *
	 * @param string[] $seeds Mã.
	 * @return int[]
	 */
	function tmdt_seed_media( $seeds ) {
		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => count( $seeds ),
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => '_tmdt_seed',
						'value'   => $seeds,
						'compare' => 'IN',
					),
				),
			)
		);
		$by = array();
		foreach ( $found as $post ) {
			$by[ get_post_meta( $post->ID, '_tmdt_seed', true ) ] = (int) $post->ID;
		}
		$out = array();
		foreach ( $seeds as $seed ) {
			if ( isset( $by[ $seed ] ) ) {
				$out[] = $by[ $seed ];
			}
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_provider_gallery' ) ) {
	/**
	 * Ảnh của riêng một Provider: ảnh đại diện + ảnh trong Thư viện đã đính kèm vào Provider đó
	 * (Thư viện → chế độ danh sách → Đính kèm). Không lấy ảnh của người khác.
	 *
	 * @param array $provider Provider đã format.
	 * @param int   $limit    Số ảnh tối đa.
	 * @return int[] ID ảnh.
	 */
	function tmdt_provider_gallery( $provider, $limit = 5 ) {
		$ids = $provider['thumb_id'] ? array( (int) $provider['thumb_id'] ) : array();

		$attached = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_mime_type' => 'image',
				'post_status'    => 'inherit',
				'post_parent'    => (int) $provider['id'],
				'posts_per_page' => $limit + 1,
				'fields'         => 'ids',
				'orderby'        => 'menu_order ID',
				'order'          => 'ASC',
			)
		);

		foreach ( $attached as $id ) {
			if ( ! in_array( (int) $id, $ids, true ) ) {
				$ids[] = (int) $id;
			}
		}

		return array_slice( $ids, 0, $limit );
	}
}

if ( ! function_exists( 'tmdt_all_providers' ) ) {
	/**
	 * Provider của cả 3 dịch vụ, sắp xếp theo một tiêu chí.
	 *
	 * @param string $sort  rating | reviews | newest.
	 * @param int    $limit Số lượng (0 = tất cả).
	 * @return array
	 */
	function tmdt_all_providers( $sort = 'rating', $limit = 0 ) {
		$list = array_merge( tmdt_get_providers( 'partner' ), tmdt_get_providers( 'coach' ), tmdt_get_providers( 'editor' ) );

		$sorters = array(
			'rating'  => function ( $a, $b ) {
				return array( $b['rating'], $b['reviews'] ) <=> array( $a['rating'], $a['reviews'] );
			},
			'reviews' => function ( $a, $b ) {
				return $b['reviews'] <=> $a['reviews'];
			},
			'newest'  => function ( $a, $b ) {
				return $b['id'] <=> $a['id'];
			},
		);

		if ( isset( $sorters[ $sort ] ) ) {
			usort( $list, $sorters[ $sort ] );
		}

		return $limit > 0 ? array_slice( $list, 0, $limit ) : $list;
	}
}

if ( ! function_exists( 'tmdt_site_stats' ) ) {
	/**
	 * Số liệu tổng của nền tảng, tính từ dữ liệu trong admin: số Provider, điểm trung bình, số game.
	 *
	 * @return array providers, rating, games
	 */
	function tmdt_site_stats() {
		$list   = tmdt_all_providers();
		$rated  = array_filter(
			$list,
			function ( $p ) {
				return $p['reviews'] > 0;
			}
		);
		$total  = array_sum( wp_list_pluck( $rated, 'rating' ) );
		$groups = tmdt_game_groups();
		$games  = array();

		foreach ( array_slice( $groups, 1 ) as $group ) {
			$games += $group['games'];
		}

		return array(
			'providers' => count( $list ),
			'rating'    => $rated ? round( $total / count( $rated ), 2 ) : 0,
			'games'     => count( $games ),
		);
	}
}

if ( ! function_exists( 'tmdt_service_stats' ) ) {
	/**
	 * Số liệu từng dịch vụ cho 3 ô "dịch vụ" ở trang chủ: số người, số người online, giá từ (Player, Coach)
	 * hoặc phí kết nối (Editor). Tính từ dữ liệu trong admin và Tùy biến.
	 *
	 * @return array partner|coach|editor => [ count, online, from, verified ]
	 */
	function tmdt_service_stats() {
		$out = array();

		foreach ( array( 'partner', 'coach', 'editor' ) as $type ) {
			$list   = tmdt_get_providers( $type );
			$prices = array_filter( wp_list_pluck( $list, 'price' ) );

			$out[ $type ] = array(
				'count'    => count( $list ),
				'online'   => count(
					array_filter(
						$list,
						function ( $p ) {
							return $p['online'];
						}
					)
				),
				'from'     => 'editor' === $type ? tmdt_editor_connect_fee() : ( $prices ? min( $prices ) : 0 ),
				'verified' => count(
					array_filter(
						$list,
						function ( $p ) {
							return $p['verified'];
						}
					)
				),
			);
		}

		return $out;
	}
}

if ( ! function_exists( 'tmdt_home_ranking' ) ) {
	/**
	 * Top 3 mỗi dịch vụ cho khối "Bảng xếp hạng tháng" ở trang chủ. Lấy đúng số liệu "Tháng này" của trang
	 * Bảng xếp hạng (tmdt_demo_rankings()) để hai nơi luôn khớp nhau và cùng con số chính:
	 * Player, Coach theo kim cương nhận được; Editor theo lượt kết nối (Editor không nhận kim cương trên web).
	 *
	 * @return array partner|coach|editor => [ [ provider, metric ] ]
	 */
	function tmdt_home_ranking() {
		$data = tmdt_demo_rankings();
		$out  = array();

		foreach ( array( 'partner', 'coach', 'editor' ) as $type ) {
			$out[ $type ] = array();

			foreach ( array_slice( $data[ $type ]['month'], 0, 3 ) as $row ) {
				if ( 'editor' === $type ) {
					/* translators: %s: số lượt kết nối */
					$noop   = _n_noop( '%s lượt kết nối', '%s lượt kết nối', 'woodmart-child' );
					$metric = esc_html( sprintf( translate_nooped_plural( $noop, $row['stat'], 'woodmart-child' ), number_format_i18n( $row['stat'] ) ) );
				} else {
					$metric = tmdt_diamonds( $row['amount'], 13 );
				}
				$out[ $type ][] = array(
					'provider' => $row['provider'],
					'metric'   => $metric,
				);
			}
		}

		return $out;
	}
}

if ( ! function_exists( 'tmdt_home_lists' ) ) {
	/**
	 * Danh sách Provider cho các khối trang chủ, tính một lần cho cả trang để mỗi người chỉ xuất hiện
	 * một lần (trừ bảng xếp hạng), dù các khối được sắp xếp thế nào:
	 * - featured: 4 người điểm cao nhất của mỗi bộ lọc (Tất cả / Player / Coach / Editor), mỗi thẻ ghi thuộc bộ lọc nào;
	 * - editors: 5 Editor được thuê nhiều chưa có ở "Nổi bật";
	 * - online: người đang online chưa có ở hai khối trên;
	 * - spots: thẻ xoay vòng ở banner (một Player, một Coach, một Editor đang online, có ảnh, điểm cao nhất);
	 * - filters: danh sách theo bộ lọc (ảnh nhỏ ở 3 ô dịch vụ).
	 *
	 * @return array
	 */
	function tmdt_home_lists() {
		static $out = null;
		if ( null !== $out ) {
			return $out;
		}

		$filters  = array(
			'all'     => tmdt_all_providers( 'rating' ),
			'partner' => tmdt_get_providers( 'partner', array( 'sort' => 'rating' ) ),
			'coach'   => tmdt_get_providers( 'coach', array( 'sort' => 'rating' ) ),
			'editor'  => tmdt_get_providers( 'editor', array( 'sort' => 'rating' ) ),
		);
		$featured = array();
		foreach ( $filters as $key => $list ) {
			foreach ( array_slice( $list, 0, 4 ) as $p ) {
				if ( ! isset( $featured[ $p['id'] ] ) ) {
					$featured[ $p['id'] ] = array(
						'provider' => $p,
						'groups'   => array(),
					);
				}
				$featured[ $p['id'] ]['groups'][] = $key;
			}
		}
		$shown = array_keys( $featured );

		$editors = array_slice(
			array_values(
				array_filter(
					tmdt_get_providers( 'editor', array( 'sort' => 'reviews' ) ),
					function ( $p ) use ( $shown ) {
						return ! in_array( $p['id'], $shown, true );
					}
				)
			),
			0,
			5
		);
		$shown = array_merge( $shown, wp_list_pluck( $editors, 'id' ) );

		$online = array_values(
			array_filter(
				tmdt_all_providers( 'reviews' ),
				function ( $p ) use ( $shown ) {
					return $p['online'] && ! in_array( $p['id'], $shown, true );
				}
			)
		);

		$spots = array();
		foreach ( array( 'partner', 'coach', 'editor' ) as $type ) {
			foreach ( $filters[ $type ] as $p ) {
				if ( $p['online'] && $p['thumb_id'] ) {
					$spots[] = $p;
					break;
				}
			}
		}

		$out = compact( 'filters', 'featured', 'editors', 'online', 'spots' );
		return $out;
	}
}

if ( ! function_exists( 'tmdt_rent_hero_defaults' ) ) {
	/**
	 * Chữ mặc định của dải đầu trang thuê (khối "Trang thuê: Dải đầu trang") theo dịch vụ.
	 * Lấy từ giá trị cũ của Tùy biến (tmdt_option), dùng khi khối chưa đặt chữ riêng.
	 *
	 * @param string $type partner | coach | editor.
	 * @return array kicker, title, lead, steps ([ [ 'title', 'text' ] ]; Player không có bước).
	 */
	function tmdt_rent_hero_defaults( $type ) {
		$type  = in_array( $type, array( 'partner', 'coach', 'editor' ), true ) ? $type : 'partner';
		$steps = array();
		if ( 'partner' !== $type ) {
			for ( $i = 1; $i <= 3; $i++ ) {
				$steps[] = array(
					'title' => (string) tmdt_option( 'tmdt_' . $type . '_step' . $i . '_title' ),
					'text'  => (string) tmdt_option( 'tmdt_' . $type . '_step' . $i . '_text' ),
				);
			}
		}
		return array(
			'kicker' => (string) tmdt_option( 'tmdt_' . $type . '_kicker' ),
			'title'  => (string) tmdt_option( 'tmdt_' . $type . '_title' ),
			'lead'   => (string) tmdt_option( 'tmdt_' . $type . '_lead' ),
			'steps'  => $steps,
		);
	}
}

if ( ! function_exists( 'tmdt_rent_steps' ) ) {
	/**
	 * Các bước của dịch vụ, đọc từ khối "Trang thuê: Dải đầu trang" trên trang thuê tương ứng
	 * (Thuê Coach / Dịch vụ Editor), để sửa một chỗ thì hồ sơ Provider và popup thanh toán đổi theo:
	 * 2 bước đầu của Coach là 2 hình thức (Đặt lịch), các bước của Editor hiện ở khung Kết nối.
	 * Trang chưa có khối thì dùng tmdt_rent_hero_defaults().
	 *
	 * @param string $type coach | editor.
	 * @return array [ [ 'title', 'text' ] ]
	 */
	function tmdt_rent_steps( $type ) {
		static $cache = array();
		if ( isset( $cache[ $type ] ) ) {
			return $cache[ $type ];
		}

		$screens = array(
			'partner' => 'partners',
			'coach'   => 'coaches',
			'editor'  => 'editors',
		);
		$steps   = null;
		$page_id = isset( $screens[ $type ] ) ? url_to_postid( tmdt_url( $screens[ $type ] ) ) : 0;
		$content = $page_id ? (string) get_post_field( 'post_content', $page_id ) : '';
		if ( false !== strpos( $content, '<!-- wp:tmdt/rent-hero' ) ) {
			foreach ( parse_blocks( $content ) as $block ) {
				if ( 'tmdt/rent-hero' === $block['blockName'] && isset( $block['attrs']['steps'] ) && is_array( $block['attrs']['steps'] ) ) {
					$steps = $block['attrs']['steps'];
					break;
				}
			}
		}
		if ( null === $steps ) {
			$steps = tmdt_rent_hero_defaults( $type )['steps'];
		}

		$cache[ $type ] = array();
		foreach ( $steps as $step ) {
			$step             = tmdt_block_item( $step, array( 'title' => '', 'text' => '' ) );
			$cache[ $type ][] = array(
				'title' => (string) $step['title'],
				'text'  => (string) $step['text'],
			);
		}
		return $cache[ $type ];
	}
}

if ( ! function_exists( 'tmdt_service_icon' ) ) {
	/**
	 * Icon của một dịch vụ.
	 *
	 * @param string $type partner | coach | editor.
	 * @return string Tên icon cho tmdt_icon().
	 */
	function tmdt_service_icon( $type ) {
		$icons = array(
			'partner' => 'users',
			'coach'   => 'cap',
			'editor'  => 'film',
		);
		return isset( $icons[ $type ] ) ? $icons[ $type ] : 'users';
	}
}

if ( ! function_exists( 'tmdt_checkout_data' ) ) {
	/**
	 * Dữ liệu cho popup thanh toán (template-parts/checkout.php + assets/js/pages/checkout.js):
	 * Provider (tên, dịch vụ, giá, game, ảnh nhỏ), số dư người dùng minh họa, phí kết nối Editor, chữ hiển thị.
	 *
	 * @return array
	 */
	function tmdt_checkout_data() {
		$people = array();
		foreach ( array( 'partner', 'coach', 'editor' ) as $type ) {
			foreach ( tmdt_get_providers( $type ) as $p ) {
				$people[ $p['id'] ] = array(
					'name'  => $p['name'],
					'type'  => $type,
					'price' => (int) $p['price'],
					'rank'  => $p['rank'],
					'photo' => $p['thumb_id'] ? (string) wp_get_attachment_image_url( $p['thumb_id'], 'thumbnail' ) : '',
					'games' => array_values( $p['game_names'] ),
				);
			}
		}

		return array(
			'people'  => $people,
			'balance' => (int) tmdt_current_member()['balance'],
			'guest'   => ! is_user_logged_in(),
			'loginUrl' => tmdt_login_url(),
			'fee'     => (int) tmdt_editor_connect_fee(),
			'gem'     => tmdt_icon( 'gem', 14 ),
			'urls'    => array(
				'topup'  => tmdt_url( 'topup' ),
				'orders' => tmdt_url( 'orders' ),
			),
			// Hình thức Coach (2 bước đầu) và các bước Editor: sửa ở khối Dải đầu trang của trang thuê tương ứng.
			'modes'   => wp_list_pluck( array_slice( tmdt_rent_steps( 'coach' ), 0, 2 ), 'title' ),
			'steps'   => wp_list_pluck( tmdt_rent_steps( 'editor' ), 'title' ),
			'i18n'    => array(
				'partner'    => tmdt_service_label( 'partner' ),
				'coach'      => tmdt_service_label( 'coach' ),
				'editor'     => tmdt_service_label( 'editor' ),
				/* translators: %s: tên Provider */
				'titleHire'  => __( 'Thuê %s', 'woodmart-child' ),
				/* translators: %s: tên Coach */
				'titleCoach' => __( 'Đặt lịch với %s', 'woodmart-child' ),
				/* translators: %s: tên Editor */
				'titleEdit'  => __( 'Kết nối với %s', 'woodmart-child' ),
				'perHour'    => __( '/giờ', 'woodmart-child' ),
				'anyGame'    => __( 'Theo thỏa thuận', 'woodmart-child' ),
				'pay'        => __( 'Thanh toán', 'woodmart-child' ),
				'payEdit'    => __( 'Thanh toán và mở chat', 'woodmart-child' ),
				/* translators: 1: tên, 2: số giờ */
				'doneHire'   => __( 'Đã thuê %1$s trong %2$s giờ. Đơn đã nằm trong Đơn của tôi.', 'woodmart-child' ),
				/* translators: %s: tên Editor */
				'doneEdit'   => __( 'Đã mở phiên chat 1 giờ với %s. Bàn yêu cầu, gửi footage và chốt giá dựng trong khung chat.', 'woodmart-child' ),
				/* translators: %s: số phút */
				'left'       => __( 'Phiên kết nối còn %s phút', 'woodmart-child' ),
			),
		);
	}
}
