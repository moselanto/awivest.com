<?php
/**
 * Plugin Name: AWIVEST Legacy Pages (Konsal)
 * Description: Renders /conferences/ and /wealth-summit-25/ with the old Konsal theme so they look exactly as they did before the AWIVEST Child switch. Every other page uses the active theme. No-op while Konsal itself is the active theme.
 * Version: 1.2.0
 * Author: AWIVEST
 *
 * Why: both pages are built from konsal-core Elementor widgets (konsalbanner,
 * konsalteam, konsalschedule, konsaltabbuilder, konsalprice, konsalheader ...).
 * konsal-core only registers those widgets, and Konsal only loads its CSS/JS
 * (bootstrap, style.css, color.schemes.css, fontawesome, main.js, isotope,
 * counterup, tweenmax ...), when Konsal is the active theme. Under AWIVEST Child
 * the widgets render as nothing or fall back to Elementor defaults ("Your Name",
 * repeated tabs, blank speaker areas, oversized carousel arrows).
 *
 * How: for those two pages only, the 'template' and 'stylesheet' options are
 * swapped to Konsal for the duration of the request, so WordPress, Elementor and
 * konsal-core behave exactly as on the old site (same header, footer, widgets,
 * Redux options and theme mods).
 *
 * Install: copy to wp-content/mu-plugins/. Keep the Konsal theme folder and the
 * Konsal Core plugin installed (Konsal Core may stay active; it is harmless on the
 * other pages). Off switch: define( 'AWIVEST_LEGACY_PAGES_OFF', true ) in wp-config.php.
 * Change the page list with the AWIVEST_LEGACY_PAGE_SLUGS constant (comma separated).
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme folder used for the legacy pages.
 *
 * @return string
 */
function awivest_legacy_theme() {
	return defined( 'AWIVEST_LEGACY_THEME' ) ? (string) AWIVEST_LEGACY_THEME : 'konsal';
}

/**
 * Page slugs that keep the legacy theme.
 *
 * @return string[]
 */
function awivest_legacy_slugs() {
	$slugs = defined( 'AWIVEST_LEGACY_PAGE_SLUGS' ) ? explode( ',', (string) AWIVEST_LEGACY_PAGE_SLUGS ) : array( 'conferences', 'wealth-summit-25' );
	return array_values( array_filter( array_map( 'sanitize_title', $slugs ) ) );
}

/**
 * IDs of the legacy pages (looked up once per request, straight from the DB,
 * because this runs before the theme and the query are set up).
 *
 * @return int[]
 */
function awivest_legacy_page_ids() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}
	global $wpdb;
	$ids   = array();
	$slugs = awivest_legacy_slugs();
	if ( ! $slugs || ! isset( $wpdb ) ) {
		return $ids;
	}
	$placeholders = implode( ',', array_fill( 0, count( $slugs ), '%s' ) );
	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders, WordPress.DB.DirectDatabaseQuery
	$rows = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name IN ($placeholders)", $slugs ) );
	$ids  = array_map( 'absint', (array) $rows );
	return $ids;
}

/**
 * Path of a URL relative to the site home, without slashes at either end.
 *
 * @param string $url Full URL or request URI.
 * @return string
 */
function awivest_legacy_relative_path( $url ) {
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	$home = (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH );
	$home = trim( $home, '/' );
	$path = trim( rawurldecode( $path ), '/' );
	if ( '' !== $home && 0 === strpos( $path . '/', $home . '/' ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	return strtolower( $path );
}

/**
 * True when a request value (path or ID) points at a legacy page.
 *
 * @param string $url URL or request URI to test by path.
 * @param int[]  $ids Candidate post IDs taken from the query string / POST.
 * @return bool
 */
function awivest_legacy_matches( $url, $ids = array() ) {
	$path = awivest_legacy_relative_path( $url );
	if ( '' !== $path && in_array( $path, awivest_legacy_slugs(), true ) ) {
		return true;
	}
	$ids = array_filter( array_map( 'absint', $ids ) );
	return $ids && array_intersect( $ids, awivest_legacy_page_ids() );
}

/**
 * Whether the current request is for a legacy page (front end, Elementor
 * editor/preview of that page, or an AJAX call made from that page).
 *
 * @return bool
 */
function awivest_legacy_is_request() {
	static $is = null;
	if ( null !== $is ) {
		return $is;
	}
	$is = false;
	if ( defined( 'AWIVEST_LEGACY_PAGES_OFF' ) && AWIVEST_LEGACY_PAGES_OFF ) {
		return $is;
	}
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return $is;
	}
	// phpcs:disable WordPress.Security.NonceVerification
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$ids = array();
	foreach ( array( 'page_id', 'p', 'preview_id', 'elementor-preview', 'post', 'editor_post_id', 'initial_document_id' ) as $key ) {
		if ( isset( $_REQUEST[ $key ] ) && is_scalar( $_REQUEST[ $key ] ) ) {
			$ids[] = absint( $_REQUEST[ $key ] );
		}
	}
	$pagename = isset( $_GET['pagename'] ) && is_scalar( $_GET['pagename'] ) ? sanitize_title( wp_unslash( $_GET['pagename'] ) ) : '';
	// phpcs:enable

	if ( wp_doing_ajax() ) {
		// AJAX from a legacy page (Konsal/Elementor handlers) or the Elementor editor saving it.
		$ref = isset( $_SERVER['HTTP_REFERER'] ) ? wp_unslash( $_SERVER['HTTP_REFERER'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$is  = awivest_legacy_matches( $ref ) || ( $ids && awivest_legacy_matches( '', $ids ) );
	} elseif ( is_admin() ) {
		// Only the Elementor editor for a legacy page.
		$action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$is     = 'elementor' === $action && awivest_legacy_matches( '', $ids );
	} else {
		$is = awivest_legacy_matches( $uri, $ids ) || ( '' !== $pagename && in_array( $pagename, awivest_legacy_slugs(), true ) );
	}

	// Never switch to a theme that is not installed.
	if ( $is && ! is_dir( WP_CONTENT_DIR . '/themes/' . awivest_legacy_theme() ) ) {
		$is = false;
	}
	return $is;
}

/**
 * Swap the active theme to Konsal for legacy pages.
 *
 * @param mixed $value Pre-option value (false = no override).
 * @return mixed
 */
function awivest_legacy_theme_option( $value ) {
	return awivest_legacy_is_request() ? awivest_legacy_theme() : $value;
}
add_filter( 'pre_option_template', 'awivest_legacy_theme_option' );
add_filter( 'pre_option_stylesheet', 'awivest_legacy_theme_option' );

/**
 * Mark legacy responses so QA (and the next developer) can see the switch in the HTML.
 */
add_action(
	'send_headers',
	function () {
		if ( awivest_legacy_is_request() && ! headers_sent() ) {
			header( 'X-AWIVEST-Legacy-Theme: ' . awivest_legacy_theme() );
		}
	}
);

/**
 * Konsal Core must be loaded wherever the legacy pages render: its widgets
 * (konsalbanner, konsalteam, konsalschedule, konsaltabbuilder, konsalheader ...)
 * and the header/footer/tab-builder templates only exist when it runs. On
 * staging it was found missing from active_plugins on 2026-12-02, so for legacy
 * requests only it is added to the list in memory (the stored option is not changed).
 *
 * @param mixed $plugins Active plugins option.
 * @return mixed
 */
function awivest_legacy_active_plugins( $plugins ) {
	if ( ! is_array( $plugins ) || ! awivest_legacy_is_request() ) {
		return $plugins;
	}
	// Redux Framework holds the Konsal options (konsal_opt): which Elementor header
	// (2484) and footer (2735) to use, plus the konsal_opt-dynamic-css colours.
	// Without it Konsal falls back to its default header and no footer (seen on
	// staging 2026-12-02), so it is needed alongside Konsal Core.
	$required = defined( 'AWIVEST_LEGACY_REQUIRED_PLUGINS' )
		? array_filter( array_map( 'trim', explode( ',', (string) AWIVEST_LEGACY_REQUIRED_PLUGINS ) ) )
		: array( 'redux-framework/redux-framework.php', 'konsal-core/konsal-core.php' );
	foreach ( $required as $plugin ) {
		if ( ! in_array( $plugin, $plugins, true ) && file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
			$plugins[] = $plugin;
		}
	}
	return $plugins;
}
add_filter( 'option_active_plugins', 'awivest_legacy_active_plugins' );

/**
 * Elementor CSS self-heal (1.3.0).
 *
 * Elementor writes each page/template's CSS to uploads/elementor/css/post-{id}.css
 * and records that in the `_elementor_css` post meta. If the files are deleted
 * (cache clean-up) but the meta still says "file", Elementor keeps linking to the
 * missing files and never rebuilds them: on staging 2026-12-02 every post-*.css for
 * Conferences / Wealth Summit 25 returned 404, so banners showed as flat pink blocks
 * and the header/footer lost their styling. On legacy page views this removes the
 * stale meta for any missing file, so Elementor regenerates it in the same request.
 */
function awivest_legacy_heal_elementor_css() {
	if ( ! awivest_legacy_is_request() ) {
		return;
	}
	global $wpdb;
	$uploads = wp_upload_dir( null, false );
	if ( empty( $uploads['basedir'] ) ) {
		return;
	}
	$dir = trailingslashit( $uploads['basedir'] ) . 'elementor/css/';
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$ids = $wpdb->get_col( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_css'" );
	foreach ( (array) $ids as $id ) {
		$id   = absint( $id );
		$meta = get_post_meta( $id, '_elementor_css', true );
		if ( $id && is_array( $meta ) && isset( $meta['status'] ) && 'file' === $meta['status'] && ! file_exists( $dir . 'post-' . $id . '.css' ) ) {
			delete_post_meta( $id, '_elementor_css' );
		}
	}
}
add_action( 'wp', 'awivest_legacy_heal_elementor_css', 1 );

/**
 * Legacy pages are revalidated by browsers on every visit (same rule as the
 * AWIVEST Child pages). They used to be sent with a 2-day max-age, so a browser
 * could keep showing an old broken copy long after a fix.
 */
add_action(
	'send_headers',
	function () {
		if ( awivest_legacy_is_request() && ! is_admin() && ! headers_sent() ) {
			header( 'Cache-Control: no-cache, must-revalidate, max-age=0', true );
			header( 'Expires: ' . gmdate( 'D, d M Y H:i:s', time() - 60 ) . ' GMT', true );
		}
	},
	20
);
