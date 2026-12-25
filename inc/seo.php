<?php
/**
 * Yoast SEO output: sharing images, the author entity and breadcrumb schema.
 *
 * Every hook here is a Yoast SEO filter (checked against Yoast SEO 29.0), so nothing runs without Yoast.
 *
 * - Sharing images: og:image and twitter:image pointing at this site's uploads (directly or through
 *   i0/i1/i2.wp.com) become an image CDN copy at most 1200px wide, with og:image:width and
 *   og:image:height to match. Full-size originals of 1 to 4 MB are too big for WhatsApp link previews.
 *   Images on other sites are left alone.
 * - Author: the Person that the site represents links to the About page instead of the noindexed
 *   author archive, gets a short description when the user profile has none, and lists
 *   x.com/joashr8 in sameAs instead of the dead @howtoinc. twitter:site and twitter:creator get the
 *   same swap.
 * - Breadcrumbs: on posts, BreadcrumbList follows the same category trail as the visible
 *   breadcrumbs (joeys_atlas_breadcrumb_trail()), not Yoast's primary category, which can point
 *   at a category the post is no longer in. Permalinks are not affected: a %category% permalink
 *   still uses Yoast's primary category, so it can differ from the trail.
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

/**
 * The path of an image in this site's uploads folder, relative to it ("2023/10/photo.jpeg"),
 * for a direct uploads URL or an image CDN (i0/i1/i2.wp.com) copy of one. Empty for anything else.
 *
 * @param string $url Image URL.
 * @return string
 */
function joash_atlas_upload_file( $url ) {
	$parts = wp_parse_url( html_entity_decode( (string) $url ) );
	if ( empty( $parts['host'] ) || empty( $parts['path'] ) ) {
		return '';
	}
	$uploads = wp_get_upload_dir();
	$site    = preg_replace( '/^www\./', '', strtolower( (string) wp_parse_url( $uploads['baseurl'], PHP_URL_HOST ) ) );
	$base    = untrailingslashit( (string) wp_parse_url( $uploads['baseurl'], PHP_URL_PATH ) ) . '/';
	$host    = preg_replace( '/^www\./', '', strtolower( $parts['host'] ) );
	$path    = rawurldecode( $parts['path'] );
	if ( preg_match( '/^i[0-3]\.wp\.com$/', $host ) ) {
		$prefix = '/' . $site . $base;
		if ( 0 !== stripos( $path, $prefix ) ) {
			$prefix = '/www.' . $site . $base;
		}
	} elseif ( $host === $site ) {
		$prefix = $base;
	} else {
		return '';
	}
	if ( 0 !== stripos( $path, $prefix ) ) {
		return '';
	}
	$file = substr( $path, strlen( $prefix ) );
	return ( '' !== $file && false === strpos( $file, '..' ) && preg_match( '/\.(jpe?g|png|webp)$/i', $file ) ) ? $file : '';
}

/**
 * A sharing copy of an image on this site: an image CDN URL at most 1200px wide, in the photo's own
 * shape (not cropped to 1.91:1), with its real size. The size comes from the attachment's metadata when
 * the URL is one of an attachment's files (the copy is then made from its full-size file, so a
 * hard-cropped image size becomes the whole photo), otherwise from the file itself, or the size Yoast
 * reported for the URL. A ?fit= box is never used as the size: it is only a bounding box. When the size
 * cannot be told, the copy is ?w=1200 and the size is 0 x 0, so Yoast prints no size rather than a wrong one.
 *
 * An image CDN URL with ?resize=W,H in a different shape from the photo is a crop someone chose (for
 * example 1200x630 for Facebook), so that shape is kept, at most 1200px wide and never larger than the
 * photo. Other CDN arguments (?crop=, ?w=, ...) are dropped and the whole photo is used.
 *
 * @param string $url   Image URL.
 * @param array  $known What Yoast knows about the image at that URL (id, width, height), if anything.
 * @return array|null { url, width, height }, or null when the image is not in this site's uploads.
 */
function joash_atlas_share_image( $url, $known = array() ) {
	$file = joash_atlas_upload_file( $url );
	if ( '' === $file ) {
		return null;
	}
	$uploads = wp_get_upload_dir();
	$width   = 0;
	$height  = 0;

	$id = ! empty( $known['id'] ) ? (int) $known['id'] : 0;
	if ( ! $id ) {
		$id = attachment_url_to_postid( $uploads['baseurl'] . '/' . $file );
	}
	if ( ! $id ) {
		$id = attachment_url_to_postid( $uploads['baseurl'] . '/' . preg_replace( '/-\d+x\d+(\.[a-z]+)$/i', '$1', $file ) );
	}
	$meta = $id ? wp_get_attachment_metadata( $id ) : false;
	if ( is_array( $meta ) && ! empty( $meta['file'] ) && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
		$own = array( basename( $meta['file'] ) );
		if ( ! empty( $meta['original_image'] ) ) {
			$own[] = $meta['original_image'];
		}
		foreach ( isset( $meta['sizes'] ) && is_array( $meta['sizes'] ) ? $meta['sizes'] : array() as $size ) {
			if ( ! empty( $size['file'] ) ) {
				$own[] = $size['file'];
			}
		}
		if ( dirname( $file ) === dirname( $meta['file'] ) && in_array( basename( $file ), $own, true ) ) {
			$file   = $meta['file'];
			$width  = (int) $meta['width'];
			$height = (int) $meta['height'];
		}
	}

	$args = array();
	parse_str( (string) wp_parse_url( html_entity_decode( (string) $url ), PHP_URL_QUERY ), $args );
	if ( ! $width ) {
		$size = is_readable( $uploads['basedir'] . '/' . $file ) ? wp_getimagesize( $uploads['basedir'] . '/' . $file ) : false;
		if ( $size ) {
			$width  = (int) $size[0];
			$height = (int) $size[1];
		} elseif ( ! array_intersect( array( 'resize', 'crop', 'w', 'h', 'lb', 'zoom' ), array_keys( $args ) ) && ! empty( $known['width'] ) && ! empty( $known['height'] ) ) {
			$width  = (int) $known['width'];
			$height = (int) $known['height'];
		}
	}

	$out_w = ( $width > 0 && $height > 0 ) ? min( 1200, $width ) : 1200;
	$out_h = ( $width > 0 && $height > 0 ) ? max( 1, (int) round( $height * $out_w / $width ) ) : 0;
	if ( $out_h && isset( $args['resize'] ) && is_string( $args['resize'] ) && preg_match( '/^(\d+),(\d+)$/', $args['resize'], $m ) && (int) $m[1] > 0 && (int) $m[2] > 0 ) {
		// A resize box in another shape (more than 1% off) is a deliberate crop: keep its shape.
		$box_w = (int) $m[1];
		$box_h = (int) $m[2];
		if ( abs( ( $box_w / $box_h ) / ( $width / $height ) - 1 ) > 0.01 ) {
			$scale = min( 1200 / $box_w, $width / $box_w, $height / $box_h, 1 );
			$out_w = max( 1, (int) floor( $box_w * $scale ) );
			$out_h = max( 1, (int) round( $box_h * $out_w / $box_w ) );
		}
	}
	$host = (string) wp_parse_url( $uploads['baseurl'], PHP_URL_HOST );
	$path = untrailingslashit( (string) wp_parse_url( $uploads['baseurl'], PHP_URL_PATH ) ) . '/' . $file;
	// With the size known, ask for exactly that size: the shape is the photo's own (or the chosen crop), so
	// nothing else is cropped (at most a rounding pixel), and the CDN cannot round the height differently
	// from og:image:height.
	// Quality 80 keeps 4:3 phone photos at about 200 to 300 KB.
	$query = ( $out_h ? 'resize=' . $out_w . '%2C' . $out_h : 'w=' . $out_w ) . '&quality=80' . ( 'https' === wp_parse_url( $uploads['baseurl'], PHP_URL_SCHEME ) ? '&ssl=1' : '' );
	return array(
		'url'    => 'https://i0.wp.com/' . $host . implode( '/', array_map( 'rawurlencode', explode( '/', $path ) ) ) . '?' . $query,
		'width'  => $out_h ? $out_w : 0,
		'height' => $out_h,
	);
}

/**
 * Size of the og:image just rewritten, for the width and height filters that Yoast runs straight
 * after the URL filter for the same image. Pass an array to set it.
 *
 * @param array|null $set New value.
 * @return array Empty when the current image was not rewritten.
 */
function joash_atlas_og_image_size( $set = null ) {
	static $size = array();
	if ( is_array( $set ) ) {
		$size = $set;
	}
	return $size;
}

/**
 * The og:image tag: a 1200px CDN copy for images in this site's uploads.
 *
 * @param string $url          Image URL.
 * @param object $presentation Yoast's Indexable_Presentation.
 * @return string
 */
function joash_atlas_og_image( $url, $presentation = null ) {
	joash_atlas_og_image_size( array() );
	if ( ! is_string( $url ) || '' === $url ) {
		return $url;
	}
	$known = array();
	if ( is_object( $presentation ) ) {
		try {
			$images = $presentation->open_graph_images; // Keyed by URL.
		} catch ( Exception $e ) {
			$images = array();
		}
		if ( is_array( $images ) && isset( $images[ $url ] ) && is_array( $images[ $url ] ) ) {
			$known = $images[ $url ];
		}
	}
	$image = joash_atlas_share_image( $url, $known );
	if ( ! $image ) {
		return $url;
	}
	joash_atlas_og_image_size( $image );
	return $image['url'];
}
add_filter( 'wpseo_opengraph_image', 'joash_atlas_og_image', 10, 2 );

/**
 * The og:image:width of a rewritten image (0 when its size is not known, so the tag is left out).
 *
 * @param int $width Width Yoast found for the original URL.
 * @return int
 */
function joash_atlas_og_image_width( $width ) {
	$size = joash_atlas_og_image_size();
	return $size ? (int) $size['width'] : $width;
}
add_filter( 'wpseo_opengraph_image_width', 'joash_atlas_og_image_width' );

/**
 * The og:image:height of a rewritten image. Yoast runs this last for each image, so the size is cleared here.
 *
 * @param int $height Height Yoast found for the original URL.
 * @return int
 */
function joash_atlas_og_image_height( $height ) {
	$size = joash_atlas_og_image_size();
	joash_atlas_og_image_size( array() );
	return $size ? (int) $size['height'] : $height;
}
add_filter( 'wpseo_opengraph_image_height', 'joash_atlas_og_image_height' );

/**
 * The twitter:image tag: the same 1200px CDN copy. Yoast only prints it when it differs from og:image.
 *
 * @param string $url Image URL.
 * @return string
 */
function joash_atlas_twitter_image( $url ) {
	$image = ( is_string( $url ) && '' !== $url ) ? joash_atlas_share_image( $url ) : null;
	return $image ? $image['url'] : $url;
}
add_filter( 'wpseo_twitter_image', 'joash_atlas_twitter_image' );

/**
 * Whether a profile URL is the dead X account @howtoinc (x.com or twitter.com, any form).
 *
 * @param mixed $url Profile URL.
 * @return bool
 */
function joash_atlas_dead_profile( $url ) {
	return is_string( $url ) && (bool) preg_match( '#^((https?:)?//)?(www\.|mobile\.)?(x|twitter)\.com/@?howtoinc/?([?\#].*)?$#i', trim( $url ) );
}

/**
 * Schema Person (and Organization, which the site Person also is): drop the dead X profile from sameAs.
 * For the Person the site represents, also link the About page and add a description if the profile has none.
 *
 * @param array  $data    Graph piece.
 * @param object $context Yoast's Meta_Tags_Context.
 * @return array
 */
function joash_atlas_schema_person( $data, $context = null ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	if ( isset( $data['sameAs'] ) && is_array( $data['sameAs'] ) ) {
		$data['sameAs'] = array_values(
			array_filter(
				$data['sameAs'],
				function ( $url ) {
					return ! joash_atlas_dead_profile( $url );
				}
			)
		);
		if ( ! $data['sameAs'] ) {
			unset( $data['sameAs'] );
		}
	}
	$types = isset( $data['@type'] ) ? (array) $data['@type'] : array();
	if ( ! in_array( 'Person', $types, true ) || empty( $data['@id'] ) || ! is_object( $context ) ) {
		return $data;
	}
	try {
		$site = $context->site_represents_reference;
	} catch ( Exception $e ) {
		$site = false;
	}
	if ( ! is_array( $site ) || empty( $site['@id'] ) || $site['@id'] !== $data['@id'] ) {
		return $data;
	}
	$about = joash_atlas_about_page();
	if ( $about ) {
		$data['url'] = get_permalink( $about );
	}
	$same_as = isset( $data['sameAs'] ) && is_array( $data['sameAs'] ) ? $data['sameAs'] : array();
	$x_re    = '#^(https?:)?//(www\.|mobile\.)?(x|twitter)\.com/@?' . preg_quote( JOASH_ATLAS_X_HANDLE, '#' ) . '/?$#i';
	if ( ! preg_grep( $x_re, array_filter( $same_as, 'is_string' ) ) ) {
		$same_as[]      = 'https://x.com/' . JOASH_ATLAS_X_HANDLE;
		$data['sameAs'] = $same_as;
	}
	if ( empty( $data['description'] ) ) {
		$data['description'] = __( 'Joash is a photographer and traveller based in Durban, South Africa, who writes about road trips, game reserves and travel tech.', 'joash-atlas' );
	}
	return $data;
}
add_filter( 'wpseo_schema_person', 'joash_atlas_schema_person', 10, 2 );
add_filter( 'wpseo_schema_organization', 'joash_atlas_schema_person', 10, 2 );

/**
 * Joash's X account. The user profile and Site representation still hold the dead @howtoinc,
 * and only Joash can edit his own profile, so the theme swaps it here.
 */
const JOASH_ATLAS_X_HANDLE = 'joashr8';

/**
 * The twitter:site and twitter:creator tags: replace the dead @howtoinc (or nothing) with Joash's handle.
 * An empty creator gets it too: Yoast would otherwise fall back to the stored site account, the dead one.
 * Yoast strips any URL down to the handle and adds the "@".
 *
 * @param mixed $handle Handle or profile URL from Yoast.
 * @return mixed
 */
function joash_atlas_twitter_handle( $handle ) {
	$bare = is_string( $handle ) ? ltrim( trim( $handle ), '@' ) : '';
	if ( '' === $bare || 0 === strcasecmp( $bare, 'howtoinc' ) || joash_atlas_dead_profile( $bare ) ) {
		return JOASH_ATLAS_X_HANDLE;
	}
	return $handle;
}
add_filter( 'wpseo_twitter_site', 'joash_atlas_twitter_handle' );
add_filter( 'wpseo_twitter_creator_account', 'joash_atlas_twitter_handle' );

/**
 * BreadcrumbList on posts: Yoast's category crumbs are swapped for the theme's trail, the one the
 * visible breadcrumbs show. Other crumbs (Home, the post itself, page numbers, other taxonomies' terms)
 * are kept. Nothing changes when Yoast shows no category crumbs (its post taxonomy is set to tags or none).
 *
 * @param array $crumbs Yoast's crumbs: arrays with url and text, plus id (posts) or term_id and taxonomy (terms).
 * @return array
 */
function joash_atlas_breadcrumb_links( $crumbs ) {
	if ( ! is_array( $crumbs ) ) {
		return $crumbs;
	}
	$post_id = 0;
	$has_cat = false;
	foreach ( $crumbs as $crumb ) {
		if ( is_array( $crumb ) && ! empty( $crumb['id'] ) ) {
			$post_id = (int) $crumb['id']; // The last post crumb is the post being shown.
		}
		if ( is_array( $crumb ) && isset( $crumb['term_id'], $crumb['taxonomy'] ) && 'category' === $crumb['taxonomy'] ) {
			$has_cat = true;
		}
	}
	if ( ! $post_id || ! $has_cat || 'post' !== get_post_type( $post_id ) ) {
		return $crumbs;
	}
	$out = array();
	foreach ( $crumbs as $crumb ) {
		if ( is_array( $crumb ) && isset( $crumb['term_id'], $crumb['taxonomy'] ) && 'category' === $crumb['taxonomy'] ) {
			continue;
		}
		if ( is_array( $crumb ) && ! empty( $crumb['id'] ) && (int) $crumb['id'] === $post_id ) {
			foreach ( joeys_atlas_breadcrumb_trail( $post_id ) as $step ) {
				$out[] = array(
					'url'      => $step['url'],
					'text'     => joeys_atlas_crumb_text( $step['term'] ),
					'term_id'  => (int) $step['term']->term_id,
					'taxonomy' => 'category',
				);
			}
		}
		$out[] = $crumb;
	}
	return $out;
}
add_filter( 'wpseo_breadcrumb_links', 'joash_atlas_breadcrumb_links' );
