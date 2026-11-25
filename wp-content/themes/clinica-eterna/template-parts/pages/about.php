<?php
/**
 * Plantilla de presentación de la clínica.
 *
 * El contenido de la página tiene prioridad. El fallback solo proporciona
 * estructura visual y marca los datos pendientes para no publicar
 * credenciales, equipo o historia no aprobados.
 *
 * @package ClinicaEterna
 */

get_header();

$contact_url      = clinica_eterna_get_contact_url();
$about_title      = get_the_title() ? get_the_title() : __( 'Sobre nosotros', 'clinica-eterna' );
$has_page_content = false;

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
<main id="primary" class="site-main ce-about">
	<?php if ( $has_page_content ) : ?>
		<div class="ce-editorial-page ce-editorial-page--about" aria-label="<?php echo esc_attr( sprintf( __( 'Contenido de %s', 'clinica-eterna' ), $about_title ) ); ?>">
			<div class="entry-content"><?php the_content(); ?></div>
		</div>
	<?php else : ?>
		<section class="ce-about-hero" aria-labelledby="ce-about-title">
			<div class="ce-container ce-about-hero__inner">
				<div class="ce-about-hero__content">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] La clínica', 'clinica-eterna' ); ?></p>
					<h1 id="ce-about-title"><?php echo esc_html( $about_title ); ?></h1>
					<p><?php esc_html_e( '[Pendiente de confirmar] Presentación de la clínica y su propuesta.', 'clinica-eterna' ); ?></p>
				</div>
				<div class="ce-about-hero__media">
					<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen de la clínica pendiente de confirmar', 'clinica-eterna' ) ); ?>
				</div>
			</div>
		</section>

		<section class="ce-about-content ce-container" aria-labelledby="ce-about-story-title">
			<div class="ce-about-content__media">
				<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen de la historia de la clínica pendiente de confirmar', 'clinica-eterna' ) ); ?>
			</div>
			<div class="ce-about-content__copy">
				<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Nuestra historia', 'clinica-eterna' ); ?></p>
				<h2 id="ce-about-story-title"><?php esc_html_e( '[Pendiente de confirmar] Historia y propuesta', 'clinica-eterna' ); ?></h2>
				<p><?php esc_html_e( '[Pendiente de confirmar] Texto editorial de la historia y la propuesta de la clínica.', 'clinica-eterna' ); ?></p>
			</div>
		</section>

		<section class="ce-about-team" aria-labelledby="ce-about-team-title">
			<div class="ce-container">
				<div class="ce-section-heading">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Equipo', 'clinica-eterna' ); ?></p>
					<h2 id="ce-about-team-title"><?php esc_html_e( '[Pendiente de confirmar] Equipo de la clínica', 'clinica-eterna' ); ?></h2>
					<p><?php esc_html_e( 'Esta sección se publicará cuando el negocio confirme las personas, fotografías y credenciales que deben aparecer.', 'clinica-eterna' ); ?></p>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! $has_page_content ) : ?>
		<section class="ce-editorial-cta" aria-labelledby="ce-about-cta-title">
			<div class="ce-container">
				<h2 id="ce-about-cta-title"><?php esc_html_e( '[Pendiente de confirmar] ¿Quieres hablar con la clínica?', 'clinica-eterna' ); ?></h2>
				<p><?php esc_html_e( '[Pendiente de confirmar] Texto de cierre y siguiente paso.', 'clinica-eterna' ); ?></p>
				<a class="button" href="<?php echo esc_url( $contact_url ); ?>">
					<?php esc_html_e( 'Contactar con la clínica', 'clinica-eterna' ); ?>
				</a>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
