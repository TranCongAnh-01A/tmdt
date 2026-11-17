<?php
/**
 * Khối "Tin nhắn: Hộp trò chuyện" (tmdt/chat). HTML giữ như template-chat.php cũ: khung trang + hộp chat
 * (template-parts/chat.php, chế độ 'page'; hộp chat trượt ở các trang khác vẫn in trong footer).
 * ?voi=<slug Provider> trên đường dẫn để mở sẵn một cuộc trò chuyện. Dữ liệu minh họa.
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'tmdt-wrap tmdt-chatpage' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php
	get_template_part(
		'template-parts/chat',
		null,
		array(
			'mode'       => 'page',
			'title'      => tmdt_block_text( $attributes, 'title' ),
			'title_edit' => tmdt_block_edit( 'title' ),
		)
	);
	?>
</div>
