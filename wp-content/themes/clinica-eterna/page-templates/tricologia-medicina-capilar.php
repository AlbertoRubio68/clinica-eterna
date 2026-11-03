<?php
/**
 * Template Name: Tricología y medicina capilar
 * Template Post Type: page
 *
 * Plantilla asignable desde los atributos de una página.
 *
 * @package ClinicaEterna
 */

get_template_part(
	'template-parts/pages/treatment-category',
	'category',
	array(
		'category_name' => __( 'Tricología y medicina capilar', 'clinica-eterna' ),
	)
);
