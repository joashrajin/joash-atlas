<?php
/**
 * Title: Spotted strip
 * Slug: joash-atlas/spotted-strip
 * Categories: joash-atlas
 * Inserter: yes
 *
 * Home page band: the six animals with the most photos, one photo each, linking to the
 * Spotted page. Rendered by joash_atlas_spotted_groups() in inc/spotted.php on every request.
 * Renders nothing until a published page with the slug "spotted" exists.
 * Pick a tile photo with the 'joash_atlas_spotted_featured' filter (animal slug => attachment ID).
 *
 * @package joash-atlas
 */

?>
<!-- wp:group {"align":"full","className":"band spotted-strip joash-atlas-spotted-strip","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull band spotted-strip joash-atlas-spotted-strip"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Spotted', 'joash-atlas' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
