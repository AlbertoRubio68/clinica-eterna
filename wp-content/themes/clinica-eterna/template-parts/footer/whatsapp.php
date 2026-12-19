<?php
/**
 * Acceso global al número de WhatsApp configurado por la clínica.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<a class="ce-whatsapp-launcher" href="<?php echo esc_url( clinica_eterna_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" aria-label="<?php esc_attr_e( 'Contactar con ETERNA por WhatsApp (se abre en una pestaña nueva)', 'clinica-eterna' ); ?>">
	<svg class="ce-whatsapp-launcher__icon" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
		<path fill-rule="evenodd" d="M12 2a9.75 9.75 0 0 0-8.4 14.7L2 22l5.5-1.55A9.75 9.75 0 1 0 12 2ZM8.4 6.9c.3 0 .5.02.7.46l.96 2.23c.1.23.09.41-.05.6l-.65.79c-.16.2-.1.37.05.6a8.3 8.3 0 0 0 3.6 3.1c.29.12.45.1.62-.1l.96-1.09c.16-.18.32-.2.57-.09l2.1 1c.26.13.39.25.39.44.02.55-.28 1.56-.97 1.98-.64.39-1.43.63-2.94.09a11.9 11.9 0 0 1-6-4.89c-.65-.91-.94-1.76-.94-2.55 0-.94.38-1.66 1-2.25.18-.18.37-.32.6-.32Z" />
	</svg>
	<span>WhatsApp</span>
</a>
