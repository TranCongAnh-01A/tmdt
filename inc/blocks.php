<?php
/**
 * Khối GGStudio cho trình soạn thảo khối (Gutenberg) của Trang.
 *
 * - Mỗi khối một thư mục blocks/<tên>/:
 *     block.json  tên, nhóm, thuộc tính và giá trị mặc định (chuẩn WordPress);
 *     render.php  HTML của khối (ngoài web và bản xem trước trong trình soạn thảo dùng chung);
 *     fields.php  các ô chỉnh ở cột phải trình soạn thảo (assets/js/editor-blocks.js tự dựng).
 * - Mọi khối là khối động (dynamic block): HTML vẽ bằng PHP, gọi lại template-parts/ có sẵn,
 *   nên trình soạn thảo và ngoài web giống nhau. Không cần công cụ build, không cần plugin.
 * - Bố cục mặc định của từng Trang ở tmdt_block_layouts(): dùng để ghi khối vào Trang
 *   (tools/seed-page-blocks.php), làm mẫu khối GGStudio, và để vẽ khi Trang chưa có khối nào.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_register_blocks' ) ) {
	/**
	 * Đăng ký script trình soạn thảo và mọi khối trong blocks/.
	 */
	function tmdt_register_blocks() {
		wp_register_script(
			'tmdt-editor-blocks',
			TMDT_CHILD_URI . '/assets/js/editor-blocks.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
			tmdt_asset_version( 'assets/js/editor-blocks.js' ),
			true
		);

		foreach ( (array) glob( TMDT_CHILD_DIR . '/blocks/*/block.json' ) as $tmdt_file ) {
			register_block_type( dirname( $tmdt_file ) );
		}
	}
}
add_action( 'init', 'tmdt_register_blocks' );

if ( ! function_exists( 'tmdt_block_fields' ) ) {
	/**
	 * Ô chỉnh của từng khối (đọc blocks/<tên>/fields.php; khối không có file này thì không có ô chỉnh),
	 * gửi sang editor-blocks.js. Tên khối = "tmdt/" + tên thư mục.
	 *
	 * @return array [ 'tmdt/<tên>' => [ ô chỉnh ] ]
	 */
	function tmdt_block_fields() {
		$out = array();
		foreach ( (array) glob( TMDT_CHILD_DIR . '/blocks/*/block.json' ) as $tmdt_file ) {
			$tmdt_fields = dirname( $tmdt_file ) . '/fields.php';

			$out[ 'tmdt/' . basename( dirname( $tmdt_file ) ) ] = file_exists( $tmdt_fields ) ? include $tmdt_fields : array();
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_block_editor_assets' ) ) {
	/**
	 * Trình soạn thảo: gửi danh sách ô chỉnh cho editor-blocks.js; nạp font Be Vietnam Pro
	 * (main.css nạp qua add_editor_style để chỉ áp dụng trong vùng soạn thảo).
	 */
	function tmdt_block_editor_assets() {
		wp_add_inline_script(
			'tmdt-editor-blocks',
			'window.tmdtBlockFields = ' . wp_json_encode( tmdt_block_fields() ) . ';',
			'before'
		);
	}
}
add_action( 'enqueue_block_editor_assets', 'tmdt_block_editor_assets' );

if ( ! function_exists( 'tmdt_block_editor_fonts' ) ) {
	/**
	 * Font của giao diện trong vùng soạn thảo (khung iframe của trình soạn thảo nhận style từ hook này).
	 */
	function tmdt_block_editor_fonts() {
		if ( ! is_admin() ) {
			return;
		}
		wp_enqueue_style(
			'tmdt-fonts',
			'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap',
			array(),
			null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts tự quản lý version.
		);
	}
}
add_action( 'enqueue_block_assets', 'tmdt_block_editor_fonts' );

if ( ! function_exists( 'tmdt_block_editor_styles' ) ) {
	/**
	 * CSS giao diện GGStudio trong trình soạn thảo, để khối trong admin cùng màu, cùng font với ngoài web.
	 * WordPress tự giới hạn các file này trong vùng soạn thảo (.editor-styles-wrapper).
	 * Bỏ editor-style.css của Woodmart vì Trang dùng giao diện GGStudio, không dùng CSS Woodmart.
	 */
	function tmdt_block_editor_styles() {
		remove_editor_styles();
		add_theme_support( 'editor-styles' );

		$styles = array( 'assets/css/main.css' );
		foreach ( array( 'messages', 'auth', 'account', 'content', 'checkout', 'profile' ) as $tmdt_group ) {
			if ( file_exists( TMDT_CHILD_DIR . '/assets/css/pages/' . $tmdt_group . '.css' ) ) {
				$styles[] = 'assets/css/pages/' . $tmdt_group . '.css';
			}
		}
		$styles[] = 'assets/css/editor.css';

		add_editor_style( $styles );
	}
}
add_action( 'after_setup_theme', 'tmdt_block_editor_styles', 20 );

if ( ! function_exists( 'tmdt_block_editor_strip_parent_css' ) ) {
	/**
	 * Bỏ CSS trình soạn thảo của Woodmart (font Poppins, màu tiêu đề, lề danh sách) khỏi vùng soạn thảo,
	 * vì nó đè lên bản xem trước khối GGStudio. Chỉ bỏ trong khung vùng soạn thảo (iframe);
	 * phần còn lại của admin giữ nguyên (CSS này còn định dạng các hộp tùy chọn bên dưới).
	 *
	 * @param array $settings Cài đặt trình soạn thảo.
	 * @return array
	 */
	function tmdt_block_editor_strip_parent_css( $settings ) {
		if ( empty( $settings['__unstableResolvedAssets']['styles'] ) ) {
			return $settings;
		}

		$settings['__unstableResolvedAssets']['styles'] = preg_replace(
			array(
				'#<link[^>]+id=[\'"](wd-gutenberg-editor-style|wd-gutenberg-editor-blocks-style|wd-admin-base)-css[\'"][^>]*>\s*#',
				'#<style[^>]+id=[\'"]wd-gutenberg-editor-custom-inline-css[\'"][^>]*>.*?</style>\s*#s',
			),
			'',
			$settings['__unstableResolvedAssets']['styles']
		);

		return $settings;
	}
}
add_filter( 'block_editor_settings_all', 'tmdt_block_editor_strip_parent_css', 20 );

if ( ! function_exists( 'tmdt_block_category' ) ) {
	/**
	 * Nhóm "GGStudio" đứng đầu bảng chèn khối.
	 *
	 * @param array $categories Nhóm khối có sẵn.
	 * @return array
	 */
	function tmdt_block_category( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'tmdt',
				'title' => __( 'GGStudio', 'woodmart-child' ),
				'icon'  => null,
			)
		);
		return $categories;
	}
}
// Chạy sau Woodmart (100000), vì Woodmart cũng chèn nhóm "Xtemos" của nó lên đầu.
add_filter( 'block_categories_all', 'tmdt_block_category', 100001 );

if ( ! function_exists( 'tmdt_block_layouts' ) ) {
	/**
	 * Bố cục mặc định (chuỗi khối) của từng Trang GGStudio.
	 * Mỗi mục: tên bố cục => [ 'title' => tên hiện trong mẫu khối, 'page' => slug Trang, 'blocks' => [ [ tên khối, thuộc tính ] ] ].
	 * Thuộc tính để trống thì khối dùng giá trị mặc định trong block.json.
	 *
	 * @return array
	 */
	function tmdt_block_layouts() {
		return array(
			'home'    => array(
				'title'  => __( 'Trang chủ', 'woodmart-child' ),
				'page'   => 'trang-chu',
				'blocks' => array(
					array( 'tmdt/home-hero', array() ),
					array( 'tmdt/home-services', array() ),
					array( 'tmdt/home-online', array() ),
					array( 'tmdt/home-featured', array() ),
					array( 'tmdt/home-editors', array() ),
					array( 'tmdt/home-how', array() ),
					array( 'tmdt/home-ranking', array() ),
					array( 'tmdt/home-trust', array() ),
					array( 'tmdt/home-cta', array() ),
				),
			),
			'partners' => array(
				'title'  => __( 'Thuê Player', 'woodmart-child' ),
				'page'   => 'thue-player',
				'blocks' => array(
					array( 'tmdt/rent-hero', array( 'type' => 'partner' ) ),
					array( 'tmdt/rent-list', array( 'type' => 'partner' ) ),
				),
			),
			'coaches'  => array(
				'title'  => __( 'Thuê Coach', 'woodmart-child' ),
				'page'   => 'thue-coach',
				'blocks' => array(
					array( 'tmdt/rent-hero', array( 'type' => 'coach' ) ),
					array( 'tmdt/rent-list', array( 'type' => 'coach' ) ),
				),
			),
			'editors'  => array(
				'title'  => __( 'Dịch vụ Editor', 'woodmart-child' ),
				'page'   => 'dich-vu-editor',
				'blocks' => array(
					array( 'tmdt/rent-hero', array( 'type' => 'editor' ) ),
					array( 'tmdt/rent-list', array( 'type' => 'editor' ) ),
				),
			),
			'chat' => array(
				'title'  => __( 'Tin nhắn', 'woodmart-child' ),
				'page'   => 'tin-nhan',
				'blocks' => array(
					array( 'tmdt/chat', array() ),
				),
			),
			'login' => array(
				'title'  => __( 'Đăng nhập', 'woodmart-child' ),
				'page'   => 'dang-nhap',
				'blocks' => array(
					array( 'tmdt/auth', array( 'mode' => 'login' ) ),
				),
			),
			'register' => array(
				'title'  => __( 'Đăng ký', 'woodmart-child' ),
				'page'   => 'dang-ky',
				'blocks' => array(
					array( 'tmdt/auth', array( 'mode' => 'register' ) ),
				),
			),
			'following' => array(
				'title'  => __( 'Danh sách theo dõi', 'woodmart-child' ),
				'page'   => 'theo-doi',
				'blocks' => array(
					array( 'tmdt/account-following', array() ),
				),
			),
			'orders' => array(
				'title'  => __( 'Lịch sử đặt đơn', 'woodmart-child' ),
				'page'   => 'don-cua-toi',
				'blocks' => array(
					array( 'tmdt/account-head', array( 'desc' => __( 'Player và Coach tính theo giờ. Editor là phí kết nối để mở chat trong 1 giờ.', 'woodmart-child' ) ) ),
					array( 'tmdt/account-orders', array() ),
				),
			),
			'dashboard' => array(
				'title'  => __( 'Kênh Provider', 'woodmart-child' ),
				'page'   => 'kenh-provider',
				'blocks' => array(
					array( 'tmdt/account-head', array( 'desc' => __( 'Theo dõi dịch vụ đang cung cấp, thu nhập và khách đang nhắn tin.', 'woodmart-child' ) ) ),
					array( 'tmdt/account-dash-accept', array() ),
					array( 'tmdt/account-dash-stats', array() ),
					array( 'tmdt/account-dash-income', array() ),
					array( 'tmdt/account-dash-inbox', array() ),
				),
			),
			'wallet' => array(
				'title'  => __( 'Ví kim cương', 'woodmart-child' ),
				'page'   => 'vi',
				'blocks' => array(
					array( 'tmdt/account-head', array( 'desc' => __( 'Kim cương nạp dùng để thuê. Kim cương nhận được khi làm Provider thì rút về ngân hàng.', 'woodmart-child' ) ) ),
					array( 'tmdt/account-wallet-cards', array() ),
					array( 'tmdt/account-wallet-spending', array() ),
					array( 'tmdt/account-wallet-recent', array() ),
				),
			),
			'wallet_history' => array(
				'title'  => __( 'Lịch sử ví', 'woodmart-child' ),
				'page'   => 'lich-su-vi',
				'blocks' => array(
					array( 'tmdt/account-head', array( 'desc' => __( 'Nạp, chi cho từng dịch vụ, kim cương nhận được khi làm Provider và tiền hoàn.', 'woodmart-child' ) ) ),
					array( 'tmdt/account-history', array() ),
				),
			),
			'topup' => array(
				'title'  => __( 'Nạp kim cương', 'woodmart-child' ),
				'page'   => 'nap-kim-cuong',
				'blocks' => array(
					array( 'tmdt/account-head', array( 'desc' => __( 'Nạp tiền để nhận kim cương, dùng thuê Player, Coach và kết nối Editor.', 'woodmart-child' ) ) ),
					array( 'tmdt/account-topup', array() ),
				),
			),
			'profile' => array(
				'title'  => __( 'Thông tin cá nhân', 'woodmart-child' ),
				'page'   => 'thong-tin-ca-nhan',
				'blocks' => array(
					array( 'tmdt/account-head', array( 'desc' => __( 'Thông tin hiện trên hồ sơ của bạn. Số điện thoại cần xác minh trước khi thanh toán hoặc nhận khách.', 'woodmart-child' ) ) ),
					array( 'tmdt/account-profile', array() ),
				),
			),
			'apply' => array(
				'title'  => __( 'Trở thành Provider', 'woodmart-child' ),
				'page'   => 'dang-ky-provider',
				'blocks' => array(
					array( 'tmdt/account-head', array( 'desc' => __( 'Một tài khoản đăng ký được nhiều dịch vụ, không giới hạn số game. Admin từ chối thì hoàn phí đăng ký.', 'woodmart-child' ) ) ),
					array( 'tmdt/account-apply', array() ),
				),
			),
			'provider_profile' => array(
				'title'  => __( 'Hồ sơ Provider', 'woodmart-child' ),
				'page'   => 'ho-so-provider',
				'blocks' => array(
					array( 'tmdt/account-head', array( 'desc' => __( 'Sửa hồ sơ công khai từng dịch vụ bạn đã mở: ảnh, giới thiệu, giá, sản phẩm (Editor), minh chứng rank (Coach).', 'woodmart-child' ) ) ),
					array( 'tmdt/account-provider-profile', array() ),
				),
			),
			'ranking' => array(
				'title'  => __( 'Bảng xếp hạng', 'woodmart-child' ),
				'page'   => 'bang-xep-hang',
				'blocks' => array(
					array( 'tmdt/ranking', array() ),
				),
			),
		);
	}
}

if ( ! function_exists( 'tmdt_block_layout' ) ) {
	/**
	 * Chuỗi khối (HTML comment của Gutenberg) của một bố cục.
	 *
	 * @param string $key   Tên bố cục trong tmdt_block_layouts().
	 * @param array  $attrs Thuộc tính ghi đè theo vị trí khối: [ vị trí => [ thuộc tính ] ].
	 * @return string
	 */
	function tmdt_block_layout( $key, $attrs = array() ) {
		$layouts = tmdt_block_layouts();
		if ( empty( $layouts[ $key ] ) ) {
			return '';
		}

		$out = array();
		foreach ( $layouts[ $key ]['blocks'] as $i => $def ) {
			$block_attrs = isset( $attrs[ $i ] ) ? array_merge( $def[1], $attrs[ $i ] ) : $def[1];
			$out[]       = serialize_block(
				array(
					'blockName'    => $def[0],
					'attrs'        => $block_attrs,
					'innerBlocks'  => array(),
					'innerHTML'    => '',
					'innerContent' => array(),
				)
			);
		}
		return implode( "\n\n", $out );
	}
}

if ( ! function_exists( 'tmdt_register_block_patterns' ) ) {
	/**
	 * Mẫu khối "GGStudio": mỗi Trang một mẫu bố cục đầy đủ, để chèn lại khi lỡ xoá khối.
	 */
	function tmdt_register_block_patterns() {
		register_block_pattern_category( 'tmdt', array( 'label' => __( 'GGStudio', 'woodmart-child' ) ) );

		foreach ( tmdt_block_layouts() as $key => $layout ) {
			register_block_pattern(
				'tmdt/layout-' . $key,
				array(
					/* translators: %s: tên Trang. */
					'title'       => sprintf( __( 'GGStudio: %s (bố cục đầy đủ)', 'woodmart-child' ), $layout['title'] ),
					'description' => __( 'Bố cục mặc định của Trang, gồm các khối GGStudio theo thứ tự ngoài web.', 'woodmart-child' ),
					'categories'  => array( 'tmdt' ),
					'postTypes'   => array( 'page' ),
					'content'     => tmdt_block_layout( $key ),
				)
			);
		}
	}
}
add_action( 'init', 'tmdt_register_block_patterns' );

if ( ! function_exists( 'tmdt_the_blocks' ) ) {
	/**
	 * Vẽ nội dung Trang (các khối) trong template. Trang chưa có khối nào thì vẽ bố cục mặc định,
	 * để web không bị trống khi chưa chạy tools/seed-page-blocks.php hoặc khi lỡ xoá hết khối.
	 *
	 * @param string $layout Tên bố cục trong tmdt_block_layouts().
	 */
	function tmdt_the_blocks( $layout ) {
		while ( have_posts() ) {
			the_post();
			echo '<div class="tmdt-blocks tmdt-blocks--' . esc_attr( $layout ) . '">';
			if ( has_blocks( get_post() ) ) {
				the_content();
			} else {
				echo apply_filters( 'the_content', tmdt_block_layout( $layout ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML do các khối GGStudio vẽ, đã escape trong render.php.
			}
			echo '</div>';
		}
	}
}

if ( ! function_exists( 'tmdt_block_text' ) ) {
	/**
	 * Lấy chữ từ thuộc tính khối; để trống thì dùng giá trị dự phòng.
	 *
	 * @param array  $attributes Thuộc tính khối.
	 * @param string $key        Tên thuộc tính.
	 * @param string $fallback   Giá trị khi thuộc tính trống.
	 * @return string
	 */
	function tmdt_block_text( $attributes, $key, $fallback = '' ) {
		$value = isset( $attributes[ $key ] ) && is_scalar( $attributes[ $key ] ) ? trim( (string) $attributes[ $key ] ) : '';
		return '' !== $value ? $value : (string) $fallback;
	}
}

if ( ! function_exists( 'tmdt_block_icon_options' ) ) {
	/**
	 * Các icon chọn được cho mục trong khối (ô "Icon" ở cột phải).
	 *
	 * @return array [ [ 'value' => tên icon, 'label' => tên hiển thị ] ]
	 */
	function tmdt_block_icon_options() {
		$icons = array(
			'gem'      => __( 'Kim cương', 'woodmart-child' ),
			'message'  => __( 'Tin nhắn', 'woodmart-child' ),
			'check'    => __( 'Dấu tích', 'woodmart-child' ),
			'shield'   => __( 'Khiên', 'woodmart-child' ),
			'trophy'   => __( 'Cúp', 'woodmart-child' ),
			'star'     => __( 'Ngôi sao', 'woodmart-child' ),
			'crown'    => __( 'Vương miện', 'woodmart-child' ),
			'users'    => __( 'Nhóm người (Player)', 'woodmart-child' ),
			'cap'      => __( 'Mũ học (Coach)', 'woodmart-child' ),
			'film'     => __( 'Cuộn phim (Editor)', 'woodmart-child' ),
			'clapper'  => __( 'Bảng clapper', 'woodmart-child' ),
			'user'     => __( 'Người', 'woodmart-child' ),
			'game'     => __( 'Tay cầm game', 'woodmart-child' ),
			'bolt'     => __( 'Tia sét', 'woodmart-child' ),
			'heart'    => __( 'Trái tim', 'woodmart-child' ),
			'gift'     => __( 'Quà', 'woodmart-child' ),
			'clock'    => __( 'Đồng hồ', 'woodmart-child' ),
			'calendar' => __( 'Lịch', 'woodmart-child' ),
			'wallet'   => __( 'Ví', 'woodmart-child' ),
			'coin'     => __( 'Đồng xu', 'woodmart-child' ),
			'target'   => __( 'Mục tiêu', 'woodmart-child' ),
			'chart'    => __( 'Biểu đồ', 'woodmart-child' ),
			'bell'     => __( 'Chuông', 'woodmart-child' ),
			'list'     => __( 'Danh sách', 'woodmart-child' ),
		);
		$out = array();
		foreach ( $icons as $value => $label ) {
			$out[] = array(
				'value' => $value,
				'label' => $label,
			);
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_block_head' ) ) {
	/**
	 * Đầu khối trang chủ: icon tròn, tiêu đề + dòng phụ, link "Xem thêm" (giống front-page.php cũ).
	 * Tiêu đề, dòng phụ, chữ link sửa trực tiếp được (thuộc tính title, sub, more).
	 *
	 * @param array $args icon, tone (green|amber|purple|''), id (id của h2), title, sub, more_url, more, extra (HTML chèn trước link).
	 * @return string
	 */
	function tmdt_block_head( $args ) {
		$a = wp_parse_args(
			$args,
			array(
				'icon'     => '',
				'tone'     => '',
				'id'       => '',
				'title'    => '',
				'sub'      => '',
				'more_url' => '',
				'more'     => '',
				'extra'    => '',
			)
		);

		$html  = '<header class="tmdt-block__head">';
		$html .= '<span class="tmdt-block__icon' . ( $a['tone'] ? ' tmdt-block__icon--' . esc_attr( $a['tone'] ) : '' ) . '">' . tmdt_icon( $a['icon'], 18 ) . '</span>';
		$html .= '<div class="tmdt-block__title">';
		$html .= '<h2 id="' . esc_attr( $a['id'] ) . '"' . tmdt_block_edit( 'title' ) . '>' . esc_html( $a['title'] ) . '</h2>';
		if ( '' !== $a['sub'] ) {
			$html .= '<p' . tmdt_block_edit( 'sub' ) . '>' . esc_html( $a['sub'] ) . '</p>';
		}
		$html .= '</div>';
		$html .= $a['extra'];
		if ( $a['more_url'] && '' !== $a['more'] ) {
			$html .= '<a class="tmdt-block__more" href="' . esc_url( $a['more_url'] ) . '"' . tmdt_block_edit( 'more' ) . '>' . esc_html( $a['more'] ) . tmdt_icon( 'chevron', 14 ) . '</a>';
		}
		return $html . '</header>';
	}
}

if ( ! function_exists( 'tmdt_block_items' ) ) {
	/**
	 * Danh sách mục (thuộc tính dạng mảng) của khối, mỗi mục chắc chắn là mảng có đủ các ô.
	 *
	 * @param array $attributes Thuộc tính khối.
	 * @param string $key       Tên thuộc tính.
	 * @param array  $fields    Ô mặc định của mỗi mục: [ ô => giá trị ].
	 * @return array
	 */
	function tmdt_block_items( $attributes, $key, $fields ) {
		$out = array();
		if ( isset( $attributes[ $key ] ) && is_array( $attributes[ $key ] ) ) {
			foreach ( $attributes[ $key ] as $item ) {
				$out[] = tmdt_block_item( $item, $fields );
			}
		}
		return $out;
	}
}

if ( ! function_exists( 'tmdt_block_item' ) ) {
	/**
	 * Một mục trong danh sách của khối: đủ các ô, mỗi ô là chữ/số/đúng-sai.
	 * Thuộc tính dạng mảng không có lược đồ cho từng mục, nên ô bị sửa tay thành mảng/đối tượng
	 * (trình soạn thảo mã) thì dùng giá trị mặc định thay vì in ra "Array".
	 *
	 * @param mixed $item   Mục (thường là mảng).
	 * @param array $fields Ô mặc định: [ ô => giá trị ].
	 * @return array
	 */
	function tmdt_block_item( $item, $fields ) {
		$item = wp_parse_args( is_array( $item ) ? $item : array(), $fields );
		foreach ( $fields as $field => $default ) {
			if ( ! is_scalar( $item[ $field ] ) && null !== $item[ $field ] ) {
				$item[ $field ] = $default;
			}
		}
		return $item;
	}
}

if ( ! function_exists( 'tmdt_brand_text' ) ) {
	/**
	 * Thay {thuong_hieu} trong chữ của khối bằng tên thương hiệu (Tùy biến → GGStudio).
	 *
	 * @param string $text Chữ.
	 * @return string
	 */
	function tmdt_brand_text( $text ) {
		return str_replace( '{thuong_hieu}', tmdt_brand_name(), (string) $text );
	}
}

if ( ! function_exists( 'tmdt_is_block_preview' ) ) {
	/**
	 * Đang vẽ bản xem trước cho trình soạn thảo (REST /wp/v2/block-renderer/) hay không.
	 *
	 * @return bool
	 */
	function tmdt_is_block_preview() {
		if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST || ! current_user_can( 'edit_posts' ) ) {
			return false;
		}
		$route = isset( $GLOBALS['wp']->query_vars['rest_route'] ) ? (string) $GLOBALS['wp']->query_vars['rest_route'] : '';
		return 0 === strpos( $route, '/wp/v2/block-renderer/' );
	}
}

if ( ! function_exists( 'tmdt_block_edit_span' ) ) {
	/**
	 * Chữ sửa trực tiếp được khi nó nằm chung thẻ với thứ khác (vd tiêu đề + số đếm nhỏ): trong bản xem trước
	 * bọc chữ bằng <span data-tmdt-edit>, ngoài web in chữ như cũ (không thêm thẻ).
	 *
	 * @param string $path Tên thuộc tính (như tmdt_block_edit()).
	 * @param string $text Chữ (chưa escape).
	 * @return string HTML đã escape.
	 */
	function tmdt_block_edit_span( $path, $text ) {
		return tmdt_is_block_preview() ? '<span' . tmdt_block_edit( $path ) . '>' . esc_html( $text ) . '</span>' : esc_html( $text );
	}
}

if ( ! function_exists( 'tmdt_block_edit' ) ) {
	/**
	 * Đánh dấu một chữ trong khối để sửa trực tiếp trong trình soạn thảo: bấm vào chữ ở bản xem trước là gõ được,
	 * rời chuột ra thì lưu vào thuộc tính khối (assets/js/editor-blocks.js). Ngoài web không in gì.
	 *
	 * @param string $path Tên thuộc tính; mục trong danh sách viết "tên.vị-trí.ô" (vd "steps.0.title").
	 * @return string Thuộc tính HTML (đã escape) hoặc chuỗi rỗng.
	 */
	function tmdt_block_edit( $path ) {
		return tmdt_is_block_preview() ? ' data-tmdt-edit="' . esc_attr( $path ) . '"' : '';
	}
}
