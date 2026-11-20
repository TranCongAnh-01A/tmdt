<?php
/**
 * Nạp CSS/JS của child theme.
 *
 * - Trang dùng giao diện GGStudio (trang chủ, hồ sơ Provider, page-templates/): nạp font + main.css + main.js
 *   và gỡ CSS/JS của Woodmart để không đè giao diện.
 * - Các trang còn lại (blog, trang của plugin...): giữ nguyên Woodmart + style.css của child.
 *
 * Priority 10010: Woodmart nạp style rất muộn, child phải nạp sau.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_asset_version' ) ) {
	/**
	 * Lấy version theo thời gian sửa file để trình duyệt không giữ cache cũ.
	 *
	 * @param string $relative_path Đường dẫn file tính từ thư mục child theme.
	 * @return string|false
	 */
	function tmdt_asset_version( $relative_path ) {
		$file = get_stylesheet_directory() . '/' . ltrim( $relative_path, '/' );
		return file_exists( $file ) ? (string) filemtime( $file ) : false;
	}
}

if ( ! function_exists( 'tmdt_enqueue_assets' ) ) {
	/**
	 * Nạp CSS/JS theo loại trang.
	 */
	function tmdt_enqueue_assets() {
		$uri = get_stylesheet_directory_uri();

		if ( ! tmdt_is_app_page() ) {
			wp_enqueue_style( 'child-style', $uri . '/style.css', array( 'woodmart-style' ), tmdt_asset_version( 'style.css' ) );
			return;
		}

		// Be Vietnam Pro: có đủ dấu tiếng Việt (bộ màu "Đêm sao").
		wp_enqueue_style(
			'tmdt-fonts',
			'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap',
			array(),
			null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts tự quản lý version.
		);

		wp_enqueue_style( 'tmdt-main', $uri . '/assets/css/main.css', array( 'tmdt-fonts' ), tmdt_asset_version( 'assets/css/main.css' ) );

		wp_enqueue_script( 'tmdt-main', $uri . '/assets/js/main.js', array(), tmdt_asset_version( 'assets/js/main.js' ), true );

		// CSS/JS riêng theo nhóm trang (nạp sau main.css / main.js). Mỗi nhóm một file để chỉnh song song không đụng nhau:
		// messages (Tin nhắn + Bảng xếp hạng), auth (Đăng nhập / Đăng ký), account (khu tài khoản), content (trang chữ),
		// checkout (popup thanh toán Thuê / Đặt lịch / Kết nối, dùng trên mọi trang), woo (trang thanh toán đơn / đã nhận đơn của WooCommerce).
		foreach ( array( 'messages', 'auth', 'account', 'content', 'checkout', 'profile', 'woo' ) as $tmdt_group ) {
			$tmdt_css = 'assets/css/pages/' . $tmdt_group . '.css';
			$tmdt_js  = 'assets/js/pages/' . $tmdt_group . '.js';
			if ( tmdt_asset_version( $tmdt_css ) ) {
				wp_enqueue_style( 'tmdt-page-' . $tmdt_group, $uri . '/' . $tmdt_css, array( 'tmdt-main' ), tmdt_asset_version( $tmdt_css ) );
			}
			if ( tmdt_asset_version( $tmdt_js ) ) {
				wp_enqueue_script( 'tmdt-page-' . $tmdt_group, $uri . '/' . $tmdt_js, array( 'tmdt-main' ), tmdt_asset_version( $tmdt_js ), true );
			}
		}

		// Dữ liệu cho popup thanh toán (Thuê / Đặt lịch / Kết nối).
		if ( wp_script_is( 'tmdt-page-checkout', 'enqueued' ) ) {
			wp_add_inline_script( 'tmdt-page-checkout', 'window.tmdtCheckout = ' . wp_json_encode( tmdt_checkout_data() ) . ';', 'before' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'tmdt_enqueue_assets', 10010 );

if ( ! function_exists( 'tmdt_is_parent_asset' ) ) {
	/**
	 * Một handle CSS/JS có thuộc Woodmart (theme cha hoặc woodmart-core) không.
	 *
	 * @param string          $handle Tên handle.
	 * @param WP_Dependencies $deps   $wp_styles hoặc $wp_scripts.
	 * @return bool
	 */
	function tmdt_is_parent_asset( $handle, $deps ) {
		if ( 0 === strpos( $handle, 'wd-' ) || 0 === strpos( $handle, 'woodmart' ) || 0 === strpos( $handle, 'xts-' ) ) {
			return true;
		}

		// Slider Revolution nạp trên mọi trang dù không có slider: bỏ trên giao diện TMDT cho nhẹ.
		if ( in_array( $handle, array( 'sr7css', 'tp-tools', 'sr7' ), true ) ) {
			return true;
		}

		$src = isset( $deps->registered[ $handle ] ) ? (string) $deps->registered[ $handle ]->src : '';

		return false !== strpos( $src, '/themes/woodmart/' ) || false !== strpos( $src, '/plugins/woodmart-core/' );
	}
}

if ( ! function_exists( 'tmdt_strip_parent_assets' ) ) {
	/**
	 * Gỡ CSS/JS của Woodmart trên các trang dùng giao diện TMDT.
	 * CSS/JS của plugin khác (vd plugin thanh toán) được giữ nguyên.
	 */
	function tmdt_strip_parent_assets() {
		if ( ! tmdt_is_app_page() ) {
			return;
		}

		global $wp_styles, $wp_scripts;

		foreach ( array( $wp_styles, $wp_scripts ) as $deps ) {
			if ( ! $deps instanceof WP_Dependencies ) {
				continue;
			}

			foreach ( (array) $deps->queue as $handle ) {
				if ( tmdt_is_parent_asset( $handle, $deps ) ) {
					$deps->dequeue( $handle );
				}
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'tmdt_strip_parent_assets', 100000 );
add_action( 'wp_print_footer_scripts', 'tmdt_strip_parent_assets', 1 );

if ( ! function_exists( 'tmdt_remove_parent_output' ) ) {
	/**
	 * Gỡ các phần HTML Woodmart tự chèn vào <head> và cuối trang (thanh công cụ dính đáy,
	 * thẻ viewport chặn zoom...) trên các trang dùng giao diện TMDT.
	 */
	function tmdt_remove_parent_output() {
		if ( ! tmdt_is_app_page() ) {
			return;
		}

		remove_action( 'wp_head', 'woodmart_meta_viewport' );
		remove_action( 'wp_footer', 'woodmart_sticky_toolbar_template' );
		remove_action( 'wp_footer', 'woodmart_extra_footer_action', 500 );
		remove_action( 'wp_footer', 'woodmart_enqueue_inline_style_anchor', 10 );
	}
}
add_action( 'wp', 'tmdt_remove_parent_output' );
