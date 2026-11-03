<?php
/**
 * Áreas de widgets del tema.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra las áreas editables del footer.
 *
 * @return void
 */
function clinica_eterna_register_footer_sidebars() {
	$sidebars = array(
		'footer-contacto' => array(
			'name'        => __( 'Footer — Contacto', 'clinica-eterna' ),
			'description' => __( 'Contenido de contacto que aparecerá en el footer.', 'clinica-eterna' ),
		),
		'footer-horario' => array(
			'name'        => __( 'Footer — Horario', 'clinica-eterna' ),
			'description' => __( 'Horarios que aparecerán en el footer.', 'clinica-eterna' ),
		),
		'footer-servicios' => array(
			'name'        => __( 'Footer — Servicios', 'clinica-eterna' ),
			'description' => __( 'Enlaces o información de servicios para el footer.', 'clinica-eterna' ),
		),
		'footer-legal' => array(
			'name'        => __( 'Footer — Información legal', 'clinica-eterna' ),
			'description' => __( 'Información legal que el administrador haya confirmado.', 'clinica-eterna' ),
		),
		'footer-redes' => array(
			'name'        => __( 'Footer — Redes sociales', 'clinica-eterna' ),
			'description' => __( 'Enlaces a redes sociales administrados desde widgets.', 'clinica-eterna' ),
		),
		'footer-copyright' => array(
			'name'        => __( 'Footer — Copyright', 'clinica-eterna' ),
			'description' => __( 'Texto de copyright; si queda vacío se muestra un copyright neutro del sitio.', 'clinica-eterna' ),
		),
	);

	foreach ( $sidebars as $id => $sidebar ) {
		register_sidebar(
			array(
				'id'            => $id,
				'name'          => $sidebar['name'],
				'description'   => $sidebar['description'],
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'clinica_eterna_register_footer_sidebars' );
