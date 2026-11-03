<?php
/**
 * Plantilla editorial para páginas legales.
 *
 * No proporciona textos legales de ejemplo. El contenido debe introducirse
 * y revisarse desde WordPress antes de publicar la página.
 *
 * @package ClinicaEterna
 */

get_header();

$legal_title       = get_the_title() ? get_the_title() : __( 'Información legal', 'clinica-eterna' );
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
<main id="primary" class="site-main ce-legal">
	<section class="ce-legal-hero" aria-labelledby="ce-legal-title">
		<div class="ce-container ce-legal-hero__inner">
			<p class="ce-eyebrow"><?php esc_html_e( 'Información del sitio', 'clinica-eterna' ); ?></p>
			<h1 id="ce-legal-title"><?php echo esc_html( $legal_title ); ?></h1>
		</div>
	</section>

	<section class="ce-legal-content ce-container">
		<?php if ( $has_page_content ) : ?>
			<article class="entry-content">
				<?php the_content(); ?>
			</article>
		<?php else : ?>
			<div class="ce-legal-empty" role="status">
				<p><?php esc_html_e( 'Esta página está pendiente de configuración por el administrador. No hay contenido legal publicado todavía.', 'clinica-eterna' ); ?></p>
			</div>
		<?php endif; ?>
	</section>
</main>

<?php get_footer(); ?>
