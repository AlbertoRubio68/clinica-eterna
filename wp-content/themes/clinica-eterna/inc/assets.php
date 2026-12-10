<?php
/** Ordered public/editor styles, loaded by page family. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function clinica_eterna_register_typography() {
	wp_register_style( 'clinica-eterna-typography', get_theme_file_uri( 'assets/css/typography.css' ), array(), clinica_eterna_get_theme_version() );
}
add_action( 'init', 'clinica_eterna_register_typography' );

function clinica_eterna_page_layout( $post = null ) {
	$post = get_post( $post );
	if ( ! is_admin() && ( is_home() || is_archive() || is_search() ) ) { return 'blog'; }
	if ( ! $post ) { return 'generic'; }
	$original = clinica_eterna_get_default_language_post( $post );
	if ( 'page' === get_option( 'show_on_front' ) && in_array( (int) get_option( 'page_on_front' ), array( $post->ID, $original->ID ), true ) ) { return 'home'; }
	if ( 'post' === $post->post_type ) { return 'post'; }
	$templates = array(
		'page-templates/estetica-avanzada.php' => 'catalogue',
		'page-templates/medicina-estetica-facial.php' => 'catalogue',
		'page-templates/medicina-estetica-corporal.php' => 'catalogue',
		'page-templates/regeneracion-calidad-piel.php' => 'catalogue',
		'page-templates/tricologia-medicina-capilar.php' => 'catalogue',
		'page-templates/tecnologia-medica.php' => 'technology',
		'page-templates/objetivos.php' => 'objectives',
		'page-templates/sobre-nosotros.php' => 'about',
		'page-templates/contacto.php' => 'contact',
		'page-templates/faqs.php' => 'faqs',
		'page-templates/legal.php' => 'legal',
		'page-templates/blog.php' => 'blog',
	);
	$slugs = array( 'sobre-nosotros' => 'about', 'about' => 'about', 'contacto' => 'contact', 'tratamientos' => 'treatments', 'objetivos' => 'objectives', 'tecnologia-medica' => 'technology', 'regeneracion-calidad-piel' => 'catalogue', 'faqs' => 'faqs', 'aviso-legal' => 'legal', 'politica-privacidad' => 'legal', 'politica-cookies' => 'legal', 'terminos-y-condiciones' => 'legal' );
	$template = get_page_template_slug( $post ) ?: get_page_template_slug( $original );
	return $templates[ $template ] ?? $slugs[ $original->post_name ] ?? 'generic';
}

function clinica_eterna_style_modules( $layout ) {
	// This order is the original cascade. Cross-family rules retain their position.
	$modules = array(
		'layout' => array(),
		'cards' => array(),
		'home' => array( 'home', 'about', 'contact' ),
		'content' => array( 'about', 'contact', 'treatments', 'objectives', 'technology', 'catalogue', 'blog', 'post', 'faqs', 'legal', 'generic' ),
		'home-blocks' => array(), // Shared Gutenberg wrappers also apply to editorial pages.
		'about' => array( 'about', 'contact' ),
		'clinic-pages' => array( 'home', 'about', 'contact' ),
		'editorial-layout' => array( 'about', 'contact', 'treatments', 'objectives', 'technology', 'catalogue' ),
		'home-overrides' => array( 'home', 'about' ),
		'editorial-content' => array( 'treatments', 'objectives', 'technology', 'catalogue', 'blog', 'post', 'faqs', 'legal', 'generic' ),
		'integrations' => array(),
	);
	return array_keys( array_filter( $modules, static fn( $layouts ) => ! $layouts || in_array( $layout, $layouts, true ) ) );
}

function clinica_eterna_enqueue_styles() {
	$version = clinica_eterna_get_theme_version();
	wp_enqueue_style( 'clinica-eterna-style', get_theme_file_uri( 'style.css' ), array(), $version );
	wp_enqueue_style( 'clinica-eterna-tokens', get_theme_file_uri( 'assets/css/tokens.css' ), array( 'clinica-eterna-style', 'clinica-eterna-typography' ), $version );
	wp_enqueue_style( 'clinica-eterna-header', get_theme_file_uri( 'assets/css/header.css' ), array( 'clinica-eterna-tokens' ), $version );
	$previous = 'clinica-eterna-header';
	foreach ( clinica_eterna_style_modules( clinica_eterna_page_layout() ) as $module ) {
		$handle = 'clinica-eterna-' . $module;
		wp_enqueue_style( $handle, get_theme_file_uri( 'assets/css/' . $module . '.css' ), array( $previous ), $version );
		$previous = $handle;
	}
}
add_action( 'wp_enqueue_scripts', 'clinica_eterna_enqueue_styles' );

function clinica_eterna_enqueue_editor_typography() {
	if ( ! is_admin() ) { return; }
	$screen = get_current_screen();
	if ( $screen && $screen->is_block_editor() ) { wp_enqueue_style( 'clinica-eterna-typography' ); }
}
add_action( 'enqueue_block_assets', 'clinica_eterna_enqueue_editor_typography' );

function clinica_eterna_enqueue_canvas_assets() {
	$post = get_post();
	if ( ! $post || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) { return; }
	$layout = clinica_eterna_page_layout( $post );
	$classes = 'home' === $layout ? array( 'ce-home', 'ce-home-editorial' ) : array( 'ce-editorial-page', 'ce-editorial-page--' . $layout );
	$styles = array( 'assets/css/tokens.css', 'assets/css/header.css' );
	foreach ( clinica_eterna_style_modules( $layout ) as $module ) { $styles[] = 'assets/css/' . $module . '.css'; }
	$styles[] = 'assets/css/editor-canvas.css';
	add_theme_support( 'editor-styles' );
	add_editor_style( $styles );
	wp_enqueue_script( 'clinica-eterna-editor-canvas', get_theme_file_uri( 'assets/js/editor-canvas.js' ), array( 'wp-dom-ready' ), clinica_eterna_get_theme_version(), true );
	wp_add_inline_script( 'clinica-eterna-editor-canvas', 'window.clinicaEternaCanvasClasses = ' . wp_json_encode( $classes ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'clinica_eterna_enqueue_canvas_assets' );

function clinica_eterna_enqueue_scripts() {
	wp_enqueue_script( 'clinica-eterna-navigation', get_theme_file_uri( 'assets/js/navigation.js' ), array(), clinica_eterna_get_theme_version(), true );
}
add_action( 'wp_enqueue_scripts', 'clinica_eterna_enqueue_scripts' );
