<?php
/**
 * Nạp CSS/JS của child theme.
 *
 * Priority 10010: Woodmart nạp style rất muộn, child phải nạp sau để ghi đè được.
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
	 * Nạp style.css, assets/css/main.css và assets/js/main.js.
	 */
	function tmdt_enqueue_assets() {
		$uri = get_stylesheet_directory_uri();

		wp_enqueue_style( 'child-style', $uri . '/style.css', array( 'woodmart-style' ), tmdt_asset_version( 'style.css' ) );

		wp_enqueue_style( 'tmdt-main', $uri . '/assets/css/main.css', array( 'child-style' ), tmdt_asset_version( 'assets/css/main.css' ) );

		wp_enqueue_script( 'tmdt-main', $uri . '/assets/js/main.js', array( 'jquery' ), tmdt_asset_version( 'assets/js/main.js' ), true );

		// Truyền dữ liệu PHP sang JS khi cần (dùng trong JS: tmdtData.ajaxUrl).
		wp_localize_script(
			'tmdt-main',
			'tmdtData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'tmdt_nonce' ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'tmdt_enqueue_assets', 10010 );
