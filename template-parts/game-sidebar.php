<?php
/**
 * Cột game bên trái (trang chủ, Thuê Coach, Highlight). Nhóm game quản lý ở Provider → Game:
 * game cha (vd "Game PC") là nhóm, game con là mục trong nhóm.
 *
 * $args: base (đường dẫn trang lọc), current (slug game đang chọn), all_label (chữ của mục "Tất cả").
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_base    = $args['base'];
$tmdt_current = isset( $args['current'] ) ? $args['current'] : null; // null: không đánh dấu mục nào (trang chủ).
$tmdt_groups  = tmdt_game_groups();
?>
<aside class="tmdt-gameside" aria-label="<?php esc_attr_e( 'Chọn game', 'woodmart-child' ); ?>">
	<div class="tmdt-gameside__scroll">
		<?php foreach ( $tmdt_groups as $tmdt_i => $tmdt_group ) : ?>
			<section class="tmdt-gamegroup" data-collapse>
				<button class="tmdt-gamegroup__head" type="button" aria-expanded="true" data-collapse-toggle>
					<span class="tmdt-gamegroup__icon"><?php echo tmdt_icon( $tmdt_group['icon'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php echo esc_html( $tmdt_group['title'] ); ?></span>
					<span class="tmdt-gamegroup__caret"><?php echo tmdt_icon( 'caret', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
				<ul class="tmdt-gamegroup__list">
					<?php foreach ( $tmdt_group['games'] as $tmdt_slug => $tmdt_game ) : ?>
						<li>
							<a class="tmdt-gamelink<?php echo $tmdt_slug === $tmdt_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'game', $tmdt_slug, $tmdt_base ) ); ?>"<?php echo $tmdt_slug === $tmdt_current ? ' aria-current="page"' : ''; ?>>
								<?php echo tmdt_game_tile( $tmdt_slug, $tmdt_game['short'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $tmdt_game['name'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>

		<a class="tmdt-gamegroup tmdt-gamegroup__head tmdt-gamegroup--all<?php echo '' === $tmdt_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_base ); ?>">
			<span class="tmdt-gamegroup__icon"><?php echo tmdt_icon( 'grid', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span><?php echo esc_html( isset( $args['all_label'] ) ? $args['all_label'] : __( 'Tất cả', 'woodmart-child' ) ); ?></span>
		</a>
	</div>
</aside>
