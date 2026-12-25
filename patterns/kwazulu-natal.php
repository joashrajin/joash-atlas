<?php
/**
 * Title: KwaZulu-Natal
 * Slug: joash-atlas/kwazulu-natal
 * Categories: joash-atlas
 * Inserter: yes
 *
 * Up to three posts from the "kwazulu-natal" category that are not already shown
 * in another section. Renders nothing if the category does not exist or every post in it is
 * already shown. The class "atlas-section" and the "atlasPick" key belong to the parent theme
 * (inc/home.php).
 *
 * @package joash-atlas
 */

$joash_atlas_cat = joash_atlas_cat_id( 'kwazulu-natal' );
if ( ! $joash_atlas_cat ) {
	return;
}
$joash_atlas_query = array(
	'perPage'   => 3,
	'pages'     => 0,
	'offset'    => 0,
	'postType'  => 'post',
	'order'     => 'desc',
	'orderBy'   => 'date',
	'author'    => '',
	'search'    => '',
	'exclude'   => array(),
	'sticky'    => '',
	'inherit'   => false,
	'atlasPick' => 'rest',
	'taxQuery'  => array( 'category' => array( $joash_atlas_cat ) ),
);
?>
<!-- wp:group {"align":"full","className":"band atlas-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull band atlas-section">
<?php echo joeys_atlas_section_head( __( 'KwaZulu-Natal', 'joash-atlas' ), get_term_link( $joash_atlas_cat, 'category' ), __( 'All KwaZulu-Natal posts', 'joash-atlas' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:query {"queryId":41,"query":<?php echo wp_json_encode( $joash_atlas_query ); ?>,"align":"wide","className":"mosaic"} -->
<div class="wp-block-query alignwide mosaic"><!-- wp:post-template {"className":"cards mosaic__grid","layout":{"type":"grid","columnCount":2}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","sizeSlug":"large","className":"card-photo"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-date {"format":"j M Y"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
