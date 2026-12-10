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

// Content updates are explicit: Tools > Mantenimiento ETERNA or wp eterna maintain.
