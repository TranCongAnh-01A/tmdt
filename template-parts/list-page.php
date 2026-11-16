<?php
/**
 * Trang danh sách Provider của một dịch vụ.
 * - Partner: không lọc theo game (2 người tự trao đổi game khi nhắn tin), lưới rộng 5 cột.
 * - Coach, Editor: cột chọn game bên trái giống trang chủ; Editor có thêm lọc phong cách dựng.
 *
 * $args: type (partner | coach | editor).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- bộ lọc chỉ đọc qua GET.
$tmdt_type   = $args['type'];
$tmdt_base   = get_permalink();
$tmdt_game   = isset( $_GET['game'] ) && 'partner' !== $tmdt_type ? sanitize_title( wp_unslash( $_GET['game'] ) ) : '';
$tmdt_search = isset( $_GET['tim'] ) ? sanitize_text_field( wp_unslash( $_GET['tim'] ) ) : '';
$tmdt_online = ! empty( $_GET['online'] );
$tmdt_sort   = isset( $_GET['sap-xep'] ) ? sanitize_key( wp_unslash( $_GET['sap-xep'] ) ) : '';
$tmdt_style  = isset( $_GET['phong-cach'] ) && 'editor' === $tmdt_type ? sanitize_text_field( wp_unslash( $_GET['phong-cach'] ) ) : '';
// phpcs:enable

$tmdt_list = tmdt_get_providers(
	$tmdt_type,
	array(
		'game'   => $tmdt_game,
		'search' => $tmdt_search,
		'online' => $tmdt_online,
		'sort'   => $tmdt_sort,
		'style'  => $tmdt_style,
	)
);

$tmdt_games = tmdt_get_games();
$tmdt_sorts = array(
	''          => __( 'Phù hợp', 'woodmart-child' ),
	'rating'    => __( 'Đánh giá cao', 'woodmart-child' ),
	'reviews'   => __( 'Được thuê nhiều', 'woodmart-child' ),
	'price_asc' => __( 'Giá thấp', 'woodmart-child' ),
);
if ( 'editor' === $tmdt_type ) {
	unset( $tmdt_sorts['price_asc'] );
}

// Giữ các bộ lọc khác khi đổi một bộ lọc.
$tmdt_keep = array_filter(
	array(
		'game'       => $tmdt_game,
		'tim'        => $tmdt_search,
		'online'     => $tmdt_online ? '1' : '',
		'sap-xep'    => $tmdt_sort,
		'phong-cach' => $tmdt_style,
	)
);
$tmdt_link = function ( $key, $value ) use ( $tmdt_keep, $tmdt_base ) {
	$q = $tmdt_keep;
	if ( '' === $value ) {
		unset( $q[ $key ] );
	} else {
		$q[ $key ] = $value;
	}
	return add_query_arg( $q, $tmdt_base );
};

$tmdt_title = get_the_title();
if ( $tmdt_game && isset( $tmdt_games[ $tmdt_game ] ) ) {
	$tmdt_title .= ' · ' . $tmdt_games[ $tmdt_game ]['name'];
}
?>
<div class="tmdt-listpage tmdt-listpage--<?php echo esc_attr( $tmdt_type ); ?>">
	<?php
	if ( 'partner' !== $tmdt_type ) {
		get_template_part( 'template-parts/game-sidebar', null, array( 'base' => $tmdt_base, 'current' => $tmdt_game ) );
	}
	?>

	<div class="tmdt-listpage__main">
		<header class="tmdt-listhead">
			<div>
				<h1><?php echo esc_html( $tmdt_title ); ?></h1>
				<p>
					<?php
					/* translators: %d: số Provider */
					echo esc_html( sprintf( _n( '%d người', '%d người', count( $tmdt_list ), 'woodmart-child' ), count( $tmdt_list ) ) );
					if ( $tmdt_search ) {
						/* translators: %s: từ khóa */
						echo ' · ' . esc_html( sprintf( __( 'Kết quả cho "%s"', 'woodmart-child' ), $tmdt_search ) );
					}
					?>
				</p>
			</div>
			<a class="tmdt-switch<?php echo $tmdt_online ? ' is-on' : ''; ?>" href="<?php echo esc_url( $tmdt_link( 'online', $tmdt_online ? '' : '1' ) ); ?>" role="switch" aria-checked="<?php echo $tmdt_online ? 'true' : 'false'; ?>">
				<span class="tmdt-switch__track"><span></span></span>
				<?php esc_html_e( 'Chỉ người đang online', 'woodmart-child' ); ?>
			</a>
		</header>

		<?php if ( 'editor' === $tmdt_type ) : ?>
			<div class="tmdt-note">
				<?php echo tmdt_icon( 'film', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p>
					<?php
					/* translators: %d: phí kết nối */
					echo esc_html( sprintf( __( 'Trả %d kim cương để mở phiên chat 1 giờ với Editor. Phí dựng clip hai bên tự thỏa thuận.', 'woodmart-child' ), tmdt_editor_connect_fee() ) );
					?>
				</p>
			</div>
			<?php $tmdt_styles = tmdt_editor_styles(); ?>
			<?php if ( $tmdt_styles ) : ?>
				<nav class="tmdt-chips" aria-label="<?php esc_attr_e( 'Phong cách dựng', 'woodmart-child' ); ?>">
					<a class="tmdt-chip<?php echo '' === $tmdt_style ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tmdt_link( 'phong-cach', '' ) ); ?>"><?php esc_html_e( 'Mọi phong cách', 'woodmart-child' ); ?></a>
					<?php foreach ( $tmdt_styles as $tmdt_s ) : ?>
						<a class="tmdt-chip<?php echo mb_strtolower( $tmdt_s ) === mb_strtolower( $tmdt_style ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tmdt_link( 'phong-cach', $tmdt_s ) ); ?>"><?php echo esc_html( $tmdt_s ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>

		<nav class="tmdt-sortbar" aria-label="<?php esc_attr_e( 'Sắp xếp', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_sorts as $tmdt_key => $tmdt_label ) : ?>
				<a class="<?php echo $tmdt_key === $tmdt_sort ? 'is-active' : ''; ?>" href="<?php echo esc_url( $tmdt_link( 'sap-xep', $tmdt_key ) ); ?>"<?php echo $tmdt_key === $tmdt_sort ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $tmdt_label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( $tmdt_list ) : ?>
			<div class="tmdt-grid <?php echo 'partner' === $tmdt_type ? 'tmdt-grid--5' : 'tmdt-grid--4'; ?>">
				<?php
				foreach ( $tmdt_list as $tmdt_p ) {
					get_template_part( 'template-parts/card-provider', null, array( 'provider' => $tmdt_p ) );
				}
				?>
			</div>
		<?php else : ?>
			<div class="tmdt-panel">
				<?php get_template_part( 'template-parts/empty-state', null, array( 'text' => __( 'Không có ai khớp bộ lọc này.', 'woodmart-child' ) ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</div>
