<?php
/**
 * Khối "Đăng nhập / Đăng ký" (tmdt/auth). HTML do template-parts/auth.php vẽ (giữ như trước), chữ lấy từ khối.
 * GIAO DIỆN MINH HỌA, chưa nối xác thực (xem đầu template-parts/auth.php).
 *
 * @package woodmart-child
 *
 * @var array $attributes Thuộc tính khối (block.json).
 */

defined( 'ABSPATH' ) || exit;

get_template_part(
	'template-parts/auth',
	null,
	array(
		'mode'         => isset( $attributes['mode'] ) && 'register' === $attributes['mode'] ? 'register' : 'login',
		'title'        => tmdt_block_text( $attributes, 'title' ),
		'art_title'    => tmdt_block_text( $attributes, 'artTitle' ),
		'services'     => tmdt_block_items( $attributes, 'services', array( 'type' => 'partner', 'title' => '', 'sub' => '' ) ),
		'wallet_title' => tmdt_block_text( $attributes, 'walletTitle' ),
		'wallet_text'  => tmdt_block_text( $attributes, 'walletText' ),
		'submit'       => tmdt_block_text( $attributes, 'submit' ),
		'safe'         => tmdt_block_text( $attributes, 'safe' ),
		'wrapper'      => get_block_wrapper_attributes( array( 'class' => 'tmdt-wrap tmdt-auth' ) ),
	)
);
