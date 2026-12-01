<?php
/**
 * AWIVEST Child theme bootstrap.
 *
 * The parent theme already loads its stylesheet; this file only adds the
 * child overrides and site-specific modules from /inc.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

define( 'AWIVEST_CHILD_VERSION', '1.0.0' );

require_once get_stylesheet_directory() . '/inc/portal.php';

/**
 * Child stylesheet, loaded after the parent so overrides win.
 */
function awivest_child_assets() {
	$rel  = '/assets/css/child.css';
	$path = get_stylesheet_directory() . $rel;
	if ( file_exists( $path ) && filesize( $path ) > 0 ) {
		wp_enqueue_style( 'awivest-child', get_stylesheet_directory_uri() . $rel, array( 'awivest' ), (string) filemtime( $path ) );
	}
}
add_action( 'wp_enqueue_scripts', 'awivest_child_assets', 20 );
