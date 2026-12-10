<?php
/** Image delivery without changing editable blocks or source photographs. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function clinica_eterna_image_manifest() {
	static $manifest;
	if ( null === $manifest ) {
		$manifest = json_decode( file_get_contents( __DIR__ . '/image-manifest.json' ), true ) ?: array();
	}
	return $manifest;
}

function clinica_eterna_asset_aliases() {
	static $aliases;
	if ( null === $aliases ) {
		$aliases = json_decode( file_get_contents( __DIR__ . '/asset-aliases.json' ), true ) ?: array();
	}
	return $aliases;
}

function clinica_eterna_theme_asset_path( $url ) {
	$path = rawurldecode( (string) wp_parse_url( $url, PHP_URL_PATH ) );
	$prefix = trailingslashit( (string) wp_parse_url( get_theme_file_uri(), PHP_URL_PATH ) );
	return str_starts_with( $path, $prefix ) ? substr( $path, strlen( $prefix ) ) : '';
}

function clinica_eterna_deliver_images( $html, $hero = false ) {
	$tags = new WP_HTML_Tag_Processor( $html );
	$manifest = clinica_eterna_image_manifest();
	while ( $tags->next_tag( 'IMG' ) ) {
		$path = clinica_eterna_theme_asset_path( (string) $tags->get_attribute( 'src' ) );
		if ( ! $path ) { continue; }
		$path = clinica_eterna_original_image_path( $path );
		$info = $manifest[ $path ] ?? array();
		$tags->set_attribute( 'src', get_theme_file_uri( $path ) );
		if ( ! empty( $info['width'] ) && ! empty( $info['height'] ) ) {
			$tags->set_attribute( 'width', $info['width'] );
			$tags->set_attribute( 'height', $info['height'] );
		}
		$tags->set_attribute( 'loading', $hero || 'eager' === $tags->get_attribute( 'loading' ) ? 'eager' : 'lazy' );
		$tags->set_attribute( 'decoding', 'async' );
		if ( $hero ) { $tags->set_attribute( 'fetchpriority', 'high' ); }
	}

	// Adjacent desktop/mobile image blocks remain independently editable in Gutenberg.
	// Only the public response combines them; CSS hiding alone still downloads both.
	$html = $tags->get_updated_html();
	$pair = '~(<figure\b[^>]*class="[^"]*\bce-desktop-only\b[^"]*"[^>]*>\s*<img\b[^>]*>\s*</figure>)\s*(<figure\b[^>]*class="[^"]*\bce-mobile-only\b[^"]*"[^>]*>\s*<img\b[^>]*>\s*</figure>)~s';
	return preg_replace_callback( $pair, static function ( $match ) use ( $manifest ) {
		$mobile = new WP_HTML_Tag_Processor( $match[2] );
		if ( ! $mobile->next_tag( 'IMG' ) ) { return $match[0]; }
		$url = (string) $mobile->get_attribute( 'src' );
		$info = $manifest[ clinica_eterna_theme_asset_path( $url ) ] ?? array();
		$source = '<source media="(max-width: 767px)" srcset="' . esc_url( $url ) . '"';
		if ( ! empty( $info['width'] ) && ! empty( $info['height'] ) ) {
			$source .= ' width="' . (int) $info['width'] . '" height="' . (int) $info['height'] . '"';
		}
		$source .= '>';
		$desktop = new WP_HTML_Tag_Processor( $match[1] );
		$desktop->next_tag( 'FIGURE' );
		$desktop->remove_class( 'ce-desktop-only' );
		$figure = $desktop->get_updated_html();
		return preg_replace( '~(<img\b[^>]*>)~s', '<picture>' . $source . '$1</picture>', $figure, 1 );
	}, $html );
}

add_filter( 'render_block', static function ( $html, $block ) {
	if ( is_admin() ) { return $html; }
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	$hero = (bool) array_intersect( $classes, array( 'ce-home-hero__image', 'ce-figma-about-hero__image', 'ce-figma-contact-hero__image', 'ce-v3-hero__media', 'ce-v4-post-cover' ) );
	if ( ( $hero || 'core/image' === $block['blockName'] || ( in_array( $block['blockName'], array( 'core/group', 'core/column', 'core/columns' ), true ) && str_contains( $html, 'ce-mobile-only' ) ) ) && str_contains( $html, '<img' ) ) {
		return clinica_eterna_deliver_images( $html, $hero );
	}
	return $html;
}, 25, 2 );

// Old URLs from revisions, exports and the editor still resolve after consolidation.
add_action( 'template_redirect', static function () {
	if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) { return; }
	$path = clinica_eterna_theme_asset_path( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) );
	$target = clinica_eterna_asset_aliases()[ $path ] ?? '';
	if ( $target && is_file( get_theme_file_path( $target ) ) ) {
		wp_safe_redirect( get_theme_file_uri( $target ), 301 );
		exit;
	}
}, 0 );
