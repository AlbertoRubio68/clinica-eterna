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
	$original = clinica_eterna_original_images()[ $path ] ?? '';
	return $original && is_file( get_theme_file_path( $original ) ) ? $original : $path;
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

function clinica_eterna_migrate_original_images() {
	$replacements = array();
	foreach ( clinica_eterna_original_images() as $previous => $original ) {
		if ( is_file( get_theme_file_path( $original ) ) ) {
			$replacements[ $previous ] = $original;
		}
	}
	$posts = get_posts( array(
		'post_type'        => array( 'page', 'post' ),
		'post_status'      => 'any',
		'numberposts'      => -1,
		'suppress_filters' => true,
		'lang'             => '',
	) );
	foreach ( $posts as $post ) {
		$content = strtr( $post->post_content, $replacements );
		if ( '3' === get_post_meta( $post->ID, '_ce_original_images_version', true ) && $content === $post->post_content ) {
			continue;
		}
		if ( str_contains( $content, 'ce-image-card' ) ) {
			$content = serialize_blocks( clinica_eterna_original_image_blocks( parse_blocks( $content ) ) );
		}
		if ( $content === $post->post_content ) {
			if ( get_post_meta( $post->ID, '_ce_original_images_version', true ) ) {
				update_post_meta( $post->ID, '_ce_original_images_version', '3' );
			}
			continue;
		}
		add_post_meta( $post->ID, '_ce_original_images_previous_content', wp_slash( $post->post_content ), true );
		$kses_priority = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
		if ( false !== $kses_priority ) {
			remove_filter( 'content_save_pre', 'wp_filter_post_kses', $kses_priority );
		}
		try {
			wp_save_post_revision( $post->ID );
			$result = wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $content ) ), true );
		} finally {
			if ( false !== $kses_priority ) {
				add_filter( 'content_save_pre', 'wp_filter_post_kses', $kses_priority );
			}
		}
		if ( ! is_wp_error( $result ) ) {
			update_post_meta( $post->ID, '_ce_original_images_version', '3' );
		}
	}
}
add_action( 'init', 'clinica_eterna_migrate_original_images', 31 );
