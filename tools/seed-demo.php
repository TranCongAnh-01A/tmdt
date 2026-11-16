<?php
/**
 * Tạo dữ liệu mẫu cho site: game, dịch vụ, ảnh trong Thư viện, Provider, trang, menu.
 *
 * Chỉ chạy bằng dòng lệnh, không chạy được qua trình duyệt:
 *   php wp-content/themes/woodmart-child/tools/seed-demo.php
 *
 * Chạy lại nhiều lần không tạo trùng: mục nào đã có (tìm theo slug hoặc mã _tmdt_seed) thì bỏ qua.
 * Script chỉ THÊM nội dung, không xoá và không ghi đè nội dung đã có.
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

$log = array();

/**
 * Ghi một dòng kết quả.
 *
 * @param string $what   Mục.
 * @param string $status Trạng thái.
 */
function tmdt_seed_log( $what, $status ) {
	echo str_pad( $status, 10 ) . $what . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/* ---------- 1. Dịch vụ và Game ---------- */
$services = array(
	'partner' => 'Partner (Duo)',
	'coach'   => 'Coach',
	'editor'  => 'Editor (Highlight)',
);

// slug => [ tên, tên viết tắt (lưu ở ô Mô tả) ].
$games = array(
	'lmht' => array( 'Liên Minh Huyền Thoại', 'LMHT' ),
	'val'  => array( 'Valorant', 'VAL' ),
	'lq'   => array( 'Liên Quân Mobile', 'LQ' ),
	'pubg' => array( 'PUBG', 'PUBG' ),
	'ff'   => array( 'Free Fire', 'FF' ),
	'cs2'  => array( 'Counter-Strike 2', 'CS2' ),
);

foreach ( $services as $slug => $name ) {
	if ( term_exists( $slug, 'tmdt_service' ) ) {
		tmdt_seed_log( "Dịch vụ: $name", 'đã có' );
		continue;
	}
	wp_insert_term( $name, 'tmdt_service', array( 'slug' => $slug ) );
	tmdt_seed_log( "Dịch vụ: $name", 'TẠO' );
}

foreach ( $games as $slug => $game ) {
	if ( term_exists( $slug, 'tmdt_game' ) ) {
		tmdt_seed_log( "Game: {$game[0]}", 'đã có' );
		continue;
	}
	wp_insert_term( $game[0], 'tmdt_game', array( 'slug' => $slug, 'description' => $game[1] ) );
	tmdt_seed_log( "Game: {$game[0]}", 'TẠO' );
}

// Nhóm game cho cột trái trên trang chủ: game cha chỉ để nhóm, game con giữ nguyên.
// Chỉ gán game cha cho game chưa thuộc nhóm nào.
$game_groups = array(
	'game-pc'     => array( 'Game PC', array( 'lmht', 'val', 'cs2' ) ),
	'game-mobile' => array( 'Game Mobile', array( 'lq', 'pubg', 'ff' ) ),
);

foreach ( $game_groups as $slug => $group ) {
	$parent = term_exists( $slug, 'tmdt_game' );

	if ( $parent ) {
		tmdt_seed_log( "Nhóm game: {$group[0]}", 'đã có' );
	} else {
		$parent = wp_insert_term( $group[0], 'tmdt_game', array( 'slug' => $slug ) );
		if ( is_wp_error( $parent ) ) {
			tmdt_seed_log( "Nhóm game: {$group[0]}: " . $parent->get_error_message(), 'LỖI' );
			continue;
		}
		tmdt_seed_log( "Nhóm game: {$group[0]}", 'TẠO' );
	}

	$parent_id = (int) $parent['term_id'];

	foreach ( $group[1] as $child_slug ) {
		$child = get_term_by( 'slug', $child_slug, 'tmdt_game' );
		if ( $child && 0 === (int) $child->parent ) {
			wp_update_term( $child->term_id, 'tmdt_game', array( 'parent' => $parent_id ) );
			tmdt_seed_log( "Game {$child->name} → nhóm {$group[0]}", 'CẬP NHẬT' );
		}
	}
}

/* ---------- 2. Ảnh minh họa vào Thư viện ---------- */
// fx, fy: vị trí khuôn mặt (% trong ảnh); z: hệ số phóng; hue: sắc màu nền.
$photos = array(
	1 => array( 'fx' => 57, 'fy' => 22, 'z' => 1, 'hue' => 25 ),
	2 => array( 'fx' => 61, 'fy' => 12, 'z' => 1.3, 'hue' => 300 ),
	3 => array( 'fx' => 48, 'fy' => 9, 'z' => 1, 'hue' => 190 ),
	4 => array( 'fx' => 45, 'fy' => 12, 'z' => 1.05, 'hue' => 60 ),
	5 => array( 'fx' => 59, 'fy' => 11, 'z' => 1.2, 'hue' => 85 ),
	6 => array( 'fx' => 37, 'fy' => 24, 'z' => 1.1, 'hue' => 255 ),
);

$photo_ids = array();

foreach ( $photos as $index => $focus ) {
	$seed     = 'photo-' . $index;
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
		$photo_ids[ $index ] = $existing[0];
		tmdt_seed_log( "Ảnh minh họa $index", 'đã có' );
		continue;
	}

	$source = get_stylesheet_directory() . '/assets/images/providers/provider-' . $index . '.png';
	$tmp    = wp_tempnam( 'provider-' . $index . '.png' );
	copy( $source, $tmp );

	$id = media_handle_sideload(
		array(
			'name'     => 'provider-' . $index . '.png',
			'tmp_name' => $tmp,
		),
		0,
		'Ảnh minh họa Provider ' . $index
	);

	if ( is_wp_error( $id ) ) {
		tmdt_seed_log( "Ảnh minh họa $index: " . $id->get_error_message(), 'LỖI' );
		continue;
	}

	update_post_meta( $id, '_tmdt_seed', $seed );
	update_post_meta( $id, '_tmdt_focus', $focus );
	update_post_meta( $id, '_wp_attachment_image_alt', 'Ảnh minh họa Provider ' . $index );

	$photo_ids[ $index ] = $id;
	tmdt_seed_log( "Ảnh minh họa $index (Thư viện #$id)", 'TẠO' );
}

/* ---------- 3. Provider ---------- */
$providers = array(
	array( 'seed' => 'p101', 'type' => 'partner', 'photo' => 1, 'name' => 'Mây Lười', 'online' => 1, 'game' => 'lmht', 'rank' => 'Kim Cương II', 'role' => 'Hỗ trợ', 'price' => 120, 'rating' => 4.9, 'reviews' => 312, 'bio' => 'Chơi hỗ trợ, nói nhiều, thua vẫn cười. Hợp với ai muốn leo rank mà không căng thẳng.' ),
	array( 'seed' => 'p102', 'type' => 'partner', 'photo' => 2, 'name' => 'Vy Jett', 'online' => 1, 'game' => 'val', 'rank' => 'Immortal 1', 'role' => 'Duelist', 'price' => 180, 'rating' => 4.8, 'reviews' => 204, 'bio' => 'Chuyên mở đường và kéo rank. Chơi nghiêm túc, gọi thông tin rõ ràng từng round.' ),
	array( 'seed' => 'p103', 'type' => 'partner', 'photo' => 3, 'name' => 'Bống Bống', 'online' => 1, 'game' => 'lq', 'rank' => 'Cao Thủ', 'role' => 'Trợ thủ', 'price' => 90, 'rating' => 4.9, 'reviews' => 451, 'bio' => 'Vừa chơi vừa tám chuyện. Buồn thì vào trận, mình nghe bạn kể.' ),
	array( 'seed' => 'p104', 'type' => 'partner', 'photo' => 4, 'name' => 'Thỏ Sniper', 'online' => 1, 'game' => 'pubg', 'rank' => 'Ace', 'role' => 'Sniper', 'price' => 150, 'rating' => 4.7, 'reviews' => 133, 'bio' => 'Bắn tỉa giữ khoảng cách, dẫn đội vào bo an toàn. Nhận kéo rank theo giờ.' ),
	array( 'seed' => 'p105', 'type' => 'partner', 'photo' => 5, 'name' => 'Na Na', 'online' => 1, 'game' => 'val', 'rank' => 'Diamond 3', 'role' => 'Controller', 'price' => 110, 'rating' => 4.8, 'reviews' => 178, 'bio' => 'Đặt khói chuẩn, giao tiếp nhiều. Chơi vui là chính nhưng vẫn muốn thắng.' ),
	array( 'seed' => 'p106', 'type' => 'partner', 'photo' => 6, 'name' => 'Miu Rừng', 'online' => 1, 'game' => 'lmht', 'rank' => 'Cao Thủ', 'role' => 'Đi rừng', 'price' => 200, 'rating' => 5.0, 'reviews' => 89, 'bio' => 'Đi rừng gánh đội, kiểm soát rồng và baron. Ít nói, tập trung vào trận.' ),
	array( 'seed' => 'p107', 'type' => 'partner', 'photo' => 1, 'name' => 'Mít Ướt', 'online' => 0, 'game' => 'ff', 'rank' => 'Huyền Thoại', 'role' => 'Rusher', 'price' => 80, 'rating' => 4.6, 'reviews' => 97, 'bio' => 'Lao lên đầu tiên, chơi nhanh và vui. Hợp với nhóm thích đánh nhau liên tục.' ),
	array( 'seed' => 'p108', 'type' => 'partner', 'photo' => 2, 'name' => 'Sam AWP', 'online' => 0, 'game' => 'cs2', 'rank' => 'Faceit 9', 'role' => 'AWPer', 'price' => 160, 'rating' => 4.8, 'reviews' => 66, 'bio' => 'Cầm AWP giữ góc, chơi nghiêm túc theo chiến thuật đội.' ),

	array( 'seed' => 'c201', 'type' => 'coach', 'photo' => 3, 'name' => 'Coach Minh Thư', 'online' => 1, 'verified' => 1, 'game' => 'lmht', 'rank' => 'Thách Đấu', 'role' => 'Đường giữa', 'price' => 450, 'rating' => 5.0, 'reviews' => 142, 'bio' => 'Cựu tuyển thủ, 6 mùa Thách Đấu. Tập trung sửa lỗi kiểm soát đợt lính và tư duy đổi đường.' ),
	array( 'seed' => 'c202', 'type' => 'coach', 'photo' => 5, 'name' => 'Coach Radiant An', 'online' => 0, 'verified' => 1, 'game' => 'val', 'rank' => 'Radiant', 'role' => 'Initiator', 'price' => 400, 'rating' => 4.9, 'reviews' => 98, 'bio' => 'Top 200 máy chủ châu Á. Dạy cách đọc tình huống và phối hợp kỹ năng theo từng bản đồ.' ),
	array( 'seed' => 'c203', 'type' => 'coach', 'photo' => 4, 'name' => 'Coach Thảo Vy', 'online' => 1, 'verified' => 1, 'game' => 'lq', 'rank' => 'Thách Đấu', 'role' => 'Đi rừng', 'price' => 300, 'rating' => 4.9, 'reviews' => 215, 'bio' => 'Top 50 Thách Đấu 4 mùa liên tiếp. Giúp bạn tự tìm lỗi sai qua từng trận đã đấu.' ),
	array( 'seed' => 'c204', 'type' => 'coach', 'photo' => 6, 'name' => 'Coach Linh IGL', 'online' => 1, 'verified' => 1, 'game' => 'cs2', 'rank' => 'Faceit 10', 'role' => 'IGL', 'price' => 350, 'rating' => 4.8, 'reviews' => 57, 'bio' => '3.200 ELO Faceit, 8 năm thi đấu bán chuyên. Chuyên về gọi chiến thuật và dùng lựu đạn.' ),

	array( 'seed' => 'e301', 'type' => 'editor', 'photo' => 2, 'name' => 'Kai Montage', 'online' => 1, 'game' => array( 'val', 'cs2' ), 'styles' => 'Montage, Cinematic', 'works' => 140, 'rating' => 4.9, 'reviews' => 76, 'bio' => 'Dựng montage FPS nhịp nhanh, đồng bộ nhạc theo từng pha bắn.' ),
	array( 'seed' => 'e302', 'type' => 'editor', 'photo' => 1, 'name' => 'Mèo Dựng Clip', 'online' => 1, 'game' => array( 'lq', 'ff' ), 'styles' => 'Meme, Short video', 'works' => 320, 'rating' => 4.8, 'reviews' => 121, 'bio' => 'Clip ngắn TikTok/Reels hài hước, phụ đề tiếng Việt, giao nhanh.' ),
	array( 'seed' => 'e303', 'type' => 'editor', 'photo' => 5, 'name' => 'Quạ Replay', 'online' => 0, 'game' => array( 'lmht' ), 'styles' => 'Phân tích, Cinematic', 'works' => 85, 'rating' => 4.9, 'reviews' => 48, 'bio' => 'Video phân tích trận đấu có vẽ minh họa và lồng tiếng.' ),
);

foreach ( $providers as $order => $p ) {
	$existing = get_posts(
		array(
			'post_type'   => 'tmdt_provider',
			'post_status' => 'any',
			'meta_key'    => '_tmdt_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $p['seed'], // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);

	if ( $existing ) {
		tmdt_seed_log( "Provider: {$p['name']}", 'đã có' );
		continue;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'tmdt_provider',
			'post_status'  => 'publish',
			'post_title'   => $p['name'],
			'post_excerpt' => $p['bio'],
			'menu_order'   => $order + 1,
		),
		true
	);

	if ( is_wp_error( $id ) ) {
		tmdt_seed_log( "Provider: {$p['name']}: " . $id->get_error_message(), 'LỖI' );
		continue;
	}

	wp_set_object_terms( $id, $p['type'], 'tmdt_service' );

	if ( ! empty( $p['game'] ) ) {
		wp_set_object_terms( $id, $p['game'], 'tmdt_game' );
	}

	foreach ( array( 'rank', 'role', 'price', 'rating', 'reviews', 'styles', 'works' ) as $key ) {
		update_post_meta( $id, '_tmdt_' . $key, isset( $p[ $key ] ) ? $p[ $key ] : '' );
	}

	update_post_meta( $id, '_tmdt_online', ! empty( $p['online'] ) ? '1' : '' );
	update_post_meta( $id, '_tmdt_verified', ! empty( $p['verified'] ) ? '1' : '' );
	update_post_meta( $id, '_tmdt_seed', $p['seed'] );

	if ( isset( $photo_ids[ $p['photo'] ] ) ) {
		set_post_thumbnail( $id, $photo_ids[ $p['photo'] ] );
	}

	tmdt_seed_log( "Provider: {$p['name']} (#$id)", 'TẠO' );
}

/* ---------- 4. Trang ---------- */
// slug => [ tiêu đề, template, nội dung ].
$pages = array(
	'trang-chu'          => array( 'Trang chủ', '', '' ),
	'thue-partner'       => array( 'Thuê Partner', 'page-templates/template-partners.php', '<p>Thuê theo giờ để có người chơi cùng: giải trí, kéo rank, xả stress hoặc trò chuyện. Chơi game gì, lúc nào, hai bên tự hẹn qua chat.</p>' ),
	'thue-coach'         => array( 'Thuê Coach', 'page-templates/template-coaches.php', '<p>Coach đã được thẩm định rank. Họ không chơi hộ: họ chỉ ra lỗi của bạn và dạy tư duy macro để bạn tự leo.</p>' ),
	'highlight'          => array( 'Dịch vụ Highlight', 'page-templates/template-editors.php', '<p>Chọn Editor theo phong cách dựng, trả kim cương kết nối để mở chat 1 giờ. Phí dựng và cách gửi video do hai bên tự thỏa thuận ngoài nền tảng.</p>' ),
	'bang-xep-hang'      => array( 'Bảng xếp hạng', 'page-templates/template-ranking.php', '' ),
	'nap-kim-cuong'      => array( 'Nạp kim cương', 'page-templates/template-topup.php', '' ),
	'vi'                 => array( 'Ví kim cương', 'page-templates/template-wallet.php', '' ),
	'tin-nhan'           => array( 'Tin nhắn', 'page-templates/template-chat.php', '' ),
	'dang-nhap'          => array( 'Đăng nhập', 'page-templates/template-login.php', '' ),
	'dang-ky'            => array( 'Đăng ký', 'page-templates/template-register.php', '' ),
	'don-cua-toi'        => array( 'Đơn của tôi', 'page-templates/template-orders.php', '' ),
	'kenh-provider'      => array( 'Kênh Provider', 'page-templates/template-provider-dashboard.php', '' ),
	'thong-tin-ca-nhan'  => array( 'Thông tin cá nhân', 'page-templates/template-profile-edit.php', '' ),
	'theo-doi'           => array( 'Danh sách theo dõi', 'page-templates/template-following.php', '' ),
	'lich-su-vi'         => array( 'Lịch sử ví', 'page-templates/template-wallet-history.php', '' ),
	'dang-ky-provider'   => array( 'Trở thành Provider', 'page-templates/template-provider-apply.php', '<p>Bạn chơi giỏi, dạy được, hoặc dựng clip đẹp? Gửi đơn đăng ký làm Partner, Coach hoặc Editor.</p><h2>Quy trình</h2><ol><li>Đăng ký tài khoản người dùng.</li><li>Gửi đơn: chọn dịch vụ và game, nộp thông tin cùng giấy tờ xác minh, đóng phí đăng ký.</li><li>Đội vận hành duyệt đơn. Coach qua thêm bước thẩm định minh chứng rank. Nếu đơn bị từ chối, phí đăng ký được hoàn lại.</li><li>Ký hợp đồng cộng tác ngay trên web.</li><li>Mở hồ sơ cho thuê.</li></ol>' ),
	'ho-tro'             => array( 'Trung tâm hỗ trợ', 'page-templates/template-content.php', '<h2>Thuê một buổi diễn ra thế nào?</h2><p>Bạn nhắn tin cho Provider để hẹn giờ và nói rõ yêu cầu. Chốt xong, bạn bấm Thanh toán trong khung chat; số kim cương bằng đơn giá nhân số giờ.</p><h2>Tôi khiếu nại ở đâu?</h2><p>Bạn mở khiếu nại trong 48 giờ sau khi đơn hoàn thành, kèm ảnh chụp màn hình và lịch sử chat. Đội kiểm duyệt trả lời trong 72 giờ.</p><h2>Cảnh báo an toàn</h2><p>Nền tảng không bao giờ yêu cầu bạn chuyển tiền cho cá nhân, cung cấp mật khẩu hay mã xác minh.</p>' ),
	'dieu-khoan'         => array( 'Điều khoản sử dụng', 'page-templates/template-content.php', '<p>Nền tảng chỉ dành cho người từ 18 tuổi trở lên.</p><h2>Thanh toán</h2><p>Mọi giao dịch thuê thực hiện bằng kim cương ngay trên web. Kim cương đã nạp không hoàn hủy, trừ các trường hợp nêu trong chính sách hoàn tiền của từng dịch vụ.</p><h2>Hủy đơn</h2><ul><li>Người thuê hủy trước giờ hẹn từ 2 giờ trở lên: hoàn 100%.</li><li>Người thuê hủy trước giờ hẹn dưới 2 giờ: hoàn 50%.</li><li>Provider hủy: hoàn 100% cho người thuê.</li></ul>' ),
	'chinh-sach-bao-mat' => array( 'Chính sách bảo mật', 'page-templates/template-content.php', '<p>Chúng tôi thu thập thông tin cần thiết để vận hành dịch vụ: tài khoản, số điện thoại, lịch sử giao dịch và lịch sử chat theo đơn.</p><p>Giấy tờ xác minh của Provider được lưu mã hóa và chỉ đội vận hành có quyền mới được xem. Dữ liệu cá nhân được xử lý theo Nghị định 13/2023/NĐ-CP.</p>' ),
	'quy-tac-cong-dong'  => array( 'Quy tắc cộng đồng', 'page-templates/template-content.php', '<h2>Không được phép</h2><ul><li>Cày thuê, mua bán tài khoản game.</li><li>Hack, cheat.</li><li>Nội dung 18+, dịch vụ gợi dục hoặc hẹn hò trá hình.</li><li>Quấy rối, xúc phạm người khác.</li><li>Rủ giao dịch ngoài nền tảng. Riêng dịch vụ Highlight, Editor và người thuê được tự trao đổi công việc sau khi đã trả kim cương kết nối.</li></ul><h2>Xử lý vi phạm</h2><p>Tùy mức độ: cảnh cáo, đóng băng ví hoặc khóa tài khoản vĩnh viễn.</p>' ),
);

$page_ids = array();

foreach ( $pages as $slug => $page ) {
	$existing = get_page_by_path( $slug );

	if ( $existing ) {
		$page_ids[ $slug ] = $existing->ID;

		// Trang tạm (template nội dung, ghi "đang xây dựng") được chuyển sang template riêng khi đã có.
		$current = get_page_template_slug( $existing->ID );
		if ( $page[1] && $current !== $page[1] && in_array( $current, array( '', 'page-templates/template-content.php' ), true ) && 'page-templates/template-content.php' !== $page[1] ) {
			update_post_meta( $existing->ID, '_wp_page_template', $page[1] );
			wp_update_post(
				array(
					'ID'           => $existing->ID,
					'post_content' => trim( str_replace( '<p>Màn hình này thuộc phần đang xây dựng của đồ án. Giao diện sẽ được bổ sung ở các đợt sau.</p>', '', $existing->post_content ) ),
				)
			);
			tmdt_seed_log( "Trang: {$page[0]} → template " . basename( $page[1] ), 'CẬP NHẬT' );
			continue;
		}

		tmdt_seed_log( "Trang: {$page[0]}", 'đã có' );
		continue;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $page[0],
			'post_name'    => $slug,
			'post_content' => $page[2],
		),
		true
	);

	if ( is_wp_error( $id ) ) {
		tmdt_seed_log( "Trang: {$page[0]}: " . $id->get_error_message(), 'LỖI' );
		continue;
	}

	if ( $page[1] ) {
		update_post_meta( $id, '_wp_page_template', $page[1] );
	}

	$page_ids[ $slug ] = $id;
	tmdt_seed_log( "Trang: {$page[0]} (#$id)", 'TẠO' );
}

// Đặt "Trang chủ" làm trang chủ tĩnh (Cài đặt → Đọc), nếu site chưa chọn trang chủ nào.
if ( isset( $page_ids['trang-chu'] ) && ! get_option( 'page_on_front' ) ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_ids['trang-chu'] );
	tmdt_seed_log( 'Cài đặt → Đọc: trang chủ = "Trang chủ"', 'ĐẶT' );
}

/* ---------- 5. Menu ---------- */
// Tên menu => [ vị trí, danh sách slug trang ].
$menus = array(
	'Menu chính'          => array( 'tmdt-primary', array( 'thue-partner', 'thue-coach', 'highlight', 'bang-xep-hang' ) ),
	'Dịch vụ'             => array( 'tmdt-footer-1', array( 'thue-partner', 'thue-coach', 'highlight', 'dang-ky-provider', 'kenh-provider' ) ),
	'Hỗ trợ & chính sách' => array( 'tmdt-footer-2', array( 'ho-tro', 'dieu-khoan', 'chinh-sach-bao-mat', 'quy-tac-cong-dong' ) ),
);

$locations = get_theme_mod( 'nav_menu_locations', array() );

foreach ( $menus as $name => $menu ) {
	$object = wp_get_nav_menu_object( $name );

	if ( $object ) {
		tmdt_seed_log( "Menu: $name", 'đã có' );
		$menu_id = $object->term_id;
	} else {
		$menu_id = wp_create_nav_menu( $name );

		if ( is_wp_error( $menu_id ) ) {
			tmdt_seed_log( "Menu: $name: " . $menu_id->get_error_message(), 'LỖI' );
			continue;
		}

		foreach ( $menu[1] as $slug ) {
			if ( ! isset( $page_ids[ $slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-object-id' => $page_ids[ $slug ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		tmdt_seed_log( "Menu: $name (" . count( $menu[1] ) . ' mục)', 'TẠO' );
	}

	if ( empty( $locations[ $menu[0] ] ) ) {
		$locations[ $menu[0] ] = $menu_id;
	}
}

set_theme_mod( 'nav_menu_locations', $locations );

// "Trang chủ" đứng đầu Menu chính (header có nút Trang chủ).
$primary = wp_get_nav_menu_object( 'Menu chính' );
if ( $primary && isset( $page_ids['trang-chu'] ) ) {
	$items    = wp_get_nav_menu_items( $primary->term_id );
	$has_home = false;
	foreach ( (array) $items as $item ) {
		if ( (int) $item->object_id === (int) $page_ids['trang-chu'] ) {
			$has_home = true;
		}
	}

	if ( $has_home ) {
		tmdt_seed_log( 'Menu chính: mục Trang chủ', 'đã có' );
	} else {
		$home_item = wp_update_nav_menu_item(
			$primary->term_id,
			0,
			array(
				'menu-item-object-id' => $page_ids['trang-chu'],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
		// Xếp lại thứ tự: Trang chủ = 1, các mục cũ lùi xuống.
		wp_update_post( array( 'ID' => $home_item, 'menu_order' => 1 ) );
		$order = 2;
		foreach ( (array) $items as $item ) {
			wp_update_post( array( 'ID' => $item->ID, 'menu_order' => $order++ ) );
		}
		tmdt_seed_log( 'Menu chính: thêm Trang chủ lên đầu', 'TẠO' );
	}
}

// Menu tài khoản: mục cấp 1 là nhóm (liên kết "#"), mục cấp 2 là trang. Mục cấp 1 không có con là trang.
$account_menu = array(
	array( 'Tổng quan', 'kenh-provider', array() ),
	array( 'Tài khoản', '', array( 'thong-tin-ca-nhan' => '' ) ),
	array( 'Danh sách theo dõi', '', array( 'theo-doi' => '' ) ),
	array( 'Lịch sử', '', array( 'don-cua-toi' => 'Lịch sử đặt đơn' ) ),
	array( 'Provider', '', array( 'dang-ky-provider' => '' ) ),
	array( 'Ví', '', array( 'vi' => 'Ví', 'lich-su-vi' => 'Lịch sử ví', 'nap-kim-cuong' => '' ) ),
);

if ( wp_get_nav_menu_object( 'Tài khoản' ) ) {
	tmdt_seed_log( 'Menu: Tài khoản', 'đã có' );
	$account_id = wp_get_nav_menu_object( 'Tài khoản' )->term_id;
} else {
	$account_id = wp_create_nav_menu( 'Tài khoản' );
	$position   = 1;

	foreach ( $account_menu as $group ) {
		if ( $group[1] ) {
			$parent_item = wp_update_nav_menu_item(
				$account_id,
				0,
				array(
					'menu-item-title'     => $group[0],
					'menu-item-object-id' => $page_ids[ $group[1] ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position++,
				)
			);
			continue;
		}

		$parent_item = wp_update_nav_menu_item(
			$account_id,
			0,
			array(
				'menu-item-title'    => $group[0],
				'menu-item-url'      => '#',
				'menu-item-type'     => 'custom',
				'menu-item-status'   => 'publish',
				'menu-item-position' => $position++,
			)
		);

		foreach ( $group[2] as $slug => $title ) {
			if ( ! isset( $page_ids[ $slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$account_id,
				0,
				array(
					'menu-item-title'     => $title,
					'menu-item-object-id' => $page_ids[ $slug ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $parent_item,
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position++,
				)
			);
		}
	}

	tmdt_seed_log( 'Menu: Tài khoản', 'TẠO' );
}

$locations = get_theme_mod( 'nav_menu_locations', array() );
if ( empty( $locations['tmdt-account'] ) && ! is_wp_error( $account_id ) ) {
	$locations['tmdt-account'] = $account_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	tmdt_seed_log( 'Vị trí menu tài khoản → "Tài khoản"', 'ĐẶT' );
}

/* ---------- 6. Cập nhật đường dẫn ---------- */
flush_rewrite_rules();
tmdt_seed_log( 'Đường dẫn tĩnh (rewrite rules)', 'LÀM MỚI' );
