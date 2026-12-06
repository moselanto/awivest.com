<?php
/**
 * Plugin Name: AWIVEST Legacy Pages (Konsal)
 * Description: (1.7.0: off by default, see AWIVEST_LEGACY_PAGE_SLUGS.) Renders /conferences/ and /wealth-summit-25/ with the old Konsal theme so they look exactly as they did before the AWIVEST Child switch. Every other page uses the active theme. No-op while Konsal itself is the active theme.
 * Version: 1.7.0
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
	$slugs = defined( 'AWIVEST_LEGACY_PAGE_SLUGS' ) ? explode( ',', (string) AWIVEST_LEGACY_PAGE_SLUGS ) : array(); // 1.7.0: none by default. Conferences and Wealth Summit 25 are now AWIVEST Child templates. To bring back the Konsal versions: define( 'AWIVEST_LEGACY_PAGE_SLUGS', 'conferences,wealth-summit-25' ).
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

/*
 * ---------------------------------------------------------------------------
 * 1.4.0: lighter legacy pages, same look (staging 2026-12-02).
 * Off switch: define( 'AWIVEST_LEGACY_SPEED_OFF', true ) in wp-config.php.
 *  - Assets no widget on these pages uses are removed: WooCommerce blockUI and
 *    variation scripts (+ wp-util/underscore), Smart Quick View slick and
 *    perfect-scrollbar, thickbox, investor-portal CSS/JS, block-editor "dist"
 *    styles, Timeline plugin CSS, wishlist icons, AIOSEO table-of-contents CSS,
 *    dashicons for visitors. Magnific Popup is kept: Konsal main.js calls it.
 *  - "wp is not defined": Velocity defers wp-i18n but its inline "after"
 *    script runs at once. 1.4.0-1.6.1 made the inline code wait for
 *    DOMContentLoaded; 1.6.2 instead loads wp-hooks/wp-i18n without defer.
 *  - Images: Konsal's hidden hero shape (0x0, but fetchpriority=high) becomes
 *    lazy; the hero background is preloaded; 56px speaker thumbnails and the
 *    527 KB footer background use WebP copies in uploads/awivest-opt/ (only
 *    when the copy exists, so nothing changes if the folder is missing).
 *  - 1.5.0: Font Awesome subset (18 icons, 6 KB) via unicode-range, full fonts kept as fallback.
 * ---------------------------------------------------------------------------
 */

/**
 * True for a visitor-facing legacy page view (not admin, AJAX or the Elementor editor).
 *
 * @return bool
 */
function awivest_legacy_is_front_view() {
	if ( defined( 'AWIVEST_LEGACY_SPEED_OFF' ) && AWIVEST_LEGACY_SPEED_OFF ) {
		return false;
	}
	if ( is_admin() || wp_doing_ajax() || isset( $_GET['elementor-preview'] ) || isset( $_GET['preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	return awivest_legacy_is_request();
}

/**
 * Source-path fragments of assets the legacy pages do not use.
 *
 * @param string $type script|style.
 * @return string[]
 */
function awivest_legacy_unused_assets( $type ) {
	if ( 'script' === $type ) {
		$list = array(
			'/woocommerce/assets/js/jquery-blockui/',
			'/woocommerce/assets/js/frontend/add-to-cart-variation',
			'/wp-includes/js/wp-util',
			'/wp-includes/js/underscore',
			'/woo-smart-quick-view/assets/libs/slick/',
			'/woo-smart-quick-view/assets/libs/perfect-scrollbar/',
			'/wp-includes/js/thickbox/',
			'/awivest-investor-portal/assets/',
		);
	} else {
		$list = array(
			'/wp-includes/css/dist/',
			'/timeline-event-history/',
			'/woo-smart-quick-view/assets/libs/perfect-scrollbar/',
			'/woo-smart-wishlist/assets/css/icons.css',
			'/all-in-one-seo-pack/dist/Lite/assets/css/table-of-contents/',
			'/awivest-investor-portal/assets/',
			'/wp-includes/js/thickbox/',
		);
		if ( ! is_user_logged_in() ) {
			$list[] = '/wp-includes/css/dashicons';
		}
	}
	return (array) apply_filters( 'awivest_legacy_unused_assets', $list, $type );
}

/**
 * Dequeue the unused assets from a dependency queue.
 *
 * @param WP_Dependencies $deps Scripts or styles.
 * @param string          $type script|style.
 */
function awivest_legacy_trim_queue( $deps, $type ) {
	if ( ! $deps || empty( $deps->queue ) ) {
		return;
	}
	$patterns = awivest_legacy_unused_assets( $type );
	foreach ( (array) $deps->queue as $handle ) {
		if ( empty( $deps->registered[ $handle ] ) || ! is_string( $deps->registered[ $handle ]->src ) ) {
			continue;
		}
		$src = $deps->registered[ $handle ]->src;
		foreach ( $patterns as $pattern ) {
			if ( '' !== $src && false !== strpos( $src, $pattern ) ) {
				$deps->dequeue( $handle );
				break;
			}
		}
	}
}

/**
 * Trim scripts and styles on legacy page views; runs before head and footer printing.
 */
function awivest_legacy_trim_assets() {
	if ( ! awivest_legacy_is_front_view() ) {
		return;
	}
	awivest_legacy_trim_queue( wp_scripts(), 'script' );
	awivest_legacy_trim_queue( wp_styles(), 'style' );
}
add_action( 'wp_enqueue_scripts', 'awivest_legacy_trim_assets', 9999 );
add_action( 'wp_print_styles', 'awivest_legacy_trim_assets', 0 );
add_action( 'wp_print_scripts', 'awivest_legacy_trim_assets', 0 );
add_action( 'wp_print_footer_scripts', 'awivest_legacy_trim_assets', 0 );

/**
 * 1.6.2: "wp is not defined". Velocity Accelerator's "Defer JavaScript" (defer_scripts(),
 * script_loader_tag priority 10) adds `defer` to every script with a src except jQuery. WordPress
 * prints wp-i18n's inline "after" code (setLocaleData) straight after the i18n tag, so it ran
 * before the deferred wp-hooks/wp-i18n and threw. These two small core scripts (about 14 KB,
 * printed in the footer) are now loaded without defer, so the inline code finds window.wp, as in
 * plain WordPress. Replaces the 1.4.0 DOMContentLoaded wrapper. Velocity's code is not changed.
 * Handles are filterable through 'awivest_legacy_no_defer_handles'.
 *
 * @param string $tag    Script tag HTML.
 * @param string $handle Script handle.
 * @return string
 */
function awivest_legacy_undefer_core_i18n( $tag, $handle ) {
	$handles = (array) apply_filters( 'awivest_legacy_no_defer_handles', array( 'wp-hooks', 'wp-i18n' ) );
	if ( ! is_string( $tag ) || ! in_array( $handle, $handles, true ) || ! awivest_legacy_is_front_view() ) {
		return $tag;
	}
	return preg_replace( '#(<script\b[^>]*?)\s+defer(?:=(["\'])(?:defer)?\2)?(?=[\s>])#i', '$1', $tag, 1 );
}
add_filter( 'script_loader_tag', 'awivest_legacy_undefer_core_i18n', 11, 2 );

/**
 * Optimised copies: original path (inside wp-content/uploads/) => file in uploads/awivest-opt/.
 *
 * @return array
 */
function awivest_legacy_image_map() {
	return (array) apply_filters(
		'awivest_legacy_image_map',
		// 1.6.0: empty by default. The 168px WebP speaker thumbnails resampled slightly
		// differently from live, so the original images are used again (pixel-identical to live).
		// The copies stay in uploads/awivest-opt/ and can be re-enabled through this filter.
		array()
	);
}

/**
 * Rewrite the legacy page HTML (images only; markup and styles are unchanged).
 *
 * @param string $html Page HTML.
 * @return string
 */
function awivest_legacy_filter_html( $html ) {
	if ( ! is_string( $html ) || false === stripos( $html, '</head>' ) ) {
		return $html;
	}
	$up_dir  = WP_CONTENT_DIR . '/uploads/awivest-opt/';
	$up_url  = content_url( '/uploads/awivest-opt/' );

	// 56px speaker thumbnails: 500px PNG/WebP originals -> 168px WebP (3x).
	foreach ( awivest_legacy_image_map() as $orig => $opt ) {
		if ( ! file_exists( $up_dir . $opt ) ) {
			continue;
		}
		$html = preg_replace( '#(?:https?:)?//(?:www\.|staging\.)?awivest\.com/wp-content/uploads/' . preg_quote( $orig, '#' ) . '#', $up_url . $opt, $html );
	}

	// Konsal hero shape: hidden at every size (0x0) but fetched with high priority.
	$html = preg_replace_callback(
		'#<img\b[^>]*hero_bg_shape7_1\.jpg[^>]*>#i',
		function ( $m ) {
			$tag = str_replace( ' fetchpriority="high"', '', $m[0] );
			return false === stripos( $tag, 'loading=' ) ? preg_replace( '#^<img\b#i', '<img loading="lazy"', $tag ) : $tag;
		},
		$html
	);

	$head = '';
	// Hero background (the LCP element): start downloading it with the HTML.
	if ( preg_match( '#class="th-hero-wrapper[^"]*"[^>]*#', $html ) && preg_match( '#background-image:url\(([^)\'"]+)\)[^"]*"\s+class="th-hero-wrapper#', $html, $m ) ) {
		$head .= '<link rel="preload" as="image" href="' . esc_url( $m[1] ) . '" fetchpriority="high">' . "\n";
	}
	// Footer background (Elementor footer 2735): 527 KB PNG -> 68 KB WebP, same size and position.
	if ( file_exists( $up_dir . 'footer_bg_6.webp' ) ) {
		$head .= '<style id="awivest-legacy-opt">html body .elementor-2735 .elementor-element.elementor-element-5eddb98:not(.elementor-motion-effects-element-type-background){background-image:url("' . esc_url( $up_url . 'footer_bg_6.webp' ) . '")!important}</style>' . "\n";
	}
	// 1.5.0: Font Awesome subset. The two pages use 18 icons, but Konsal loads three full
	// Font Awesome 6 Pro weights (1,045 KB). Same-family faces limited by unicode-range
	// to those 18 icons (6 KB in total) are declared last in the document, so the browser
	// uses them; any other icon still falls back to Konsal's full font files.
	if ( ! file_exists( $up_dir . 'fa/fontawesome.min.css' ) && file_exists( $up_dir . 'fa/fa-solid-900.woff2' ) && false !== stripos( $html, '</body>' ) ) {
		$range = (string) apply_filters( 'awivest_legacy_fa_unicode_range', 'U+E09F,U+E1CF,U+F002,U+F00D,U+F058,U+F062,U+F067,U+F073,U+F095,U+F0C6,U+F0C9,U+F105,U+F106,U+F107,U+F2B6,U+F324,U+F3C5,U+F8CB' );
		$faces = '';
		foreach ( array( 'fa-light-300' => 300, 'fa-regular-400' => 400, 'fa-solid-900' => 900 ) as $file => $weight ) {
			if ( file_exists( $up_dir . 'fa/' . $file . '.woff2' ) ) {
				$faces .= '@font-face{font-family:"Font Awesome 6 Pro";font-style:normal;font-weight:' . $weight . ';font-display:block;src:url("' . esc_url( $up_url . 'fa/' . $file . '.woff2' ) . '") format("woff2");unicode-range:' . $range . '}';
			}
		}
		if ( '' !== $faces ) {
			$pos  = strripos( $html, '</body>' );
			$html = substr_replace( $html, '<style id="awivest-fa-subset">' . $faces . '</style>' . "\n", $pos, 0 );
		}
	}

	if ( '' !== $head ) {
		$html = preg_replace( '#(<head\b[^>]*>)#i', '$1' . "\n" . $head, $html, 1 );
	}

	// 1.6.1: Velocity Accelerator combines the *registered* Konsal fontawesome.min.css (its
	// original file, with full-range Pro faces) into cache/velocity/assets/css-*.css, which is
	// printed after our copy, so its full faces won and Chrome fetched the 1,045 KB fonts.
	// This buffer runs after Velocity's optimiser and before its page cache is written, so the
	// copy's <link> is moved to directly after Velocity's combined stylesheet (still in <head>,
	// still render-blocking). Later @font-face rules take precedence, so only the 6 KB subsets
	// load. No Velocity link or no copy link: nothing changes.
	if ( preg_match( '#<link\b[^>]*awivest-opt/fa/fontawesome\.min\.css[^>]*>\s*#i', $html, $fa, PREG_OFFSET_CAPTURE )
		&& preg_match_all( '#<link\b[^>]*rel=["\']stylesheet["\'][^>]*cache/velocity/assets/css-[a-f0-9]+\.css[^>]*>(?:\s*<noscript>.*?</noscript>)?#is', $html, $vc, PREG_OFFSET_CAPTURE )
	) {
		$last = end( $vc[0] );
		$end  = $last[1] + strlen( $last[0] );
		$tag  = trim( $fa[0][0] );
		if ( $fa[0][1] < $end && false === stripos( substr( $html, 0, $end ), '</head>' ) ) {
			$html = substr_replace( $html, '', $fa[0][1], strlen( $fa[0][0] ) );
			$end -= strlen( $fa[0][0] );
			$html = substr_replace( $html, "\n" . $tag, $end, 0 );
		}
	}
	return $html;
}

add_action(
	'template_redirect',
	function () {
		if ( awivest_legacy_is_front_view() ) {
			ob_start( 'awivest_legacy_filter_html' );
		}
	},
	1
);

/*
 * 1.6.0: Font Awesome stylesheet copy. Declaring subset faces next to Konsal's full faces was
 * not enough (Chrome still fetched the full 1,045 KB fonts, because those faces cover every
 * code point). On these two pages Konsal's fontawesome.min.css is swapped for a copy in
 * uploads/awivest-opt/fa/ that is identical except: font URLs are root-relative, the Pro
 * 300/400/900 faces get a unicode-range excluding the 18 icons used here, and three 6 KB subset
 * faces cover those 18. Any other icon still loads Konsal's full font. No copy, no change.
 */
add_filter(
	'style_loader_src',
	function ( $src ) {
		if ( ! is_string( $src ) || false === strpos( $src, '/themes/konsal/assets/css/fontawesome' ) || ! awivest_legacy_is_front_view() ) {
			return $src;
		}
		$copy = WP_CONTENT_DIR . '/uploads/awivest-opt/fa/fontawesome.min.css';
		if ( ! file_exists( $copy ) ) {
			return $src;
		}
		return add_query_arg( 'ver', (string) filemtime( $copy ), content_url( '/uploads/awivest-opt/fa/fontawesome.min.css' ) );
	},
	20
);

