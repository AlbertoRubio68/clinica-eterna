<?php
/**
 * Crea la estructura mínima de páginas de clinica eterna (CONT-010).
 *
 * Es idempotente: reutiliza las páginas existentes por slug, no sobrescribe
 * contenido editorial y solo vacía el texto de ejemplo de WordPress.
 * Las páginas se crean sin contenido para que el tema muestre sus
 * placeholders marcados como pendientes; no se inventan textos.
 *
 * Uso (desde la raíz del proyecto):
 *   docker compose exec -T wordpress php < scripts/create-pages.php
 *
 * @package ClinicaEterna
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

$_SERVER['HTTP_HOST']   = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';

require '/var/www/html/wp-load.php';

$apply = in_array( '--apply', $argv, true ) && ! in_array( '--dry-run', $argv, true );
$publish_new = in_array( '--publish-new', $argv, true );

/*
 * Todas las páginas son de primer nivel: los helpers del tema las resuelven
 * con get_page_by_path( $slug ), que no encuentra páginas hijas.
 */
$pages = array(
	array( 'slug' => 'inicio', 'title' => 'Inicio', 'template' => 'default' ),
	array( 'slug' => 'tratamientos', 'title' => 'Tratamientos', 'template' => 'default' ),
	array( 'slug' => 'estetica-avanzada', 'title' => 'Estética avanzada', 'template' => 'page-templates/estetica-avanzada.php' ),
	array( 'slug' => 'medicina-estetica-facial', 'title' => 'Medicina estética facial', 'template' => 'page-templates/medicina-estetica-facial.php' ),
	array( 'slug' => 'medicina-estetica-corporal', 'title' => 'Medicina estética corporal', 'template' => 'page-templates/medicina-estetica-corporal.php' ),
	array( 'slug' => 'regeneracion-calidad-piel', 'title' => 'Regeneración y calidad de la piel', 'template' => 'page-templates/regeneracion-calidad-piel.php' ),
	array( 'slug' => 'tecnologia-medica', 'title' => 'Tecnología médica', 'template' => 'page-templates/tecnologia-medica.php' ),
	array( 'slug' => 'tricologia-medicina-capilar', 'title' => 'Tricología y medicina capilar', 'template' => 'page-templates/tricologia-medicina-capilar.php' ),
	array( 'slug' => 'objetivos', 'title' => 'Objetivos', 'template' => 'page-templates/objetivos.php' ),
	array( 'slug' => 'sobre-nosotros', 'title' => 'Sobre nosotros', 'template' => 'page-templates/sobre-nosotros.php' ),
	array( 'slug' => 'contacto', 'title' => 'Contacto', 'template' => 'page-templates/contacto.php' ),
	// Página de entradas: WordPress usa home.php y no aplica plantillas asignadas.
	array( 'slug' => 'blog', 'title' => 'Blog', 'template' => 'default' ),
	array( 'slug' => 'faqs', 'title' => 'FAQs', 'template' => 'page-templates/faqs.php' ),
	array( 'slug' => 'aviso-legal', 'title' => 'Aviso legal', 'template' => 'page-templates/legal.php' ),
	array( 'slug' => 'politica-privacidad', 'title' => 'Política de privacidad', 'template' => 'page-templates/legal.php' ),
	array( 'slug' => 'politica-cookies', 'title' => 'Política de cookies', 'template' => 'page-templates/legal.php' ),
);

/**
 * Indica si el contenido es texto de ejemplo generado por WordPress.
 *
 * @param string $content Contenido de la página.
 * @return bool
 */
function ce_is_wordpress_sample( $content ) {
	return false !== strpos( $content, 'Esta es una página de ejemplo' )
		|| false !== strpos( $content, 'privacy-policy-tutorial' );
}

$ids = array();

foreach ( $pages as $page ) {
	$existing = get_page_by_path( $page['slug'], OBJECT, 'page' );

	$data = array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => $page['title'],
		'post_name'   => $page['slug'],
		'post_parent' => 0,
	);

	if ( $existing ) {
		$ids[ $page['slug'] ] = $existing->ID;
		echo "Conservada {$existing->ID} /{$page['slug']}/: título, estado, contenido y plantilla intactos.\n";
		continue;
	}
	if ( ! $apply ) {
		echo "Vista previa: crear /{$page['slug']}/ como " . ( $publish_new ? 'publicada' : 'borrador' ) . " con --apply.\n";
		continue;
	}
	$data['post_status'] = $publish_new ? 'publish' : 'draft';
	$data['post_content'] = '';
	$id = wp_insert_post( wp_slash( $data ), true );

	if ( is_wp_error( $id ) ) {
		fwrite( STDERR, "ERROR {$page['slug']}: {$id->get_error_message()}\n" );
		exit( 1 );
	}

	update_post_meta( $id, '_wp_page_template', $page['template'] );
	$ids[ $page['slug'] ] = $id;

	$actual = get_post_field( 'post_name', $id );

	if ( $actual !== $page['slug'] ) {
		fwrite( STDERR, "ERROR slug {$page['slug']} guardado como {$actual}\n" );
		exit( 1 );
	}

	echo ( $existing ? 'Actualizada' : 'Creada' ) . " {$id} /{$page['slug']}/ [{$page['template']}]\n";
}

if ( ! $apply ) { echo "Vista previa terminada. No se modificó contenido ni configuración.\n"; exit( 0 ); }
if ( ! $publish_new ) { echo "Borradores creados. La configuración actual se conserva.\n"; exit( 0 ); }
// Set bootstrap configuration only when it has not already been configured.
// Ajustes → Lectura.
if ( ! get_option( 'page_on_front' ) ) { update_option( 'show_on_front', 'page' ); }
if ( ! get_option( 'page_on_front' ) ) { update_option( 'page_on_front', $ids['inicio'] ); }
if ( ! get_option( 'page_for_posts' ) ) { update_option( 'page_for_posts', $ids['blog'] ); }

// Ajustes → Privacidad.
if ( ! get_option( 'wp_page_for_privacy_policy' ) ) { update_option( 'wp_page_for_privacy_policy', $ids['politica-privacidad'] ); }

// Ajustes → Enlaces permanentes.
// En CLI WordPress no detecta mod_rewrite y escribiría un .htaccess vacío.
if ( ! get_option( 'permalink_structure' ) ) {
add_filter( 'got_rewrite', '__return_true' );
require_once ABSPATH . 'wp-admin/includes/misc.php';
update_option( 'permalink_structure', '/%postname%/' );
$GLOBALS['wp_rewrite']->init();
flush_rewrite_rules( true );
}

echo "Portada: {$ids['inicio']} · Entradas: {$ids['blog']} · Enlaces: /%postname%/\n";
