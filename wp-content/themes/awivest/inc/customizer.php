<?php
/**
 * Customizer: contact details, header button and social links (no code edits needed).
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function awivest_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'awivest_contact',
		array(
			'title'    => __( 'AWIVEST contact & header', 'awivest' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'phone'     => array( __( 'Phone', 'awivest' ), 'sanitize_text_field', 'text' ),
		'email'     => array( __( 'Email', 'awivest' ), 'sanitize_email', 'email' ),
		'address'   => array( __( 'Address', 'awivest' ), 'sanitize_text_field', 'text' ),
		'cta_label' => array( __( 'Header button label', 'awivest' ), 'sanitize_text_field', 'text' ),
		'cta_url'   => array( __( 'Header button link', 'awivest' ), 'esc_url_raw', 'url' ),
		'linkedin'  => array( 'LinkedIn URL', 'esc_url_raw', 'url' ),
		'facebook'  => array( 'Facebook URL', 'esc_url_raw', 'url' ),
		'instagram' => array( 'Instagram URL', 'esc_url_raw', 'url' ),
		'x'         => array( 'X (Twitter) URL', 'esc_url_raw', 'url' ),
		'youtube'   => array( 'YouTube URL', 'esc_url_raw', 'url' ),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'awivest_' . $key,
			array(
				'default'           => awivest_contact( $key ),
				'sanitize_callback' => $field[1],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'awivest_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'awivest_contact',
				'type'    => $field[2],
			)
		);
	}
}
add_action( 'customize_register', 'awivest_customize_register' );
