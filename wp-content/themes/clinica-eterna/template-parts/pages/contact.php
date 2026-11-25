<?php
/**
 * Plantilla de contacto.
 *
 * La información de contacto, horarios y mapa se debe introducir desde el
 * contenido de la página cuando el negocio la confirme.
 *
 * @package ClinicaEterna
 */

get_header();

$contact_title     = get_the_title() ? get_the_title() : __( 'Contacto', 'clinica-eterna' );
$has_page_content  = false;

if ( have_posts() ) {

	the_post();
	$raw_page_content   = trim( get_the_content() );
	$page_content       = trim( wp_strip_all_tags( $raw_page_content ) );
	$starter_content    = array( 'Te damos la bienvenida a WordPress.', 'Welcome to WordPress.' );
	$has_starter_marker = false;

	foreach ( $starter_content as $marker ) {
		if ( false !== strpos( $page_content, $marker ) ) {
			$has_starter_marker = true;
			break;
		}
	}

	$has_page_content = (bool) $raw_page_content && ! $has_starter_marker;
}
?>
<main id="primary" class="site-main ce-contact">
	<?php if ( $has_page_content ) : ?>
		<div class="ce-editorial-page ce-editorial-page--contact" aria-label="<?php echo esc_attr( sprintf( __( 'Información de %s', 'clinica-eterna' ), $contact_title ) ); ?>">
			<div class="entry-content"><?php the_content(); ?></div>
		</div>
	<?php else : ?>
	<section class="ce-contact-hero" aria-labelledby="ce-contact-title">
		<div class="ce-container ce-contact-hero__inner">
			<div>
				<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Estamos aquí', 'clinica-eterna' ); ?></p>
				<h1 id="ce-contact-title"><?php echo esc_html( $contact_title ); ?></h1>
				<p><?php esc_html_e( '[Pendiente de confirmar] Introducción al contacto y a la solicitud de cita.', 'clinica-eterna' ); ?></p>
			</div>
			<div class="ce-contact-hero__media">
				<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen de contacto pendiente de confirmar', 'clinica-eterna' ) ); ?>
			</div>
		</div>
	</section>

	<?php if ( $has_page_content ) : ?>
		<section class="ce-content-area ce-container" aria-label="<?php echo esc_attr( sprintf( __( 'Información de %s', 'clinica-eterna' ), $contact_title ) ); ?>">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</section>
	<?php else : ?>
		<section class="ce-contact-information ce-container" aria-labelledby="ce-contact-information-title">
			<div class="ce-contact-information__copy">
				<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Información', 'clinica-eterna' ); ?></p>
				<h2 id="ce-contact-information-title"><?php esc_html_e( '[Pendiente de confirmar] Datos de contacto', 'clinica-eterna' ); ?></h2>
				<p><?php esc_html_e( 'El negocio debe confirmar teléfono, correo, dirección y el flujo de reserva antes de publicarlos.', 'clinica-eterna' ); ?></p>
			</div>
			<div class="ce-contact-information__details">
				<section class="ce-contact-detail">
					<h3><?php esc_html_e( '[Pendiente de confirmar] Horarios', 'clinica-eterna' ); ?></h3>
					<p><?php esc_html_e( 'Horario pendiente de confirmar.', 'clinica-eterna' ); ?></p>
				</section>
				<section class="ce-contact-detail">
					<h3><?php esc_html_e( '[Pendiente de confirmar] Ubicación y mapa', 'clinica-eterna' ); ?></h3>
					<p><?php esc_html_e( 'Dirección y mapa pendientes de confirmar.', 'clinica-eterna' ); ?></p>
				</section>
			</div>
		</section>
	<?php endif; ?>

	<section class="ce-editorial-cta" aria-labelledby="ce-contact-cta-title">
		<div class="ce-container">
			<h2 id="ce-contact-cta-title"><?php esc_html_e( '[Pendiente de confirmar] Solicita información', 'clinica-eterna' ); ?></h2>
			<p><?php esc_html_e( 'Configura el contenido de esta página cuando se haya aprobado el canal de contacto y reserva.', 'clinica-eterna' ); ?></p>
		</div>
	</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/pages/contact-request' ); ?>
</main>

<?php get_footer(); ?>
