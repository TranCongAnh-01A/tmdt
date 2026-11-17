<?php
/**
 * Khối "Trang thuê: Danh sách Provider" (tmdt/rent-list). HTML giữ như template-parts/list-page.php cũ.
 *
 * Bộ lọc đọc từ đường dẫn: ?game= (cột game bên trái), ?tim=, ?online=1, ?sap-xep=, ?phong-cach= (Partner, Editor),
 * ?hien= (Partner: số thẻ đang hiện). Khối không có thẻ bọc riêng: các phần nằm thẳng trong cột chính của trang.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_type = isset( $attributes['type'] ) && in_array( $attributes['type'], array( 'partner', 'coach', 'editor' ), true ) ? $attributes['type'] : 'partner';

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- bộ lọc chỉ đọc qua GET.
$tmdt_base   = get_permalink();
$tmdt_game   = isset( $_GET['game'] ) ? sanitize_title( wp_unslash( $_GET['game'] ) ) : '';
$tmdt_search = isset( $_GET['tim'] ) ? sanitize_text_field( wp_unslash( $_GET['tim'] ) ) : '';
$tmdt_online = ! empty( $_GET['online'] );
$tmdt_sort   = isset( $_GET['sap-xep'] ) ? sanitize_key( wp_unslash( $_GET['sap-xep'] ) ) : '';
$tmdt_style  = isset( $_GET['phong-cach'] ) && in_array( $tmdt_type, array( 'editor', 'partner' ), true ) ? sanitize_text_field( wp_unslash( $_GET['phong-cach'] ) ) : '';
$tmdt_show   = isset( $_GET['hien'] ) ? absint( $_GET['hien'] ) : 0; // Partner: số thẻ đang hiện (nút Xem thêm).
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
if ( in_array( $tmdt_type, array( 'editor', 'partner' ), true ) ) {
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

// Trang thuê có khối Dải đầu trang nên tiêu đề trang nhỏ lại (h2 khi đang lọc game). Bỏ dải đầu thì bật "Hiện tên Trang".
$tmdt_heading = ! empty( $attributes['showHeading'] );
$tmdt_title   = get_the_title();
if ( $tmdt_game && isset( $tmdt_games[ $tmdt_game ] ) ) {
	$tmdt_title .= ' · ' . $tmdt_games[ $tmdt_game ]['name'];
}
?>
<header class="tmdt-listhead<?php echo $tmdt_heading ? '' : ' tmdt-listhead--sub'; ?>">
	<div>
		<?php if ( $tmdt_heading ) : ?>
			<h1><?php echo esc_html( $tmdt_title ); ?></h1>
		<?php elseif ( $tmdt_game && isset( $tmdt_games[ $tmdt_game ] ) ) : ?>
			<h2><?php echo esc_html( $tmdt_games[ $tmdt_game ]['name'] ); ?></h2>
		<?php endif; ?>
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
	<?php // Thanh sắp xếp nằm cùng hàng với số người: đỡ một dòng trống, nhìn gọn hơn. ?>
	<?php if ( 'editor' !== $tmdt_type && ! empty( $attributes['showSort'] ) ) : ?>
	<nav class="tmdt-sortbar" aria-label="<?php esc_attr_e( 'Sắp xếp', 'woodmart-child' ); ?>">
		<?php foreach ( $tmdt_sorts as $tmdt_key => $tmdt_label ) : ?>
			<a class="<?php echo $tmdt_key === $tmdt_sort ? 'is-active' : ''; ?>" href="<?php echo esc_url( $tmdt_link( 'sap-xep', $tmdt_key ) ); ?>"<?php echo $tmdt_key === $tmdt_sort ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $tmdt_label ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php endif; ?>
</header>

<?php if ( 'editor' === $tmdt_type && ! empty( $attributes['showStyles'] ) ) : ?>
	<?php
	// Ô phong cách dựng: tên + số Editor theo phong cách đó.
	$tmdt_style_count = array();
	foreach ( tmdt_get_providers( 'editor', array( 'game' => $tmdt_game ) ) as $tmdt_e ) {
		foreach ( $tmdt_e['styles'] as $tmdt_s ) {
			$tmdt_k                      = mb_strtolower( $tmdt_s );
			$tmdt_style_count[ $tmdt_k ] = isset( $tmdt_style_count[ $tmdt_k ] ) ? $tmdt_style_count[ $tmdt_k ] + 1 : 1;
		}
	}
	$tmdt_styles = tmdt_editor_styles();
	?>
	<?php if ( $tmdt_styles ) : ?>
		<nav class="tmdt-styletiles" aria-label="<?php esc_attr_e( 'Phong cách dựng', 'woodmart-child' ); ?>">
			<a class="tmdt-styletile<?php echo '' === $tmdt_style ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tmdt_link( 'phong-cach', '' ) ); ?>"<?php echo '' === $tmdt_style ? ' aria-current="true"' : ''; ?>>
				<strong><?php esc_html_e( 'Mọi phong cách', 'woodmart-child' ); ?></strong>
			</a>
			<?php foreach ( $tmdt_styles as $tmdt_s ) : ?>
				<?php $tmdt_on = mb_strtolower( $tmdt_s ) === mb_strtolower( $tmdt_style ); ?>
				<a class="tmdt-styletile<?php echo $tmdt_on ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tmdt_link( 'phong-cach', $tmdt_s ) ); ?>"<?php echo $tmdt_on ? ' aria-current="true"' : ''; ?>>
					<strong><?php echo esc_html( $tmdt_s ); ?></strong>
					<?php $tmdt_n = isset( $tmdt_style_count[ mb_strtolower( $tmdt_s ) ] ) ? $tmdt_style_count[ mb_strtolower( $tmdt_s ) ] : 0; ?>
					<?php /* translators: %d: số Editor */ ?>
					<span><?php echo esc_html( sprintf( __( '%d Editor', 'woodmart-child' ), $tmdt_n ) ); ?></span>
				</a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
<?php endif; ?>

<?php if ( $tmdt_list ) : ?>
	<?php
	// Partner: hiện từng đợt (mặc định 12 thẻ), nút "Xem thêm" mở thêm (đỡ dài trên điện thoại).
	$tmdt_total = count( $tmdt_list );
	$tmdt_step  = max( 1, (int) ( isset( $attributes['perPage'] ) ? $attributes['perPage'] : 12 ) );
	if ( 'partner' === $tmdt_type ) {
		$tmdt_shown = max( $tmdt_step, $tmdt_show );
		$tmdt_list  = array_slice( $tmdt_list, 0, $tmdt_shown );
	} else {
		$tmdt_shown = $tmdt_total;
	}
	$tmdt_variant = 'partner' === $tmdt_type ? 'feature' : ( 'coach' === $tmdt_type ? 'coach' : 'portfolio' );
	?>
	<div class="tmdt-grid tmdt-grid--<?php echo esc_attr( $tmdt_variant ); ?>" id="danh-sach">
		<?php
		foreach ( $tmdt_list as $tmdt_p ) {
			get_template_part(
				'template-parts/card-provider',
				null,
				array(
					'provider' => $tmdt_p,
					'variant'  => $tmdt_variant,
				)
			);
		}
		?>
	</div>
	<?php if ( $tmdt_total > $tmdt_shown ) : ?>
		<div class="tmdt-loadmore">
			<a class="tmdt-btn tmdt-btn--outline" href="<?php echo esc_url( add_query_arg( 'hien', $tmdt_shown + $tmdt_step, $tmdt_link( '', '' ) ) . '#danh-sach' ); ?>">
				<?php
				/* translators: 1: số đang hiện, 2: tổng số */
				echo esc_html( sprintf( __( 'Xem thêm (%1$d/%2$d)', 'woodmart-child' ), $tmdt_shown, $tmdt_total ) );
				?>
			</a>
		</div>
	<?php endif; ?>
<?php else : ?>
	<div class="tmdt-panel">
		<?php get_template_part( 'template-parts/empty-state', null, array( 'text' => tmdt_block_text( $attributes, 'empty', __( 'Không có ai khớp bộ lọc này.', 'woodmart-child' ) ) ) ); ?>
	</div>
<?php endif; ?>
