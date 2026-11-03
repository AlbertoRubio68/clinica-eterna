<?php
/**
 * Template Name: Regeneración y calidad de la piel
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
		'category_name' => __( 'Regeneración y calidad de la piel', 'clinica-eterna' ),
	)
);
