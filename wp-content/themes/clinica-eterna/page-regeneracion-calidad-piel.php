<?php
/**
 * Fallback automático para la página con slug regeneracion-calidad-piel.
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
