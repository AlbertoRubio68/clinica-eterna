<?php
/**
 * Portada. El contenido de la página de Inicio en bloques nativos de
 * WordPress es la única fuente de contenido y composición.
 *
 * @package ClinicaEterna
 */

get_header();
?>
<main id="primary" class="site-main ce-home">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<section class="ce-home-editorial" aria-label="<?php esc_attr_e( 'Contenido de la portada', 'clinica-eterna' ); ?>">
				<div class="entry-content"><?php the_content(); ?></div>
			</section>
		<?php endwhile; ?>
	<?php endif; ?>
</main>
<?php
get_footer();
