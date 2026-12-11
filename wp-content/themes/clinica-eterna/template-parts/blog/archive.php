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
<main id="primary" class="site-main ce-blog<?php echo is_home() ? ' ce-blog--figma' : ''; ?>">
	<?php if ( ! is_home() ) : ?>
	<section class="ce-blog-hero" aria-labelledby="ce-blog-title">
		<div class="ce-container ce-blog-hero__inner">
			<p class="ce-eyebrow"><?php esc_html_e( '[Pendiente de confirmar] Actualidad', 'clinica-eterna' ); ?></p>
			<h1 id="ce-blog-title"><?php echo esc_html( wp_strip_all_tags( $archive_title ) ); ?></h1>
			<p><?php esc_html_e( '[Pendiente de confirmar] Introducción editorial del blog.', 'clinica-eterna' ); ?></p>
		</div>
	</section>

	<?php endif; ?>

	<section class="ce-blog-list ce-container" aria-label="<?php esc_attr_e( 'Artículos', 'clinica-eterna' ); ?>">
		<div class="ce-blog-grid">
			<?php if ( is_home() ) : ?>
				<header class="ce-blog-intro">
					<?php echo clinica_eterna_get_theme_image( 'assets/images/originals/blog/portada-desktop.png', '', 'assets/images/originals/blog/portada-mobile.png', array(), 'eager', 'high' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h1><?php esc_html_e( 'Descubre más sobre medicina estética y cuidado de la piel', 'clinica-eterna' ); ?></h1>
				</header>
			<?php endif; ?>
			<?php if ( $blog_query->have_posts() ) : ?>
				<?php
				$post_index = 0;

				while ( $blog_query->have_posts() ) :
					$blog_query->the_post();
					$post_index++;
					$is_featured = ! is_home() && 1 === $post_index;
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( $is_featured ? 'ce-blog-card ce-blog-card--featured' : 'ce-blog-card' ); ?>>
						<?php get_template_part( 'template-parts/blog/card-image', null, array( 'post_id' => get_the_ID(), 'class' => 'ce-blog-card__image' ) ); ?>
						<div class="ce-blog-card__content">
							<p class="ce-blog-card__date"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
							<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="ce-blog-card__excerpt"><?php the_excerpt(); ?></div>
							<a class="ce-text-link" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Leer más', 'clinica-eterna' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<div class="ce-empty-state" role="status"><p><?php esc_html_e( 'Todavía no hay artículos publicados.', 'clinica-eterna' ); ?></p></div>
			<?php endif; ?>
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

	</section>
</main>

<?php get_footer(); ?>
