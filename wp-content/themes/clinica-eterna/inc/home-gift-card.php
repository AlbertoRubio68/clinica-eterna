<?php
/**
 * Sección de tarjeta regalo en la portada.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'render_block', static function ( $content, $block ) {
	if ( is_admin() || ! is_front_page() || empty( $block['attrs']['className'] ) ) {
		return $content;
	}

	$classes = explode( ' ', $block['attrs']['className'] );
	if ( ! in_array( 'ce-home-section--technologies', $classes, true ) ) {
		return $content;
	}

	$gift_card_url = clinica_eterna_integrations()['gift_card'];
	$button        = $gift_card_url
		? '<a class="wp-block-button__link wp-element-button ce-button ce-button--outline" href="' . esc_url( $gift_card_url ) . '">' . esc_html__( 'Ver tarjeta regalo', 'clinica-eterna' ) . '</a>'
		: '<button class="wp-block-button__link wp-element-button ce-button ce-button--outline" type="button" disabled>' . esc_html__( 'Ver tarjeta regalo', 'clinica-eterna' ) . '</button>';

	$section = '<section class="ce-home-gift-card" aria-labelledby="ce-home-gift-card-title"><div class="ce-home-gift-card__content"><h2 id="ce-home-gift-card-title">' . esc_html__( '¿Estás buscando el regalo perfecto?', 'clinica-eterna' ) . '</h2><p>' . esc_html__( 'Sorprende con nuestra tarjeta regalo de ETERNA. Un detalle para regalar bienestar y dedicar tiempo a uno mismo.', 'clinica-eterna' ) . '</p><div class="wp-block-buttons"><div class="wp-block-button">' . $button . '</div></div></div></section>';

	return $content . $section;
}, 20, 2 );
