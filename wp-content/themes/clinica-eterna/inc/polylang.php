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
			'raw'                    => 1,
			'hide_if_empty'          => 0,
			'hide_if_no_translation' => 0,
			'show_names'             => 1,
			'show_flags'             => 0,
		)
	);

	if ( ! is_array( $languages ) ) {
		return array();
	}

	$items = array();

	foreach ( $languages as $language ) {
		if ( empty( $language['url'] ) ) {
			continue;
		}

		$slug = ! empty( $language['slug'] ) ? sanitize_key( $language['slug'] ) : '';
		$name = ! empty( $language['name'] ) ? $language['name'] : $slug;

		$items[] = array(
			'url'          => $language['url'],
			'name'         => $name,
			'code'         => $slug ? strtoupper( $slug ) : $name,
			'current_lang' => ! empty( $language['current_lang'] ),
		);
	}

	return $items;
}
