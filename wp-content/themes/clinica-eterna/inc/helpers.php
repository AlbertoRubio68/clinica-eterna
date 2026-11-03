<?php
/**
 * Funciones auxiliares compartidas del tema.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve la versión declarada por el tema para invalidar la caché de assets.
 *
 * @return string
 */
function clinica_eterna_get_theme_version() {
	static $version = null;

	if ( null === $version ) {
		$theme   = wp_get_theme( get_stylesheet() );
		$version = $theme->get( 'Version' );

		if ( ! $version ) {
			$version = '1.0.0';
		}
	}

	return $version;
}
