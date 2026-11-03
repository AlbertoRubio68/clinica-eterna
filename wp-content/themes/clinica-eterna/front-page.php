<?php
/**
 * Portada del tema.
 *
 * El contenido de la página de inicio tiene prioridad para que el
 * administrador pueda editar la portada desde el editor de bloques. Cuando
 * está vacío, se muestra un scaffold neutro con contenidos pendientes.
 *
 * @package ClinicaEterna
 */

get_header();

$contact_url    = clinica_eterna_get_contact_url();
$about_url      = clinica_eterna_get_page_url( 'sobre-nosotros', '/sobre-nosotros/' );
$objectives_url = clinica_eterna_get_page_url( 'objetivos', '/objetivos/' );
$treatments_url = clinica_eterna_get_page_url( 'tratamientos', '/tratamientos/' );
$technology_url = clinica_eterna_get_page_url( 'tecnologia', '/tecnologia/' );

$has_page_content = false;

if ( have_posts() ) {
	the_post();
	$page_content       = trim( wp_strip_all_tags( get_the_content() ) );
	$starter_content    = array(
		'Te damos la bienvenida a WordPress.',
		'Welcome to WordPress.',
	);
	$has_starter_marker = false;

	foreach ( $starter_content as $marker ) {
		if ( false !== strpos( $page_content, $marker ) ) {
			$has_starter_marker = true;
			break;
		}
	}

	$has_page_content = (bool) $page_content && ! $has_starter_marker;
}

$objectives = array(
	__( 'Objetivo 1', 'clinica-eterna' ),
	__( 'Objetivo 2', 'clinica-eterna' ),
	__( 'Objetivo 3', 'clinica-eterna' ),
);

$treatments = array(
	__( 'Tratamiento 1', 'clinica-eterna' ),
	__( 'Tratamiento 2', 'clinica-eterna' ),
	__( 'Tratamiento 3', 'clinica-eterna' ),
);

$technologies = array(
	__( 'Tecnología 1', 'clinica-eterna' ),
	__( 'Tecnología 2', 'clinica-eterna' ),
	__( 'Tecnología 3', 'clinica-eterna' ),
);

?>
<main id="primary" class="site-main ce-home">
	<?php if ( $has_page_content ) : ?>
		<section class="ce-home-editorial ce-container" aria-label="<?php esc_attr_e( 'Contenido de la portada', 'clinica-eterna' ); ?>">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</section>
	<?php else : ?>
		<section class="ce-home-hero" aria-labelledby="ce-home-title">
			<div class="ce-home-hero__inner">
				<div class="ce-home-hero__copy">
					<p class="ce-eyebrow"><?php esc_html_e( 'Medicina estética y regenerativa', 'clinica-eterna' ); ?></p>
					<h1 id="ce-home-title"><?php esc_html_e( '[Pendiente de confirmar] Propuesta principal', 'clinica-eterna' ); ?></h1>
					<p class="ce-home-hero__lead">
						<?php esc_html_e( '[Pendiente de confirmar] Texto introductorio de la clínica.', 'clinica-eterna' ); ?>
					</p>
					<div class="ce-home-hero__actions">
						<a class="button ce-button" href="<?php echo esc_url( $contact_url ); ?>">
							<?php esc_html_e( 'Solicitar una cita', 'clinica-eterna' ); ?>
						</a>
						<a class="ce-text-link" href="<?php echo esc_url( $about_url ); ?>">
							<?php esc_html_e( 'Conócenos', 'clinica-eterna' ); ?>
							<span aria-hidden="true">→</span>
						</a>
					</div>
				</div>
				<div class="ce-home-hero__art" aria-hidden="true">
					<div class="ce-home-hero__orb ce-home-hero__orb--outer"></div>
					<div class="ce-home-hero__orb ce-home-hero__orb--inner"></div>
					<div class="ce-home-hero__art-label">CE</div>
				</div>
			</div>
		</section>

		<section class="ce-home-section" aria-labelledby="ce-home-objectives-title">
			<div class="ce-container">
				<div class="ce-section-heading">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Para ti', 'clinica-eterna' ); ?></p>
					<h2 id="ce-home-objectives-title"><?php esc_html_e( 'Objetivos', 'clinica-eterna' ); ?></h2>
				</div>
				<div class="ce-home-grid ce-home-grid--three">
					<?php foreach ( $objectives as $objective ) : ?>
						<article class="ce-home-card">
							<h3><?php echo esc_html( '[Pendiente de confirmar] ' . $objective ); ?></h3>
							<p><?php esc_html_e( '[Pendiente de confirmar] Descripción del objetivo.', 'clinica-eterna' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
				<a class="ce-text-link ce-home-section__link" href="<?php echo esc_url( $objectives_url ); ?>">
					<?php esc_html_e( 'Ver objetivos', 'clinica-eterna' ); ?> <span aria-hidden="true">→</span>
				</a>
			</div>
		</section>

		<section class="ce-home-section ce-home-section--paper" aria-labelledby="ce-home-treatments-title">
			<div class="ce-container">
				<div class="ce-section-heading">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Explora', 'clinica-eterna' ); ?></p>
					<h2 id="ce-home-treatments-title"><?php esc_html_e( 'Tratamientos', 'clinica-eterna' ); ?></h2>
				</div>
				<div class="ce-home-grid ce-home-grid--three">
					<?php foreach ( $treatments as $treatment ) : ?>
						<article class="ce-home-card ce-home-card--treatment">
							<div class="ce-home-card__media">
								<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen pendiente de confirmar', 'clinica-eterna' ) ); ?>
							</div>
							<h3><?php echo esc_html( '[Pendiente de confirmar] ' . $treatment ); ?></h3>
							<p><?php esc_html_e( '[Pendiente de confirmar] Descripción informativa.', 'clinica-eterna' ); ?></p>
							<a class="ce-text-link" href="<?php echo esc_url( $treatments_url ); ?>">
								<?php esc_html_e( 'Ver tratamiento', 'clinica-eterna' ); ?> <span aria-hidden="true">→</span>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="ce-home-section" aria-labelledby="ce-home-recommendation-title">
			<div class="ce-container ce-home-split">
				<div class="ce-home-split__media">
					<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen de recomendación pendiente de confirmar', 'clinica-eterna' ) ); ?>
				</div>
				<div class="ce-home-split__content">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Acompañamiento', 'clinica-eterna' ); ?></p>
					<h2 id="ce-home-recommendation-title"><?php esc_html_e( 'Recomendación médica', 'clinica-eterna' ); ?></h2>
					<p><?php esc_html_e( '[Pendiente de confirmar] Contenido y alcance de la recomendación.', 'clinica-eterna' ); ?></p>
					<a class="button" href="<?php echo esc_url( $contact_url ); ?>">
						<?php esc_html_e( 'Contactar con la clínica', 'clinica-eterna' ); ?>
					</a>
				</div>
			</div>
		</section>

		<section class="ce-home-section ce-home-section--paper" aria-labelledby="ce-home-technology-title">
			<div class="ce-container">
				<div class="ce-section-heading">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Innovación', 'clinica-eterna' ); ?></p>
					<h2 id="ce-home-technology-title"><?php esc_html_e( 'Tecnologías', 'clinica-eterna' ); ?></h2>
				</div>
				<div class="ce-home-grid ce-home-grid--three">
					<?php foreach ( $technologies as $technology ) : ?>
						<article class="ce-home-card">
							<h3><?php echo esc_html( '[Pendiente de confirmar] ' . $technology ); ?></h3>
							<p><?php esc_html_e( '[Pendiente de confirmar] Descripción de la tecnología.', 'clinica-eterna' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
				<a class="ce-text-link ce-home-section__link" href="<?php echo esc_url( $technology_url ); ?>">
					<?php esc_html_e( 'Conocer las tecnologías', 'clinica-eterna' ); ?> <span aria-hidden="true">→</span>
				</a>
			</div>
		</section>

		<section class="ce-home-section" aria-labelledby="ce-home-about-title">
			<div class="ce-container ce-home-split ce-home-split--reverse">
				<div class="ce-home-split__media">
					<?php echo clinica_eterna_get_image_placeholder( __( 'Imagen de la clínica pendiente de confirmar', 'clinica-eterna' ) ); ?>
				</div>
				<div class="ce-home-split__content">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] La clínica', 'clinica-eterna' ); ?></p>
					<h2 id="ce-home-about-title"><?php esc_html_e( 'Conoce Clínica Eterna', 'clinica-eterna' ); ?></h2>
					<p><?php esc_html_e( '[Pendiente de confirmar] Presentación de la clínica y del equipo.', 'clinica-eterna' ); ?></p>
					<a class="ce-text-link" href="<?php echo esc_url( $about_url ); ?>">
						<?php esc_html_e( 'Conócenos', 'clinica-eterna' ); ?> <span aria-hidden="true">→</span>
					</a>
				</div>
			</div>
		</section>

		<section class="ce-home-cta-grid ce-container" aria-label="<?php esc_attr_e( 'Acciones destacadas', 'clinica-eterna' ); ?>">
			<article class="ce-home-callout">
				<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Skin Lab', 'clinica-eterna' ); ?></p>
				<h2><?php esc_html_e( 'CTA de Skin Lab', 'clinica-eterna' ); ?></h2>
				<p><?php esc_html_e( '[Pendiente de confirmar] Contenido y destino específico de Skin Lab.', 'clinica-eterna' ); ?></p>
				<a class="button" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Solicitar información', 'clinica-eterna' ); ?></a>
			</article>
			<article class="ce-home-callout ce-home-callout--accent">
				<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Primera consulta', 'clinica-eterna' ); ?></p>
				<h2><?php esc_html_e( 'CTA de valoración', 'clinica-eterna' ); ?></h2>
				<p><?php esc_html_e( '[Pendiente de confirmar] Contenido y condiciones de la valoración.', 'clinica-eterna' ); ?></p>
				<a class="button" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Contactar', 'clinica-eterna' ); ?></a>
			</article>
		</section>

		<section class="ce-home-section ce-home-section--paper" aria-labelledby="ce-home-testimonials-title">
			<div class="ce-container">
				<div class="ce-section-heading">
					<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de aprobar]', 'clinica-eterna' ); ?></p>
					<h2 id="ce-home-testimonials-title"><?php esc_html_e( 'Testimonios', 'clinica-eterna' ); ?></h2>
				</div>
				<div class="ce-home-grid ce-home-grid--three">
					<?php for ( $testimonial = 1; $testimonial <= 3; $testimonial++ ) : ?>
						<blockquote class="ce-home-testimonial">
							<p><?php esc_html_e( '[Pendiente de aprobar] Testimonio pendiente.', 'clinica-eterna' ); ?></p>
							<cite><?php esc_html_e( '[Pendiente de confirmar] Autor', 'clinica-eterna' ); ?></cite>
						</blockquote>
					<?php endfor; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
