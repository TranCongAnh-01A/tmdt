<?php
/**
 * Template Name: GGStudio: Tổng quan (Kênh Provider)
 *
 * Tổng quan tài khoản Provider: dịch vụ đã đăng ký, chỉ số, thu nhập theo dịch vụ, tin nhắn khách thuê (số liệu minh họa).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

get_header( 'tmdt' );

$tmdt_stats   = tmdt_demo_provider_stats();
$tmdt_account = tmdt_demo_account();
$tmdt_income  = tmdt_demo_income_by_service();
$tmdt_inbox   = tmdt_demo_provider_inbox();
$tmdt_max     = max( $tmdt_stats['week'] );
$tmdt_days    = array( 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN' );
$tmdt_me      = tmdt_get_providers( 'partner', array( 'limit' => 1 ) );
$tmdt_me      = $tmdt_me ? $tmdt_me[0] : null;

$tmdt_state = array(
	'approved' => array( __( 'Đang hoạt động', 'woodmart-child' ), 'ok' ),
	'pending'  => array( __( 'Chờ thẩm định rank', 'woodmart-child' ), 'wait' ),
	'none'     => array( __( 'Chưa đăng ký', 'woodmart-child' ), 'none' ),
);

get_template_part(
	'template-parts/account-start',
	null,
	array( 'desc' => __( 'Theo dõi dịch vụ đang cung cấp, thu nhập và khách đang nhắn tin.', 'woodmart-child' ) )
);
?>
<section class="tmdt-panel tmdt-accept">
	<div class="tmdt-accept__row">
		<div>
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Nhận khách', 'woodmart-child' ); ?></h2>
			<p class="tmdt-hint"><?php esc_html_e( 'Tắt khi bận: hồ sơ vẫn hiện nhưng khách không gửi yêu cầu thuê được.', 'woodmart-child' ); ?></p>
		</div>
		<div class="tmdt-accept__actions">
			<label class="tmdt-switch">
				<input type="checkbox" role="switch"<?php checked( $tmdt_account['accepting'] ); ?> data-acc-switch>
				<span class="tmdt-switch__track" aria-hidden="true"></span>
				<span data-on="<?php esc_attr_e( 'Đang nhận khách', 'woodmart-child' ); ?>" data-off="<?php esc_attr_e( 'Tạm nghỉ', 'woodmart-child' ); ?>"><?php echo $tmdt_account['accepting'] ? esc_html__( 'Đang nhận khách', 'woodmart-child' ) : esc_html__( 'Tạm nghỉ', 'woodmart-child' ); ?></span>
			</label>
			<?php if ( $tmdt_me ) : ?>
				<a class="tmdt-btn tmdt-btn--outline tmdt-btn--sm" href="<?php echo esc_url( $tmdt_me['url'] ); ?>"><?php echo tmdt_icon( 'eye', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Xem hồ sơ công khai', 'woodmart-child' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<ul class="tmdt-svcstate">
		<?php foreach ( $tmdt_account['services'] as $tmdt_key => $tmdt_s ) : ?>
			<li class="tmdt-svc tmdt-svc--<?php echo esc_attr( $tmdt_key ); ?>">
				<span class="tmdt-svc__tag"><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></span>
				<span class="tmdt-svcstate__state is-<?php echo esc_attr( $tmdt_state[ $tmdt_s ][1] ); ?>"><?php echo esc_html( $tmdt_state[ $tmdt_s ][0] ); ?></span>
				<?php if ( 'none' === $tmdt_s ) : ?>
					<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'apply' ) ); ?>"><?php esc_html_e( 'Đăng ký thêm', 'woodmart-child' ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>

<section class="tmdt-panel">
	<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Chỉ số', 'woodmart-child' ); ?></h2>
	<div class="tmdt-statcards tmdt-statcards--5">
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Xếp hạng thu nhập 30 ngày', 'woodmart-child' ); ?></p>
			<a href="<?php echo esc_url( tmdt_url( 'ranking' ) ); ?>"><?php esc_html_e( 'Chưa lên bảng xếp hạng', 'woodmart-child' ); ?></a>
		</div>
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Điểm đánh giá', 'woodmart-child' ); ?></p>
			<strong><?php echo tmdt_icon( 'star', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( number_format_i18n( $tmdt_stats['rating'], 1 ) ); ?></strong>
			<small>
				<?php
				/* translators: %d: số đánh giá */
				echo esc_html( sprintf( __( '%d đánh giá', 'woodmart-child' ), $tmdt_stats['reviews'] ) );
				?>
			</small>
		</div>
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Đơn tháng này', 'woodmart-child' ); ?></p>
			<strong><?php echo esc_html( number_format_i18n( $tmdt_stats['orders_month'] ) ); ?></strong>
			<small>
				<?php
				/* translators: %d: số giờ */
				echo esc_html( sprintf( __( '%d giờ chơi', 'woodmart-child' ), $tmdt_stats['hours_month'] ) );
				?>
			</small>
		</div>
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Thời gian trả lời', 'woodmart-child' ); ?></p>
			<strong>
				<?php
				/* translators: %d: số phút */
				echo esc_html( sprintf( __( '%d phút', 'woodmart-child' ), $tmdt_stats['reply_time'] ) );
				?>
			</strong>
			<small><?php esc_html_e( 'Trung bình', 'woodmart-child' ); ?></small>
		</div>
		<div class="tmdt-statcard">
			<p><?php esc_html_e( 'Chat thành đơn', 'woodmart-child' ); ?></p>
			<strong><?php echo esc_html( $tmdt_stats['chat_to_paid'] . '%' ); ?></strong>
			<small><?php esc_html_e( 'Khách nhắn tin rồi thanh toán', 'woodmart-child' ); ?></small>
		</div>
	</div>
</section>

<section class="tmdt-panel" data-tabs>
	<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Thu nhập', 'woodmart-child' ); ?></h2>
	<div class="tmdt-filterbar">
		<div class="tmdt-daterange">
			<input type="date" aria-label="<?php esc_attr_e( 'Ngày bắt đầu', 'woodmart-child' ); ?>">
			<span aria-hidden="true">→</span>
			<input type="date" aria-label="<?php esc_attr_e( 'Ngày kết thúc', 'woodmart-child' ); ?>">
		</div>
		<div class="tmdt-btngroup" role="tablist">
			<button type="button" class="is-active" data-tab="day"><?php esc_html_e( 'Hôm nay', 'woodmart-child' ); ?></button>
			<button type="button" data-tab="week"><?php esc_html_e( 'Tuần này', 'woodmart-child' ); ?></button>
			<button type="button" data-tab="month"><?php esc_html_e( 'Tháng này', 'woodmart-child' ); ?></button>
		</div>
	</div>
	<div class="tmdt-income">
		<div class="tmdt-bars" role="img" aria-label="<?php esc_attr_e( 'Thu nhập 7 ngày gần nhất', 'woodmart-child' ); ?>">
			<?php foreach ( $tmdt_stats['week'] as $tmdt_i => $tmdt_v ) : ?>
				<span class="tmdt-bars__col">
					<span class="tmdt-bars__bar" style="--v: <?php echo esc_attr( round( $tmdt_v / $tmdt_max * 100 ) ); ?>%"><b><?php echo esc_html( number_format_i18n( $tmdt_v ) ); ?></b></span>
					<small><?php echo esc_html( $tmdt_days[ $tmdt_i ] ); ?></small>
				</span>
			<?php endforeach; ?>
		</div>
		<div class="tmdt-sumcards">
			<div class="tmdt-sumcard"><span><?php esc_html_e( 'Tổng kim cương nhận', 'woodmart-child' ); ?></span><?php echo tmdt_diamonds( $tmdt_stats['earned_all'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="tmdt-sumcard"><span><?php esc_html_e( 'Tháng này', 'woodmart-child' ); ?></span><?php echo tmdt_diamonds( $tmdt_stats['earned_month'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
	</div>

	<h3 class="tmdt-subtitle"><?php esc_html_e( 'Tháng này theo dịch vụ', 'woodmart-child' ); ?></h3>
	<div class="tmdt-svcincome">
		<?php foreach ( $tmdt_income as $tmdt_key => $tmdt_row ) : ?>
			<div class="tmdt-svc tmdt-svc--<?php echo esc_attr( $tmdt_key ); ?> tmdt-svcincome__card">
				<span class="tmdt-svc__tag"><?php echo esc_html( tmdt_service_label( $tmdt_key ) ); ?></span>
				<?php if ( 'editor' === $tmdt_key ) : ?>
					<strong class="tmdt-svcincome__none"><?php esc_html_e( 'Không tính trên web', 'woodmart-child' ); ?></strong>
					<small><?php esc_html_e( 'Phí kết nối thuộc về nền tảng. Phí dựng video hai bên tự thỏa thuận.', 'woodmart-child' ); ?></small>
				<?php else : ?>
					<strong><?php echo tmdt_diamonds( $tmdt_row['diamonds'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					<small>
						<?php
						/* translators: 1: số đơn, 2: số giờ */
						echo esc_html( sprintf( __( '%1$d đơn · %2$d giờ · nhận đủ, không hoa hồng', 'woodmart-child' ), $tmdt_row['orders'], $tmdt_row['hours'] ) );
						?>
					</small>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="tmdt-panel">
	<div class="tmdt-panel__head">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"><?php esc_html_e( 'Tin nhắn khách thuê', 'woodmart-child' ); ?></h2>
		<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'chat' ) ); ?>"><?php esc_html_e( 'Mở hộp tin nhắn', 'woodmart-child' ); ?></a>
	</div>
	<ul class="tmdt-rows tmdt-inbox">
		<?php foreach ( $tmdt_inbox as $tmdt_m ) : ?>
			<li class="tmdt-row<?php echo $tmdt_m['unread'] ? ' is-unread' : ''; ?>">
				<a class="tmdt-row__who" href="<?php echo esc_url( tmdt_url( 'chat' ) ); ?>">
					<span class="tmdt-photo tmdt-photo--empty tmdt-avatar tmdt-avatar--md" aria-hidden="true"><?php echo esc_html( tmdt_initials( $tmdt_m['name'] ) ); ?></span>
					<span><strong><?php echo esc_html( $tmdt_m['name'] ); ?></strong><small><?php echo esc_html( $tmdt_m['text'] ); ?></small></span>
				</a>
				<span class="tmdt-inbox__state"><?php echo esc_html( $tmdt_m['state'] ); ?></span>
				<time class="tmdt-inbox__time"><?php echo esc_html( $tmdt_m['time'] ); ?></time>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
<?php
get_template_part( 'template-parts/account-end' );
get_footer( 'tmdt' );
