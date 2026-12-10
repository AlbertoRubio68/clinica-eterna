<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function clinica_eterna_original_images() {
	static $images;
	if ( null === $images ) {
		$images = json_decode( file_get_contents( __DIR__ . '/original-images.json' ), true ) ?: array();
	}
	return $images;
}

function clinica_eterna_original_image_path( $path ) {
	$path = ltrim( (string) $path, '/' );
	static $resolved = array();
	if ( isset( $resolved[ $path ] ) ) { return $resolved[ $path ]; }
	$map = array_merge( clinica_eterna_original_images(), clinica_eterna_asset_aliases() );
	$original = $path;
	$seen = array();
	while ( isset( $map[ $original ] ) && ! isset( $seen[ $original ] ) ) {
		$seen[ $original ] = true;
		$original = $map[ $original ];
	}
	return $resolved[ $path ] = ( $original !== $path && is_file( get_theme_file_path( $original ) ) ? $original : $path );
}

function clinica_eterna_original_image_blocks( $blocks ) {
	foreach ( $blocks as &$block ) {
		if ( 'core/heading' === $block['blockName'] && str_contains( $block['innerHTML'], 'ce-photo-caption' ) ) {
			$unwrap = static fn( $html ) => preg_replace( '/<span class="ce-photo-caption">(.*?)<\/span>/s', '$1', $html );
			$block['innerHTML'] = $unwrap( $block['innerHTML'] );
			$block['innerContent'] = array_map( static fn( $part ) => is_string( $part ) ? $unwrap( $part ) : $part, $block['innerContent'] );
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = clinica_eterna_original_image_blocks( $block['innerBlocks'] );
		}
	}
	unset( $block );
	return $blocks;
}

// Content updates are explicit: Tools > Mantenimiento ETERNA or wp eterna maintain.
