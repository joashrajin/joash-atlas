<?php
/**
 * Title: Footer links
 * Slug: joash-atlas/footer-links
 * Categories: joash-atlas
 * Inserter: no
 *
 * @package joash-atlas
 */

// Pages that do not exist, or are not public, have no address and are left out.
$joash_atlas_links = array_filter(
	array(
		array( __( 'All posts', 'joash-atlas' ), joash_atlas_page_url( 'blog' ) ),
		array( __( 'Projects', 'joash-atlas' ), home_url( '/#projects' ) ),
		array( __( 'Spotted', 'joash-atlas' ), joash_atlas_spotted_url() ),
		array( __( 'About Me', 'joash-atlas' ), joash_atlas_page_url( 'about-me' ) ),
		array( __( 'RSS feed', 'joash-atlas' ), get_feed_link() ),
	),
	function ( $joash_atlas_link ) {
		return '' !== $joash_atlas_link[1];
	}
);
?>
<!-- wp:list {"className":"site-footer__list"} -->
<ul class="wp-block-list site-footer__list">
<?php foreach ( $joash_atlas_links as $joash_atlas_link ) : ?>
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $joash_atlas_link[1] ); ?>"><?php echo esc_html( $joash_atlas_link[0] ); ?></a></li>
<!-- /wp:list-item -->
<?php endforeach; ?>
</ul>
<!-- /wp:list -->
