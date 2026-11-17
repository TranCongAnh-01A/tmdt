<?php
/**
 * Khung đăng nhập / đăng ký — GIAO DIỆN MINH HỌA, chưa nối xác thực.
 *
 * Form không gửi đi đâu: các ô không có thuộc tính name (tắt JS cũng không có dữ liệu nào lên URL),
 * main.js chặn submit qua data-demo-form, auth.js chỉ kiểm tra ô ngay trên trình duyệt.
 * Kiểm tra tuổi, mật khẩu... ở đây chỉ để minh họa; bản thật phải kiểm tra lại ở máy chủ.
 *
 * $args: mode (login | register); chữ do khối "Đăng nhập / Đăng ký" (blocks/auth) truyền vào, thiếu thì dùng mặc định:
 *        title (trống = tên Trang), art_title, services ([ [ type, title, sub ] ]), wallet_title, wallet_text,
 *        submit (trống = theo chế độ), safe ({thuong_hieu} = tên thương hiệu), wrapper (thuộc tính thẻ bọc ngoài).
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

$tmdt_register = 'register' === $args['mode'];
$tmdt_pref     = $tmdt_register ? 'tmdt-reg-' : 'tmdt-login-';
$tmdt_brand    = tmdt_brand_name();

// Ngày sinh muộn nhất còn đủ 18 tuổi (gợi ý cho ô ngày; auth.js tính lại theo ngày của máy người dùng).
$tmdt_max_birth = wp_date( 'Y-m-d', strtotime( '-18 years', current_time( 'timestamp' ) ) ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested

$tmdt_icons = array(
	'partner' => 'users',
	'coach'   => 'target',
	'editor'  => 'clapper',
);
$tmdt_text  = wp_parse_args(
	$args,
	array(
		'title'        => '',
		'art_title'    => __( 'Một tài khoản cho cả 3 dịch vụ', 'woodmart-child' ),
		'services'     => array(),
		'wallet_title' => __( 'Một ví kim cương dùng chung', 'woodmart-child' ),
		'wallet_text'  => __( 'Nạp một lần, thuê Partner, đặt Coach hay mở chat với Editor đều trả bằng kim cương. Nhắn tin trước, chỉ trả khi đã đồng ý.', 'woodmart-child' ),
		'submit'       => '',
		/* translators: {thuong_hieu}: tên thương hiệu */
		'safe'         => __( '{thuong_hieu} không bao giờ hỏi mật khẩu hay mã xác minh qua tin nhắn, và không yêu cầu chuyển tiền cho cá nhân.', 'woodmart-child' ),
		'wrapper'      => 'class="tmdt-wrap tmdt-auth"',
	)
);
if ( ! $tmdt_text['services'] ) {
	foreach ( array_keys( $tmdt_icons ) as $tmdt_type ) {
		$tmdt_text['services'][] = array(
			'type'  => $tmdt_type,
			'title' => tmdt_option( 'tmdt_svc_' . $tmdt_type . '_title' ),
			'sub'   => tmdt_option( 'tmdt_svc_' . $tmdt_type . '_sub' ),
		);
	}
}
$tmdt_submit = '' !== trim( (string) $tmdt_text['submit'] ) ? $tmdt_text['submit'] : ( $tmdt_register ? __( 'Tạo tài khoản', 'woodmart-child' ) : __( 'Đăng nhập', 'woodmart-child' ) );

$tmdt_fields = array();
if ( $tmdt_register ) {
	$tmdt_fields['nick'] = array(
		'label'    => __( 'Biệt danh', 'woodmart-child' ),
		'type'     => 'text',
		'auto'     => 'nickname',
		'check'    => 'nick',
		'required' => __( 'Nhập biệt danh để mọi người gọi bạn.', 'woodmart-child' ),
		'invalid'  => __( 'Biệt danh dài từ 2 đến 20 ký tự.', 'woodmart-child' ),
	);
}
$tmdt_fields['id']   = array(
	'label'    => __( 'Email hoặc số điện thoại', 'woodmart-child' ),
	'type'     => 'text',
	'auto'     => 'username',
	'check'    => 'id',
	'required' => __( 'Nhập email hoặc số điện thoại.', 'woodmart-child' ),
	'invalid'  => __( 'Email chưa đúng dạng (ten@gmail.com) hoặc số điện thoại chưa đủ 10 số.', 'woodmart-child' ),
);
$tmdt_fields['pass'] = array(
	'label'    => __( 'Mật khẩu', 'woodmart-child' ),
	'type'     => 'password',
	'auto'     => $tmdt_register ? 'new-password' : 'current-password',
	'check'    => $tmdt_register ? 'newpass' : 'pass',
	'hint'     => $tmdt_register ? __( 'Ít nhất 8 ký tự, có cả chữ và số.', 'woodmart-child' ) : '',
	'required' => __( 'Nhập mật khẩu.', 'woodmart-child' ),
	'invalid'  => __( 'Mật khẩu cần ít nhất 8 ký tự, có cả chữ và số.', 'woodmart-child' ),
);
if ( $tmdt_register ) {
	$tmdt_fields['birth'] = array(
		'label'    => __( 'Ngày sinh', 'woodmart-child' ),
		'type'     => 'date',
		'auto'     => 'bday',
		'check'    => 'age',
		'hint'     => sprintf(
			/* translators: %s: tên thương hiệu */
			__( '%s chỉ nhận người từ 18 tuổi trở lên.', 'woodmart-child' ),
			$tmdt_brand
		),
		'required' => __( 'Nhập ngày sinh.', 'woodmart-child' ),
		'invalid'  => __( 'Bạn chưa đủ 18 tuổi nên chưa thể tạo tài khoản.', 'woodmart-child' ),
	);
}
?>
<div <?php echo $tmdt_text['wrapper']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- chuỗi cố định hoặc từ get_block_wrapper_attributes(). ?>>
	<aside class="tmdt-auth__art" aria-labelledby="tmdt-auth-art-title">
		<p class="tmdt-auth__kicker"><?php echo esc_html( $tmdt_brand ); ?></p>
		<h2 id="tmdt-auth-art-title"<?php echo tmdt_block_edit( 'artTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_text['art_title'] ); ?></h2>
		<ul class="tmdt-auth__svc">
			<?php foreach ( (array) $tmdt_text['services'] as $tmdt_i => $tmdt_svc ) : ?>
				<?php
				$tmdt_svc  = wp_parse_args( (array) $tmdt_svc, array( 'type' => 'partner', 'title' => '', 'sub' => '' ) );
				$tmdt_type = isset( $tmdt_icons[ $tmdt_svc['type'] ] ) ? $tmdt_svc['type'] : 'partner';
				?>
				<li class="tmdt-auth__svc-item tmdt-auth__svc-item--<?php echo esc_attr( $tmdt_type ); ?>">
					<span class="tmdt-auth__svc-ico"><?php echo tmdt_icon( $tmdt_icons[ $tmdt_type ], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="tmdt-auth__svc-text">
						<strong<?php echo tmdt_block_edit( 'services.' . (int) $tmdt_i . '.title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_svc['title'] ); ?></strong>
						<span<?php echo tmdt_block_edit( 'services.' . (int) $tmdt_i . '.sub' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_svc['sub'] ); ?></span>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="tmdt-auth__wallet">
			<span class="tmdt-auth__wallet-ico"><?php echo tmdt_icon( 'gem', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span>
				<strong<?php echo tmdt_block_edit( 'walletTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_text['wallet_title'] ); ?></strong>
				<?php echo tmdt_block_edit_span( 'walletText', $tmdt_text['wallet_text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
		</p>
	</aside>

	<form class="tmdt-panel tmdt-auth__form tmdt-form" data-demo-form data-auth-form novalidate aria-labelledby="tmdt-auth-title">
		<h1 id="tmdt-auth-title"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( '' !== trim( (string) $tmdt_text['title'] ) ? $tmdt_text['title'] : get_the_title() ); ?></h1>
		<div class="tmdt-auth__social">
			<button class="tmdt-btn tmdt-btn--outline" type="button" data-demo-action><?php echo tmdt_icon( 'google', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>Google</span></button>
			<button class="tmdt-btn tmdt-btn--outline" type="button" data-demo-action><?php echo tmdt_icon( 'facebook', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>Facebook</span></button>
			<button class="tmdt-btn tmdt-btn--outline" type="button" data-demo-action><?php echo tmdt_icon( 'discord', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>Discord</span></button>
		</div>
		<p class="tmdt-auth__or"><span><?php esc_html_e( 'hoặc', 'woodmart-child' ); ?></span></p>

		<?php
		foreach ( $tmdt_fields as $tmdt_key => $tmdt_f ) :
			$tmdt_id   = $tmdt_pref . $tmdt_key;
			$tmdt_desc = trim( ( empty( $tmdt_f['hint'] ) ? '' : $tmdt_id . '-hint ' ) . $tmdt_id . '-err' );
			?>
			<div class="tmdt-field tmdt-auth__field">
				<div class="tmdt-auth__label-row">
					<label for="<?php echo esc_attr( $tmdt_id ); ?>"><?php echo esc_html( $tmdt_f['label'] ); ?></label>
					<?php if ( 'pass' === $tmdt_f['check'] ) : ?>
						<button class="tmdt-auth__forgot" type="button" data-demo-action><?php esc_html_e( 'Quên mật khẩu?', 'woodmart-child' ); ?></button>
					<?php endif; ?>
				</div>
				<div class="tmdt-auth__control<?php echo 'password' === $tmdt_f['type'] ? ' tmdt-auth__control--pass' : ''; ?>">
					<input
						id="<?php echo esc_attr( $tmdt_id ); ?>"
						type="<?php echo esc_attr( $tmdt_f['type'] ); ?>"
						autocomplete="<?php echo esc_attr( $tmdt_f['auto'] ); ?>"
						aria-describedby="<?php echo esc_attr( $tmdt_desc ); ?>"
						required
						data-check="<?php echo esc_attr( $tmdt_f['check'] ); ?>"
						data-msg-required="<?php echo esc_attr( $tmdt_f['required'] ); ?>"
						data-msg-invalid="<?php echo esc_attr( $tmdt_f['invalid'] ); ?>"
						<?php if ( 'date' === $tmdt_f['type'] ) : ?>
							max="<?php echo esc_attr( $tmdt_max_birth ); ?>"
						<?php endif; ?>
						<?php if ( 'id' === $tmdt_f['check'] ) : ?>
							inputmode="email" spellcheck="false" autocapitalize="none"
						<?php endif; ?>
					>
					<?php if ( 'password' === $tmdt_f['type'] ) : ?>
						<button class="tmdt-auth__eye" type="button" aria-controls="<?php echo esc_attr( $tmdt_id ); ?>" aria-pressed="false" data-pass-toggle data-label-show="<?php esc_attr_e( 'Hiện mật khẩu', 'woodmart-child' ); ?>" data-label-hide="<?php esc_attr_e( 'Ẩn mật khẩu', 'woodmart-child' ); ?>" aria-label="<?php esc_attr_e( 'Hiện mật khẩu', 'woodmart-child' ); ?>" hidden>
							<?php echo tmdt_icon( 'eye', 20 ) . tmdt_icon( 'eye-off', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $tmdt_f['hint'] ) ) : ?>
					<p class="tmdt-auth__hint" id="<?php echo esc_attr( $tmdt_id . '-hint' ); ?>"><?php echo esc_html( $tmdt_f['hint'] ); ?></p>
				<?php endif; ?>
				<p class="tmdt-auth__error" id="<?php echo esc_attr( $tmdt_id . '-err' ); ?>" hidden><?php echo tmdt_icon( 'alert', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span></span></p>
			</div>
		<?php endforeach; ?>

		<?php if ( $tmdt_register ) : ?>
			<div class="tmdt-auth__checks">
				<div class="tmdt-auth__check">
					<label class="tmdt-check" for="tmdt-reg-adult">
						<input id="tmdt-reg-adult" type="checkbox" required aria-describedby="tmdt-reg-adult-err" data-check="box" data-msg-required="<?php esc_attr_e( 'Hãy xác nhận bạn đã đủ 18 tuổi.', 'woodmart-child' ); ?>">
						<span><?php esc_html_e( 'Tôi xác nhận đã đủ 18 tuổi', 'woodmart-child' ); ?></span>
					</label>
					<p class="tmdt-auth__error" id="tmdt-reg-adult-err" hidden><?php echo tmdt_icon( 'alert', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span></span></p>
				</div>
				<div class="tmdt-auth__check">
					<label class="tmdt-check" for="tmdt-reg-terms">
						<input id="tmdt-reg-terms" type="checkbox" required aria-describedby="tmdt-reg-terms-err" data-check="box" data-msg-required="<?php esc_attr_e( 'Hãy đồng ý Điều khoản sử dụng để tạo tài khoản.', 'woodmart-child' ); ?>">
						<span>
							<?php esc_html_e( 'Tôi đồng ý', 'woodmart-child' ); ?>
							<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a>
							<?php esc_html_e( 'và', 'woodmart-child' ); ?>
							<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'privacy' ) ); ?>"><?php esc_html_e( 'Chính sách bảo mật', 'woodmart-child' ); ?></a>
						</span>
					</label>
					<p class="tmdt-auth__error" id="tmdt-reg-terms-err" hidden><?php echo tmdt_icon( 'alert', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span></span></p>
				</div>
			</div>
		<?php endif; ?>

		<button class="tmdt-btn tmdt-btn--primary" type="submit"<?php echo tmdt_block_edit( 'submit' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_submit ); ?></button>
		<p class="tmdt-demo-note" role="status" hidden>
			<?php
			echo $tmdt_register
				? esc_html__( 'Bản minh họa: chưa nối chức năng đăng ký, không có dữ liệu nào được gửi đi.', 'woodmart-child' )
				: esc_html__( 'Bản minh họa: chưa nối chức năng đăng nhập, không có dữ liệu nào được gửi đi.', 'woodmart-child' );
			?>
		</p>

		<p class="tmdt-auth__safe">
			<?php echo tmdt_icon( 'shield', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php // Không sửa trực tiếp: chữ có thể chứa {thuong_hieu}, sửa ở cột phải. ?>
			<span><?php echo esc_html( tmdt_brand_text( $tmdt_text['safe'] ) ); ?></span>
		</p>

		<p class="tmdt-auth__switch">
			<?php if ( $tmdt_register ) : ?>
				<?php esc_html_e( 'Đã có tài khoản?', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'login' ) ); ?>"><?php esc_html_e( 'Đăng nhập', 'woodmart-child' ); ?></a>
			<?php else : ?>
				<?php esc_html_e( 'Chưa có tài khoản?', 'woodmart-child' ); ?> <a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'register' ) ); ?>"><?php esc_html_e( 'Đăng ký', 'woodmart-child' ); ?></a>
			<?php endif; ?>
		</p>
	</form>
</div>
