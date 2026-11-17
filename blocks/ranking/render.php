<?php
/**
 * Khối "Bảng xếp hạng" (tmdt/ranking).
 *
 * Bốn bảng: Đại gia (người thuê chi nhiều nhất) và Partner / Coach / Editor (Provider nhận nhiều nhất
 * của từng dịch vụ, spec 4.9), mỗi bảng theo Tuần này / Tháng này / Tháng trước.
 * Số liệu minh họa (tmdt_demo_rankings() trong inc/demo-data.php). Tab chạy bằng assets/js/pages/messages.js.
 * Thuộc tính (block.json): title (trống = tên Trang), note, board, period (tab mở sẵn).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối.
 */

defined( 'ABSPATH' ) || exit;

$tmdt_data   = tmdt_demo_rankings();
$tmdt_boards = array(
	'spend'   => array(
		'tab'  => __( 'Đại gia', 'woodmart-child' ),
		'name' => __( 'Bảng xếp hạng đại gia', 'woodmart-child' ),
		/* translators: %s: số đơn. */
		'stat' => _n_noop( '%s đơn', '%s đơn', 'woodmart-child' ),
		'cta'  => '',
	),
	'partner' => array(
		'tab'  => tmdt_service_label( 'partner' ),
		'name' => __( 'Bảng xếp hạng Partner', 'woodmart-child' ),
		/* translators: %s: số giờ chơi. */
		'stat' => _n_noop( '%s giờ chơi', '%s giờ chơi', 'woodmart-child' ),
		'cta'  => __( 'Thuê', 'woodmart-child' ),
	),
	'coach'   => array(
		'tab'  => tmdt_service_label( 'coach' ),
		'name' => __( 'Bảng xếp hạng Coach', 'woodmart-child' ),
		/* translators: %s: số buổi dạy. */
		'stat' => _n_noop( '%s buổi', '%s buổi', 'woodmart-child' ),
		'cta'  => __( 'Thuê', 'woodmart-child' ),
	),
	'editor'  => array(
		'tab'  => tmdt_service_label( 'editor' ),
		'name' => __( 'Bảng xếp hạng Editor', 'woodmart-child' ),
		/* translators: %s: số lượt kết nối. */
		'stat' => _n_noop( '%s lượt kết nối', '%s lượt kết nối', 'woodmart-child' ),
		'cta'  => __( 'Kết nối', 'woodmart-child' ),
	),
);
$tmdt_periods = array(
	'week'  => __( 'Tuần này', 'woodmart-child' ),
	'month' => __( 'Tháng này', 'woodmart-child' ),
	'last'  => __( 'Tháng trước', 'woodmart-child' ),
);
$tmdt_board0  = isset( $tmdt_boards[ $attributes['board'] ] ) ? $attributes['board'] : 'spend';
$tmdt_period0 = isset( $tmdt_periods[ $attributes['period'] ] ) ? $attributes['period'] : 'month';
$tmdt_title   = tmdt_block_text( $attributes, 'title', get_the_title() );
$tmdt_note    = tmdt_block_text( $attributes, 'note' );

$tmdt_who = function ( $row, $class ) {
	if ( $row['provider'] ) {
		return tmdt_photo( $row['provider'], $class );
	}
	return '<span class="tmdt-photo tmdt-photo--empty ' . esc_attr( $class ) . '" aria-hidden="true">' . esc_html( tmdt_initials( $row['name'] ) ) . '</span>';
};

// Dòng phụ: sao + chỉ số riêng dịch vụ (+ rank với Coach).
$tmdt_meta = function ( $row, $board ) use ( $tmdt_boards ) {
	$parts = array();
	$p     = $row['provider'];
	if ( $p && $p['reviews'] ) {
		$parts[] = '<span class="tmdt-rankmeta__star">' . tmdt_icon( 'star', 12 ) . esc_html( number_format_i18n( $p['rating'], 1 ) ) . '</span>';
	}
	// Editor: số lượt kết nối đã là con số chính bên phải, không lặp lại ở dòng phụ.
	if ( 'editor' !== $board ) {
		$noop    = $tmdt_boards[ $board ]['stat'];
		$parts[] = '<span>' . esc_html( sprintf( translate_nooped_plural( $noop, $row['stat'], 'woodmart-child' ), number_format_i18n( $row['stat'] ) ) ) . '</span>';
	}
	if ( $p && 'coach' === $board && '' !== $p['rank'] ) {
		$parts[] = '<span class="tmdt-rankmeta__rank">' . esc_html( $p['rank'] ) . '</span>';
	}
	return '<span class="tmdt-rankmeta">' . implode( '', $parts ) . '</span>';
};

// Con số chính bên phải: kim cương (Đại gia, Partner, Coach) hoặc số lượt kết nối (Editor không nhận kim cương:
// phí kết nối thuộc về nền tảng, spec 4.4 và 5).
$tmdt_score = function ( $row, $board ) use ( $tmdt_boards ) {
	if ( 'editor' === $board ) {
		$noop = $tmdt_boards['editor']['stat'];
		return esc_html( sprintf( translate_nooped_plural( $noop, $row['stat'], 'woodmart-child' ), number_format_i18n( $row['stat'] ) ) );
	}
	return tmdt_diamonds( $row['amount'], 15 );
};
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-wrap tmdt-rank' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-ranking data-tone="<?php echo esc_attr( $tmdt_board0 ); ?>">
	<header class="tmdt-rank__banner">
		<span class="tmdt-rank__trophy" aria-hidden="true"><?php echo tmdt_icon( 'trophy', 64 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<h1<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_title ); ?></h1>
		<div class="tmdt-seg tmdt-seg--light tmdt-rank__boards" role="tablist" aria-label="<?php esc_attr_e( 'Bảng xếp hạng', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_boards as $tmdt_key => $tmdt_b ) : ?>
				<?php $tmdt_on = $tmdt_board0 === $tmdt_key; ?>
				<button type="button" role="tab" class="<?php echo $tmdt_on ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_on ? 'true' : 'false'; ?>" data-rank-board="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_b['tab'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php if ( '' !== $tmdt_note ) : ?>
			<p<?php echo tmdt_block_edit( 'note' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_note ); ?></p>
		<?php endif; ?>
	</header>

	<div class="tmdt-seg tmdt-rank__periods" role="tablist" aria-label="<?php esc_attr_e( 'Khoảng thời gian', 'woodmart-child' ); ?>">
		<?php foreach ( $tmdt_periods as $tmdt_key => $tmdt_label ) : ?>
			<?php $tmdt_on = $tmdt_period0 === $tmdt_key; ?>
			<button type="button" role="tab" class="<?php echo $tmdt_on ? 'is-active' : ''; ?>" aria-selected="<?php echo $tmdt_on ? 'true' : 'false'; ?>" data-rank-period="<?php echo esc_attr( $tmdt_key ); ?>"><?php echo esc_html( $tmdt_label ); ?></button>
		<?php endforeach; ?>
	</div>

	<?php foreach ( $tmdt_data as $tmdt_board => $tmdt_byperiod ) : ?>
		<?php foreach ( $tmdt_byperiod as $tmdt_period => $tmdt_rows ) : ?>
			<?php
			$tmdt_show = $tmdt_board0 === $tmdt_board && $tmdt_period0 === $tmdt_period;
			$tmdt_cta  = $tmdt_boards[ $tmdt_board ]['cta'];
			?>
			<section class="tmdt-rank__board" data-rank-panel="<?php echo esc_attr( $tmdt_board . '-' . $tmdt_period ); ?>"<?php echo $tmdt_show ? '' : ' hidden'; ?>>
				<h2 class="screen-reader-text"><?php echo esc_html( $tmdt_boards[ $tmdt_board ]['name'] . ' · ' . $tmdt_periods[ $tmdt_period ] ); ?></h2>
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
							<?php echo $tmdt_meta( $tmdt_row, $tmdt_board ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="tmdt-podium__amount"><?php echo $tmdt_score( $tmdt_row, $tmdt_board ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</li>
					<?php endforeach; ?>
				</ol>

				<ol class="tmdt-ranklist" start="4">
					<?php foreach ( array_slice( $tmdt_rows, 3, 7 ) as $tmdt_k => $tmdt_row ) : ?>
						<li>
							<span class="tmdt-ranklist__no"><?php echo (int) $tmdt_k + 4; ?></span>
							<?php echo $tmdt_who( $tmdt_row, 'tmdt-avatar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="tmdt-ranklist__who">
								<?php if ( $tmdt_row['provider'] ) : ?>
									<a class="tmdt-ranklist__name" href="<?php echo esc_url( $tmdt_row['provider']['url'] ); ?>"><?php echo esc_html( $tmdt_row['name'] ); ?></a>
								<?php else : ?>
									<span class="tmdt-ranklist__name"><?php echo esc_html( $tmdt_row['name'] ); ?></span>
								<?php endif; ?>
								<?php echo $tmdt_meta( $tmdt_row, $tmdt_board ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<span class="tmdt-ranklist__amount"><?php echo $tmdt_score( $tmdt_row, $tmdt_board ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php if ( $tmdt_cta && $tmdt_row['provider'] ) : ?>
								<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm tmdt-ranklist__cta" href="<?php echo esc_url( $tmdt_row['provider']['url'] . '#dat-don' ); ?>" data-checkout="<?php echo (int) $tmdt_row['provider']['id']; ?>">
									<?php echo esc_html( $tmdt_cta ); ?><span class="screen-reader-text"> <?php echo esc_html( $tmdt_row['name'] ); ?></span>
								</a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</section>
		<?php endforeach; ?>
	<?php endforeach; ?>
</div>
