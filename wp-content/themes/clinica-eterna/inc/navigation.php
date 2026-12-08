<?php
/**
 * Menús de navegación del tema.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra las ubicaciones de menú editables desde WordPress.
 *
 * @return void
 */
function clinica_eterna_register_menus() {
	register_nav_menus(
		array(
			'primary'    => __( 'Menú principal', 'clinica-eterna' ),
			'header_cta' => __( 'CTA de reserva en cabecera', 'clinica-eterna' ),
			'legal'      => __( 'Menú legal', 'clinica-eterna' ),
			'footer'     => __( 'Menú de pie', 'clinica-eterna' ),
		)
	);
}
add_action( 'after_setup_theme', 'clinica_eterna_register_menus' );

function clinica_eterna_objective_menu_links( $blocks, $page_url ) {
	$links = array();
	foreach ( $blocks as $block ) {
		$classes = explode( ' ', $block['attrs']['className'] ?? '' );
		$anchor  = $block['attrs']['anchor'] ?? '';
		if ( in_array( 'ce-v3-card', $classes, true ) && $anchor ) {
			if ( preg_match( '/<h[23]\b[^>]*>(.*?)<\/h[23]>/s', serialize_block( $block ), $heading ) ) {
				$links[] = array(
					'title' => html_entity_decode( wp_strip_all_tags( $heading[1] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
					'url'   => $page_url . '#' . rawurlencode( $anchor ),
				);
			}
		} elseif ( ! empty( $block['innerBlocks'] ) ) {
			$links = array_merge( $links, clinica_eterna_objective_menu_links( $block['innerBlocks'], $page_url ) );
		}
	}
	return $links;
}

function clinica_eterna_header_submenus( $items, $args ) {
	if ( 'primary' !== ( $args->theme_location ?? '' ) || is_admin() ) {
		return $items;
	}

	$parents_with_children = array();
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent ) {
			$parents_with_children[ (int) $item->menu_item_parent ] = true;
		}
	}

	$parents = array();
	foreach ( array( 'tratamientos', 'objetivos' ) as $slug ) {
		$page = clinica_eterna_get_page_by_slug( $slug );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			$parents[ $slug ] = $page;
		}
	}

	$result  = array();
	$next_id = -1;
	foreach ( $items as $item ) {
		$result[] = $item;
		if ( $item->menu_item_parent || isset( $parents_with_children[ (int) $item->ID ] ) ) {
			continue;
		}
		foreach ( $parents as $slug => $page ) {
			$page_url = get_permalink( $page );
			if ( untrailingslashit( $item->url ) !== untrailingslashit( $page_url ) ) {
				continue;
			}
			$links = array();
			if ( 'objetivos' === $slug ) {
				$links = clinica_eterna_objective_menu_links( parse_blocks( $page->post_content ), $page_url );
			} else {
				foreach ( array( 'estetica-avanzada', 'tecnologia-medica', 'medicina-estetica-facial', 'regeneracion-calidad-piel', 'medicina-estetica-corporal', 'tricologia-medicina-capilar' ) as $category_slug ) {
					$category = clinica_eterna_get_page_by_slug( $category_slug );
					if ( $category instanceof WP_Post && 'publish' === $category->post_status ) {
						$links[] = array( 'title' => get_the_title( $category ), 'url' => get_permalink( $category ) );
					}
				}
			}
			if ( $links ) {
				$item->classes[] = 'menu-item-has-children';
			}
			foreach ( $links as $link ) {
				$child                   = clone $item;
				$child->ID               = $next_id;
				$child->db_id            = $next_id--;
				$child->menu_item_parent = $item->ID;
				$child->object_id        = 0;
				$child->object           = 'custom';
				$child->type             = 'custom';
				$child->title            = $link['title'];
				$child->post_title       = $link['title'];
				$child->url              = $link['url'];
				$child->target           = '';
				$child->attr_title       = '';
				$child->description      = '';
				$child->xfn              = '';
				$child->classes          = array( 'menu-item', 'ce-header-submenu-item' );
				$child->current          = false;
				$child->current_item_parent   = false;
				$child->current_item_ancestor = false;
				$result[] = $child;
			}
			break;
		}
	}
	return $result;
}
add_filter( 'wp_nav_menu_objects', 'clinica_eterna_header_submenus', 30, 2 );
