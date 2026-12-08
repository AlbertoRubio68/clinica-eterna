<?php
/**
 * Configuración de servicios externos y canales de contacto.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/faz-cookie.php';

function clinica_eterna_integrations() {
	return wp_parse_args(
		get_option( 'clinica_eterna_integrations', array() ),
		array(
			'gtm'        => '',
			'search'     => '',
			'doctoralia' => '',
			'gift_card'  => '',
			'whatsapp'   => '34601887005',
			'recipient'  => '',
			'newsletter' => '',
		)
	);
}

function clinica_eterna_sanitize_integrations( $input ) {
	$previous = clinica_eterna_integrations();
	$input    = is_array( $input ) ? $input : array();
	$clean    = array();

	foreach ( $previous as $key => $old ) {
		$raw   = isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? trim( $input[ $key ] ) : '';
		$value = $raw;
		switch ( $key ) {
			case 'gtm':
				$value = strtoupper( $value );
				$valid = preg_match( '/^GTM-[A-Z0-9]{4,16}$/D', $value );
				break;
			case 'search':
				$valid = preg_match( '/^[A-Za-z0-9_-]{10,128}$/D', $value );
				break;
			case 'doctoralia':
			case 'gift_card':
			case 'newsletter':
				$host  = wp_parse_url( $value, PHP_URL_HOST );
				$valid = $host && 'https' === wp_parse_url( $value, PHP_URL_SCHEME ) && ! wp_parse_url( $value, PHP_URL_USER ) && ! wp_parse_url( $value, PHP_URL_PASS );
				if ( 'doctoralia' === $key ) {
					$valid = $valid && in_array( strtolower( $host ), array( 'doctoralia.es', 'www.doctoralia.es' ), true ) && trim( (string) wp_parse_url( $value, PHP_URL_PATH ), '/' );
				}
				$value = esc_url_raw( $value, array( 'https' ) );
				break;
			case 'whatsapp':
				$value = preg_replace( '/[+\s().-]/', '', $value );
				$valid = preg_match( '/^[1-9][0-9]{7,14}$/D', $value );
				break;
			case 'recipient':
				$valid = is_email( $value );
				break;
		}
		$clean[ $key ] = '' === $raw || $valid ? $value : $old;
		if ( '' !== $raw && ! $valid ) {
			add_settings_error( 'clinica_eterna_integrations', $key, sprintf( __( 'Revisa el valor de %s.', 'clinica-eterna' ), clinica_eterna_integration_fields()[ $key ][0] ) );
		}
	}
	return $clean;
}

function clinica_eterna_integration_fields() {
	return array(
		'gtm'        => array( __( 'Google Tag Manager', 'clinica-eterna' ), 'text', __( 'ID GTM-… de un contenedor configurado para consentimiento. Configura GA4 y las etiquetas autorizadas en el contenedor.', 'clinica-eterna' ) ),
		'search'     => array( __( 'Google Search Console', 'clinica-eterna' ), 'text', __( 'Valor content de la etiqueta de verificación. Deja vacío si verificas mediante DNS.', 'clinica-eterna' ) ),
		'doctoralia' => array( __( 'Doctoralia', 'clinica-eterna' ), 'url', __( 'URL HTTPS de reserva de la clínica en Doctoralia España.', 'clinica-eterna' ) ),
		'gift_card'  => array( __( 'Tarjeta de regalo', 'clinica-eterna' ), 'url', __( 'URL HTTPS a la que llevará el botón de la cabecera. Déjala vacía hasta tener el enlace definitivo.', 'clinica-eterna' ) ),
		'whatsapp'   => array( __( 'WhatsApp Business', 'clinica-eterna' ), 'tel', __( 'Número internacional. Ejemplo: +34 601 887 005.', 'clinica-eterna' ) ),
		'recipient'  => array( __( 'Correo de recepción', 'clinica-eterna' ), 'email', __( 'Activa el formulario de Contacto. Comprueba la entrega de correo de WordPress antes de usarlo con pacientes.', 'clinica-eterna' ) ),
		'newsletter' => array( __( 'Newsletter', 'clinica-eterna' ), 'url', __( 'URL HTTPS del formulario público de suscripción de tu proveedor.', 'clinica-eterna' ) ),
	);
}

add_action( 'admin_init', static function () {
	register_setting(
		'clinica_eterna_integrations',
		'clinica_eterna_integrations',
		array( 'type' => 'array', 'sanitize_callback' => 'clinica_eterna_sanitize_integrations' )
	);
	add_settings_section( 'ce_integrations', __( 'Cuentas y canales', 'clinica-eterna' ), '__return_empty_string', 'clinica-eterna-integraciones' );
	foreach ( clinica_eterna_integration_fields() as $key => list( $label, $type, $description ) ) {
		add_settings_field(
			$key,
			$label,
			static function () use ( $key, $type, $description ) {
				$value = clinica_eterna_integrations()[ $key ];
				printf( '<input id="ce-%1$s" name="clinica_eterna_integrations[%1$s]" type="%2$s" value="%3$s" class="regular-text" aria-describedby="ce-%1$s-help"><p class="description" id="ce-%1$s-help">%4$s</p>', esc_attr( $key ), esc_attr( $type ), esc_attr( $value ), esc_html( $description ) );
			},
			'clinica-eterna-integraciones',
			'ce_integrations',
			array( 'label_for' => 'ce-' . $key )
		);
	}
} );

add_action( 'admin_menu', static function () {
	add_options_page(
		__( 'Integraciones ETERNA', 'clinica-eterna' ),
		__( 'Integraciones ETERNA', 'clinica-eterna' ),
		'manage_options',
		'clinica-eterna-integraciones',
		static function () {
			?>
			<div class="wrap">
				<h1><?php esc_html_e( 'Integraciones ETERNA', 'clinica-eterna' ); ?></h1>
				<?php if ( clinica_eterna_has_legacy_gtm() ) : ?>
					<div class="notice notice-warning"><p><?php esc_html_e( 'GTM4WP está activo. Desactívalo antes de usar la medición de ETERNA para evitar cargas duplicadas.', 'clinica-eterna' ); ?></p></div>
				<?php endif; ?>
				<form method="post" action="options.php">
					<?php settings_fields( 'clinica_eterna_integrations' ); ?>
					<?php do_settings_sections( 'clinica-eterna-integraciones' ); ?>
					<?php submit_button(); ?>
				</form>
			</div>
			<?php
		}
	);
} );

function clinica_eterna_booking_event() {
	return clinica_eterna_integrations()['doctoralia'] ? 'ce_booking_click' : 'ce_contact_click';
}

function clinica_eterna_whatsapp_url() {
	$number = preg_replace( '/[+\s().-]/', '', (string) clinica_eterna_integrations()['whatsapp'] );
	if ( ! preg_match( '/^[1-9][0-9]{7,14}$/D', $number ) ) {
		return '';
	}
	return 'https://wa.me/' . $number . '?text=' . rawurlencode( __( 'Hola, me gustaría recibir información sobre ETERNA.', 'clinica-eterna' ) );
}

function clinica_eterna_booking_url() {
	$settings = clinica_eterna_integrations();
	if ( $settings['doctoralia'] ) {
		return $settings['doctoralia'];
	}
	return clinica_eterna_get_contact_url() . ( $settings['recipient'] ? '#solicitud' : '' );
}

function clinica_eterna_is_contact_page() {
	$page = clinica_eterna_get_page_by_slug( 'contacto' );
	return is_page_template( 'page-templates/contacto.php' ) || ( $page && is_page( $page->ID ) );
}

add_filter( 'render_block_core/button', static function ( $html, $block ) {
	$tag = new WP_HTML_Tag_Processor( $html );
	if ( ! $tag->next_tag( 'a' ) ) {
		return $html;
	}
	$href = (string) $tag->get_attribute( 'href' );
	$contact_url = clinica_eterna_get_contact_url();
	if ( '/contacto/' !== $href && $contact_url !== $href && wp_make_link_relative( $contact_url ) !== $href ) {
		return $html;
	}
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	$label   = trim( remove_accents( wp_strip_all_tags( $html ) ) );
	if ( ! in_array( 'ce-booking', $classes, true ) && ! preg_match( '/^(?:reserva cita|pide(?: tu)? cita(?: de valoracion)?|agend(?:a|ar)(?: tu)? (?:cita|valoracion)|pedir cita(?: de valoracion)?|demana (?:cita(?: per a una valoracio)?|una valoracio))$/iu', $label ) ) {
		return $html;
	}
	$tag->set_attribute( 'href', clinica_eterna_booking_url() );
	$tag->set_attribute( 'data-ce-contact-action', clinica_eterna_booking_event() );
	return $tag->get_updated_html();
}, 10, 2 );

add_filter( 'render_block_core/paragraph', static function ( $html ) {
	$tag    = new WP_HTML_Tag_Processor( $html );
	$number = clinica_eterna_integrations()['whatsapp'];
	$url    = clinica_eterna_whatsapp_url();
	while ( $tag->next_tag( array( 'tag_name' => 'A', 'class_name' => 'ce-contact-detail-link--whatsapp' ) ) ) {
		if ( ! $url ) {
			$tag->remove_attribute( 'href' );
			$tag->set_attribute( 'hidden', true );
			continue;
		}
		$tag->set_attribute( 'href', $url );
		$tag->set_attribute( 'aria-label', 'WhatsApp: +' . $number );
		$tag->set_attribute( 'rel', 'noreferrer' );
		$tag->set_attribute( 'referrerpolicy', 'no-referrer' );
		// El número original se conserva en Gutenberg; el publicado sigue el ajuste.
		if ( $tag->next_token() && '#text' === $tag->get_token_type() ) {
			$tag->set_modifiable_text( '34601887005' === $number ? '+34 601 887 005' : '+' . $number );
		}
	}
	return $tag->get_updated_html();
} );

function clinica_eterna_map_url() {
	return 'https://maps.app.goo.gl/AUcYb2YHMXPPwe4e8';
}

add_filter( 'render_block_core/html', static function ( $html ) {
	if ( ! clinica_eterna_is_contact_page() ) {
		return $html;
	}
	$tag = new WP_HTML_Tag_Processor( $html );
	if ( ! $tag->next_tag( array( 'class_name' => 'ce-figma-map' ) ) ) {
		return $html;
	}
	$source = add_query_arg(
		array(
			'cid' => '1174485466460919778',
			'hl' => function_exists( 'pll_current_language' ) && 'ca' === pll_current_language() ? 'ca' : 'es',
			'output' => 'embed',
		),
		'https://www.google.com/maps'
	);
	return sprintf(
		'<div class="ce-contact-map"><div class="ce-figma-map ce-map-preview" data-ce-map><p>%2$s</p><button class="ce-button ce-button--solid" type="button" data-ce-load-map hidden>%3$s</button><a href="%4$s" rel="noreferrer">%5$s</a><iframe data-faz-src="%1$s" data-faz-category="functional" title="%6$s" loading="lazy" referrerpolicy="no-referrer"></iframe></div><p class="ce-contact-map__address"><a href="%4$s" rel="noreferrer">%7$s</a></p></div>',
		esc_url( $source, array( 'https' ) ),
		esc_html__( 'El mapa de Google Maps se carga solo si aceptas las cookies funcionales.', 'clinica-eterna' ),
		esc_html__( 'Cargar mapa', 'clinica-eterna' ),
		esc_url( clinica_eterna_map_url() ),
		esc_html__( 'Abrir en Google Maps', 'clinica-eterna' ),
		esc_attr__( 'Mapa de ETERNA en Manresa', 'clinica-eterna' ),
		esc_html__( 'Passeig de Pere III, 57B, Entresuelo 2ª, 08242 Manresa, Barcelona', 'clinica-eterna' )
	);
} );

add_action( 'wp_head', static function () {
	$settings = clinica_eterna_integrations();
	if ( is_front_page() && $settings['search'] ) {
		printf( '<meta name="google-site-verification" content="%s">' . "\n", esc_attr( $settings['search'] ) );
	}
	if ( ! is_front_page() && ! clinica_eterna_is_contact_page() ) {
		return;
	}

	$data = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'MedicalClinic',
		'@id'       => home_url( '/#clinica' ),
		'name'      => 'ETERNA Medicina Estética y Regenerativa',
		'url'       => home_url( '/' ),
		'telephone' => '+34 601 887 005',
		'hasMap'    => clinica_eterna_map_url(),
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Passeig de Pere III, 57B, Entresuelo 2ª',
			'postalCode'      => '08242',
			'addressLocality' => 'Manresa',
			'addressRegion'   => 'Barcelona',
			'addressCountry'  => 'ES',
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
} );

function clinica_eterna_has_legacy_gtm() {
	$plugin = 'duracelltomi-google-tag-manager/duracelltomi-google-tag-manager-for-wordpress.php';
	return in_array( $plugin, (array) get_option( 'active_plugins' ), true ) ||
		( is_multisite() && isset( get_site_option( 'active_sitewide_plugins', array() )[ $plugin ] ) );
}

function clinica_eterna_measurement_enabled() {
	return clinica_eterna_faz_active() && clinica_eterna_integrations()['gtm'] && ! is_user_logged_in() && ! clinica_eterna_has_legacy_gtm();
}

function clinica_eterna_faz_active() {
	$plugin = 'faz-cookie-manager/faz-cookie-manager.php';
	return in_array( $plugin, (array) get_option( 'active_plugins' ), true ) ||
		( is_multisite() && isset( get_site_option( 'active_sitewide_plugins', array() )[ $plugin ] ) );
}

function clinica_eterna_measurement_page() {
	$about = clinica_eterna_get_page_by_slug( 'sobre-nosotros' );
	return is_front_page() || ( $about && is_page( $about->ID ) );
}

add_action( 'wp_enqueue_scripts', static function () {
	$handle = 'clinica-eterna-integrations';
	wp_enqueue_script( $handle, get_theme_file_uri( 'assets/js/integrations.js' ), array(), clinica_eterna_get_theme_version(), true );
	$gtm = clinica_eterna_measurement_page() && clinica_eterna_measurement_enabled() ? clinica_eterna_integrations()['gtm'] : '';
	wp_add_inline_script( $handle, 'window.clinicaEternaIntegrations = ' . wp_json_encode(
		array(
			'gtm' => $gtm,
			'faz' => clinica_eterna_faz_active(),
			'mapTitle' => __( 'Mapa de ETERNA en Manresa', 'clinica-eterna' ),
			'mapSettingsLabel' => __( 'Configurar cookies para cargar el mapa', 'clinica-eterna' ),
			'mapLoadLabel' => __( 'Cargar mapa', 'clinica-eterna' ),
			'fazCloseLabel' => clinica_eterna_faz_text( 'Close' ),
			'fazRevisitLabel' => __( 'Configurar cookies', 'clinica-eterna' ),
		),
		JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
	) . ';', 'before' );
} );

add_action( 'wp_footer', static function () {
	if ( clinica_eterna_whatsapp_url() ) {
		get_template_part( 'template-parts/footer/whatsapp' );
	}
} );
