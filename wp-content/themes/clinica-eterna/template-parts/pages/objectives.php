<?php
/**
 * Plantilla de la página de objetivos.
 *
 * El contenido de la página tiene prioridad para que cada objetivo pueda
 * editarse con bloques nativos, incluida su imagen y su enlace. Si la página
 * está vacía, se muestra un scaffold neutro sin objetivos no aprobados.
 *
 * @package ClinicaEterna
 */

get_header();

$contact_url      = clinica_eterna_get_contact_url();
$objectives_title = get_the_title() ? get_the_title() : __( 'Objetivos', 'clinica-eterna' );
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
<main id="primary" class="site-main ce-objectives">
	<?php if ( $has_page_content ) : ?>
		<section class="ce-editorial-page ce-editorial-page--objectives" aria-label="<?php echo esc_attr( sprintf( __( 'Contenido de %s', 'clinica-eterna' ), $objectives_title ) ); ?>">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</section>
	<?php else : ?>
		<section class="ce-objectives-hero" aria-labelledby="ce-objectives-title">
			<div class="ce-container ce-objectives-hero__inner">
				<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Personalización', 'clinica-eterna' ); ?></p>
				<h1 id="ce-objectives-title"><?php echo esc_html( $objectives_title ); ?></h1>
				<p><?php esc_html_e( '[Pendiente de confirmar] Introducción a los objetivos estéticos de la clínica.', 'clinica-eterna' ); ?></p>
			</div>
		</section>

		<section class="ce-objectives-grid-section" aria-labelledby="ce-objectives-grid-title">
			<div class="ce-container">
				<div class="ce-section-heading">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Encuentra tu objetivo', 'clinica-eterna' ); ?></p>
					<h2 id="ce-objectives-grid-title"><?php esc_html_e( '[Pendiente de confirmar] Objetivos estéticos', 'clinica-eterna' ); ?></h2>
					<p><?php esc_html_e( '[Pendiente de confirmar] Los objetivos y sus contenidos se mostrarán cuando estén definidos y aprobados.', 'clinica-eterna' ); ?></p>
				</div>

				<div class="ce-objectives-grid">
					<?php for ( $objective = 1; $objective <= 3; $objective++ ) : ?>
						<article class="ce-objective-card">
							<div class="ce-objective-card__media">
								<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen del objetivo pendiente de confirmar', 'clinica-eterna' ) ); ?>
							</div>
							<div class="ce-objective-card__content">
								<h3><?php esc_html_e( '[Pendiente de confirmar] Objetivo', 'clinica-eterna' ); ?></h3>
								<p><?php esc_html_e( '[Pendiente de confirmar] Descripción informativa del objetivo.', 'clinica-eterna' ); ?></p>
								<a class="ce-text-link" href="<?php echo esc_url( $contact_url ); ?>">
									<?php esc_html_e( 'Consultar con la clínica', 'clinica-eterna' ); ?> <span aria-hidden="true">→</span>
								</a>
							</div>
						</article>
					<?php endfor; ?>
				</div>
			</div>
		</section>
	<section class="ce-objectives-cta" aria-labelledby="ce-objectives-cta-title">
		<div class="ce-container">
			<h2 id="ce-objectives-cta-title"><?php esc_html_e( '[Pendiente de confirmar] ¿Quieres hablar con la clínica?', 'clinica-eterna' ); ?></h2>
			<p><?php esc_html_e( '[Pendiente de confirmar] Texto de cierre y siguiente paso.', 'clinica-eterna' ); ?></p>
			<a class="button" href="<?php echo esc_url( $contact_url ); ?>">
				<?php esc_html_e( 'Contactar con la clínica', 'clinica-eterna' ); ?>
			</a>
		</div>
	</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
