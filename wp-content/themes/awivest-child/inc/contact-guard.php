<?php
/**
 * Contact form bot protection (child 1.6.9) for WPForms form 3358 on /contact-us/.
 *
 * Works on top of WPForms' own honeypot and anti-spam token. Server-side checks:
 * 1. Rate limit: at most 3 successful enquiries per visitor IP every 10 minutes.
 * 2. Links: no links in the name; at most 2 links in the message.
 * 3. Message length between 10 and 5,000 characters.
 * 4. A short list of obvious spam phrases (filter 'awivest_child_contact_blocked_phrases').
 * Rejected submissions show a polite error and are not emailed or stored.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Form ID protected by this file.
 *
 * @return int
 */
function awivest_child_contact_form_id() {
	return (int) apply_filters( 'awivest_child_contact_form_id', 3358 );
}

/**
 * Visitor IP (Sucuri's client-IP header when the site is behind the Sucuri firewall).
 *
 * @return string
 */
function awivest_child_contact_ip() {
	foreach ( array( 'HTTP_X_SUCURI_CLIENTIP', 'REMOTE_ADDR' ) as $key ) {
		if ( ! empty( $_SERVER[ $key ] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );
			if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
				return $ip;
			}
		}
	}
	return '0.0.0.0';
}

/**
 * Transient key for the visitor's submission counter.
 *
 * @return string
 */
function awivest_child_contact_rate_key() {
	return 'awi_cf_' . md5( awivest_child_contact_ip() . wp_salt( 'nonce' ) );
}

/**
 * Register a form error so WPForms shows it and stops processing.
 *
 * @param int    $form_id Form ID.
 * @param string $message Message shown above the form.
 */
function awivest_child_contact_fail( $form_id, $message ) {
	if ( ! function_exists( 'wpforms' ) ) {
		return;
	}
	$wpforms = wpforms();
	$process = method_exists( $wpforms, 'obj' ) ? $wpforms->obj( 'process' ) : ( property_exists( $wpforms, 'process' ) ? $wpforms->process : null );
	if ( is_object( $process ) ) {
		$process->errors[ $form_id ]['header'] = $message;
	}
}

/**
 * Text value of a submitted field.
 *
 * @param array $fields Submitted fields.
 * @param int   $id     Field ID.
 * @return string
 */
function awivest_child_contact_value( $fields, $id ) {
	return isset( $fields[ $id ]['value'] ) ? (string) $fields[ $id ]['value'] : '';
}

/**
 * Server-side checks before WPForms sends or saves the enquiry.
 *
 * @param array $fields    Sanitised fields.
 * @param array $entry     Raw entry.
 * @param array $form_data Form settings.
 */
function awivest_child_contact_guard( $fields, $entry, $form_data ) {
	$form_id = isset( $form_data['id'] ) ? (int) $form_data['id'] : 0;
	if ( awivest_child_contact_form_id() !== $form_id ) {
		return;
	}

	$count = (int) get_transient( awivest_child_contact_rate_key() );
	if ( $count >= 3 ) {
		awivest_child_contact_fail( $form_id, __( 'Thank you, we have already received your recent enquiries. Please wait a few minutes before sending another, or email info@awivest.com.', 'awivest-child' ) );
		return;
	}

	$name    = awivest_child_contact_value( $fields, 0 );
	$message = awivest_child_contact_value( $fields, 2 );
	$links   = '~(https?://|www\.|\[url|<a\s)~i';

	if ( preg_match( $links, $name ) ) {
		awivest_child_contact_fail( $form_id, __( 'Please enter your name without links.', 'awivest-child' ) );
		return;
	}
	$length = function_exists( 'mb_strlen' ) ? mb_strlen( trim( $message ) ) : strlen( trim( $message ) );
	if ( $length < 10 || $length > 5000 ) {
		awivest_child_contact_fail( $form_id, __( 'Please write a message between 10 and 5,000 characters.', 'awivest-child' ) );
		return;
	}
	if ( preg_match_all( $links, $message ) > 2 ) {
		awivest_child_contact_fail( $form_id, __( 'Please include no more than two links in your message.', 'awivest-child' ) );
		return;
	}
	$phrases = (array) apply_filters( 'awivest_child_contact_blocked_phrases', array( 'viagra', 'cialis', 'casino', 'porn', 'backlinks', 'seo services', 'guest post' ) );
	$haystack = strtolower( $name . ' ' . $message );
	foreach ( $phrases as $phrase ) {
		if ( '' !== $phrase && false !== strpos( $haystack, strtolower( (string) $phrase ) ) ) {
			awivest_child_contact_fail( $form_id, __( 'Your message could not be sent. Please email info@awivest.com directly.', 'awivest-child' ) );
			return;
		}
	}
}
add_action( 'wpforms_process', 'awivest_child_contact_guard', 10, 3 );

/**
 * Count successful enquiries for the rate limit.
 *
 * @param array $fields    Fields.
 * @param array $entry     Entry.
 * @param array $form_data Form settings.
 */
function awivest_child_contact_count( $fields, $entry, $form_data ) {
	if ( isset( $form_data['id'] ) && awivest_child_contact_form_id() === (int) $form_data['id'] ) {
		$key = awivest_child_contact_rate_key();
		set_transient( $key, (int) get_transient( $key ) + 1, 10 * MINUTE_IN_SECONDS );
	}
}
add_action( 'wpforms_process_complete', 'awivest_child_contact_count', 10, 3 );
