<?php
/**
 * Khối "Trang thuê: Dải đầu trang" (tmdt/rent-hero). HTML giữ như template-parts/list-page.php cũ.
 *
 * Chữ chưa đặt trong khối thì lấy mặc định theo dịch vụ (tmdt_rent_hero_defaults()). Chữ đã đặt mà để trống
 * (dòng nhỏ) thì ẩn. Các bước Coach/Editor được hồ sơ Provider và popup thanh toán đọc lại qua tmdt_rent_steps().
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_type = isset( $attributes['type'] ) && in_array( $attributes['type'], array( 'partner', 'coach', 'editor' ), true ) ? $attributes['type'] : 'partner';
$tmdt_def  = tmdt_rent_hero_defaults( $tmdt_type );
$tmdt_get  = function ( $key ) use ( $attributes, $tmdt_def ) {
	return array_key_exists( $key, $attributes ) ? $attributes[ $key ] : $tmdt_def[ $key ];
};

$tmdt_kicker = trim( (string) $tmdt_get( 'kicker' ) );
$tmdt_steps  = is_array( $tmdt_get( 'steps' ) ) ? $tmdt_get( 'steps' ) : array();
// Chỉ cho gõ trực tiếp vào bước khi khối đã lưu danh sách bước (chưa lưu thì đang hiện bước mặc định).
$tmdt_own    = array_key_exists( 'steps', $attributes );
$tmdt_class  = 'tmdt-phero' . ( 'partner' === $tmdt_type ? '' : ' tmdt-phero--' . $tmdt_type );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $tmdt_class ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $tmdt_kicker ) : ?>
		<p class="tmdt-phero__kicker"<?php echo tmdt_block_edit( 'kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_kicker ); ?></p>
	<?php endif; ?>
	<h1<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_get( 'title' ) ); ?></h1>
	<p class="tmdt-phero__lead"<?php echo tmdt_block_edit( 'lead' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_get( 'lead' ) ); ?></p>
	<?php if ( 'editor' === $tmdt_type && ! empty( $attributes['showFee'] ) ) : ?>
		<p class="tmdt-phero__fee">
			<?php echo tmdt_icon( 'film', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php esc_html_e( 'Phí kết nối', 'woodmart-child' ); ?>
			<?php echo tmdt_diamonds( tmdt_editor_connect_fee(), 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php esc_html_e( 'mỗi lần, mở chat 1 giờ', 'woodmart-child' ); ?>
		</p>
	<?php endif; ?>
	<?php if ( $tmdt_steps ) : ?>
		<ol class="tmdt-phero__steps">
			<?php foreach ( $tmdt_steps as $tmdt_i => $tmdt_step ) : ?>
				<?php
				$tmdt_step = wp_parse_args(
					(array) $tmdt_step,
					array(
						'title' => '',
						'text'  => '',
					)
				);
				$tmdt_path = 'steps.' . (int) $tmdt_i . '.';
				?>
				<li>
					<strong<?php echo $tmdt_own ? tmdt_block_edit( $tmdt_path . 'title' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_step['title'] ); ?></strong>
					<span<?php echo $tmdt_own ? tmdt_block_edit( $tmdt_path . 'text' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $tmdt_step['text'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ol>
	<?php endif; ?>
</section>
