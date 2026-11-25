<?php
/**
 * Solicitudes de contacto y valoración sin campos clínicos.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function clinica_eterna_request_field( $key ) {
	return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? trim( wp_unslash( $_POST[ $key ] ) ) : '';
}

function clinica_eterna_request_contact_url() {
	$language = sanitize_key( clinica_eterna_request_field( 'ce_lang' ) );
	if ( $language && function_exists( 'pll_get_post' ) ) {
		$original = get_page_by_path( 'contacto' );
		$target   = $original ? pll_get_post( $original->ID, $language ) : 0;
		if ( $target && 'publish' === get_post_status( $target ) ) {
			return get_permalink( $target );
		}
	}

	return clinica_eterna_get_contact_url();
}

function clinica_eterna_request_redirect( $status ) {
	$key = wp_generate_password( 32, false, false );
	set_transient( 'ce_notice_' . $key, $status, 5 * MINUTE_IN_SECONDS );
	setcookie( 'ce_request_notice', $key, array(
		'expires'  => time() + 5 * MINUTE_IN_SECONDS,
		'path'     => COOKIEPATH ?: '/',
		'secure'   => is_ssl(),
		'httponly' => true,
		'samesite' => 'Lax',
	) );
	nocache_headers();
	wp_safe_redirect( add_query_arg( 'ce_request', '1', clinica_eterna_request_contact_url() ) . '#solicitud', 303 );
	exit;
}

function clinica_eterna_submit_request() {
	$recipient = clinica_eterna_integrations()['recipient'];
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! $recipient ) {
		wp_safe_redirect( clinica_eterna_request_contact_url(), 303 );
		exit;
	}
	if ( ! wp_verify_nonce( clinica_eterna_request_field( 'ce_request_nonce' ), 'ce_contact_request' ) ) {
		clinica_eterna_request_redirect( 'expired' );
	}
	if ( '' !== clinica_eterna_request_field( 'ce_website' ) ) {
		clinica_eterna_request_redirect( 'invalid' );
	}

	$name   = sanitize_text_field( clinica_eterna_request_field( 'ce_name' ) );
	$email  = clinica_eterna_request_field( 'ce_email' );
	$phone  = preg_replace( '/[+\s().-]/', '', clinica_eterna_request_field( 'ce_phone' ) );
	$intent = clinica_eterna_request_field( 'ce_intent' );
	if ( '' === $name || strlen( $name ) > 160 || ! is_email( $email ) || strlen( $email ) > 254 ||
		( '' !== $phone && ! preg_match( '/^[0-9]{7,15}$/D', $phone ) ) ||
		! in_array( $intent, array( 'contact', 'assessment' ), true ) || '1' !== clinica_eterna_request_field( 'ce_privacy' ) ) {
		clinica_eterna_request_redirect( 'invalid' );
	}

	$address = $_SERVER['REMOTE_ADDR'] ?? '';
	$rate    = 'ce_contact_' . hash_hmac( 'sha256', $address, wp_salt( 'nonce' ) );
	$count   = (int) get_transient( $rate );
	if ( $count >= 5 ) {
		clinica_eterna_request_redirect( 'rate' );
	}
	set_transient( $rate, $count + 1, 10 * MINUTE_IN_SECONDS );

	$subject = 'assessment' === $intent ? __( 'Solicitud de valoración desde ETERNA', 'clinica-eterna' ) : __( 'Solicitud de contacto desde ETERNA', 'clinica-eterna' );
	$body    = sprintf( "Nombre: %s\nCorreo: %s\nTeléfono: %s\n", $name, $email, $phone ?: '—' );
	$sent    = wp_mail( $recipient, $subject, $body, array( 'Reply-To: ' . $email ) );
	clinica_eterna_request_redirect( $sent ? 'sent' : 'failed' );
}
add_action( 'admin_post_ce_contact_request', 'clinica_eterna_submit_request' );
add_action( 'admin_post_nopriv_ce_contact_request', 'clinica_eterna_submit_request' );

add_action( 'template_redirect', static function () {
	if ( ! clinica_eterna_is_contact_page() || ! clinica_eterna_integrations()['recipient'] ) {
		return;
	}
	nocache_headers();
	if ( ! isset( $_GET['ce_request'] ) ) {
		return;
	}
	$key = isset( $_COOKIE['ce_request_notice'] ) && is_string( $_COOKIE['ce_request_notice'] ) ? wp_unslash( $_COOKIE['ce_request_notice'] ) : '';
	if ( preg_match( '/^[A-Za-z0-9]{32}$/D', $key ) ) {
		$GLOBALS['clinica_eterna_request_status'] = get_transient( 'ce_notice_' . $key );
		delete_transient( 'ce_notice_' . $key );
	}
	setcookie( 'ce_request_notice', '', array(
		'expires' => time() - HOUR_IN_SECONDS,
		'path' => COOKIEPATH ?: '/',
		'secure' => is_ssl(),
		'httponly' => true,
		'samesite' => 'Lax',
	) );
} );
