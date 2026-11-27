<?php
/**
 * Actualización de los datos de contacto confirmados por la clínica.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Sustituye únicamente el correo anterior y el horario partido de los jueves. */
function clinica_eterna_update_contact_values( $value ) {
	if ( is_array( $value ) ) {
		return array_map( 'clinica_eterna_update_contact_values', $value );
	}
	if ( ! is_string( $value ) ) {
		return $value;
	}

	$value = str_replace( 'clinica@eternamedicinaestetica.com', 'info@eternamedicinaestetica.com', $value );
	return preg_replace( '/(Jueves|Dijous)(:<\/strong>|:)\s*10:00[–-]14:00\s*\|\s*15:00[–-]19:30/u', '$1$2 10:00–19:30', $value );
}

/** Actualización única e idempotente del contenido y los widgets de ambos idiomas. */
function clinica_eterna_migrate_contact_data() {
	if ( get_option( 'clinica_eterna_contact_data_20261127_v2' ) ) {
		return;
	}

	$failed = false;
	$posts = get_posts( array(
		'post_type'        => array( 'page', 'post' ),
		'post_status'      => 'any',
		'numberposts'      => -1,
		'suppress_filters' => true,
		'lang'             => '', // Polylang: incluye todos los idiomas.
	) );
	foreach ( $posts as $post ) {
		$content = clinica_eterna_update_contact_values( $post->post_content );
		if ( $content !== $post->post_content ) {
			wp_save_post_revision( $post->ID );
			$result = wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $content ) ), true );
			$failed = $failed || is_wp_error( $result );
		}
		$description = get_post_meta( $post->ID, '_ce_seo_description', true );
		$updated = clinica_eterna_update_contact_values( $description );
		if ( $updated !== $description ) {
			update_post_meta( $post->ID, '_ce_seo_description', $updated );
		}
	}

	foreach ( array( 'widget_text', 'widget_custom_html', 'widget_block', 'clinica_eterna_integrations' ) as $name ) {
		$original = get_option( $name, array() );
		$updated = clinica_eterna_update_contact_values( $original );
		if ( $updated !== $original ) {
			// Conserva la primera copia para poder recuperar los widgets anteriores.
			add_option( $name . '_ce_contact_backup_20261127', $original, '', false );
			$failed = ! update_option( $name, $updated ) || $failed;
		}
	}

	if ( ! $failed ) {
		update_option( 'clinica_eterna_contact_data_20261127_v2', 1, false );
	}
}
add_action( 'init', 'clinica_eterna_migrate_contact_data', 20 );
