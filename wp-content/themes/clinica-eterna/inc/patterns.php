<?php
/**
 * Patrones de bloques del tema.
 *
 * Todos los patrones usan bloques nativos y dejan los contenidos de negocio
 * como placeholders editables hasta que se confirmen.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve los patrones disponibles para el tema.
 *
 * @return array<string, array<string, mixed>>
 */
function clinica_eterna_get_block_patterns() {
	return array(
		'hero' => array(
			'title'       => __( 'Hero — Clinica Eterna', 'clinica-eterna' ),
			'description' => __( 'Hero editable para una portada. Referencia Figma v1: frame pendiente de confirmar.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"align":"full","className":"ce-pattern-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ce-pattern-hero">
<!-- wp:paragraph {"className":"ce-eyebrow"} -->
<p class="ce-eyebrow">[Pendiente de confirmar] Categoría o propuesta de valor</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">[Pendiente de confirmar] Título principal</h1>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>[Pendiente de confirmar] Texto introductorio de la página.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[Pendiente de confirmar] Acción principal</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'cta' => array(
			'title'       => __( 'CTA — Clinica Eterna', 'clinica-eterna' ),
			'description' => __( 'Llamada a la acción editable. Referencia Figma v1: frame pendiente de confirmar.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"className":"ce-pattern-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-pattern-cta">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Título de la llamada a la acción</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>[Pendiente de confirmar] Mensaje breve de acompañamiento.</p><!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[Pendiente de confirmar] Acción</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'objectives-cards' => array(
			'title'       => __( 'Tarjetas de objetivos', 'clinica-eterna' ),
			'description' => __( 'Tarjetas para objetivos del usuario, sin contenido clínico precargado.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"className":"ce-pattern-cards","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-pattern-cards">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Objetivos</h2><!-- /wp:heading -->
<!-- wp:columns --><div class="wp-block-columns">
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Objetivo 1</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción del objetivo.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Objetivo 2</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción del objetivo.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Objetivo 3</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción del objetivo.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div>
<!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'treatments-cards' => array(
			'title'       => __( 'Tarjetas de tratamientos', 'clinica-eterna' ),
			'description' => __( 'Tarjetas editables para tratamientos todavía no confirmados.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"className":"ce-pattern-cards","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-pattern-cards">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Tratamientos</h2><!-- /wp:heading -->
<!-- wp:columns --><div class="wp-block-columns">
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tratamiento 1</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[Pendiente de confirmar] Ver más</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tratamiento 2</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[Pendiente de confirmar] Ver más</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tratamiento 3</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[Pendiente de confirmar] Ver más</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div>
<!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'image-text' => array(
			'title'       => __( 'Imagen y texto alternos', 'clinica-eterna' ),
			'description' => __( 'Bloque alterno de imagen y texto con imagen pendiente de confirmar.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:columns {"className":"ce-pattern-image-text"} --><div class="wp-block-columns ce-pattern-image-text">
<!-- wp:column {"width":"50%"} --><div class="wp-block-column" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="" alt="[Pendiente de confirmar] Imagen del contenido" /></figure><!-- /wp:image --></div><!-- /wp:column -->
<!-- wp:column {"width":"50%"} --><div class="wp-block-column" style="flex-basis:50%"><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Título de sección</h2><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Texto que acompañará a la imagen.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div><!-- /wp:columns -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'technology-grid' => array(
			'title'       => __( 'Grid de tecnologías', 'clinica-eterna' ),
			'description' => __( 'Grid editable para tecnologías todavía no confirmadas.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"className":"ce-pattern-technology-grid","layout":{"type":"constrained"}} --><div class="wp-block-group ce-pattern-technology-grid">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Tecnología</h2><!-- /wp:heading -->
<!-- wp:columns --><div class="wp-block-columns">
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tecnología 1</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tecnología 2</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tecnología 3</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div><!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'testimonials-placeholder' => array(
			'title'       => __( 'Testimonios — placeholder', 'clinica-eterna' ),
			'description' => __( 'Placeholder para testimonios pendientes de aprobación.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"className":"ce-pattern-testimonials","layout":{"type":"constrained"}} --><div class="wp-block-group ce-pattern-testimonials">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Testimonios</h2><!-- /wp:heading -->
<!-- wp:columns --><div class="wp-block-columns">
<!-- wp:column --><div class="wp-block-column"><!-- wp:quote --><blockquote class="wp-block-quote"><p>[Pendiente de aprobar] Testimonio pendiente.</p><cite>[Pendiente de confirmar] Autor</cite></blockquote><!-- /wp:quote --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:quote --><blockquote class="wp-block-quote"><p>[Pendiente de aprobar] Testimonio pendiente.</p><cite>[Pendiente de confirmar] Autor</cite></blockquote><!-- /wp:quote --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:quote --><blockquote class="wp-block-quote"><p>[Pendiente de aprobar] Testimonio pendiente.</p><cite>[Pendiente de confirmar] Autor</cite></blockquote><!-- /wp:quote --></div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div><!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'related-articles' => array(
			'title'       => __( 'Artículos relacionados', 'clinica-eterna' ),
			'description' => __( 'Listado dinámico de artículos relacionados mediante bloques nativos.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"className":"ce-pattern-related-articles","layout":{"type":"constrained"}} --><div class="wp-block-group ce-pattern-related-articles">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Artículos relacionados</h2><!-- /wp:heading -->
<!-- wp:query {"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date","inherit":false},"displayLayout":{"type":"flex","columns":3}} --><div class="wp-block-query">
<!-- wp:post-template --><!-- wp:post-featured-image {"isLink":true} /--><!-- wp:post-title {"isLink":true} /--><!-- wp:post-excerpt /--><!-- /wp:post-template -->
<!-- wp:query-no-results --><!-- wp:paragraph --><p>[Pendiente de confirmar] Mensaje cuando no haya artículos publicados.</p><!-- /wp:paragraph --><!-- /wp:query-no-results -->
</div><!-- /wp:query -->
</div><!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'contact' => array(
			'title'       => __( 'Bloque de contacto', 'clinica-eterna' ),
			'description' => __( 'Bloque de contacto editable sin datos de contacto inventados.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"className":"ce-pattern-contact","layout":{"type":"constrained"}} --><div class="wp-block-group ce-pattern-contact">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Contacto</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>[Pendiente de confirmar] Texto de contacto y siguiente paso.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[Pendiente de confirmar] Solicitar información</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
		'faq-details' => array(
			'title'       => __( 'FAQ con Details', 'clinica-eterna' ),
			'description' => __( 'Preguntas frecuentes editables con el bloque nativo Details.', 'clinica-eterna' ),
			'content'     => <<<'PATTERN'
<!-- Figma v1: frame pendiente de confirmar. -->
<!-- wp:group {"className":"ce-pattern-faq","layout":{"type":"constrained"}} --><div class="wp-block-group ce-pattern-faq">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">[Pendiente de confirmar] Preguntas frecuentes</h2><!-- /wp:heading -->
<!-- wp:details --><details class="wp-block-details"><summary>[Pendiente de confirmar] Pregunta frecuente 1</summary><!-- wp:paragraph --><p>[Pendiente de confirmar] Respuesta de la pregunta.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details --><details class="wp-block-details"><summary>[Pendiente de confirmar] Pregunta frecuente 2</summary><!-- wp:paragraph --><p>[Pendiente de confirmar] Respuesta de la pregunta.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details --><details class="wp-block-details"><summary>[Pendiente de confirmar] Pregunta frecuente 3</summary><!-- wp:paragraph --><p>[Pendiente de confirmar] Respuesta de la pregunta.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
</div><!-- /wp:group -->
PATTERN,
			'categories'  => array( 'clinica-eterna' ),
		),
	);
}

/**
 * Registra la categoría y los patrones nativos del tema.
 *
 * @return void
 */
function clinica_eterna_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'clinica-eterna',
			array(
				'label' => __( 'Clinica Eterna', 'clinica-eterna' ),
			)
		);
	}

	foreach ( clinica_eterna_get_block_patterns() as $name => $pattern ) {
		register_block_pattern( 'clinica-eterna/' . $name, $pattern );
	}
}
add_action( 'init', 'clinica_eterna_register_block_patterns' );
