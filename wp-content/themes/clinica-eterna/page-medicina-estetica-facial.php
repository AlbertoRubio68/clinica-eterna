<?php
/**
 * Fallback automático para la página con slug medicina-estetica-facial.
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
