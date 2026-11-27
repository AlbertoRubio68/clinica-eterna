<?php
/** Localización de la interfaz pública de FAZ; no modifica sus decisiones. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The FAZ modal edits the default language only. Populate both native language
// slots once, using its own model, preserving the previous values for rollback.
add_action( 'admin_init', static function () {
	if ( ! current_user_can( 'manage_options' ) || ! clinica_eterna_faz_active() || ! class_exists( '\FazCookie\Admin\Modules\Cookies\Includes\Cookie_Controller' ) ) {
		return;
	}
	$done = (array) get_option( 'ce_faz_inventory_i18n_v1', array() );
	$copy = array(
		'fazcookie-consent' => array(
			'description' => array( 'es' => 'Guarda la elección de consentimiento y un identificador aleatorio para conservar el registro de esa decisión.', 'ca' => 'Desa l’elecció de consentiment i un identificador aleatori per conservar el registre d’aquesta decisió.' ),
			'duration' => array( 'es' => '180 días', 'ca' => '180 dies' ),
		),
		'pll_language' => array(
			'description' => array( 'es' => 'Recuerda el idioma elegido cuando aceptas las cookies funcionales.', 'ca' => 'Recorda l’idioma triat quan acceptes les galetes funcionals.' ),
			'duration' => array( 'es' => '1 año', 'ca' => '1 any' ),
		),
	);
	if ( count( $done ) >= count( $copy ) ) {
		return;
	}
	$backup = (array) get_option( 'ce_faz_inventory_before_i18n', array() );
	foreach ( \FazCookie\Admin\Modules\Cookies\Includes\Cookie_Controller::get_instance()->get_items() as $item ) {
		$cookie = new \FazCookie\Admin\Modules\Cookies\Includes\Cookie( $item );
		$name = $cookie->get_name();
		if ( ! isset( $copy[ $name ] ) || isset( $done[ $name ] ) ) {
			continue;
		}
		$backup[ $name ] = array( 'description' => $cookie->get_description(), 'duration' => $cookie->get_duration() );
		update_option( 'ce_faz_inventory_before_i18n', $backup, false );
		$cookie->set_description( array_replace( $cookie->get_description(), $copy[ $name ]['description'] ) );
		$cookie->set_duration( array_replace( $cookie->get_duration(), $copy[ $name ]['duration'] ) );
		$saved = $cookie->save();
		if ( $saved && ! is_wp_error( $saved ) ) {
			$done[ $name ] = true;
		}
	}
	update_option( 'ce_faz_inventory_i18n_v1', $done, false );
	if ( function_exists( 'faz_clear_banner_template_cache' ) ) {
		faz_clear_banner_template_cache();
	}
} );

function clinica_eterna_faz_text( $text, $language = '' ) {
	if ( ! $language ) {
		$language = function_exists( 'pll_current_language' ) ? pll_current_language() : substr( get_locale(), 0, 2 );
	}
	$strings = array(
		'Close' => array( 'Cerrar', 'Tanca' ),
		'Show more' => array( 'Mostrar más', 'Mostra’n més' ),
		'Show less' => array( 'Mostrar menos', 'Mostra’n menys' ),
		'Always Active' => array( 'Siempre activas', 'Sempre actives' ),
		'Consent ID' => array( 'Identificador de consentimiento', 'Identificador de consentiment' ),
		'We value your privacy' => array( 'Tu privacidad nos importa', 'La teva privacitat ens importa' ),
		'Your cookie preferences have been saved.' => array( 'Se han guardado tus preferencias de cookies.', 'S’han desat les teves preferències de galetes.' ),
		'Customise Consent Preferences' => array( 'Preferencias de cookies', 'Preferències de galetes' ),
		'Opt-out Preferences' => array( 'Preferencias de exclusión', 'Preferències d’exclusió' ),
		'Service consent' => array( 'Consentimiento del servicio', 'Consentiment del servei' ),
		'Cookies' => array( 'Cookies', 'Galetes' ),
		'Cookie' => array( 'Cookie', 'Galeta' ),
		'Cookie ID' => array( 'Nombre de la cookie', 'Nom de la galeta' ),
		'Cookie consent' => array( 'Consentimiento de cookies', 'Consentiment de galetes' ),
		'Vendor consent' => array( 'Consentimiento del proveedor', 'Consentiment del proveïdor' ),
		'Duration' => array( 'Duración', 'Durada' ),
		'Description' => array( 'Descripción', 'Descripció' ),
		'Category' => array( 'Categoría', 'Categoria' ),
		'Domain' => array( 'Dominio', 'Domini' ),
		'Services' => array( 'Servicios', 'Serveis' ),
		'Enable' => array( 'Permitir', 'Permet' ),
		'Disable' => array( 'Desactivar', 'Desactiva' ),
	);
	return isset( $strings[ $text ] ) ? $strings[ $text ][ 'ca' === $language ? 1 : 0 ] : $text;
}

add_filter( 'gettext_faz-cookie-manager', static function ( $translation, $text ) {
	if ( is_admin() ) {
		return $translation;
	}
	$localized = clinica_eterna_faz_text( $text );
	return $localized !== $text ? $localized : $translation;
}, 10, 2 );

add_filter( 'faz_store_data', static function ( $store ) {
	$language = $store['_language'] ?? 'es';
	$labels = array(
		'consent_id' => 'Consent ID',
		'privacy_region_label' => 'We value your privacy',
		'consent_saved' => 'Your cookie preferences have been saved.',
		'customise_consent_preferences_label' => 'Customise Consent Preferences',
		'optout_preferences_label' => 'Opt-out Preferences',
		'service_consent_label' => 'Service consent',
		'cookies' => 'Cookies',
		'cookie_consent_label' => 'Cookie consent',
		'vendor_consent_label' => 'Vendor consent',
		'services' => 'Services',
	);
	foreach ( $labels as $key => $text ) {
		$store['_i18n'][ $key ] = clinica_eterna_faz_text( $text, $language );
	}
	foreach ( $store['_shortCodes'] as &$code ) {
		if ( in_array( $code['key'], array( 'faz_preference_close_label', 'faz_optout_close_label' ), true ) ) {
			$code['content'] = clinica_eterna_faz_text( 'Close', $language );
		} elseif ( 'faz_category_toggle_label' === $code['key'] ) {
			// A stable localized accessible name; the switch exposes its state itself.
			$code['content'] = '[faz_preference_{{category_slug}}_title]';
		}
	}
	unset( $code );
	return $store;
} );

// The published inventory stays synchronized with the single FAZ registry.
add_filter( 'render_block_core/table', static function ( $html ) {
	if ( ! clinica_eterna_faz_active() || ! is_page( array( 'politica-cookies', 'politica-de-galetes' ) ) || ! preg_match( '/\[(?:COOKIE|GALETA)\s+1\]/i', $html ) ) {
		return $html;
	}
	$ca = function_exists( 'pll_current_language' ) && 'ca' === pll_current_language();
	$notice = $ca
		? 'Google Maps és un servei extern opcional. Només es connecta amb Google quan acceptes la categoria Funcionals. Google pot tractar l’adreça IP i altres dades del dispositiu i utilitzar galetes pròpies segons la seva política i la configuració del navegador.'
		: 'Google Maps es un servicio externo opcional. Solo se conecta con Google cuando aceptas la categoría Funcionales. Google puede tratar la dirección IP y otros datos del dispositivo y utilizar sus propias cookies según su política y la configuración del navegador.';
	return do_shortcode( '[faz_cookie_table]' ) . '<p>' . esc_html( $notice ) . ' <a href="https://policies.google.com/technologies/cookies?hl=' . ( $ca ? 'ca' : 'es' ) . '">' . esc_html( $ca ? 'Política de galetes de Google' : 'Política de cookies de Google' ) . '</a>.</p>';
} );

add_filter( 'render_block_core/paragraph', static function ( $html ) {
	if ( ! clinica_eterna_faz_active() || ! is_page( array( 'politica-cookies', 'politica-de-galetes' ) ) ) {
		return $html;
	}
	if ( false !== strpos( $html, '[INDICAR UBICACIÓN' ) ) {
		return '<p>Puedes modificar o retirar tu consentimiento desde el enlace <a href="#faz-consent" data-faz-open-preferences="1" aria-haspopup="dialog">Configurar cookies</a> del pie de todas las páginas o desde el botón permanente de cookies.</p>';
	}
	if ( false !== strpos( $html, '[INDIQUEU LA UBICACIÓ' ) ) {
		return '<p>Pots modificar o retirar el consentiment des de l’enllaç <a href="#faz-consent" data-faz-open-preferences="1" aria-haspopup="dialog">Configura les galetes</a> del peu de totes les pàgines o des del botó permanent de galetes.</p>';
	}
	return $html;
} );
