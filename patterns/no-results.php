<?php
/**
 * Title: No posts found
 * Slug: joeys-atlas/no-results
 * Inserter: no
 * Description: In place of the parent's pattern with the same name, with this blog's own words.
 *
 * @package joash-atlas
 */

?>
<!-- wp:paragraph -->
<p><?php echo esc_html( is_search() ? __( 'No posts found. Try another search.', 'joash-atlas' ) : __( 'No posts here.', 'joash-atlas' ) ); ?></p>
<!-- /wp:paragraph -->
