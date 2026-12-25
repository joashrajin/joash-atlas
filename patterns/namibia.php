<?php
/**
 * Title: Namibia
 * Slug: joash-atlas/namibia
 * Categories: joash-atlas
 * Inserter: yes
 *
 * The newest post in the "namibia" category (other than the latest post).
 * Renders nothing if the category does not exist or has nothing new to show. The class "atlas-section"
 * and the "atlasPick" key belong to the parent theme (inc/home.php).
 *
 * @package joash-atlas
 */

$joash_atlas_cat = joash_atlas_cat_id( 'namibia' );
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
<!-- wp:group {"align":"full","className":"band band--night atlas-section","backgroundColor":"night","textColor":"paper","style":{"elements":{"link":{"color":{"text":"var:preset|color|paper"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull band band--night atlas-section has-paper-color has-night-background-color has-text-color has-background has-link-color">
<?php echo joeys_atlas_section_head( __( 'Namibia', 'joash-atlas' ), get_term_link( $joash_atlas_cat, 'category' ), __( 'All Namibia posts', 'joash-atlas' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:query {"queryId":31,"query":<?php echo wp_json_encode( $joash_atlas_query ); ?>,"align":"wide","className":"feature"} -->
<div class="wp-block-query alignwide feature"><!-- wp:post-template -->
<!-- wp:columns {"verticalAlignment":"center","className":"feature__cols"} -->
<div class="wp-block-columns are-vertically-aligned-center feature__cols"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"excerptLength":30} /-->

<!-- wp:read-more {"content":"Read post","className":"is-button is-button--paper"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"large","className":"card-photo"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
