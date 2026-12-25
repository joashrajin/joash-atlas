<?php
/**
 * Things only joash.blog needs: the About page, the byline link and a few front-end switches.
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version of this child theme, for asset URLs and stored copies.
 *
 * @return string
 */
function joash_atlas_version() {
	return (string) wp_get_theme( get_stylesheet() )->get( 'Version' );
}

/**
 * Print the stylesheets of this theme's features inline, like the parent's.
 *
 * @param string[] $handles Style handles.
 * @return string[]
 */
function joash_atlas_feature_styles( $handles ) {
	return array_merge( (array) $handles, array( 'joash-atlas-spotted', 'joash-atlas-where-was-this', 'joash-atlas-github' ) );
}
add_filter( 'joeys_atlas_feature_styles', 'joash_atlas_feature_styles' );

/**
 * Category for this theme's own patterns.
 */
function joash_atlas_pattern_category() {
	register_block_pattern_category( 'joash-atlas', array( 'label' => __( 'Joash Atlas', 'joash-atlas' ) ) );
}
add_action( 'init', 'joash_atlas_pattern_category' );

/**
 * A top-level page that every visitor can open, or null. Drafts, private pages, pages with a password
 * and files in the Media Library that happen to have the same slug do not count.
 *
 * @param string $slug Page slug.
 * @return WP_Post|null
 */
function joash_atlas_page( $slug ) {
	$pages = get_posts(
		array(
			'post_type'    => 'page',
			'name'         => $slug,
			'post_parent'  => 0,
			'post_status'  => 'publish',
			'has_password' => false,
			'numberposts'  => 1,
		)
	);
	return $pages ? $pages[0] : null;
}

/**
 * Address of such a page.
 *
 * @param string $slug Page slug.
 * @return string Empty when there is no such page.
 */
function joash_atlas_page_url( $slug ) {
	$page = joash_atlas_page( $slug );
	return $page ? (string) get_permalink( $page ) : '';
}

/**
 * The About page, or null.
 *
 * @return WP_Post|null
 */
function joash_atlas_about_page() {
	return joash_atlas_page( 'about-me' );
}

/**
 * "All posts" links go to the Blog page.
 *
 * @param string $url The parent theme's choice.
 * @return string
 */
function joash_atlas_posts_url( $url = '' ) {
	$blog = joash_atlas_page_url( 'blog' );
	return $blog ? $blog : $url;
}
add_filter( 'joeys_atlas_posts_url', 'joash_atlas_posts_url' );

/**
 * Dates: "4 Dec 2026" in lists and comments and "4 December 2026" on the post being viewed, whatever
 * format is set under Settings > General. A date block with a format of its own keeps it.
 *
 * @param array $block Block to be rendered.
 * @return array
 */
function joash_atlas_date_format( $block ) {
	$name = isset( $block['blockName'] ) ? $block['blockName'] : '';
	if ( ! in_array( $name, array( 'core/post-date', 'core/comment-date' ), true ) || ! empty( $block['attrs']['format'] ) ) {
		return $block;
	}
	$viewed = 'core/post-date' === $name && is_singular() && get_the_ID() === get_queried_object_id();

	$block['attrs']['format'] = $viewed ? 'j F Y' : 'j M Y';
	return $block;
}
add_filter( 'render_block_data', 'joash_atlas_date_format' );

/**
 * Spacing: joash.blog uses the standard gap (theme.json) in these parts of the parent theme's patterns,
 * not the gap that the patterns set.
 *
 * @param array $block Block to be rendered.
 * @return array
 */
function joash_atlas_standard_gap( $block ) {
	$parts = array( 'section-head', 'latest__cols', 'latest__actions', 'entry-meta', 'entry-meta__by', 'post-nav__row' );
	if ( isset( $block['attrs']['className'], $block['attrs']['style']['spacing']['blockGap'] ) && in_array( $block['attrs']['className'], $parts, true ) ) {
		unset( $block['attrs']['style']['spacing']['blockGap'] );
	}
	return $block;
}
add_filter( 'render_block_data', 'joash_atlas_standard_gap' );

/**
 * Whether the author has hidden a block: everywhere, or at every screen size.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function joash_atlas_block_hidden( $block ) {
	$visible = isset( $block['attrs']['metadata']['blockVisibility'] ) ? $block['attrs']['metadata']['blockVisibility'] : null;
	if ( is_array( $visible ) && isset( $visible['viewport'] ) ) {
		return count( array_keys( (array) $visible['viewport'], false, true ) ) >= 3; // Mobile, tablet and desktop.
	}
	return false === $visible;
}

/**
 * The first image on the About page, or null.
 *
 * @return array|null { url, alt, id }
 */
function joash_atlas_about_image() {
	$page = joash_atlas_about_page();
	return $page ? joash_atlas_first_image( parse_blocks( $page->post_content ) ) : null;
}

/**
 * The first image block in a block tree, or null.
 *
 * @param array $blocks Parsed blocks.
 * @return array|null { url, alt, id }
 */
function joash_atlas_first_image( $blocks ) {
	foreach ( $blocks as $block ) {
		if ( joash_atlas_block_hidden( $block ) ) {
			continue;
		}
		if ( 'core/image' === $block['blockName'] ) {
			$p = new WP_HTML_Tag_Processor( $block['innerHTML'] );
			if ( $p->next_tag( 'img' ) && $p->get_attribute( 'src' ) ) {
				return array(
					'url' => (string) $p->get_attribute( 'src' ),
					'alt' => (string) $p->get_attribute( 'alt' ),
					'id'  => isset( $block['attrs']['id'] ) ? (int) $block['attrs']['id'] : 0,
				);
			}
		}
		$image = joash_atlas_first_image( $block['innerBlocks'] );
		if ( $image ) {
			return $image;
		}
	}
	return null;
}

/**
 * Byline: the author's name links to the About page with rel="author". The author archive is
 * noindexed, so it is not the link target (an editor-set "Link to author archive" is repointed too).
 * Only when the post's author is the About page's author; otherwise the name is left as it is.
 *
 * @param string        $html     Block output.
 * @param array         $block    Parsed block.
 * @param WP_Block|null $instance Block instance.
 * @return string
 */
function joash_atlas_byline_link( $html, $block, $instance = null ) {
	$post_id = ( $instance instanceof WP_Block && ! empty( $instance->context['postId'] ) ) ? (int) $instance->context['postId'] : get_the_ID();
	$about   = joash_atlas_about_page();
	if ( ! $post_id || ! $about || '' === trim( wp_strip_all_tags( $html ) ) || (int) get_post_field( 'post_author', $post_id ) !== (int) $about->post_author ) {
		return $html;
	}
	$url = (string) get_permalink( $about );
	$p   = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag( 'a' ) ) {
		$p->set_attribute( 'href', $url );
		$rel = preg_split( '/\s+/', trim( (string) $p->get_attribute( 'rel' ) ), -1, PREG_SPLIT_NO_EMPTY );
		if ( ! in_array( 'author', $rel, true ) ) {
			$rel[] = 'author';
		}
		$p->set_attribute( 'rel', implode( ' ', $rel ) );
		return $p->get_updated_html();
	}
	$out = preg_replace_callback(
		'#^(\s*<div\b[^>]*>)(.*)(</div>\s*)$#s',
		function ( $m ) use ( $url ) {
			return $m[1] . '<a class="wp-block-post-author-name__link" href="' . esc_url( $url ) . '" rel="author">' . $m[2] . '</a>' . $m[3];
		},
		$html,
		1
	);
	return is_string( $out ) ? $out : $html;
}
add_filter( 'render_block_core/post-author-name', 'joash_atlas_byline_link', 10, 3 );

/**
 * One lightbox only. Older galleries also carry the CoBlocks lightbox, which opens on the
 * same click as the core image lightbox. In some browsers (Firefox) both open and visitors
 * have to close the photo twice. The core lightbox (with gallery navigation) stays, so stop
 * loading the CoBlocks viewer on the front end. The CoBlocks plugin itself stays active.
 */
function joash_atlas_single_lightbox() {
	wp_dequeue_script( 'coblocks-lightbox' );
	wp_dequeue_style( 'coblocks-lightbox' );
}
add_action( 'wp_enqueue_scripts', 'joash_atlas_single_lightbox', 100 );
add_action( 'wp_print_footer_scripts', 'joash_atlas_single_lightbox', 1 );

/**
 * No sticky ad bar at the bottom of the screen. It leaves a close button over the text
 * even when no ad fills it. Jetpack has no setting for this placement, only this filter.
 */
add_filter( 'wordads_iponweb_bottom_sticky_ad_disable', '__return_true' );

/**
 * Logged-out visitors do not need the admin icon font. Share buttons use Jetpack's own icon font.
 */
function joash_atlas_dequeue_dashicons() {
	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
	}
}
add_action( 'wp_enqueue_scripts', 'joash_atlas_dequeue_dashicons', 100 );

/**
 * Category ID by slug, or 0 when the category does not exist or has no posts.
 *
 * @param string $slug Category slug.
 * @return int
 */
function joash_atlas_cat_id( $slug ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	return ( $term instanceof WP_Term && $term->count > 0 ) ? (int) $term->term_id : 0;
}

/**
 * Keep srcset lists at 2048px wide or less. The image CDN adds the original (4000 to 6000px)
 * and extra 3000px entries; no layout in the theme draws a photo wider than 1360px.
 *
 * @param array|false $sources Srcset sources keyed by width.
 * @return array|false
 */
function joash_atlas_srcset_cap( $sources ) {
	if ( ! is_array( $sources ) || count( $sources ) < 2 ) {
		return $sources;
	}
	$kept = array_filter(
		$sources,
		function ( $source ) {
			return ! ( isset( $source['descriptor'], $source['value'] ) && 'w' === $source['descriptor'] && (int) $source['value'] > 2048 );
		}
	);
	return $kept ? $kept : $sources;
}
add_filter( 'wp_calculate_image_srcset', 'joash_atlas_srcset_cap', 99999 );

/**
 * Project screenshots (960x540) and the About photo sit far down the home page:
 * give them dimensions and load them lazily.
 *
 * @param string $html  Block output.
 * @param array  $block Parsed block.
 * @return string
 */
function joash_atlas_lazy_images( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	$shot  = false !== strpos( $class, 'project__shot' );
	if ( ! $shot && false === strpos( $class, 'about__photo' ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag( 'img' ) ) {
		if ( $shot ) {
			$p->set_attribute( 'width', '960' );
			$p->set_attribute( 'height', '540' );
		} elseif ( ! empty( $block['attrs']['id'] ) ) {
			$src = wp_get_attachment_image_src( (int) $block['attrs']['id'], 'large' );
			if ( $src ) {
				$p->set_attribute( 'width', (string) (int) $src[1] );
				$p->set_attribute( 'height', (string) (int) $src[2] );
			}
		}
		$p->set_attribute( 'loading', 'lazy' );
		$p->set_attribute( 'decoding', 'async' );
	}
	return $p->get_updated_html();
}
add_filter( 'render_block_core/image', 'joash_atlas_lazy_images', 10, 2 );
