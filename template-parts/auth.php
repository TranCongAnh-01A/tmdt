<?php
/**
 * Khung đăng nhập / đăng ký thật.
 *
 * Form gửi tới admin-post.php (action tmdt_login / tmdt_register, có nonce), xử lý trong inc/auth.php.
 * auth.js kiểm tra ô ngay trên trình duyệt cho tiện; máy chủ kiểm tra lại toàn bộ và trả lỗi về đúng ô.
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
$tmdt_state    = tmdt_auth_state(); // lỗi máy chủ + dữ liệu cũ (không có mật khẩu).
$tmdt_back     = isset( $_GET['redirect_to'] ) ? wp_validate_redirect( wp_unslash( $_GET['redirect_to'] ), '' ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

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
		'wallet_text'  => __( 'Nạp một lần, thuê Player, đặt Coach hay mở chat với Editor đều trả bằng kim cương. Nhắn tin trước, chỉ trả khi đã đồng ý.', 'woodmart-child' ),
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
$tmdt_fields[ $tmdt_register ? 'email' : 'log' ] = array(
	'label'    => $tmdt_register ? __( 'Email', 'woodmart-child' ) : __( 'Email hoặc tên đăng nhập', 'woodmart-child' ),
	'type'     => 'text',
	'auto'     => $tmdt_register ? 'email' : 'username',
	'check'    => $tmdt_register ? 'email' : 'login',
	'required' => $tmdt_register ? __( 'Nhập email.', 'woodmart-child' ) : __( 'Nhập email hoặc tên đăng nhập.', 'woodmart-child' ),
	'invalid'  => __( 'Email chưa đúng dạng (ten@gmail.com).', 'woodmart-child' ),
);
$tmdt_fields['pwd']  = array(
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
				$tmdt_svc  = tmdt_block_item( $tmdt_svc, array( 'type' => 'partner', 'title' => '', 'sub' => '' ) );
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

	<form class="tmdt-panel tmdt-auth__form tmdt-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-auth-form novalidate aria-labelledby="tmdt-auth-title">
		<input type="hidden" name="action" value="<?php echo $tmdt_register ? 'tmdt_register' : 'tmdt_login'; ?>">
		<?php wp_nonce_field( $tmdt_register ? 'tmdt_register' : 'tmdt_login', 'tmdt_nonce', false ); ?>
		<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $tmdt_back ); ?>">
		<h1 id="tmdt-auth-title"<?php echo tmdt_block_edit( 'title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( '' !== trim( (string) $tmdt_text['title'] ) ? $tmdt_text['title'] : get_the_title() ); ?></h1>
		<?php if ( $tmdt_register && ! get_option( 'users_can_register' ) && empty( $tmdt_state['errors']['form'] ) ) : ?>
			<p class="tmdt-auth__error tmdt-auth__error--form" role="status"><?php echo tmdt_icon( 'alert', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Đăng ký tài khoản mới đang tạm đóng.', 'woodmart-child' ); ?></span></p>
		<?php endif; ?>
		<?php if ( ! empty( $tmdt_state['errors']['form'] ) ) : ?>
			<p class="tmdt-auth__error tmdt-auth__error--form" role="alert"><?php echo tmdt_icon( 'alert', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $tmdt_state['errors']['form'] ); ?></span></p>
		<?php endif; ?>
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
			$tmdt_serr = isset( $tmdt_state['errors'][ $tmdt_key ] ) ? (string) $tmdt_state['errors'][ $tmdt_key ] : '';
			?>
			<div class="tmdt-field tmdt-auth__field">
				<div class="tmdt-auth__label-row">
					<label for="<?php echo esc_attr( $tmdt_id ); ?>"><?php echo esc_html( $tmdt_f['label'] ); ?></label>
					<?php if ( ! $tmdt_register && 'pwd' === $tmdt_key ) : ?>
						<a class="tmdt-auth__forgot" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Quên mật khẩu?', 'woodmart-child' ); ?></a>
					<?php endif; ?>
				</div>
				<div class="tmdt-auth__control<?php echo 'password' === $tmdt_f['type'] ? ' tmdt-auth__control--pass' : ''; ?>">
					<input
						id="<?php echo esc_attr( $tmdt_id ); ?>"
						name="<?php echo esc_attr( $tmdt_key ); ?>"
						type="<?php echo esc_attr( $tmdt_f['type'] ); ?>"
						autocomplete="<?php echo esc_attr( $tmdt_f['auto'] ); ?>"
						aria-describedby="<?php echo esc_attr( $tmdt_desc ); ?>"
						required
						<?php echo $tmdt_serr ? 'aria-invalid="true"' : ''; ?>
						<?php if ( 'password' !== $tmdt_f['type'] && isset( $tmdt_state['old'][ $tmdt_key ] ) ) : ?>
							value="<?php echo esc_attr( $tmdt_state['old'][ $tmdt_key ] ); ?>"
						<?php endif; ?>
						data-check="<?php echo esc_attr( $tmdt_f['check'] ); ?>"
						data-msg-required="<?php echo esc_attr( $tmdt_f['required'] ); ?>"
						data-msg-invalid="<?php echo esc_attr( $tmdt_f['invalid'] ); ?>"
						<?php if ( 'date' === $tmdt_f['type'] ) : ?>
							max="<?php echo esc_attr( $tmdt_max_birth ); ?>"
						<?php endif; ?>
						<?php if ( in_array( $tmdt_f['check'], array( 'email', 'login' ), true ) ) : ?>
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
				<p class="tmdt-auth__error" id="<?php echo esc_attr( $tmdt_id . '-err' ); ?>"<?php echo $tmdt_serr ? '' : ' hidden'; ?>><?php echo tmdt_icon( 'alert', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $tmdt_serr ); ?></span></p>
			</div>
		<?php endforeach; ?>

		<?php if ( $tmdt_register ) : ?>
			<div class="tmdt-auth__checks">
				<div class="tmdt-auth__check">
					<label class="tmdt-check" for="tmdt-reg-adult">
						<input id="tmdt-reg-adult" name="adult" value="1" type="checkbox" required aria-describedby="tmdt-reg-adult-err" data-check="box" data-msg-required="<?php esc_attr_e( 'Hãy xác nhận bạn đã đủ 18 tuổi.', 'woodmart-child' ); ?>">
						<span><?php esc_html_e( 'Tôi xác nhận đã đủ 18 tuổi', 'woodmart-child' ); ?></span>
					</label>
					<p class="tmdt-auth__error" id="tmdt-reg-adult-err"<?php echo empty( $tmdt_state['errors']['adult'] ) ? ' hidden' : ''; ?>><?php echo tmdt_icon( 'alert', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( isset( $tmdt_state['errors']['adult'] ) ? $tmdt_state['errors']['adult'] : '' ); ?></span></p>
				</div>
				<div class="tmdt-auth__check">
					<label class="tmdt-check" for="tmdt-reg-terms">
						<input id="tmdt-reg-terms" name="terms" value="1" type="checkbox" required aria-describedby="tmdt-reg-terms-err" data-check="box" data-msg-required="<?php esc_attr_e( 'Hãy đồng ý Điều khoản sử dụng để tạo tài khoản.', 'woodmart-child' ); ?>">
						<span>
							<?php esc_html_e( 'Tôi đồng ý', 'woodmart-child' ); ?>
							<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'terms' ) ); ?>"><?php esc_html_e( 'Điều khoản sử dụng', 'woodmart-child' ); ?></a>
							<?php esc_html_e( 'và', 'woodmart-child' ); ?>
							<a class="tmdt-link" href="<?php echo esc_url( tmdt_url( 'privacy' ) ); ?>"><?php esc_html_e( 'Chính sách bảo mật', 'woodmart-child' ); ?></a>
						</span>
					</label>
					<p class="tmdt-auth__error" id="tmdt-reg-terms-err"<?php echo empty( $tmdt_state['errors']['terms'] ) ? ' hidden' : ''; ?>><?php echo tmdt_icon( 'alert', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( isset( $tmdt_state['errors']['terms'] ) ? $tmdt_state['errors']['terms'] : '' ); ?></span></p>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! $tmdt_register ) : ?>
			<div class="tmdt-auth__checks">
				<label class="tmdt-check" for="tmdt-login-remember">
					<input id="tmdt-login-remember" name="remember" value="1" type="checkbox">
					<span><?php esc_html_e( 'Ghi nhớ đăng nhập', 'woodmart-child' ); ?></span>
				</label>
			</div>
		<?php endif; ?>

		<button class="tmdt-btn tmdt-btn--primary" type="submit"<?php echo tmdt_block_edit( 'submit' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $tmdt_submit ); ?></button>
		<p class="tmdt-demo-note" role="status" hidden><?php esc_html_e( 'Đăng nhập bằng Google, Facebook, Discord: sắp có.', 'woodmart-child' ); ?></p>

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
