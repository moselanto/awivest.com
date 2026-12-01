<?php
/**
 * Elementor and Elementor Pro compatibility.
 *
 * - Elementor Pro Theme Builder locations (header, footer, single, archive) override the native templates.
 * - Pages built with Elementor get a full-width wrapper and no duplicate title.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Elementor Pro theme locations.
 *
 * @param object $manager Elementor Pro locations manager.
 */
function awivest_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'awivest_elementor_locations' );

/**
 * True when the current singular post is built with Elementor.
 *
 * @return bool
 */
function awivest_is_built_with_elementor() {
	if ( ! did_action( 'elementor/loaded' ) || ! is_singular() ) {
		return false;
	}
	$id = get_queried_object_id();
	return $id && 'builder' === get_post_meta( $id, '_elementor_edit_mode', true );
}

/**
 * Body classes used by the stylesheet.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function awivest_body_classes( $classes ) {
	if ( awivest_is_built_with_elementor() ) {
		$classes[] = 'is-elementor';
	}
	if ( is_page_template( 'templates/full-width.php' ) ) {
		$classes[] = 'is-full-width';
	}
	return $classes;
}
add_filter( 'body_class', 'awivest_body_classes' );

/**
 * Tell Elementor the theme content width so containers line up with the header.
 */
function awivest_elementor_defaults() {
	if ( get_option( 'elementor_container_width' ) === false ) {
		update_option( 'elementor_container_width', 1200 );
	}
}
add_action( 'after_switch_theme', 'awivest_elementor_defaults' );
