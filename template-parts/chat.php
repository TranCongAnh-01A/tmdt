<?php
/**
 * Hộp trò chuyện: danh sách cuộc trò chuyện + khung chat (minh họa, tin gửi chỉ hiện trên trình duyệt).
 *
 * $args: mode ('drawer' = bảng trượt bên phải, mở bằng nút [data-chat-open]; 'page' = nằm trong trang Tin nhắn).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_mode = isset( $args['mode'] ) ? $args['mode'] : 'drawer';

// Người đang chat: Provider của trang hồ sơ hiện tại, hoặc ?voi=<slug> trên trang Tin nhắn.
$tmdt_active = null;
if ( is_singular( 'tmdt_provider' ) ) {
	$tmdt_active = tmdt_format_provider( get_queried_object() );
} elseif ( isset( $_GET['voi'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- chỉ đọc để hiển thị.
	$tmdt_active = tmdt_get_provider( sanitize_title( wp_unslash( $_GET['voi'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

$tmdt_convs = array_merge(
	tmdt_get_providers( 'partner', array( 'limit' => 3 ) ),
	tmdt_get_providers( 'coach', array( 'limit' => 1 ) ),
	tmdt_get_providers( 'editor', array( 'limit' => 1 ) )
);

if ( $tmdt_active ) {
	$tmdt_convs = array_values(
		array_filter(
			$tmdt_convs,
			function ( $c ) use ( $tmdt_active ) {
				return $c['id'] !== $tmdt_active['id'];
			}
		)
	);
	array_unshift( $tmdt_convs, $tmdt_active );
}

// Hộp trượt: thêm khung chat (không nằm trong danh sách bên trái) cho mọi Provider, để nút chat trên thẻ mở đúng người.
$tmdt_threads = $tmdt_convs;
if ( 'drawer' === $tmdt_mode ) {
	$tmdt_have = wp_list_pluck( $tmdt_convs, 'id' );
	foreach ( array( 'partner', 'coach', 'editor' ) as $tmdt_t ) {
		foreach ( tmdt_get_providers( $tmdt_t ) as $tmdt_x ) {
			if ( ! in_array( $tmdt_x['id'], $tmdt_have, true ) ) {
				$tmdt_threads[] = $tmdt_x;
			}
		}
	}
}

$tmdt_ago = array( '2 phút', '19 phút', '1 giờ', '15 giờ', '1 ngày', '2 ngày' );
?>
<?php
// Trên điện thoại chỉ hiện danh sách hoặc một khung chat; .is-thread = đang mở khung chat (messages.js đổi).
// Có người đang chat sẵn (hồ sơ Provider, ?voi=) thì mở thẳng khung chat của người đó.
?>
<section class="tmdt-chat tmdt-chat--<?php echo esc_attr( $tmdt_mode ); ?><?php echo $tmdt_active ? ' is-thread' : ''; ?>" id="tmdt-chat"<?php echo $tmdt_active ? ' data-chat-active="' . (int) $tmdt_active['id'] . '"' : ''; ?> data-chat<?php echo 'drawer' === $tmdt_mode ? ' hidden' : ''; ?> aria-label="<?php esc_attr_e( 'Trò chuyện', 'woodmart-child' ); ?>">
	<div class="tmdt-chat__list">
		<div class="tmdt-chat__listhead">
			<?php if ( 'drawer' === $tmdt_mode ) : ?>
				<button class="tmdt-chat__close" type="button" data-chat-close>
					<?php echo tmdt_icon( 'chevron', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Ẩn hộp thoại', 'woodmart-child' ); ?></span>
				</button>
			<?php else : ?>
				<h1><?php the_title(); ?></h1>
			<?php endif; ?>
		</div>
		<ul role="tablist" aria-orientation="vertical">
			<?php foreach ( $tmdt_convs as $tmdt_i => $tmdt_c ) : ?>
				<?php $tmdt_msgs = tmdt_demo_messages( $tmdt_c ); ?>
				<li>
					<button class="tmdt-conv<?php echo 0 === $tmdt_i ? ' is-active' : ''; ?>" type="button" role="tab" aria-selected="<?php echo 0 === $tmdt_i ? 'true' : 'false'; ?>" data-conv="<?php echo (int) $tmdt_c['id']; ?>">
						<span class="tmdt-avatar-wrap"><?php echo tmdt_photo( $tmdt_c, 'tmdt-avatar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $tmdt_c['online'] ? '<i class="tmdt-dot"></i>' : ''; ?></span>
						<span class="tmdt-conv__text">
							<strong><?php echo esc_html( $tmdt_c['name'] ); ?></strong>
							<small><?php echo esc_html( end( $tmdt_msgs )['text'] ); ?></small>
						</span>
						<time><?php echo esc_html( $tmdt_ago[ $tmdt_i % count( $tmdt_ago ) ] ); ?></time>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<?php foreach ( $tmdt_threads as $tmdt_i => $tmdt_c ) : ?>
		<div class="tmdt-thread" role="tabpanel" data-thread="<?php echo (int) $tmdt_c['id']; ?>"<?php echo 0 === $tmdt_i ? '' : ' hidden'; ?>>
			<header class="tmdt-thread__head">
				<button class="tmdt-thread__back" type="button" data-chat-back>
					<?php echo tmdt_icon( 'chevron', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Về danh sách tin nhắn', 'woodmart-child' ); ?></span>
				</button>
				<a href="<?php echo esc_url( $tmdt_c['url'] ); ?>" class="tmdt-thread__who">
					<?php echo tmdt_photo( $tmdt_c, 'tmdt-avatar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<strong><?php echo esc_html( $tmdt_c['name'] ); ?></strong>
				</a>
				<span class="tmdt-chip tmdt-chip--soft"><?php echo esc_html( tmdt_service_label( $tmdt_c['type'] ) ); ?></span>
			</header>

			<div class="tmdt-ordercard">
				<?php echo tmdt_game_tile( $tmdt_c['game'], $tmdt_c['game_short'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="tmdt-ordercard__info">
					<strong><?php echo esc_html( $tmdt_c['game_name'] ); ?></strong>
					<span><?php echo tmdt_price_html( $tmdt_c ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</span>
				<a class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" href="<?php echo esc_url( $tmdt_c['url'] ); ?>#dat-don" data-checkout="<?php echo (int) $tmdt_c['id']; ?>"><?php echo 'editor' === $tmdt_c['type'] ? esc_html__( 'Kết nối', 'woodmart-child' ) : esc_html__( 'Đặt đơn', 'woodmart-child' ); ?></a>
			</div>

			<ol class="tmdt-thread__msgs" data-msgs>
				<?php foreach ( tmdt_demo_messages( $tmdt_c ) as $tmdt_m ) : ?>
					<li class="tmdt-msg tmdt-msg--<?php echo esc_attr( $tmdt_m['from'] ); ?>">
						<p><?php echo esc_html( $tmdt_m['text'] ); ?></p>
						<time><?php echo esc_html( $tmdt_m['time'] ); ?></time>
					</li>
				<?php endforeach; ?>
			</ol>

			<?php if ( 'editor' === $tmdt_c['type'] ) : ?>
				<?php // Editor: chỉ chat được trong phiên kết nối 1 giờ đã trả phí (spec 4.4). Trả xong, checkout.js mở khóa khung này. ?>
				<div class="tmdt-thread__lock" data-chat-lock="<?php echo (int) $tmdt_c['id']; ?>">
					<?php echo tmdt_icon( 'film', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<p>
						<?php
						echo in_array( (int) $tmdt_c['id'], array_map( 'intval', wp_list_pluck( $tmdt_convs, 'id' ) ), true )
							? esc_html__( 'Phiên kết nối 1 giờ đã hết. Kết nối lại để chat tiếp với Editor.', 'woodmart-child' )
							/* translators: %s: tên Editor */
							: esc_html( sprintf( __( 'Trả phí kết nối để mở chat 1 giờ với %s.', 'woodmart-child' ), $tmdt_c['name'] ) );
						?>
					</p>
					<button class="tmdt-btn tmdt-btn--primary tmdt-btn--sm" type="button" data-checkout="<?php echo (int) $tmdt_c['id']; ?>">
						<?php esc_html_e( 'Kết nối', 'woodmart-child' ); ?> · <?php echo tmdt_diamonds( tmdt_editor_connect_fee(), 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
			<?php endif; ?>
			<form class="tmdt-thread__form" data-chat-form<?php echo 'editor' === $tmdt_c['type'] ? ' hidden' : ''; ?>>
				<label class="screen-reader-text" for="tmdt-msg-<?php echo esc_attr( $tmdt_mode . '-' . $tmdt_c['id'] ); ?>"><?php esc_html_e( 'Tin nhắn', 'woodmart-child' ); ?></label>
				<input id="tmdt-msg-<?php echo esc_attr( $tmdt_mode . '-' . $tmdt_c['id'] ); ?>" type="text" autocomplete="off" placeholder="<?php esc_attr_e( 'Vui lòng nhập tin nhắn', 'woodmart-child' ); ?>">
				<button class="tmdt-iconbtn" type="button" title="<?php esc_attr_e( 'Gửi ảnh', 'woodmart-child' ); ?>"><?php echo tmdt_icon( 'image', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Gửi ảnh', 'woodmart-child' ); ?></span></button>
				<button class="tmdt-iconbtn tmdt-iconbtn--primary" type="submit"><?php echo tmdt_icon( 'send', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Gửi', 'woodmart-child' ); ?></span></button>
			</form>
		</div>
	<?php endforeach; ?>
</section>
<?php if ( 'drawer' === $tmdt_mode ) : ?>
	<div class="tmdt-chat-backdrop" data-chat-close hidden></div>
<?php endif; ?>
