<?php
/**
 * Loads the parts of the child theme.
 *
 * WordPress runs this file before the parent theme's functions.php, so call the parent's functions
 * only inside hooks and patterns.
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/parent.php';

if ( joash_atlas_has_parent() ) {
	foreach ( array( 'site', 'photo-index', 'spotted', 'where-was-this', 'github', 'seo' ) as $joash_atlas_file ) {
		require_once __DIR__ . '/inc/' . $joash_atlas_file . '.php';
	}
	unset( $joash_atlas_file );
	joash_atlas_connect_parent();
} else {
	joash_atlas_parent_missing();
}
