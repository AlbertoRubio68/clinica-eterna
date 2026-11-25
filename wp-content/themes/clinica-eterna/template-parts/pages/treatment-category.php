<?php
/**
 * Plantilla de categoría individual de tratamientos.
 *
 * El contenido de la página tiene prioridad para permitir la edición desde
 * bloques. El scaffold se limita a la categoría indicada y placeholders.
 *
 * @package ClinicaEterna
 */

get_header();

$args = wp_parse_args(
	$args,
	array(
		'category_name' => __( 'Estética avanzada', 'clinica-eterna' ),
	)
);

$category_name    = $args['category_name'];
$category_layout  = isset( $args['category_layout'] ) ? sanitize_key( $args['category_layout'] ) : 'catalog';
$contact_url      = clinica_eterna_get_contact_url();
$category_title   = get_the_title() ? get_the_title() : $category_name;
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
<main id="primary" class="site-main ce-treatment-category">
	<?php if ( $has_page_content ) : ?>
		<section class="<?php echo has_block( 'core/group' ) ? 'ce-editorial-page ce-editorial-page--catalogue' : 'ce-content-area ce-container'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Contenido de %s', 'clinica-eterna' ), $category_title ) ); ?>">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</section>
	<?php else : ?>
		<section class="ce-treatment-hero" aria-labelledby="ce-treatment-title">
			<div class="ce-container ce-treatment-hero__inner">
				<div class="ce-treatment-hero__content">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Área de tratamiento', 'clinica-eterna' ); ?></p>
					<h1 id="ce-treatment-title"><?php echo esc_html( $category_title ); ?></h1>
					<p><?php echo esc_html( sprintf( __( '[Pendiente de confirmar] Introducción editable de %s.', 'clinica-eterna' ), $category_name ) ); ?></p>
				</div>
				<div class="ce-treatment-hero__media">
					<?php echo clinica_eterna_get_post_image( get_the_ID(), 'clinica-eterna-hero', $category_title ); ?>
				</div>
			</div>
		</section>

		<section class="ce-treatment-catalog" aria-labelledby="ce-treatment-catalog-title">
			<div class="ce-container">
				<div class="ce-treatment-catalog__empty">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Catálogo', 'clinica-eterna' ); ?></p>
					<h2 id="ce-treatment-catalog-title"><?php echo esc_html( sprintf( __( 'Tratamientos de %s', 'clinica-eterna' ), $category_name ) ); ?></h2>
					<p><?php esc_html_e( '[Pendiente de confirmar] El catálogo se mostrará cuando los tratamientos estén definidos y aprobados.', 'clinica-eterna' ); ?></p>
				</div>
			</div>
		</section>

		<?php if ( 'body' === $category_layout ) : ?>
			<section class="ce-treatment-sections" aria-label="<?php esc_attr_e( 'Secciones de medicina estética corporal', 'clinica-eterna' ); ?>">
				<div class="ce-container">
					<?php for ( $section = 1; $section <= 2; $section++ ) : ?>
						<article class="ce-treatment-section <?php echo 0 === $section % 2 ? 'ce-treatment-section--reverse' : ''; ?>">
							<div class="ce-treatment-section__media">
								<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen pendiente de confirmar', 'clinica-eterna' ) ); ?>
							</div>
							<div class="ce-treatment-section__content">
								<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Sección editable', 'clinica-eterna' ); ?></p>
								<h2><?php esc_html_e( '[Pendiente de confirmar] Título de sección', 'clinica-eterna' ); ?></h2>
								<p><?php esc_html_e( '[Pendiente de confirmar] Texto informativo de esta sección.', 'clinica-eterna' ); ?></p>
							</div>
						</article>
					<?php endfor; ?>
				</div>
			</section>

			<section class="ce-treatment-cards" aria-labelledby="ce-treatment-cards-title">
				<div class="ce-container">
					<div class="ce-section-heading">
						<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Información', 'clinica-eterna' ); ?></p>
						<h2 id="ce-treatment-cards-title"><?php esc_html_e( '[Pendiente de confirmar] Tarjetas editables', 'clinica-eterna' ); ?></h2>
					</div>
					<div class="ce-home-grid ce-home-grid--three">
						<?php for ( $card = 1; $card <= 3; $card++ ) : ?>
							<article class="ce-home-card ce-treatment-card">
								<div class="ce-home-card__media">
									<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen pendiente de confirmar', 'clinica-eterna' ) ); ?>
								</div>
								<h3><?php esc_html_e( '[Pendiente de confirmar] Título de tarjeta', 'clinica-eterna' ); ?></h3>
								<p><?php esc_html_e( '[Pendiente de confirmar] Descripción editable.', 'clinica-eterna' ); ?></p>
							</article>
						<?php endfor; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

	<section class="ce-treatment-category-cta" aria-labelledby="ce-treatment-cta-title">
		<div class="ce-container">
			<h2 id="ce-treatment-cta-title"><?php esc_html_e( '[Pendiente de confirmar] ¿Quieres hablar con la clínica?', 'clinica-eterna' ); ?></h2>
			<p><?php esc_html_e( '[Pendiente de confirmar] Texto de cierre y siguiente paso.', 'clinica-eterna' ); ?></p>
			<a class="button" href="<?php echo esc_url( $contact_url ); ?>">
				<?php esc_html_e( 'Contactar con la clínica', 'clinica-eterna' ); ?>
			</a>
		</div>
	</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
