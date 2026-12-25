<?php
/**
 * Title: Page not found
 * Slug: joash-atlas/404-content
 * Categories: joash-atlas
 * Inserter: no
 *
 * @package joash-atlas
 */

$joash_atlas_text = sprintf(
	/* translators: %s: link to the home page. */
	esc_html__( 'This page doesn’t exist. Try a search, or go back to the %s.', 'joash-atlas' ),
	'<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'home page', 'joash-atlas' ) . '</a>'
);
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Looks like we took a wrong turn', 'joash-atlas' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo $joash_atlas_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","className":"search-form"} /-->
