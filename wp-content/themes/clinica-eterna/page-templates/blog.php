<?php
/**
 * Template Name: Blog
 * Template Post Type: page
 *
 * Archivo de entradas asignable desde los atributos de una página.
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
