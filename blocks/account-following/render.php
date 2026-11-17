<?php
/**
 * Khối "Tài khoản: Danh sách theo dõi" (tmdt/account-following). HTML giữ như template-following.php cũ:
 * tiêu đề + 2 tab (Theo dõi / Người hâm mộ) + 2 khung nội dung. Tab chạy bằng main.js ([data-tab] trong .tmdt-account__main),
 * lọc và nút Hủy theo dõi bằng assets/js/pages/account.js. Dữ liệu minh họa.
 * Khối không có thẻ bọc riêng: tiêu đề, tab và 2 khung nằm thẳng trong cột nội dung.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_list = array_merge(
	tmdt_get_providers( 'partner', array( 'limit' => 3 ) ),
	tmdt_get_providers( 'coach', array( 'limit' => 2 ) ),
	tmdt_get_providers( 'editor', array( 'limit' => 2 ) )
);
$tmdt_filters = array( 'all' => __( 'Tất cả', 'woodmart-child' ) );
foreach ( array( 'partner', 'coach', 'editor' ) as $tmdt_type ) {
	$tmdt_filters[ $tmdt_type ] = tmdt_service_label( $tmdt_type );
}
$tmdt_tabs = array(
	'following' => array( tmdt_block_text( $attributes, 'tabFollowing' ), 'tabFollowing' ),
	'fans'      => array( tmdt_block_text( $attributes, 'tabFans' ), 'tabFans' ),
);
?>
<?php // Trang có tab vẫn có tiêu đề trang như mọi trang tài khoản khác. ?>
<h1 class="tmdt-account__title"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'title', get_the_title() ) ); ?></h1>
<div class="tmdt-account__tabs" role="tablist">
	<?php $tmdt_first = true; ?>
	<?php foreach ( $tmdt_tabs as $tmdt_key => $tmdt_tab ) : ?>
		<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $tmdt_key ); ?>"<?php echo tmdt_block_edit( $tmdt_tab[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_tab[0] ); ?></button>
		<?php $tmdt_first = false; ?>
	<?php endforeach; ?>
</div>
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
				<button class="tmdt-follow__btn" type="button" aria-pressed="false" data-acc-unfollow data-on="<?php echo esc_attr( tmdt_block_text( $attributes, 'refollow' ) ); ?>">
					<?php echo tmdt_icon( 'heart', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span data-acc-unfollow-label><?php echo esc_html( tmdt_block_text( $attributes, 'unfollow' ) ); ?></span>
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
	<?php get_template_part( 'template-parts/empty-state', null, array( 'text' => tmdt_block_text( $attributes, 'fansEmpty' ) ) ); ?>
</section>
