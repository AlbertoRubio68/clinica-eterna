<?php
/**
 * Menús de navegación del tema.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra las ubicaciones de menú editables desde WordPress.
 *
 * @return void
 */
function clinica_eterna_register_menus() {
	register_nav_menus(
		array(
			'primary'    => __( 'Menú principal', 'clinica-eterna' ),
			'header_cta' => __( 'CTA de reserva en cabecera', 'clinica-eterna' ),
			'legal'      => __( 'Menú legal', 'clinica-eterna' ),
			'footer'     => __( 'Menú de pie', 'clinica-eterna' ),
		)
	);
}
add_action( 'after_setup_theme', 'clinica_eterna_register_menus' );
