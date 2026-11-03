<?php
/**
 * Carga de hojas de estilo y otros assets del tema.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carga la cadena de estilos del tema con una única versión de caché.
 *
 * @return void
 */
function clinica_eterna_enqueue_styles() {
	$version  = clinica_eterna_get_theme_version();
	$base_uri = get_theme_file_uri( 'assets/css/' );

	wp_enqueue_style(
		'clinica-eterna-style',
		get_theme_file_uri( 'style.css' ),
		array(),
		$version
	);

	wp_enqueue_style(
		'clinica-eterna-tokens',
		$base_uri . 'tokens.css',
		array( 'clinica-eterna-style' ),
		$version
	);

	wp_enqueue_style(
		'clinica-eterna-header',
		$base_uri . 'header.css',
		array( 'clinica-eterna-tokens' ),
		$version
	);

	wp_enqueue_style(
		'clinica-eterna-home',
		$base_uri . 'home.css',
		array( 'clinica-eterna-header' ),
		$version
	);

	wp_enqueue_style(
		'clinica-eterna-tienda',
		$base_uri . 'tienda.css',
		array( 'clinica-eterna-home' ),
		$version
	);
}
add_action( 'wp_enqueue_scripts', 'clinica_eterna_enqueue_styles' );
