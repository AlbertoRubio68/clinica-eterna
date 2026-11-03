<?php
/**
 * Fallback automático para la página con slug tricologia-medicina-capilar.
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
