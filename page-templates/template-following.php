<?php
/**
 * Template Name: GGStudio: Danh sách theo dõi
 *
 * Tab "Theo dõi" và "Người hâm mộ" (minh họa).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_list = array_merge(
	tmdt_get_providers( 'partner', array( 'limit' => 3 ) ),
	tmdt_get_providers( 'coach', array( 'limit' => 2 ) ),
	tmdt_get_providers( 'editor', array( 'limit' => 2 ) )
);
$tmdt_filters = array( 'all' => __( 'Tất cả', 'woodmart-child' ) );
foreach ( array( 'partner', 'coach', 'editor' ) as $tmdt_type ) {
	$tmdt_filters[ $tmdt_type ] = tmdt_service_label( $tmdt_type );
}

get_template_part(
	'template-parts/account-start',
	null,
	array(
		'tabs' => array(
			'following' => __( 'Theo dõi', 'woodmart-child' ),
			'fans'      => __( 'Người hâm mộ', 'woodmart-child' ),
		),
	)
);
?>
<section class="tmdt-panel" data-tab-panel="following" data-acc-filter-scope>
	<div class="tmdt-svcfilter" role="group" aria-label="<?php esc_attr_e( 'Lọc theo dịch vụ', 'woodmart-child' ); ?>">
		<?php foreach ( $tmdt_filters as $tmdt_key => $tmdt_label ) : ?>
			<?php
			$tmdt_count = 'all' === $tmdt_key ? count( $tmdt_list ) : count( wp_list_filter( $tmdt_list, array( 'type' => $tmdt_key ) ) );
			?>
			<button type="button" class="tmdt-chip tmdt-chip--pick<?php echo 'all' === $tmdt_key ? ' is-active' : ''; ?>" aria-pressed="<?php echo 'all' === $tmdt_key ? 'true' : 'false'; ?>" data-acc-filter="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?> <small><?php echo esc_html( $tmdt_count ); ?></small></button>
		<?php endforeach; ?>
	</div>
	<div class="tmdt-grid tmdt-grid--4 tmdt-follow">
		<?php foreach ( $tmdt_list as $tmdt_p ) : ?>
			<div class="tmdt-follow__item" data-service="<?php echo esc_attr( $tmdt_p['type'] ); ?>">
				<?php get_template_part( 'template-parts/card-provider', null, array( 'provider' => $tmdt_p ) ); ?>
				<?php // Chân thẻ: gắn liền với thẻ Provider (cùng một khung), không tách thành nút rời bên dưới. ?>
				<button class="tmdt-follow__btn" type="button" aria-pressed="false" data-acc-unfollow data-on="<?php esc_attr_e( 'Theo dõi lại', 'woodmart-child' ); ?>">
					<?php echo tmdt_icon( 'heart', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span data-acc-unfollow-label><?php esc_html_e( 'Hủy theo dõi', 'woodmart-child' ); ?></span>
				</button>
			</div>
		<?php endforeach; ?>
	</div>
	<nav class="tmdt-pager" aria-label="<?php esc_attr_e( 'Phân trang', 'woodmart-child' ); ?>">
		<button type="button" disabled aria-label="<?php esc_attr_e( 'Trang trước', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevleft', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<button type="button" class="is-active" aria-current="page">1</button>
		<button type="button" disabled aria-label="<?php esc_attr_e( 'Trang sau', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</nav>
</section>
<section class="tmdt-panel" data-tab-panel="fans" hidden>
	<?php get_template_part( 'template-parts/empty-state', null, array( 'text' => __( 'Chưa có người hâm mộ nào.', 'woodmart-child' ) ) ); ?>
</section>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
