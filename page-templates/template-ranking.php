<?php
/**
 * Template Name: GGStudio: Bảng xếp hạng
 *
 * Hai bảng: Đại gia (người thuê chi nhiều nhất) và Thu nhập (Provider nhận nhiều nhất),
 * mỗi bảng theo Hôm nay / 7 ngày / 30 ngày. Số liệu minh họa (inc/demo-data.php).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_data    = tmdt_demo_rankings();
$tmdt_boards  = array(
	'spend' => __( 'Bảng xếp hạng đại gia', 'woodmart-child' ),
	'earn'  => __( 'Bảng xếp hạng thu nhập', 'woodmart-child' ),
);
$tmdt_periods = array(
	'today' => __( 'Hôm nay', 'woodmart-child' ),
	'week'  => __( '7 ngày qua', 'woodmart-child' ),
	'month' => __( '30 ngày qua', 'woodmart-child' ),
);

$tmdt_who = function ( $row, $class ) {
	if ( $row['provider'] ) {
		return tmdt_photo( $row['provider'], $class );
	}
	return '<span class="tmdt-photo tmdt-photo--empty ' . esc_attr( $class ) . '" aria-hidden="true">' . esc_html( tmdt_initials( $row['name'] ) ) . '</span>';
};
?>
<div class="tmdt-wrap tmdt-rank" data-rank>
	<header class="tmdt-rank__banner">
		<span class="tmdt-rank__trophy" aria-hidden="true"><?php echo tmdt_icon( 'trophy', 64 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<h1><?php the_title(); ?></h1>
		<div class="tmdt-seg tmdt-seg--light" role="tablist">
			<?php $tmdt_first = true; ?>
			<?php foreach ( $tmdt_boards as $tmdt_key => $tmdt_label ) : ?>
				<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-board="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?></button>
				<?php $tmdt_first = false; ?>
			<?php endforeach; ?>
		</div>
		<p><?php esc_html_e( 'Dữ liệu minh họa, cập nhật theo múi giờ UTC+7.', 'woodmart-child' ); ?></p>
	</header>

	<div class="tmdt-seg tmdt-rank__periods" role="tablist">
		<?php $tmdt_first = true; ?>
		<?php foreach ( $tmdt_periods as $tmdt_key => $tmdt_label ) : ?>
			<button type="button" role="tab" class="<?php echo $tmdt_first ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_first ? 'true' : 'false'; ?>" data-period="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?></button>
			<?php $tmdt_first = false; ?>
		<?php endforeach; ?>
	</div>

	<?php foreach ( $tmdt_data as $tmdt_board => $tmdt_byperiod ) : ?>
		<?php foreach ( $tmdt_byperiod as $tmdt_period => $tmdt_rows ) : ?>
			<?php $tmdt_show = 'spend' === $tmdt_board && 'today' === $tmdt_period; ?>
			<section class="tmdt-rank__board" data-board-panel="<?php echo esc_attr( $tmdt_board . '-' . $tmdt_period ); ?>"<?php echo $tmdt_show ? '' : ' hidden'; ?>>
				<h2 class="screen-reader-text"><?php echo esc_html( $tmdt_boards[ $tmdt_board ] . ' · ' . $tmdt_periods[ $tmdt_period ] ); ?></h2>
				<ol class="tmdt-podium">
					<?php foreach ( array( 1, 0, 2 ) as $tmdt_i ) : ?>
						<?php
						if ( ! isset( $tmdt_rows[ $tmdt_i ] ) ) {
							continue;
						}
						$tmdt_row = $tmdt_rows[ $tmdt_i ];
						?>
						<li class="tmdt-podium__item tmdt-podium__item--<?php echo (int) $tmdt_i + 1; ?>" value="<?php echo (int) $tmdt_i + 1; ?>">
							<span class="tmdt-podium__ring"><?php echo $tmdt_who( $tmdt_row, 'tmdt-avatar tmdt-avatar--xl' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="tmdt-podium__badge">TOP<?php echo (int) $tmdt_i + 1; ?></span>
							<?php if ( $tmdt_row['provider'] ) : ?>
								<a class="tmdt-podium__name" href="<?php echo esc_url( $tmdt_row['provider']['url'] ); ?>"><?php echo esc_html( $tmdt_row['name'] ); ?></a>
							<?php else : ?>
								<span class="tmdt-podium__name"><?php echo esc_html( $tmdt_row['name'] ); ?></span>
							<?php endif; ?>
							<span class="tmdt-podium__amount"><?php echo tmdt_diamonds( $tmdt_row['amount'], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</li>
					<?php endforeach; ?>
				</ol>

				<ol class="tmdt-ranklist" start="4">
					<?php foreach ( array_slice( $tmdt_rows, 3, 7 ) as $tmdt_k => $tmdt_row ) : ?>
						<li>
							<span class="tmdt-ranklist__no"><?php echo (int) $tmdt_k + 4; ?></span>
							<?php echo $tmdt_who( $tmdt_row, 'tmdt-avatar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php if ( $tmdt_row['provider'] ) : ?>
								<a class="tmdt-ranklist__name" href="<?php echo esc_url( $tmdt_row['provider']['url'] ); ?>"><?php echo esc_html( $tmdt_row['name'] ); ?></a>
								<span class="tmdt-chip tmdt-chip--soft"><?php echo esc_html( tmdt_service_label( $tmdt_row['provider']['type'] ) ); ?></span>
							<?php else : ?>
								<span class="tmdt-ranklist__name"><?php echo esc_html( $tmdt_row['name'] ); ?></span>
							<?php endif; ?>
							<span class="tmdt-ranklist__amount"><?php echo tmdt_diamonds( $tmdt_row['amount'], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
			</section>
		<?php endforeach; ?>
	<?php endforeach; ?>
</div>
<?php
get_footer( 'tmdt' );
