<?php
/**
 * Title: About me
 * Slug: joash-atlas/about
 * Categories: joash-atlas
 * Inserter: yes
 *
 * About text (edit it here; it is not read from the About Me page). The photo is the first image on
 * the About Me page. Without a published About Me page there is no photo and no button.
 *
 * @package joash-atlas
 */

$joash_atlas_img = joash_atlas_about_image();
$joash_atlas_url = joash_atlas_page_url( 'about-me' );
?>
<!-- wp:group {"align":"full","className":"band band--sky","backgroundColor":"sky","textColor":"ink","style":{"elements":{"link":{"color":{"text":"var:preset|color|ink"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull band band--sky has-ink-color has-sky-background-color has-text-color has-background has-link-color"><!-- wp:columns {"align":"wide","verticalAlignment":"center","className":"about"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center about">
<?php if ( $joash_atlas_img ) : ?>
<!-- wp:column {"verticalAlignment":"center","width":"25%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:25%"><!-- wp:image {<?php echo $joash_atlas_img['id'] ? '"id":' . (int) $joash_atlas_img['id'] . ',' : ''; ?>"lightbox":{"enabled":false},"sizeSlug":"large","linkDestination":"none","className":"about__photo"} -->
<figure class="wp-block-image size-large about__photo"><img src="<?php echo esc_url( $joash_atlas_img['url'] ); ?>" alt="<?php echo esc_attr( $joash_atlas_img['alt'] ); ?>"<?php echo $joash_atlas_img['id'] ? ' class="wp-image-' . (int) $joash_atlas_img['id'] . '"' : ''; ?>/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->
<?php endif; ?>

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'About me', 'joash-atlas' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Born and raised in South Africa, I’m based in Durban. I enjoy web development, 4×4 off-roading, photography, and exploring game reserves and attractions around KwaZulu-Natal.', 'joash-atlas' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'These days, this is where we share our road trips, game reserve visits and photos, along with the odd tech tip.', 'joash-atlas' ); ?></p>
<!-- /wp:paragraph -->
<?php if ( $joash_atlas_url ) : ?>

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $joash_atlas_url ); ?>"><?php esc_html_e( 'More about me', 'joash-atlas' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
