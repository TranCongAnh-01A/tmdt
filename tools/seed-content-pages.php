<?php
/**
 * Viết lại nội dung 4 trang chữ (Điều khoản, Chính sách bảo mật, Trung tâm hỗ trợ, Quy tắc cộng đồng)
 * theo spec mục 4.8, 6 và 3 dịch vụ Partner / Coach / Editor.
 *
 * Chạy: C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe tools/seed-content-pages.php
 * Chỉ sửa nội dung trang có sẵn (wp_update_post, WordPress tự lưu bản sửa cũ trong Revisions).
 * Nội dung viết bằng block để sửa tiếp được trong trình soạn thảo (Trang → Sửa).
 *
 * @package woodmart-child
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

require dirname( __DIR__, 4 ) . '/wp-load.php';

/** Tiêu đề mục. */
function tmdt_seed_h2( $text ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">{$text}</h2>\n<!-- /wp:heading -->\n";
}

/** Đoạn văn. */
function tmdt_seed_p( $text ) {
	return "<!-- wp:paragraph -->\n<p>{$text}</p>\n<!-- /wp:paragraph -->\n";
}

/** Danh sách gạch đầu dòng. */
function tmdt_seed_ul( $items ) {
	$out = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
	foreach ( $items as $item ) {
		$out .= "<!-- wp:list-item -->\n<li>{$item}</li>\n<!-- /wp:list-item -->\n";
	}
	return $out . "</ul>\n<!-- /wp:list -->\n";
}

/** Câu hỏi mở/đóng (block Chi tiết của WordPress). */
function tmdt_seed_faq( $question, $answer ) {
	return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>{$question}</summary>"
		. "<!-- wp:paragraph -->\n<p>{$answer}</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n";
}

/** Liên kết tới trang khác theo slug. */
function tmdt_seed_link( $slug, $text ) {
	return '<a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . $text . '</a>';
}

$pages = array();

// ----- Điều khoản sử dụng -----
$pages['dieu-khoan'] =
	tmdt_seed_p( 'Khi tạo tài khoản và sử dụng GGStudio, bạn đồng ý với các điều khoản dưới đây. Vui lòng đọc kỹ trước khi thuê hoặc nhận đơn.' )
	. tmdt_seed_h2( 'Độ tuổi và tài khoản' )
	. tmdt_seed_ul(
		array(
			'Nền tảng chỉ dành cho người từ 18 tuổi trở lên. Không nhận đăng ký nếu khai báo dưới 18 tuổi.',
			'Bạn phải xác minh số điện thoại trước khi thanh toán hoặc nhận khách.',
			'Muốn trở thành Provider, bạn gửi đơn kèm CCCD và ảnh chân dung để đội vận hành duyệt.',
			'Bạn tự bảo vệ mật khẩu và chịu trách nhiệm cho mọi hoạt động trên tài khoản của mình.',
		)
	)
	. tmdt_seed_h2( 'Ba dịch vụ trên nền tảng' )
	. tmdt_seed_ul(
		array(
			'<strong>Thuê Partner:</strong> chơi game cùng cho vui, tính theo giờ. Chơi game gì do hai bên trao đổi qua chat.',
			'<strong>Thuê Coach:</strong> luyện kỹ năng, tính theo giờ. Coach xem lại trận và chỉ lỗi, hoặc chơi cùng bạn kiểu tryhard rồi nhận xét sau trận. Coach không chơi hộ.',
			'<strong>Dịch vụ Editor:</strong> bạn trả một mức kim cương cố định để mở kết nối 1 giờ với Editor, rồi tự thỏa thuận việc dựng video highlight và phí dựng.',
		)
	)
	. tmdt_seed_h2( 'Thanh toán bằng kim cương' )
	. tmdt_seed_ul(
		array(
			'Bạn nạp tiền để đổi lấy kim cương. Mọi giao dịch thuê đều trả bằng kim cương ngay trên web.',
			'Partner và Coach: sau khi chốt giờ qua chat, bạn bấm Thuê / Đặt lịch trên trang của Provider để thanh toán. Số kim cương bằng đơn giá mỗi giờ nhân số giờ.',
			'Editor: mức kim cương kết nối do nền tảng quy định, Editor không tự đặt giá.',
			'Kim cương đã nạp không đổi lại thành tiền, trừ các trường hợp hoàn tiền ở mục dưới.',
		)
	)
	. tmdt_seed_h2( 'Hủy đơn và hoàn tiền' )
	. tmdt_seed_ul(
		array(
			'<strong>Partner và Coach:</strong> bạn hủy trước giờ hẹn từ 2 giờ trở lên được hoàn 100%; hủy khi còn dưới 2 giờ được hoàn 50%.',
			'<strong>Provider hủy đơn:</strong> bạn được hoàn 100%, Provider bị ghi điểm trừ.',
			'<strong>Dịch vụ Editor:</strong> kim cương kết nối không hoàn lại, trừ khi Editor không phản hồi trong thời hạn nền tảng quy định.',
		)
	)
	. tmdt_seed_h2( 'Khiếu nại' )
	. tmdt_seed_p( 'Bạn mở khiếu nại trong 48 giờ sau khi đơn hoàn thành, kèm ảnh chụp màn hình và lịch sử chat. Đội kiểm duyệt trả lời trong 72 giờ. Xem thêm ở ' . tmdt_seed_link( 'ho-tro', 'Trung tâm hỗ trợ' ) . '.' )
	. tmdt_seed_h2( 'Vi phạm' )
	. tmdt_seed_p( 'Tài khoản vi phạm ' . tmdt_seed_link( 'quy-tac-cong-dong', 'Quy tắc cộng đồng' ) . ' có thể bị cảnh cáo, đóng băng ví hoặc khóa vĩnh viễn.' );

// ----- Chính sách bảo mật -----
$pages['chinh-sach-bao-mat'] =
	tmdt_seed_p( 'Trang này cho biết GGStudio thu thập dữ liệu gì, dùng vào việc gì và bạn có quyền gì với dữ liệu của mình. Dữ liệu cá nhân được xử lý theo Nghị định 13/2023/NĐ-CP.' )
	. tmdt_seed_h2( 'Dữ liệu chúng tôi thu thập' )
	. tmdt_seed_ul(
		array(
			'Thông tin tài khoản: email hoặc tài khoản đăng nhập Google, Facebook, Discord; số điện thoại; ngày sinh.',
			'Hồ sơ: ảnh đại diện, biệt danh, giới thiệu, game liên kết.',
			'Giao dịch: lịch sử nạp kim cương, thanh toán đơn thuê, kết nối Editor.',
			'Tin nhắn: lịch sử chat theo đơn, lưu để làm bằng chứng khi có khiếu nại.',
			'Riêng Provider: CCCD, ảnh chân dung, thông tin tài khoản ngân hàng để rút tiền.',
		)
	)
	. tmdt_seed_h2( 'Chúng tôi dùng dữ liệu để làm gì' )
	. tmdt_seed_ul(
		array(
			'Xác minh độ tuổi và số điện thoại, chống tài khoản giả.',
			'Thực hiện thanh toán, hoàn tiền và rút tiền.',
			'Giải quyết khiếu nại, phát hiện lừa đảo và vi phạm quy tắc cộng đồng.',
			'Gửi thông báo về đơn, tin nhắn và tài khoản.',
		)
	)
	. tmdt_seed_h2( 'Chia sẻ dữ liệu' )
	. tmdt_seed_p( 'Chúng tôi không bán dữ liệu của bạn. Dữ liệu thanh toán do cổng thanh toán (VNPay, PayOS) xử lý; chúng tôi không lưu số thẻ. Dữ liệu chỉ được cung cấp cho cơ quan nhà nước khi pháp luật yêu cầu.' )
	. tmdt_seed_h2( 'Lưu trữ và bảo vệ' )
	. tmdt_seed_p( 'Giấy tờ xác minh của Provider được lưu mã hóa, chỉ nhân viên vận hành có quyền mới được xem. Lịch sử chat và giao dịch được giữ trong thời gian cần thiết để giải quyết khiếu nại và đáp ứng nghĩa vụ pháp lý.' )
	. tmdt_seed_h2( 'Quyền của bạn' )
	. tmdt_seed_p( 'Bạn có thể xem, sửa thông tin cá nhân trong trang tài khoản, yêu cầu xuất dữ liệu hoặc xóa tài khoản. Dữ liệu giao dịch cần giữ theo luật sẽ không bị xóa ngay. Gửi yêu cầu qua ' . tmdt_seed_link( 'ho-tro', 'Trung tâm hỗ trợ' ) . '.' )
	. tmdt_seed_h2( 'Cookie' )
	. tmdt_seed_p( 'Chúng tôi dùng cookie để giữ bạn đăng nhập và ghi nhớ lựa chọn hiển thị. Bạn có thể xóa cookie trong trình duyệt; khi đó bạn sẽ phải đăng nhập lại.' );

// ----- Trung tâm hỗ trợ -----
$pages['ho-tro'] =
	tmdt_seed_p( 'Bấm vào từng câu hỏi để xem câu trả lời. Không tìm thấy điều bạn cần? Nhắn cho đội hỗ trợ qua nút chat ở góc màn hình.' )
	. tmdt_seed_h2( 'Thuê dịch vụ' )
	. tmdt_seed_faq( 'Thuê Partner, Coach và Editor khác nhau thế nào?', 'Partner chơi game cùng bạn cho vui, tính theo giờ. Coach giúp bạn luyện kỹ năng: xem lại trận và chỉ lỗi, hoặc chơi cùng kiểu tryhard rồi nhận xét sau trận. Editor dựng video highlight: bạn trả kim cương kết nối để chat 1 giờ với Editor và tự thỏa thuận công việc.' )
	. tmdt_seed_faq( 'Thuê Partner hoặc Coach diễn ra thế nào?', 'Bạn nhắn tin cho Provider để hẹn giờ và nói rõ yêu cầu. Chốt xong, bạn bấm Thuê (Partner) hoặc Đặt lịch (Coach) trên trang của Provider, chọn số giờ rồi thanh toán; số kim cương bằng đơn giá mỗi giờ nhân số giờ. Thanh toán xong là bắt đầu chơi.' )
	. tmdt_seed_faq( 'Coach có chơi hộ, cày rank hộ không?', 'Không. Coach chỉ hướng dẫn và chơi cùng bạn. Cày thuê và mua bán tài khoản bị cấm theo ' . tmdt_seed_link( 'quy-tac-cong-dong', 'Quy tắc cộng đồng' ) . '.' )
	. tmdt_seed_faq( 'Kết nối với Editor dùng được bao lâu?', 'Phiên kết nối có hiệu lực 1 giờ kể từ lúc thanh toán. Nếu bị ngắt giữa chừng, bạn vào lại chat bình thường, không phải trả thêm. Hết 1 giờ, muốn kết nối lại thì thanh toán lần mới.' )
	. tmdt_seed_faq( 'Gửi video cho Editor bằng cách nào?', 'Web không hỗ trợ gửi video. Sau khi kết nối, bạn và Editor tự trao đổi cách gửi footage, sản phẩm và phí dựng bên ngoài nền tảng.' )
	. tmdt_seed_h2( 'Kim cương và thanh toán' )
	. tmdt_seed_faq( 'Nạp kim cương bằng cách nào?', 'Vào Ví → Nạp kim cương, chọn gói rồi thanh toán bằng mã QR hoặc thẻ ATM qua cổng thanh toán. Kim cương vào ví ngay khi giao dịch thành công.' )
	. tmdt_seed_faq( 'Hủy đơn thì được hoàn bao nhiêu?', 'Với Partner và Coach: hủy trước giờ hẹn từ 2 giờ trở lên được hoàn 100%, dưới 2 giờ được hoàn 50%. Provider hủy thì bạn được hoàn 100%. Kim cương kết nối Editor không hoàn lại, trừ khi Editor không phản hồi. Chi tiết ở ' . tmdt_seed_link( 'dieu-khoan', 'Điều khoản sử dụng' ) . '.' )
	. tmdt_seed_h2( 'Khiếu nại và an toàn' )
	. tmdt_seed_faq( 'Tôi khiếu nại ở đâu?', 'Mở khiếu nại trong 48 giờ sau khi đơn hoàn thành, kèm ảnh chụp màn hình và lịch sử chat. Đội kiểm duyệt trả lời trong 72 giờ và có thể hoàn kim cương toàn phần hoặc một phần.' )
	. tmdt_seed_faq( 'Làm sao tránh bị lừa?', 'Chỉ thanh toán bằng kim cương trên web. GGStudio không bao giờ yêu cầu bạn chuyển tiền cho cá nhân, cung cấp mật khẩu hay mã xác minh. Ai rủ giao dịch ngoài nền tảng, hãy báo cho chúng tôi.' );

// ----- Quy tắc cộng đồng -----
$pages['quy-tac-cong-dong'] =
	tmdt_seed_p( 'Quy tắc áp dụng cho mọi người dùng và Provider của cả ba dịch vụ Partner, Coach và Editor.' )
	. tmdt_seed_h2( 'Không được phép' )
	. tmdt_seed_ul(
		array(
			'Cày thuê, chơi hộ, mua bán tài khoản game.',
			'Hack, cheat, dùng phần mềm gian lận.',
			'Nội dung 18+, dịch vụ gợi dục hoặc hẹn hò trá hình.',
			'Quấy rối, xúc phạm, phân biệt đối xử với người khác.',
			'Thao túng đơn: tự thuê chính mình, đánh giá ảo.',
			'Rủ giao dịch ngoài nền tảng. Riêng dịch vụ Editor, hai bên được tự trao đổi công việc sau khi đã trả kim cương kết nối.',
		)
	)
	. tmdt_seed_h2( 'Tôn trọng luật của game' )
	. tmdt_seed_p( 'Mọi buổi chơi, buổi luyện và video phải tuân theo điều khoản của nhà phát hành game. Coach dạy bằng cách chơi cùng và nhận xét, không vào tài khoản của người thuê.' )
	. tmdt_seed_h2( 'Xử lý vi phạm' )
	. tmdt_seed_p( 'Tùy mức độ: cảnh cáo, đóng băng ví hoặc khóa tài khoản vĩnh viễn. Bạn thấy vi phạm? Gửi báo cáo kèm bằng chứng qua ' . tmdt_seed_link( 'ho-tro', 'Trung tâm hỗ trợ' ) . '.' );

foreach ( $pages as $slug => $content ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		echo "Không thấy trang {$slug}\n";
		continue;
	}
	$result = wp_update_post(
		array(
			'ID'           => $page->ID,
			'post_content' => $content,
		),
		true
	);
	echo is_wp_error( $result ) ? "Lỗi {$slug}: " . $result->get_error_message() . "\n" : "Đã sửa {$slug} (#{$page->ID})\n";
}
