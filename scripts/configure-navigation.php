<?php
/**
 * Configura la navegación mínima de clinica eterna (CONT-021).
 *
 * Es idempotente: crea los menús solo si faltan, añade únicamente enlaces de
 * páginas que existan y no borra ni reordena elementos editados desde
 * WordPress. Los datos de contacto, horarios, redes y copyright se mantienen
 * fuera de este script porque siguen pendientes de confirmación.
 *
 * Uso (desde la raíz del proyecto):
 *   docker compose exec -T wordpress php < scripts/configure-navigation.php
 *
 * @package ClinicaEterna
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

$_SERVER['HTTP_HOST']   = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';

if ( in_array( '--dry-run', $argv, true ) || ! in_array( '--apply', $argv, true ) ) { echo "Vista previa: añadir únicamente menús y enlaces que falten; conservar asignaciones editadas. No se modificó WordPress.\n"; exit( 0 ); }
require '/var/www/html/wp-load.php';

/**
 * Obtiene un menú por slug o lo crea.
 *
 * @param string $slug Slug del menú.
 * @param string $name Nombre visible en wp-admin.
 * @return WP_Term|WP_Error
 */
function ce_get_or_create_menu( $slug, $name ) {
	$menu = wp_get_nav_menu_object( $slug );

	if ( ! $menu ) {
		$menu = get_term_by( 'name', $name, 'nav_menu' );
	}

	if ( $menu ) {
		if ( $menu->slug !== $slug ) {
			$updated = wp_update_term(
				$menu->term_id,
				'nav_menu',
				array( 'slug' => $slug )
			);

			if ( ! is_wp_error( $updated ) ) {
				$menu = wp_get_nav_menu_object( $updated['term_id'] );
			}
		}

		return $menu;
	}

	$menu_id = wp_create_nav_menu( $name );

	if ( is_wp_error( $menu_id ) ) {
		return $menu_id;
	}

	$menu = wp_get_nav_menu_object( $menu_id );

	if ( $menu ) {
		$updated = wp_update_term(
			$menu->term_id,
			'nav_menu',
			array( 'slug' => $slug )
		);

		if ( ! is_wp_error( $updated ) ) {
			$menu = wp_get_nav_menu_object( $updated['term_id'] );
		}
	}

	return $menu ? $menu : new WP_Error( 'ce_menu_missing', "No se pudo recuperar el menú {$slug}" );
}

/**
 * Añade un enlace a página si no existe ya en el menú.
 *
 * @param WP_Term $menu Menú de destino.
 * @param string  $slug Slug de página.
 * @param string  $label Texto visible del enlace.
 * @param int     $parent_item_id ID opcional del elemento padre.
 * @return int|WP_Error ID del elemento existente o creado.
 */
function ce_add_page_menu_item( $menu, $slug, $label, $parent_item_id = 0 ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );

	if ( ! $page instanceof WP_Post ) {
		echo "Omitida /{$slug}/: la página no existe todavía\n";
		return 0;
	}

	$items = wp_get_nav_menu_items( $menu->term_id );

	foreach ( (array) $items as $item ) {
		if ( 'post_type' === $item->type && 'page' === $item->object && (int) $item->object_id === (int) $page->ID ) {
			return (int) $item->ID;
		}
	}

	$item_id = wp_update_nav_menu_item(
		$menu->term_id,
		0,
		array(
			'menu-item-title'     => $label,
			'menu-item-object-id' => $page->ID,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => absint( $parent_item_id ),
		)
	);

	if ( ! is_wp_error( $item_id ) ) {
		echo "Añadido {$label} → /{$slug}/ en {$menu->name}\n";
	}

	return $item_id;
}

/**
 * Configuración de menús y sus ubicaciones registradas por el tema.
 *
 * @var array<string, array{name: string, items: array<int, array{slug: string, label: string, parent?: string}>}>
 */
$menus = array(
	'ce-menu-principal' => array(
		'name'  => 'Menú principal',
		'items' => array(
			array( 'slug' => 'inicio', 'label' => 'Inicio' ),
			array( 'slug' => 'tratamientos', 'label' => 'Tratamientos' ),
			array( 'slug' => 'estetica-avanzada', 'label' => 'Estética avanzada', 'parent' => 'tratamientos' ),
			array( 'slug' => 'medicina-estetica-facial', 'label' => 'Medicina estética facial', 'parent' => 'tratamientos' ),
			array( 'slug' => 'medicina-estetica-corporal', 'label' => 'Medicina estética corporal', 'parent' => 'tratamientos' ),
			array( 'slug' => 'regeneracion-calidad-piel', 'label' => 'Regeneración y calidad de la piel', 'parent' => 'tratamientos' ),
			array( 'slug' => 'tecnologia-medica', 'label' => 'Tecnología médica', 'parent' => 'tratamientos' ),
			array( 'slug' => 'tricologia-medicina-capilar', 'label' => 'Tricología y medicina capilar', 'parent' => 'tratamientos' ),
			array( 'slug' => 'objetivos', 'label' => 'Objetivos' ),
			array( 'slug' => 'sobre-nosotros', 'label' => 'Sobre nosotros' ),
			array( 'slug' => 'contacto', 'label' => 'Contacto' ),
		),
	),
	'ce-menu-reserva' => array(
		'name'  => 'CTA de reserva',
		'items' => array(
			array( 'slug' => 'contacto', 'label' => 'Solicitar una cita' ),
		),
	),
	'ce-menu-legal' => array(
		'name'  => 'Menú legal',
		'items' => array(
			array( 'slug' => 'aviso-legal', 'label' => 'Aviso legal' ),
			array( 'slug' => 'politica-privacidad', 'label' => 'Política de privacidad' ),
			array( 'slug' => 'politica-cookies', 'label' => 'Política de cookies' ),
		),
	),
	'ce-menu-footer' => array(
		'name'  => 'Enlaces del pie',
		'items' => array(
			array( 'slug' => 'tratamientos', 'label' => 'Tratamientos' ),
			array( 'slug' => 'objetivos', 'label' => 'Objetivos' ),
			array( 'slug' => 'sobre-nosotros', 'label' => 'Sobre nosotros' ),
			array( 'slug' => 'contacto', 'label' => 'Contacto' ),
			array( 'slug' => 'faqs', 'label' => 'FAQs' ),
		),
	),
);

$menu_objects = array();

foreach ( $menus as $slug => $configuration ) {
	$menu = ce_get_or_create_menu( $slug, $configuration['name'] );

	if ( is_wp_error( $menu ) ) {
		fwrite( STDERR, "ERROR {$slug}: {$menu->get_error_message()}\n" );
		exit( 1 );
	}

	$menu_objects[ $slug ] = $menu;
	$item_ids             = array();

	foreach ( $configuration['items'] as $item ) {
		$parent_id = 0;

		if ( ! empty( $item['parent'] ) && isset( $item_ids[ $item['parent'] ] ) ) {
			$parent_id = $item_ids[ $item['parent'] ];
		}

		$item_id = ce_add_page_menu_item( $menu, $item['slug'], $item['label'], $parent_id );

		if ( is_wp_error( $item_id ) ) {
			fwrite( STDERR, "ERROR {$slug}/{$item['slug']}: {$item_id->get_error_message()}\n" );
			exit( 1 );
		}

		$item_ids[ $item['slug'] ] = absint( $item_id );
	}
}

$locations = get_nav_menu_locations();
$locations['primary'] = ! empty( $locations['primary'] ) ? $locations['primary'] : $menu_objects[ 'ce-menu-principal' ]->term_id;
$locations['header_cta'] = ! empty( $locations['header_cta'] ) ? $locations['header_cta'] : $menu_objects[ 'ce-menu-reserva' ]->term_id;
$locations['legal'] = ! empty( $locations['legal'] ) ? $locations['legal'] : $menu_objects[ 'ce-menu-legal' ]->term_id;
$locations['footer'] = ! empty( $locations['footer'] ) ? $locations['footer'] : $menu_objects[ 'ce-menu-footer' ]->term_id;
set_theme_mod( 'nav_menu_locations', $locations );

echo "Ubicaciones asignadas: primary, header_cta, legal y footer\n";
