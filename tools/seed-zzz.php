<?php
/**
 * Nạp bộ ảnh nhân vật làm Provider mẫu + icon game (chạy SAU seed-demo.php).
 *
 *   C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe wp-content/themes/woodmart-child/tools/seed-zzz.php
 *
 * - Ảnh: assets/images/providers/zzz/*.webp → Thư viện (meta _tmdt_seed = zzz-<tên>).
 * - Icon game: assets/images/games/*.png → Thư viện, ID lưu ở meta "tmdt_icon" của game.
 * - 15 Provider cũ (p101…e303) được đổi sang ảnh mới; thêm 47 Provider mới.
 * Chỉ thêm / cập nhật, không xoá. Chạy lại không tạo trùng.
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$_SERVER['HTTP_HOST']   = 'tmdt.test';
$_SERVER['REQUEST_URI'] = '/';

require dirname( __DIR__, 4 ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$admins = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
if ( $admins ) {
	wp_set_current_user( $admins[0]->ID );
}

/**
 * Ghi một dòng kết quả.
 *
 * @param string $what   Mục.
 * @param string $status Trạng thái.
 */
function tmdt_zzz_log( $what, $status ) {
	echo str_pad( $status, 10 ) . $what . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Đưa một file của theme vào Thư viện (bỏ qua nếu đã có theo mã _tmdt_seed).
 *
 * @param string $seed  Mã nhận diện.
 * @param string $file  Đường dẫn file.
 * @param string $title Tiêu đề.
 * @return array [ ID, mới tạo? ]
 */
function tmdt_zzz_attach( $seed, $file, $title ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_tmdt_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $seed, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $existing ) {
		return array( (int) $existing[0], false );
	}

	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => basename( $file ),
			'tmp_name' => $tmp,
		),
		0,
		$title
	);
	if ( is_wp_error( $id ) ) {
		tmdt_zzz_log( "$title: " . $id->get_error_message(), 'LỖI' );
		return array( 0, false );
	}
	update_post_meta( $id, '_tmdt_seed', $seed );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	return array( (int) $id, true );
}

$theme = get_stylesheet_directory();

/* ---------- 1. Game + icon ---------- */
// slug => [ tên, viết tắt, nhóm, file icon ].
$games = array(
	'lmht'        => array( 'Liên Minh Huyền Thoại', 'LMHT', 'game-pc', 'lol' ),
	'val'         => array( 'Valorant', 'VAL', 'game-pc', 'valorant' ),
	'cs2'         => array( 'Counter-Strike 2', 'CS2', 'game-pc', 'cs2' ),
	'tft'         => array( 'Đấu Trường Chân Lý', 'TFT', 'game-pc', 'tft' ),
	'delta-force' => array( 'Delta Force', 'DF', 'game-pc', 'delta-force' ),
	'naraka'      => array( 'Naraka: Bladepoint', 'NRK', 'game-pc', 'naraka' ),
	'lq'          => array( 'Liên Quân Mobile', 'LQ', 'game-mobile', 'lien-quan' ),
	'bang-bang'   => array( 'Bang Bang', 'BB', 'game-mobile', 'bangbang' ),
	'toc-chien'   => array( 'LMHT: Tốc Chiến', 'TC', 'game-mobile', 'toc-chien' ),
);

foreach ( $games as $slug => $g ) {
	$term = get_term_by( 'slug', $slug, 'tmdt_game' );
	if ( ! $term ) {
		$parent = get_term_by( 'slug', $g[2], 'tmdt_game' );
		$res    = wp_insert_term(
			$g[0],
			'tmdt_game',
			array(
				'slug'        => $slug,
				'description' => $g[1],
				'parent'      => $parent ? $parent->term_id : 0,
			)
		);
		if ( is_wp_error( $res ) ) {
			tmdt_zzz_log( "Game {$g[0]}: " . $res->get_error_message(), 'LỖI' );
			continue;
		}
		$term = get_term( $res['term_id'], 'tmdt_game' );
		tmdt_zzz_log( "Game: {$g[0]}", 'TẠO' );
	}

	if ( $g[3] && ! get_term_meta( $term->term_id, 'tmdt_icon', true ) ) {
		list( $icon_id ) = tmdt_zzz_attach( 'gameicon-' . $slug, $theme . '/assets/images/games/' . $g[3] . '.png', 'Icon ' . $g[0] );
		if ( $icon_id ) {
			update_term_meta( $term->term_id, 'tmdt_icon', $icon_id );
			tmdt_zzz_log( "Icon game: {$g[0]} (#$icon_id)", 'ĐẶT' );
		}
	}
}

/* ---------- 2. Ảnh nhân vật ---------- */
// Ảnh nhân vật không đặt vị trí khuôn mặt: khung cắt vừa, căn mép trên (xem tmdt_photo).

$slugs = array();
foreach ( glob( $theme . '/assets/images/providers/zzz/*.webp' ) as $zzz_file ) {
	$slugs[] = basename( $zzz_file, '.webp' );
}
sort( $slugs );
$photo_ids = array();

foreach ( $slugs as $slug ) {
	$title            = 'Ảnh minh họa ' . ucwords( str_replace( '-', ' ', $slug ) );
	list( $id, $new ) = tmdt_zzz_attach( 'zzz-' . $slug, $theme . '/assets/images/providers/zzz/' . $slug . '.webp', $title );
	if ( ! $id ) {
		continue;
	}
	if ( $new ) {
		tmdt_zzz_log( "$title (#$id)", 'TẠO' );
	}
	$photo_ids[ $slug ] = $id;
}

/* ---------- 3. Provider ---------- */
$old = array( 'p101', 'p102', 'p103', 'p104', 'p105', 'p106', 'p107', 'p108', 'c201', 'c202', 'c203', 'c204', 'e301', 'e302', 'e303' );

// 15 Provider cũ: đổi sang ảnh mới (chỉ khi ảnh hiện tại là ảnh minh họa cũ).
foreach ( $old as $i => $seed ) {
	$posts = get_posts(
		array(
			'post_type'   => 'tmdt_provider',
			'post_status' => 'any',
			'meta_key'    => '_tmdt_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $seed, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( ! $posts || ! isset( $photo_ids[ $slugs[ $i ] ] ) ) {
		continue;
	}
	$cur = (int) get_post_thumbnail_id( $posts[0] );
	if ( $cur && 0 !== strpos( (string) get_post_meta( $cur, '_tmdt_seed', true ), 'photo-' ) ) {
		continue;
	}
	set_post_thumbnail( $posts[0], $photo_ids[ $slugs[ $i ] ] );
	tmdt_zzz_log( get_the_title( $posts[0] ) . ' → ảnh ' . $slugs[ $i ], 'CẬP NHẬT' );
}

$ranks = array(
	'lmht'        => array( array( 'Bạch Kim', 'Kim Cương IV', 'Kim Cương I', 'Tinh Anh', 'Cao Thủ' ), array( 'Đường trên', 'Đi rừng', 'Đường giữa', 'Xạ thủ', 'Hỗ trợ' ) ),
	'val'         => array( array( 'Gold 3', 'Platinum 2', 'Diamond 1', 'Ascendant 2', 'Immortal 1' ), array( 'Duelist', 'Controller', 'Initiator', 'Sentinel' ) ),
	'cs2'         => array( array( 'Faceit 6', 'Faceit 7', 'Faceit 8', 'Faceit 9', 'Premier 18k' ), array( 'Entry', 'AWPer', 'Support', 'Lurker' ) ),
	'tft'         => array( array( 'Bạch Kim', 'Kim Cương', 'Tinh Anh', 'Cao Thủ' ), array( 'Reroll', 'Fast 8', 'Flex' ) ),
	'delta-force' => array( array( 'Tinh Anh', 'Đại Tá', 'Thiếu Tướng' ), array( 'Đột kích', 'Trinh sát', 'Hỗ trợ', 'Xạ thủ' ) ),
	'naraka'      => array( array( 'Vàng', 'Bạch Kim', 'Kim Cương', 'Vô Song' ), array( 'Cận chiến', 'Cung thủ', 'Hỗ trợ' ) ),
	'lq'          => array( array( 'Kim Cương', 'Tinh Anh', 'Cao Thủ', 'Thách Đấu' ), array( 'Đường Caesar', 'Đi rừng', 'Đường giữa', 'Trợ thủ', 'Xạ thủ' ) ),
	'bang-bang'   => array( array( 'Vàng', 'Kim Cương', 'Vương Giả' ), array( 'Đấu sĩ', 'Hỗ trợ', 'Sát thủ' ) ),
	'toc-chien'   => array( array( 'Bạch Kim', 'Kim Cương', 'Tinh Anh', 'Cao Thủ' ), array( 'Đường trên', 'Đi rừng', 'Xạ thủ', 'Hỗ trợ' ) ),
);

$game_slugs = array_keys( $ranks );
$bios       = array(
	'partner' => array( 'Chơi vui là chính nhưng vẫn muốn thắng. Hợp với ai muốn có người đi cùng.', 'Nói nhiều, giao tiếp rõ ràng. Thua vẫn cười, thắng thì ăn mừng cùng bạn.', 'Chơi nghiêm túc, gọi thông tin đều từng trận. Nhận kéo rank theo giờ.', 'Tính hiền, ít nóng. Rảnh buổi tối và cuối tuần, hẹn trước qua chat.' ),
	'coach'   => array( 'Xem lại trận của bạn và chỉ ra từng lỗi cụ thể, không chơi hộ.', 'Dạy tư duy macro và cách ra quyết định, có bài tập sau buổi học.', 'Nhiều mùa giải đạt top máy chủ, giải thích dễ hiểu cho người mới.' ),
	'editor'  => array( 'Dựng montage nhịp nhanh, đồng bộ nhạc theo từng pha xử lý.', 'Clip ngắn cho TikTok/Reels, phụ đề tiếng Việt, giao đúng hẹn.', 'Video phân tích trận đấu, có vẽ minh họa và lồng tiếng.' ),
);
$styles     = array( 'Montage, Cinematic', 'Meme, Short video', 'Phân tích, Cinematic', 'Montage, Highlight' );

$new_slugs = array_slice( $slugs, 15 );

foreach ( $new_slugs as $n => $slug ) {
	$seed = 'z-' . $slug;
	$have = get_posts(
		array(
			'post_type'   => 'tmdt_provider',
			'post_status' => 'any',
			'meta_key'    => '_tmdt_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $seed, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $have ) {
		continue;
	}

	$h    = abs( crc32( $slug ) );
	$type = $n < 32 ? 'partner' : ( $n < 41 ? 'coach' : 'editor' );
	$name = ucwords( str_replace( '-', ' ', $slug ) );
	if ( 'coach' === $type ) {
		$name = 'Coach ' . $name;
	}

	$game = $game_slugs[ $h % count( $game_slugs ) ];
	$set  = $ranks[ $game ];
	$meta = array(
		'rank'    => $set[0][ $h % count( $set[0] ) ],
		'role'    => $set[1][ ( $h >> 3 ) % count( $set[1] ) ],
		'price'   => 'coach' === $type ? 250 + 50 * ( $h % 6 ) : 80 + 10 * ( $h % 14 ),
		'rating'  => round( 4.5 + ( $h % 6 ) / 10, 1 ),
		'reviews' => 30 + $h % 420,
		'styles'  => '',
		'works'   => '',
	);

	$terms = $game;
	if ( 'editor' === $type ) {
		$terms          = array_unique( array( $game, $game_slugs[ ( $h >> 5 ) % count( $game_slugs ) ] ) );
		$meta['rank']   = '';
		$meta['role']   = '';
		$meta['price']  = '';
		$meta['styles'] = $styles[ $h % count( $styles ) ];
		$meta['works']  = 40 + $h % 300;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'tmdt_provider',
			'post_status'  => 'publish',
			'post_title'   => $name,
			'post_excerpt' => $bios[ $type ][ $h % count( $bios[ $type ] ) ],
			'menu_order'   => 100 + $n,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		tmdt_zzz_log( "$name: " . $id->get_error_message(), 'LỖI' );
		continue;
	}

	wp_set_object_terms( $id, $type, 'tmdt_service' );
	wp_set_object_terms( $id, $terms, 'tmdt_game' );
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, '_tmdt_' . $k, $v );
	}
	update_post_meta( $id, '_tmdt_online', ( $h % 3 ) ? '1' : '' );
	update_post_meta( $id, '_tmdt_verified', 'coach' === $type ? '1' : '' );
	update_post_meta( $id, '_tmdt_seed', $seed );
	if ( isset( $photo_ids[ $slug ] ) ) {
		set_post_thumbnail( $id, $photo_ids[ $slug ] );
	}
	tmdt_zzz_log( "Provider $type: $name (#$id)", 'TẠO' );
}

/* ---------- 4. Bỏ game PUBG và Free Fire ---------- */
// Provider đang dùng hai game này được chuyển sang game khác (và đổi rank/vai trò cho hợp), rồi xoá hai game.
foreach ( array( 'pubg', 'ff' ) as $gone ) {
	$term = get_term_by( 'slug', $gone, 'tmdt_game' );
	if ( ! $term ) {
		continue;
	}

	$ids = get_posts(
		array(
			'post_type'   => 'tmdt_provider',
			'post_status' => 'any',
			'fields'      => 'ids',
			'numberposts' => -1,
			'tax_query'   => array( array( 'taxonomy' => 'tmdt_game', 'field' => 'term_id', 'terms' => $term->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);

	foreach ( $ids as $pid ) {
		$h       = abs( crc32( (string) $pid ) );
		$new_g   = $game_slugs[ $h % count( $game_slugs ) ];
		$current = wp_get_object_terms( $pid, 'tmdt_game', array( 'fields' => 'slugs' ) );
		$current = array_values( array_diff( $current, array( 'pubg', 'ff' ) ) );
		if ( ! in_array( $new_g, $current, true ) ) {
			$current[] = $new_g;
		}
		wp_set_object_terms( $pid, $current, 'tmdt_game' );

		if ( ! has_term( 'editor', 'tmdt_service', $pid ) ) {
			wp_set_object_terms( $pid, array( $new_g ), 'tmdt_game' );
			$set = $ranks[ $new_g ];
			update_post_meta( $pid, '_tmdt_rank', $set[0][ $h % count( $set[0] ) ] );
			update_post_meta( $pid, '_tmdt_role', $set[1][ ( $h >> 3 ) % count( $set[1] ) ] );
		}
		tmdt_zzz_log( get_the_title( $pid ) . " → game $new_g", 'CẬP NHẬT' );
	}

	wp_delete_term( $term->term_id, 'tmdt_game' );
	tmdt_zzz_log( "Game: {$term->name}", 'XOÁ' );
}

/* ---------- 5. Ảnh nhân vật không dùng vị trí khuôn mặt ---------- */
foreach ( $photo_ids as $att_id ) {
	delete_post_meta( $att_id, '_tmdt_focus' );
}

/* ---------- 6. Mỗi Provider nhận nhiều game ---------- */
// Provider mới có đúng 1 game thì thêm 1-2 game nữa (chọn theo mã Provider, chạy lại không đổi).
foreach ( get_posts( array( 'post_type' => 'tmdt_provider', 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => -1 ) ) as $pid ) {
	$have = wp_get_object_terms( $pid, 'tmdt_game', array( 'fields' => 'slugs' ) );
	if ( count( $have ) >= 2 ) {
		continue;
	}
	$h     = abs( crc32( 'games-' . $pid ) );
	$extra = 1 + $h % 2;
	$pool  = array_values( array_diff( $game_slugs, $have ) );
	for ( $k = 0; $k < $extra && $pool; $k++ ) {
		$pick   = $pool[ ( $h >> ( 3 * $k + 1 ) ) % count( $pool ) ];
		$have[] = $pick;
		$pool   = array_values( array_diff( $pool, array( $pick ) ) );
	}
	wp_set_object_terms( $pid, $have, 'tmdt_game' );
	tmdt_zzz_log( get_the_title( $pid ) . ': ' . implode( ', ', $have ), 'CẬP NHẬT' );
}

/* ---------- 7. Logo GGStudio (Tùy biến → Nhận diện site → Logo) ---------- */
if ( ! get_theme_mod( 'custom_logo' ) ) {
	list( $logo_id ) = tmdt_zzz_attach( 'brand-logo', $theme . '/assets/images/brand/logo-gg.png', 'Logo GGStudio' );
	if ( $logo_id ) {
		set_theme_mod( 'custom_logo', $logo_id );
		tmdt_zzz_log( "Logo (#$logo_id)", 'ĐẶT' );
	}
}

tmdt_zzz_log( 'Xong', '' );
