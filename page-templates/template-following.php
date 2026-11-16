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

$tmdt_list = tmdt_all_providers( 'rating', 4 );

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
<section class="tmdt-panel" data-tab-panel="following">
	<ul class="tmdt-rows">
		<?php foreach ( $tmdt_list as $tmdt_p ) : ?>
			<li class="tmdt-row">
				<a class="tmdt-row__who" href="<?php echo esc_url( $tmdt_p['url'] ); ?>">
					<span class="tmdt-avatar-wrap"><?php echo tmdt_photo( $tmdt_p, 'tmdt-avatar tmdt-avatar--md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $tmdt_p['online'] ? '<i class="tmdt-dot"></i>' : ''; ?></span>
					<span><strong><?php echo esc_html( $tmdt_p['name'] ); ?></strong><small><?php echo esc_html( tmdt_service_label( $tmdt_p['type'] ) . ' · ' . $tmdt_p['game_name'] ); ?></small></span>
				</a>
				<button class="tmdt-btn tmdt-btn--outline tmdt-btn--sm" type="button" data-unfollow data-on="<?php esc_attr_e( 'Theo dõi lại', 'woodmart-child' ); ?>"><?php esc_html_e( 'Hủy theo dõi', 'woodmart-child' ); ?></button>
			</li>
		<?php endforeach; ?>
	</ul>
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
