<?php
/**
 * Panel de preferencias de medición.
 *
 * @package ClinicaEterna
 */
?>
<section class="ce-cookie-panel" data-ce-cookie-panel aria-labelledby="ce-cookie-title" hidden>
	<h2 id="ce-cookie-title"><?php esc_html_e( 'Tu privacidad nos importa', 'clinica-eterna' ); ?></h2>
	<p><?php esc_html_e( 'Utilizamos cookies necesarias para el funcionamiento de esta web y, con tu consentimiento, cookies opcionales para analizar la navegación y mejorar nuestros servicios. Puedes aceptarlas, rechazarlas o configurar tus preferencias.', 'clinica-eterna' ); ?></p>
	<p><a href="<?php echo esc_url( clinica_eterna_get_page_url( 'politica-cookies', '/politica-cookies/' ) ); ?>"><?php esc_html_e( 'Consulta nuestra Política de Cookies para obtener más información.', 'clinica-eterna' ); ?></a></p>
	<div class="ce-cookie-panel__actions">
		<button type="button" data-ce-consent="accept"><?php esc_html_e( 'Aceptar', 'clinica-eterna' ); ?></button>
		<button type="button" data-ce-consent="reject"><?php esc_html_e( 'Rechazar', 'clinica-eterna' ); ?></button>
		<button type="button" data-ce-consent="custom" aria-controls="ce-cookie-options" aria-expanded="false"><?php esc_html_e( 'Configurar', 'clinica-eterna' ); ?></button>
	</div>
	<div id="ce-cookie-options" hidden>
		<label><input type="checkbox" name="analytics"> <?php esc_html_e( 'Medición de visitas', 'clinica-eterna' ); ?></label>
		<label><input type="checkbox" name="ads"> <?php esc_html_e( 'Medición de campañas', 'clinica-eterna' ); ?></label>
		<button type="button" data-ce-consent="save"><?php esc_html_e( 'Guardar preferencias', 'clinica-eterna' ); ?></button>
	</div>
</section>
