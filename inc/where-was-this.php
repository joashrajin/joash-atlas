<?php
/**
 * "Where was this?": the photo game on the 404 page. One photo and four places to choose from.
 *
 * Built from the photo index (inc/photo-index.php).
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Places used by the game: post slug => label and group. Answers come from the same group.
 *
 * @return array<string,array{0:string,1:string}>
 */
function joash_atlas_where_places() {
	return (array) apply_filters(
		'joash_atlas_where_places',
		array(
			'tala-collection-game-reserve-september-2019' => array( 'Tala', 'kzn' ),
			'hluhluwe-game-reserve-march-2021'            => array( 'Hluhluwe', 'kzn' ),
			'gwahumbe-game-reserve-december-2020'         => array( 'Gwahumbe', 'kzn' ),
			'krantzkloof-nature-reserve-september-2021'   => array( 'Krantzkloof', 'kzn' ),
			'tsitsikamma-garden-route'                    => array( 'Tsitsikamma', 'away' ),
			'plettenberg-bay-the-garden-route-experience' => array( 'Plettenberg Bay', 'away' ),
			'east-london-garden-route-experience'         => array( 'East London', 'away' ),
			'namibia-roadtrip-2025'                       => array( 'Namibia', 'away' ),
			'kgalagadi-transfrontier-park-december-2025'  => array( 'Kgalagadi', 'away' ),
			'durban-helicopter-tour-march-2020'           => array( 'Durban, from the air', 'away' ),
		)
	);
}

/**
 * Alt text with the place taken out: "Zebra drinking at a waterhole at Tala Game Reserve"
 * gives "Zebra drinking at a waterhole". Returns '' when the alt still gives the place away.
 *
 * @param string $alt Alt text.
 * @return string
 */
function joash_atlas_where_question( $alt ) {
	$tokens = (array) apply_filters(
		'joash_atlas_where_tokens',
		array( 'Kgalagadi Transfrontier Park', 'Kgalagadi', 'Kalahari', 'Twee Rivieren', 'Nossob', 'Mata-Mata', 'Tala Collection', 'Tala', 'Hluhluwe', 'Gwahumbe', 'Krantzkloof', 'Tsitsikamma', 'Storms River', 'Plettenberg Bay', 'Plettenberg', 'Plett', 'East London', 'Nahoon', 'Namibia', 'Namib', 'Sossusvlei', 'Swakopmund', 'Walvis Bay', 'Windhoek', 'Durban', 'Umhlanga', 'uShaka', 'Moses Mabhida', 'Kings Park', 'Virginia Airport', 'Piesang', 'Garden Route', 'Robberg', 'Knysna', 'The Heads', 'Big Tree', 'Suspension Bridge', 'KwaZulu-Natal', 'KZN' )
	);
	$list   = implode(
		'|',
		array_map(
			function ( $t ) {
				return preg_quote( (string) $t, '/' );
			},
			$tokens
		)
	);
	// "at Tala Game Reserve", "in Plettenberg Bay", "on the Tsitsikamma coast". A place followed by
	// another proper noun ("of Durban Harbour") is left in, so the photo is rejected below.
	$strip = '/,?\s*\b(?:at|in|near|on|over|around)\s+(?:the\s+)?(?:' . $list . ')(?:\s+(?:Collection\s+)?(?:Game|Nature)\s+Reserve|\s+River\s+Mouth|\s+Valley|\s+National\s+Park|\s+coast(?:line)?|\s+area)?\b(?!\s+(?-i:[A-Z]))/i';
	$q     = $alt;
	do {
		$before = $q;
		$q      = (string) preg_replace( $strip, '', $q );
	} while ( $q !== $before );
	$q = (string) preg_replace( '/^[\s,.\-–]+|[\s,.\-–]+$/u', '', $q );
	if ( preg_match( '/\b(?:' . $list . ')\b/i', $q ) || preg_match( '/\b(?:signs?|signage|boards?|maps?|entrance|welcome|helicopter|cockpit|airport|museum|lodge|rest camp|guest ?house|hotel)\b/i', $q ) ) {
		return '';
	}
	return str_word_count( $q ) >= 3 ? $q : '';
}

/**
 * The places of the game whose posts visitors can open, in the order of joash_atlas_where_places().
 *
 * @return array{0:int[],1:array[]} Post IDs, and places [{n: label, u: URL, g: group}].
 */
function joash_atlas_where_posts() {
	$ids    = array();
	$places = array();
	$list   = joash_atlas_where_places();
	if ( ! $list ) {
		return array( $ids, $places );
	}
	$posts = get_posts(
		array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'has_password'  => false,
			'post_name__in' => array_map( 'strval', array_keys( $list ) ),
			'numberposts'   => count( $list ),
		)
	);
	$open  = joash_atlas_public_posts( wp_list_pluck( $posts, 'ID' ) );
	$found = array();
	foreach ( $posts as $post ) {
		if ( in_array( (int) $post->ID, $open, true ) ) {
			$found[ $post->post_name ] = $post;
		}
	}
	foreach ( $list as $slug => $place ) {
		if ( isset( $found[ $slug ] ) ) {
			$ids[]    = (int) $found[ $slug ]->ID;
			$places[] = array(
				'n' => (string) $place[0],
				'u' => (string) get_permalink( $found[ $slug ] ),
				'g' => (string) $place[1],
			);
		}
	}
	return array( $ids, $places );
}

/**
 * Game data: places (see joash_atlas_where_posts()), the IDs of their posts, and items
 * [{s, w, h, q, p, x|a}] (image URL and size, alt without the place, place index, and the original alt:
 * q + x when it starts with q, which is nearly always, otherwise a, the whole of it).
 * Up to six photos per place, shuffled when built. Kept for a day, or until one of the posts is no
 * longer public.
 *
 * @return array{places:array,posts:int[],items:array}
 */
function joash_atlas_where_pool() {
	$pool = get_transient( 'joash_atlas_where' );
	if ( is_array( $pool ) && isset( $pool['version'], $pool['posts'] ) && joash_atlas_version() === $pool['version']
		&& count( joash_atlas_public_posts( $pool['posts'] ) ) === count( $pool['posts'] ) ) {
		return $pool;
	}
	list( $ids, $places ) = joash_atlas_where_posts();

	$pool = array(
		'version' => joash_atlas_version(),
		'posts'   => $ids,
		'places'  => $places,
		'items'   => array(),
	);
	if ( count( $places ) < 4 ) {
		return $pool;
	}
	$pool['items'] = joash_atlas_where_items( array_flip( $ids ) );
	if ( ! joash_atlas_photo_index_pending() ) {
		set_transient( 'joash_atlas_where', $pool, DAY_IN_SECONDS );
	}
	return $pool;
}

/**
 * Choose the photos of the game.
 *
 * @param array<int,int> $places Post ID => place index.
 * @return array[]
 */
function joash_atlas_where_items( $places ) {
	$candidates = array();
	foreach ( joash_atlas_photo_index() as $photo ) {
		$question = isset( $places[ $photo['post_id'] ] ) ? joash_atlas_where_question( $photo['alt'] ) : '';
		if ( '' !== $question ) {
			$candidates[ $places[ $photo['post_id'] ] ][] = array( $photo, $question );
		}
	}
	$items = array();
	foreach ( $candidates as $place => $pairs ) {
		if ( count( $pairs ) < 2 ) {
			continue;
		}
		shuffle( $pairs );
		$pairs = array_slice( $pairs, 0, 6 );
		joash_atlas_photos_prime( array_column( $pairs, 0 ) );
		foreach ( $pairs as $pair ) {
			$items[] = joash_atlas_where_item( $pair[0], $pair[1], $place );
		}
	}
	shuffle( $items );
	return $items;
}

/**
 * One photo of the game.
 *
 * @param array  $photo    Photo from the index.
 * @param string $question Its alt text without the place.
 * @param int    $place    Place index.
 * @return array
 */
function joash_atlas_where_item( $photo, $question, $place ) {
	list( $src, $width, $height ) = joash_atlas_photo_src( $photo, 'medium_large' );

	$item = array(
		's' => $src,
		'w' => $width,
		'h' => $height,
		'q' => $question,
		'p' => $place,
	);
	if ( 0 === strpos( $photo['alt'], $question ) ) {
		$item['x'] = (string) substr( $photo['alt'], strlen( $question ) );
	} else {
		$item['a'] = $photo['alt'];
	}
	return $item;
}

/**
 * Four place options for an item: the answer and three others, same group first.
 *
 * @param array $pool Game data.
 * @param int   $p    Answer place index.
 * @return int[] Place indexes in alphabetical order.
 */
function joash_atlas_where_options( $pool, $p ) {
	$same  = array();
	$other = array();
	foreach ( $pool['places'] as $i => $place ) {
		if ( $i !== $p ) {
			if ( $place['g'] === $pool['places'][ $p ]['g'] ) {
				$same[] = $i;
			} else {
				$other[] = $i;
			}
		}
	}
	$pick = array_merge( array( $p ), array_slice( array_merge( $same, $other ), 0, 3 ) );
	usort(
		$pick,
		function ( $a, $b ) use ( $pool ) {
			return strcmp( $pool['places'][ $a ]['n'], $pool['places'][ $b ]['n'] );
		}
	);
	return $pick;
}

/**
 * "Where was this?": one photo and four places. Without JS the places are links to the posts.
 * With JS the game deals its own first photo, so the server's photo sits in <noscript> and is
 * never downloaded twice.
 *
 * @param string $id ID for the heading.
 * @return string
 */
function joash_atlas_where_markup( $id = 'where-title' ) {
	$pool = joash_atlas_where_pool();
	if ( ! $pool['items'] ) {
		return '';
	}
	$first = $pool['items'][0];
	$img   = '<img src="' . esc_url( $first['s'] ) . '" alt="' . esc_attr( $first['q'] ) . '"' . ( $first['w'] ? ' width="' . (int) $first['w'] . '" height="' . (int) $first['h'] . '"' : '' ) . ' decoding="async">';
	$out   = '<h2 id="' . esc_attr( $id ) . '" class="where__title">' . esc_html__( 'Where was this?', 'joash-atlas' ) . '</h2>';
	$out  .= '<figure class="where__frame"><noscript>' . $img . '</noscript></figure>';
	$out  .= '<ul class="where__options">';
	foreach ( joash_atlas_where_options( $pool, $first['p'] ) as $i ) {
		$out .= '<li><a class="where__opt" href="' . esc_url( $pool['places'][ $i ]['u'] ) . '">' . esc_html( $pool['places'][ $i ]['n'] ) . '</a></li>';
	}
	$out .= '</ul>';
	$out .= '<p class="where__result" id="' . esc_attr( $id ) . '-result" role="status"></p>';
	$out .= '<div class="where__after" hidden><a class="where__read" href="#">' . esc_html__( 'Read the post', 'joash-atlas' ) . '</a> <button type="button" class="where__next wp-element-button" aria-describedby="' . esc_attr( $id ) . '-result">' . esc_html__( 'Another photo', 'joash-atlas' ) . '</button> <span class="where__tally" aria-hidden="true"></span></div>';
	$data = array(
		'places' => $pool['places'],
		'items'  => $pool['items'],
		/* translators: 1: the right place, 2: the place the visitor chose. */
		'not'    => __( '%1$s, not %2$s.', 'joash-atlas' ),
	);
	$out .= '<script type="application/json" class="where__data">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	return $out;
}

/**
 * Render the game in place of its pattern's group ("joash-atlas-where").
 *
 * @param string $html  Block output.
 * @param array  $block Parsed block.
 * @return string
 */
function joash_atlas_where_group( $html, $block ) {
	static $count = 0;
	if ( ! joash_atlas_block_has_class( $block, 'joash-atlas-where' ) ) {
		return $html;
	}
	++$count;
	$id    = 'where-title' . ( $count > 1 ? '-' . $count : '' );
	$inner = joash_atlas_where_markup( $id );
	if ( '' === $inner ) {
		return '';
	}
	joash_atlas_photos_enqueue( 'where-was-this', true );
	return joash_atlas_photos_fill( $html, $inner, array( 'aria-labelledby' => $id ) );
}
add_filter( 'render_block_core/group', 'joash_atlas_where_group', 10, 2 );
