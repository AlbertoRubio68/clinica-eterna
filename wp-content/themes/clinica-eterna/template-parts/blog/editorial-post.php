<?php
/**
 * Entradas con portada editable mediante bloques.
 *
 * @package ClinicaEterna
 */

get_header();
?>
<main id="primary" class="site-main ce-editorial-page ce-editorial-page--post ce-editorial-post">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<div class="entry-content">
				<?php
				$blocks = parse_blocks( get_the_content() );
				foreach ( $blocks as $block ) {
					$class = $block['attrs']['className'] ?? '';
					if ( 'ce-v4-post-copy' === $class ) {
						the_title( '<h1 class="ce-v4-post-title">', '</h1>' );
					}
					echo render_block( $block ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
			<?php
			$related = get_posts(
				array(
					'post_type' => 'post',
					'post_status' => 'publish',
					'numberposts' => 2,
					'post__not_in' => array( get_the_ID() ),
					'suppress_filters' => false,
				)
			);
			?>
			<?php if ( $related ) : ?>
				<aside class="ce-v4-related" aria-labelledby="ce-v4-related-title">
					<h2 id="ce-v4-related-title"><?php esc_html_e( 'También podría interesarte', 'clinica-eterna' ); ?></h2>
					<div class="ce-v4-related__grid">
						<?php foreach ( $related as $item ) : ?>
							<article class="ce-blog-card">
								<?php get_template_part( 'template-parts/blog/card-image', null, array( 'post_id' => $item->ID, 'class' => 'ce-blog-card__image' ) ); ?>
								<div class="ce-blog-card__content">
									<h3><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
									<p class="ce-blog-card__date"><?php echo esc_html( get_the_date( '', $item ) ); ?></p>
									<p class="ce-blog-card__excerpt"><?php echo esc_html( get_the_excerpt( $item ) ); ?></p>
									<a class="ce-text-link" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php esc_html_e( 'Leer más', 'clinica-eterna' ); ?></a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</aside>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>

