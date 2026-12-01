<?php
/**
 * Small, escaped template helpers used by header/footer/templates.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site logo or name.
 */
function awivest_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="brand" href="%1$s" rel="home">%2$s</a>',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * Read a Customizer contact value (escaped by the caller's context).
 *
 * @param string $key Setting key without prefix.
 * @return string
 */
function awivest_contact( $key ) {
	$defaults = array(
		'phone'     => '+254 748 475 347',
		'email'     => 'info@awivest.com',
		'address'   => 'Karen Plains Arcade, 2nd Floor, Rm FC-23, Nairobi',
		'cta_label' => __( 'Investor Portal', 'awivest' ),
		'cta_url'   => home_url( '/investor-portal/' ),
		'linkedin'  => '',
		'facebook'  => '',
		'instagram' => '',
		'x'         => '',
		'youtube'   => '',
	);
	$default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return (string) get_theme_mod( 'awivest_' . $key, $default );
}

/**
 * Phone link (tel:) with only digits and +.
 *
 * @param string $phone Human formatted phone.
 * @return string
 */
function awivest_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}

/**
 * Social links as accessible text links (no icon font = no extra request).
 */
function awivest_social_links() {
	$networks = array(
		'linkedin'  => 'LinkedIn',
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X',
		'youtube'   => 'YouTube',
	);
	$items = '';
	foreach ( $networks as $key => $label ) {
		$url = awivest_contact( $key );
		if ( '' === $url ) {
			continue;
		}
		$items .= sprintf( '<li><a href="%1$s" rel="noopener noreferrer me" target="_blank">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	if ( '' !== $items ) {
		echo '<ul class="social" aria-label="' . esc_attr__( 'Social media', 'awivest' ) . '">' . $items . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts above.
	}
}

/**
 * Post meta line.
 */
function awivest_posted_on() {
	printf(
		'<p class="meta"><time datetime="%1$s">%2$s</time></p>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Whether the current page should hide the theme title (Elementor-built pages set their own).
 *
 * @return bool
 */
function awivest_show_title() {
	$show = true;
	if ( is_singular() && function_exists( 'awivest_is_built_with_elementor' ) && awivest_is_built_with_elementor() ) {
		$show = false;
	}
	return (bool) apply_filters( 'awivest_show_title', $show );
}
