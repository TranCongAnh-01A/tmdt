<?php
/**
 * Kết quả tìm kiếm (ô tìm ở header): tìm Provider của cả 3 dịch vụ theo tên.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_q      = get_search_query();
$tmdt_groups = array(
	'partner' => tmdt_service_label( 'partner' ),
	'coach'   => tmdt_service_label( 'coach' ),
	'editor'  => tmdt_service_label( 'editor' ),
);
$tmdt_found  = array();
$tmdt_total  = 0;
if ( '' !== $tmdt_q ) {
	foreach ( $tmdt_groups as $tmdt_type => $tmdt_label ) {
		$tmdt_found[ $tmdt_type ] = tmdt_get_providers( $tmdt_type, array( 'search' => $tmdt_q ) );
		$tmdt_total              += count( $tmdt_found[ $tmdt_type ] );
	}
}
?>
<div class="tmdt-wrap tmdt-searchpage">
	<h1 class="tmdt-account__title">
		<?php
		if ( '' === $tmdt_q ) {
			esc_html_e( 'Tìm Provider', 'woodmart-child' );
		} else {
			/* translators: %s: từ khoá */
			echo esc_html( sprintf( __( 'Kết quả cho “%s”', 'woodmart-child' ), $tmdt_q ) );
		}
		?>
	</h1>
	<?php if ( $tmdt_total ) : ?>
		<p class="tmdt-hint">
			<?php
			/* translators: %d: số Provider tìm thấy */
			echo esc_html( sprintf( __( 'Tìm thấy %d Provider.', 'woodmart-child' ), $tmdt_total ) );
			?>
		</p>
		<?php foreach ( $tmdt_found as $tmdt_type => $tmdt_list ) : ?>
			<?php if ( $tmdt_list ) : ?>
				<section class="tmdt-searchpage__group">
					<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php echo esc_html( $tmdt_groups[ $tmdt_type ] ); ?> <small><?php echo esc_html( count( $tmdt_list ) ); ?></small></h2>
					<div class="tmdt-grid tmdt-grid--4">
						<?php foreach ( $tmdt_list as $tmdt_p ) : ?>
							<?php get_template_part( 'template-parts/card-provider', null, array( 'provider' => $tmdt_p ) ); ?>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>
		<?php endforeach; ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty-state', null, array( 'text' => '' === $tmdt_q ? __( 'Nhập tên Partner, Coach hoặc Editor vào ô tìm kiếm.', 'woodmart-child' ) : __( 'Không tìm thấy Provider nào. Thử từ khoá khác hoặc xem danh sách bên dưới.', 'woodmart-child' ) ) ); ?>
		<p class="tmdt-searchpage__links">
			<a class="tmdt-btn tmdt-btn--soft" href="<?php echo esc_url( tmdt_url( 'partners' ) ); ?>"><?php esc_html_e( 'Thuê Partner', 'woodmart-child' ); ?></a>
			<a class="tmdt-btn tmdt-btn--soft" href="<?php echo esc_url( tmdt_url( 'coaches' ) ); ?>"><?php esc_html_e( 'Thuê Coach', 'woodmart-child' ); ?></a>
			<a class="tmdt-btn tmdt-btn--soft" href="<?php echo esc_url( tmdt_url( 'editors' ) ); ?>"><?php esc_html_e( 'Dịch vụ Editor', 'woodmart-child' ); ?></a>
		</p>
	<?php endif; ?>
</div>
<?php
get_footer( 'tmdt' );
