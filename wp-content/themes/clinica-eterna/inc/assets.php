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
	$version = clinica_eterna_get_theme_version();

	$styles = array(
		'clinica-eterna-style'  => array(
			'file'         => 'style.css',
			'dependencies' => array(),
		),
		'clinica-eterna-tokens' => array(
			'file'         => 'assets/css/tokens.css',
			'dependencies' => array( 'clinica-eterna-style' ),
		),
		'clinica-eterna-header' => array(
			'file'         => 'assets/css/header.css',
			'dependencies' => array( 'clinica-eterna-tokens' ),
		),
		'clinica-eterna-home'   => array(
			'file'         => 'assets/css/home.css',
			'dependencies' => array( 'clinica-eterna-header' ),
		),
		'clinica-eterna-tienda' => array(
			'file'         => 'assets/css/tienda.css',
			'dependencies' => array( 'clinica-eterna-home' ),
		),
	);

	foreach ( $styles as $handle => $style ) {
		wp_enqueue_style(
			$handle,
			get_theme_file_uri( $style['file'] ),
			$style['dependencies'],
			$version
		);
	}
}
add_action( 'wp_enqueue_scripts', 'clinica_eterna_enqueue_styles' );

/**
 * Carga la navegación móvil sin dependencias externas.
 *
 * @return void
 */
function clinica_eterna_enqueue_scripts() {
	wp_enqueue_script(
		'clinica-eterna-navigation',
		get_theme_file_uri( 'assets/js/navigation.js' ),
		array(),
		clinica_eterna_get_theme_version(),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'clinica_eterna_enqueue_scripts' );
