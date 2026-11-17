<?php
/**
 * Cột game bên trái. Nhóm game quản lý ở Provider → Game: game cha (vd "Game PC") là nhóm, game con là mục trong nhóm.
 * Hộp khuyến mãi cuối cột sửa ở Tùy biến → GGStudio (để trống tiêu đề thì ẩn).
 *
 * Hai chế độ:
 * - Trang lọc (Thuê Coach, Dịch vụ Editor): nhóm "Hot" (kèm số Provider) + các nhóm game, link lọc theo game ở trang hiện tại.
 * - Trang chủ ('home' => true): bỏ nhóm "Hot" (trùng tên với nhóm bên dưới); bấm tên game mở Thuê Partner của game đó,
 *   hai nút nhỏ bên phải mở Thuê Coach và Dịch vụ Editor của game đó.
 *
 * $args: base (đường dẫn trang lọc), current (slug game đang chọn), all_label (chữ của mục "Tất cả"), home (bool).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_base    = $args['base'];
$tmdt_current = isset( $args['current'] ) ? $args['current'] : null; // null: không đánh dấu mục nào (trang chủ).
$tmdt_home    = ! empty( $args['home'] );
$tmdt_groups  = tmdt_game_groups();
$tmdt_promo   = tmdt_option( 'tmdt_promo_title' );

// Nhóm "Hot" (nhóm do hàm tmdt_game_groups() tự thêm, biểu tượng 'flame') nhận theo biểu tượng, không theo vị trí.
$tmdt_has_hot = ! empty( $tmdt_groups ) && 'flame' === $tmdt_groups[0]['icon'];

if ( ( $tmdt_home || ! empty( $args['no_hot'] ) ) && $tmdt_has_hot ) {
	$tmdt_groups = array_slice( $tmdt_groups, 1 );
}
?>
<aside class="tmdt-gameside" aria-label="<?php esc_attr_e( 'Chọn game', 'woodmart-child' ); ?>">
	<div class="tmdt-gameside__scroll">
		<div class="tmdt-gamebox">
			<?php if ( $tmdt_home ) : ?>
				<p class="tmdt-gamebox__hint"><?php esc_html_e( 'Bấm tên game để tìm Partner chơi game đó. Hai nút bên phải mở Coach và Editor của game đó.', 'woodmart-child' ); ?></p>
			<?php endif; ?>

			<?php foreach ( $tmdt_groups as $tmdt_i => $tmdt_group ) : ?>
				<?php $tmdt_hot = ! $tmdt_home && empty( $args['no_hot'] ) && $tmdt_has_hot && 0 === $tmdt_i; ?>
				<section class="tmdt-gamegroup tmdt-gamegroup--<?php echo esc_attr( $tmdt_group['icon'] ); ?>" data-collapse>
					<button class="tmdt-gamegroup__head" type="button" aria-expanded="true" data-collapse-toggle>
						<span class="tmdt-gamegroup__icon"><?php echo tmdt_icon( $tmdt_group['icon'], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="tmdt-gamegroup__title"><?php echo esc_html( $tmdt_group['title'] ); ?></span>
						<?php if ( $tmdt_hot ) : ?>
							<span class="tmdt-gamegroup__badge"><?php esc_html_e( 'Hot', 'woodmart-child' ); ?></span>
						<?php endif; ?>
						<span class="tmdt-gamegroup__caret"><?php echo tmdt_icon( 'caret', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</button>
					<ul class="tmdt-gamegroup__list">
						<?php foreach ( $tmdt_group['games'] as $tmdt_slug => $tmdt_game ) : ?>
							<li<?php echo $tmdt_home ? ' class="tmdt-gamerow"' : ''; ?>>
								<a class="tmdt-gamelink<?php echo $tmdt_slug === $tmdt_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'game', $tmdt_slug, $tmdt_base ) ); ?>"<?php echo $tmdt_slug === $tmdt_current ? ' aria-current="page"' : ''; ?>>
									<?php echo tmdt_game_tile( $tmdt_slug, $tmdt_game['short'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span class="tmdt-gamelink__name"><?php echo esc_html( $tmdt_game['name'] ); ?></span>
									<?php if ( $tmdt_hot ) : ?>
										<span class="tmdt-gamelink__count" title="<?php esc_attr_e( 'Số Provider', 'woodmart-child' ); ?>"><?php echo esc_html( number_format_i18n( $tmdt_game['count'] ) ); ?></span>
									<?php endif; ?>
								</a>
								<?php if ( $tmdt_home ) : ?>
									<?php
									foreach ( array(
										'coaches' => array( 'cap', __( 'Coach', 'woodmart-child' ) ),
										'editors' => array( 'film', __( 'Editor', 'woodmart-child' ) ),
									) as $tmdt_page => $tmdt_go ) :
										?>
										<a class="tmdt-gamerow__go tmdt-gamerow__go--<?php echo esc_attr( $tmdt_page ); ?>" href="<?php echo esc_url( add_query_arg( 'game', $tmdt_slug, tmdt_url( $tmdt_page ) ) ); ?>" title="<?php /* translators: 1: dịch vụ, 2: tên game */ echo esc_attr( sprintf( __( '%1$s %2$s', 'woodmart-child' ), $tmdt_go[1], $tmdt_game['name'] ) ); ?>">
											<?php echo tmdt_icon( $tmdt_go[0], 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span class="tmdt-gamerow__label"><?php echo esc_html( $tmdt_go[1] ); ?></span>
											<span class="screen-reader-text"><?php /* translators: 1: dịch vụ, 2: tên game */ echo esc_html( sprintf( __( '%1$s %2$s', 'woodmart-child' ), $tmdt_go[1], $tmdt_game['name'] ) ); ?></span>
										</a>
									<?php endforeach; ?>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>

			<?php if ( $tmdt_home ) : ?>
				<div class="tmdt-gameside__pair">
					<?php
					foreach ( array(
						'partners' => array( 'users', __( 'Partner', 'woodmart-child' ) ),
						'coaches'  => array( 'cap', __( 'Coach', 'woodmart-child' ) ),
						'editors'  => array( 'film', __( 'Editor', 'woodmart-child' ) ),
					) as $tmdt_page => $tmdt_go ) :
						?>
						<a class="tmdt-gameside__all" href="<?php echo esc_url( tmdt_url( $tmdt_page ) ); ?>">
							<span class="tmdt-gameside__allicon"><?php echo tmdt_icon( $tmdt_go[0], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><?php echo esc_html( $tmdt_go[1] ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<a class="tmdt-gameside__all<?php echo '' === $tmdt_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( $tmdt_base ); ?>">
					<span class="tmdt-gameside__allicon"><?php echo tmdt_icon( 'cap', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php echo esc_html( isset( $args['all_label'] ) ? $args['all_label'] : __( 'Tất cả', 'woodmart-child' ) ); ?></span>
					<?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>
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
