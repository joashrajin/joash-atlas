<?php
/**
 * The link with the parent theme, Joey's Atlas.
 *
 * WordPress keeps the name of the parent's folder in the "template" option and only sets it when a theme
 * is activated. Version 1 of this theme had no parent, so replacing its files with version 2 (or going
 * back) leaves the option wrong. The functions here keep it equal to the "Template" line in style.css.
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

const JOASH_ATLAS_PARENT = 'joeys-atlas';

/**
 * Whether this theme's files and its parent's are all there.
 *
 * This reads style.css because PHP can keep running a cached copy of this file for a few seconds after
 * the theme was taken back to version 1, which has no parent.
 *
 * @return bool
 */
function joash_atlas_has_parent() {
	return JOASH_ATLAS_PARENT === wp_get_theme( get_stylesheet() )->get( 'Template' ) && ! wp_get_theme( JOASH_ATLAS_PARENT )->errors();
}

/**
 * First request after an update from version 1: WordPress still takes this theme for its own parent, so
 * it does not load Joey's Atlas. Correct the option and load it here.
 */
function joash_atlas_connect_parent() {
	if ( get_option( 'template' ) !== get_option( 'stylesheet' ) || get_template() !== get_stylesheet() ) {
		return;
	}
	update_option( 'template', JOASH_ATLAS_PARENT );
	// When another request saved the option a moment earlier, this one still has the old value in memory.
	add_filter( 'pre_option_template', 'joash_atlas_parent_folder' );
	wp_set_template_globals();
	require_once get_template_directory() . '/functions.php';
}

/**
 * The parent theme's folder, for the rest of the request.
 *
 * @return string
 */
function joash_atlas_parent_folder() {
	return JOASH_ATLAS_PARENT;
}

/**
 * Going back to version 1 with a ZIP upload or WP-CLI: the files now in place name no parent, so Joey's
 * Atlas must not be loaded with them. Runs in the request that replaced the files.
 *
 * @param WP_Upgrader $upgrader Upgrader.
 * @param array       $extra    What was updated.
 */
function joash_atlas_check_template( $upgrader, $extra = array() ) {
	if ( ! isset( $extra['type'] ) || 'theme' !== $extra['type'] ) {
		return;
	}
	$folder = (string) get_option( 'stylesheet' );
	wp_get_theme( $folder )->cache_delete();
	$theme = wp_get_theme( $folder );
	if ( $theme->exists() && ! $theme->get( 'Template' ) && JOASH_ATLAS_PARENT === get_option( 'template' ) ) {
		update_option( 'template', $folder );
	}
}
add_action( 'upgrader_process_complete', 'joash_atlas_check_template', 20, 2 );

/**
 * Without the parent theme there are no templates, and every page would be an empty 200 response.
 */
function joash_atlas_parent_missing() {
	add_action( 'template_redirect', 'joash_atlas_parent_missing_page', 0 );
	add_action( 'admin_notices', 'joash_atlas_parent_missing_notice' );
	// Opening Appearance > Themes would otherwise switch the site to a default theme.
	add_filter( 'validate_current_theme', '__return_false' );
	// The patterns call functions that are not loaded now, and the editor would stop with a fatal error.
	remove_action( 'init', '_register_theme_block_patterns' );
}

/**
 * A "try again later" page, so search engines keep the site's pages.
 */
function joash_atlas_parent_missing_page() {
	if ( is_feed() || is_robots() || is_favicon() ) {
		return;
	}
	if ( ! headers_sent() ) {
		header( 'Retry-After: 600' );
	}
	$text = __( 'This site is being updated. Please try again in a few minutes.', 'joash-atlas' );
	if ( current_user_can( 'install_themes' ) ) {
		$text = joash_atlas_parent_missing_text();
	}
	wp_die( esc_html( $text ), esc_html( get_bloginfo( 'name' ) ), array( 'response' => 503 ) );
}

/**
 * The same problem, explained in the dashboard.
 */
function joash_atlas_parent_missing_notice() {
	if ( current_user_can( 'install_themes' ) ) {
		wp_admin_notice( esc_html( joash_atlas_parent_missing_text() ), array( 'type' => 'error' ) );
	}
}

/**
 * What to do about a missing parent theme.
 *
 * @return string
 */
function joash_atlas_parent_missing_text() {
	return __( 'Joash Atlas needs its parent theme, Joey\'s Atlas. Visitors see an "updating" page until you upload it under Appearance > Themes > Add Theme (folder name "joeys-atlas").', 'joash-atlas' );
}
