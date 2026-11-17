<?php
/**
 * Trang chủ: nơi tổng hợp 3 dịch vụ (Partner, Coach, Editor).
 *
 * Khung: cột game bên trái (template-parts/game-sidebar.php) + cột chính. Cột chính là nội dung của Trang "Trang chủ"
 * (Trang → Trang chủ → Sửa): các khối GGStudio "Trang chủ: ..." trong blocks/home-*, sắp xếp, thêm/bớt, sửa chữ được.
 * Trang chưa có khối thì vẽ bố cục mặc định (tmdt_block_layouts()['home'] trong inc/blocks.php):
 * banner (kèm dòng "vừa thuê") → 3 ô dịch vụ → Đang online → Nổi bật → Dịch vụ Editor → Cách hoạt động →
 * Bảng xếp hạng tháng → Vì sao an toàn → Kêu gọi làm Provider.
 *
 * Mỗi Provider chỉ xuất hiện một lần trong các khối trừ bảng xếp hạng (tmdt_home_lists()).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );
?>
<div class="tmdt-home">
	<?php
	get_template_part(
		'template-parts/game-sidebar',
		null,
		array(
			'base' => tmdt_url( 'partners' ),
			'home' => true,
		)
	);
	?>

	<div class="tmdt-home__main">
		<?php tmdt_the_blocks( 'home' ); ?>
	</div>
</div>
<?php
get_footer( 'tmdt' );
