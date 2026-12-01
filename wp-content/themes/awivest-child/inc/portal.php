<?php
/**
 * AWIVEST Investor Portal integration.
 *
 * The portal plugin (wp-content/plugins/awivest-investor-portal) loads its own
 * CSS and JS on every page. Here we restrict them to the pages that actually
 * render a portal shortcode, which removes two stylesheets and one script
 * (plus jQuery) from the public marketing pages.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * True when the current request shows portal content.
 *
 * @return bool
 */
function awivest_child_is_portal_request() {
	if ( is_admin() ) {
		return true;
	}
	$portal_page = (int) get_option( 'awivest_portal_page' );
	if ( $portal_page && is_page( $portal_page ) ) {
		return true;
	}
	if ( is_singular() ) {
		$post = get_post();
		if ( $post && preg_match( '/\[(awivest|msi)[_a-z]*/i', (string) $post->post_content ) ) {
			return true;
		}
		// Elementor stores shortcodes in post meta, not post_content.
		$data = $post ? (string) get_post_meta( $post->ID, '_elementor_data', true ) : '';
		if ( '' !== $data && preg_match( '/\[(awivest|msi)[_a-z]*/i', $data ) ) {
			return true;
		}
	}
	// Portal actions (download links, reset links) arrive as query args.
	foreach ( array( 'awivest', 'awivest_download', 'view' ) as $arg ) {
		if ( isset( $_GET[ $arg ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- read-only check.
			return true;
		}
	}
	return (bool) apply_filters( 'awivest_child_is_portal_request', false );
}

/**
 * Dequeue portal assets where they are not needed.
 */
function awivest_child_trim_portal_assets() {
	if ( awivest_child_is_portal_request() ) {
		return;
	}
	foreach ( array( 'awivest', 'awivest-msi' ) as $handle ) {
		if ( 'awivest' === $handle ) {
			wp_dequeue_script( $handle );
		}
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'awivest_child_trim_portal_assets', 100 );
