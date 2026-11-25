<?php
/**
 * Configuración general del tema.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configura las capacidades base del tema.
 *
 * @return void
 */
function clinica_eterna_setup() {
	load_theme_textdomain( 'clinica-eterna', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 160,
			'width'       => 480,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'search-form',
			'script',
			'style',
		)
	);

	add_image_size( 'clinica-eterna-hero', 1600, 900, true );
	add_image_size( 'clinica-eterna-card', 800, 600, true );
	add_image_size( 'clinica-eterna-square', 800, 800, true );
}
add_action( 'after_setup_theme', 'clinica_eterna_setup' );

/**
 * Conserva el orden editorial para entradas con la misma fecha de publicación.
 */
function clinica_eterna_blog_order( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_home() && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', array( 'date' => 'DESC', 'menu_order' => 'ASC', 'ID' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'clinica_eterna_blog_order' );
