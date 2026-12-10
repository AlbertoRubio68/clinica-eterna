<?php
/** Confirmed public destinations and removal of internal editorial instructions. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function clinica_eterna_skinlab_url() {
	return clinica_eterna_integrations()['skinlab'];
}

function clinica_eterna_skinlab_links( $html, $products = false ) {
	return preg_replace_callback( '~<a\b[^>]*>.*?</a>~s', static function ( $match ) use ( $products ) {
		$label = ce_v5_key( wp_strip_all_tags( $match[0] ) );
		if ( ! str_contains( $label, 'eternaskinlab' ) && ! ( $products && in_array( $label, array( 'verproductos', 'veureproductes', 'veureelsproductes', 'consultaproductes', 'consultaelsproductes' ), true ) ) ) { return $match[0]; }
		$tags = new WP_HTML_Tag_Processor( $match[0] );
		if ( $tags->next_tag( 'A' ) ) { $tags->set_attribute( 'href', clinica_eterna_skinlab_url() ); }
		return $tags->get_updated_html();
	}, $html );
}

add_filter( 'wp_nav_menu_objects', static function ( $items ) {
	foreach ( $items as $item ) {
		if ( str_contains( ce_v5_key( $item->title ), 'eternaskinlab' ) ) { $item->url = clinica_eterna_skinlab_url(); }
	}
	return $items;
} );
add_filter( 'widget_text', 'clinica_eterna_skinlab_links', 20 );
add_filter( 'widget_block_content', 'clinica_eterna_skinlab_links', 20 );
add_filter( 'render_block', static function ( $html, $block ) {
	if ( is_admin() ) { return $html; }
	$class = $block['attrs']['className'] ?? '';
	$products = str_contains( $class, 'ce-figma-split--products' ) || str_contains( $class, 'ce-home-skinlab' );
	return $products ? clinica_eterna_skinlab_links( $html, true ) : $html;
}, 30, 2 );

function clinica_eterna_is_legal_post( $post = null ) {
	$post = get_post( $post );
	return $post && in_array( $post->post_name, array( 'aviso-legal', 'avis-legal', 'politica-privacidad', 'politica-de-privacitat', 'politica-cookies', 'politica-de-galetes', 'terminos-y-condiciones', 'termes-i-condicions' ), true );
}

function clinica_eterna_remove_legal_notes( $html ) {
	// Unknown legal identities, dates, terms and providers are never invented.
	// Remove the whole unconfirmed field/instruction, not just its brackets.
	$html = preg_replace_callback( '~<(p|li)\b[^>]*>.*?</\1>~s', static function ( $match ) {
		$text = html_entity_decode( wp_strip_all_tags( $match[0] ), ENT_QUOTES, 'UTF-8' );
		return preg_match( '/\[[^\]\n]+\]/u', $text ) ? '' : $match[0];
	}, $html );
	$html = preg_replace_callback( '~<figure\b[^>]*class="[^"]*wp-block-table[^"]*"[^>]*>.*?</figure>~s', static function ( $match ) {
		return preg_match( '/\[(?:COOKIE|GALETA)\s+1\]/i', $match[0] ) ? '' : $match[0];
	}, $html );
	return preg_replace( '~<ul\b[^>]*>\s*</ul>~s', '', $html );
}

add_filter( 'the_content', static function ( $html ) {
	if ( ! is_admin() && clinica_eterna_is_legal_post() ) { return clinica_eterna_remove_legal_notes( $html ); }
	return $html;
}, 30 );
