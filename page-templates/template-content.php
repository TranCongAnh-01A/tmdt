<?php
/**
 * Template Name: GGStudio: Trang chữ
 *
 * Trang nội dung soạn trong trình soạn thảo (Hỗ trợ, Điều khoản, Chính sách...).
 * Nội dung in qua the_content(); mỗi tiêu đề H2 được gắn id để làm mục lục.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_content_toc' ) ) {
	/**
	 * Gắn id cho các thẻ <h2> chưa có id và trả về danh sách mục lục.
	 *
	 * @param string $html Nội dung đã qua the_content.
	 * @return array{0:string,1:array<int,array{id:string,text:string}>} HTML đã gắn id và danh sách mục.
	 */
	function tmdt_content_toc( $html ) {
		$items = array();
		$used  = array();
		$html  = preg_replace_callback(
			'/<h2(\s[^>]*)?>(.*?)<\/h2>/is',
			static function ( $m ) use ( &$items, &$used ) {
				$attrs = isset( $m[1] ) ? $m[1] : '';
				$text  = trim( wp_strip_all_tags( $m[2] ) );
				if ( '' === $text ) {
					return $m[0];
				}
				if ( preg_match( '/\sid=["\']([^"\']+)["\']/i', $attrs, $found ) ) {
					$id = $found[1];
				} else {
					$base = sanitize_title( $text );
					$base = '' !== $base ? $base : 'muc';
					$id   = $base;
					$n    = 2;
					while ( isset( $used[ $id ] ) ) {
						$id = $base . '-' . $n++;
					}
					$attrs .= ' id="' . esc_attr( $id ) . '"';
				}
				$used[ $id ] = true;
				$items[]     = array(
					'id'   => $id,
					'text' => $text,
				);
				return '<h2' . $attrs . '>' . $m[2] . '</h2>';
			},
			$html
		);
		return array( $html, $items );
	}
}

get_header( 'tmdt' );
?>
<div class="tmdt-wrap tmdt-doc">
	<?php
	while ( have_posts() ) :
		the_post();

		ob_start();
		the_content();
		list( $tmdt_body, $tmdt_toc ) = tmdt_content_toc( ob_get_clean() );
		$tmdt_has_toc                 = count( $tmdt_toc ) > 1;
		?>
		<div class="tmdt-doc__grid<?php echo $tmdt_has_toc ? '' : ' tmdt-doc__grid--single'; ?>">
			<?php if ( $tmdt_has_toc ) : ?>
				<aside class="tmdt-doc__aside">
					<details class="tmdt-toc" open data-toc>
						<summary class="tmdt-toc__title"><?php esc_html_e( 'Mục lục', 'woodmart-child' ); ?></summary>
						<nav aria-label="<?php esc_attr_e( 'Mục lục trang', 'woodmart-child' ); ?>">
							<ol class="tmdt-toc__list">
								<?php foreach ( $tmdt_toc as $tmdt_item ) : ?>
									<li><a class="tmdt-toc__link" href="#<?php echo esc_attr( $tmdt_item['id'] ); ?>"><?php echo esc_html( $tmdt_item['text'] ); ?></a></li>
								<?php endforeach; ?>
							</ol>
						</nav>
					</details>
				</aside>
			<?php endif; ?>

			<article <?php post_class( 'tmdt-panel tmdt-prose tmdt-doc__body' ); ?>>
				<h1><?php the_title(); ?></h1>
				<?php echo $tmdt_body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã qua the_content(), chỉ thêm id đã escape. ?>
			</article>
		</div>
	<?php endwhile; ?>
</div>
<?php
get_footer( 'tmdt' );
