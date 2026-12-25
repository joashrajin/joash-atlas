<?php
/**
 * Photo index: the photos in the published posts that show an animal, for Spotted (inc/spotted.php), and
 * all photos of the posts in the "Where was this?" game (inc/where-was-this.php).
 *
 * The parent theme gives every photo in a post the anchor #photo-{attachment ID} that Spotted links to.
 *
 * The index is a transient, built in the background by one WP-Cron event after posts change. Until then
 * the old copy is used, but only for posts that visitors can open at that moment.
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

/**
 * File name endings that watermark plugins add: "-wm1a2b3c" (and "-wm1a2b3c-2") on a marked copy,
 * "-nowm-1a2b3c" on a clean one. For use inside a regular expression.
 */
const JOASH_ATLAS_WATERMARK_ENDINGS = '-wm[0-9a-f]{6}(?:-\\d+)?|-nowm-[0-9a-f]{6}';

/**
 * With no stored index, a page view builds it only on a blog with at most this many posts, which takes
 * a fraction of a second. On a bigger one the page is shown without photos until the cron event has run.
 */
const JOASH_ATLAS_SMALL_ARCHIVE = 100;

/**
 * Most photos in the index, the newest ones first. Spotted prints all of its photos on one page.
 */
const JOASH_ATLAS_PHOTO_LIMIT = 2000;

/**
 * Photo keys without watermark endings, so a marked copy counts as the same photo.
 * The parent theme's own endings are repeated here because both kinds can be mixed.
 *
 * @param string $key File key.
 * @return string
 */
function joash_atlas_photo_key( $key ) {
	return (string) preg_replace( '/(-\d+x\d+|-scaled|-rotated|-e\d+|' . JOASH_ATLAS_WATERMARK_ENDINGS . ')+$/', '', $key );
}
add_filter( 'joeys_atlas_photo_key', 'joash_atlas_photo_key' );

/*
 * ---------------------------------------------------------------------------
 * Reading the index
 * ---------------------------------------------------------------------------
 */

/**
 * The photos in posts that visitors can open, newest post first and in content order. "featured" says
 * whether a post uses the photo as its featured image.
 *
 * @return array<int,array{id:int,src:string,alt:string,post_id:int,permalink:string,place:string,wild:bool,animals:string[],featured:bool}>
 */
function joash_atlas_photo_index() {
	static $index = null;
	if ( null !== $index ) {
		return $index;
	}
	$index  = array();
	$stored = joash_atlas_photos_current();
	if ( ! $stored ) {
		return $index;
	}
	$public = array_flip( joash_atlas_public_posts( array_keys( $stored['posts'] ) ) );
	foreach ( $stored['photos'] as $row ) {
		if ( ! isset( $public[ $row[3] ], $stored['posts'][ $row[3] ] ) ) {
			continue;
		}
		$post    = $stored['posts'][ $row[3] ];
		$index[] = array(
			'id'        => (int) $row[0],
			'src'       => (string) $row[1],
			'alt'       => (string) $row[2],
			'post_id'   => (int) $row[3],
			'permalink' => $post[0],
			'place'     => $post[1],
			'wild'      => (bool) $post[2],
			'animals'   => (array) $row[4],
			'featured'  => (bool) $row[5],
		);
	}
	return $index;
}

/**
 * Whether a post is open to everyone: not limited to subscribers in Jetpack, and without a paywall. Its
 * photos would otherwise be on Spotted, the home page and in the game for all to see.
 *
 * @param int $id Post ID.
 * @return bool
 */
function joash_atlas_open_post( $id ) {
	$level = is_callable( array( 'Jetpack_Memberships', 'get_post_access_level' ) )
		? Jetpack_Memberships::get_post_access_level( $id )
		: get_post_meta( $id, '_jetpack_newsletter_access', true );
	return in_array( $level, array( '', false, null, 'everybody' ), true ) && ! has_block( 'jetpack/paywall', $id );
}

/**
 * IDs of the published posts without a password, newest first. The query runs the site's filters, so a
 * language or membership plugin can leave out posts the current visitor should not see.
 *
 * @param int[]|null $among Only look at these posts, and leave out the ones that are not open to everyone.
 *                          Without it, check that for each post yourself: this list can be long.
 * @return int[]
 */
function joash_atlas_public_posts( $among = null ) {
	if ( array() === $among ) {
		return array();
	}
	$args = array(
		'post_type'        => 'post',
		'post_status'      => 'publish',
		'has_password'     => false,
		'numberposts'      => -1,
		'orderby'          => 'date',
		'order'            => 'DESC',
		'fields'           => 'ids',
		'suppress_filters' => false,
	);
	if ( null !== $among ) {
		$args['post__in'] = $among;
	}
	$ids = array_map( 'intval', get_posts( $args ) );
	if ( null === $among ) {
		return $ids;
	}
	_prime_post_caches( $ids, false, true );
	return array_values( array_filter( $ids, 'joash_atlas_open_post' ) );
}

/**
 * The stored index for this page view, or null when there is none yet.
 *
 * @return array|null
 */
function joash_atlas_photos_current() {
	$stored = joash_atlas_photos_stored();
	if ( $stored ) {
		if ( $stored['time'] < time() - DAY_IN_SECONDS ) {
			joash_atlas_photos_flush();
		}
		return $stored;
	}
	if ( (int) wp_count_posts( 'post' )->publish <= JOASH_ATLAS_SMALL_ARCHIVE ) {
		$stored = joash_atlas_photo_index_build();
	} else {
		joash_atlas_photos_flush();
	}
	if ( ! $stored ) {
		joash_atlas_photo_index_pending( true );
	}
	return $stored;
}

/**
 * The stored index as it is, or null. A copy from another version of the theme does not count, because
 * its shape or its list of animals may differ.
 *
 * @return array|null
 */
function joash_atlas_photos_stored() {
	$stored = get_transient( 'joash_atlas_photos' );
	return is_array( $stored ) && isset( $stored['version'] ) && joash_atlas_version() === $stored['version'] ? $stored : null;
}

/**
 * Whether this page is shown without photos because the index is not there yet. Page caches must not
 * keep such a page.
 *
 * @param bool $set Mark the page.
 * @return bool
 */
function joash_atlas_photo_index_pending( $set = false ) {
	static $pending = false;
	if ( $set && ! $pending ) {
		$pending = true;
		if ( function_exists( 'batcache_cancel' ) ) {
			batcache_cancel();
		}
		if ( ! headers_sent() ) {
			nocache_headers();
		}
	}
	return $pending;
}

/*
 * ---------------------------------------------------------------------------
 * Building the index
 * ---------------------------------------------------------------------------
 */

/**
 * Build and store the index, one request at a time, as a visitor who is not logged in.
 *
 * @return array|null The new index, or null when another request is building it.
 */
function joash_atlas_photo_index_build() {
	if ( ! joash_atlas_photos_lock() ) {
		return null;
	}
	$user = get_current_user_id();
	wp_set_current_user( 0 );
	try {
		$stored = joash_atlas_photos_collect();
		// A page view renews the copy after a day, so it only runs out when nobody visits.
		set_transient( 'joash_atlas_photos', $stored, WEEK_IN_SECONDS );
	} finally {
		wp_set_current_user( $user );
		joash_atlas_photos_unlock();
	}
	return $stored;
}

/**
 * Take the build lock: a row in the options table, because an object cache is not always there and
 * without one wp_cache_add() only works within a single request.
 *
 * @return bool
 */
function joash_atlas_photos_lock() {
	global $wpdb;
	$now = time();
	// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- must be atomic and uncached.
	$got = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO $wpdb->options ( option_name, option_value, autoload ) VALUES ( 'joash_atlas_photos.lock', %d, 'off' )", $now ) );
	if ( ! $got ) {
		// Take over from a build that stopped halfway.
		$got = $wpdb->query( $wpdb->prepare( "UPDATE $wpdb->options SET option_value = %d WHERE option_name = 'joash_atlas_photos.lock' AND CAST( option_value AS UNSIGNED ) < %d", $now, $now - 5 * MINUTE_IN_SECONDS ) );
	}
	// phpcs:enable
	return (bool) $got;
}

/**
 * Release the build lock.
 */
function joash_atlas_photos_unlock() {
	global $wpdb;
	$wpdb->delete( $wpdb->options, array( 'option_name' => 'joash_atlas_photos.lock' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
}

/**
 * Read the posts. The result is compact, with the post fields once per post: posts => [permalink, place,
 * wild] and photos => [id, src, alt, post ID, animals, featured].
 *
 * @return array
 */
function joash_atlas_photos_collect() {
	$stored   = array(
		'version' => joash_atlas_version(),
		'time'    => time(),
		'posts'   => array(),
		'photos'  => array(),
	);
	$featured = array();
	// In batches, so a big archive never loads every post at once.
	foreach ( array_chunk( joash_atlas_public_posts(), 50 ) as $batch => $ids ) {
		$posts = get_posts(
			array(
				'post_type'        => 'post',
				'post__in'         => $ids,
				'orderby'          => 'post__in',
				'numberposts'      => count( $ids ),
				'has_password'     => false,
				'cache_results'    => false,
				'suppress_filters' => false,
			)
		);
		update_object_term_cache( $ids, 'post' ); // For permalinks with a category in them.
		update_meta_cache( 'post', $ids );
		update_post_cache( $posts );
		foreach ( $posts as $post ) {
			if ( joash_atlas_open_post( $post->ID ) ) {
				joash_atlas_photos_add_post( $post, $stored );
			}
		}
		$featured += joash_atlas_featured_photos( $ids );
		// The metadata of thousands of images would fill the memory. Never reached in a page view.
		if ( 9 === $batch % 10 && wp_cache_supports( 'flush_runtime' ) ) {
			wp_cache_flush_runtime();
		}
	}
	foreach ( $stored['photos'] as &$row ) {
		$row[] = isset( $featured[ 'id' . $row[0] ] ) || isset( $featured[ joeys_atlas_photo_key( $row[1] ) ] ) ? 1 : 0;
	}
	unset( $row );
	return $stored;
}

/**
 * Add one post and its photos to the index, if it has any that are needed.
 *
 * @param WP_Post $post   Post.
 * @param array   $stored Index so far.
 */
function joash_atlas_photos_add_post( $post, &$stored ) {
	$photos = array();
	joash_atlas_photo_walk( parse_blocks( $post->post_content ), joash_atlas_photo_wrappers(), $photos );
	joash_atlas_photo_fill_alt( $photos );

	$in_game = isset( joash_atlas_where_places()[ $post->post_name ] );
	$found   = false;
	foreach ( $photos as $id => $photo ) {
		$alt     = html_entity_decode( $photo['alt'], ENT_QUOTES, 'UTF-8' );
		$animals = joash_atlas_photo_animals( $alt, (int) $id );
		if ( $in_game || ( $animals && count( $stored['photos'] ) < JOASH_ATLAS_PHOTO_LIMIT ) ) {
			$stored['photos'][] = array( (int) $id, $photo['src'], $alt, (int) $post->ID, $animals );
			$found              = true;
		}
	}
	if ( $found ) {
		$stored['posts'][ (int) $post->ID ] = array(
			(string) get_permalink( $post ),
			joash_atlas_place_label( $post ),
			in_array( $post->post_name, joash_atlas_museum_posts(), true ) ? 0 : 1,
		);
	}
}

/**
 * The featured images of some posts, as attachment IDs ("id123") and file keys, because the same photo
 * can be in the Media Library twice.
 *
 * @param int[] $post_ids Posts.
 * @return array<string,true>
 */
function joash_atlas_featured_photos( $post_ids ) {
	$ids = array();
	foreach ( $post_ids as $post_id ) {
		$ids[] = (int) get_post_meta( $post_id, '_thumbnail_id', true );
	}
	$ids = array_filter( $ids );
	_prime_post_caches( $ids, false, true );

	$found = array();
	foreach ( $ids as $id ) {
		$url = wp_get_attachment_url( $id );
		if ( $url ) {
			$found[ 'id' . $id ]                    = true;
			$found[ joeys_atlas_photo_key( $url ) ] = true;
		}
	}
	return $found;
}

/**
 * Blocks that may hold photos. Any other block is not opened, because it may decide who sees its
 * contents (members only, paid, scheduled), which the index cannot know.
 *
 * @return string[]
 */
function joash_atlas_photo_wrappers() {
	return (array) apply_filters(
		'joash_atlas_photo_wrappers',
		array( 'core/group', 'core/columns', 'core/column', 'core/gallery', 'core/cover', 'core/media-text', 'core/details', 'core/quote', 'jetpack/layout-grid', 'jetpack/layout-grid-column' )
	);
}

/**
 * Collect the image blocks of a block tree (one entry per attachment ID, first one wins), without the
 * ones the author has hidden.
 *
 * @param array    $blocks   Parsed blocks.
 * @param string[] $wrappers Blocks to look inside.
 * @param array    $out      Photos so far, ID => {src, alt}.
 */
function joash_atlas_photo_walk( $blocks, $wrappers, &$out ) {
	foreach ( $blocks as $block ) {
		if ( joash_atlas_block_hidden( $block ) ) {
			continue;
		}
		if ( in_array( $block['blockName'], $wrappers, true ) ) {
			joash_atlas_photo_walk( $block['innerBlocks'], $wrappers, $out );
			continue;
		}
		if ( 'core/image' !== $block['blockName'] ) {
			continue;
		}
		$p  = new WP_HTML_Tag_Processor( (string) $block['innerHTML'] );
		$id = joeys_atlas_photo_id( (array) $block['attrs'], (string) $block['innerHTML'] );
		if ( $id && ! isset( $out[ $id ] ) && $p->next_tag( 'img' ) && $p->get_attribute( 'src' ) ) {
			$out[ $id ] = array(
				'src' => (string) $p->get_attribute( 'src' ),
				'alt' => trim( (string) $p->get_attribute( 'alt' ) ),
			);
		}
	}
}

/**
 * Photos without alt text in the post use the one from the Media Library.
 *
 * @param array $photos Photos of one post, ID => {src, alt}.
 */
function joash_atlas_photo_fill_alt( &$photos ) {
	$ids = array();
	foreach ( $photos as $id => $photo ) {
		if ( '' === $photo['alt'] && $id < JOEYS_ATLAS_PHOTO_NO_ID ) {
			$ids[] = $id;
		}
	}
	if ( ! $ids ) {
		return;
	}
	_prime_post_caches( $ids, false, true );
	foreach ( $ids as $id ) {
		// In a post that came from another site, the number can belong to a different photo here.
		if ( joeys_atlas_photo_key( (string) wp_get_attachment_url( $id ) ) !== joeys_atlas_photo_key( $photos[ $id ]['src'] ) ) {
			continue;
		}
		$photos[ $id ]['alt'] = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	}
}

/**
 * The place a post is about: its title before the first dash or colon.
 * "Hluhluwe Game Reserve – March 2021" gives "Hluhluwe Game Reserve".
 *
 * @param int|WP_Post $post Post.
 * @return string
 */
function joash_atlas_place_label( $post ) {
	$title = html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' );
	$parts = preg_split( '/\s+[–—-]\s+|:\s+/u', $title, 2 );
	$place = trim( (string) preg_replace( '/^visiting\s+(?:the\s+)?/i', '', (string) $parts[0] ) );
	return (string) apply_filters( 'joash_atlas_place_label', '' === $place ? $title : $place, $post );
}

/*
 * ---------------------------------------------------------------------------
 * Keeping the index current
 * ---------------------------------------------------------------------------
 */

/**
 * Rebuild the photo caches in the background, in one WP-Cron run. The current copies keep
 * being served until then, so no visitor waits for a rebuild.
 */
function joash_atlas_photos_flush() {
	if ( ! wp_next_scheduled( 'joash_atlas_photos_rebuild' ) ) {
		wp_schedule_single_event( time() + 30, 'joash_atlas_photos_rebuild' );
	}
}
add_action( 'edit_attachment', 'joash_atlas_photos_flush' );
add_action( 'delete_attachment', 'joash_atlas_photos_flush' );
add_action( 'update_option_permalink_structure', 'joash_atlas_photos_flush' );
add_action( 'after_switch_theme', 'joash_atlas_photos_flush' );
// From the plugin Stamp My Photos, after it has changed photo addresses in posts.
add_action( 'stamp_my_photos_urls_changed', 'joash_atlas_photos_flush' );

/**
 * Cron callback: build the photo index and the game data.
 */
function joash_atlas_photos_rebuild() {
	if ( ! joash_atlas_photo_index_build() ) {
		// The build that is running may have missed the change this one is for.
		joash_atlas_photos_flush();
		return;
	}
	delete_transient( 'joash_atlas_where' );
	joash_atlas_where_pool();
}
add_action( 'joash_atlas_photos_rebuild', 'joash_atlas_photos_rebuild' );

/**
 * Take a post's photos out of the stored copies at once.
 *
 * @param int $post_id Post ID.
 */
function joash_atlas_photos_drop_post( $post_id ) {
	delete_transient( 'joash_atlas_where' );
	$stored = joash_atlas_photos_stored();
	if ( ! $stored || ! isset( $stored['posts'][ $post_id ] ) ) {
		return;
	}
	unset( $stored['posts'][ $post_id ] );
	$stored['photos'] = array_values(
		array_filter(
			$stored['photos'],
			function ( $row ) use ( $post_id ) {
				return $post_id !== $row[3];
			}
		)
	);
	set_transient( 'joash_atlas_photos', $stored, WEEK_IN_SECONDS );
}

/**
 * Rebuild the caches when a post is published, unpublished, or saved while published, and drop its photos
 * straight away when visitors can no longer open it. Drafts, revisions and autosaves are left alone.
 *
 * @param string  $new_status New status.
 * @param string  $old_status Old status.
 * @param WP_Post $post       Post.
 */
function joash_atlas_photos_flush_status( $new_status, $old_status, $post ) {
	if ( ! $post instanceof WP_Post || 'post' !== $post->post_type || ( 'publish' !== $new_status && 'publish' !== $old_status ) ) {
		return;
	}
	if ( 'publish' !== $new_status || '' !== $post->post_password ) {
		joash_atlas_photos_drop_post( (int) $post->ID );
	}
	joash_atlas_photos_flush();
}
add_action( 'transition_post_status', 'joash_atlas_photos_flush_status', 10, 3 );

/**
 * A published post deleted outright (not through the trash).
 *
 * @param int          $post_id Post ID.
 * @param WP_Post|null $post    Post.
 */
function joash_atlas_photos_flush_deleted( $post_id, $post = null ) {
	if ( $post instanceof WP_Post && 'post' === $post->post_type && 'publish' === $post->post_status ) {
		joash_atlas_photos_drop_post( (int) $post_id );
		joash_atlas_photos_flush();
	}
}
add_action( 'deleted_post', 'joash_atlas_photos_flush_deleted', 10, 2 );

/**
 * Switching to another theme: remove the stored copies and any queued rebuild.
 */
function joash_atlas_photos_switch_off() {
	delete_transient( 'joash_atlas_photos' );
	delete_transient( 'joash_atlas_where' );
	joash_atlas_photos_unlock();
	wp_clear_scheduled_hook( 'joash_atlas_photos_rebuild' );
}
add_action( 'switch_theme', 'joash_atlas_photos_switch_off' );

/*
 * ---------------------------------------------------------------------------
 * Printing photos
 * ---------------------------------------------------------------------------
 */

/**
 * The attachment behind a photo in the index, or 0. Posts copied from another site keep that site's
 * image IDs, so an ID only counts when its file has the same name as the photo in the post.
 *
 * @param array $item Photo from the index.
 * @return int
 */
function joash_atlas_photo_attachment( $item ) {
	$id = (int) $item['id'];
	if ( $id >= JOEYS_ATLAS_PHOTO_NO_ID || ! wp_attachment_is_image( $id ) ) {
		return 0;
	}
	return joeys_atlas_photo_key( (string) wp_get_attachment_url( $id ) ) === joeys_atlas_photo_key( $item['src'] ) ? $id : 0;
}

/**
 * Load the attachments of some photos with one query, before they are printed one by one.
 *
 * @param array[] $items Photos from the index.
 */
function joash_atlas_photos_prime( $items ) {
	$ids = array_filter(
		wp_list_pluck( $items, 'id' ),
		function ( $id ) {
			return $id < JOEYS_ATLAS_PHOTO_NO_ID;
		}
	);
	if ( $ids ) {
		_prime_post_caches( $ids, false, true );
	}
}

/**
 * An <img> for a photo in the index, at a registered size. Photos in the media library use
 * wp_get_attachment_image() without srcset (one small file per tile keeps long grids light).
 * Others fall back to their own URL, resized through the "w" parameter when the URL has one.
 *
 * @param array  $item Photo from the index.
 * @param string $size Image size.
 * @param array  $attr Extra attributes.
 * @return string
 */
function joash_atlas_photo_img( $item, $size, $attr = array() ) {
	$attr += array(
		'alt'      => $item['alt'],
		'loading'  => 'lazy',
		'decoding' => 'async',
	);
	$id    = joash_atlas_photo_attachment( $item );
	if ( $id ) {
		add_filter( 'wp_calculate_image_srcset', '__return_false' );
		$html = wp_get_attachment_image( $id, $size, false, $attr );
		remove_filter( 'wp_calculate_image_srcset', '__return_false' );
		if ( $html ) {
			return $html;
		}
	}
	list( $src, $w, $h ) = joash_atlas_photo_src( $item, $size );

	$out = '<img src="' . esc_url( $src ) . '"';
	if ( $w && $h ) {
		$out .= ' width="' . (int) $w . '" height="' . (int) $h . '"';
	}
	foreach ( $attr as $name => $value ) {
		$out .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	return $out . '>';
}

/**
 * URL, width and height of a photo at a registered size.
 *
 * @param array  $item Photo from the index.
 * @param string $size Image size.
 * @return array{0:string,1:int,2:int}
 */
function joash_atlas_photo_src( $item, $size ) {
	$id  = joash_atlas_photo_attachment( $item );
	$img = $id ? wp_get_attachment_image_src( $id, $size ) : false;
	if ( $img ) {
		return array( (string) $img[0], (int) $img[1], (int) $img[2] );
	}
	$width = (int) get_option( $size . '_size_w' );
	$width = $width ? $width : 768;
	$src   = $item['src'];
	wp_parse_str( (string) wp_parse_url( $src, PHP_URL_QUERY ), $args );
	if ( isset( $args['w'] ) ) {
		$src = add_query_arg( 'w', $width, $src );
	}
	$height = 0;
	if ( preg_match( '/-(\d+)x(\d+)\.\w+$/', (string) wp_parse_url( $src, PHP_URL_PATH ), $m ) && (int) $m[1] ) {
		$height = (int) round( $width * (int) $m[2] / (int) $m[1] );
	}
	return array( $src, $height ? $width : 0, $height );
}

/*
 * ---------------------------------------------------------------------------
 * Patterns
 *
 * Spotted, the home strip and the game are plain groups with a marker class. Their content is rendered on
 * every request, so a pattern that was inserted into a page or saved into a template in the Site Editor
 * never freezes old photos or counts.
 * ---------------------------------------------------------------------------
 */

/**
 * Register the script modules of Spotted and the game.
 */
function joash_atlas_photos_register() {
	foreach ( array( 'spotted', 'where-was-this' ) as $name ) {
		wp_register_script_module( 'joash-atlas/' . $name, get_theme_file_uri( 'assets/js/' . $name . '.js' ), array(), joash_atlas_version() );
	}
}
add_action( 'init', 'joash_atlas_photos_register' );

/**
 * Enqueue a feature's style and, if asked for, its script module of the same name.
 *
 * @param string $name   Feature: spotted or where-was-this.
 * @param bool   $script Whether to load the script too.
 */
function joash_atlas_photos_enqueue( $name, $script = false ) {
	if ( is_admin() ) {
		return;
	}
	wp_enqueue_style( 'joash-atlas-' . $name, get_theme_file_uri( 'assets/css/features/' . $name . '.css' ), array(), joash_atlas_version() );
	if ( $script ) {
		wp_enqueue_script_module( 'joash-atlas/' . $name );
	}
}

/**
 * Whether a parsed block has a class in its "Additional CSS class(es)".
 *
 * @param array  $block Parsed block.
 * @param string $name  Class name.
 * @return bool
 */
function joash_atlas_block_has_class( $block, $name ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	return in_array( $name, preg_split( '/\s+/', $class ), true );
}

/**
 * Replace the inside of a rendered group with new markup, keeping its wrapper.
 *
 * @param string $html  Rendered group.
 * @param string $inner New inner markup.
 * @param array  $set   Attributes to set on the wrapper.
 * @return string
 */
function joash_atlas_photos_fill( $html, $inner, $set = array() ) {
	if ( ! preg_match( '/^\s*<(\w+)\b[^>]*>/', $html, $open ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $open[0] );
	$p->next_tag();
	foreach ( $set as $name => $value ) {
		$p->set_attribute( $name, $value );
	}
	return $p->get_updated_html() . $inner . '</' . $open[1] . '>';
}
