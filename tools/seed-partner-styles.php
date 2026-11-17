<?php
/**
 * Gán phong cách cho Partner mẫu (meta _tmdt_styles), theo thứ tự xoay vòng 8 tổ hợp. Partner đã có phong cách tự nhập (ngoài 8 tổ hợp này) được giữ nguyên.
 * Chạy: C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe tools/seed-partner-styles.php
 */
define( 'WP_USE_THEMES', false );
require dirname( __DIR__, 4 ) . '/wp-load.php';

$sets = array(
	'Vui vẻ',
	'Kéo rank',
	'Tâm sự',
	'Chỉ chơi',
	'Vui vẻ, Tâm sự',
	'Kéo rank, Chỉ chơi',
	'Vui vẻ, Kéo rank',
	'Tâm sự, Chỉ chơi',
);

$n = 0;
foreach ( tmdt_get_providers( 'partner' ) as $p ) {
	if ( $p['styles'] && ! in_array( implode( ', ', $p['styles'] ), $sets, true ) ) {
		continue;
	}
	update_post_meta( $p['id'], '_tmdt_styles', $sets[ $n % count( $sets ) ] );
	++$n;
}
echo "Đã gán phong cách cho $n Partner.\n";
