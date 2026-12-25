<?php
/**
 * Title: Projects
 * Slug: joash-atlas/projects
 * Categories: joash-atlas
 * Inserter: yes
 *
 * Joash's Spacefast side projects. Edit the list below to add or change a project.
 *
 * @package joash-atlas
 */

$joash_atlas_projects = array(
	array(
		'name' => 'DJ Deck',
		'url'  => 'https://dj-deck.space.fast/',
		'img'  => 'dj-deck.webp',
		'alt'  => __( 'Screenshot of DJ Deck showing two decks with waveforms, jog wheels and a mixer', 'joash-atlas' ),
		'line' => __( 'A two-deck DJ console that runs in the browser.', 'joash-atlas' ),
	),
	array(
		'name' => 'HealthyCare Tracker',
		'url'  => 'https://healthycare-tracker.space.fast/',
		'img'  => 'healthycare-tracker.webp',
		'alt'  => __( 'Screenshot of HealthyCare Tracker showing a searchable list of products with Clicks and Dis-Chem prices', 'joash-atlas' ),
		'line' => __( 'Discovery Vitality HealthyCare prices at Clicks and Dis-Chem, updated daily.', 'joash-atlas' ),
	),
	array(
		'name' => 'Galaxy',
		'url'  => 'https://galaxy.space.fast/',
		'img'  => 'galaxy.webp',
		'alt'  => __( 'Screenshot of Galaxy showing the Milky Way as a spiral of stars with catalogue controls', 'joash-atlas' ),
		'line' => __( 'An interactive galaxy atlas, built with Google AI Studio.', 'joash-atlas' ),
	),
	array(
		'name' => 'Podcast',
		'url'  => 'https://podcast.space.fast/',
		'img'  => 'podcast.webp',
		'alt'  => __( 'Screenshot of Podcast showing a field to paste a link and find its RSS feed', 'joash-atlas' ),
		'line' => __( 'Finds the RSS feed for a podcast, YouTube channel or website. Built for Pocket Casts support.', 'joash-atlas' ),
	),
);
?>
<!-- wp:group {"align":"full","anchor":"projects","className":"band band--projects","layout":{"type":"constrained"}} -->
<div id="projects" class="wp-block-group alignfull band band--projects">
<?php echo joeys_atlas_section_head( __( 'Projects', 'joash-atlas' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:group {"align":"wide","className":"projects","layout":{"type":"grid","columnCount":4}} -->
<div class="wp-block-group alignwide projects">
<?php foreach ( $joash_atlas_projects as $joash_atlas_p ) : ?>
<!-- wp:group {"className":"project","layout":{"type":"default"}} -->
<div class="wp-block-group project"><!-- wp:image {"lightbox":{"enabled":false},"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"project__shot"} -->
<figure class="wp-block-image size-full project__shot"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/' . $joash_atlas_p['img'] ) ); ?>" alt="<?php echo esc_attr( $joash_atlas_p['alt'] ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"project__name","fontSize":"large"} -->
<h3 class="wp-block-heading project__name has-large-font-size"><a href="<?php echo esc_url( $joash_atlas_p['url'] ); ?>"><?php echo esc_html( $joash_atlas_p['name'] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"project__line"} -->
<p class="project__line"><?php echo esc_html( $joash_atlas_p['line'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"project__domain"} -->
<p class="project__domain"><?php echo esc_html( wp_parse_url( $joash_atlas_p['url'], PHP_URL_HOST ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
