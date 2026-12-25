<?php
/**
 * Title: GitHub heat map
 * Slug: joash-atlas/github-heatmap
 * Categories: joash-atlas
 * Keywords: github, contributions, footer
 * Description: GitHub contributions for the last year, linking to the profile. Shows nothing until the first fetch has worked.
 *
 * The Group's class "gh-heatmap" is the hook: inc/github.php renders the map in its place on the front end.
 * The paragraph inside only shows in the editor.
 *
 * @package joash-atlas
 */

?>
<!-- wp:group {"className":"gh-heatmap","layout":{"type":"default"}} -->
<div class="wp-block-group gh-heatmap"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><a href="<?php echo esc_url( 'https://github.com/' . joash_atlas_github_user() ); ?>">GitHub</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
