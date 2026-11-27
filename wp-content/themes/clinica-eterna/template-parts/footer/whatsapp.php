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
	<span class="ce-whatsapp-launcher__icon ce-contact-detail-link--whatsapp" aria-hidden="true"></span>
	<span>WhatsApp</span>
</a>
