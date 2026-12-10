<?php
/**
 * Funciones auxiliares compartidas del tema.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve la versión declarada por el tema para invalidar la caché de assets.
 *
 * @return string
 */
function clinica_eterna_get_theme_version() {
	static $version = null;

	if ( null === $version ) {
		$theme   = wp_get_theme( get_stylesheet() );
		$version = $theme->get( 'Version' );

		if ( ! $version ) {
			$version = '1.0.0';
		}
	}

	return $version;
}

/**
 * Devuelve la URL de contacto para los CTAs de reserva.
 *
 * @return string
 */
function clinica_eterna_get_contact_url() {
	return clinica_eterna_get_page_url( 'contacto', '/contacto/' );
}

/**
 * Devuelve una página en el idioma actual cuando Polylang está disponible.
 *
 * @param int|WP_Post $page Página o ID de página original.
 * @return WP_Post|null
 */
function clinica_eterna_get_translated_page( $page ) {
	if ( is_numeric( $page ) ) {
		$page = get_post( absint( $page ) );
	}

	if ( ! $page instanceof WP_Post ) {
		return null;
	}

	if ( function_exists( 'pll_get_post' ) ) {
		$translated_id = pll_get_post( $page->ID );

		if ( $translated_id ) {
			$translated_page = get_post( $translated_id );

			if ( $translated_page instanceof WP_Post ) {
				return $translated_page;
			}
		}
	}

	return $page;
}

/**
 * Devuelve una página por slug, resolviendo su traducción si procede.
 *
 * @param string $slug Slug canónico de la página.
 * @return WP_Post|null
 */
function clinica_eterna_get_page_by_slug( $slug ) {
	$page = get_page_by_path( sanitize_title( $slug ), OBJECT, 'page' );

	return clinica_eterna_get_translated_page( $page );
}

/**
 * Devuelve la URL de una página o una ruta interna de fallback.
 *
 * @param string $slug Slug canónico de la página.
 * @param string $fallback_path Ruta interna sin dominio.
 * @return string
 */
function clinica_eterna_get_page_url( $slug, $fallback_path = '/' ) {
	$page = clinica_eterna_get_page_by_slug( $slug );

	if ( $page instanceof WP_Post ) {
		$page_url = get_permalink( $page );

		if ( $page_url ) {
			return $page_url;
		}
	}

	return home_url( '/' . ltrim( $fallback_path, '/' ) );
}

/**
 * Devuelve clases CSS sanitizadas y consistentes para un componente.
 *
 * @param string          $base_class Clase base.
 * @param string[]        $modifiers Modificadores del componente.
 * @param string[]|string $additional Clases adicionales.
 * @return string
 */
function clinica_eterna_get_css_classes( $base_class, $modifiers = array(), $additional = array() ) {
	$classes = array( sanitize_html_class( $base_class ) );

	foreach ( (array) $modifiers as $modifier ) {
		$modifier = sanitize_html_class( $modifier );

		if ( $modifier ) {
			$classes[] = $modifier;
		}
	}

	foreach ( (array) $additional as $class ) {
		$class = sanitize_html_class( $class );

		if ( $class ) {
			$classes[] = $class;
		}
	}

	return implode( ' ', array_unique( array_filter( $classes ) ) );
}

/**
 * Devuelve un placeholder accesible para una imagen pendiente.
 *
 * @param string          $label Texto del placeholder.
 * @param string[]|string $additional Clases adicionales.
 * @return string
 */
function clinica_eterna_get_image_placeholder( $label = '', $additional = array() ) {
	$label = $label ? $label : __( 'Imagen pendiente de confirmar', 'clinica-eterna' );
	$class = clinica_eterna_get_css_classes( 'ce-image-placeholder', array(), $additional );

	return sprintf(
		'<div class="%1$s" role="img" aria-label="%2$s"><span>%3$s</span></div>',
		esc_attr( $class ),
		esc_attr( $label ),
		esc_html( $label )
	);
}

/**
 * Devuelve una imagen incluida en el tema, opcionalmente con variante móvil.
 *
 * Se usa para recursos visuales aportados junto al tema cuando todavía no se
 * han cargado en la Biblioteca de medios. Los contenidos editoriales siguen
 * viviendo en WordPress y no se deducen de la imagen.
 *
 * @param string          $path Ruta relativa a la imagen de escritorio.
 * @param string          $alt Texto alternativo.
 * @param string          $mobile_path Ruta relativa opcional para móvil.
 * @param string[]|string $additional Clases adicionales.
 * @param string          $loading Estrategia de carga.
 * @param string          $fetchpriority Prioridad de descarga (`high`, `low` o `auto`).
 * @return string
 */
function clinica_eterna_get_theme_image( $path, $alt = '', $mobile_path = '', $additional = array(), $loading = 'lazy', $fetchpriority = '' ) {
	$path = clinica_eterna_original_image_path( $path );

	if ( ! $path || ! file_exists( get_theme_file_path( $path ) ) ) {
		return '';
	}

	$mobile_path = clinica_eterna_original_image_path( $mobile_path );
	$mobile_file = $mobile_path ? get_theme_file_path( $mobile_path ) : '';
	$mobile_path = $mobile_path && file_exists( $mobile_file ) ? $mobile_path : '';
	$loading     = in_array( $loading, array( 'lazy', 'eager' ), true ) ? $loading : 'lazy';
	$fetchpriority = in_array( $fetchpriority, array( 'high', 'low', 'auto' ), true ) ? $fetchpriority : '';
	$class       = clinica_eterna_get_css_classes( 'ce-theme-image', array(), $additional );
	$info        = clinica_eterna_image_manifest()[ $path ] ?? array();
	$dimensions  = $info ? array( $info['width'], $info['height'] ) : getimagesize( get_theme_file_path( $path ) );
	$attributes  = array(
		'class'    => $class,
		'src'      => get_theme_file_uri( $path ),
		'alt'      => $alt,
		'loading'  => $loading,
		'decoding' => 'async',
	);

	if ( is_array( $dimensions ) ) {
		$attributes['width']  = absint( $dimensions[0] );
		$attributes['height'] = absint( $dimensions[1] );
	}

	if ( $fetchpriority ) {
		$attributes['fetchpriority'] = $fetchpriority;
	}

	$attribute_html = '';

	foreach ( $attributes as $attribute => $value ) {
		$attribute_html .= sprintf( ' %1$s="%2$s"', esc_attr( $attribute ), esc_attr( $value ) );
	}

	$image = sprintf( '<img%1$s />', $attribute_html );

	if ( $mobile_path ) {
		return sprintf(
			'<picture><source media="(max-width: 767px)" srcset="%1$s" />%2$s</picture>',
			esc_url( get_theme_file_uri( $mobile_path ) ),
			$image
		);
	}

	return $image;
}

/**
 * Devuelve una imagen responsive de la biblioteca de medios.
 *
 * WordPress añade srcset, sizes, width, height y el alt del adjunto.
 *
 * @param int             $attachment_id ID del adjunto.
 * @param string          $size Tamaño registrado de imagen.
 * @param string          $alt Texto alternativo opcional.
 * @param string[]|string $additional Clases adicionales.
 * @return string
 */
function clinica_eterna_get_responsive_image( $attachment_id, $size = 'large', $alt = '', $additional = array() ) {
	$attachment_id = absint( $attachment_id );

	if ( ! $attachment_id ) {
		return clinica_eterna_get_image_placeholder( '', $additional );
	}

	if ( ! $alt ) {
		$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	}

	if ( ! $alt ) {
		$alt = get_the_title( $attachment_id );
	}

	$attributes = array(
		'class' => clinica_eterna_get_css_classes( 'ce-responsive-image', array(), $additional ),
		'alt'   => $alt,
	);
	$image  = wp_get_attachment_image( $attachment_id, $size, false, $attributes );

	return $image ? $image : clinica_eterna_get_image_placeholder( '', $additional );
}

/**
 * Devuelve la imagen destacada de una entrada o su placeholder.
 *
 * @param int             $post_id ID de la entrada.
 * @param string          $size Tamaño registrado de imagen.
 * @param string          $alt Texto alternativo opcional.
 * @param string[]|string $additional Clases adicionales.
 * @return string
 */
function clinica_eterna_get_post_image( $post_id = 0, $size = 'large', $alt = '', $additional = array() ) {
	$post_id       = $post_id ? absint( $post_id ) : get_the_ID();
	$attachment_id = get_post_thumbnail_id( $post_id );

	if ( ! $attachment_id ) {
		return clinica_eterna_get_image_placeholder( '', $additional );
	}

	if ( ! $alt ) {
		$alt = get_the_title( $post_id );
	}

	return clinica_eterna_get_responsive_image( $attachment_id, $size, $alt, $additional );
}

/**
 * Mantiene cerradas al cargar las tarjetas Saber más, incluido el contenido ya guardado.
 *
 * @param string $html HTML del bloque Details.
 * @return string
 */
function clinica_eterna_close_card_details( $html ) {
	$tags = new WP_HTML_Tag_Processor( $html );

	if ( $tags->next_tag( 'DETAILS' ) && ( $tags->has_class( 'ce-v3-card__details' ) || $tags->has_class( 'ce-faq-item' ) ) ) {
		$tags->remove_attribute( 'open' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/details', 'clinica_eterna_close_card_details' );

/** Whether editable content replaces the initial WordPress scaffold. */
function clinica_eterna_has_editorial_content( $raw ) {
	if ( ! trim( $raw ) ) { return false; }
	$text = wp_strip_all_tags( $raw );
	foreach ( array( 'Te damos la bienvenida a WordPress.', 'Welcome to WordPress.' ) as $marker ) {
		if ( str_contains( $text, $marker ) ) { return false; }
	}
	return true;
}
