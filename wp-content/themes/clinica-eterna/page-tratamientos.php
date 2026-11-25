<?php
/**
 * Página de categorías de tratamientos.
 *
 * El contenido de la página tiene prioridad para permitir edición desde el
 * editor de bloques. Si está vacío, se muestra un scaffold editable mediante
 * los enlaces y placeholders de esta plantilla.
 *
 * @package ClinicaEterna
 */

get_header();

$contact_url = clinica_eterna_get_contact_url();

$categories = array(
	array(
		'name'        => __( 'Estética avanzada', 'clinica-eterna' ),
		'slug'        => 'estetica-avanzada',
		'description' => __( '[Pendiente de confirmar] Descripción de la categoría.', 'clinica-eterna' ),
	),
	array(
		'name'        => __( 'Tecnología médica', 'clinica-eterna' ),
		'slug'        => 'tecnologia-medica',
		'description' => __( '[Pendiente de confirmar] Descripción de la categoría.', 'clinica-eterna' ),
	),
	array(
		'name'        => __( 'Medicina estética facial', 'clinica-eterna' ),
		'slug'        => 'medicina-estetica-facial',
		'description' => __( '[Pendiente de confirmar] Descripción de la categoría.', 'clinica-eterna' ),
	),
	array(
		'name'        => __( 'Regeneración y calidad de la piel', 'clinica-eterna' ),
		'slug'        => 'regeneracion-calidad-piel',
		'description' => __( '[Pendiente de confirmar] Descripción de la categoría.', 'clinica-eterna' ),
	),
	array(
		'name'        => __( 'Medicina estética corporal', 'clinica-eterna' ),
		'slug'        => 'medicina-estetica-corporal',
		'description' => __( '[Pendiente de confirmar] Descripción de la categoría.', 'clinica-eterna' ),
	),
	array(
		'name'        => __( 'Tricología y medicina capilar', 'clinica-eterna' ),
		'slug'        => 'tricologia-medicina-capilar',
		'description' => __( '[Pendiente de confirmar] Descripción de la categoría.', 'clinica-eterna' ),
	),
);

$has_page_content = false;

if ( have_posts() ) {
	the_post();
	$page_content       = trim( wp_strip_all_tags( get_the_content() ) );
	$starter_content    = array( 'Te damos la bienvenida a WordPress.', 'Welcome to WordPress.' );
	$has_starter_marker = false;

	foreach ( $starter_content as $marker ) {
		if ( false !== strpos( $page_content, $marker ) ) {
			$has_starter_marker = true;
			break;
		}
	}

	$has_page_content = (bool) $page_content && ! $has_starter_marker;
}
?>
<main id="primary" class="site-main ce-treatment-categories">
	<?php if ( $has_page_content ) : ?>
		<section class="ce-editorial-page ce-editorial-page--treatments" aria-label="<?php esc_attr_e( 'Contenido de categorías de tratamientos', 'clinica-eterna' ); ?>">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</section>
	<?php else : ?>
		<section class="ce-category-hero" aria-labelledby="ce-category-title">
			<div class="ce-container ce-category-hero__inner">
				<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Explora la clínica', 'clinica-eterna' ); ?></p>
				<h1 id="ce-category-title"><?php esc_html_e( 'Categorías de tratamientos', 'clinica-eterna' ); ?></h1>
				<p><?php esc_html_e( '[Pendiente de confirmar] Introducción a las áreas de la clínica.', 'clinica-eterna' ); ?></p>
			</div>
		</section>

		<section class="ce-category-list" aria-label="<?php esc_attr_e( 'Áreas de tratamiento', 'clinica-eterna' ); ?>">
			<div class="ce-container">
				<?php foreach ( $categories as $category ) : ?>
					<?php $category_url = clinica_eterna_get_page_url( $category['slug'], '/' . $category['slug'] . '/' ); ?>
					<article class="ce-category-row">
						<div class="ce-category-row__media">
							<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen pendiente de confirmar', 'clinica-eterna' ) ); ?>
						</div>
						<div class="ce-category-row__content">
							<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Área', 'clinica-eterna' ); ?></p>
							<h2><?php echo esc_html( $category['name'] ); ?></h2>
							<p><?php echo esc_html( $category['description'] ); ?></p>
							<a class="ce-text-link" href="<?php echo esc_url( $category_url ); ?>">
								<?php esc_html_e( 'Ver categoría', 'clinica-eterna' ); ?> <span aria-hidden="true">→</span>
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="ce-category-cta" aria-labelledby="ce-category-cta-title">
			<div class="ce-container">
				<h2 id="ce-category-cta-title"><?php esc_html_e( '[Pendiente de confirmar] ¿Quieres saber más?', 'clinica-eterna' ); ?></h2>
				<p><?php esc_html_e( '[Pendiente de confirmar] Texto de cierre y siguiente paso.', 'clinica-eterna' ); ?></p>
				<a class="button" href="<?php echo esc_url( $contact_url ); ?>">
					<?php esc_html_e( 'Contactar con la clínica', 'clinica-eterna' ); ?>
				</a>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
