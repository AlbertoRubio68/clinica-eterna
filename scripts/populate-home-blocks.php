<?php
/**
 * Carga una estructura editorial inicial de bloques en la página Inicio.
 *
 * Uso:
 *   docker compose exec -T wordpress php < scripts/populate-home-blocks.php
 *
 * El script no sobrescribe una portada que ya tenga contenido. Para una
 * sustitución explícita debe ejecutarse con el argumento --force.
 *
 * @package ClinicaEterna
 */

if ( 'cli' !== PHP_SAPI ) { http_response_code( 403 ); exit; }
if ( in_array( '--dry-run', $argv, true ) || ! in_array( '--apply', $argv, true ) ) { echo "Vista previa: semilla histórica de Inicio; no se modificó WordPress. Usa --apply y, para reemplazar, --force.\n"; exit( 0 ); }
require_once '/var/www/html/wp-load.php';

$page_id = (int) get_option( 'page_on_front' );

if ( ! $page_id ) {
	$page = get_page_by_path( 'inicio', OBJECT, 'page' );
	$page_id = $page ? (int) $page->ID : 0;
}

if ( ! $page_id ) {
	fwrite( STDERR, "No se encontró la página Inicio.\n" );
	exit( 1 );
}

$page = get_post( $page_id );

if ( ! $page || 'page' !== $page->post_type ) {
	fwrite( STDERR, "La portada configurada no es una página válida.\n" );
	exit( 1 );
}

$force = in_array( '--force', $argv, true );

if ( trim( (string) $page->post_content ) && ! $force ) {
	fwrite( STDERR, "La página Inicio ya tiene contenido. No se ha sobrescrito. Usa --force solo si lo autorizas expresamente.\n" );
	exit( 2 );
}

$content = <<<'BLOCKS'
<!-- clinica-eterna-home-blocks v1 -->
<!-- wp:group {"align":"full","className":"ce-home-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-home-hero">
<!-- wp:group {"className":"ce-home-hero__image","layout":{"type":"default"}} -->
<div class="wp-block-group ce-home-hero__image">
<!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/hero-desktop.webp","sizeSlug":"full","linkDestination":"none","className":"ce-theme-image"} -->
<figure class="wp-block-image size-full ce-theme-image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/hero-desktop.webp" alt="[Pendiente de confirmar] Imagen principal de la clínica" /></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ce-home-hero__inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-home-hero__inner">
<!-- wp:group {"className":"ce-home-hero__copy","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-home-hero__copy">
<!-- wp:paragraph {"className":"ce-eyebrow"} -->
<p class="ce-eyebrow">Medicina estética y regenerativa</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">[Pendiente de confirmar] Propuesta principal de Clínica Eterna</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ce-home-hero__lead"} -->
<p class="ce-home-hero__lead">[Pendiente de confirmar] Texto introductorio de la clínica y su forma de acompañar a cada persona.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"ce-home-hero__actions"} -->
<div class="wp-block-buttons ce-home-hero__actions">
<!-- wp:button {"className":"ce-button ce-button--outline","url":"/contacto/"} -->
<div class="wp-block-button ce-button ce-button--outline"><a class="wp-block-button__link wp-element-button" href="/contacto/">Solicitar una cita</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"ce-button ce-button--outline","url":"/tratamientos/"} -->
<div class="wp-block-button ce-button ce-button--outline"><a class="wp-block-button__link wp-element-button" href="/tratamientos/">Descubrir tratamientos</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ce-home-section ce-home-section--objectives","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-home-section ce-home-section--objectives">
<!-- wp:group {"className":"ce-container","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-container">
<!-- wp:group {"className":"ce-section-heading ce-section-heading--split","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group ce-section-heading ce-section-heading--split">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">¿Qué quieres mejorar?</h2>
<!-- /wp:heading -->
<!-- wp:button {"className":"ce-section-heading__action","url":"/objetivos/"} -->
<div class="wp-block-button ce-section-heading__action"><a class="wp-block-button__link wp-element-button" href="/objetivos/">Ver objetivos</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"className":"ce-carousel__track ce-home-grid"} -->
<div class="wp-block-columns ce-carousel__track ce-home-grid">
<!-- wp:column {"className":"ce-image-card ce-home-card"} -->
<div class="wp-block-column ce-image-card ce-home-card">
<!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/objectives/arrugas.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} -->
<figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/objectives/arrugas.webp" alt="[Pendiente de confirmar] Objetivo estético" /></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">[Pendiente de confirmar] Objetivo estético 1</h3>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-home-card"} -->
<div class="wp-block-column ce-image-card ce-home-card">
<!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/objectives/flacidez.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} -->
<figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/objectives/flacidez.webp" alt="[Pendiente de confirmar] Objetivo estético" /></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">[Pendiente de confirmar] Objetivo estético 2</h3>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-home-card"} -->
<div class="wp-block-column ce-image-card ce-home-card">
<!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/objectives/manchas.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} -->
<figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/objectives/manchas.webp" alt="[Pendiente de confirmar] Objetivo estético" /></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">[Pendiente de confirmar] Objetivo estético 3</h3>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-home-card"} -->
<div class="wp-block-column ce-image-card ce-home-card">
<!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/objectives/calidad-luminosidad-piel.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} -->
<figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/objectives/calidad-luminosidad-piel.webp" alt="[Pendiente de confirmar] Objetivo estético" /></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">[Pendiente de confirmar] Objetivo estético 4</h3>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"className":"ce-editorial-note"} -->
<p class="ce-editorial-note">[Pendiente de confirmar] Añadir aquí los objetivos definitivos y revisar los textos alternativos de las imágenes.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ce-home-section ce-home-section--treatments","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-home-section ce-home-section--treatments">
<!-- wp:group {"className":"ce-container","layout":{"type":"constrained"}} -->
<div class="wp-block-group ce-container">
<!-- wp:group {"className":"ce-section-heading ce-section-heading--split","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group ce-section-heading ce-section-heading--split">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Tratamientos</h2><!-- /wp:heading -->
<!-- wp:button {"className":"ce-section-heading__action","url":"/tratamientos/"} --><div class="wp-block-button ce-section-heading__action"><a class="wp-block-button__link wp-element-button" href="/tratamientos/">Ver tratamientos</a></div><!-- /wp:button -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"className":"ce-treatment-grid"} -->
<div class="wp-block-columns ce-treatment-grid">
<!-- wp:column {"className":"ce-image-card ce-treatment-card"} --><div class="wp-block-column ce-image-card ce-treatment-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/treatments/estetica-avanzada.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/treatments/estetica-avanzada.webp" alt="Estética avanzada" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Estética avanzada</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa de esta categoría.</p><!-- /wp:paragraph --><!-- wp:button {"url":"/estetica-avanzada/"} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/estetica-avanzada/">Ver categoría</a></div><!-- /wp:button --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-treatment-card"} --><div class="wp-block-column ce-image-card ce-treatment-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/treatments/tecnologia-medica.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/treatments/tecnologia-medica.webp" alt="Tecnología médica" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Tecnología médica</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa de esta categoría.</p><!-- /wp:paragraph --><!-- wp:button {"url":"/tecnologia-medica/"} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/tecnologia-medica/">Ver categoría</a></div><!-- /wp:button --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-treatment-card"} --><div class="wp-block-column ce-image-card ce-treatment-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/treatments/medicina-estetica-facial.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/treatments/medicina-estetica-facial.webp" alt="Medicina estética facial" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Medicina estética facial</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa de esta categoría.</p><!-- /wp:paragraph --><!-- wp:button {"url":"/medicina-estetica-facial/"} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/medicina-estetica-facial/">Ver categoría</a></div><!-- /wp:button --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-treatment-card"} --><div class="wp-block-column ce-image-card ce-treatment-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/treatments/regeneracion-calidad-piel.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/treatments/regeneracion-calidad-piel.webp" alt="Regeneración y calidad de la piel" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Regeneración y calidad de la piel</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa de esta categoría.</p><!-- /wp:paragraph --><!-- wp:button {"url":"/regeneracion-calidad-piel/"} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/regeneracion-calidad-piel/">Ver categoría</a></div><!-- /wp:button --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-treatment-card"} --><div class="wp-block-column ce-image-card ce-treatment-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/treatments/medicina-estetica-corporal.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/treatments/medicina-estetica-corporal.webp" alt="Medicina estética corporal" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Medicina estética corporal</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa de esta categoría.</p><!-- /wp:paragraph --><!-- wp:button {"url":"/medicina-estetica-corporal/"} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/medicina-estetica-corporal/">Ver categoría</a></div><!-- /wp:button --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-treatment-card"} --><div class="wp-block-column ce-image-card ce-treatment-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/treatments/tricologia-medicina-capilar.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/treatments/tricologia-medicina-capilar.webp" alt="Tricología y medicina capilar" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Tricología y medicina capilar</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción informativa de esta categoría.</p><!-- /wp:paragraph --><!-- wp:button {"url":"/tricologia-medicina-capilar/"} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/tricologia-medicina-capilar/">Ver categoría</a></div><!-- /wp:button --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ce-home-recommendation","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-home-recommendation">
<!-- wp:group {"className":"ce-home-recommendation__image","layout":{"type":"default"}} --><div class="wp-block-group ce-home-recommendation__image"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/banner-texture-desktop.webp","sizeSlug":"full","linkDestination":"none","className":"ce-theme-image"} --><figure class="wp-block-image size-full ce-theme-image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/banner-texture-desktop.webp" alt="" /></figure><!-- /wp:image --></div><!-- /wp:group -->
<!-- wp:group {"className":"ce-home-recommendation__content","layout":{"type":"constrained"}} --><div class="wp-block-group ce-home-recommendation__content"><!-- wp:paragraph {"className":"ce-eyebrow"} --><p class="ce-eyebrow">[Pendiente de confirmar] Acompañamiento</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Recomendación médica</h2><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Explicar cómo se orienta a cada persona antes de recomendar un tratamiento, pendiente de revisión clínica.</p><!-- /wp:paragraph --><!-- wp:button {"className":"ce-button ce-button--solid","url":"/contacto/"} --><div class="wp-block-button ce-button ce-button--solid"><a class="wp-block-button__link wp-element-button" href="/contacto/">Agendar valoración</a></div><!-- /wp:button --></div><!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ce-home-section ce-home-section--technologies","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-home-section ce-home-section--technologies">
<!-- wp:group {"className":"ce-container","layout":{"type":"constrained"}} --><div class="wp-block-group ce-container"><!-- wp:group {"className":"ce-section-heading ce-section-heading--split","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} --><div class="wp-block-group ce-section-heading ce-section-heading--split"><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Tecnologías</h2><!-- /wp:heading --><!-- wp:button {"className":"ce-section-heading__action","url":"/tecnologia-medica/"} --><div class="wp-block-button ce-section-heading__action"><a class="wp-block-button__link wp-element-button" href="/tecnologia-medica/">Ver tecnologías</a></div><!-- /wp:button --></div><!-- /wp:group -->
<!-- wp:columns {"className":"ce-carousel__track"} --><div class="wp-block-columns ce-carousel__track">
<!-- wp:column {"className":"ce-image-card ce-technology-card"} --><div class="wp-block-column ce-image-card ce-technology-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/technologies/ultraformer-mpt.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/technologies/ultraformer-mpt.webp" alt="[Pendiente de confirmar] Tecnología médica" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tecnología 1</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción y uso aprobado.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-technology-card"} --><div class="wp-block-column ce-image-card ce-technology-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/technologies/laser-co2-smartx-punto.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/technologies/laser-co2-smartx-punto.webp" alt="[Pendiente de confirmar] Tecnología médica" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tecnología 2</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción y uso aprobado.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-technology-card"} --><div class="wp-block-column ce-image-card ce-technology-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/technologies/ipl-stellar-m22.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/technologies/ipl-stellar-m22.webp" alt="[Pendiente de confirmar] Tecnología médica" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tecnología 3</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción y uso aprobado.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-technology-card"} --><div class="wp-block-column ce-image-card ce-technology-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/technologies/nanopore.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/technologies/nanopore.webp" alt="[Pendiente de confirmar] Tecnología médica" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tecnología 4</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción y uso aprobado.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-image-card ce-technology-card"} --><div class="wp-block-column ce-image-card ce-technology-card"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/technologies/presoterapia.webp","sizeSlug":"large","linkDestination":"none","className":"ce-image-card__image"} --><figure class="wp-block-image size-large ce-image-card__image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/technologies/presoterapia.webp" alt="[Pendiente de confirmar] Tecnología médica" /></figure><!-- /wp:image --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">[Pendiente de confirmar] Tecnología 5</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Descripción y uso aprobado.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div><!-- /wp:columns --></div><!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ce-home-about","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-home-about">
<!-- wp:group {"className":"ce-home-about__media","layout":{"type":"default"}} --><div class="wp-block-group ce-home-about__media"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/about-desktop.webp","sizeSlug":"full","linkDestination":"none","className":"ce-theme-image"} --><figure class="wp-block-image size-full ce-theme-image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/about-desktop.webp" alt="[Pendiente de confirmar] Imagen de la clínica" /></figure><!-- /wp:image --></div><!-- /wp:group -->
<!-- wp:group {"className":"ce-home-about__content","layout":{"type":"constrained"}} --><div class="wp-block-group ce-home-about__content"><!-- wp:paragraph {"className":"ce-eyebrow"} --><p class="ce-eyebrow">[Pendiente de confirmar] La clínica</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Conoce Clínica Eterna</h2><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Presentación de la clínica, filosofía, equipo e instalaciones, con información comprobada y aprobada.</p><!-- /wp:paragraph --><!-- wp:button {"className":"ce-button ce-button--solid","url":"/sobre-nosotros/"} --><div class="wp-block-button ce-button ce-button--solid"><a class="wp-block-button__link wp-element-button" href="/sobre-nosotros/">Descubre más</a></div><!-- /wp:button --></div><!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ce-home-skinlab","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-home-skinlab">
<!-- wp:group {"className":"ce-home-skinlab__image","layout":{"type":"default"}} --><div class="wp-block-group ce-home-skinlab__image"><!-- wp:image {"url":"/wp-content/themes/clinica-eterna/assets/images/home/skinlab-desktop.webp","sizeSlug":"full","linkDestination":"none","className":"ce-theme-image"} --><figure class="wp-block-image size-full ce-theme-image"><img src="/wp-content/themes/clinica-eterna/assets/images/home/skinlab-desktop.webp" alt="" /></figure><!-- /wp:image --></div><!-- /wp:group -->
<!-- wp:group {"className":"ce-home-skinlab__content","layout":{"type":"constrained"}} --><div class="wp-block-group ce-home-skinlab__content"><!-- wp:paragraph {"className":"ce-eyebrow"} --><p class="ce-eyebrow">[Pendiente de confirmar] Skin Lab</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Skin Lab</h2><!-- /wp:heading --><!-- wp:paragraph --><p>[Pendiente de confirmar] Explicar qué es Skin Lab, qué ofrece y cuál será su destino definitivo.</p><!-- /wp:paragraph --><!-- wp:button {"className":"ce-button ce-button--outline","url":"/contacto/"} --><div class="wp-block-button ce-button ce-button--outline"><a class="wp-block-button__link wp-element-button" href="/contacto/">Visita Eterna Skin Lab</a></div><!-- /wp:button --></div><!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ce-home-valuation","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ce-home-valuation">
<!-- wp:paragraph {"className":"ce-eyebrow"} --><p class="ce-eyebrow">[Pendiente de confirmar] Primera consulta</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">¿No sabes qué tratamiento necesitas?</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>[Pendiente de confirmar] Texto de orientación para explicar el siguiente paso sin prometer resultados.</p><!-- /wp:paragraph -->
<!-- wp:button {"className":"ce-button ce-button--solid","url":"/contacto/"} --><div class="wp-block-button ce-button ce-button--solid"><a class="wp-block-button__link wp-element-button" href="/contacto/">Pedir cita de valoración</a></div><!-- /wp:button -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ce-home-testimonials","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ce-home-testimonials">
<!-- wp:group {"className":"ce-container","layout":{"type":"constrained"}} --><div class="wp-block-group ce-container"><!-- wp:group {"className":"ce-section-heading","layout":{"type":"constrained"}} --><div class="wp-block-group ce-section-heading"><!-- wp:paragraph {"className":"ce-eyebrow"} --><p class="ce-eyebrow">[Pendiente de aprobar]</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Valoraciones</h2><!-- /wp:heading --></div><!-- /wp:group -->
<!-- wp:columns {"className":"ce-testimonial-grid"} --><div class="wp-block-columns ce-testimonial-grid">
<!-- wp:column {"className":"ce-testimonial-card"} --><div class="wp-block-column ce-testimonial-card"><!-- wp:quote --><blockquote class="wp-block-quote"><p>[Pendiente de aprobar] Testimonio de paciente, con autorización para publicar.</p><cite>[Pendiente de confirmar] Autor</cite></blockquote><!-- /wp:quote --></div><!-- /wp:column -->
<!-- wp:column {"className":"ce-testimonial-card"} --><div class="wp-block-column ce-testimonial-card"><!-- wp:quote --><blockquote class="wp-block-quote"><p>[Pendiente de aprobar] Testimonio de paciente, con autorización para publicar.</p><cite>[Pendiente de confirmar] Autor</cite></blockquote><!-- /wp:quote --></div><!-- /wp:column -->
</div><!-- /wp:columns --></div><!-- /wp:group -->
</div>
<!-- /wp:group -->
BLOCKS;

add_post_meta( $page_id, '_ce_home_seed_backup_v1', wp_slash( $page->post_content ), true );
wp_save_post_revision( $page_id );
$updated = wp_update_post(
	wp_slash(
		array(
			'ID'           => $page_id,
			'post_content' => $content,
		)
	),
	true
);

if ( is_wp_error( $updated ) ) {
	fwrite( STDERR, $updated->get_error_message() . "\n" );
	exit( 1 );
}

echo "Bloques de Inicio cargados en la página {$page_id}.\n";
echo 'Bloques detectados: ' . count( parse_blocks( $content ) ) . "\n";
