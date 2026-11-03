<?php
/**
 * Fallback automático para la página con slug medicina-estetica-corporal.
 *
 * @package ClinicaEterna
 */

get_template_part(
	'template-parts/pages/treatment-category',
	'category',
	array(
		'category_name'   => __( 'Medicina estética corporal', 'clinica-eterna' ),
		'category_layout' => 'body',
	)
);
