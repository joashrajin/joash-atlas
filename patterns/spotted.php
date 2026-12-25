<?php
/**
 * Title: Spotted
 * Slug: joash-atlas/spotted
 * Categories: joash-atlas
 * Inserter: yes
 *
 * Browse the animals in the blog's photos: filter links with counts, a Wild / Museum switch
 * and a grid of photos that link to the same photo in its post. The content is rendered by
 * joash_atlas_spotted_groups() in inc/spotted.php on every request, so it stays current.
 * Used by templates/page-spotted.html (the page with the slug "spotted").
 *
 * @package joash-atlas
 */

?>
<!-- wp:group {"align":"wide","className":"spotted joash-atlas-spotted","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide spotted joash-atlas-spotted"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Spotted', 'joash-atlas' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
