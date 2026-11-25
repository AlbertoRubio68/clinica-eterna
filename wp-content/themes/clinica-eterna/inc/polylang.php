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

function clinica_eterna_get_default_language_post( $post ) {
	if ( ! $post instanceof WP_Post || ! function_exists( 'pll_default_language' ) || ! function_exists( 'pll_get_post' ) ) {
		return $post;
	}

	$default_language = pll_default_language();
	$original_id      = $default_language ? pll_get_post( $post->ID, $default_language ) : 0;
	return $original_id ? ( get_post( $original_id ) ?: $post ) : $post;
}

add_filter( 'page_template_hierarchy', static function ( $templates ) {
	$page     = get_queried_object();
	$original = clinica_eterna_get_default_language_post( $page );
	if ( ! $original instanceof WP_Post || $original === $page ) {
		return $templates;
	}

	$generic = array_search( 'page.php', $templates, true );
	if ( false !== $generic ) {
		array_splice( $templates, $generic, 0, array_filter( array(
			get_page_template_slug( $original ),
			'page-' . $original->post_name . '.php',
		) ) );
	}

	return $templates;
} );
