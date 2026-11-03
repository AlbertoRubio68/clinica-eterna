<?php
/**
 * Plantilla principal para listados.
 *
 * @package ClinicaEterna
 */

get_header();
?>

<main id="primary" class="site-main ce-container ce-content-area">
	<?php if ( have_posts() ) : ?>
		<header class="page-header">
			<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		</header>

		<div class="ce-post-list">
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'ce-post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="ce-post-card__image" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<?php the_post_thumbnail( 'large' ); ?>
						</a>
					<?php endif; ?>
					<div class="ce-post-card__content">
						<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
						<div class="entry-summary"><?php the_excerpt(); ?></div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php the_posts_navigation(); ?>
	<?php else : ?>
		<section class="ce-empty-state">
			<h1><?php esc_html_e( 'No hay contenido disponible.', 'clinica-eterna' ); ?></h1>
			<p><?php esc_html_e( 'Cuando haya contenido publicado, aparecerá aquí.', 'clinica-eterna' ); ?></p>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
