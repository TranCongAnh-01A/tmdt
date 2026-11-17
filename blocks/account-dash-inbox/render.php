<?php
/**
 * Khối "Kênh Provider: Tin nhắn khách thuê" (tmdt/account-dash-inbox). HTML giữ như phần cuối template-provider-dashboard.php cũ.
 * Khách đang nhắn tin (minh họa, tmdt_demo_provider_inbox()), link mở trang Tin nhắn.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_inbox = tmdt_demo_provider_inbox();
$tmdt_more  = tmdt_block_text( $attributes, 'more' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-panel' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="tmdt-panel__head">
		<h2 class="tmdt-panel__title tmdt-panel__title--bar"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( tmdt_block_text( $attributes, 'title' ) ); ?></h2>
		<?php if ( '' !== $tmdt_more ) : ?>
			<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'chat' ) ); ?>"<?php echo tmdt_block_edit( 'more' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_more ); ?></a>
		<?php endif; ?>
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
