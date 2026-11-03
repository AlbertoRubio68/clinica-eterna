<?php
/**
 * Template Name: Medicina estética facial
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
		'category_name' => __( 'Medicina estética facial', 'clinica-eterna' ),
	)
);
