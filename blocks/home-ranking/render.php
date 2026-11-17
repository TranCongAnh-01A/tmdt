<?php
/**
 * Khối "Trang chủ: Bảng xếp hạng tháng" (tmdt/home-ranking) của trang chủ. HTML giữ như front-page.php cũ.
 * Số liệu minh họa (tmdt_home_ranking()), dùng chung với trang Bảng xếp hạng.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

$tmdt_ranking = tmdt_home_ranking();
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="tmdt-rank-title">
	<?php
	echo tmdt_block_head( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape trong hàm.
		array(
			'icon'     => 'trophy',
			'tone'     => 'amber',
			'id'       => 'tmdt-rank-title',
			'title'    => tmdt_block_text( $attributes, 'title' ),
			'sub'      => tmdt_block_text( $attributes, 'sub' ),
			'more_url' => tmdt_url( 'ranking' ),
			'more'     => tmdt_block_text( $attributes, 'more' ),
		)
	);
	?>
	<div class="tmdt-toplists">
		<?php foreach ( $tmdt_ranking as $tmdt_type => $tmdt_rows ) : ?>
			<?php
			if ( ! $tmdt_rows ) {
				continue;
			}
			?>
			<div class="tmdt-toplist tmdt-toplist--<?php echo esc_attr( $tmdt_type ); ?>">
				<h3><?php echo tmdt_icon( tmdt_service_icon( $tmdt_type ), 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( tmdt_service_label( $tmdt_type ) ); ?></h3>
				<ol>
					<?php foreach ( $tmdt_rows as $tmdt_i => $tmdt_row ) : ?>
						<li>
							<span class="tmdt-toplist__pos"><?php echo (int) $tmdt_i + 1; ?></span>
							<?php echo tmdt_photo( $tmdt_row['provider'], 'tmdt-avatar tmdt-avatar--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<a href="<?php echo esc_url( $tmdt_row['provider']['url'] ); ?>"><?php echo esc_html( $tmdt_row['provider']['name'] ); ?></a>
							<span class="tmdt-toplist__metric"><?php echo $tmdt_row['metric']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		<?php endforeach; ?>
	</div>
</section>
