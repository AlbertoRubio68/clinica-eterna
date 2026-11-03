<?php
/**
 * Archivo visual de entradas.
 *
 * Usa la consulta principal de WordPress para conservar paginación,
 * traducciones y filtros de publicación.
 *
 * @package ClinicaEterna
 */

get_header();

$args = wp_parse_args(
	$args,
	array(
		'query' => $GLOBALS['wp_query'],
		'title' => '',
	)
);

$blog_query    = $args['query'] instanceof WP_Query ? $args['query'] : $GLOBALS['wp_query'];
$archive_title = $args['title'] ? $args['title'] : ( is_home() ? get_the_title( get_option( 'page_for_posts' ) ) : get_the_archive_title() );
$archive_title = $archive_title ? $archive_title : __( 'Blog', 'clinica-eterna' );
?>
<main id="primary" class="site-main ce-blog">
	<section class="ce-blog-hero" aria-labelledby="ce-blog-title">
		<div class="ce-container ce-blog-hero__inner">
			<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Actualidad', 'clinica-eterna' ); ?></p>
			<h1 id="ce-blog-title"><?php echo esc_html( wp_strip_all_tags( $archive_title ) ); ?></h1>
			<p><?php esc_html_e( '[Pendiente de confirmar] Introducción editorial del blog.', 'clinica-eterna' ); ?></p>
		</div>
	</section>

	<section class="ce-blog-list ce-container" aria-label="<?php esc_attr_e( 'Artículos', 'clinica-eterna' ); ?>">
		<?php if ( $blog_query->have_posts() ) : ?>
			<div class="ce-blog-grid">
				<?php
				$post_index = 0;

				while ( $blog_query->have_posts() ) :
					$blog_query->the_post();
					$post_index++;
					$is_featured = 1 === $post_index;
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( $is_featured ? 'ce-blog-card ce-blog-card--featured' : 'ce-blog-card' ); ?>>
						<a class="ce-blog-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Leer %s', 'clinica-eterna' ), get_the_title() ) ); ?>">
							<?php echo clinica_eterna_get_post_image( get_the_ID(), 'clinica-eterna-card', get_the_title() ); ?>
						</a>
						<div class="ce-blog-card__content">
							<p class="ce-blog-card__date"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
							<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="ce-blog-card__excerpt"><?php the_excerpt(); ?></div>
							<a class="ce-text-link" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Leer artículo', 'clinica-eterna' ); ?> <span aria-hidden="true">→</span>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php if ( $blog_query->max_num_pages > 1 ) : ?>
				<nav class="navigation pagination" aria-label="<?php esc_attr_e( 'Navegación de artículos', 'clinica-eterna' ); ?>">
					<h2 class="screen-reader-text"><?php esc_html_e( 'Navegación de artículos', 'clinica-eterna' ); ?></h2>
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'total'     => $blog_query->max_num_pages,
								'current'   => max( 1, get_query_var( 'paged' ) ),
								'mid_size'  => 1,
								'prev_text' => __( 'Anterior', 'clinica-eterna' ),
								'next_text' => __( 'Siguiente', 'clinica-eterna' ),
								'type'      => 'list',
							)
						)
					);
					?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<div class="ce-empty-state" role="status">
				<h2><?php esc_html_e( 'Todavía no hay artículos publicados', 'clinica-eterna' ); ?></h2>
				<p><?php esc_html_e( 'Cuando el administrador publique entradas, aparecerán aquí.', 'clinica-eterna' ); ?></p>
			</div>
		<?php endif; ?>
	</section>
</main>

<?php get_footer(); ?>
