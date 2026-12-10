<?php
/** Optional external booking channel. */
$settings = clinica_eterna_integrations();
if ( ! $settings['doctoralia'] ) { return; }
?>
<section id="solicitud" class="ce-request ce-container" aria-labelledby="ce-request-title">
	<h2 id="ce-request-title"><?php esc_html_e( 'Reserva cita', 'clinica-eterna' ); ?></h2>
	<p><a class="ce-button ce-button--solid" href="<?php echo esc_url( $settings['doctoralia'] ); ?>"><?php esc_html_e( 'Reservar en Doctoralia', 'clinica-eterna' ); ?></a></p>
</section>
