<?php
/** Explicit, bounded maintenance. Public requests only render content. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function clinica_eterna_maintenance_content( $post ) {
	$content = clinica_eterna_update_contact_values( $post->post_content );
	$paths = array_merge( clinica_eterna_original_images(), clinica_eterna_asset_aliases() );
	foreach ( $paths as $old_path => $target ) { $paths[ $old_path ] = clinica_eterna_original_image_path( $old_path ); }
	$content = strtr( $content, $paths );
	if ( str_contains( $content, 'ce-photo-caption' ) ) {
		$content = serialize_blocks( clinica_eterna_original_image_blocks( parse_blocks( $content ) ) );
	}
	if ( in_array( $post->post_name, array( 'sobre-nosotros', 'sobre-nosaltres', 'about' ), true ) && '1' !== get_post_meta( $post->ID, '_ce_about_v6_version', true ) ) {
		$language = function_exists( 'pll_get_post_language' ) ? pll_get_post_language( $post->ID ) : 'es';
		$steps = 0;
		$about = serialize_blocks( ce_about_v6_update_blocks( parse_blocks( $content ), ce_about_v6_copy( $language ), $steps ) );
		if ( 3 === $steps ) { $content = $about; }
	}
	$content = clinica_eterna_skinlab_links( $content, in_array( $post->post_name, array( 'sobre-nosotros', 'sobre-nosaltres', 'about' ), true ) );
	if ( clinica_eterna_is_legal_post( $post ) ) { $content = clinica_eterna_remove_legal_notes( $content ); }
	return $content;
}

function clinica_eterna_maintenance_batch( $offset = 0 ) {
	return get_posts( array( 'post_type' => array( 'page', 'post' ), 'post_status' => 'any', 'posts_per_page' => 20, 'offset' => absint( $offset ), 'orderby' => 'ID', 'order' => 'ASC', 'suppress_filters' => true, 'lang' => '' ) );
}

function clinica_eterna_maintenance_lock() {
	$key = 'ce_maintenance_lock_v1';
	$old = (int) get_option( $key, 0 );
	if ( $old && $old < time() - 300 ) { delete_option( $key ); }
	return add_option( $key, time(), '', false );
}

function clinica_eterna_maintenance_apply( $posts, $expected ) {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'unfiltered_html' ) ) {
		return new WP_Error( 'ce_permissions', 'Se requiere un administrador con permiso para conservar HTML.' );
	}
	if ( ! clinica_eterna_maintenance_lock() ) { return new WP_Error( 'ce_locked', 'Ya hay un lote en ejecución.' ); }
	$changed = 0;
	try {
		foreach ( $posts as $post ) {
			if ( ! isset( $expected[ $post->ID ] ) || ! hash_equals( $expected[ $post->ID ], hash( 'sha256', $post->post_content ) ) ) {
				return new WP_Error( 'ce_stale', 'El contenido cambió desde la vista previa. Genera otra antes de aplicar.' );
			}
		}
		foreach ( $posts as $post ) {
			// Re-read before each write; an editor may have changed a later item in the batch.
			clean_post_cache( $post->ID );
			$fresh = get_post( $post->ID );
			if ( ! $fresh || ! hash_equals( $expected[ $post->ID ], hash( 'sha256', $fresh->post_content ) ) ) {
				return new WP_Error( 'ce_stale', 'El contenido cambió durante el lote. Revisa y genera otra vista previa.' );
			}
			if ( function_exists( 'wp_check_post_lock' ) && wp_check_post_lock( $post->ID ) ) {
				return new WP_Error( 'ce_editing', 'Hay un editor trabajando en este contenido. Aplica el lote cuando termine.' );
			}
			$post = $fresh;
			$content = clinica_eterna_maintenance_content( $post );
			if ( $content === $post->post_content ) { continue; }
			// Store exact source HTML in metadata before the first controlled update.
			$backup = add_post_meta( $post->ID, '_ce_maintenance_before_v1', wp_slash( $post->post_content ), true );
			if ( ! $backup && ! metadata_exists( 'post', $post->ID, '_ce_maintenance_before_v1' ) ) {
				return new WP_Error( 'ce_backup', 'No se pudo guardar la copia. El contenido se conserva sin actualizar.' );
			}
			wp_save_post_revision( $post->ID );
			$result = wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $content ) ), true );
			if ( is_wp_error( $result ) ) { return $result; }
			if ( str_contains( $content, 'ce-figma-split--founder' ) ) { update_post_meta( $post->ID, '_ce_about_v6_version', '1' ); }
			update_post_meta( $post->ID, '_ce_original_images_version', '3' );
			++$changed;
		}
	} finally { delete_option( 'ce_maintenance_lock_v1' ); }
	return $changed;
}

function clinica_eterna_maintenance_page() {
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'No tienes permisos.', 'clinica-eterna' ) ); }
	$offset = 0;
	$message = '';
	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		check_admin_referer( 'ce_maintenance_v1' );
		$offset = isset( $_POST['ce_offset'] ) ? absint( $_POST['ce_offset'] ) : 0;
		if ( isset( $_POST['ce_apply'] ) ) {
			$plan = get_transient( 'ce_maintenance_plan_' . get_current_user_id() );
			if ( ! is_array( $plan ) || $offset !== $plan['offset'] ) { wp_die( 'Genera una vista previa actual.' ); }
			$result = clinica_eterna_maintenance_apply( clinica_eterna_maintenance_batch( $offset ), $plan['hashes'] );
			if ( is_wp_error( $result ) ) { wp_die( esc_html( $result->get_error_message() ) ); }
			$message = sprintf( 'Lote aplicado. Contenidos modificados: %d.', $result );
			$offset += 20;
			delete_transient( 'ce_maintenance_plan_' . get_current_user_id() );
		}
	}
	$posts = clinica_eterna_maintenance_batch( $offset );
	$hashes = array();
	echo '<div class="wrap"><h1>Mantenimiento ETERNA</h1><p>Vista previa de 20 contenidos. No se modifica la base de datos hasta pulsar Aplicar este lote. Las visitas públicas no ejecutan migraciones.</p>';
	if ( $message ) { echo '<div class="notice notice-success"><p>' . esc_html( $message ) . '</p></div>'; }
	if ( ! $posts ) {
		if ( $offset ) { update_option( 'ce_maintenance_version', '1', false ); }
		echo '<p>No quedan contenidos en este recorrido.</p></div>';
		return;
	}
	echo '<table class="widefat"><thead><tr><th>Página / entrada</th><th>Resultado previsto</th></tr></thead><tbody>';
	foreach ( $posts as $post ) {
		$hashes[ $post->ID ] = hash( 'sha256', $post->post_content );
		$changed = clinica_eterna_maintenance_content( $post ) !== $post->post_content;
		echo '<tr><td>' . esc_html( $post->post_title ) . '</td><td>' . esc_html( $changed ? 'Actualizar con copia y revisión' : 'Conservar sin cambios' ) . '</td></tr>';
	}
	echo '</tbody></table>';
	set_transient( 'ce_maintenance_plan_' . get_current_user_id(), array( 'offset' => $offset, 'hashes' => $hashes ), 15 * MINUTE_IN_SECONDS );
	echo '<form method="post">';
	wp_nonce_field( 'ce_maintenance_v1' );
	echo '<input type="hidden" name="ce_offset" value="' . (int) $offset . '">';
	submit_button( 'Aplicar este lote y revisar el siguiente', 'primary', 'ce_apply' );
	echo '</form></div>';
}
add_action( 'admin_menu', static function () {
	add_management_page( 'Mantenimiento ETERNA', 'Mantenimiento ETERNA', 'manage_options', 'ce-maintenance', 'clinica_eterna_maintenance_page' );
} );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'eterna maintain', static function ( $args, $options ) {
		$apply = isset( $options['apply'] ) && ! isset( $options['dry-run'] );
		$offset = 0;
		do {
			$posts = clinica_eterna_maintenance_batch( $offset );
			$hashes = array();
			foreach ( $posts as $post ) {
				$hashes[ $post->ID ] = hash( 'sha256', $post->post_content );
				WP_CLI::log( $post->ID . ': ' . ( clinica_eterna_maintenance_content( $post ) === $post->post_content ? 'conservar' : 'actualizar con copia' ) );
			}
			if ( $apply && $posts ) {
				$result = clinica_eterna_maintenance_apply( $posts, $hashes );
				if ( is_wp_error( $result ) ) { WP_CLI::error( $result->get_error_message() ); }
			}
			$offset += 20;
		} while ( count( $posts ) === 20 );
		if ( $apply ) { update_option( 'ce_maintenance_version', '1', false ); }
		WP_CLI::success( $apply ? 'Recorrido aplicado.' : 'Vista previa: no se modificó contenido.' );
	} );
}
