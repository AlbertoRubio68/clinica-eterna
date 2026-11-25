<?php
/**
 * Canales de reserva y formulario de contacto.
 *
 * @package ClinicaEterna
 */

$settings = clinica_eterna_integrations();
if ( ! $settings['doctoralia'] && ! $settings['recipient'] ) {
	return;
}
$status = $GLOBALS['clinica_eterna_request_status'] ?? '';
$notices = array(
	'sent'    => __( 'Hemos recibido tu solicitud. La clínica se pondrá en contacto contigo.', 'clinica-eterna' ),
	'invalid' => __( 'Revisa los campos del formulario y vuelve a intentarlo.', 'clinica-eterna' ),
	'expired' => __( 'La sesión del formulario ha caducado. Vuelve a enviar la solicitud.', 'clinica-eterna' ),
	'rate'    => __( 'Se han realizado varios intentos. Espera unos minutos o llama a la clínica.', 'clinica-eterna' ),
	'failed'  => __( 'No se ha podido enviar la solicitud. Inténtalo de nuevo o contacta con la clínica por teléfono.', 'clinica-eterna' ),
);
?>
<section id="solicitud" class="ce-request ce-container" aria-labelledby="ce-request-title">
	<h2 id="ce-request-title"><?php esc_html_e( 'Contacto y solicitud de valoración', 'clinica-eterna' ); ?></h2>
	<?php if ( $settings['doctoralia'] ) : ?>
		<p><a class="ce-button ce-button--solid" href="<?php echo esc_url( $settings['doctoralia'] ); ?>"><?php esc_html_e( 'Reservar en Doctoralia', 'clinica-eterna' ); ?></a></p>
	<?php endif; ?>
	<?php if ( $settings['recipient'] ) : ?>
		<p><?php esc_html_e( 'Déjanos tus datos para que podamos contactarte. Utiliza este formulario para solicitar información o una valoración.', 'clinica-eterna' ); ?></p>
		<?php if ( isset( $notices[ $status ] ) ) : ?>
			<p class="ce-request__notice" role="<?php echo 'sent' === $status ? 'status' : 'alert'; ?>"><?php echo esc_html( $notices[ $status ] ); ?></p>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-ce-request>
			<input type="hidden" name="action" value="ce_contact_request">
			<?php if ( function_exists( 'pll_current_language' ) ) : ?>
				<input type="hidden" name="ce_lang" value="<?php echo esc_attr( pll_current_language() ); ?>">
			<?php endif; ?>
			<?php wp_nonce_field( 'ce_contact_request', 'ce_request_nonce', false ); ?>
			<div hidden><label for="ce-request-website"><?php esc_html_e( 'Sitio web', 'clinica-eterna' ); ?></label><input type="text" id="ce-request-website" name="ce_website" tabindex="-1" autocomplete="off"></div>
			<div class="ce-request__fields">
				<label for="ce-request-name"><?php esc_html_e( 'Nombre', 'clinica-eterna' ); ?><input id="ce-request-name" type="text" name="ce_name" maxlength="160" autocomplete="name" required></label>
				<label for="ce-request-email"><?php esc_html_e( 'Correo electrónico', 'clinica-eterna' ); ?><input id="ce-request-email" type="email" name="ce_email" maxlength="254" autocomplete="email" required></label>
				<label for="ce-request-phone"><?php esc_html_e( 'Teléfono (opcional)', 'clinica-eterna' ); ?><input id="ce-request-phone" type="tel" name="ce_phone" maxlength="24" autocomplete="tel"></label>
				<label for="ce-request-intent"><?php esc_html_e( 'Motivo', 'clinica-eterna' ); ?>
					<select id="ce-request-intent" name="ce_intent" required>
						<option value="assessment"><?php esc_html_e( 'Solicitar valoración', 'clinica-eterna' ); ?></option>
						<option value="contact"><?php esc_html_e( 'Pedir información', 'clinica-eterna' ); ?></option>
					</select>
				</label>
			</div>
			<p class="ce-request__privacy">
				<input type="checkbox" id="ce-request-privacy" name="ce_privacy" value="1" required>
				<label for="ce-request-privacy"><?php esc_html_e( 'He leído la', 'clinica-eterna' ); ?> <a href="<?php echo esc_url( clinica_eterna_get_page_url( 'politica-privacidad', '/politica-privacidad/' ) ); ?>"><?php esc_html_e( 'política de privacidad', 'clinica-eterna' ); ?></a>.</label>
			</p>
			<button type="submit" class="ce-button ce-button--solid"><?php esc_html_e( 'Enviar solicitud', 'clinica-eterna' ); ?></button>
		</form>
	<?php endif; ?>
</section>
