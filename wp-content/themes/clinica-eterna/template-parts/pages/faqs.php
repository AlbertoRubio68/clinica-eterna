<?php
/**
 * Plantilla de preguntas frecuentes.
 *
 * Usa details/summary, que funciona sin JavaScript y deja el contenido
 * editable desde el editor de bloques cuando se publique la página.
 *
 * @package ClinicaEterna
 */

get_header();

$faq_title        = get_the_title() ? get_the_title() : __( 'Preguntas frecuentes', 'clinica-eterna' );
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
<main id="primary" class="site-main ce-faqs">
	<?php if ( $has_page_content ) : ?>
		<div class="ce-editorial-page ce-editorial-page--faqs">
			<div class="entry-content"><?php the_content(); ?></div>
		</div>
	<?php else : ?>
	<section class="ce-faqs-hero" aria-labelledby="ce-faqs-title">
		<div class="ce-container ce-faqs-hero__inner">
			<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Resolvemos tus dudas', 'clinica-eterna' ); ?></p>
			<h1 id="ce-faqs-title"><?php echo esc_html( $faq_title ); ?></h1>
			<p><?php esc_html_e( '[Pendiente de confirmar] Introducción a las preguntas frecuentes.', 'clinica-eterna' ); ?></p>
		</div>
	</section>

	<section class="ce-faqs-content ce-container" aria-labelledby="ce-faqs-list-title">
			<div class="ce-section-heading">
				<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Preguntas', 'clinica-eterna' ); ?></p>
				<h2 id="ce-faqs-list-title"><?php esc_html_e( 'Preguntas frecuentes', 'clinica-eterna' ); ?></h2>
				<p><?php esc_html_e( 'Las preguntas y respuestas se publicarán después de su revisión por el negocio.', 'clinica-eterna' ); ?></p>
			</div>
			<div class="ce-faq-list">
				<details class="ce-faq-item">
					<summary><?php esc_html_e( '[Pendiente de confirmar] Pregunta frecuente', 'clinica-eterna' ); ?></summary>
					<p><?php esc_html_e( '[Pendiente de confirmar] Respuesta revisada por la clínica.', 'clinica-eterna' ); ?></p>
				</details>
			</div>
	</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
