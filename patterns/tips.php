<?php
/**
 * Title: Tips
 * Slug: joash-atlas/tips
 * Categories: joash-atlas
 * Inserter: yes
 *
 * The newest post in the "travel" (Travel Tips) category (other than the latest post).
 * Renders nothing if the category does not exist or has nothing new to show. The class "atlas-section"
 * and the "atlasPick" key belong to the parent theme (inc/home.php).
 *
 * @package joash-atlas
 */

$joash_atlas_cat = joash_atlas_cat_id( 'travel' );
if ( ! $joash_atlas_cat ) {
	return;
}
$joash_atlas_query = array(
	'perPage'   => 1,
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
	'atlasPick' => 'own',
	'taxQuery'  => array( 'category' => array( $joash_atlas_cat ) ),
);
?>
<!-- wp:group {"align":"full","className":"band band--teal atlas-section","backgroundColor":"teal","textColor":"paper","style":{"elements":{"link":{"color":{"text":"var:preset|color|paper"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull band band--teal atlas-section has-paper-color has-teal-background-color has-text-color has-background has-link-color">
<?php echo joeys_atlas_section_head( __( 'Tips', 'joash-atlas' ), get_term_link( $joash_atlas_cat, 'category' ), __( 'All travel tips', 'joash-atlas' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:query {"queryId":51,"query":<?php echo wp_json_encode( $joash_atlas_query ); ?>,"align":"wide","className":"tip"} -->
<div class="wp-block-query alignwide tip"><!-- wp:post-template -->
<!-- wp:columns {"verticalAlignment":"center","className":"tip__card"} -->
<div class="wp-block-columns are-vertically-aligned-center tip__card"><!-- wp:column {"verticalAlignment":"center","width":"33.33%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:33.33%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","sizeSlug":"medium_large","className":"card-photo"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"66.66%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%"><!-- wp:post-date {"format":"j M Y"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"excerptLength":36} /-->

<!-- wp:read-more {"content":"Read post","className":"is-button"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
