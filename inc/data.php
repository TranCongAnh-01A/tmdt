<?php
/**
 * Lấy dữ liệu từ WordPress (Provider, Game) cho các template.
 *
 * Template chỉ gọi các hàm ở đây, không tự truy vấn.
 *
 * @package woodmart-child
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'tmdt_get_games' ) ) {
	/**
	 * Danh sách game (phân loại "Game" trong admin).
	 *
	 * @return array slug => [ name, short, providers ]
	 */
	function tmdt_get_games() {
		static $games = null;

		if ( null !== $games ) {
			return $games;
		}

		$games = array();
		$terms = get_terms(
			array(
				'taxonomy'   => 'tmdt_game',
				'hide_empty' => false,
				'orderby'    => 'term_id',
			)
		);

		if ( is_wp_error( $terms ) ) {
			return $games;
		}

		foreach ( $terms as $term ) {
			$games[ $term->slug ] = array(
				'name'      => $term->name,
				// Tên viết tắt: nhập ở ô "Mô tả" của game; để trống thì lấy đường dẫn tĩnh viết hoa.
				'short'     => '' !== trim( $term->description ) ? trim( $term->description ) : strtoupper( $term->slug ),
				'providers' => (int) $term->count,
			);
		}

		return $games;
	}
}

if ( ! function_exists( 'tmdt_format_provider' ) ) {
	/**
	 * Đổi một bài viết Provider thành mảng dữ liệu cho template.
	 *
	 * @param WP_Post $post Bài viết loại tmdt_provider.
	 * @return array
	 */
	function tmdt_format_provider( $post ) {
		$id       = $post->ID;
		$services = wp_get_object_terms( $id, 'tmdt_service', array( 'fields' => 'slugs' ) );
		$games    = wp_get_object_terms( $id, 'tmdt_game' );
		$game     = ( ! is_wp_error( $games ) && $games ) ? $games[0] : null;
		$all      = tmdt_get_games();
		$styles   = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $id, '_tmdt_styles', true ) ) ) );

		return array(
			'id'         => $id,
			'type'       => ( ! is_wp_error( $services ) && $services ) ? $services[0] : 'partner',
			'name'       => get_the_title( $post ),
			'url'        => get_permalink( $post ),
			'bio'        => $post->post_excerpt,
			'thumb_id'   => (int) get_post_thumbnail_id( $id ),
			'game'       => $game ? $game->slug : '',
			'game_name'  => $game ? $game->name : '',
			'game_names' => ( ! is_wp_error( $games ) && $games ) ? wp_list_pluck( $games, 'name' ) : array(),
			// Mọi game Provider nhận: [ [ slug, name, short ] ]. Một Provider có thể nhận nhiều game.
			'games'      => ( ! is_wp_error( $games ) && $games ) ? array_map(
				function ( $t ) use ( $all ) {
					return array(
						'slug'  => $t->slug,
						'name'  => $t->name,
						'short' => isset( $all[ $t->slug ] ) ? $all[ $t->slug ]['short'] : strtoupper( $t->slug ),
					);
				},
				$games
			) : array(),
			'game_short' => ( $game && isset( $all[ $game->slug ] ) ) ? $all[ $game->slug ]['short'] : '',
			'rank'       => (string) get_post_meta( $id, '_tmdt_rank', true ),
			'role'       => (string) get_post_meta( $id, '_tmdt_role', true ),
			'price'      => (int) get_post_meta( $id, '_tmdt_price', true ),
			'rating'     => (float) get_post_meta( $id, '_tmdt_rating', true ),
			'reviews'    => (int) get_post_meta( $id, '_tmdt_reviews', true ),
			'online'     => (bool) get_post_meta( $id, '_tmdt_online', true ),
			'verified'   => (bool) get_post_meta( $id, '_tmdt_verified', true ),
			'styles'     => array_values( $styles ),
			'works'      => (int) get_post_meta( $id, '_tmdt_works', true ),
		);
	}
}

if ( ! function_exists( 'tmdt_get_providers' ) ) {
	/**
	 * Lấy danh sách Provider.
	 *
	 * @param string $type Dịch vụ: partner | coach | editor.
	 * @param array  $args limit (số lượng, -1 là tất cả), game (slug), search (từ khóa), online (true: chỉ người đang online),
	 *                     sort (price_asc | price_desc | rating | reviews; trống = thứ tự trong admin), style (phong cách dựng của Editor).
	 * @return array
	 */
	function tmdt_get_providers( $type, $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'limit'  => -1,
				'game'   => '',
				'search' => '',
				'online' => false,
				'sort'   => '',
				'style'  => '',
			)
		);

		$limit = (int) $args['limit'];

		// Sắp xếp và lọc phong cách làm bằng PHP (dữ liệu ít), nên lấy đủ rồi mới cắt theo limit.
		$post_process = '' !== $args['sort'] || '' !== $args['style'];

		$query = array(
			'post_type'      => 'tmdt_provider',
			'post_status'    => 'publish',
			'posts_per_page' => $post_process ? -1 : $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'no_found_rows'  => true,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'tmdt_service',
					'field'    => 'slug',
					'terms'    => $type,
				),
			),
		);

		if ( '' !== $args['game'] ) {
			$query['tax_query'][] = array(
				'taxonomy' => 'tmdt_game',
				'field'    => 'slug',
				'terms'    => $args['game'],
			);
		}

		if ( '' !== $args['search'] ) {
			$query['s'] = $args['search'];
		}

		if ( $args['online'] ) {
			$query['meta_key']   = '_tmdt_online'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$query['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		}

		$list = array_map( 'tmdt_format_provider', get_posts( $query ) );

		if ( '' !== $args['style'] ) {
			$style = mb_strtolower( $args['style'] );
			$list  = array_values(
				array_filter(
					$list,
					function ( $p ) use ( $style ) {
						return in_array( $style, array_map( 'mb_strtolower', $p['styles'] ), true );
					}
				)
			);
		}

		$sorters = array(
			'price_asc'  => function ( $a, $b ) {
				return $a['price'] <=> $b['price'];
			},
			'price_desc' => function ( $a, $b ) {
				return $b['price'] <=> $a['price'];
			},
			'rating'     => function ( $a, $b ) {
				return array( $b['rating'], $b['reviews'] ) <=> array( $a['rating'], $a['reviews'] );
			},
			'reviews'    => function ( $a, $b ) {
				return $b['reviews'] <=> $a['reviews'];
			},
		);

		if ( isset( $sorters[ $args['sort'] ] ) ) {
			usort( $list, $sorters[ $args['sort'] ] );
		}

		if ( $post_process && $limit > 0 ) {
			$list = array_slice( $list, 0, $limit );
		}

		return $list;
	}
}

if ( ! function_exists( 'tmdt_get_provider' ) ) {
	/**
	 * Lấy một Provider theo đường dẫn tĩnh (slug).
	 *
	 * @param string $slug Slug của Provider.
	 * @return array|null
	 */
	function tmdt_get_provider( $slug ) {
		if ( '' === $slug ) {
			return null;
		}

		$post = get_page_by_path( $slug, OBJECT, 'tmdt_provider' );

		return ( $post && 'publish' === $post->post_status ) ? tmdt_format_provider( $post ) : null;
	}
}

if ( ! function_exists( 'tmdt_editor_styles' ) ) {
	/**
	 * Tất cả phong cách dựng đang có ở các Editor (dùng làm bộ lọc trang Dịch vụ Editor).
	 *
	 * @return array
	 */
	function tmdt_editor_styles() {
		$styles = array();

		foreach ( tmdt_get_providers( 'editor' ) as $editor ) {
			foreach ( $editor['styles'] as $style ) {
				$styles[ mb_strtolower( $style ) ] = $style;
			}
		}

		return array_values( $styles );
	}
}

if ( ! function_exists( 'tmdt_wallet_balance' ) ) {
	/**
	 * Số dư kim cương hiển thị trên header. Ví chưa có chức năng thật nên đây là số minh họa.
	 *
	 * @return int
	 */
	function tmdt_wallet_balance() {
		return 1910;
	}
}

if ( ! function_exists( 'tmdt_editor_connect_fee' ) ) {
	/**
	 * Mức kim cương kết nối Editor (spec mục 4.4: cố định, do nền tảng quy định).
	 * Sửa trong Giao diện → Tùy biến → GGStudio.
	 *
	 * @return int
	 */
	function tmdt_editor_connect_fee() {
		return max( 0, (int) get_theme_mod( 'tmdt_connect_fee', 300 ) );
	}
}
