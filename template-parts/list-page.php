<?php
/**
 * Khung trang danh sách Provider của một dịch vụ (Thuê Partner, Thuê Coach, Dịch vụ Editor):
 * cột chọn game bên trái + cột chính. Cột chính là nội dung của Trang (Trang → Sửa): khối
 * "Trang thuê: Dải đầu trang" (blocks/rent-hero) và "Trang thuê: Danh sách Provider" (blocks/rent-list).
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts() trong inc/blocks.php).
 *
 * $args: type (partner | coach | editor).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_type    = $args['type'];
$tmdt_layouts = array(
	'partner' => 'partners',
	'coach'   => 'coaches',
	'editor'  => 'editors',
);
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- bộ lọc chỉ đọc qua GET.
$tmdt_game = isset( $_GET['game'] ) ? sanitize_title( wp_unslash( $_GET['game'] ) ) : '';
?>
<div class="tmdt-listpage tmdt-listpage--<?php echo esc_attr( $tmdt_type ); ?>">
	<?php
	get_template_part(
		'template-parts/game-sidebar',
		null,
		array(
			'base'    => get_permalink(),
			'current' => $tmdt_game,
			'no_hot'  => true,
		)
	);
	?>

	<div class="tmdt-listpage__main">
		<?php tmdt_the_blocks( $tmdt_layouts[ $tmdt_type ] ); ?>
	</div>
</div>
