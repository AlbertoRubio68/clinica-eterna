<?php
/**
 * Archivo de blog para una página normal con slug blog.
 *
 * Si se configura una página de entradas en Ajustes → Lectura, WordPress
 * utiliza `home.php`; este fallback cubre también una página normal.
 *
 * @package ClinicaEterna
 */

$blog_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'paged'               => max( 1, get_query_var( 'paged' ) ),
		'ignore_sticky_posts' => false,
		'suppress_filters'    => false,
	)
);

get_template_part(
	'template-parts/blog/archive',
	null,
	array(
		'query' => $blog_query,
		'title' => get_the_title(),
	)
);

wp_reset_postdata();
