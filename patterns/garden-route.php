<?php
/**
 * Title: Garden Route series
 * Slug: joash-atlas/garden-route
 * Categories: joash-atlas
 * Inserter: yes
 *
 * Posts in the "garden-route" category, oldest first, drawn as stops on a road.
 * Renders nothing if the category does not exist or has no posts. The class "atlas-section"
 * and the "atlasPick" key belong to the parent theme (inc/home.php).
 *
 * @package joash-atlas
 */

$joash_atlas_cat = joash_atlas_cat_id( 'garden-route' );
if ( ! $joash_atlas_cat ) {
	return;
}
$joash_atlas_query = array(
	'perPage'   => 8,
	'pages'     => 0,
	'offset'    => 0,
	'postType'  => 'post',
	'order'     => 'asc',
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
<!-- wp:group {"align":"full","className":"band band--ochre atlas-section","backgroundColor":"ochre","textColor":"ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull band band--ochre atlas-section has-ink-color has-ochre-background-color has-text-color has-background">
<?php echo joeys_atlas_section_head( __( 'Garden Route', 'joash-atlas' ), get_term_link( $joash_atlas_cat, 'category' ), __( 'All Garden Route posts', 'joash-atlas' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:query {"queryId":21,"query":<?php echo wp_json_encode( $joash_atlas_query ); ?>,"align":"wide","className":"route"} -->
<div class="wp-block-query alignwide route"><!-- wp:post-template {"className":"route__stops","layout":{"type":"grid","columnCount":4}} -->
<!-- wp:group {"className":"stop","layout":{"type":"default"}} -->
<div class="wp-block-group stop"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","sizeSlug":"medium_large","className":"card-photo"} /-->

<!-- wp:group {"className":"stop__body","layout":{"type":"default"}} -->
<div class="wp-block-group stop__body"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-date {"format":"j M Y"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
