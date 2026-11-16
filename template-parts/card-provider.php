<?php
/**
 * Thẻ Provider. Ba kiểu:
 * - '' (mặc định): thẻ gọn, ảnh 4:5, tên + giá, mô tả 1 dòng, nút thuê + nhắn tin (trang chủ, trang danh sách).
 * - 'feature': thẻ lớn ở khối "Nổi bật" trang chủ: nhãn, rank, mô tả 2 dòng, chip game, nút thuê.
 * - 'editor': thẻ vuông cho Editor ở khối "Editor & Highlight".
 *
 * $args: provider (mảng từ tmdt_format_provider), variant ('' | 'feature' | 'editor'), groups (data-groups cho bộ lọc).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_p       = $args['provider'];
$tmdt_variant = isset( $args['variant'] ) ? $args['variant'] : '';
$tmdt_type    = $tmdt_p['type'];
$tmdt_editor  = 'editor' === $tmdt_type;
$tmdt_amount  = $tmdt_editor ? tmdt_editor_connect_fee() : $tmdt_p['price'];
$tmdt_unit    = $tmdt_editor ? __( '/lần', 'woodmart-child' ) : __( '/giờ', 'woodmart-child' );
$tmdt_order   = $tmdt_p['url'] . '#dat-don';
$tmdt_chat    = tmdt_chat_url( $tmdt_p );

/* translators: %s: tên Provider */
$tmdt_chat_label = sprintf( __( 'Nhắn tin cho %s', 'woodmart-child' ), $tmdt_p['name'] );

// [ chữ trên thẻ gọn, icon, chữ trên thẻ nổi bật ].
$tmdt_cta = array(
	'partner' => array( __( 'Thuê ngay', 'woodmart-child' ), 'bolt', __( 'Thuê nhanh', 'woodmart-child' ) ),
	'coach'   => array( __( 'Đặt lịch', 'woodmart-child' ), 'cap', __( 'Đặt lịch Coach', 'woodmart-child' ) ),
	'editor'  => array( __( 'Kết nối', 'woodmart-child' ), 'film', __( 'Kết nối', 'woodmart-child' ) ),
);
$tmdt_cta = isset( $tmdt_cta[ $tmdt_type ] ) ? $tmdt_cta[ $tmdt_type ] : $tmdt_cta['partner'];

$tmdt_price = '<span class="tmdt-card__price">' . tmdt_diamonds( $tmdt_amount, 14 ) . '<small>' . esc_html( $tmdt_unit ) . '</small></span>';
$tmdt_dot   = $tmdt_p['online'] ? '<span class="tmdt-dot" title="' . esc_attr__( 'Đang online', 'woodmart-child' ) . '"></span>' : '';
$tmdt_star  = $tmdt_p['reviews'] ? '<span class="tmdt-card__rating">' . tmdt_icon( 'star', 12 ) . esc_html( number_format_i18n( $tmdt_p['rating'], 2 ) ) . ' <small>(' . esc_html( number_format_i18n( $tmdt_p['reviews'] ) ) . ')</small></span>' : '';

if ( 'feature' === $tmdt_variant ) :
	$tmdt_badge = array(
		'partner' => __( 'Partner VIP', 'woodmart-child' ),
		'coach'   => $tmdt_p['verified'] ? __( 'Coach đã xác minh', 'woodmart-child' ) : __( 'Coach', 'woodmart-child' ),
		'editor'  => __( 'Editor', 'woodmart-child' ),
	);
	$tmdt_chips = array_slice( $tmdt_p['game_names'], 0, 2 );
	if ( $tmdt_editor ) {
		$tmdt_chips = array_merge( $tmdt_chips, array_slice( $tmdt_p['styles'], 0, 2 ) );
	} elseif ( $tmdt_p['role'] ) {
		$tmdt_chips[] = $tmdt_p['role'];
	}
	?>
	<article class="tmdt-fcard tmdt-fcard--<?php echo esc_attr( $tmdt_type ); ?>"<?php echo isset( $args['groups'] ) ? ' data-groups="' . esc_attr( $args['groups'] ) . '"' : ''; ?>>
		<a class="tmdt-fcard__media" href="<?php echo esc_url( $tmdt_p['url'] ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="tmdt-fcard__badges">
				<span class="tmdt-badge tmdt-badge--<?php echo esc_attr( $tmdt_type ); ?>"><?php echo esc_html( isset( $tmdt_badge[ $tmdt_type ] ) ? $tmdt_badge[ $tmdt_type ] : '' ); ?></span>
				<?php if ( $tmdt_p['rank'] ) : ?>
					<span class="tmdt-badge tmdt-badge--dark"><?php echo tmdt_icon( 'trophy', 11 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tmdt_p['rank'] ); ?></span>
				<?php endif; ?>
			</span>
			<?php echo $tmdt_dot . $tmdt_star; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
		<div class="tmdt-fcard__body">
			<div class="tmdt-card__row">
				<a class="tmdt-fcard__name" href="<?php echo esc_url( $tmdt_p['url'] ); ?>"><?php echo esc_html( $tmdt_p['name'] ); ?></a>
				<?php echo $tmdt_price; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<p class="tmdt-fcard__bio"><?php echo esc_html( $tmdt_p['bio'] ); ?></p>
			<?php if ( $tmdt_chips ) : ?>
				<ul class="tmdt-fcard__chips">
					<?php foreach ( $tmdt_chips as $tmdt_chip ) : ?>
						<li><?php echo esc_html( $tmdt_chip ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<div class="tmdt-fcard__actions">
			<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( $tmdt_order ); ?>"><?php echo tmdt_icon( $tmdt_cta[1], 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tmdt_cta[2] ); ?></a>
			<a class="tmdt-card__chat" href="<?php echo esc_url( $tmdt_chat ); ?>" title="<?php echo esc_attr( $tmdt_chat_label ); ?>"><?php echo tmdt_icon( 'message', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php echo esc_html( $tmdt_chat_label ); ?></span></a>
		</div>
	</article>
	<?php
elseif ( 'editor' === $tmdt_variant ) :
	?>
	<article class="tmdt-ecard">
		<a class="tmdt-ecard__media" href="<?php echo esc_url( $tmdt_p['url'] ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="tmdt-badge tmdt-badge--editor"><?php esc_html_e( 'Editor', 'woodmart-child' ); ?></span>
			<?php echo $tmdt_dot; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
		<div class="tmdt-ecard__body">
			<div class="tmdt-card__row">
				<a class="tmdt-ecard__name" href="<?php echo esc_url( $tmdt_p['url'] ); ?>"><?php echo esc_html( $tmdt_p['name'] ); ?></a>
				<?php if ( $tmdt_p['reviews'] ) : ?>
					<span class="tmdt-ecard__rating"><?php echo tmdt_icon( 'star', 11 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( number_format_i18n( $tmdt_p['rating'], 2 ) ); ?></span>
				<?php endif; ?>
			</div>
			<p class="tmdt-ecard__bio"><?php echo esc_html( $tmdt_p['bio'] ); ?></p>
		</div>
		<div class="tmdt-ecard__foot">
			<?php echo $tmdt_price; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<a class="tmdt-ecard__btn" href="<?php echo esc_url( $tmdt_order ); ?>"><?php esc_html_e( 'Kết nối', 'woodmart-child' ); ?></a>
		</div>
	</article>
	<?php
else :
	?>
	<article class="tmdt-card tmdt-card--<?php echo esc_attr( $tmdt_type ); ?>">
		<a class="tmdt-card__media" href="<?php echo esc_url( $tmdt_p['url'] ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo tmdt_photo( $tmdt_p, 'tmdt-photo--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="tmdt-card__type"><?php echo esc_html( tmdt_service_label( $tmdt_type ) ); ?></span>
			<?php if ( $tmdt_p['game'] ) : ?>
				<span class="tmdt-card__game" title="<?php echo esc_attr( implode( ', ', $tmdt_p['game_names'] ) ); ?>"><?php echo tmdt_game_tile( $tmdt_p['game'], $tmdt_p['game_short'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
			<?php echo $tmdt_dot . $tmdt_star; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
		<div class="tmdt-card__body">
			<div class="tmdt-card__row">
				<a class="tmdt-card__name" href="<?php echo esc_url( $tmdt_p['url'] ); ?>"><?php echo esc_html( $tmdt_p['name'] ); ?></a>
				<?php echo $tmdt_price; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<p class="tmdt-card__bio"><?php echo esc_html( $tmdt_p['bio'] ); ?></p>
			<div class="tmdt-card__actions">
				<a class="tmdt-card__cta" href="<?php echo esc_url( $tmdt_order ); ?>"><?php echo esc_html( $tmdt_cta[0] ); ?></a>
				<a class="tmdt-card__chat" href="<?php echo esc_url( $tmdt_chat ); ?>" title="<?php echo esc_attr( $tmdt_chat_label ); ?>"><?php echo tmdt_icon( 'message', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php echo esc_html( $tmdt_chat_label ); ?></span></a>
			</div>
		</div>
	</article>
	<?php
endif;
