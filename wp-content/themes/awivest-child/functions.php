<?php
/**
 * AWIVEST Child theme bootstrap.
 *
 * The parent theme loads its stylesheet; this file adds the prototype design
 * (inc/prototype.php), the child overrides and site-specific modules from /inc.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

define( 'AWIVEST_CHILD_VERSION', '1.7.1' );

require_once get_stylesheet_directory() . '/inc/portal.php';
require_once get_stylesheet_directory() . '/inc/prototype.php';
require_once get_stylesheet_directory() . '/inc/performance.php';
require_once get_stylesheet_directory() . '/inc/contact-guard.php';

/**
 * Child stylesheet, loaded after the prototype CSS so overrides win.
 */
function awivest_child_assets() {
	$rel  = file_exists( get_stylesheet_directory() . '/assets/css/child.min.css' ) && ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '/assets/css/child.min.css' : '/assets/css/child.css';
	$path = get_stylesheet_directory() . $rel;
	if ( file_exists( $path ) && filesize( $path ) > 0 ) {
		wp_enqueue_style( 'awivest-child', get_stylesheet_directory_uri() . $rel, array( 'awivest-prototype' ), awivest_child_asset_version( $rel ) );
	}
}
add_action( 'wp_enqueue_scripts', 'awivest_child_assets', 20 );
