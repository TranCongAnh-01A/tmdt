<?php
/**
 * Woodmart Child - functions.php
 *
 * File này chỉ dùng để nạp các file trong inc/. Code thật viết trong inc/.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

define( 'TMDT_CHILD_DIR', get_stylesheet_directory() );
define( 'TMDT_CHILD_URI', get_stylesheet_directory_uri() );

require_once TMDT_CHILD_DIR . '/inc/setup.php';
require_once TMDT_CHILD_DIR . '/inc/customizer.php';
require_once TMDT_CHILD_DIR . '/inc/post-types.php';
// Ví kim cương: nạp trước data.php để tmdt_wallet_balance() thật thay hàm minh họa cũ (data.php chỉ khai báo khi chưa có).
require_once TMDT_CHILD_DIR . '/inc/wallet.php';
require_once TMDT_CHILD_DIR . '/inc/data.php';
require_once TMDT_CHILD_DIR . '/inc/demo-data.php';
require_once TMDT_CHILD_DIR . '/inc/template-helpers.php';
require_once TMDT_CHILD_DIR . '/inc/auth.php';
require_once TMDT_CHILD_DIR . '/inc/provider-apply.php';
require_once TMDT_CHILD_DIR . '/inc/provider-profile.php';
require_once TMDT_CHILD_DIR . '/inc/enqueue.php';
require_once TMDT_CHILD_DIR . '/inc/blocks.php';
require_once TMDT_CHILD_DIR . '/inc/hooks.php';
require_once TMDT_CHILD_DIR . '/inc/shortcodes.php';

/**
 * Tích hợp plugin: mỗi plugin một file trong inc/plugins/, chỉ nạp khi plugin đang bật.
 * Thêm plugin mới: tạo inc/plugins/<ten>.php rồi thêm một dòng vào mảng dưới đây.
 */
add_action(
	'after_setup_theme',
	function () {
		$integrations = array(
			'woocommerce' => class_exists( 'WooCommerce' ),
		);

		foreach ( $integrations as $file => $is_active ) {
			$path = TMDT_CHILD_DIR . '/inc/plugins/' . $file . '.php';
			if ( $is_active && file_exists( $path ) ) {
				require_once $path;
			}
		}
	},
	5
);
