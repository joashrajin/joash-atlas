<?php
/**
 * Only for the moment in which version 2 takes the place of version 1.
 *
 * PHP can keep version 1's functions.php in its cache for some seconds after the files were replaced. That
 * file loads every file in this folder, which are version 2's by then, and they declare some of the same
 * functions. This one comes first in the alphabet: it clears the cache and asks the visitor to try again.
 * Version 2 never loads it. It can go in a later version.
 *
 * If this file was left behind when version 1's files were put back over version 2's, it does nothing:
 * functions.php on the disk is version 1's then.
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'joash_atlas_setup' ) && false === strpos( (string) file_get_contents( dirname( __DIR__ ) . '/functions.php' ), 'function joash_atlas_setup' ) ) {
	if ( function_exists( 'opcache_invalidate' ) ) {
		foreach ( array( dirname( __DIR__ ) . '/*.php', __DIR__ . '/*.php', dirname( __DIR__ ) . '/patterns/*.php' ) as $joash_atlas_files ) {
			foreach ( (array) glob( $joash_atlas_files ) as $joash_atlas_file ) {
				opcache_invalidate( $joash_atlas_file, true );
			}
		}
	}
	if ( ! ( defined( 'WP_CLI' ) && WP_CLI ) && ! wp_doing_cron() ) {
		status_header( 503 );
		header( 'Retry-After: 5' );
		nocache_headers();
		exit( 'This site is being updated. Please try again in a moment.' );
	}
}
