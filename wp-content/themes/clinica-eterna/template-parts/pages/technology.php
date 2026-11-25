<?php
/**
 * Plantilla de la página de tecnología médica.
 *
 * El contenido de la página tiene prioridad para que las tecnologías, sus
 * imágenes y sus descripciones se editen con bloques nativos. Si la página
 * está vacía, se muestra un scaffold neutro sin marcas ni equipos inventados.
 *
 * @package ClinicaEterna
 */

get_header();

$contact_url     = clinica_eterna_get_contact_url();
$technology_title = get_the_title() ? get_the_title() : __( 'Tecnología médica', 'clinica-eterna' );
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
<main id="primary" class="site-main ce-technology">
	<?php if ( $has_page_content ) : ?>
		<section class="ce-editorial-page ce-editorial-page--technology" aria-label="<?php echo esc_attr( sprintf( __( 'Contenido de %s', 'clinica-eterna' ), $technology_title ) ); ?>">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</section>
	<?php else : ?>
		<section class="ce-technology-hero" aria-labelledby="ce-technology-title">
			<div class="ce-container ce-technology-hero__inner">
				<div class="ce-technology-hero__content">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Innovación', 'clinica-eterna' ); ?></p>
					<h1 id="ce-technology-title"><?php echo esc_html( $technology_title ); ?></h1>
					<p><?php esc_html_e( '[Pendiente de confirmar] Introducción editable a la tecnología médica de la clínica.', 'clinica-eterna' ); ?></p>
				</div>
				<div class="ce-technology-hero__media">
					<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen de tecnología médica pendiente de confirmar', 'clinica-eterna' ) ); ?>
				</div>
			</div>
		</section>

		<section class="ce-technology-grid-section" aria-labelledby="ce-technology-grid-title">
			<div class="ce-container">
				<div class="ce-section-heading">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Recursos de la clínica', 'clinica-eterna' ); ?></p>
					<h2 id="ce-technology-grid-title"><?php esc_html_e( '[Pendiente de confirmar] Tecnologías', 'clinica-eterna' ); ?></h2>
					<p><?php esc_html_e( '[Pendiente de confirmar] Las tecnologías y sus descripciones se mostrarán cuando estén definidas y aprobadas.', 'clinica-eterna' ); ?></p>
				</div>

				<div class="ce-technology-grid">
					<?php for ( $technology = 1; $technology <= 3; $technology++ ) : ?>
						<article class="ce-technology-card">
							<div class="ce-technology-card__media">
								<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen de la tecnología pendiente de confirmar', 'clinica-eterna' ) ); ?>
							</div>
							<div class="ce-technology-card__content">
								<h3><?php esc_html_e( '[Pendiente de confirmar] Tecnología', 'clinica-eterna' ); ?></h3>
								<p><?php esc_html_e( '[Pendiente de confirmar] Descripción editable de la tecnología.', 'clinica-eterna' ); ?></p>
							</div>
						</article>
					<?php endfor; ?>
				</div>
			</div>
		</section>
	<section class="ce-technology-cta" aria-labelledby="ce-technology-cta-title">
		<div class="ce-container">
			<h2 id="ce-technology-cta-title"><?php esc_html_e( '[Pendiente de confirmar] ¿Quieres conocer más?', 'clinica-eterna' ); ?></h2>
			<p><?php esc_html_e( '[Pendiente de confirmar] Texto de cierre y siguiente paso.', 'clinica-eterna' ); ?></p>
			<a class="button" href="<?php echo esc_url( $contact_url ); ?>">
				<?php esc_html_e( 'Contactar con la clínica', 'clinica-eterna' ); ?>
			</a>
		</div>
	</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
