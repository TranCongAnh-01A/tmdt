<?php
/**
 * Khối "Kênh Provider: Nhận khách" (tmdt/account-dash-accept). HTML giữ như phần đầu template-provider-dashboard.php cũ.
 * Công tắc nhận khách (account.js), link hồ sơ công khai, trạng thái các dịch vụ đã đăng ký (minh họa, tmdt_demo_account()).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_account = tmdt_demo_account();
$tmdt_me      = tmdt_get_providers( 'partner', array( 'limit' => 1 ) );
$tmdt_me      = $tmdt_me ? $tmdt_me[0] : null;
$tmdt_hint    = tmdt_block_text( $attributes, 'hint' );
$tmdt_state   = array(
	'approved' => array( __( 'Đang hoạt động', 'woodmart-child' ), 'ok' ),
	'pending'  => array( __( 'Chờ thẩm định rank', 'woodmart-child' ), 'wait' ),
	'none'     => array( __( 'Chưa đăng ký', 'woodmart-child' ), 'none' ),
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-panel tmdt-accept' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="tmdt-accept__row">
		<div>
			<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'title' ) ); ?></h2>
			<?php if ( '' !== $tmdt_hint ) : ?>
				<p class="tmdt-hint"<?php echo tmdt_block_edit( 'hint' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_hint ); ?></p>
			<?php endif; ?>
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
