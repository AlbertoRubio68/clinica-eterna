<?php
/**
 * Carga de hojas de estilo y otros assets del tema.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra las fuentes locales compartidas por la web y Gutenberg.
 *
 * @return void
 */
function clinica_eterna_register_typography() {
	wp_register_style(
		'clinica-eterna-typography',
		get_theme_file_uri( 'assets/css/typography.css' ),
		array(),
		clinica_eterna_get_theme_version()
	);
}
add_action( 'init', 'clinica_eterna_register_typography' );

/**
 * Carga la tipografía en el lienzo del editor de bloques.
 *
 * @return void
 */
function clinica_eterna_enqueue_editor_typography() {
	if ( ! is_admin() ) {
		return;
	}

	$screen = get_current_screen();
	if ( $screen && $screen->is_block_editor() ) {
		wp_enqueue_style( 'clinica-eterna-typography' );
	}
}
add_action( 'enqueue_block_assets', 'clinica_eterna_enqueue_editor_typography' );

/**
 * Usa los estilos públicos en el lienzo de las páginas editoriales.
 *
 * @return void
 */
function clinica_eterna_enqueue_canvas_assets() {
	$post = get_post();
	if ( ! $post || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		return;
	}

	$original = clinica_eterna_get_default_language_post( $post );
	$front_id = (int) get_option( 'page_on_front' );
	if ( 'page' === get_option( 'show_on_front' ) && in_array( $front_id, array( $post->ID, $original->ID ), true ) ) {
		$classes = array( 'ce-home', 'ce-home-editorial' );
	} else {
		$templates = array(
			'page-templates/estetica-avanzada.php'          => 'catalogue',
			'page-templates/medicina-estetica-facial.php'    => 'catalogue',
			'page-templates/medicina-estetica-corporal.php'  => 'catalogue',
			'page-templates/tricologia-medicina-capilar.php'  => 'catalogue',
			'page-templates/faqs.php'                      => 'faqs',
			'page-templates/legal.php'                     => 'legal',
			'page-templates/sobre-nosotros.php'    => 'about',
			'page-templates/contacto.php'         => 'contact',
			'page-templates/objetivos.php'        => 'objectives',
			'page-templates/tecnologia-medica.php' => 'technology',
		);
		$slugs = array(
			'sobre-nosotros'    => 'about',
			'about'             => 'about',
			'contacto'          => 'contact',
			'tratamientos'      => 'treatments',
			'objetivos'         => 'objectives',
			'tecnologia-medica' => 'technology',
		);
		$template = get_page_template_slug( $post ) ?: get_page_template_slug( $original );
		$layout   = $template ? ( $templates[ $template ] ?? '' ) : ( $slugs[ $original->post_name ] ?? '' );
		if ( 'post' === $post->post_type ) {
			$layout = 'post';
		}
		if ( ! $layout ) {
			return;
		}

		$classes = array( 'ce-editorial-page', 'ce-editorial-page--' . $layout );
	}

	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/tokens.css', 'assets/css/header.css', 'assets/css/home.css', 'assets/css/editor-canvas.css' ) );

	wp_enqueue_script(
		'clinica-eterna-editor-canvas',
		get_theme_file_uri( 'assets/js/editor-canvas.js' ),
		array( 'wp-dom-ready' ),
		clinica_eterna_get_theme_version(),
		true
	);
	wp_add_inline_script( 'clinica-eterna-editor-canvas', 'window.clinicaEternaCanvasClasses = ' . wp_json_encode( $classes ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'clinica_eterna_enqueue_canvas_assets' );

/**
 * Carga la cadena de estilos del tema con una única versión de caché.
 *
 * @return void
 */
function clinica_eterna_enqueue_styles() {
	$version = clinica_eterna_get_theme_version();

	$styles = array(
		'clinica-eterna-style'  => array(
			'file'         => 'style.css',
			'dependencies' => array(),
		),
		'clinica-eterna-tokens' => array(
			'file'         => 'assets/css/tokens.css',
			'dependencies' => array( 'clinica-eterna-style', 'clinica-eterna-typography' ),
		),
		'clinica-eterna-header' => array(
			'file'         => 'assets/css/header.css',
			'dependencies' => array( 'clinica-eterna-tokens' ),
		),
		'clinica-eterna-home'   => array(
			'file'         => 'assets/css/home.css',
			'dependencies' => array( 'clinica-eterna-header' ),
		),
		'clinica-eterna-tienda' => array(
			'file'         => 'assets/css/tienda.css',
			'dependencies' => array( 'clinica-eterna-home' ),
		),
	);

	foreach ( $styles as $handle => $style ) {
		wp_enqueue_style(
			$handle,
			get_theme_file_uri( $style['file'] ),
			$style['dependencies'],
			$version
		);
	}
}
add_action( 'wp_enqueue_scripts', 'clinica_eterna_enqueue_styles' );

/**
 * Carga la navegación móvil sin dependencias externas.
 *
 * @return void
 */
function clinica_eterna_enqueue_scripts() {
	wp_enqueue_script(
		'clinica-eterna-navigation',
		get_theme_file_uri( 'assets/js/navigation.js' ),
		array(),
		clinica_eterna_get_theme_version(),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'clinica_eterna_enqueue_scripts' );
