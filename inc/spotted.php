<?php
/**
 * Spotted: browse the animals in the blog's photos, on the Spotted page and as a strip on the home page.
 *
 * Built from the photo index (inc/photo-index.php). A "Spotted cover" checkbox on each photo in the
 * Media Library chooses the photos of the home strip.
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

/**
 * The animals Spotted looks for in alt text. slug => label, pattern (matched between word
 * boundaries, case-insensitive) and an optional "not" pattern that is removed from the alt
 * before matching (so "elephant bird" is not an elephant).
 *
 * @return array<string,array{label:string,match:string,not?:string}>
 */
function joash_atlas_animals() {
	$animals = array(
		'rhino'      => array(
			'label' => __( 'Rhino', 'joash-atlas' ),
			'match' => 'rhinos?|rhinoceros(?:es)?',
		),
		'giraffe'    => array(
			'label' => __( 'Giraffe', 'joash-atlas' ),
			'match' => 'giraffes?',
		),
		'zebra'      => array(
			'label' => __( 'Zebra', 'joash-atlas' ),
			'match' => 'zebras?',
		),
		'elephant'   => array(
			'label' => __( 'Elephant', 'joash-atlas' ),
			'match' => 'elephants?',
			'not'   => 'elephant ?birds?',
		),
		'buffalo'    => array(
			'label' => __( 'Buffalo', 'joash-atlas' ),
			'match' => 'buffalo(?:e?s)?',
		),
		'impala'     => array(
			'label' => __( 'Impala', 'joash-atlas' ),
			'match' => 'impalas?',
		),
		'ostrich'    => array(
			'label' => __( 'Ostrich', 'joash-atlas' ),
			'match' => 'ostrich(?:es)?',
		),
		'wildebeest' => array(
			'label' => __( 'Wildebeest', 'joash-atlas' ),
			'match' => 'wildebeests?|gnus?',
		),
		'hippo'      => array(
			'label' => __( 'Hippo', 'joash-atlas' ),
			'match' => 'hippos?|hippopotamus(?:es)?',
		),
		'kudu'       => array(
			'label' => __( 'Kudu', 'joash-atlas' ),
			'match' => 'kudus?',
		),
		'nyala'      => array(
			'label' => __( 'Nyala', 'joash-atlas' ),
			'match' => 'nyalas?',
		),
		'warthog'    => array(
			'label' => __( 'Warthog', 'joash-atlas' ),
			'match' => 'warthogs?',
		),
		// Springbok and gemsbok get their own buttons and stay under Antelope too.
		'springbok'  => array(
			'label' => __( 'Springbok', 'joash-atlas' ),
			'match' => 'springboks?',
		),
		'gemsbok'    => array(
			'label' => __( 'Gemsbok', 'joash-atlas' ),
			'match' => 'gemsboks?|oryx(?:es)?',
		),
		'antelope'   => array(
			'label' => __( 'Antelope', 'joash-atlas' ),
			'match' => 'antelopes?|springboks?|gemsboks?|oryx(?:es)?|duikers?|bushbucks?|blesboks?|waterbucks?|elands?|hartebeests?|steenboks?|klipspringers?|reedbucks?|tsessebes?',
		),
		'monkeys'    => array(
			'label' => __( 'Monkeys', 'joash-atlas' ),
			'match' => 'baboons?|monkeys?|vervets?',
		),
		'lion'       => array(
			'label' => __( 'Lion', 'joash-atlas' ),
			'match' => 'lions?|lioness(?:es)?',
			'not'   => 'sea ?lions?|lion\'s head',
		),
		'leopard'    => array(
			'label' => __( 'Leopard', 'joash-atlas' ),
			'match' => 'leopards?',
			'not'   => 'leopard tortoises?',
		),
		'cheetah'    => array(
			'label' => __( 'Cheetah', 'joash-atlas' ),
			'match' => 'cheetahs?',
		),
		'hyena'      => array(
			'label' => __( 'Hyena', 'joash-atlas' ),
			'match' => 'hyenas?|hyaenas?',
		),
		'jackal'     => array(
			'label' => __( 'Jackal', 'joash-atlas' ),
			'match' => 'jackals?',
		),
		'meerkat'    => array(
			'label' => __( 'Meerkat', 'joash-atlas' ),
			'match' => 'meerkats?|suricates?',
		),
		'squirrel'   => array(
			'label' => __( 'Ground squirrel', 'joash-atlas' ),
			'match' => '(?:ground )?squirrels?',
		),
		'fox'        => array(
			'label' => __( 'Fox', 'joash-atlas' ),
			'match' => 'foxes|fox',
		),
		'badger'     => array(
			'label' => __( 'Honey badger', 'joash-atlas' ),
			'match' => '(?:honey )?badgers?',
		),
		'reptiles'   => array(
			'label' => __( 'Reptiles', 'joash-atlas' ),
			'match' => 'tortoises?|turtles?|lizards?|agamas?|geckos?|chameleons?|snakes?|cobras?|adders?|pythons?|mambas?',
		),
		'croc'       => array(
			'label' => __( 'Crocodile', 'joash-atlas' ),
			'match' => 'crocodiles?|crocs?',
		),
		'birds'      => array(
			'label' => __( 'Birds', 'joash-atlas' ),
			'match' => 'birds?|secretarybirds?|vultures?|rollers?|eagles?|owls?|oxpeckers?|flamingos?|herons?|egrets?|storks?|ibis(?:es)?|spoonbills?|pelicans?|gannets?|ducks?|geese|guineafowls?|hornbills?|kingfishers?|hoopoes?|weavers?|seagulls?|gulls?|penguins?|dodos?|emus?|swamphens?|woodpeckers?|raptors?|bateleurs?|goshawks?|hawks?|falcons?|kestrels?|buzzards?|kites?|harriers?|lapwings?|plovers?|bustards?|korhaans?|sandgrouse|francolins?|starlings?|shrikes?|bee-eaters?|sparrows?|doves?|pigeons?',
			'not'   => 'bird (?:nests?|eggs?)|(?:sociable )?weaver nests?|eggs and nests of [\w ]+|extinct birds|birds (?:section|gallery)',
		),
	);
	return (array) apply_filters( 'joash_atlas_animals', $animals );
}

/**
 * Animals in one photo, from its alt text. A photo of a sign, map or board finds nothing
 * (unless the alt also calls it a display or diorama, as in the museum). The override map
 * wins: attachment ID => slugs, where an empty array leaves the photo out.
 *
 * @param string $alt Alt text.
 * @param int    $id  Attachment ID.
 * @return string[]
 */
function joash_atlas_photo_animals( $alt, $id ) {
	static $overrides = null;
	if ( null === $overrides ) {
		$overrides = (array) apply_filters( 'joash_atlas_spotted_overrides', array() );
	}
	if ( isset( $overrides[ $id ] ) ) {
		return array_values( array_map( 'sanitize_key', (array) $overrides[ $id ] ) );
	}
	if ( preg_match( '/\b(?:signs?|signage|signposts?|maps?|posters?|boards?|illustrations?)\b/i', $alt ) && ! preg_match( '/\b(?:display|diorama|exhibit)s?\b/i', $alt ) ) {
		return array();
	}
	$found = array();
	foreach ( joash_atlas_animals() as $slug => $animal ) {
		$text = empty( $animal['not'] ) ? $alt : (string) preg_replace( '/\b(?:' . $animal['not'] . ')\b/i', ' ', $alt );
		if ( preg_match( '/\b(?:' . $animal['match'] . ')\b/i', $text ) ) {
			$found[] = (string) $slug;
		}
	}
	return $found;
}

/**
 * Slugs of the posts whose photos are museum displays rather than wild animals.
 *
 * @return string[]
 */
function joash_atlas_museum_posts() {
	return (array) apply_filters( 'joash_atlas_museum_posts', array( 'visiting-the-durban-natural-science-museum' ) );
}

/**
 * Address of the Spotted page, or '' when there is no published page with the slug "spotted".
 *
 * @return string
 */
function joash_atlas_spotted_url() {
	return joash_atlas_page_url( 'spotted' );
}

/**
 * The photos that show at least one animal, and per-animal counts in each mode.
 *
 * @return array{photos:array,counts:array<string,array{wild:int,museum:int}>,all:array{wild:int,museum:int}}
 */
function joash_atlas_spotted_data() {
	static $data = null;
	if ( null !== $data ) {
		return $data;
	}
	$none = array(
		'wild'   => 0,
		'museum' => 0,
	);
	$data = array(
		'photos' => array(),
		'counts' => array(),
		'all'    => $none,
	);

	$known = array_keys( joash_atlas_animals() );
	foreach ( joash_atlas_photo_index() as $item ) {
		$item['animals'] = array_values( array_intersect( $item['animals'], $known ) );
		if ( ! $item['animals'] ) {
			continue;
		}
		$mode = joash_atlas_spotted_mode_of( $item );
		++$data['all'][ $mode ];
		foreach ( $item['animals'] as $slug ) {
			$data['counts'] += array( $slug => $none );
			++$data['counts'][ $slug ][ $mode ];
		}
		$data['photos'][] = $item;
	}
	$data['counts'] = joash_atlas_spotted_sort_counts( $data['counts'] );
	return $data;
}

/**
 * Animals with two or more photos in at least one mode: most wild photos first, then most museum photos.
 *
 * @param array<string,array{wild:int,museum:int}> $counts Counts by animal.
 * @return array<string,array{wild:int,museum:int}>
 */
function joash_atlas_spotted_sort_counts( $counts ) {
	$counts = array_filter(
		$counts,
		function ( $c ) {
			return max( $c['wild'], $c['museum'] ) >= 2;
		}
	);
	uksort(
		$counts,
		function ( $a, $b ) use ( $counts ) {
			return array( $counts[ $b ]['wild'], $counts[ $b ]['museum'], $a ) <=> array( $counts[ $a ]['wild'], $counts[ $a ]['museum'], $b );
		}
	);
	return $counts;
}

/**
 * Whether a photo shows wild animals or a museum display.
 *
 * @param array $item Photo from the index.
 * @return string 'wild' or 'museum'.
 */
function joash_atlas_spotted_mode_of( $item ) {
	return $item['wild'] ? 'wild' : 'museum';
}

/**
 * "27 photos", for counts.
 *
 * @param int $n Number of photos.
 * @return string
 */
function joash_atlas_photo_count( $n ) {
	/* translators: %d: number of photos. */
	return sprintf( _n( '%d photo', '%d photos', $n, 'joash-atlas' ), $n );
}

/*
 * ---------------------------------------------------------------------------
 * The Spotted page
 * ---------------------------------------------------------------------------
 */

/**
 * The page's own address, which every filter link is built from, so no other query arguments are
 * carried into them.
 *
 * @return string
 */
function joash_atlas_spotted_base() {
	$base = is_singular() ? (string) get_permalink( get_queried_object_id() ) : joash_atlas_spotted_url();
	return $base ? $base : home_url( '/' );
}

/**
 * Link for a Spotted filter: ?spotted=rhino&mode=museum (defaults left out).
 *
 * @param string $base   Page URL.
 * @param string $animal Animal slug or 'all'.
 * @param string $mode   'wild' or 'museum'.
 * @return string
 */
function joash_atlas_spotted_link( $base, $animal, $mode ) {
	return add_query_arg(
		array(
			'spotted' => 'all' === $animal ? false : $animal,
			'mode'    => 'museum' === $mode ? 'museum' : false,
		),
		$base
	);
}

/**
 * The filter asked for in the address, or the nearest one that has photos.
 *
 * @param array $data Spotted data.
 * @return array{0:string,1:string} Animal slug or 'all', and 'wild' or 'museum'.
 */
function joash_atlas_spotted_filter( $data ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only filter in the URL.
	$animal = isset( $_GET['spotted'] ) && is_string( $_GET['spotted'] ) ? sanitize_key( wp_unslash( $_GET['spotted'] ) ) : 'all';
	$mode   = isset( $_GET['mode'] ) && 'museum' === $_GET['mode'] ? 'museum' : 'wild';
	// phpcs:enable
	if ( ! $data['all'][ $mode ] ) {
		$mode = 'museum' === $mode ? 'wild' : 'museum';
	}
	if ( ! isset( $data['counts'][ $animal ] ) || $data['counts'][ $animal ][ $mode ] < 2 ) {
		$animal = 'all';
	}
	return array( $animal, $mode );
}

/**
 * Spotted, full version: filter links, a Wild / Museum switch, a status line and the grid.
 * All photos are rendered; the ones that do not match the filter carry the hidden attribute
 * (and load lazily, so they cost nothing until shown). Without JS the links reload the page.
 *
 * @return string
 */
function joash_atlas_spotted_markup() {
	$data = joash_atlas_spotted_data();
	if ( ! $data['photos'] ) {
		return '';
	}
	list( $animal, $mode ) = joash_atlas_spotted_filter( $data );

	$count = 'all' === $animal ? $data['all'][ $mode ] : $data['counts'][ $animal ][ $mode ];
	return '<div class="spotted__bar">' . joash_atlas_spotted_chips( $data, $animal, $mode ) . joash_atlas_spotted_switch( $data, $animal, $mode ) . '</div>'
		. '<p class="spotted__status" role="status">' . esc_html( joash_atlas_photo_count( $count ) ) . '</p>'
		. joash_atlas_spotted_grid( $data['photos'], $animal, $mode );
}

/**
 * The animal buttons: All, the lead animal, then the others by number of photos.
 *
 * @param array  $data   Spotted data.
 * @param string $animal Current animal or 'all'.
 * @param string $mode   Current mode.
 * @return string
 */
function joash_atlas_spotted_chips( $data, $animal, $mode ) {
	$animals = joash_atlas_animals();
	$base    = joash_atlas_spotted_base();
	$lead    = joash_atlas_spotted_lead();
	$order   = $data['counts'];
	if ( isset( $order[ $lead ] ) ) {
		$order = array( $lead => $order[ $lead ] ) + $order;
	}

	$chips = '';
	foreach ( array( 'all' => $data['all'] ) + $order as $slug => $count ) {
		$chips .= sprintf(
			'<li%1$s><a class="spotted__chip" href="%2$s" data-slug="%3$s" data-wild="%4$d" data-museum="%5$d"%6$s>%7$s <span class="spotted__n" aria-hidden="true">%8$d</span><span class="spotted__sr">, %9$s</span></a></li>',
			( 'all' !== $slug && $count[ $mode ] < 2 ) ? ' hidden' : '',
			esc_url( joash_atlas_spotted_link( $base, $slug, $mode ) ),
			esc_attr( $slug ),
			(int) $count['wild'],
			(int) $count['museum'],
			$slug === $animal ? ' aria-current="true"' : '',
			esc_html( 'all' === $slug ? __( 'All', 'joash-atlas' ) : $animals[ $slug ]['label'] ),
			(int) $count[ $mode ],
			esc_html( joash_atlas_photo_count( (int) $count[ $mode ] ) )
		);
	}
	return '<nav class="spotted__animals" aria-label="' . esc_attr__( 'Animals', 'joash-atlas' ) . '"><ul class="spotted__chips">' . $chips . '</ul></nav>';
}

/**
 * The Wild / Museum switch. Printed only when both have photos.
 *
 * @param array  $data   Spotted data.
 * @param string $animal Current animal or 'all'.
 * @param string $mode   Current mode.
 * @return string
 */
function joash_atlas_spotted_switch( $data, $animal, $mode ) {
	if ( ! $data['all']['wild'] || ! $data['all']['museum'] ) {
		return '';
	}
	$labels = array(
		'wild'   => __( 'Wild', 'joash-atlas' ),
		'museum' => __( 'Museum', 'joash-atlas' ),
	);
	$items  = '';
	foreach ( $labels as $name => $label ) {
		$target = ( 'all' !== $animal && $data['counts'][ $animal ][ $name ] >= 2 ) ? $animal : 'all';
		$items .= sprintf(
			'<li><a href="%1$s" data-mode="%2$s"%3$s>%4$s</a></li>',
			esc_url( joash_atlas_spotted_link( joash_atlas_spotted_base(), $target, $name ) ),
			esc_attr( $name ),
			$name === $mode ? ' aria-current="true"' : '',
			esc_html( $label )
		);
	}
	return '<ul class="spotted__mode" aria-label="' . esc_attr__( 'Where', 'joash-atlas' ) . '">' . $items . '</ul>';
}

/**
 * The photos, under one heading per place (they come in post order). A place with no photo showing is
 * hidden as a whole.
 *
 * @param array[] $photos Photos with animals.
 * @param string  $animal Current animal or 'all'.
 * @param string  $mode   Current mode.
 * @return string
 */
function joash_atlas_spotted_grid( $photos, $animal, $mode ) {
	joash_atlas_photos_prime( $photos );
	$runs = array();
	$last = null;
	foreach ( $photos as $item ) {
		if ( $item['place'] !== $last ) {
			$last   = $item['place'];
			$runs[] = array(
				'tiles' => '',
				'shown' => false,
				'place' => $last,
			);
		}
		$run  = count( $runs ) - 1;
		$show = joash_atlas_spotted_mode_of( $item ) === $mode && ( 'all' === $animal || in_array( $animal, $item['animals'], true ) );

		$runs[ $run ]['tiles'] .= joash_atlas_spotted_tile( $item, $show );
		$runs[ $run ]['shown']  = $runs[ $run ]['shown'] || $show;
	}
	$out = '';
	foreach ( $runs as $run ) {
		$out .= sprintf(
			'<section class="spotted__run"%1$s><h2 class="spotted__place">%2$s</h2><ul class="spotted__tiles">%3$s</ul></section>',
			$run['shown'] ? '' : ' hidden',
			esc_html( $run['place'] ),
			$run['tiles']
		);
	}
	return '<div class="spotted__grid">' . $out . '</div>';
}

/**
 * One photo in the grid, linking to the same photo in its post.
 *
 * @param array $item Photo from the index.
 * @param bool  $show Whether it matches the filter.
 * @return string
 */
function joash_atlas_spotted_tile( $item, $show ) {
	return sprintf(
		'<li data-animals="%1$s" data-mode="%2$s"%3$s><a href="%4$s">%5$s</a></li>',
		esc_attr( implode( ' ', $item['animals'] ) ),
		esc_attr( joash_atlas_spotted_mode_of( $item ) ),
		$show ? '' : ' hidden',
		esc_url( $item['permalink'] . '#photo-' . $item['id'] ),
		joash_atlas_photo_img( $item, 'medium' )
	);
}

/*
 * ---------------------------------------------------------------------------
 * Covers: a "Spotted cover" checkbox on each photo in the Media Library
 * ---------------------------------------------------------------------------
 */

/**
 * Register the cover flag as attachment meta, so the REST API and the editor can read and set it.
 */
function joash_atlas_spotted_cover_meta() {
	register_post_meta(
		'attachment',
		'joash_atlas_spotted_cover',
		array(
			'type'              => 'boolean',
			'single'            => true,
			'default'           => false,
			'show_in_rest'      => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'joash_atlas_spotted_cover_meta' );

/**
 * The checkbox in the Media Library's attachment details (images only).
 *
 * @param array   $fields Attachment fields.
 * @param WP_Post $post   Attachment.
 * @return array
 */
function joash_atlas_spotted_cover_field( $fields, $post ) {
	if ( ! wp_attachment_is_image( $post ) ) {
		return $fields;
	}
	$name                                = 'attachments[' . (int) $post->ID . '][joash_atlas_spotted_cover]';
	$fields['joash_atlas_spotted_cover'] = array(
		'label' => __( 'Spotted cover', 'joash-atlas' ),
		'input' => 'html',
		'html'  => '<input type="hidden" name="' . esc_attr( $name ) . '" value="0"><label><input type="checkbox" name="' . esc_attr( $name ) . '" value="1"' . checked( (bool) get_post_meta( $post->ID, 'joash_atlas_spotted_cover', true ), true, false ) . '> ' . esc_html__( 'Show this photo for its animal on the home page', 'joash-atlas' ) . '</label>',
	);
	return $fields;
}
add_filter( 'attachment_fields_to_edit', 'joash_atlas_spotted_cover_field', 10, 2 );

/**
 * Save the checkbox.
 *
 * @param array $post       Attachment data.
 * @param array $attachment Submitted fields.
 * @return array
 */
function joash_atlas_spotted_cover_save( $post, $attachment ) {
	if ( isset( $attachment['joash_atlas_spotted_cover'] ) && ! empty( $post['ID'] ) ) {
		if ( rest_sanitize_boolean( $attachment['joash_atlas_spotted_cover'] ) ) {
			update_post_meta( (int) $post['ID'], 'joash_atlas_spotted_cover', true );
		} else {
			delete_post_meta( (int) $post['ID'], 'joash_atlas_spotted_cover' );
			delete_post_meta( (int) $post['ID'], 'joash_atlas_spotted_cover_time' );
		}
	}
	return $post;
}
add_filter( 'attachment_fields_to_save', 'joash_atlas_spotted_cover_save', 10, 2 );

/**
 * Remember when a photo was ticked as a cover: the home strip puts the most recently ticked first.
 *
 * @param int    $meta_id   Meta ID.
 * @param int    $object_id Attachment ID.
 * @param string $meta_key  Meta key.
 * @param mixed  $value     New value.
 */
function joash_atlas_spotted_cover_ticked( $meta_id, $object_id, $meta_key, $value ) {
	if ( 'joash_atlas_spotted_cover' === $meta_key && rest_sanitize_boolean( $value ) ) {
		update_post_meta( (int) $object_id, 'joash_atlas_spotted_cover_time', time() );
	}
}
add_action( 'added_post_meta', 'joash_atlas_spotted_cover_ticked', 10, 4 );
add_action( 'updated_post_meta', 'joash_atlas_spotted_cover_ticked', 10, 4 );

/**
 * Photos marked as Spotted covers (one query per request), with when each was ticked
 * (0 for covers ticked before the time was recorded).
 *
 * @return array<int,int> Attachment ID => tick time.
 */
function joash_atlas_spotted_covers() {
	static $covers = null;
	if ( null === $covers ) {
		$ids    = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'fields'         => 'ids',
				'posts_per_page' => 200,
				'no_found_rows'  => true,
				'meta_key'       => 'joash_atlas_spotted_cover', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		$covers = array();
		foreach ( array_map( 'intval', $ids ) as $id ) {
			$covers[ $id ] = (int) get_post_meta( $id, 'joash_atlas_spotted_cover_time', true );
		}
	}
	return $covers;
}

/*
 * ---------------------------------------------------------------------------
 * The home strip
 * ---------------------------------------------------------------------------
 */

/**
 * The tile photo for an animal on the home strip: the owner's pick from the
 * 'joash_atlas_spotted_featured' filter (slug => attachment ID), else a photo of that animal
 * ticked as "Spotted cover" in the Media Library, else the best wild photo by its alt text
 * (that animal alone, a close-up), newest post first.
 *
 * @param string $slug   Animal slug.
 * @param array  $photos Photos with animals.
 * @return array|null
 */
function joash_atlas_spotted_pick( $slug, $photos ) {
	$featured = (array) apply_filters( 'joash_atlas_spotted_featured', array() );
	$covers   = joash_atlas_spotted_covers();
	$best     = null;
	$top      = -99;
	// How many photos of this animal each post has: a post with several is the better place to start.
	$per_post = array();
	foreach ( $photos as $item ) {
		if ( $item['wild'] && in_array( $slug, $item['animals'], true ) ) {
			$per_post[ $item['post_id'] ] = isset( $per_post[ $item['post_id'] ] ) ? $per_post[ $item['post_id'] ] + 1 : 1;
		}
	}
	foreach ( $photos as $item ) {
		if ( ! $item['wild'] || ! in_array( $slug, $item['animals'], true ) ) {
			continue;
		}
		if ( isset( $featured[ $slug ] ) && (int) $featured[ $slug ] === $item['id'] ) {
			return $item;
		}
		// Prefer a photo of that animal alone, described as a close-up, not far off, hidden or in the rain,
		// and not one the home page already shows as a post's featured image.
		$score = ( isset( $covers[ $item['id'] ] ) ? 100 : 0 ) // Ticked as a cover: wins; a photo of that animal alone first.
			+ ( array( $slug ) === $item['animals'] ? 2 : 0 )
			+ ( preg_match( '/\bclose\b|close-up/i', $item['alt'] ) ? 2 : 0 )
			- ( preg_match( '/\b(?:distance|far|hidden|behind|below|among|landscape|scenery|view|rain|partly|mostly|peering|dense)\b/i', $item['alt'] ) ? 3 : 0 )
			- ( $item['featured'] ? 4 : 0 )
			+ min( 3, $per_post[ $item['post_id'] ] ) / 3
			- strlen( $item['alt'] ) / 150; // A short alt is usually about the animal; a long one describes a scene.
		if ( $score > $top ) {
			$best = $item;
			$top  = $score;
		}
	}
	return $best;
}

/**
 * The animal locked in first place on the home strip and on the Spotted page's buttons
 * (once it has two wild photos). Change it with the 'joash_atlas_spotted_lead' filter; '' for none.
 *
 * @return string Animal slug.
 */
function joash_atlas_spotted_lead() {
	return sanitize_key( (string) apply_filters( 'joash_atlas_spotted_lead', 'lion' ) );
}

/**
 * Which animals the home strip shows, in order:
 * 1. The lead animal (joash_atlas_spotted_lead(), the lion), always first.
 * 2. Every animal with a photo ticked as "Spotted cover" gets a place. If there are more of them
 *    than places, the most recently ticked win.
 * 3. The rest of the places go to the animals with the most wild photos.
 * After the lead, the chosen animals are shown most photos first. Only animals with two or more wild photos.
 *
 * @param array $data Spotted data.
 * @return string[] Animal slugs in strip order (more than six, so a spare can stand in if a pick finds no photo).
 */
function joash_atlas_spotted_strip_order( $data ) {
	$covers  = joash_atlas_spotted_covers();
	$ticked  = array();
	$by_most = array();
	foreach ( $data['counts'] as $slug => $c ) {
		if ( $c['wild'] < 2 ) {
			continue;
		}
		$by_most[] = $slug;
		foreach ( $data['photos'] as $item ) {
			if ( $item['wild'] && isset( $covers[ $item['id'] ] ) && in_array( $slug, $item['animals'], true ) ) {
				$ticked[ $slug ] = max( isset( $ticked[ $slug ] ) ? $ticked[ $slug ] : -1, $covers[ $item['id'] ] );
			}
		}
	}
	$lead = joash_atlas_spotted_lead();
	$lead = in_array( $lead, $by_most, true ) ? array( $lead ) : array();
	unset( $ticked[ $lead ? $lead[0] : '' ] );
	// Covered animals, most recently ticked first, then most photos; as many as there are places.
	$covered = array_keys( $ticked );
	usort(
		$covered,
		function ( $a, $b ) use ( $ticked, $data ) {
			return array( $ticked[ $b ], $data['counts'][ $b ]['wild'] ) <=> array( $ticked[ $a ], $data['counts'][ $a ]['wild'] );
		}
	);
	$chosen = array_slice( $covered, 0, 6 - count( $lead ) );
	// Fill the remaining places by photo count, then show the chosen ones in photo-count order after the lead.
	foreach ( $by_most as $slug ) {
		if ( count( $chosen ) >= 6 - count( $lead ) ) {
			break;
		}
		if ( ! in_array( $slug, $lead, true ) && ! in_array( $slug, $chosen, true ) ) {
			$chosen[] = $slug;
		}
	}
	$shown = array_values( array_intersect( $by_most, $chosen ) );
	// Spares after the six, in case a pick finds no photo.
	return array_merge( $lead, $shown, array_values( array_diff( $by_most, $lead, $shown ) ) );
}

/**
 * Spotted, home strip: section head and six animals (ticked covers first, then the most wild photos),
 * one photo each, linking to the Spotted page filtered to that animal. No script.
 *
 * @return string Empty without a Spotted page.
 */
function joash_atlas_spotted_strip_markup() {
	$url = joash_atlas_spotted_url();
	if ( ! $url ) {
		return '';
	}
	$data  = joash_atlas_spotted_data();
	$tiles = array();
	foreach ( joash_atlas_spotted_strip_order( $data ) as $slug ) {
		$item = count( $tiles ) < 6 ? joash_atlas_spotted_pick( $slug, $data['photos'] ) : null;
		if ( $item ) {
			$tiles[] = joash_atlas_spotted_strip_tile( $slug, $item, (int) $data['counts'][ $slug ]['wild'], $url );
		}
	}
	if ( ! $tiles ) {
		return '';
	}
	return do_blocks( joeys_atlas_section_head( __( 'Spotted', 'joash-atlas' ), $url, __( 'All animals', 'joash-atlas' ) ) )
		. '<ul class="spotted-strip__tiles alignwide">' . implode( '', $tiles ) . '</ul>';
}

/**
 * One animal on the home strip.
 *
 * @param string $slug  Animal slug.
 * @param array  $item  Its photo.
 * @param int    $count Number of wild photos.
 * @param string $url   Address of the Spotted page.
 * @return string
 */
function joash_atlas_spotted_strip_tile( $slug, $item, $count, $url ) {
	return sprintf(
		'<li><a class="spotted-tile" href="%1$s">%2$s<span class="spotted-tile__name">%3$s</span> <span class="spotted-tile__n" aria-hidden="true">%4$d</span><span class="spotted__sr">, %5$s</span></a></li>',
		esc_url( joash_atlas_spotted_link( $url, $slug, 'wild' ) ),
		joash_atlas_photo_img( $item, 'medium', array( 'alt' => '' ) ),
		esc_html( joash_atlas_animals()[ $slug ]['label'] ),
		$count,
		esc_html( joash_atlas_photo_count( $count ) )
	);
}

/**
 * Render Spotted and the home strip in place of their patterns' groups: "joash-atlas-spotted" for the
 * full browser, "joash-atlas-spotted-strip" for the strip.
 *
 * @param string $html  Block output.
 * @param array  $block Parsed block.
 * @return string
 */
function joash_atlas_spotted_groups( $html, $block ) {
	if ( joash_atlas_block_has_class( $block, 'joash-atlas-spotted-strip' ) ) {
		$inner = joash_atlas_spotted_strip_markup();
		if ( '' === $inner ) {
			return '';
		}
		joash_atlas_photos_enqueue( 'spotted' );
		return joash_atlas_photos_fill( $html, $inner );
	}
	if ( ! joash_atlas_block_has_class( $block, 'joash-atlas-spotted' ) ) {
		return $html;
	}
	$inner = joash_atlas_spotted_markup();
	if ( '' === $inner ) {
		return '';
	}
	joash_atlas_photos_enqueue( 'spotted', true );
	return joash_atlas_photos_fill(
		$html,
		$inner,
		array(
			'data-spotted' => '',
			'data-base'    => esc_url_raw( joash_atlas_spotted_base() ),
			'data-one'     => joash_atlas_photo_count( 1 ),
			'data-many'    => str_replace( '2', '%d', joash_atlas_photo_count( 2 ) ),
		)
	);
}
add_filter( 'render_block_core/group', 'joash_atlas_spotted_groups', 10, 2 );
