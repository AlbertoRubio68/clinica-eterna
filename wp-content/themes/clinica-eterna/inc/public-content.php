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

/**
 * Replace only the old reviews carousel, keeping the section and its heading.
 * The home page places the carousel inside an extra container group.
 */
function clinica_eterna_replace_review_carousel( $block, $shortcode_block ) {
	foreach ( $block['innerBlocks'] as $index => $child ) {
		if ( 'core/group' !== $child['blockName'] ) {
			continue;
		}

		$classes = preg_split( '/\s+/', $child['attrs']['className'] ?? '' );
		if ( in_array( 'ce-carousel', $classes, true ) ) {
			$block['innerBlocks'][ $index ] = $shortcode_block;
		} elseif ( in_array( 'ce-container', $classes, true ) ) {
			$block['innerBlocks'][ $index ] = clinica_eterna_replace_review_carousel( $child, $shortcode_block );
		}
	}

	return $block;
}

add_filter( 'render_block_data', static function ( $block ) {
	if ( is_admin() || 'core/group' !== $block['blockName'] ) {
		return $block;
	}

	$classes = preg_split( '/\s+/', $block['attrs']['className'] ?? '' );
	if ( ! in_array( 'ce-home-testimonials', $classes, true ) ) {
		return $block;
	}

	$shortcode_block = parse_blocks( "<!-- wp:shortcode -->\n[trustindex no-registration=google]\n<!-- /wp:shortcode -->" )[0];
	$updated = clinica_eterna_replace_review_carousel( $block, $shortcode_block );
	if ( $updated === $block || shortcode_exists( 'trustindex' ) ) {
		return $updated;
	}

	// With the plugin inactive, omit the section instead of printing raw shortcode.
	return array(
		'blockName'    => null,
		'attrs'        => array(),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	);
} );
