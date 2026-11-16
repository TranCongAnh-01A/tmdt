<?php
/**
 * Cột game bên trái (trang chủ, Thuê Coach, Highlight). Nhóm game quản lý ở Provider → Game:
 * game cha (vd "Game PC") là nhóm, game con là mục trong nhóm. Nhóm "Hot" (đầu tiên) hiện số Provider.
 * Hộp khuyến mãi cuối cột sửa ở Tùy biến → GGStudio (để trống tiêu đề thì ẩn).
 *
 * $args: base (đường dẫn trang lọc), current (slug game đang chọn), all_label (chữ của mục "Tất cả").
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_base    = $args['base'];
$tmdt_current = isset( $args['current'] ) ? $args['current'] : null; // null: không đánh dấu mục nào (trang chủ).
$tmdt_groups  = tmdt_game_groups();
$tmdt_promo   = tmdt_option( 'tmdt_promo_title' );
?>
<aside class="tmdt-gameside" aria-label="<?php esc_attr_e( 'Chọn game', 'woodmart-child' ); ?>">
	<div class="tmdt-gameside__scroll">
		<div class="tmdt-gamebox">
			<?php foreach ( $tmdt_groups as $tmdt_i => $tmdt_group ) : ?>
				<section class="tmdt-gamegroup tmdt-gamegroup--<?php echo esc_attr( $tmdt_group['icon'] ); ?>" data-collapse>
					<button class="tmdt-gamegroup__head" type="button" aria-expanded="true" data-collapse-toggle>
						<span class="tmdt-gamegroup__icon"><?php echo tmdt_icon( $tmdt_group['icon'], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="tmdt-gamegroup__title"><?php echo esc_html( $tmdt_group['title'] ); ?></span>
						<?php if ( 0 === $tmdt_i ) : ?>
							<span class="tmdt-gamegroup__badge"><?php esc_html_e( 'Hot', 'woodmart-child' ); ?></span>
						<?php endif; ?>
						<span class="tmdt-gamegroup__caret"><?php echo tmdt_icon( 'caret', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</button>
					<ul class="tmdt-gamegroup__list">
						<?php foreach ( $tmdt_group['games'] as $tmdt_slug => $tmdt_game ) : ?>
							<li>
								<a class="tmdt-gamelink<?php echo $tmdt_slug === $tmdt_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'game', $tmdt_slug, $tmdt_base ) ); ?>"<?php echo $tmdt_slug === $tmdt_current ? ' aria-current="page"' : ''; ?>>
									<?php echo tmdt_game_tile( $tmdt_slug, $tmdt_game['short'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span class="tmdt-gamelink__name"><?php echo esc_html( $tmdt_game['name'] ); ?></span>
									<?php if ( 0 === $tmdt_i ) : ?>
										<span class="tmdt-gamelink__count" title="<?php esc_attr_e( 'Số Provider', 'woodmart-child' ); ?>"><?php echo esc_html( number_format_i18n( $tmdt_game['count'] ) ); ?></span>
									<?php endif; ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>

			<a class="tmdt-gameside__all<?php echo '' === $tmdt_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_base ); ?>">
				<span class="tmdt-gameside__allicon"><?php echo tmdt_icon( 'cap', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span><?php echo esc_html( isset( $args['all_label'] ) ? $args['all_label'] : __( 'Tất cả', 'woodmart-child' ) ); ?></span>
				<?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<?php if ( '' !== $tmdt_promo ) : ?>
			<div class="tmdt-promo">
				<p class="tmdt-promo__title"><?php echo tmdt_icon( 'gift', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tmdt_promo ); ?></p>
				<p class="tmdt-promo__text"><?php echo esc_html( tmdt_option( 'tmdt_promo_text' ) ); ?></p>
				<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( tmdt_url( 'topup' ) ); ?>"><?php echo esc_html( tmdt_option( 'tmdt_promo_btn' ) ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</aside>
