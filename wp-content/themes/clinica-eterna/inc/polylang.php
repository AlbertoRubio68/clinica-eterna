<?php
/**
 * Integración opcional con Polylang.
 *
 * El tema no requiere Polylang: el selector se muestra únicamente cuando el
 * plugin está activo y devuelve idiomas disponibles.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve los idiomas disponibles cuando Polylang está activo.
 *
 * @return array<int, array<string, mixed>>
 */
function clinica_eterna_get_language_switcher_items() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return array();
	}

	$languages = pll_the_languages(
		array(
			'raw'           => 1,
			'hide_if_empty' => 0,
		)
	);

	return is_array( $languages ) ? $languages : array();
}
