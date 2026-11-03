<?php
/**
 * Plantilla de entradas.
 *
 * @package ClinicaEterna
 */

get_header();
?>

<main id="primary" class="site-main ce-container ce-content-area">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="entry-header">
				<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				<p class="entry-meta">
					<?php
					printf(
						/* translators: %s: fecha de publicación. */
						esc_html__( 'Publicado el %s', 'clinica-eterna' ),
						esc_html( get_the_date() )
					);
					?>
				</p>
			</header>
			<div class="entry-thumbnail">
				<?php echo clinica_eterna_get_post_image( get_the_ID(), 'large', '', 'entry-thumbnail__media' ); ?>
			</div>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
