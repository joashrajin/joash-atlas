<?php
/**
 * GitHub contribution heat map for the footer.
 *
 * One remote request: https://github.com/users/{user}/contributions (public HTML, no auth),
 * made only from WP-Cron, never while a page is being rendered. The parsed result is kept in a
 * 12-hour transient, and the last good copy in an option, so a GitHub outage never blanks the footer.
 * Nothing is shown until the first fetch has worked.
 *
 * Markup: the "GitHub heat map" pattern is a Group block with the class "gh-heatmap".
 * joash_atlas_github_block() swaps it for the map when the page is rendered, so it stays
 * current even if the footer is saved in the Site Editor.
 *
 * Refresh by hand: wp cron event run joash_atlas_github_refresh
 *
 * @package joash-atlas
 */

defined( 'ABSPATH' ) || exit;

/**
 * GitHub username, from the 'joash_atlas_github_user' filter. Empty if the name is not valid.
 *
 * @return string
 */
function joash_atlas_github_user() {
	$user = (string) apply_filters( 'joash_atlas_github_user', 'joashrajin' );
	return preg_match( '/^[A-Za-z0-9](?:[A-Za-z0-9]|-(?=[A-Za-z0-9])){0,38}$/', $user ) ? $user : '';
}

/**
 * Transient name for a user.
 *
 * @param string $user GitHub username.
 * @return string
 */
function joash_atlas_github_key( $user ) {
	return 'joash_atlas_github_' . md5( strtolower( $user ) );
}

/**
 * Whether a string is a real YYYY-MM-DD date.
 *
 * @param mixed $date Value to check.
 * @return bool
 */
function joash_atlas_github_is_date( $date ) {
	if ( ! is_string( $date ) || ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m ) ) {
		return false;
	}
	return checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
}

/**
 * Parse the contributions HTML.
 *
 * Day cells: <td data-date="YYYY-MM-DD" data-level="0-4" id="...">.
 * Counts: <tool-tip for="{cell id}">3 contributions on November 21st.</tool-tip>.
 * Total: "4,033 contributions in the last year".
 *
 * @param string $html Response body.
 * @return array|null { total: int, days: array<string, int[]> (date => [level, count]) }, or null if it does not look right.
 */
function joash_atlas_github_parse( $html ) {
	if ( ! is_string( $html ) || '' === $html || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return null;
	}
	$cells  = array();
	$counts = array();
	$p      = new WP_HTML_Tag_Processor( $html );
	while ( $p->next_tag() ) {
		$tag = $p->get_tag();
		if ( 'TD' === $tag ) {
			$date  = $p->get_attribute( 'data-date' );
			$level = $p->get_attribute( 'data-level' );
			if ( ! joash_atlas_github_is_date( $date ) || ! is_string( $level ) || ! preg_match( '/^[0-4]$/', $level ) ) {
				continue;
			}
			$id             = $p->get_attribute( 'id' );
			$cells[ $date ] = array( (int) $level, is_string( $id ) ? $id : '' );
		} elseif ( 'TOOL-TIP' === $tag ) {
			$for = $p->get_attribute( 'for' );
			if ( is_string( $for ) && '' !== $for && $p->next_token() && '#text' === $p->get_token_type() ) {
				$text           = (string) $p->get_modifiable_text();
				$counts[ $for ] = preg_match( '/^\s*([\d,]+)\s+contributions?\b/i', $text, $m ) ? (int) str_replace( ',', '', $m[1] ) : 0;
			}
		}
	}
	if ( count( $cells ) < 300 ) {
		return null;
	}
	ksort( $cells );
	$cells = array_slice( $cells, -371, null, true );
	$days  = array();
	$sum   = 0;
	foreach ( $cells as $date => $cell ) {
		$count         = isset( $counts[ $cell[1] ] ) ? min( 100000, max( 0, (int) $counts[ $cell[1] ] ) ) : 0;
		$days[ $date ] = array( $cell[0], $count );
		$sum          += $count;
	}
	$total = $sum;
	if ( preg_match( '/([\d,]+)\s+contributions?\s+in\s+the\s+last\s+year/i', $html, $m ) ) {
		$total = (int) str_replace( ',', '', $m[1] );
	}
	return array(
		'total' => max( 0, min( 10000000, $total ) ),
		'days'  => $days,
	);
}

/**
 * Cron callback: fetch, parse and cache. On failure the last good copy stays, and the next try is in an hour.
 */
function joash_atlas_github_refresh() {
	$user = joash_atlas_github_user();
	if ( '' === $user ) {
		return;
	}
	$response = wp_remote_get(
		'https://github.com/users/' . rawurlencode( $user ) . '/contributions',
		array(
			'timeout'             => 5,
			'redirection'         => 2,
			'user-agent'          => 'joash-atlas-theme',
			'limit_response_size' => 2 * MB_IN_BYTES,
			'headers'             => array( 'Accept' => 'text/html' ),
		)
	);
	$data     = null;
	if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
		$data = joash_atlas_github_parse( wp_remote_retrieve_body( $response ) );
	}
	if ( $data ) {
		$data['user'] = $user;
		$data['time'] = time();
		set_transient( joash_atlas_github_key( $user ), $data, 12 * HOUR_IN_SECONDS );
		update_option( 'joash_atlas_github', $data, false );
		return;
	}
	// An empty array marks "tried, keep the last good copy" so pages do not queue another fetch for an hour.
	set_transient( joash_atlas_github_key( $user ), array(), HOUR_IN_SECONDS );
}
add_action( 'joash_atlas_github_refresh', 'joash_atlas_github_refresh' );
add_action( 'joash_atlas_github_refresh_now', 'joash_atlas_github_refresh' );

/**
 * Whether this theme is the active one (not only being previewed in the Customizer or the Site Editor).
 *
 * @return bool
 */
function joash_atlas_github_active() {
	return get_option( 'stylesheet' ) === get_stylesheet() && ! is_customize_preview();
}

/**
 * Daily refresh. The 12-hour transient running out also queues a single refresh (see joash_atlas_github_data()).
 */
function joash_atlas_github_schedule() {
	if ( joash_atlas_github_active() && ! wp_next_scheduled( 'joash_atlas_github_refresh' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'joash_atlas_github_refresh' );
	}
}
add_action( 'init', 'joash_atlas_github_schedule' );
add_action( 'after_switch_theme', 'joash_atlas_github_schedule' );

/**
 * Stop the refreshes when the theme is switched off, and remove the stored copy.
 */
function joash_atlas_github_unschedule() {
	wp_clear_scheduled_hook( 'joash_atlas_github_refresh' );
	wp_clear_scheduled_hook( 'joash_atlas_github_refresh_now' );
	$user = joash_atlas_github_user();
	if ( '' !== $user ) {
		delete_transient( joash_atlas_github_key( $user ) );
	}
	delete_option( 'joash_atlas_github' );
}
add_action( 'switch_theme', 'joash_atlas_github_unschedule' );

/**
 * Cached data for the current user, or null. Never fetches: with no fresh cache it queues one WP-Cron run.
 * A copy more than 14 days old is not shown, so a fetch that keeps failing never leaves a stale map up.
 *
 * @param string $user GitHub username.
 * @return array|null
 */
function joash_atlas_github_data( $user ) {
	$data = get_transient( joash_atlas_github_key( $user ) );
	if ( false === $data && joash_atlas_github_active() && ! wp_next_scheduled( 'joash_atlas_github_refresh_now' ) ) {
		wp_schedule_single_event( time(), 'joash_atlas_github_refresh_now' );
	}
	if ( ! is_array( $data ) || empty( $data['days'] ) ) {
		$data = get_option( 'joash_atlas_github' );
	}
	if ( ! is_array( $data ) || empty( $data['days'] ) || ! is_array( $data['days'] ) || ! isset( $data['user'] ) || $data['user'] !== $user ) {
		return null;
	}
	if ( empty( $data['time'] ) || time() - (int) $data['time'] > 14 * DAY_IN_SECONDS ) {
		return null;
	}
	return $data;
}

/**
 * Heat map markup: an aria-hidden SVG (one square per day, weeks as columns, Sunday on top)
 * and one mono line, inside a link to the profile.
 *
 * @param array  $data  Parsed data.
 * @param string $user  GitHub username.
 * @param string $class Classes for the wrapper.
 * @param string $style Inline style of the wrapper (from the block).
 * @return string
 */
function joash_atlas_github_markup( $data, $user, $class = 'gh-heatmap', $style = '' ) {
	$days = array();
	foreach ( (array) $data['days'] as $date => $day ) {
		if ( joash_atlas_github_is_date( $date ) && is_array( $day ) ) {
			$days[ $date ] = min( 4, max( 0, (int) reset( $day ) ) );
		}
	}
	if ( ! $days ) {
		return '';
	}
	ksort( $days );
	$start = strtotime( array_key_first( $days ) . ' 00:00:00 UTC' );
	$shift = (int) gmdate( 'w', $start );
	$cells = array();
	foreach ( $days as $date => $level ) {
		$i       = (int) round( ( strtotime( $date . ' 00:00:00 UTC' ) - $start ) / DAY_IN_SECONDS ) + $shift;
		$cells[] = array( intdiv( $i, 7 ), $i % 7, $level );
	}
	$last  = end( $cells );
	$first = max( 0, $last[0] - 52 );
	$weeks = $last[0] - $first + 1;
	// One path per level keeps the markup small (about 6 KB instead of 24 KB of rects). Each day is a
	// 6px square drawn with a 4px round-joined stroke: a 10px square with 2px rounded corners.
	$paths = array_fill( 0, 5, '' );
	foreach ( $cells as $cell ) {
		if ( $cell[0] < $first ) {
			continue;
		}
		$paths[ $cell[2] ] .= sprintf( 'M%d %dh6v6h-6z', ( $cell[0] - $first ) * 12 + 2, $cell[1] * 12 + 2 );
	}
	$rects = '';
	foreach ( $paths as $level => $d ) {
		if ( '' !== $d ) {
			$rects .= '<path class="l' . $level . '" d="' . $d . '"/>';
		}
	}
	$total = max( 0, (int) $data['total'] );
	/* translators: %s: number of contributions on GitHub. */
	$line  = sprintf( _n( '%s contribution in the last year', '%s contributions in the last year', $total, 'joash-atlas' ), number_format_i18n( $total ) );
	$width = $weeks * 12 - 2;

	return sprintf(
		'<div class="%1$s"%2$s><a class="gh-heatmap__link" href="%3$s" aria-label="%4$s"><span class="gh-heatmap__map"><svg viewBox="0 0 %5$d 82" width="%5$d" height="82" style="--weeks:%6$d" fill="currentColor" stroke="currentColor" stroke-width="4" stroke-linejoin="round" aria-hidden="true" focusable="false">%7$s</svg></span><span class="gh-heatmap__line"><span class="gh-heatmap__name">GitHub</span> <span class="gh-heatmap__total">%8$s</span></span></a></div>',
		esc_attr( $class ),
		$style ? ' style="' . esc_attr( $style ) . '"' : '',
		esc_url( 'https://github.com/' . $user ),
		/* translators: %s: e.g. "4,033 contributions in the last year". */
		esc_attr( sprintf( __( 'GitHub: %s', 'joash-atlas' ), $line ) ),
		$width,
		$weeks,
		$rects,
		esc_html( $line )
	);
}

/**
 * Render the heat map in place of the pattern's Group block (class "gh-heatmap").
 * Outputs nothing until data exists. Loads the feature CSS only when the map is shown.
 *
 * @param string $html  Block output.
 * @param array  $block Parsed block.
 * @return string
 */
function joash_atlas_github_block( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( ! preg_match( '/(^|\s)gh-heatmap(\s|$)/', $class ) ) {
		return $html;
	}
	$user = joash_atlas_github_user();
	$data = '' === $user ? null : joash_atlas_github_data( $user );
	if ( ! $data ) {
		return '';
	}
	$wrap  = 'gh-heatmap';
	$style = '';
	$p     = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag() && $p->has_class( 'gh-heatmap' ) ) {
		$wrap  = (string) $p->get_attribute( 'class' );
		$style = (string) $p->get_attribute( 'style' );
	}
	$markup = joash_atlas_github_markup( $data, $user, $wrap, $style );
	if ( '' !== $markup ) {
		wp_enqueue_style( 'joash-atlas-github', get_theme_file_uri( 'assets/css/features/github.css' ), array( 'joeys-atlas' ), joash_atlas_version() );
	}
	return $markup;
}
add_filter( 'render_block_core/group', 'joash_atlas_github_block', 10, 2 );
