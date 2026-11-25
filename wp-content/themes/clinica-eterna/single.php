<?php
/**
 * Plantilla de entradas.
 *
 * @package ClinicaEterna
 */

if ( 'post' === get_post_type() && has_block( 'core/group' ) && str_contains( get_post()->post_content, 'ce-v4-post-cover' ) ) {
	get_template_part( 'template-parts/blog/editorial-post' );
	return;
}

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

			<?php
			$categories    = get_the_category();
			$category_ids  = wp_list_pluck( $categories, 'term_id' );
			$related_query = array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'orderby'             => 'date',
				'order'               => 'DESC',
				'ignore_sticky_posts' => true,
				'suppress_filters'    => false,
			);

			if ( $category_ids ) {
				$related_query['category__in'] = $category_ids;
			}

			$related_posts = get_posts( $related_query );
			?>

			<?php if ( $related_posts ) : ?>
				<section class="ce-related-posts" aria-labelledby="ce-related-posts-title">
					<h2 id="ce-related-posts-title"><?php esc_html_e( 'También puede interesarte', 'clinica-eterna' ); ?></h2>
					<div class="ce-post-list">
						<?php foreach ( $related_posts as $related_post ) : ?>
							<article class="ce-post-card">
								<a class="ce-post-card__image" href="<?php echo esc_url( get_permalink( $related_post ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Leer %s', 'clinica-eterna' ), get_the_title( $related_post ) ) ); ?>">
									<?php echo clinica_eterna_get_post_image( $related_post->ID, 'clinica-eterna-card', get_the_title( $related_post ) ); ?>
								</a>
								<div class="ce-post-card__content">
									<p class="ce-post-card__date"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $related_post ) ); ?>"><?php echo esc_html( get_the_date( '', $related_post ) ); ?></time></p>
									<h3 class="entry-title"><a href="<?php echo esc_url( get_permalink( $related_post ) ); ?>"><?php echo esc_html( get_the_title( $related_post ) ); ?></a></h3>
									<a class="ce-text-link" href="<?php echo esc_url( get_permalink( $related_post ) ); ?>">
										<?php esc_html_e( 'Leer artículo', 'clinica-eterna' ); ?> <span aria-hidden="true">→</span>
									</a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>

			<nav class="ce-post-navigation" aria-label="<?php esc_attr_e( 'Navegación entre artículos', 'clinica-eterna' ); ?>">
				<div class="ce-post-navigation__previous"><?php previous_post_link( '%link', esc_html__( '← Artículo anterior', 'clinica-eterna' ) ); ?></div>
				<div class="ce-post-navigation__next"><?php next_post_link( '%link', esc_html__( 'Artículo siguiente →', 'clinica-eterna' ) ); ?></div>
			</nav>
		</article>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
