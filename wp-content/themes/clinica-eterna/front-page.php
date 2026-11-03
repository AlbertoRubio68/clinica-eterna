<?php
/**
 * Portada del tema.
 *
 * @package ClinicaEterna
 */

get_header();

$contact_page = get_page_by_path( 'contacto' );
$contact_url  = $contact_page instanceof WP_Post ? get_permalink( $contact_page ) : home_url( '/contacto/' );
$about_page   = get_page_by_path( 'sobre-nosotros' );
$about_url    = $about_page instanceof WP_Post ? get_permalink( $about_page ) : home_url( '/sobre-nosotros/' );

?>

<main id="primary" class="site-main ce-home">
	<section class="ce-home-hero" aria-labelledby="ce-home-title">
		<div class="ce-home-hero__inner">
			<div class="ce-home-hero__copy">
				<p class="ce-eyebrow"><?php esc_html_e( 'Medicina estética y regenerativa', 'clinica-eterna' ); ?></p>
				<h1 id="ce-home-title"><?php esc_html_e( 'Clínica Eterna', 'clinica-eterna' ); ?></h1>
				<p class="ce-home-hero__lead">
					<?php esc_html_e( 'Conoce la clínica, consulta la información disponible y ponte en contacto para solicitar una cita.', 'clinica-eterna' ); ?>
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

	<?php if ( is_page() && have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<?php if ( trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
				<section class="ce-home-editorial">
					<div class="ce-container entry-content">
						<?php the_content(); ?>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	<?php endif; ?>

</main>

<?php
get_footer();
