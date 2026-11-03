<?php
/**
 * Fallback automático para la página con slug estetica-avanzada.
 *
 * @package ClinicaEterna
 */

get_template_part(
	'template-parts/pages/treatment-category',
	'category',
	array(
		'category_name' => __( 'Estética avanzada', 'clinica-eterna' ),
	)
);
