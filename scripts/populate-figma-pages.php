<?php
/**
 * Carga el contenido editorial de los frames Figma marcados con ✅.
 *
 * Uso local:
 *   docker compose exec -T wordpress php -f /dev/stdin -- --v3 < scripts/populate-figma-pages.php
 *   docker compose exec -T wordpress php -f /dev/stdin -- --home-only < scripts/populate-figma-pages.php
 *
 * El contenido se guarda en WordPress y queda editable en Gutenberg.
 * --v4 importa el nuevo catálogo, FAQ, legales y blog.
 * --v3 actualiza las seis páginas revisadas. --home-only limita la carga a Inicio.
 * --apply habilita escritura; --force permite sustituir contenido seleccionado.
 * Los contenidos nuevos se crean como borrador; --publish-new permite publicarlos.
 *
 * @package ClinicaEterna
 */

if ( 'cli' !== PHP_SAPI ) { http_response_code( 403 ); exit; }
if ( in_array( '--dry-run', $argv, true ) || ! in_array( '--apply', $argv, true ) ) {
	fwrite( STDOUT, "Vista previa: no se modificará WordPress. Modos: --v3, --v4, --home-only o --bootstrap. Añade --apply para ejecutar; --force solo reemplaza contenido editorial explícitamente seleccionado. Los menús y widgets existentes siempre se conservan.\n" );
	exit( 0 );
}
if ( ! array_intersect( array( '--v3', '--v4', '--home-only', '--bootstrap' ), $argv ) ) {
	fwrite( STDERR, "Selecciona un modo explícito. No se aplicó ningún cambio.\n" ); exit( 2 );
}

require_once '/var/www/html/wp-load.php';

$force = in_array( '--force', $argv, true );

function ce_figma_block( $name, $attributes = array(), $inner = '' ) {
	$json = $attributes ? ' ' . serialize_block_attributes( $attributes ) : '';
	return "<!-- wp:{$name}{$json} -->\n{$inner}\n<!-- /wp:{$name} -->";
}

function ce_figma_buttons( $inner, $class = '' ) {
	$attrs = $class ? array( 'className' => $class ) : array();
	return ce_figma_block( 'buttons', $attrs, '<div class="wp-block-buttons' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">' . $inner . '</div>' );
}

function ce_figma_group( $class, $inner, $attributes = array() ) {
	$attributes['className'] = trim( ( $attributes['className'] ?? '' ) . ' ' . $class );
	$classes = trim( str_replace( ' ', ' ', $attributes['className'] ) );
	if ( isset( $attributes['align'] ) && 'full' === $attributes['align'] ) {
		$classes = 'alignfull ' . $classes;
	}
	return ce_figma_block( 'group', $attributes, '<div class="wp-block-group ' . esc_attr( $classes ) . '">' . $inner . '</div>' );
}

function ce_figma_heading( $text, $level = 2, $class = '' ) {
	$attrs = array( 'level' => $level );
	if ( $class ) {
		$attrs['className'] = $class;
	}
	return ce_figma_block( 'heading', $attrs, '<h' . (int) $level . ' class="wp-block-heading' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">' . esc_html( $text ) . '</h' . (int) $level . '>' );
}

function ce_figma_paragraph( $text, $class = '' ) {
	$attrs = $class ? array( 'className' => $class ) : array();
	return ce_figma_block( 'paragraph', $attrs, '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . esc_html( $text ) . '</p>' );
}

function ce_figma_rich_paragraph( $html, $class = '' ) {
	$attrs = $class ? array( 'className' => $class ) : array();
	return ce_figma_block( 'paragraph', $attrs, '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . $html . '</p>' );
}

function ce_figma_button( $text, $url, $class = '' ) {
	$attrs = array( 'url' => $url );
	if ( $class ) {
		$attrs['className'] = $class;
	}
	return ce_figma_block( 'button', $attrs, '<div class="wp-block-button' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a></div>' );
}

function ce_figma_image( $src, $alt, $class = '', $mobile_src = '' ) {
	$images = array();
	$images[] = ce_figma_block(
		'image',
		array(
			'url'             => $src,
			'sizeSlug'       => 'full',
			'linkDestination' => 'none',
			'className'      => trim( 'ce-theme-image ' . $class . ( $mobile_src ? ' ce-desktop-only' : '' ) ),
		),
		'<figure class="wp-block-image size-full ce-theme-image ' . esc_attr( trim( $class . ( $mobile_src ? ' ce-desktop-only' : '' ) ) ) . '"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" /></figure>'
	);
	if ( $mobile_src ) {
		$images[] = ce_figma_block(
			'image',
			array(
				'url'             => $mobile_src,
				'sizeSlug'       => 'full',
				'linkDestination' => 'none',
				'className'      => trim( 'ce-theme-image ' . $class . ' ce-mobile-only' ),
			),
			'<figure class="wp-block-image size-full ce-theme-image ' . esc_attr( trim( $class . ' ce-mobile-only' ) ) . '"><img src="' . esc_url( $mobile_src ) . '" alt="' . esc_attr( $alt ) . '" /></figure>'
		);
	}
	return implode( "\n", $images );
}

function ce_figma_columns( $items, $class = '' ) {
	$inner = '';
	foreach ( $items as $item ) {
		$item_class = isset( $item['class'] ) ? $item['class'] : '';
		$inner .= ce_figma_block(
			'column',
			array( 'className' => $item_class ),
			'<div class="wp-block-column ' . esc_attr( $item_class ) . '">' . $item['content'] . '</div>'
		);
	}
	return ce_figma_block( 'columns', $class ? array( 'className' => $class ) : array(), '<div class="wp-block-columns' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">' . $inner . '</div>' );
}

function ce_figma_html( $html ) {
	return ce_figma_block( 'html', array(), $html );
}

function ce_figma_carousel_controls( $previous, $next ) {
	return ce_figma_html(
		'<div class="ce-carousel__controls"><button type="button" data-ce-carousel-action="prev" aria-label="' . esc_attr( $previous ) . '">←</button>' .
		'<button type="button" data-ce-carousel-action="next" aria-label="' . esc_attr( $next ) . '">→</button></div>'
	);
}

function ce_figma_card( $image, $label, $href = '', $class = 'ce-image-card ce-carousel__item' ) {
	$title = $href ? '<a href="' . esc_url( $href ) . '">' . esc_html( $label ) . '</a>' : esc_html( $label );
	return ce_figma_group(
		$class,
		ce_figma_image( $image, $label, 'ce-image-card__image' ) .
		ce_figma_block( 'heading', array( 'level' => 3 ), '<h3 class="wp-block-heading">' . $title . '</h3>' )
	);
}

function ce_figma_testimonials( $carousel = false ) {
	$items = array(
		array(
			'quote' => 'De la Dra. Patricia Correa destacaría tanto su profesionalidad como el trato humano. Se preocupó por el paciente y le aconsejó en todo momento el tratamiento más adecuado a su situación y a sus objetivos.',
			'name'  => 'Albert Medina',
		),
		array(
			'quote' => 'Muy profesional y preparada, nunca había estado tan feliz con los resultados de mis tratamientos, sin duda un excelente médico, apasionado en su área y una cordial atención.',
			'name'  => 'Adriana Jiménez',
		),
	);
	$columns = array();
	foreach ( $items as $item ) {
		$quote = ce_figma_paragraph( $item['quote'] ) . ce_figma_paragraph( '★★★★★', 'ce-testimonial-card__rating' );
		$content = ce_figma_block( 'quote', array(), '<blockquote class="wp-block-quote">' . $quote . '<cite>' . esc_html( $item['name'] ) . '</cite></blockquote>' );
		$columns[] = array( 'class' => $carousel ? 'ce-testimonial-card ce-carousel__item' : 'ce-testimonial-card', 'content' => $content );
	}

	$heading = ce_figma_group( 'ce-section-heading', ce_figma_heading( 'Valoraciones', 2, $carousel ? 'screen-reader-text' : '' ) );
	$grid = ce_figma_columns( $columns, 'ce-testimonial-grid' );
	if ( $carousel ) {
		$grid = ce_figma_group(
			'ce-carousel',
			ce_figma_group( 'ce-carousel__viewport', $grid ) .
			ce_figma_carousel_controls( 'Valoración anterior', 'Siguiente valoración' )
		);
	}

	return ce_figma_group( 'ce-home-testimonials', ce_figma_group( 'ce-container', $heading . $grid ) );
}

function ce_home_content() {
	$root = '';
	$root .= ce_figma_group(
		'ce-home-hero',
		ce_figma_group( 'ce-home-hero__image', ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/hero-desktop.webp', 'Imagen de una consulta de medicina estética', 'ce-theme-image', '/wp-content/themes/clinica-eterna/assets/images/home/hero-mobile.webp' ) ) .
		ce_figma_group( 'ce-home-hero__shade', '' ) .
		ce_figma_group(
			'ce-home-hero__inner',
			ce_figma_group(
				'ce-home-hero__copy',
				ce_figma_heading( 'ETERNA by DRA. PATRICIA CORREA', 1 ) .
				ce_figma_paragraph( 'Medicina estética avanzada en Manresa', 'ce-home-hero__lead' ) .
				ce_figma_buttons(
					ce_figma_button( 'Pide cita', '/contacto/', 'ce-button ce-button--outline' ) .
					ce_figma_button( 'Descubre los tratamientos', '/tratamientos/', 'ce-button ce-button--outline' ),
					'ce-home-hero__actions'
				)
			)
		)
	);

	$objectives = array(
		array( 'arrugas.webp', 'Arrugas y líneas de expresión' ),
		array( 'volumen-armonizacion.webp', 'Volumen y armonización facial' ),
		array( 'flacidez.webp', 'Flacidez y pérdida de firmeza' ),
		array( 'calidad-luminosidad-piel.webp', 'Calidad y luminosidad de la piel' ),
		array( 'acne-marcas-textura.webp', 'Acné, marcas y textura' ),
		array( 'manchas.webp', 'Manchas' ),
		array( 'bruxismo.webp', 'Bruxismo' ),
		array( 'celulitis.webp', 'Celulitis' ),
		array( 'gluteos.webp', 'Glúteos' ),
		array( 'caida-fortalecimiento-capilar.webp', 'Caída y fortalecimiento capilar' ),
		array( 'sudoracion.webp', 'Sudoración' ),
		array( 'rejuvenecimiento-manos-escote.webp', 'Rejuvenecimiento de manos y escote' ),
	);
	$objective_cards = '';
	foreach ( $objectives as $objective ) {
		$objective_cards .= ce_figma_card( '/wp-content/themes/clinica-eterna/assets/images/home/objectives/' . $objective[0], $objective[1] );
	}
	$root .= ce_figma_group(
		'ce-home-section ce-home-section--objectives',
		ce_figma_group(
			'ce-container',
			ce_figma_group(
				'ce-section-heading ce-section-heading--split',
				ce_figma_heading( '¿Qué quieres mejorar?', 2 ) .
				ce_figma_buttons( ce_figma_button( 'Ver objetivos', '/objetivos/', 'ce-section-heading__action' ) )
			) .
			ce_figma_group(
				'ce-carousel',
				ce_figma_group( 'ce-carousel__viewport', ce_figma_group( 'ce-carousel__track', $objective_cards ) ) .
				ce_figma_carousel_controls( 'Objetivo anterior', 'Siguiente objetivo' )
			)
		)
	);

	$treatments = array(
		array( 'estetica-avanzada.webp', 'Estética avanzada', '/estetica-avanzada/' ),
		array( 'tecnologia-medica.webp', 'Tecnología médica', '/tecnologia-medica/' ),
		array( 'medicina-estetica-facial.webp', 'Medicina estética facial', '/medicina-estetica-facial/' ),
		array( 'regeneracion-calidad-piel.webp', 'Regeneración y calidad de la piel', '/regeneracion-calidad-piel/' ),
		array( 'medicina-estetica-corporal.webp', 'Medicina estética corporal', '/medicina-estetica-corporal/' ),
		array( 'tricologia-medicina-capilar.webp', 'Tricología y medicina capilar', '/tricologia-medicina-capilar/' ),
	);
	$treatment_columns = array();
	foreach ( $treatments as $treatment ) {
		$treatment_columns[] = array(
			'class'   => 'ce-image-card ce-treatment-card',
			'content' => ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/treatments/' . $treatment[0], $treatment[1], 'ce-image-card__image' ) .
				ce_figma_block( 'heading', array( 'level' => 3 ), '<h3 class="wp-block-heading"><a href="' . esc_url( $treatment[2] ) . '">' . esc_html( $treatment[1] ) . '</a></h3>' ),
		);
	}
	$root .= ce_figma_group(
		'ce-home-section ce-home-section--treatments',
		ce_figma_group(
			'ce-container',
			ce_figma_group(
				'ce-section-heading ce-section-heading--split',
				ce_figma_heading( 'Tratamientos', 2 ) .
				ce_figma_buttons( ce_figma_button( 'Ver tratamientos', '/tratamientos/', 'ce-section-heading__action' ) )
			) .
			ce_figma_columns( $treatment_columns, 'ce-treatment-grid' )
		)
	);

	$root .= ce_figma_group(
		'ce-home-recommendation',
		ce_figma_group( 'ce-home-recommendation__image', ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/banner-texture-desktop.webp', '', 'ce-theme-image', '/wp-content/themes/clinica-eterna/assets/images/home/banner-texture-mobile.webp' ) ) .
		ce_figma_group(
			'ce-home-recommendation__content',
			ce_figma_heading( 'Recomendación médica', 2, 'screen-reader-text' ) .
			ce_figma_paragraph( 'Antes de recomendarte un tratamiento, realizamos una valoración médica para conocer tu caso y escuchar qué te gustaría mejorar. A partir de ese diagnóstico, te orientamos sobre las opciones más adecuadas para ti, con una atención personalizada desde la primera visita.' ) .
			ce_figma_buttons( ce_figma_button( 'Agendar valoración', '/contacto/', 'ce-button ce-button--solid' ) )
		)
	);

	$technology_items = array(
		array( 'ultraformer-mpt.webp', 'Ultraformer MPT' ),
		array( 'laser-co2-smartx-punto.webp', 'Láser CO2 SmartX de punto' ),
		array( 'ipl-stellar-m22.webp', 'IPL Stellar M22' ),
		array( 'nanopore.webp', 'Nanopore' ),
		array( 'presoterapia.webp', 'Presoterapia' ),
	);
	$technology_cards = '';
	foreach ( $technology_items as $technology ) {
		$technology_cards .= ce_figma_card( '/wp-content/themes/clinica-eterna/assets/images/home/technologies/' . $technology[0], $technology[1], '', 'ce-image-card ce-technology-card ce-carousel__item' );
	}
	$root .= ce_figma_group(
		'ce-home-section ce-home-section--technologies',
		ce_figma_group(
			'ce-container',
			ce_figma_group(
				'ce-section-heading ce-section-heading--split',
				ce_figma_heading( 'Tecnologías', 2 ) .
				ce_figma_buttons( ce_figma_button( 'Ver tecnologías', '/tecnologia-medica/', 'ce-section-heading__action' ) )
			) .
			ce_figma_group(
				'ce-carousel',
				ce_figma_group( 'ce-carousel__viewport', ce_figma_group( 'ce-carousel__track', $technology_cards ) ) .
				ce_figma_carousel_controls( 'Tecnología anterior', 'Siguiente tecnología' )
			)
		)
	);

	$root .= ce_figma_group(
		'ce-home-about',
		ce_figma_group( 'ce-home-about__media', ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/about-desktop.webp', 'Dra. Patricia Correa', 'ce-theme-image', '/wp-content/themes/clinica-eterna/assets/images/home/about-mobile.webp' ) ) .
		ce_figma_group(
			'ce-home-about__content',
			ce_figma_heading( 'Conoce a la Dra. Patricia Correa', 2 ) .
			ce_figma_paragraph( 'Al frente de ETERNA está la Dra. Patricia Correa, con una manera de entender la medicina estética que empieza por escuchar. Su propósito es conocer las necesidades y expectativas de cada persona para orientar cada caso con criterio, cercanía y naturalidad.' ) .
			ce_figma_buttons( ce_figma_button( 'Descubre más', '/sobre-nosotros/', 'ce-button ce-button--solid' ) )
		)
	);

	$root .= ce_figma_group(
		'ce-home-skinlab',
		ce_figma_group( 'ce-home-skinlab__image', ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/skinlab-desktop.webp', 'Eterna Skin Lab', 'ce-theme-image', '/wp-content/themes/clinica-eterna/assets/images/home/skinlab-mobile.webp' ) ) .
		ce_figma_group(
			'ce-home-skinlab__content',
			ce_figma_heading( 'Eterna Skin Lab', 2, 'screen-reader-text' ) .
			ce_figma_paragraph( 'El cuidado de tu piel continúa en casa con una selección de dermocosmética.' ) .
			ce_figma_buttons( ce_figma_button( 'Visita Eterna Skin Lab', '/contacto/', 'ce-button ce-button--outline' ) )
		)
	);
	$root .= ce_figma_group(
		'ce-home-valuation',
		ce_figma_heading( '¿No sabes qué tratamiento necesitas?', 2 ) .
		ce_figma_paragraph( 'Cuéntanos qué te preocupa y te orientaremos sobre las opciones más adecuadas para ti.' ) .
		ce_figma_buttons( ce_figma_button( 'Pedir cita de valoración', '/contacto/', 'ce-button ce-button--solid' ) )
	);
	$root .= ce_figma_testimonials( true );

	return "<!-- clinica-eterna-figma-content v1 -->\n" . $root;
}

function ce_about_content() {
	$values = array(
		array( 'Escucha', 'Dedicamos tiempo a conocer tus inquietudes y necesidades antes de recomendarte un tratamiento.' ),
		array( 'Criterio', 'Cada propuesta parte de una valoración médica y se adapta a las necesidades de cada paciente.' ),
		array( 'Naturalidad', 'Buscamos resultados equilibrados que respeten tus rasgos y tu expresión.' ),
		array( 'Claridad', 'Te explicamos las opciones, sus límites y sus cuidados para que puedas decidir con tranquilidad.' ),
	);
	$value_columns = array();
	foreach ( $values as $value ) {
		$value_columns[] = array( 'class' => 'ce-figma-value-card', 'content' => ce_figma_heading( $value[0], 3 ) . ce_figma_paragraph( $value[1] ) );
	}
	$process = array(
		array( 'estetica-avanzada.webp', '01. Valoración', 'Escuchamos tus inquietudes, conocemos tus antecedentes y hablamos sobre lo que quieres mejorar.' ),
		array( 'medicina-estetica-facial.webp', '02. Diagnóstico', 'Evaluamos tu caso para explicarte las opciones y resolver tus dudas con claridad.' ),
		array( 'tecnologia-medica.webp', '03. Tratamiento y seguimiento', 'Diseñamos un plan adaptado a ti y te acompañamos durante el proceso.' ),
	);
	$process_columns = array();
	foreach ( $process as $step ) {
		$process_columns[] = array(
			'class'   => 'ce-figma-process-card ce-image-card',
			'content' => ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/treatments/' . $step[0], $step[1], 'ce-image-card__image' ) .
				ce_figma_html( '<div class="ce-image-card__shade" aria-hidden="true"></div>' ) .
				ce_figma_group( 'ce-figma-process-card__copy', ce_figma_heading( $step[1], 3 ) . ce_figma_paragraph( $step[2] ) ),
		);
	}
	return "<!-- clinica-eterna-figma-content v1 -->\n" .
		ce_figma_group( 'ce-figma-about-hero', ce_figma_group( 'ce-figma-about-hero__image', ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/hero-desktop.webp', 'Consulta de medicina estética', 'ce-theme-image', '/wp-content/themes/clinica-eterna/assets/images/home/hero-mobile.webp' ) ) . ce_figma_group( 'ce-figma-about-hero__copy', ce_figma_heading( 'La medicina estética empieza por escucharte', 1 ) . ce_figma_button( 'Agenda tu valoración', '/contacto/', 'ce-button ce-button--outline' ) ) ) .
		ce_figma_columns( array( array( 'class' => 'ce-figma-split__media', 'content' => ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/about-desktop.webp', 'Dra. Patricia Correa', 'ce-theme-image', '/wp-content/themes/clinica-eterna/assets/images/home/about-mobile.webp' ) ), array( 'class' => 'ce-figma-split__copy', 'content' => ce_figma_heading( 'Dra. Patricia Correa', 2 ) . ce_figma_paragraph( 'La Dra. Patricia Correa está al frente de ETERNA, su clínica de medicina estética en Manresa. Su forma de trabajar comienza por conocer a cada paciente, entender qué le preocupa y valorar qué opciones pueden encajar mejor en su caso.' ) . ce_figma_paragraph( 'Antes de recomendar un tratamiento, necesito entender a la persona que tengo delante.', 'ce-figma-quote' ) . ce_figma_button( 'Pide cita', '/contacto/', 'ce-button ce-button--solid' ) ) ), 'ce-figma-split ce-figma-split--founder' ) .
		ce_figma_group( 'ce-figma-values', ce_figma_heading( 'Nuestra forma de entender la medicina estética', 2 ) . ce_figma_paragraph( 'En ETERNA creemos en una medicina estética que respeta la individualidad de cada persona. Una forma de trabajar basada en la escucha, el criterio médico y las decisiones compartidas con el paciente.' ) . ce_figma_columns( $value_columns, 'ce-figma-value-grid' ) ) .
		ce_figma_columns( array( array( 'class' => 'ce-figma-split__copy', 'content' => ce_figma_heading( 'Un espacio para cuidarte', 2 ) . ce_figma_paragraph( 'En Manresa, ETERNA reúne medicina estética avanzada, tecnología médica y una atención pensada para que te sientas en confianza desde el primer momento. Te explicamos cada recorrido con calma y te acompañamos para que puedas decidir entre diferentes opciones.' ) . ce_figma_button( 'Ver tratamientos', '/tratamientos/', 'ce-button ce-button--solid' ) ), array( 'class' => 'ce-figma-split__media', 'content' => ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/skinlab-desktop.webp', 'Espacio de la clínica', 'ce-theme-image' ) ) ), 'ce-figma-split ce-figma-split--space' ) .
		ce_figma_group( 'ce-figma-process', ce_figma_heading( 'Proceso', 2 ) . ce_figma_columns( $process_columns, 'ce-figma-process-grid' ) . ce_figma_button( 'Agenda tu valoración', '/contacto/', 'ce-button ce-button--solid' ) ) .
		ce_figma_testimonials() .
		ce_figma_columns( array( array( 'class' => 'ce-figma-split__media', 'content' => ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/skinlab-desktop.webp', 'Productos de Eterna Skin Lab', 'ce-theme-image' ) ), array( 'class' => 'ce-figma-split__copy', 'content' => ce_figma_heading( 'Continúa tu cuidado en casa', 2 ) . ce_figma_paragraph( 'Tu rutina diaria también forma parte del cuidado de la piel. En ETERNA Skin Lab encontrarás una selección de productos dermocosméticos para atender las distintas necesidades de tu piel y complementar tu cuidado en casa.' ) . ce_figma_button( 'Ver productos', '/contacto/', 'ce-button ce-button--solid' ) ) ), 'ce-figma-split ce-figma-split--products' );
}

function ce_figma_contact_map_url() {
	// Ficha compartida de la clínica: https://maps.app.goo.gl/AUcYb2YHMXPPwe4e8
	return 'https://www.google.com/maps?cid=1174485466460919778&hl=es&output=embed';
}

function ce_figma_contact_map() {
	return '<div class="ce-figma-map"><iframe title="Mapa de ETERNA Medicina Estética y Regenerativa en Manresa" src="' .
		esc_url( ce_figma_contact_map_url() ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>';
}

function ce_contact_content() {
	$contact_html = '<strong>ETERNA Medicina Estética y Regenerativa<br>by Dra. Patricia Correa</strong><br><br>' .
		'<a class="ce-contact-detail-link ce-contact-detail-link--phone" href="tel:+34601887005" aria-label="Llamar al +34 601 887 005">+34 601 887 005</a><br>' .
		'<a class="ce-contact-detail-link ce-contact-detail-link--whatsapp" href="https://wa.me/34601887005" aria-label="WhatsApp: +34 601 887 005">+34 601 887 005</a><br>' .
		'<a class="ce-contact-detail-link ce-contact-detail-link--email" href="mailto:info@eternamedicinaestetica.com">info@eternamedicinaestetica.com</a><br>' .
		'<a class="ce-contact-detail-link ce-contact-detail-link--location" href="https://maps.app.goo.gl/AUcYb2YHMXPPwe4e8">Passeig de Pere III, 57B Entresuelo 2ª, 08242 Manresa, Barcelona</a>';
	$schedule_html = '<strong>Lunes:</strong> 10:00–14:30<br><strong>Martes:</strong> 10:00–14:30 | 15:00–19:30<br><strong>Miércoles:</strong> 10:00–18:00<br><strong>Jueves:</strong> 10:00–19:30<br><strong>Viernes:</strong> 10:00–14:00<br><strong>Sábado y Domingo:</strong> Cerrado';
	$map = ce_figma_contact_map();
	return "<!-- clinica-eterna-figma-content v1 -->\n" .
		ce_figma_group( 'ce-figma-contact-hero', ce_figma_group( 'ce-figma-contact-hero__image', ce_figma_image( '/wp-content/themes/clinica-eterna/assets/images/home/hero-desktop.webp', 'Consulta de ETERNA en Manresa', 'ce-theme-image', '/wp-content/themes/clinica-eterna/assets/images/home/hero-mobile.webp' ) ) . ce_figma_group( 'ce-figma-contact-hero__copy', ce_figma_paragraph( 'Cuéntanos qué quieres mejorar y empieza con una valoración médica personalizada con la Dra. Patricia Correa.', 'ce-figma-contact-hero__lead' ) . ce_figma_button( 'Agenda tu cita', '/contacto/', 'ce-button ce-button--outline' ) ) ) .
		ce_figma_columns( array( array( 'class' => 'ce-figma-contact-copy', 'content' => ce_figma_heading( 'Encuéntranos en Manresa', 2 ) . ce_figma_paragraph( 'Te esperamos en ETERNA, nuestra clínica de medicina estética y regenerativa en Manresa, situada en el Passeig de Pere III. Si quieres solicitar una cita, consultar nuestros horarios o resolver cualquier duda antes de tu visita, puedes contactar con nosotros por teléfono o WhatsApp.' ) . ce_figma_rich_paragraph( $contact_html, 'ce-contact-data' ) . ce_figma_rich_paragraph( $schedule_html, 'ce-contact-schedule' ) ), array( 'class' => 'ce-figma-contact-map', 'content' => ce_figma_html( $map ) ) ), 'ce-figma-contact-information' ) .
		ce_figma_group( 'ce-figma-contact-cta', ce_figma_heading( '¿Empezamos?', 2 ) . ce_figma_paragraph( 'Tu primera visita empieza aquí. Agenda una valoración con la Dra. Patricia Correa para conocer tu caso y descubrir qué opciones pueden ser adecuadas para ti.' ) . ce_figma_button( 'Agendar cita', '/contacto/', 'ce-button ce-button--outline' ) );
}

function ce_figma_v3_image( $path, $alt, $class = '', $mobile = '' ) {
	$base = '/wp-content/themes/clinica-eterna/assets/images/figma-v3/';
	return ce_figma_image( $base . $path . '.webp', $alt, $class, $mobile ? $base . $mobile . '.webp' : '' );
}

function ce_figma_v3_cta( $label, $url, $variant = 'solid' ) {
	return ce_figma_buttons( ce_figma_button( $label, $url, 'ce-button ce-button--' . $variant ) );
}

function ce_figma_v3_hero( $title, $images, $lead = '' ) {
	$copy = ce_figma_heading( $title, 1 );
	if ( $lead ) {
		$copy .= ce_figma_group(
			'ce-v3-hero__actions',
			ce_figma_paragraph( $lead ) . ce_figma_v3_cta( 'Pide tu cita de valoración', '/contacto/', 'outline' )
		);
	}
	return ce_figma_group(
		'ce-v3-hero',
		ce_figma_group( 'ce-v3-hero__media', $images ) . ce_figma_group( 'ce-v3-hero__copy', $copy )
	);
}

function ce_figma_v3_banner( $title, $description, $images, $mobile_copy = array(), $class = '' ) {
	$desktop_class = $mobile_copy ? 'ce-desktop-only' : '';
	$copy          = ce_figma_heading( $title, 2, $desktop_class ) . ce_figma_paragraph( $description, $desktop_class );
	if ( $mobile_copy ) {
		$copy .= ce_figma_heading( $mobile_copy[0], 2, 'ce-mobile-only' ) . ce_figma_paragraph( $mobile_copy[1], 'ce-mobile-only' );
		$copy .= ce_figma_buttons( ce_figma_button( 'Agenda tu valoración', '/contacto/', 'ce-button ce-button--outline' ), 'ce-desktop-only' );
		$copy .= ce_figma_buttons( ce_figma_button( 'Pide tu cita de valoración', '/contacto/', 'ce-button ce-button--outline' ), 'ce-mobile-only' );
	} else {
		$copy .= ce_figma_v3_cta( 'Pide tu cita de valoración', '/contacto/', 'outline' );
	}
	return ce_figma_group(
		trim( 'ce-v3-banner ' . $class ),
		ce_figma_group( 'ce-v3-banner__media', $images ) .
		ce_figma_group( 'ce-v3-banner__copy', $copy )
	);
}

function ce_figma_v3_treatments() {
	$categories = array(
		array( 'estetica-avanzada', 'Estética avanzada', 'El cuidado de la piel comienza por entender lo que necesita. Nuestros tratamientos de estética avanzada combinan limpieza profunda, exfoliación y protocolos personalizados para mejorar su aspecto, textura e hidratación. Desde rituales faciales hasta tratamientos con microneedling, elegimos cada procedimiento según el estado de tu piel y tus objetivos, buscando un cuidado adaptado a ti.' ),
		array( 'tecnologia-medica', 'Tecnología médica', 'La tecnología médica permite abordar diferentes necesidades de la piel y del cuerpo mediante procedimientos adaptados a cada caso. En ETERNA contamos con equipos como Ultraformer MPT, láser CO2 e IPL Stellar M22. Tras una valoración individual, seleccionamos la tecnología más adecuada según tus necesidades, las características de tu piel y los resultados que buscamos conseguir.' ),
		array( 'medicina-estetica-facial', 'Medicina estética facial', 'Los tratamientos de medicina estética facial permiten armonizar los rasgos, suavizar las arrugas y atender los cambios del rostro respetando su expresión. En ETERNA trabajamos con procedimientos como el ácido hialurónico y la neuromodulación, siempre desde una valoración médica individualizada. Buscamos resultados equilibrados, teniendo en cuenta tus características y aquello que deseas mejorar.' ),
		array( 'regeneracion-calidad-piel', 'Regeneración y calidad de la piel', 'Cada piel cambia con el tiempo y tiene necesidades distintas. Nuestros tratamientos de medicina estética regenerativa se orientan a mejorar aspectos como la firmeza, la textura y la hidratación cutánea. Trabajamos con técnicas como la bioestimulación de colágeno, los skinboosters o los polinucleótidos, seleccionando cada procedimiento según las características y necesidades de tu piel.' ),
		array( 'medicina-estetica-corporal', 'Medicina estética corporal', 'Los tratamientos de medicina estética corporal permiten atender necesidades como la celulitis, los cambios de volumen, la sudoración excesiva o el envejecimiento de determinadas zonas. Desde la mesoterapia corporal hasta el rejuvenecimiento de manos y escote, la Dra. Patricia Correa estudia cada caso para recomendar opciones adaptadas a tus características, objetivos y expectativas.' ),
		array( 'tricologia-medicina-capilar', 'Tricología y medicina capilar', 'Ante la caída del cabello o los cambios en su densidad, el primer paso es conocer qué está ocurriendo. A través de una valoración individualizada, estudiamos las necesidades capilares de cada paciente y planteamos opciones como la mesoterapia capilar o los tratamientos con factores de crecimiento, siempre según las características de cada caso.' ),
	);
	$content = ce_figma_v3_hero(
		'Descubre el tratamiento adecuado para ti',
		ce_figma_v3_image( 'treatments/hero-desktop', 'Tratamiento facial en ETERNA', '', 'treatments/hero-mobile' ),
		'Cada piel y cada persona tienen necesidades diferentes. ¿No lo tienes claro?'
	);
	foreach ( $categories as $index => list( $slug, $title, $description ) ) {
		$row = array(
			array( 'class' => 'ce-v3-treatment__media', 'content' => ce_figma_v3_image( 'treatments/' . $slug . '-desktop', '', '', 'treatments/' . $slug . '-mobile' ) ),
			array( 'class' => 'ce-v3-treatment__copy', 'content' => ce_figma_heading( $title ) . ce_figma_paragraph( $description ) . ce_figma_v3_cta( 'Ver tratamientos', '/' . $slug . '/' ) ),
		);
		$content .= ce_figma_columns( $row, 'ce-v3-treatment' . ( $index % 2 ? ' ce-v3-treatment--reverse' : '' ) );
	}
	return $content . ce_figma_v3_banner(
		'¿Necesitas orientación?',
		'La Dra. Patricia Correa valorará tu caso para ayudarte a encontrar el tratamiento más adecuado para ti.',
		ce_figma_v3_image( 'treatments/banner-textura-desktop', '', '', 'treatments/banner-textura-mobile' ),
		array( 'Valoremos tu caso de manera personalizada', 'Cuéntanos qué quieres mejorar y durante la valoración estudiaremos qué opciones tienen sentido para ti.' )
	);
}

function ce_figma_v3_cards( $cards, $button, $prefix = '' ) {
	$items = '';
	foreach ( $cards as $index => list( $file, $title, $paragraphs, $url ) ) {
		$image = $prefix ? ce_figma_image( $prefix . $file . '.webp', '', 'ce-image-card__image' ) :
			ce_figma_v3_image( 'objectives/' . $file, '', 'ce-image-card__image' );
		$copy = '';
		foreach ( $paragraphs as $paragraph ) {
			$copy .= ce_figma_paragraph( $paragraph );
		}
		$detail_class = 'ce-v3-card__details' . ( 0 < $index && 3 > $index ? ' ce-v3-card__details--desktop-open' : '' );
		$details = ce_figma_block(
			'details',
			array( 'className' => $detail_class, 'showContent' => 0 === $index ),
			'<details class="wp-block-details ' . esc_attr( $detail_class ) . '"' . ( 0 === $index ? ' open' : '' ) . '><summary>Saber más</summary>' . $copy .
			ce_figma_v3_cta( $button, $url ) . '</details>'
		);
		$items .= ce_figma_group( 'ce-v3-card', ce_figma_group( 'ce-image-card', $image . ce_figma_heading( $title, 2 ) ) . $details );
	}
	return ce_figma_group( 'ce-v3-cards', $items );
}

function ce_figma_v3_objectives() {
	$cards = array(
		array( 'arrugas-lineas-expresion', 'Arrugas y líneas de expresión', array( 'Las arrugas de la frente, el entrecejo o las patas de gallo pueden hacerse más visibles con el paso del tiempo. Estas líneas aparecen por la repetición de gestos faciales y los cambios naturales de la piel.', 'Si buscas un tratamiento para suavizar las arrugas de expresión, en ETERNA valoramos opciones como la neuromodulación. La Dra. Patricia Correa estudia tus rasgos y necesidades para recomendar un procedimiento que respete la expresividad de tu rostro.' ), '/medicina-estetica-facial/' ),
		array( 'volumen-armonizacion-facial', 'Volumen y armonización facial', array( 'La pérdida de volumen en los pómulos o los cambios en el contorno del rostro pueden modificar las proporciones faciales. También es posible que quieras definir zonas como los labios, el mentón o la línea mandibular.', 'Los tratamientos de armonización facial con ácido hialurónico pueden ayudar a recuperar volumen o realzar determinados rasgos. En ETERNA estudiamos las características de tu rostro para buscar resultados proporcionados y acordes con tu expresión natural.' ), '/medicina-estetica-facial/' ),
		array( 'flacidez-perdida-firmeza', 'Flacidez y pérdida de firmeza', array( 'Con el paso de los años, la piel puede perder elasticidad y firmeza, haciendo que el óvalo facial y otras zonas del rostro se vean menos definidos.', 'Si buscas tratamientos para reafirmar la piel y mejorar la flacidez facial, en ETERNA contamos con opciones como Ultraformer MPT y la bioestimulación de colágeno. Tras una valoración médica, estudiamos qué procedimiento puede ser adecuado según el estado de tu piel y tus objetivos.' ), '/regeneracion-calidad-piel/' ),
		array( 'calidad-luminosidad-hidratacion-piel', 'Calidad de la piel, luminosidad e hidratación', array( 'En la valoración revisamos la textura, la hidratación y la luminosidad de tu piel para orientar el cuidado que necesita.' ), '/regeneracion-calidad-piel/' ),
		array( 'acne-marcas-textura', 'Acné, marcas y textura irregular', array( 'Valoramos el estado de la piel y las características de las marcas para plantear opciones adaptadas a tu caso.' ), '/regeneracion-calidad-piel/' ),
		array( 'rejuvenecimiento-manos-escote', 'Rejuvenecimiento de manos y escote', array( 'La valoración permite revisar la textura y el aspecto de la piel de las manos y el escote.' ), '/medicina-estetica-corporal/' ),
		array( 'manchas', 'Manchas', array( 'Estudiamos el tipo de mancha y las características de tu piel para valorar qué opciones tienen sentido para ti.' ), '/tecnologia-medica/' ),
		array( 'celulitis-remodelacion-corporal', 'Celulitis y remodelación corporal', array( 'Comentamos tus objetivos y las características de la zona que quieres tratar durante la valoración.' ), '/medicina-estetica-corporal/' ),
		array( 'volumen-corporal-aumento-gluteos', 'Volumen corporal (aumento de glúteos)', array( 'Durante la consulta revisamos tus objetivos y las opciones de medicina estética corporal que pueden encajar en tu caso.' ), '/medicina-estetica-corporal/' ),
		array( 'sudoracion-excesiva', 'Sudoración excesiva', array( 'En consulta valoramos dónde se presenta la sudoración y cómo afecta a tu día a día.' ), '/medicina-estetica-corporal/' ),
		array( 'caida-fortalecimiento-capilar', 'Caída y fortalecimiento capilar', array( 'El primer paso es estudiar los cambios en la densidad del cabello y las necesidades del cuero cabelludo.' ), '/tricologia-medicina-capilar/' ),
		array( 'bruxismo-tension-mandibular', 'Bruxismo y tensión mandibular', array( 'La Dra. Patricia Correa puede valorar la tensión mandibular y orientarte durante la consulta.' ), '/contacto/' ),
	);
	return ce_figma_v3_hero( '¿Qué te gustaría mejorar?', ce_figma_v3_image( 'objectives/hero-desktop', '', '', 'objectives/hero-mobile' ), '¿No lo tienes claro?' ) .
		ce_figma_v3_cards( $cards, 'Ver tratamiento' ) .
		ce_figma_v3_banner(
			'No necesitas saber cuál es el tratamiento ideal para ti',
			'Cuéntanos qué quieres mejorar. Durante la valoración, la Dra. Patricia Correa estudiará tu caso y te explicará qué opciones tienen sentido para ti.',
			ce_figma_v3_image( 'objectives/textura-desktop', '', '', 'objectives/textura-mobile' )
		);
}

function ce_figma_v3_technology() {
	$cards = array(
		array( 'ultraformer-mpt', 'Ultraformer MPT', array( 'Si notas pérdida de firmeza en el rostro, el cuello o el óvalo facial, Ultraformer MPT es un tratamiento con ultrasonidos focalizados de alta intensidad (HIFU) que actúa a diferentes profundidades de la piel.', 'Su tecnología busca estimular la remodelación del colágeno y mejorar progresivamente la firmeza y definición facial sin cirugía. En ETERNA valoramos el grado de flacidez y las características de cada zona para determinar si este tratamiento es adecuado para ti.' ), '/contacto/' ),
		array( 'laser-co2-smartx-punto', 'Láser CO2 SmartXide Punto', array( 'Las cicatrices de acné, las arrugas y la textura irregular pueden mejorar con tratamientos de renovación cutánea. El láser CO2 fraccionado SmartXide Punto actúa sobre zonas microscópicas de la piel para estimular sus procesos de reparación y remodelación.', 'Este tratamiento de rejuvenecimiento facial permite abordar determinadas cicatrices, líneas de expresión y signos de fotoenvejecimiento.' ), '/contacto/' ),
		array( 'ipl-stellar-m22', 'IPL Stellar M22', array( 'Las manchas solares, las rojeces y las pequeñas lesiones vasculares pueden alterar el tono uniforme de la piel. La tecnología de luz pulsada intensa (IPL) Stellar M22 permite tratar determinadas alteraciones pigmentarias y vasculares mediante procedimientos de fotorejuvenecimiento facial.' ), '/contacto/' ),
		array( 'nanopore', 'Nanopore', array( 'En la valoración revisamos el estado y las características de tu piel para decidir si este procedimiento encaja en tu caso.' ), '/contacto/' ),
		array( 'presoterapia', 'Presoterapia', array( 'Consulta con la clínica para conocer en qué consiste la presoterapia y valorar si se ajusta a tus necesidades.' ), '/contacto/' ),
	);
	$home = '/wp-content/themes/clinica-eterna/assets/images/home/';
	return ce_figma_v3_hero( 'Tecnología médica', ce_figma_v3_image( 'treatments/tecnologia-medica-desktop', '', '', 'treatments/tecnologia-medica-mobile' ) ) .
		ce_figma_v3_cards( $cards, 'Pedir cita', $home . 'technologies/' ) .
		ce_figma_v3_banner(
			'No necesitas saber cuál es el tratamiento para ti',
			'Cuéntanos qué quieres mejorar. Durante la valoración, la Dra. Patricia Correa estudiará tu caso y te explicará qué opciones tienen sentido para ti.',
			ce_figma_image( $home . 'skinlab-desktop.webp', '', '', $home . 'skinlab-mobile.webp' )
		);
}

/**
 * Permite al importador guardar únicamente el iframe de la clínica.
 */
function ce_figma_allow_contact_map( $allowed, $context ) {
	if ( 'post' === $context ) {
		$allowed['iframe'] = array(
			'title'          => true,
			'src'            => array(
				'value_callback' => static function ( $value ) {
					return ce_figma_contact_map_url() === html_entity_decode( $value, ENT_QUOTES, 'UTF-8' );
				},
			),
			'loading'        => true,
			'referrerpolicy' => true,
		);
	}
	return $allowed;
}

function ce_figma_save_page_content( $page, $content ) {
	if ( $content === $page->post_content ) { return $page->ID; }
	add_post_meta( $page->ID, '_ce_generator_content_backup_v1', wp_slash( $page->post_content ), true );
	wp_save_post_revision( $page->ID );
	$is_contact = 'contacto' === $page->post_name;
	if ( $is_contact ) {
		add_filter( 'wp_kses_allowed_html', 'ce_figma_allow_contact_map', 10, 2 );
	}

	try {
		return wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $content ) ), true );
	} finally {
		if ( $is_contact ) {
			remove_filter( 'wp_kses_allowed_html', 'ce_figma_allow_contact_map', 10 );
		}
	}
}

/**
 * Sustituye las fotos de los bloques existentes conservando el contenido editorial.
 */
function ce_figma_v3_refresh_images( $blocks, $sources ) {
	foreach ( $blocks as &$block ) {
		$classes = explode( ' ', $block['attrs']['className'] ?? '' );
		foreach ( $classes as $class ) {
			if ( isset( $sources[ $class ] ) && false !== strpos( serialize_block( $block ), '/images/home/' ) ) {
				$images = parse_blocks( call_user_func_array( 'ce_figma_v3_image', $sources[ $class ] ) );
				$images = array_values( array_filter( $images, static function ( $image ) { return 'core/image' === $image['blockName']; } ) );
				// Conserva títulos y textos cuando la imagen forma parte de una tarjeta.
				$children = array_values( array_filter( $block['innerBlocks'], static function ( $child ) { return 'core/image' !== $child['blockName']; } ) );
				$block['innerBlocks'] = array_merge( $images, $children );
				$tag = 'core/column' === $block['blockName'] ? 'wp-block-column' : 'wp-block-group';
				$block['innerContent'] = array_merge(
					array( '<div class="' . $tag . ' ' . esc_attr( $block['attrs']['className'] ) . '">' ),
					array_fill( 0, count( $block['innerBlocks'] ), null ),
					array( '</div>' )
				);
				continue 2;
			}
		}
		if ( $block['innerBlocks'] ) {
			$block['innerBlocks'] = ce_figma_v3_refresh_images( $block['innerBlocks'], $sources );
		}
	}
	unset( $block );
	return $blocks;
}

function ce_figma_v3_refresh( $slug, $content ) {
	if ( 'sobre-nosotros' === $slug ) {
		$sources['ce-figma-about-hero__image'] = array( 'about/hero-desktop', 'Consulta de medicina estética en ETERNA', '', 'about/hero-mobile' );
		$content = strtr(
			$content,
			array(
				ce_figma_heading( 'La medicina estética empieza por escucharte', 1 ) . ce_figma_button( 'Agenda tu valoración', '/contacto/', 'ce-button ce-button--outline' ) =>
					ce_figma_heading( 'La medicina estética empieza por escucharte', 1 ) .
					ce_figma_buttons( ce_figma_button( 'Agenda tu valoración', '/contacto/', 'ce-button ce-button--outline' ), 'ce-desktop-only' ) .
					ce_figma_buttons( ce_figma_button( 'Descubre más', '#dra-patricia-correa', 'ce-button ce-button--outline' ), 'ce-mobile-only' ),
				ce_figma_heading( 'Dra. Patricia Correa', 2 ) =>
					ce_figma_block( 'heading', array( 'level' => 2 ), '<h2 class="wp-block-heading" id="dra-patricia-correa">Dra. Patricia Correa</h2>' ),
				'La Dra. Patricia Correa está al frente de ETERNA, su clínica de medicina estética en Manresa. Su forma de trabajar comienza por conocer a cada paciente, entender qué le preocupa y valorar qué opciones pueden encajar mejor en su caso.' =>
					'La Dra. Patricia Correa está al frente de ETERNA, su clínica de medicina estética en Manresa. Su forma de trabajar comienza por conocer a cada paciente, entender qué le preocupa y valorar qué opciones pueden ayudarle. Combina la medicina estética facial, la tecnología médica y los tratamientos capilares con una atención cercana y adaptada a cada caso.',
				'Te explicamos cada recorrido con calma y te acompañamos para que puedas decidir entre diferentes opciones.' =>
					'Un espacio donde cada tratamiento parte de una valoración individual, con tiempo para resolver dudas y conocer las diferentes opciones. Queremos que entiendas qué hacemos, por qué lo recomendamos y qué puedes esperar de cada procedimiento.',
				'Escuchamos tus inquietudes, conocemos tus antecedentes y hablamos sobre lo que quieres mejorar.' =>
					'Escuchamos tus inquietudes, conocemos tus antecedentes y hablamos sobre lo que te gustaría mejorar. Es el momento de plantear tus dudas y explicar tus expectativas.',
				'Evaluamos tu caso para explicarte las opciones y resolver tus dudas con claridad.' =>
					'Evaluamos tu caso para identificar tus necesidades y determinar qué opciones de medicina estética pueden ser adecuadas para ti, siempre desde un criterio médico individualizado.',
				'Diseñamos un plan adaptado a ti y te acompañamos durante el proceso.' =>
					'Diseñamos un plan adaptado a ti. Te explicamos el procedimiento, los cuidados posteriores y realizamos el seguimiento necesario durante tu tratamiento.',
			)
		);
	} elseif ( 'contacto' === $slug ) {
		$sources['ce-figma-contact-hero__image'] = array( 'contact/hero-desktop', 'Valoración con una tableta en ETERNA', '', 'contact/hero-mobile' );
	} else {
		return $content;
	}
	$blocks = ce_figma_v3_refresh_images( parse_blocks( $content ), $sources );
	if ( 'sobre-nosotros' === $slug ) {
		$photos = array(
			'ce-figma-split--founder'   => array( 'doctora', 'Dra. Patricia Correa' ),
			'ce-figma-split--space'     => array( 'tratamiento', 'Tratamiento facial en la clínica' ),
			'ce-figma-split--products'  => array( 'skinlab-ecommerce-producto', 'Productos de Eterna Skin Lab' ),
		);
		foreach ( $blocks as &$block ) {
			$classes = explode( ' ', $block['attrs']['className'] ?? '' );
			foreach ( $photos as $class => list( $photo, $alt ) ) {
				if ( in_array( $class, $classes, true ) ) {
					$block['innerBlocks'] = ce_figma_v3_refresh_images(
						$block['innerBlocks'],
						array( 'ce-figma-split__media' => array( 'about/' . $photo . '-desktop', $alt, '', 'about/' . $photo . '-mobile' ) )
					);
				}
			}
			if ( in_array( 'ce-figma-process', $classes, true ) ) {
				$files = array( 'estetica-avanzada' => 'valoracion', 'medicina-estetica-facial' => 'diagnostico', 'tecnologia-medica' => 'tratamiento-seguimiento' );
				$serialized = serialize_block( $block );
				foreach ( $files as $previous => $file ) {
					$serialized = str_replace( '/images/home/treatments/' . $previous . '.webp', '/images/figma-v3/about/proceso-' . $file . '.webp', $serialized );
				}
				$block = parse_blocks( $serialized )[0];
			}
		}
		unset( $block );
	}
	return serialize_blocks( $blocks );
}

function ce_figma_import_v3() {
	$pages = array(
		'inicio'            => 'ce_home_content',
		'sobre-nosotros'    => 'ce_about_content',
		'contacto'          => 'ce_contact_content',
		'tratamientos'      => 'ce_figma_v3_treatments',
		'objetivos'         => 'ce_figma_v3_objectives',
		'tecnologia-medica' => 'ce_figma_v3_technology',
	);
	$updates = array();
	foreach ( $pages as $slug => $generate ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page ) {
			fwrite( STDERR, "Falta la página {$slug}.\n" );
			return false;
		}
		$content = trim( $page->post_content ) ? $page->post_content : $generate();
		$updates[ $slug ] = array( $page, ce_figma_v3_refresh( $slug, $content ) );
	}
	foreach ( $updates as $slug => list( $page, $content ) ) {
		if ( $content === $page->post_content ) {
			echo "{$slug}: ya actualizado.\n";
			continue;
		}
		$result = ce_figma_save_page_content( $page, $content );
		if ( is_wp_error( $result ) ) {
			fwrite( STDERR, $result->get_error_message() . "\n" );
			return false;
		}
		echo "{$slug}: contenido actualizado.\n";
	}
	return true;
}

function ce_figma_update_page( $slug, $content, $label ) {
	global $force;

	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( ! $page ) {
		fwrite( STDERR, "No se encontró la página {$label}.\n" );
		return false;
	}
	if ( trim( (string) $page->post_content ) && ! $force ) {
		fwrite( STDERR, "Se omite {$label}: ya tiene contenido. Usa --force para sustituirlo.\n" );
		return false;
	}
	$updated = ce_figma_save_page_content( $page, $content );
	if ( is_wp_error( $updated ) ) {
		fwrite( STDERR, $updated->get_error_message() . "\n" );
		return false;
	}
	echo "{$label}: contenido cargado en la página {$page->ID}.\n";
	return true;
}

function ce_figma_page_url( $slug, $fallback ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	return $page ? get_permalink( $page ) : home_url( $fallback );
}

function ce_figma_get_or_create_menu( $name ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		return (int) $menu->term_id;
	}
	$created = wp_create_nav_menu( $name );
	return is_wp_error( $created ) ? 0 : (int) $created;
}

function ce_figma_replace_menu_items( $menu_id, $items ) {
	if ( ! $menu_id ) {
		return false;
	}
	if ( wp_get_nav_menu_items( $menu_id ) ) { return true; } // Preserve edited and translated menus.
	foreach ( $items as $position => $item ) {
		$result = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => $item['title'],
				'menu-item-url'    => $item['url'],
				'menu-item-status' => 'publish',
				'menu-item-position' => $position + 1,
			)
		);
		if ( is_wp_error( $result ) ) {
			return false;
		}
	}
	return true;
}

function ce_figma_configure_navigation() {
	$primary_id = ce_figma_get_or_create_menu( 'Menú principal Figma v2' );
	$cta_id     = ce_figma_get_or_create_menu( 'CTA reserva Figma v2' );
	$primary_ok = ce_figma_replace_menu_items(
		$primary_id,
		array(
			array( 'title' => 'Tratamientos', 'url' => ce_figma_page_url( 'tratamientos', '/tratamientos/' ) ),
			array( 'title' => 'Objetivos', 'url' => ce_figma_page_url( 'objetivos', '/objetivos/' ) ),
			array( 'title' => 'About', 'url' => ce_figma_page_url( 'sobre-nosotros', '/sobre-nosotros/' ) ),
			array( 'title' => 'Blog', 'url' => ce_figma_page_url( 'blog', '/blog/' ) ),
			array( 'title' => 'Eterna Skin Lab', 'url' => clinica_eterna_skinlab_url() ),
		)
	);
	$cta_ok = ce_figma_replace_menu_items(
		$cta_id,
		array( array( 'title' => 'Reserva cita', 'url' => ce_figma_page_url( 'contacto', '/contacto/' ) ) )
	);
	$locations = get_nav_menu_locations();
	$locations['primary']     = $locations['primary'] ?? $primary_id;
	$locations['header_cta']  = $locations['header_cta'] ?? $cta_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return $primary_ok && $cta_ok;
}

function ce_figma_footer_list( $items ) {
	return '<ul><li>' . implode( '</li><li>', $items ) . '</li></ul>';
}

function ce_figma_footer_widgets() {
	return array(
		'footer-contacto' => array(
			'Contacto',
			'<p>ETERNA Medicina Estética y Regenerativa<br>by Dra. Patricia Correa</p>' .
			'<p><a href="https://maps.app.goo.gl/AUcYb2YHMXPPwe4e8">Passeig de Pere III, 57B</a>, Entresuelo 2ª<br>08242 Manresa, Barcelona</p>' .
			'<p><a href="tel:+34601887005">Tel.: 601 887 005</a><br><a href="mailto:info@eternamedicinaestetica.com">info@eternamedicinaestetica.com</a></p>' .
			'<p>Directora Médica:<br>Dra. Patricia Correa<br>Col. 53130</p>',
		),
		'footer-horario' => array(
			'Horario clínica',
			ce_figma_footer_list(
				array(
					'Lunes: 10:00–14:30',
					'Martes: 10:00–14:30 | 15:00–19:30',
					'Miércoles: 10:00–18:00',
					'Jueves: 10:00–19:30',
					'Viernes: 10:00–14:00',
					'Sábado: Cerrado',
					'Domingo: Cerrado',
				)
			),
		),
		'footer-servicios' => array(
			'Servicios',
			ce_figma_footer_list(
				array(
					'<a href="' . esc_url( ce_figma_page_url( 'tratamientos', '/tratamientos/' ) ) . '">Tratamientos</a>',
					'<a href="' . esc_url( ce_figma_page_url( 'objetivos', '/objetivos/' ) ) . '">Objetivos</a>',
					'<a href="' . esc_url( ce_figma_page_url( 'sobre-nosotros', '/sobre-nosotros/' ) ) . '">About</a>',
					'<a href="' . esc_url( ce_figma_page_url( 'blog', '/blog/' ) ) . '">Blog</a>',
					'<a href="' . esc_url( clinica_eterna_skinlab_url() ) . '">Eterna Skin Lab</a>',
				)
			),
		),
		'footer-legal' => array(
			'Información legal',
			ce_figma_footer_list(
				array(
					'<a href="' . esc_url( ce_figma_page_url( 'aviso-legal', '/aviso-legal/' ) ) . '">Aviso legal</a>',
					'<a href="' . esc_url( ce_figma_page_url( 'politica-privacidad', '/politica-privacidad/' ) ) . '">Política de privacidad</a>',
					'<a href="' . esc_url( ce_figma_page_url( 'politica-cookies', '/politica-cookies/' ) ) . '">Política de cookies</a>',
					'<a href="#">Términos y condiciones</a>',
					'<a href="' . esc_url( ce_figma_page_url( 'faqs', '/faqs/' ) ) . '">Preguntas frecuentes</a>',
				)
			),
		),
		'footer-redes' => array(
			'Síguenos',
			'<a href="#" aria-label="Instagram">Instagram</a><br><a href="#" aria-label="YouTube">YouTube</a><br><a href="#" aria-label="Facebook">Facebook</a>',
		),
		'footer-copyright' => array(
			'',
			'ETERNA Medicina Estética y Regenerativa © ' . gmdate( 'Y' ) . '. All rights reserved. / Diseño web Fuego Haus®',
		),
	);
}

function ce_figma_configure_footer() {
	$text_widgets = get_option( 'widget_text', array( '_multiwidget' => 1 ) );
	add_option( 'ce_generator_widget_text_backup_v1', $text_widgets, '', false );
	$sidebars     = get_option( 'sidebars_widgets', array() );
	$numeric_ids = array_filter( array_keys( $text_widgets ), 'is_int' );
	$next_id = $numeric_ids ? max( $numeric_ids ) + 1 : 1;
	$widget_ids   = array();

	foreach ( ce_figma_footer_widgets() as $sidebar => $widget ) {
		if ( ! empty( $sidebars[ $sidebar ] ) ) { continue; }
		$id = $next_id++;
		$text_widgets[ $id ] = array(
			// El template ya imprime el título de cada columna una sola vez.
			'title'  => '',
			'text'   => $widget[1],
			'filter' => false,
			'visual' => false,
		);
		$widget_ids[ $sidebar ] = 'text-' . $id;
		$sidebars[ $sidebar ] = array( $widget_ids[ $sidebar ] );
	}

	add_option( 'ce_generator_sidebars_backup_v1', get_option( 'sidebars_widgets', array() ), '', false );
	$sidebars['array_version'] = 3;
	update_option( 'widget_text', $text_widgets );
	update_option( 'sidebars_widgets', $sidebars );
	return true;
}

function ce_figma_v4_data() {
	return json_decode(
		<<<'JSON'
{
  "legal": {
    "notice": [
      [
        "p",
        "Última actualización: [FECHA DE PUBLICACIÓN]"
      ],
      [
        "h2",
        "1. Información general y datos identificativos"
      ],
      [
        "p",
        "En cumplimiento de lo establecido en el artículo lo de la Ley 34/2002. de 11 de julio, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa a los usuarios de los datos identificativos del titular de este sitio web."
      ],
      [
        "li",
        "Nombre comercial: ETERNA Medicina Estética y Regenerativa"
      ],
      [
        "li",
        "Titular / Razón social: [NOMBRE COMPLETO O RAZÓN SOCIAL]"
      ],
      [
        "li",
        "NIF 1 CIF: [NÚMERO] Domicilio profesional: Passeig de Pere III, 57B, Entresuelo 2.º, 08242 Manresa, Barcelona Teléfono de contacto: 601 887 005 Correo electrónico: info@eternamedicinaestetica.com Sitio web: www.eternamedicinaestetica.com Directora médica: Dra. Patricia Correa Número de colegiada y colegio profesional: [CONFIRMAR DATOS] Número de autorización o registro sanitario del centro: [NÚMERO, SI CORRESPONDE] Datos de inscripción registral de la entidad: [SI CORRESPONDE]"
      ],
      [
        "p",
        "En adelante, se denominará «ETERNA» al titular de este sitio web."
      ],
      [
        "h2",
        "2. Objeto y finalidad del sitio web"
      ],
      [
        "p",
        "El presente sitio web tiene como finalidad proporcionar información sobre ETERNA Medicina Estética y Regenerativa, sus profesionales, instalaciones, tratamientos y servicios relacionados con la medicina estética facial, corporal, regenerativa, capilar y otras especialidades ofrecidas por la clínica."
      ],
      [
        "p",
        "Asimismo, permite a los usuarios conocer los servicios disponibles, consultar información general y acceder a los canales habilitados para solicitar citas de valoración o contactar con el centro."
      ],
      [
        "p",
        "La información publicada tiene carácter general y divulgativo. Su contenido no constituye un diagnóstico médico individualizado ni sustituye una consulta con un profesional sanitario cualificado."
      ],
      [
        "h2",
        "3. Condiciones de acceso y utilización"
      ],
      [
        "p",
        "El acceso y la navegación por este sitio web atribuyen la condición de usuario e implican la aceptación de las condiciones recogidas en el presente aviso legal."
      ],
      [
        "p",
        "El usuario se compromete a utilizar la web de manera lícita, responsable y respetuosa con la legislación vigente, los derechos de terceros y las condiciones aquí establecidas."
      ],
      [
        "p",
        "Queda prohibida cualquier utilización del sitio web que pueda perjudicar su funcionamiento, comprometer su seguridad o vulnerar los derechos del titular o de terceros."
      ],
      [
        "p",
        "ETERNA podrá actualizar, modificar o retirar contenidos y funcionalidades del sitio web cuando resulte necesario, respetando en todo caso la normativa aplicable."
      ],
      [
        "h2",
        "4. Información médica y tratamientos"
      ],
      [
        "p",
        "Los contenidos relacionados con tratamientos, tecnologías, indicaciones y procedimientos médicos tienen una finalidad informativa."
      ],
      [
        "p",
        "Los resultados de los tratamientos pueden variar según las características individuales, el estado de salud, las necesidades y otros factores especficos de cada paciente."
      ],
      [
        "p",
        "La realización de cualquier procedimiento estará sujeta a una valoración médica previa, durante la cual se estudiarán sus indicaciones, posibles contraindicaciones, riesgos y alternativas."
      ],
      [
        "p",
        "La publicación de información sobre un tratamiento no implica que esté indicado para todas las personas ni garantiza resultados concretos."
      ],
      [
        "p",
        "La información de esta web no sustituye el consentimiento informado que corresponda obtener antes de una actuación sanitaria."
      ],
      [
        "h2",
        "5. Solicitud de citas y comunicaciones"
      ],
      [
        "p",
        "El sitio web puede incluir enlaces o herramientas que permitan solicitar información o una cita de valoración mediante teléfono, correo electrónico, WhatsApp u otros sistemas habilitados por la clínica."
      ],
      [
        "p",
        "El envío de una solicitud no implica necesariamente la confirmación de una cita. Esta quedará sujeta a la disponibilidad y confirmación del centro."
      ],
      [
        "p",
        "Las comunicaciones realizadas a través de estos canales se utilizarán para gestionar las consultas y solicitudes recibidas, de acuerdo con lo establecido en la Política de Privacidad."
      ],
      [
        "p",
        "Se recomienda no enviar información médica sensible, documentos clínicos o imágenes íntimas mediante canales de contacto generales, salvo que la clínica haya confirmado que el medio utilizado es adecuado y seguro para esa finalidad."
      ],
      [
        "h2",
        "6. Propiedad intelectual e industrial"
      ],
      [
        "p",
        "Los contenidos del sitio web, incluyendo textos, fotografías, imágenes, vídeos, logotipos, elementos gráficos, diseños, código y demás materiales, están protegidos por la normativa aplicable en materia de propiedad intelectual e industrial."
      ],
      [
        "p",
        "Dichos contenidos pertenecen a sus respectivos titulares y se utilizan con las autorizaciones o licencias correspondientes."
      ],
      [
        "p",
        "Queda prohibida su reproducción, distribución, transformación o utilización comercial sin la autorización previa del titular de los derechos, salvo en los supuestos legalmente permitidos."
      ],
      [
        "p",
        "El acceso a este sitio web no implica la cesión de ningún derecho de propiedad intelectual o industrial."
      ],
      [
        "h2",
        "7. Responsabilidad sobre los contenidos"
      ],
      [
        "p",
        "ETERNA procurará que la información publicada sea clara, correcta y esté actualizada."
      ],
      [
        "p",
        "No obstante, los contenidos pueden estar sujetos a modificaciones derivadas de la evolución de los procedimientos médicos, cambios en los servicios o actualizaciones de la información disponible."
      ],
      [
        "p",
        "La clínica no será responsable de los daños derivados del uso indebido del sitio web por parte de los usuarios, sin perjuicio de las responsabilidades que legalmente le correspondan."
      ],
      [
        "p",
        "Nada de lo dispuesto en este aviso legal limita los derechos de los consumidores, pacientes o usuarios reconocidos por la legislación vigente."
      ],
      [
        "h2",
        "8. Enlaces a páginas externas"
      ],
      [
        "p",
        "El sitio web puede contener enlaces a plataformas o servicios de terceros, entre ellos WhatsApp, servicios de localización, redes sociales y ETERNA Skin Lab."
      ],
      [
        "p",
        "Estos enlaces se facilitan para ampliar información o permitir el acceso a servicios externos."
      ],
      [
        "p",
        "AI acceder a dichas plataformas, el usuario quedará sujeto a sus propias condiciones de uso y políticas de privacidad."
      ],
      [
        "p",
        "ETERNA no controla los contenidos ni las prácticas de protección de datos de sitios web gestionados por terceros, sin perjuicio de las responsabilidades que legalmente puedan corresponderle."
      ],
      [
        "h2",
        "9. Protección de datos personales"
      ],
      [
        "p",
        "Los datos personales facilitados por los usuarios serán tratados conforme a lo establecido en el Reglamento General de Protección de Datos (RGPD), la Ley Orgánica 3/2018 de Protección de Datos Personales y garantía de los derechos digitales (LOPDGDD) y demás normativa aplicable."
      ],
      [
        "p",
        "La información relativa al tratamiento de datos personales, las finalidades, bases jurídicas y derechos de los usuarios puede consultarse en la Política de Privacidad de este sitio web."
      ],
      [
        "h2",
        "10. Política de cookies"
      ],
      [
        "p",
        "Este sitio web podrá utilizar cookies y tecnologías similares para permitir su funcionamiento, recordar preferencias y, cuando corresponda y exista consentimiento válido, realizar análisis de navegación o activar servicios adicionales."
      ],
      [
        "p",
        "El usuario encontrará información detallada sobre su utilización y las opciones de configuración en la Política de Cookies."
      ],
      [
        "h2",
        "11. Modificaciones del aviso legal"
      ],
      [
        "p",
        "ETERNA se reserva el derecho a modificar el presente aviso legal para adaptarlo a cambios normativos, técnicos, organizativos o relativos al funcionamiento del sitio web."
      ],
      [
        "p",
        "Las modificaciones estarán disponibles en esta misma página e incluirán la fecha de la última actualización."
      ],
      [
        "h2",
        "12. Legislación aplicable"
      ],
      [
        "p",
        "El presente aviso legal se rige por la legislación española y las disposiciones de la Unión Europea que resulten aplicables."
      ],
      [
        "p",
        "En caso de controversia, serán competentes los juzgados y tribunales que correspondan conforme a la normativa vigente, respetando los derechos de los consumidores y usuarios cuando resulten aplicables."
      ]
    ],
    "privacy": [
      [
        "p",
        "Última actualización: [FECHA DE PUBLICACIÓN]"
      ],
      [
        "h2",
        "1. Responsable del tratamiento"
      ],
      [
        "p",
        "En cumplimiento del Reglamento (UE) 2016/679, General de Protección de Datos (RGPD), y de la Ley Orgánica 3/2018, de Protección de Datos Personales y garantía de los derechos digitales (LOPDGDD), se informa a los usuarios sobre el tratamiento de sus datos personales."
      ],
      [
        "p",
        "El responsable del tratamiento de los datos recogidos a través de este sitio web es:"
      ],
      [
        "li",
        "Nombre comercial: ETERNA Medicina Estética y Regenerativa"
      ],
      [
        "li",
        "Responsable / Razón social: [NOMBRE COMPLETO O RAZÓN SOCIALI NIF / CIF: [NÚMERO]"
      ],
      [
        "li",
        "Dirección: Passeig de Pere III. 57B, Entresuelo 2.º, 08242 Manresa, Barcelona"
      ],
      [
        "li",
        "Correo electrónico: info@eternamedicinaestetica.com"
      ],
      [
        "li",
        "Teléfono: 601 887 005"
      ],
      [
        "li",
        "Delegado de Protección de Datos, cuando corresponda: [IDENTIFICACIÓN Y DATOS DE CONTACTO]"
      ],
      [
        "p",
        "En adelante, el responsable será denominado «ETERNA»."
      ],
      [
        "h2",
        "2. ¿Qué datos personales recogemos?"
      ],
      [
        "p",
        "ETERNA podrá tratar diferentes categorías de datos personales según la relación que mantenga cada usuario con la clínica y los servicios que solicite."
      ],
      [
        "p",
        "Entre ellos:"
      ],
      [
        "p",
        "Datos identificativos y de contacto:"
      ],
      [
        "p",
        "Nombre, apellidos, número de teléfono, correo electrónico y demás información necesaria para identificar al usuario y atender sus solicitudes."
      ],
      [
        "p",
        "Datos relacionados con consultas y citas:"
      ],
      [
        "p",
        "Tratamiento por el que se interesa el usuario, motivo general de la consulta, fecha de la cita, comunicaciones mantenidas con la clínica y datos necesarios para gestionar las reservas."
      ],
      [
        "p",
        "Datos relativos a la salud:"
      ],
      [
        "p",
        "Cuando resulte necesario para prestar asistencia sanitaria. podrán tratarse antecedentes médicos, información sobre el estado de salud, diagnósticos, tratamientos realizados, imágenes clínicas y otros datos necesarios para la valoración y el seguimiento médico."
      ],
      [
        "p",
        "Estos datos recibirán el tratamiento especialmente protegido que exige la normativa aplicable."
      ],
      [
        "p",
        "Datos técnicos y de navegación:"
      ],
      [
        "p",
        "Dirección IP, identificadores electrónicos, información sobre el navegador, dispositivo y otros datos obtenidos mediante tecnologías necesarias para el funcionamiento del sitio web o mediante cookies consentidas por el usuario."
      ],
      [
        "p",
        "La información recogida se limitará a los datos adecuados, pertinentes y necesarios para las finalidades correspondientes."
      ],
      [
        "h2",
        "3. Finalidades del tratamiento"
      ],
      [
        "p",
        "Los datos personales podrán utilizarse para las siguientes finalidades:"
      ],
      [
        "h3",
        "3.1. Atención de consultas y solicitudes de información"
      ],
      [
        "p",
        "Responder a las consultas recibidas mediante los canales de contacto habilitados, facilitar información sobre los servicios y atender las dudas de los usuarios."
      ],
      [
        "h3",
        "3.2. Gestión de citas y valoraciones médicas"
      ],
      [
        "p",
        "Tramitar solicitudes de cita, organizar la agenda, confirmar reservas y comunicar cambios o información relacionada con la atención solicitada."
      ],
      [
        "h3",
        "3.3. Prestación de asistencia sanitaria"
      ],
      [
        "p",
        "Cuando el usuario adquiere la condición de paciente, tratar los datos necesarios para realizar valoraciones, establecer diagnósticos, recomendar tratamientos, prestar asistencia médica y efectuar el seguimiento correspondiente."
      ],
      [
        "h3",
        "3.4. Gestión administrativa y obligaciones legales"
      ],
      [
        "p",
        "Gestionar la relación con los pacientes y cumplir las obligaciones legales, fiscales, sanitarias y administrativas que correspondan a la actividad de la clínica."
      ],
      [
        "h3",
        "3.5. Funcionamiento y seguridad del sitio web"
      ],
      [
        "p",
        "Garantizar el funcionamiento técnico de la página, prevenir accesos no autorizados y mantener la seguridad de los sistemas y servicios utilizados."
      ],
      [
        "h3",
        "3.6. Comunicaciones informativas y comerciales"
      ],
      [
        "p",
        "[INCLUIR ÚNICAMENTE SI LA CLíNlCA REALIZA ESTAS COMUNICACIONES]"
      ],
      [
        "p",
        "Enviar información sobre novedades, servicios. tratamientos o actividades de ETERNA cuando exista una base jurídica válida para ello, como el consentimiento del interesado o los supuestos legalmente permitidos."
      ],
      [
        "p",
        "El usuario podrá solicitar en cualquier momento dejar de recibir estas comunicaciones."
      ],
      [
        "h2",
        "4. Bases jurídicas del tratamiento"
      ],
      [
        "p",
        "ETERNA tratará los datos personales sobre las siguientes bases jurídicas, según la finalidad y las circunstancias de cada tratamiento:"
      ],
      [
        "p",
        "Atención de consultas y gestión de citas: aplicación de medidas precontractuales a solicitud del interesado, ejecución de la relación correspondiente o interés legítimo cuando resulte aplicable. conforme al artículo 6.1 del RGPD."
      ],
      [
        "p",
        "Prestación de asistencia sanitaria: ejecución de la relación asistencial y cumplimiento de las obligaciones legales aplicables, conforme al artículo 6.1 del RGPD. EI tratamiento de datos relativos a la salud se amparará, cuando corresponda, en el artículo 9.2.h del RGPD, relativo al diagnóstico médico, la asistencia y el tratamiento sanitario, sujeto a las garantías y obligaciones de confidencialidad correspondientes."
      ],
      [
        "p",
        "Gestión administrativa y cumplimiento normativo: cumplimiento de las obligaciones legales aplicables al responsable del tratamiento."
      ],
      [
        "p",
        "Comunicaciones comerciales: consentimiento del interesado o la base jurídica que resulte aplicable conforme al RGPD y a la normativa sobre comunicaciones electrónicas."
      ],
      [
        "p",
        "Cookies no necesarias: consentimiento del usuario, de acuerdo con la normativa vigente."
      ],
      [
        "p",
        "Si se solicita consentimiento para una finalidad concreta, este podrá retirarse en cualquier momento, sin que ello afecte a la licitud del tratamiento realizado anteriormente."
      ],
      [
        "h2",
        "5. Tratamiento de datos relativos a la salud"
      ],
      [
        "p",
        "Los datos relacionados con la salud tienen la consideración de categorías especiales de datos personales, conforme al artículo 9 del RGPD."
      ],
      [
        "p",
        "ETERNA tratará esta información exclusivamente cuando resulte necesario y exista una base jurídica adecuada, aplicando las medidas de confidencialidad y seguridad correspondientes."
      ],
      [
        "p",
        "El acceso a la información sanitaria estará limitado a los profesionales autorizados y al personal que deba intervenir en su gestión, dentro de las funciones que tenga asignadas y con las garantías legalmente exigibles."
      ],
      [
        "p",
        "Los datos clínicos no se utilizarán para campañas publicitarias, elaboración de perfiles comerciales o finalidades ajenas a la asistencia sanitaria sin una base jurídica específica que lo permita."
      ],
      [
        "p",
        "Se recomienda a los usuarios no facilitar información médica detallada, documentación clínica o fotografías relacionadas con su salud mediante formularios generales de contacto o canales no habilitados expresamente para ello."
      ],
      [
        "h2",
        "6. Comunicaciones por WhatsApp y otros servicios externos"
      ],
      [
        "p",
        "ETERNA puede ofrecer la posibilidad de contactar con la clínica mediante WhatsApp Business, teléfono, correo electrónico u otros canales de comunicación."
      ],
      [
        "p",
        "Cuando el usuario decida utilizar WhatsApp, sus comunicaciones estarán sujetas también a las condiciones y políticas de privacidad del proveedor de dicho servicio."
      ],
      [
        "p",
        "La clínica utilizará los datos recibidos para atender la consulta o gestionar la solicitud correspondiente."
      ],
      [
        "p",
        "Por motivos de confidencialidad, se recomienda utilizar los canales indicados por la clínica para el envío de documentación médica o información especialmente sensible."
      ],
      [
        "p",
        "[REVISAR CON EL EQUIPO LEGAL Y TÉCNICO LA CONFIGURACIÓN DE WHATSAPP BUSINESS, LOS PROVEEDORES IMPLICADOS Y SU USO PARA DATOS DE SALUD]."
      ],
      [
        "h2",
        "7. Plazos de conservación de los datos"
      ],
      [
        "p",
        "Los datos personales se conservarán durante el tiempo necesario para cumplir las finalidades para las que fueron recogidos y, posteriormente, durante los plazos exigidos por las obligaciones legales aplicables."
      ],
      [
        "p",
        "De manera general:"
      ],
      [
        "li",
        "Los datos de consultas y solicitudes de información se conservarán durante el tiempo necesario para responder y gestionar dichas solicitudes y, cuando proceda, atender posibles responsabilidades."
      ],
      [
        "li",
        "Los datos relativos a citas y servicios prestados se conservarán durante los plazos aplicables a la relación mantenida con el paciente."
      ],
      [
        "li",
        "La documentación clínica se conservará de acuerdo con la legislación sanitaria estatal y autonómica, atendiendo a los plazos específicos establecidos para los diferentes documentos y procesos asistenciales."
      ],
      [
        "li",
        "Los datos utilizados para comunicaciones comerciales se tratarán mientras exista una base jurídica válida y durante los plazos legalmente exigibles."
      ],
      [
        "li",
        "Los datos recogidos mediante cookies se conservarán durante los períodos indicados en la Política de Cookies."
      ],
      [
        "p",
        "Una vez finalizados los plazos correspondientes, los datos serón eliminados, anonimizados o bloqueados cuando legalmente proceda."
      ],
      [
        "h2",
        "8. Destinatarios de los datos personales"
      ],
      [
        "p",
        "Los datos personales podrán comunicarse a terceros cuando resulte necesario para prestar asistencia sanitaria, cumplir obligaciones legales o gestionar los servicios solicitados."
      ],
      [
        "p",
        "Entre los posibles destinatarios pueden encontrarse:"
      ],
      [
        "p",
        "Profesionales sanitarios y centros colaboradores. cuando exista una justificación asistencial y una base jurídica adecuada."
      ],
      [
        "li",
        "Administraciones públicas, autoridades sanitarias y organismos competentes, cuando exista obligación legal."
      ],
      [
        "li",
        "Proveedores tecnológicos que presten servicios a ETERNA, como alojamiento web, correo electrónico, gestión de citas, mantenimiento informático o herramientas de comunicación."
      ],
      [
        "p",
        "Los proveedores que actúen como encargados del tratamiento deberán ofrecer las garantías correspondientes y estar sujetos a los acuerdos de protección de datos exigidos por la normativa."
      ],
      [
        "p",
        "No se venderán los datos personales de los pacientes o usuarios a terceros."
      ],
      [
        "h2",
        "9. Transferencias internacionales de datos"
      ],
      [
        "p",
        "Determinados proveedores tecnológicos pueden implicar el tratamiento o acceso a datos personales desde países situados fuera del Espacio Económico Europeo."
      ],
      [
        "p",
        "[IDENTIFICAR LOS PROVEEDORES UTILIZADOS Y COMPLETAR LOS PAíSES Y GARANTíAS APLICABLES, SI EXISTEN TRANSFERENCIAS INTERNACIONALES]."
      ],
      [
        "h2",
        "10. Derechos de los usuarios"
      ],
      [
        "p",
        "Los usuarios podrán ejercer los derechos que les reconoce la normativa de protección de datos, entre ellos:"
      ],
      [
        "li",
        "Acceso a sus datos personales."
      ],
      [
        "li",
        "Rectificación de datos inexactos o incompletos."
      ],
      [
        "li",
        "Supresión de sus datos cuando proceda legalmente."
      ],
      [
        "li",
        "Limitación del tratamiento en los supuestos previstos."
      ],
      [
        "li",
        "Oposición al tratamiento cuando corresponda."
      ],
      [
        "li",
        "Portabilidad de los datos, en los casos en que resulte aplicable. Retirada del consentimiento para los tratamientos basados en él."
      ],
      [
        "li",
        "Derecho a no ser objeto de determinadas decisiones individuales automatizadas, cuando resulte aplicable."
      ],
      [
        "p",
        "Para ejercer estos derechos, el usuario podrá enviar una solicitud a:"
      ],
      [
        "p",
        "clinica@etemamedicinaestetica.com"
      ],
      [
        "p",
        "La clínica podrá solicitar información adicional cuando resulte necesaria para verificar la identidad de la persona solicitante."
      ],
      [
        "p",
        "El ejercicio de estos derechos estará sujeto a las condiciones y limitaciones previstas legalmente, especialmente en relación con la conservación obligatoria de documentación sanitaria."
      ],
      [
        "p",
        "Si el usuario considera que se han vulnerado sus derechos, podrá presentar una reclamación ante la Agencia Española de Protección de Datos (www.aepd.es)."
      ],
      [
        "h2",
        "11. Seguridad y confidencialidad"
      ],
      [
        "p",
        "ETERNA adoptará las medidas técnicas y organizativas adecuadas para proteger los datos personales frente a accesos no autorizados, pérdida, alteración, destrucción o divulgación indebida."
      ],
      [
        "p",
        "Estas medidas se establecerán teniendo en cuenta los riesgos asociados al tratamiento y la sensibilidad de la información, especialmente en relación con los datos de salud."
      ],
      [
        "p",
        "El personal y los colaboradores que accedan a datos personales estarán sujetos a las obligaciones de confidencialidad que correspondan."
      ],
      [
        "h2",
        "12. Datos de menores de edad"
      ],
      [
        "p",
        "Cuando los servicios sanitarios se presten a menores de edad. el tratamiento de sus datos personales y la prestación asistencial se realizarán conforme a la legislación aplicable, teniendo en cuenta la edad, la capacidad de decisión y los supuestos en los que sea necesaria la intervención de sus representantes legales."
      ],
      [
        "p",
        "Los formularios y canales digitales de la clínica deberán utilizarse de acuerdo con los requisitos legales que correspondan en cada caso."
      ],
      [
        "h2",
        "13. Fotografías clínicas, testimonios e imágenes de pacientes"
      ],
      [
        "p",
        "[APARTADO A CONSERVAR SI LA CLÍNICA UTILIZA IMÁGENES O TESTIMONIOS DE PACIENTES]."
      ],
      [
        "p",
        "Las fotografías y demás imágenes obtenidas durante la atención médica podrán formar parte de la documentación asistencial cuando resulte necesario para eI diagnóstico, tratamiento o seguimiento del paciente."
      ],
      [
        "p",
        "Su utilización para finalidades distintas, como publicidad, redes sociales, testimonios o publicación de resultados, requerirá una base jurídica específica y las autorizaciones que correspondan."
      ],
      [
        "p",
        "La autorización para un tratamiento médico no implica automáticamente el consentimiento para publicar imágenes del paciente."
      ],
      [
        "h2",
        "14. Enlaces a ETERNA Skin Lab y otros sitios externos"
      ],
      [
        "p",
        "El sitio web puede incluir enlaces a ETERNA Skin Lab y a plataformas externas gestionadas por terceros."
      ],
      [
        "p",
        "El acceso a otros sitios web puede implicar tratamientos de datos personales sujetos a sus propias políticas de privacidad."
      ],
      [
        "p",
        "La existencia de estos enlaces no supone por sí misma una comunicación automática de datos personales entre las diferentes plataformas."
      ],
      [
        "h2",
        "15. Modificaciones de la política de privacidad"
      ],
      [
        "p",
        "ETERNA podrá actualizar esta política para adaptarla a cambios normativos, organizativos o relativos a los servicios y tratamientos de datos realizados."
      ],
      [
        "p",
        "La versión vigente estará disponible en este sitio web, indicando la fecha de su última actualización."
      ]
    ],
    "cookies": [
      [
        "p",
        "Última actualización: [FECHA DE PUBLICACIÓN]"
      ],
      [
        "h2",
        "1. ¿Qué son las cookies?"
      ],
      [
        "p",
        "Las cookies son pequeños archivos de información que se almacenan en el dispositivo del usuario cuando visita determinadas páginas web."
      ],
      [
        "p",
        "Permiten recordar información sobre la navegación, facilitar el funcionamiento de determinadas herramientas, conservar preferencias y, en algunos casos, obtener información estadística sobre el uso del sitio web."
      ],
      [
        "p",
        "Algunas cookies son necesarias para que la página funcione correctamente, mientras que otras requieren el consentimiento previo del usuario."
      ],
      [
        "h2",
        "2. ¿Quién es el responsable del uso de cookies?"
      ],
      [
        "p",
        "El sitio web www.eternamedicinaestetica.com pertenece a ETERNA Medicina Estética y Regenerativa."
      ],
      [
        "li",
        "Titular. [NOMBRE COMPLETO O RAZÓN SOCIAL]"
      ],
      [
        "li",
        "NIF / CIF: [NÚMERO]"
      ],
      [
        "li",
        "Domicilio: Passeig de Pere III, 57B, Entresuelo 2.º, 08242 Manresa, Barcelona Correo electrónico: info@eternamedicinaestetica.com"
      ],
      [
        "p",
        "El responsable informará sobre las cookies utilizadas en el sitio web y facilitará los mecanismos necesarios para que los usuarios puedan gestionar sus preferencias."
      ],
      [
        "h2",
        "3. ¿Qué tipos de cookies puede utilizar esta web?"
      ],
      [
        "p",
        "Según su finalidad, el sitio web podrá utilizar las siguientes categorías, siempre que estén efectivamente implementadas."
      ],
      [
        "p",
        "Cookies técnicas o necesarias"
      ],
      [
        "p",
        "Son aquellas imprescindibles para el funcionamiento del sitio web y para permitir al usuario navegar o utilizar las funcionalidades que haya solicitado."
      ],
      [
        "p",
        "Pueden estar relacionadas con la seguridad, la gestión de sesiones o la conservación de las preferencias de privacidad."
      ],
      [
        "p",
        "Estas cookies no requieren consentimiento cuando cumplen las condiciones legalmente establecidas para estar exentas."
      ],
      [
        "p",
        "Cookies de preferencias o personalización"
      ],
      [
        "p",
        "Permiten recordar determinadas elecciones realizadas por el usuario, como el idioma o algunas opciones de navegación."
      ],
      [
        "p",
        "Su utilización estará sujeta a los requisitos legales aplicables según su finalidad y la forma en que se activen."
      ],
      [
        "p",
        "Cookies analíticas"
      ],
      [
        "p",
        "Permiten obtener información estadística sobre el uso del sitio web, como el número de visitas, las páginas consultadas o la interacción con determinados contenidos."
      ],
      [
        "p",
        "Su finalidad es facilitar el análisis de funcionamiento y la mejora de la experiencia de navegación."
      ],
      [
        "p",
        "Cuando requieran consentimiento, estas cookies permanecerán desactivadas hasta que el usuario las acepte."
      ],
      [
        "p",
        "Cookies publicitarias"
      ],
      [
        "p",
        "[APARTADO APLICABLE SOLO SI SE UTILIZAN HERRAMIENTAS PUBLICITARIAS]."
      ],
      [
        "p",
        "Son aquellas que permiten medir campañas publicitarias o analizar determinadas interacciones relacionadas con anuncios."
      ],
      [
        "p",
        "Cuando se utilicen cookies publicitarias sujetas a consentimiento, estas no se activarán antes de obtenerlo."
      ],
      [
        "p",
        "Cookies y tecnologías de terceros Determinadas funcionalidades del sitio web pueden estar vinculadas a servicios externos, como mapas, contenido multimedia, herramientas de análisis o plataformas de comunicación."
      ],
      [
        "p",
        "La utilización de estas funcionalidades podrá implicar el tratamiento de información por terceros, conforme a sus propias condiciones y políticas de privacidad."
      ],
      [
        "h2",
        "4. Relación de cookies utilizadas"
      ],
      [
        "p",
        "ETERNA facilitará información actualizada sobre las cookies utilizadas realmente en el sitio web."
      ],
      [
        "p",
        "La relación deberá identificar su denominación, proveedor, finalidad y duración, así como indicar si son propias o de terceros."
      ],
      [
        "p",
        "Las cookies que no estén presentes en el sitio web no deberán incluirse en esta relación."
      ],
      [
        "table",
        null
      ],
      [
        "h2",
        "5. Gestión y configuración del consentimiento"
      ],
      [
        "p",
        "Al acceder al sitio web, el usuario podrá encontrar un panel de gestión de cookies que le permitirá aceptar, rechazar o configurar aquellas que requieran consentimiento."
      ],
      [
        "p",
        "El panel ofrecerá las siguientes opciones:"
      ],
      [
        "p",
        "Aceptar cookies: autoriza las categorías de cookies sujetas a consentimiento que se indiquen claramente en el panel."
      ],
      [
        "p",
        "Rechazar cookies: impide la activación de las cookies no necesarias."
      ],
      [
        "p",
        "Configurar cookies: permite seleccionar las categorías opcionales que el usuario desea autorizar."
      ],
      [
        "p",
        "Las cookies no necesarias no se instalarán ni activarán antes de obtener el consentimiento correspondiente."
      ],
      [
        "h2",
        "6. ¿Cómo modificar o retirar el consentimiento?"
      ],
      [
        "p",
        "El usuario podrá modificar o retirar su consentimiento en cualquier momento mediante el sistema habilitado en el sitio web."
      ],
      [
        "p",
        "Para ello, podrá acceder al apartado «Configurar cookies», disponible en [INDICAR UBICACIÓN DEL ENLACE O PANEL DE CONFIGURACIÓN]."
      ],
      [
        "p",
        "La retirada del consentimiento será tan sencilla como su aceptación y no afectará a la licitud del tratamiento realizado anteriormente."
      ],
      [
        "p",
        "También es posible eliminar las cookies almacenadas mediante las opciones de configuración del navegador."
      ],
      [
        "h2",
        "7. Servicios externos y enlaces a terceros"
      ],
      [
        "p",
        "El sitio web puede incluir enlaces o funcionalidades relacionadas con servicios de terceros, como Google Maps, WhatsApp y otras plataformas externas."
      ],
      [
        "p",
        "Cuando el usuario acceda voluntariamente a un sitio externo, el tratamiento de datos que allí se realice estará sujeto a las condiciones y políticas del proveedor correspondiente."
      ],
      [
        "p",
        "Si se integran servicios externos directamente en la página y estos requieren cookies u otras tecnologías sujetas a consentimiento, deberán aplicarse los mecanismos adecuados antes de activarlos."
      ],
      [
        "h2",
        "8. Transferencias internacionales de datos"
      ],
      [
        "p",
        "Determinados proveedores de servicios tecnológicos pueden tratar datos personales fuera del Espacio Económico Europeo."
      ],
      [
        "p",
        "Cuando dichas operaciones impliquen transferencias internacionales de datos, deberán cumplirse las condiciones y garantías previstas en el Reglamento General de Protección de Datos."
      ],
      [
        "p",
        "[IDENTIFICAR LOS PROVEEDORES Y I AS TRANSFERENCIAS INTERNACIONALES QUE REALMENTE EXISTAN]."
      ],
      [
        "h2",
        "9. Actualización de la política de cookies"
      ],
      [
        "p",
        "ETERNA podrá modificar la presente Política de Cookies cuando cambien las tecnologías utilizadas, los proveedores, las finalidades del tratamiento o las exigencias normativas."
      ],
      [
        "p",
        "En caso de introducir nuevas cookies que requieran consentimiento o modificar sus finalidades, se adoptarán las medidas necesarias para informar al usuario y solicitar un nuevo consentimiento cuando corresponda."
      ],
      [
        "h2",
        "10. Información adicional"
      ],
      [
        "p",
        "Para obtener más información sobre el tratamiento de datos personales realizado por ETERNA, el usuario puede consultar la Política de Privacidad."
      ],
      [
        "p",
        "También puede contactar con la clínica mediante el correo electrónico:"
      ],
      [
        "p",
        "info@eternamedicinaestetica.com"
      ]
    ],
    "terms": [
      [
        "p",
        "Última actualización: [FECHA DE PUBLICACIÓN]"
      ],
      [
        "h2",
        "1. Información general"
      ],
      [
        "p",
        "Las presentes condiciones regulan el acceso, la navegación y la utilización del sitio web www.eternamedicinaestetica.com, así como las condiciones generales aplicables a las solicitudes de información y citas realizadas a través de los canales habilitados."
      ],
      [
        "p",
        "El sitio web pertenece a ETERNA Medicina Estética y Regenerativa, centro dedicado a la prestación de servicios de medicina estética y regenerativa."
      ],
      [
        "p",
        "Datos identificativos del titular:"
      ],
      [
        "li",
        "Nombre comercial: ETERNA Medicina Estética y Regenerativa."
      ],
      [
        "li",
        "Titular/ Razón social: [NOMBRE COMPLETO O RAZÓN SOCIAL]."
      ],
      [
        "li",
        "NIF 1 CIF: [NÚMERO]."
      ],
      [
        "li",
        "Domicilio: Passeig de Pere III, 57B, Entresuelo 2.º, 08242 Manresa, Barcelona. [CONFIRMAR]."
      ],
      [
        "li",
        "Teléfono: 601 887 005. [CONFIRMAR]."
      ],
      [
        "li",
        "Correo electrónico: info@eternamedicinaestetica.com. [CONFIRMAR]."
      ],
      [
        "li",
        "Sitio web: www.eternamedicinaestetica.com."
      ],
      [
        "p",
        "En adelante, se denominará «ETERNA» al titular del sitio web."
      ],
      [
        "h2",
        "2. Objeto y ámbito de aplicación"
      ],
      [
        "p",
        "El presente documento establece las condiciones generales de utilización del sitio web de ETERNA."
      ],
      [
        "p",
        "A través de esta página, los usuarios pueden obtener información sobre la clínica, conocer los tratamientos disponibles, consultar sus características generales y acceder a los canales habilitados para solicitar una cita o contactar con el centro."
      ],
      [
        "p",
        "La navegación por el sitio web implica la aceptación de las condiciones de uso que resulten aplicables."
      ],
      [
        "p",
        "ETERNA podrá actualizar estas condiciones cuando sea necesario para adaptarlas a cambios legales, técnicos o relacionados con sus servicios."
      ],
      [
        "h2",
        "3. Servicios e información sobre tratamientos"
      ],
      [
        "p",
        "ETERNA ofrece información sobre diferentes especialidades y procedimientos de medicina estética facial, medicina estética corporal, medicina regenerativa, tecnología médica, estética avanzada y tratamientos capilares."
      ],
      [
        "p",
        "Las descripciones publicadas en el sitio web tienen una finalidad informativa y orientativa."
      ],
      [
        "p",
        "Los tratamientos pueden presentar indicaciones, contraindicaciones, riesgos, requisitos y resultados diferentes según las características de cada paciente."
      ],
      [
        "p",
        "La información disponible en la web no constituye un diagnóstico médico individualizado ni sustituye una valoración realizada por un profesional sanitario."
      ],
      [
        "p",
        "La indicación y realización de cualquier procedimiento estarán sujetas a la valoración del profesional responsable y al cumplimiento de los requisitos médicos y legales correspondientes."
      ],
      [
        "h2",
        "4. Solicitud y confirmación de citas"
      ],
      [
        "p",
        "Los usuarios podrán solicitar información o una cita de valoración mediante los canales de contacto habilitados por ETERNA, como teléfono, correo electrónico o WhatsApp Business."
      ],
      [
        "p",
        "El envío de una solicitud de cita no implica su confirmación automática."
      ],
      [
        "p",
        "La reserva quedará confirmada una vez que el centro haya comunicado al usuario la disponibilidad y aceptación de la fecha y hora solicitadas."
      ],
      [
        "p",
        "ETERNA podrá proponer fechas alternativas en función de la disponibilidad de sus profesionales y de la organización de la agenda."
      ],
      [
        "p",
        "La solicitud de una cita de valoración no implica la contratación automática de un tratamiento médico ni garantiza que el procedimiento solicitado esté indicado para eI paciente."
      ],
      [
        "h2",
        "5. Modificación y cancelación de citas"
      ],
      [
        "p",
        "Si el usuario necesita modificar o cancelar una cita previamente confirmada, deberá comunicarlo a ETERNA mediante los canales de contacto facilitados por la clínica."
      ],
      [
        "p",
        "Se recomienda realizar esta comunicación con la mayor antelación posible para facilitar la reorganización de la agenda."
      ],
      [
        "p",
        "[PENDIENTE DE CONFIRMAR CON LA CLíNlCA]"
      ],
      [
        "p",
        "En caso de que existan condiciones específicas sobre cancelaciones, anticipos, ausencias o modificaciones de citas, estas deberán comunicarse de manera clara al paciente antes de que adquiera cualquier compromiso económico."
      ],
      [
        "p",
        "No se aplicarán penalizaciones o cargos que no hayan sido previamente comunicados y aceptados conforme a la legislación aplicable."
      ],
      [
        "h2",
        "6. Valoración médica y consentimiento informado"
      ],
      [
        "p",
        "La realización de tratamientos de medicina estética estará condicionada a una valoración previa en la que se estudiarán las necesidades, antecedentes y características individuales del paciente."
      ],
      [
        "p",
        "Durante este proceso, el profesional sanitario proporcionará información sobre las opciones de tratamiento, sus indicaciones, posibles riesgos, contraindicaciones, alternativas y cuidados posteriores."
      ],
      [
        "p",
        "Cuando la legislación lo exija, será necesario obtener el consentimiento informado correspondiente antes de realizar el procedimiento."
      ],
      [
        "p",
        "El paciente tendrá derecho a recibir información comprensible y suficiente para tomar una decisión libre sobre su atención sanitaria."
      ],
      [
        "p",
        "La aceptación de las presentes condiciones de uso no sustituye, en ningún caso, el consentimiento informado médico que resulte exigible."
      ],
      [
        "h2",
        "7. Precios y condiciones económicas"
      ],
      [
        "p",
        "Los precios de las consultas, valoraciones y tratamientos serán comunicados al paciente antes de su contratación, de acuerdo con los servicios solicitados y la valoración correspondiente."
      ],
      [
        "p",
        "En aquellos procedimientos que requieran varias sesiones, actuaciones complementarias o un plan de tratamiento individualizado, la clínica informará de las condiciones económicas aplicables antes de iniciar el servicio."
      ],
      [
        "p",
        "Cualquier presupuesto facilitado estará sujeto a las condiciones y al período de validez que se indiquen expresamente."
      ],
      [
        "p",
        "[CONFIRMAR SI LA PRIMERA VISITA DE VALORACIÓN TIENE COSTE Y SI SE EXIGEN ANTICIPOS PARA RESERVAR]"
      ],
      [
        "p",
        "Actualmente, el sitio web está planteado como un canal de información y solicitud de citas, sin sistema de contratación o pago directo de tratamientos online."
      ],
      [
        "p",
        "Si en el futuro se incorporan herramientas de pago, bonos, tarjetas regalo u otras modalidades de contratación electrónica, será necesario establecer las condiciones específicas correspondientes."
      ],
      [
        "h2",
        "8. Resultados de los tratamientos"
      ],
      [
        "p",
        "Los resultados de los tratamientos médicos y estéticos pueden variar según las características individuales del paciente, su estado de salud, la respuesta de los tejidos y otros factores relacionados con el procedimiento."
      ],
      [
        "p",
        "ETERNA proporcionará información sobre los resultados razonablemente esperables, así como sobre las posibles limitaciones y riesgos de cada tratamiento."
      ],
      [
        "p",
        "Las fotografías, imágenes o descripciones de tratamientos publicadas en el sitio web tienen carácter ilustrativo o informativo, según corresponda."
      ],
      [
        "p",
        "La visualización de resultados obtenidos en otros pacientes no implica que estos puedan reproducirse de manera idéntica en todos los casos."
      ],
      [
        "h2",
        "9. Obligaciones del usuario"
      ],
      [
        "p",
        "El usuario se compromete a utilizar el sitio web de forma lícita y respetuosa con las presentes condiciones y la legislación vigente."
      ],
      [
        "p",
        "Asimismo, deberá facilitar información veraz y actualizada cuando contacte con la clínica o solicite una cita."
      ],
      [
        "p",
        "En el contexto de una valoración médica, será responsabilidad del paciente proporcionar al profesional sanitario la información relevante sobre sus antecedentes. enfermedades, tratamientos farmacológicos, alergias u otras circunstancias que puedan influir en su atención, dentro de los términos establecidos por la legislación sanitaria."
      ],
      [
        "p",
        "El usuario deberá abstenerse de realizar actividades que puedan dañar el sitio web, comprometer su seguridad o perjudicar los derechos de ETERNA o de terceros."
      ],
      [
        "h2",
        "10. Propiedad intelectual e industrial"
      ],
      [
        "p",
        "Los contenidos de este sitio web, incluyendo textos, fotografías, vídeos, diseños, elementos gráficos, logotipos y demás materiales, están protegidos por la normativa aplicable en materia de propiedad intelectual e industrial."
      ],
      [
        "p",
        "Su titularidad corresponde a ETERNA o a los terceros que hayan autorizado su utilización."
      ],
      [
        "p",
        "Queda prohibida la reproducción, distribución, modificación o utilización comercial de dichos contenidos sin la autorización correspondiente, salvo en los casos legalmente permitidos."
      ],
      [
        "p",
        "El acceso al sitio web no supone la cesión de ningún derecho de propiedad intelectual o industrial al usuario."
      ],
      [
        "h2",
        "11. Protección de datos personales"
      ],
      [
        "p",
        "Los datos personales facilitados a través del sitio web o de sus canales de contacto serón tratados conforme a lo establecido en el Reglamento General de Protección de Datos (RGPD), la Ley Orgánica 3/2018 de Protección de Datos Personales y garantía de los derechos digitales y demás normativa aplicable."
      ],
      [
        "p",
        "Los datos relativos a la salud recibirán el tratamiento especialmente protegido que establece la legislación vigente."
      ],
      [
        "p",
        "El usuario puede consultar la información detallada sobre las finalidades del tratamiento, sus bases jurídicas, destinatarios, conservación y ejercicio de derechos en la Política de Privacidad del sitio web."
      ],
      [
        "h2",
        "12. Enlaces y servicios de terceros"
      ],
      [
        "p",
        "El sitio web puede incorporar enlaces a plataformas externas, entre ellas WhatsApp, Google Maps, redes sociales o ETERNA Skin Lab."
      ],
      [
        "p",
        "Estos enlaces permiten acceder a servicios o contenidos gestionados por terceros, que estarán sujetos a sus propias condiciones de uso y políticas de privacidad."
      ],
      [
        "p",
        "ETERNA no controla el funcionamiento de dichas plataformas ni sus contenidos, sin perjuicio de las responsabilidades que legalmente le correspondan."
      ],
      [
        "p",
        "La venta de productos dermocosméticos a través de ETERNA Skin Lab se regirá por las condiciones de contratación publicadas en su propio sitio web."
      ],
      [
        "h2",
        "13. Disponibilidad y funcionamiento del sitio web"
      ],
      [
        "p",
        "ETERNA procurará mantener el sitio web disponible y en condiciones adecuadas de funcionamiento."
      ],
      [
        "p",
        "No obstante, podrán producirse interrupciones temporales por motivos técnicos, actualizaciones, tareas de mantenimiento u otras circunstancias."
      ],
      [
        "p",
        "ETERNA adoptará las medidas razonables para solucionar las incidencias que puedan afectar al acceso o utilización del sitio web."
      ],
      [
        "p",
        "La clínica no será responsable de los daños derivados de un uso indebido de la página por parte del usuario, sin perjuicio de las responsabilidades legalmente exigibles."
      ],
      [
        "h2",
        "14. Atención al usuario y reclamaciones"
      ],
      [
        "p",
        "Los usuarios podrán contactar con ETERNA para formular consultas, comunicar incidencias o presentar reclamaciones relacionadas con los servicios ofrecidos."
      ],
      [
        "p",
        "Los canales de contacto habilitados son:"
      ],
      [
        "p",
        "Correo electrónico: info@eternamedicinaestetica.com."
      ],
      [
        "li",
        "Teléfono: 601 887 005."
      ],
      [
        "li",
        "Dirección: Passeig de Pere III, 57B, Entresuelo 2.º, 08242 Manresa, Barcelona."
      ],
      [
        "p",
        "[CONFIRMAR LOS DATOS Y EL PROCEDIMIENTO DE ATENCIÓN A RECLAMACIONES]."
      ],
      [
        "p",
        "Las reclamaciones relacionadas con la asistencia sanitaria se tramitarán de acuerdo con la legislación y los procedimientos que resulten aplicables."
      ],
      [
        "h2",
        "15. Modificación de los términos y condiciones"
      ],
      [
        "p",
        "ETERNA podrá modificar las presentes condiciones para adaptarlas a cambios normativos, técnicos, organizativos o relativos a los servicios disponibles."
      ],
      [
        "p",
        "Las modificaciones se publicarán en esta misma página, indicando la fecha de la última actualización."
      ],
      [
        "p",
        "Cuando los cambios afecten a condiciones previamente acordadas con un paciente, se respetarán los derechos y obligaciones que correspondan conforme a la legislación aplicable."
      ],
      [
        "h2",
        "16. Legislación aplicable y jurisdicción"
      ],
      [
        "p",
        "Las presentes condiciones se regirán por la legislación española y por las disposiciones autonómicas y europeas que resulten aplicables."
      ],
      [
        "p",
        "Cualquier controversia relacionada con el acceso o uso del sitio web se someterá a los juzgados, tribunales u organismos competentes conforme a la normativa vigente."
      ],
      [
        "p",
        "En todos los casos se respetarán los derechos de los consumidores, usuarios y pacientes, así como las normas imperativas de competencia territorial que resulten aplicables."
      ]
    ]
  },
  "treatments": {
    "advanced": [
      [
        "¿Notas la piel apagada, los poros obstruidos o la aparición de puntos negros? Facial Glow con Aquapure es un tratamiento de limpieza facial avanzada que combina hidroexfoliación, extracción de impurezas e hidratación para mejorar la textura y luminosidad de la piel.",
        "En ETERNA adaptamos el protocolo a las necesidades de cada rostro, buscando una piel más limpia. suave e hidratada mediante una exfoliación controlada."
      ],
      [
        "La acumulación de impurezas, el exceso de grasa y las células muertas pueden hacer que la piel pierda luminosidad y presente una textura irregular.",
        "Clean Skin Sublime Ritual es un protocolo de limpieza y cuidado facial personalizado, orientado a mejorar el aspecto de la piel y recuperar su sensación de frescura. En ETERNA valoramos sus características para adaptar el tratamiento a sus necesidades y favorecer una piel limpia, equilibrada y confortable."
      ],
      [
        "Cada piel tiene necesidades diferentes. La deshidratación, el exceso de sebo, la falta de luminosidad o los primeros signos de envejecimiento requieren cuidados específicos.",
        "Los protocolos faciales Phytocosm permiten ofrecer un tratamiento de estética avanzada adaptado a las características de cada piel. En ETERNA realizamos una valoración previa para seleccionar el cuidado más adecuado, con el objetivo de mejorar su aspecto, favorecer el equilibrio cutáneo y proporcionar una atención personalizada."
      ]
    ],
    "body": [
      [
        "¿Te gustaría mejorar el volumen, la forma o la proyección de tus glúteos? Los tratamientos de aumento de glúteos buscan mejorar las proporciones y el contorno de esta zona, teniendo en cuenta las características de cada cuerpo.",
        "En ETERNA realizamos una valoración médica personalizada para conocer tus objetivos, estudiar tu anatomía y determinar qué opciones pueden ser adecuadas para ti. Te explicamos las posibilidades, limitaciones y cuidados del procedimiento antes de tomar una decisión."
      ],
      [
        "La mesoterapia corporal es una técnica que consiste en realizar microinyecciones de sustancias seleccionadas en zonas específicas del cuerpo, siguiendo un protocolo adaptado a cada paciente.",
        "En medicina estética se utiliza en distintos abordajes corporales, aunque sus resultados dependen de las sustancias empleadas y de la indicación concreta. En ETERNA estudiamos tus necesidades para valorar si este procedimiento es adecuado, explicándote sus posibilidades y limitaciones antes de iniciar el tratamiento."
      ],
      [
        "La celulitis puede hacer que la piel presente un aspecto irregular. con pequeños hoyuelos. especialmente en muslos y glúteos. Su aparición está relacionada con factores hormonales, genéticos y cambios en los tejidos.",
        "Si buscas un tratamiento para mejorar el aspecto de la celulitis, en ETERNA valoramos las características de tu piel y las zonas que te gustaría tratar. A partir de esa evaluación, te orientamos sobre las opciones disponibles y los resultados que puedes esperar."
      ]
    ],
    "hair": [
      [
        "La caída del cabello, la pérdida de densidad y el debilitamiento capilar pueden tener diferentes causas. Identificar su origen es el primer paso para determinar qué tratamientos pueden resultar adecuados.",
        "Los factores de crecimiento son proteínas que intervienen en distintos procesos biológicos de reparación y renovación de los tejidos. En medicina capilar pueden utilizarse en determinados procedimientos, incluidos los que emplean preparados derivados de plaquetas. En ETERNA estudiamos cada caso para valorar las opciones disponibles."
      ],
      [
        "¿Notas que tu cabello ha perdido densidad o que se cae más de lo habitual? La mesoterapia capilar es una técnica que consiste en realizar microinyecciones de sustancias específicas en el cuero cabelludo.",
        "Se utiliza en determinados abordajes de la caída del cabello. aunque sus posibles beneficios dependen del producto empleado y del tipo de alopecia. En ETERNA realizamos una valoración capilar personalizada para determinar si este tratamiento puede estar indicado según tus necesidades."
      ]
    ],
    "face1": [
      [
        "¿Te gustaría definir el contorno de tus labios, mejorar su simetría o recuperar volumen? El tratamiento de labios con ácido hialurónico permite abordar diferentes necesidades, desde cambios sutiles en la forma hasta la pérdida de volumen asociada al envejecimiento.",
        "En ETERNA valoramos las proporciones de tu rostro y la anatomía de tus labios para plantear un tratamiento personalizado, buscando un resultado equilibrado y acorde con tus facciones."
      ],
      [
        "Con el paso del tiempo, los pómulos pueden perder volumen y definición, modificando las proporciones del tercio medio del rostro y acentuando determinadas líneas faciales.",
        "El tratamiento de pómulos con ácido hialurónico permite recuperar o aportar volumen en esta zona y mejorar su proyección. La Dra. Patricia Correa estudia la estructura facial de cada paciente para valorar qué correcciones pueden favorecer una armonización del rostro respetando sus características naturales."
      ],
      [
        "La forma y proyección del mentón influyen en el equilibrio del perfil facial. Un mentón poco definido, retraído o con determinadas asimetrías puede modificar las proporciones del tercio inferior del rostro.",
        "La armonización del mentón con ácido hialurónico permite valorar cambios en su proyección y contorno sin recurrir a cirugía. En ETERNA analizamos la anatomía facial para determinar qué tipo de corrección puede resultar adecuada en cada caso."
      ]
    ],
    "face2": [
      [
        "Las arrugas de la frente, el entrecejo y las patas de gallo suelen aparecer por la contracción repetida de los músculos faciales. Con el tiempo, algunas pueden permanecer visibles incluso cuando el rostro está en reposo.",
        "Para valorar cómo suavizar las arrugas de expresión, es necesario distinguir entre líneas dinámicas y arrugas ya establecidas. En ETERNA estudiamos la musculatura facial y las características de la piel para orientar sobre las opciones disponibles."
      ],
      [
        "Hablamos de sonrisa gingival cuando, al sonreír, queda visible una proporción considerable de encía por encima de los dientes superiores. Puede deberse a diferentes factores relacionados con los labios, la musculatura o la anatomía dental.",
        "Si te preocupa la exposición de las encías al sonreír, en ETERNA valoramos las características de tu sonrisa y su origen. Esta evaluación permite determinar qué alternativas podrían ser apropiadas y cuándo es necesaria una valoración odontológica."
      ],
      [
        "¿Aprietas los dientes, notas tensión en la mandíbula o te despiertas con molestias musculares? El bruxismo puede aparecer durante el sueño o mientras estás despierto y, en algunos casos, provocar dolor o desgaste dental.",
        "Su tratamiento requiere identificar los factores implicados y valorar las diferentes opciones disponibles. En ETERNA estudiamos las molestias musculares y la idoneidad de posibles abordajes complementarios, en coordinación con la atención odontológica cuando sea necesario."
      ]
    ]
  },
  "splits": [
    [
      "Los tratamientos de armonización facial con ácido hialurónico permiten abordar la pérdida de volumen. mejorar determinadas proporciones y definir zonas del rostro como los labios, los pómulos o el mentón.",
      "En ETERNA estudiamos las características de cada rostro para plantear tratamientos personalizados, respetando sus rasgos y su expresión. La Dra. Patricia Correa valora las necesidades de cada paciente y determina qué zonas pueden beneficiarse del procedimiento."
    ],
    [
      "Los movimientos repetidos de los músculos faciales pueden contribuir a la aparición de arrugas de expresión. La actividad muscular también interviene en determinadas características de la sonrisa y en algunos problemas relacionados con la tensión mandibular.",
      "La valoración médica permite estudiar estas situaciones y determinar qué opciones pueden considerarse en cada caso. En ETERNA damos importancia al diagnóstico, las indicaciones y las limitaciones de cada procedimiento."
    ]
  ],
  "blog": {
    "post1": [
      [
        "p",
        "Con el paso del tiempo, la piel pierde firmeza, elasticidad y densidad. Es un proceso natural relacionado, entre otros factores, con la disminución progresiva de colágeno, una proteína esencial para mantener la estructura y resistencia de los tejidos."
      ],
      [
        "p",
        "Aunque las cremas y los tratamientos dermocosméticos pueden ayudar a mejorar el aspecto de la piel. existen cambios que necesitan un abordaje médico. En este contexto. los bioestimuladores de colágeno se han convertido en una de las opciones utilizadas en medicina estética para tratar determinados signos del envejecimiento facial."
      ],
      [
        "p",
        "Pero ¿cómo funcionan exactamente? ¿En qué se diferencian de los rellenos tradicionales? ¿Y cuánto tiempo necesitan para ofrecer resultados?"
      ],
      [
        "h2",
        "¿QUÉ SON LOS BIOESTIMULADORES DE COLÁGENO?"
      ],
      [
        "p",
        "Los bioestimuladores de colágeno son sustancias que, administradas mediante técnicas médicas, favorecen una respuesta del tejido orientada a producir nuevo colágeno."
      ],
      [
        "p",
        "El colágeno forma parte de la estructura de nuestra piel y contribuye a mantener su firmeza y resistencia. Sin embargo, su producción y organización cambian con la edad, la exposición solar y otros factores."
      ],
      [
        "p",
        "La bioestimulación facial busca mejorar algunas de estas alteraciones, especialmente cuando empiezan a aparecer signos como:"
      ],
      [
        "li",
        "Pérdida de firmeza y elasticidad."
      ],
      [
        "li",
        "Flacidez facial leve o moderada."
      ],
      [
        "li",
        "Disminución de la densidad cutánea."
      ],
      [
        "li",
        "Cambios en la textura y calidad de la piel."
      ],
      [
        "li",
        "Pérdida progresiva de soporte en determinadas zonas del rostro."
      ],
      [
        "p",
        "El objetivo del tratamiento dependerá de las características de cada paciente, del producto utilizado y de la respuesta de sus tejidos."
      ],
      [
        "h2",
        "¿CÓMO FUNCIONA LA BIOESTIMULACIÓN DE COLÁGENO?"
      ],
      [
        "p",
        "A diferencia de los tratamientos que buscan aportar volumen de forma inmediata, los bioestimuladores actúan favoreciendo determinados procesos de respuesta y remodelación de los tejidos."
      ],
      [
        "p",
        "Al introducir el producto en el plano adecuado, se desencadena una respuesta biológica que puede estimular la actividad de los fibroblastos, las células encargadas de producir componentes de la matriz extracelular, entre ellos el colágeno."
      ],
      [
        "p",
        "manera progresiva, a lo largo de las semanas o los meses posteriores al tratamiento."
      ],
      [
        "p",
        "Entre los materiales utilizados para este fin encontramos el ácido poli-L-láctico y la hidroxiapatita cálcica. Aunque ambos pueden favorecer la producción de colágeno, tienen características y aplicaciones diferentes."
      ],
      [
        "p",
        "La elección del producto, la técnica y el número de sesiones debe realizarse siempre después de una valoración médica individualizada."
      ],
      [
        "h2",
        "BIOESTIMULADORES DE COLÁGENO Y ÁCIDO HIALURÓNICO: ¿EN QUÉ SE DIFERENCIAN?"
      ],
      [
        "p",
        "Es una de las dudas más frecuentes entre quienes buscan tratamientos de rejuvenecimiento facial."
      ],
      [
        "p",
        "Los rellenos de ácido hialurónico se utilizan principalmente para aportar volumen, corregir determinadas arrugas o mejorar el contorno de algunas zonas del rostro. Sus resultados suelen apreciarse desde el momento de la aplicación, aunque es necesario esperar a que desaparezca la inflamación inicial para valorar el resultado."
      ],
      [
        "p",
        "Los bioestimuladores de colágeno, en cambio, se emplean para favorecer una respuesta tisular que puede mejorar progresivamente la firmeza y otras características de la piel. Algunos productos también tienen un efecto de soporte o volumen, por lo que ambas categorías pueden compartir determinadas aplicaciones."
      ],
      [
        "p",
        "¿Cuál es mejor? Depende de lo que necesite tu rostro."
      ],
      [
        "p",
        "Una persona con pérdida de volumen en los pómulos puede requerir un abordaje diferente al de alguien cuya principal preocupación es la flacidez o la disminución de densidad cutánea."
      ],
      [
        "p",
        "En determinados casos, ambas técnicas pueden formar parte de un plan de tratamiento, siempre que la combinación esté médicamente indicada."
      ],
      [
        "h2",
        "¿CUÁNDO SE EMPIEZAN A NOTAR LOS RESULTADOS Y CUÁNTO DURAN?"
      ],
      [
        "p",
        "Los tiempos varían según el bioestimulador utilizado, la zona tratada y la respuesta individual de cada paciente."
      ],
      [
        "p",
        "Algunos productos pueden ofrecer un efecto inicial, mientras que las mejoras relacionadas con la formación de nuevo colágeno suelen apreciarse de manera gradual."
      ],
      [
        "p",
        "La duración también es variable. En determinados tratamientos, los beneficios pueden mantenerse durante más de un año, aunque esto no significa que el envejecimiento se detenga ni que todas las personas obtengan el mismo resultado."
      ],
      [
        "p",
        "En algunos casos será necesario realizar varias sesiones o plantear tratamientos de mantenimiento."
      ],
      [
        "p",
        "Por eso, antes de empezar, es importante conocer qué mejoras pueden esperarse, en qué plazo y cuáles son las limitaciones del procedimiento."
      ],
      [
        "h2",
        "¿SON SEGUROS LOS TRATAMIENTOS CON BIOESTIMULADORES?"
      ],
      [
        "p",
        "Cuando están correctamente indicados y se realizan por profesionales médicos cualificados, los bioestimuladores pueden utilizarse con un perfil de seguridad conocido. Sin embargo, como cualquier procedimiento inyectable, presentan riesgos."
      ],
      [
        "p",
        "Entre los efectos secundarios más habituales se encuentran la inflamación, el enrojecimiento, las molestias locales y los hematomas. También pueden aparecer complicaciones menos frecuentes, como nódulos, infecciones o alteraciones vasculares graves."
      ],
      [
        "p",
        "La valoración previa permite revisar los antecedentes médicos, las características de la piel y las posibles contraindicaciones para determinar si el procedimiento es adecuado."
      ],
      [
        "h2",
        "BIOESTIMULACIÓN FACIAL EN MANRESA: EMPIEZA POR UNA VALORACIÓN PERSONALIZADA"
      ],
      [
        "p",
        "No todas las pieles envejecen de la misma manera. La pérdida de firmeza, los cambios de volumen y la calidad cutánea pueden combinarse de formas muy diferentes."
      ],
      [
        "p",
        "En ETERNA Medicina Estética y Regenerativa. la Dra. Patricia Correa aborda cada caso desde una valoración médica individualizada, teniendo en cuenta las características del rostro, el estado de la piel y los objetivos de cada paciente."
      ],
      [
        "p",
        "Si estás pensando en realizarte un tratamiento de bioestimulación de colágeno en Manresa, el primer paso es conocer qué necesita realmente tu piel y qué opciones pueden ayudarte."
      ],
      [
        "p",
        "Agenda tu cita de valoración con la Dra. Patricia Correa y descubre qué tratamiento se adapta mejor a ti."
      ]
    ],
    "post2": [
      [
        "p",
        "Cuando hablamos de ácido hialurónico en medicina estética, es habitual pensar directamente en el aumento de labios. Sin embargo, este componente tiene muchas otras aplicaciones y se utiliza en diferentes tratamientos para mejorar la hidratación, recuperar volumen y trabajar determinados signos del envejecimiento facial."
      ],
      [
        "p",
        "Desde suavizar algunos surcos hasta mejorar las proporciones del rostro, los tratamientos con ácido hialurónico pueden adaptarse a necesidades muy diferentes."
      ],
      [
        "p",
        "La cuestión está en saber qué tipo de ácido hialurónico utilizar, dónde aplicarlo y qué resultado se busca conseguir."
      ],
      [
        "h2",
        "¿QUÉ ES EL ÁCIDO HIALURÓNICO Y POR QUÉ SE UTILIZA EN MEDICINA ESTÉTICA?"
      ],
      [
        "p",
        "El ácido hialurónico es una sustancia que se encuentra de forma natural en nuestro organismo, especialmente en la piel, las articulaciones y otros tejidos. Una de sus principales características es su capacidad para captar y retener agua, contribuyendo a la hidratación y al funcionamiento de los tejidos."
      ],
      [
        "p",
        "Con el envejecimiento, su presencia y distribución en la piel cambian, junto con otros componentes como el colágeno y la elastina."
      ],
      [
        "p",
        "En medicina estética se utilizan diferentes formulaciones de ácido hialurónico, diseñadas para responder a objetivos concretos."
      ],
      [
        "p",
        "Por ejemplo, los productos utilizados para recuperar volumen en los pómulos tienen características diferentes a los empleados en determinados tratamientos de hidratación cutánea."
      ],
      [
        "p",
        "No todos los tratamientos con ácido hialurónico son iguales, y sus resultados dependen tanto de las propiedades del producto como de la técnica de aplicación."
      ],
      [
        "h2",
        "¿PARA QUÉ SIRVE EL ÁCIDO HIALURÓNICO EN LA CARA?"
      ],
      [
        "p",
        "Las aplicaciones del ácido hialurónico facial son variadas. Según las características anatómicas y las necesidades de cada paciente, puede utilizarse para tratar distintas zonas."
      ],
      [
        "h3",
        "1. Labios: volumen, definición y proporción"
      ],
      [
        "p",
        "El aumento de labios es una de sus aplicaciones más conocidas. aunque el tratamiento también puede orientarse a mejorar su definición, corregir determinadas asimetrías o recuperar volumen perdido con la edad."
      ],
      [
        "p",
        "resto del rostro."
      ],
      [
        "h3",
        "2. Pómulos: recuperar soporte facial"
      ],
      [
        "p",
        "Con el paso del tiempo, los cambios en los compartimentos grasos y otras estructuras faciales pueden provocar una pérdida de volumen en la zona de las mejillas."
      ],
      [
        "p",
        "En determinados pacientes, los rellenos de ácido hialurónico permiten recuperar parte de ese soporte y mejorar el contorno facial."
      ],
      [
        "h3",
        "3. Mentón y línea mandibular. mejorar la armonización facial"
      ],
      [
        "p",
        "El ácido hialurónico también puede utilizarse para modificar determinados aspectos de la proyección del mentón o de la definición mandibular."
      ],
      [
        "p",
        "Estos tratamientos forman parte de la armonización facial, un abordaje que estudia las proporciones del rostro para plantear correcciones adaptadas a cada persona."
      ],
      [
        "h3",
        "4. Surcos y arrugas: suavizar determinadas líneas"
      ],
      [
        "p",
        "Algunas arrugas se relacionan con la pérdida de volumen, los cambios estructurales y la disminución de elasticidad de la piel."
      ],
      [
        "p",
        "Los rellenos de ácido hialurónico pueden ayudar a suavizar determinados surcos nasogenianos y líneas alrededor de la boca, siempre que exista una indicación adecuada."
      ],
      [
        "p",
        "En ocasiones, el tratamiento requiere valorar otras zonas del rostro que pueden estar contribuyendo a la aparición de esos pliegues."
      ],
      [
        "h3",
        "5. Ojeras: corregir determinados hundimientos"
      ],
      [
        "p",
        "En pacientes seleccionados, algunos rellenos de ácido hialurónico pueden emplearse para corregir la pérdida de volumen que contribuye al aspecto hundido del surco lagrimal."
      ],
      [
        "p",
        "Sin embargo, no todas las ojeras pueden tratarse de esta manera. La pigmentación, las bolsas y la retención de líquidos requieren valoraciones diferentes. Además, es una zona especialmente delicada, con riesgos específicos que deben explicarse antes de considerar una infiltración."
      ],
      [
        "h2",
        "HIDRATACIÓN FACIAL Y RELLENO: ¿ES EL MISMO TRATAMIENTO?"
      ],
      [
        "p",
        "Aunque ambos pueden utilizar ácido hialurónico, su finalidad y sus características son diferentes."
      ],
      [
        "p",
        "Los rellenos faciales emplean formulaciones diseñadas para aportar volumen, soporte o modificar determinados contornos."
      ],
      [
        "p",
        "Por su parte, algunos tratamientos inyectables de hidratación cutánea, como ciertos skinboosters, utilizan formulaciones específicas para mejorar la hidratación y determinadas características de la piel, sin buscar necesariamente un aumento de volumen visible."
      ],
      [
        "p",
        "Esto también explica por qué un sérum con ácido hialurónico y un tratamiento médico inyectable tienen funciones diferentes."
      ],
      [
        "p",
        "Los cosméticos actúan principalmente sobre la superficie cutánea y contribuyen a mantener la hidratación. Los tratamientos inyectables se administran en planos específicos del tejido y requieren una indicación y aplicación médicas."
      ],
      [
        "h2",
        "¿CUÁNTO DURA EL ÁCIDO HIALURÓNICO FACIAL?"
      ],
      [
        "p",
        "La duración del tratamiento depende de diferentes factores: el producto utilizado, la zona tratada, la técnica de aplicación y las características individuales."
      ],
      [
        "p",
        "En los rellenos de ácido hialurónico, los efectos suelen ser visibles desde el momento de la infiltración, aunque el resultado inicial puede verse alterado por la inflamación."
      ],
      [
        "p",
        "Los resultados son temporales. En muchos tratamientos pueden mantenerse durante varios meses y, en algunos casos, superar el año. No existe una duración idéntica para todas las personas ni para todas las zonas."
      ],
      [
        "p",
        "También es importante recordar que un resultado natural no depende únicamente de la cantidad de producto utilizada. La valoración de las proporciones, la selección del tratamiento y una aplicación cuidadosa influyen directamente en el resultado final."
      ],
      [
        "h2",
        "¿QUÉ RIESGOS TIENE UN TRATAMIENTO CON ÁCIDO HIALURÓNICO?"
      ],
      [
        "p",
        "Los tratamientos inyectables con ácido hialurónico son procedimientos médicos y, como tales, pueden presentar efectos secundarios y complicaciones."
      ],
      [
        "p",
        "Los más frecuentes incluyen inflamación, enrojecimiento, sensibilidad y pequeños hematomas. También pueden producirse asimetrías, irregularidades, nódulos o infecciones."
      ],
      [
        "p",
        "Aunque son poco frecuentes, las complicaciones vasculares pueden ser graves y provocar lesiones en la piel o alteraciones de la visión."
      ],
      [
        "p",
        "Por ello, es necesario acudir a profesionales médicos cualificados, conocer los riesgos y realizar una valoración antes del tratamiento."
      ],
      [
        "h2",
        "TRATAMIENTOS CON ÁCIDO HIALURÓNICO EN MANRESA: UN RESULTADO ADAPTADO A TU ROSTRO"
      ],
      [
        "p",
        "Cada rostro tiene unas proporciones, una estructura y unas necesidades diferentes. Por eso, elegir un tratamiento de ácido hialurónico no debería depender únicamente de una tendencia o de un resultado visto en otra persona."
      ],
      [
        "p",
        "En ETERNA Medicina Estética y Regenerativa, la Dra. Patricia Correa realiza una valoración individualizada para estudiar la anatomía facial, identificar las necesidades de cada paciente y valorar las opciones de tratamiento."
      ],
      [
        "p",
        "Si estás pensando en realizarte un tratamiento de ácido hialurónico o armonización facial en Manresa, puedes empezar por una consulta en la que resolver tus dudas y conocer qué alternativas son adecuadas para ti."
      ],
      [
        "p",
        "Agenda tu cita de valoración con la Dra. Patricia Correa y descubre las posibilidades de la medicina estética facial adaptadas a tu rostro."
      ]
    ]
  }
}
JSON,
		true,
		512,
		JSON_THROW_ON_ERROR
	);
}

function ce_figma_v4_image( $name, $class = '', $mobile = '', $alt = '' ) {
	$base = '/wp-content/themes/clinica-eterna/assets/images/figma-v4/';
	return ce_figma_image( $base . $name . '.webp', $alt, $class, $mobile ? $base . $mobile . '.webp' : '' );
}

function ce_figma_v4_details( $label, $copy, $class, $open ) {
	return ce_figma_block(
		'details',
		array( 'className' => $class, 'showContent' => $open ),
		'<details class="wp-block-details ' . esc_attr( $class ) . '"' . ( $open ? ' open' : '' ) . '><summary>' . esc_html( $label ) . '</summary>' . $copy . '</details>'
	);
}

function ce_figma_v4_catalogue( $category, $cards, $copy, $level = 2 ) {
	$content = '';
	foreach ( $cards as $index => list( $file, $title ) ) {
		$description = $copy[ $index ] ?? array( 'En la valoración, la Dra. Patricia Correa puede explicarte en qué consiste este tratamiento y valorar si se adapta a tus objetivos.' );
		$text = implode( '', array_map( 'ce_figma_paragraph', $description ) );
		$class = 'ce-v3-card__details' . ( $index > 0 && $index < 3 ? ' ce-v3-card__details--desktop-open' : '' );
		$content .= ce_figma_group(
			'ce-v3-card',
			ce_figma_group( 'ce-image-card', ce_figma_v4_image( $category . '/' . $file, 'ce-image-card__image' ) . ce_figma_heading( $title, $level ) ) .
			ce_figma_v4_details( 'Saber más', $text . ce_figma_v3_cta( 'Agenda tu valoración', '/contacto/' ), $class, 0 === $index )
		);
	}
	return ce_figma_group( 'ce-v3-cards', $content );
}

function ce_figma_v4_category( $category, $title, $data ) {
	$card_sets = array(
		'advanced' => array(
			array( 'facial-glow-aquapure', 'Facial Glow / Aquapure' ),
			array( 'clean-skin-sublime-ritual', 'Clean Skin Sublime Ritual' ),
			array( 'protocolo-phytocosm', 'Protocolo Phytocosm' ),
			array( 'sublime-oils', 'Sublime Oils' ),
			array( 'microneedling', 'Microneedling' ),
		),
		'body' => array(
			array( 'aumento-gluteos', 'Aumento de glúteos' ),
			array( 'mesoterapia', 'Mesoterapia corporal' ),
			array( 'tratamiento-anticelulitico', 'Tratamiento anticelulítico' ),
			array( 'rejuvenecimiento-manos-escote', 'Rejuvenecimiento de manos y escote' ),
			array( 'hiperhidrosis', 'Hiperhidrosis' ),
		),
		'hair' => array(
			array( 'factores-crecimiento', 'Factores de crecimiento' ),
			array( 'mesoterapia', 'Mesoterapia capilar' ),
		),
	);
	$body = ce_figma_v3_hero( $title, ce_figma_v4_image( $category . '/banner-hero-desktop', '', $category . '/banner-hero-mobile' ) );
	if ( 'face' === $category ) {
		$sections = array(
			array( 'acido-hialuronico', 'Ácido hialurónico y armonización facial', array(
				array( 'labios', 'Labios' ),
				array( 'pomulos', 'Pómulos' ),
				array( 'menton', 'Mentón' ),
				array( 'mandibula', 'Línea mandibular' ),
				array( 'ojeras', 'Ojeras' ),
				array( 'surcos-nasogenianos', 'Surcos nasogenianos' ),
				array( 'arrugas-peribucales', 'Arrugas peribucales' ),
				array( 'blanching', 'Blanching' ),
			) ),
			array( 'neuromoduladores-botox', 'Neuromodulación', array(
				array( 'arrugas-expresion', 'Arrugas de expresión' ),
				array( 'sonrisa-gingival', 'Sonrisa gingival' ),
				array( 'bruxismo', 'Bruxismo' ),
			) ),
		);
		foreach ( $sections as $index => list( $file, $section, $cards ) ) {
			$body .= ce_figma_columns(
				array(
					array( 'class' => 'ce-v3-treatment__media', 'content' => ce_figma_v4_image( 'face/' . $file . '-desktop', '', 'face/' . $file . '-mobile' ) ),
					array( 'class' => 'ce-v3-treatment__copy', 'content' => ce_figma_heading( $section ) . implode( '', array_map( 'ce_figma_paragraph', $data['splits'][ $index ] ) ) ),
				),
				'ce-v3-treatment ce-catalogue-intro' . ( $index ? ' ce-v3-treatment--reverse' : '' )
			);
			$body .= ce_figma_v4_catalogue( $category, $cards, $data['treatments'][ 'face' . ( $index + 1 ) ], 3 );
		}
	} else {
		$body .= ce_figma_v4_catalogue( $category, $card_sets[ $category ], $data['treatments'][ $category ] );
	}
	$mobile_banner = 'body' === $category ? 'body/banner-hero-mobile-1' : $category . '/banner-textura-mobile';
	return $body . ce_figma_v3_banner(
		'No necesitas saber cuál es el tratamiento ideal para ti',
		'Cuéntanos qué quieres mejorar. Durante la valoración, la Dra. Patricia Correa estudiará tu caso y te explicará qué opciones tienen sentido para ti.',
		ce_figma_v4_image( $category . '/banner-textura-desktop', '', $mobile_banner ),
		array(),
		'advanced' === $category ? 'ce-v3-banner--light' : ''
	);
}

function ce_figma_v4_technology_media( $content ) {
	$base = '/wp-content/themes/clinica-eterna/assets/images/';
	$updates = array(
		'figma-v3/treatments/tecnologia-medica-desktop' => 'banner-hero-desktop',
		'figma-v3/treatments/tecnologia-medica-mobile'  => 'banner-hero-mobile',
		'home/skinlab-desktop'                       => 'banner-textura-desktop',
		'home/skinlab-mobile'                        => 'banner-textura-mobile',
	);
	foreach ( array( 'ultraformer-mpt', 'laser-co2-smartx-punto', 'ipl-stellar-m22', 'nanopore', 'presoterapia' ) as $device ) {
		$updates[ 'home/technologies/' . $device ] = $device;
	}
	foreach ( $updates as $old => $new ) {
		$content = str_replace( $base . $old . '.webp', $base . 'figma-v4/technology/' . $new . '.webp', $content );
	}
	return $content;
}

function ce_figma_v4_faqs() {
	$items = array(
		array( '¿Cómo puedo saber qué tratamiento de medicina estética es el más adecuado para mí?', 'Cada piel y cada persona tienen necesidades diferentes. Por eso, en ETERNA recomendamos realizar una valoración médica personalizada antes de elegir un tratamiento. La Dra. Patricia Correa estudiará tu caso, escuchará tus inquietudes y te orientará sobre las opciones de medicina estética más adecuadas según tus características, objetivos y expectativas.' ),
		array( '¿En qué consiste la primera visita de valoración con la Dra. Patricia Correa?', 'En la primera visita hablamos de lo que te gustaría mejorar y revisamos tus antecedentes y tus necesidades. La Dra. Patricia Correa te orientará sobre las opciones que puedes considerar.' ),
		array( '¿Los tratamientos de medicina estética son dolorosos?', 'La sensación depende del procedimiento y de cada persona. En la valoración puedes consultar qué esperar y cómo se pueden manejar las molestias.' ),
		array( '¿Cuántas sesiones necesito y cuánto tiempo duran los resultados?', 'El número de sesiones y la duración de los resultados dependen del tratamiento y de la respuesta individual. Se valoran en consulta.' ),
		array( '¿Los tratamientos requieren tiempo de recuperación o puedo retomar mi rutina habitual?', 'Depende del procedimiento. La clínica te indicará los cuidados posteriores y cuándo puedes retomar tus actividades.' ),
		array( '¿Cómo puedo reservar una cita en ETERNA Medicina Estética en Manresa?', 'Puedes solicitar una cita por teléfono, WhatsApp o correo desde nuestra página de contacto.' ),
	);
	$details = '';
	foreach ( $items as $index => list( $question, $answer ) ) {
		$copy = ce_figma_paragraph( $answer );
		if ( 5 === $index ) {
			$copy .= ce_figma_v3_cta( 'Contactar con la clínica', '/contacto/' );
		}
		$details .= ce_figma_v4_details( $question, $copy, 'ce-faq-item', false );
	}
	return ce_figma_group( 'ce-v4-faqs', ce_figma_heading( 'Preguntas frecuentes', 1 ) . ce_figma_group( 'ce-faq-list', $details ) );
}

function ce_figma_v4_text_blocks( $rows ) {
	$content = '';
	$list = '';
	foreach ( array_merge( $rows, array( array( '', '' ) ) ) as list( $kind, $text ) ) {
		if ( 'li' === $kind ) {
			$list .= ce_figma_block( 'list-item', array(), '<li>' . esc_html( $text ) . '</li>' );
			continue;
		}
		if ( $list ) {
			$content .= ce_figma_block( 'list', array(), '<ul class="wp-block-list">' . $list . '</ul>' );
			$list = '';
		}
		switch ( $kind ) {
			case 'h2':
			case 'h3':
				$content .= ce_figma_heading( $text, (int) substr( $kind, 1 ) );
				break;
			case 'p':
				$content .= ce_figma_paragraph( $text );
				break;
			case 'table':
				$row = '<td>[PROVEEDOR]</td><td>[FINALIDAD]</td><td>[DURACIÓN]</td>';
				$content .= ce_figma_block( 'table', array(), '<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>Nombre de la cookie</th><th>Proveedor</th><th>Finalidad</th><th>Duración</th></tr></thead><tbody><tr><td>[COOKIE 1]</td>' . $row . '</tr><tr><td>[COOKIE 2]</td>' . $row . '</tr><tr><td>[COOKIE 3]</td>' . $row . '</tr></tbody></table></figure>' );
				break;
			case 'image':
				$content .= ce_figma_v4_image( 'blog/' . $text, 'ce-v4-post-photo' );
				break;
		}
	}
	return $content;
}

function ce_figma_v4_blog_content( $key, $asset, $rows ) {
	$photos = 'post1' === $key
		? array( 0 => 'collagen-firmness', 3 => 'collagen-consultation' )
		: array( 0 => 'hyaluronic-consultation', 2 => 'hyaluronic-syringe', 4 => 'hyaluronic-assessment' );
	$with_images = array();
	$section = 0;
	foreach ( $rows as $row ) {
		if ( 'h2' === $row[0] ) {
			if ( isset( $photos[ $section ] ) ) {
				$with_images[] = array( 'image', $photos[ $section ] );
			}
			++$section;
		}
		$with_images[] = $row;
	}
	return ce_figma_group( 'ce-v4-post-cover', ce_figma_v4_image( 'blog/' . $asset . '-hero', '', 'blog/' . $asset . '-hero-mobile' ) ) .
		ce_figma_group( 'ce-v4-post-copy', ce_figma_v4_text_blocks( $with_images ) . ce_figma_v3_cta( 'Agenda tu valoración', '/contacto/' ) );
}

function ce_figma_import_v4() {
	$data = ce_figma_v4_data();
	$pages = array(
		'estetica-avanzada' => array( 'Estética avanzada', ce_figma_v4_category( 'advanced', 'Estética avanzada', $data ) ),
		'medicina-estetica-corporal' => array( 'Medicina estética corporal', ce_figma_v4_category( 'body', 'Medicina estética corporal', $data ) ),
		'medicina-estetica-facial' => array( 'Medicina estética facial', ce_figma_v4_category( 'face', 'Medicina estética facial', $data ) ),
		'tricologia-medicina-capilar' => array( 'Tricología y medicina capilar', ce_figma_v4_category( 'hair', 'Tricología y medicina capilar', $data ) ),
		'faqs' => array( 'Preguntas frecuentes', ce_figma_v4_faqs() ),
		'aviso-legal' => array( 'Aviso legal', ce_figma_v4_text_blocks( $data['legal']['notice'] ) ),
		'politica-privacidad' => array( 'Política de privacidad', ce_figma_v4_text_blocks( $data['legal']['privacy'] ) ),
		'politica-cookies' => array( 'Política de cookies', ce_figma_v4_text_blocks( $data['legal']['cookies'] ) ),
		'terminos-y-condiciones' => array( 'Términos y condiciones', ce_figma_v4_text_blocks( $data['legal']['terms'] ) ),
	);
	foreach ( $pages as $slug => list( $title, $content ) ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page && trim( $page->post_content ) ) {
			echo "{$slug}: contenido existente conservado.\n";
			continue;
		}
		if ( $page ) {
			$result = ce_figma_save_page_content( $page, $content );
		} elseif ( 'terminos-y-condiciones' === $slug ) {
			$result = wp_insert_post( wp_slash( array(
				'post_name'     => $slug,
				'post_title'    => $title,
				'post_type'     => 'page',
				'post_status'   => in_array( '--publish-new', $GLOBALS['argv'], true ) ? 'publish' : 'draft',
				'post_content'  => $content,
				'page_template' => 'page-templates/legal.php',
			) ), true );
		} else {
			fwrite( STDERR, "Falta la página {$slug}. Ejecuta scripts/create-pages.php primero.\n" );
			return false;
		}
		if ( is_wp_error( $result ) ) {
			fwrite( STDERR, $result->get_error_message() . "\n" );
			return false;
		}
		echo "{$slug}: bloques importados.\n";
	}

	$tech = get_page_by_path( 'tecnologia-medica', OBJECT, 'page' );
	if ( $tech ) {
		$content = ce_figma_v4_technology_media( trim( $tech->post_content ) ? $tech->post_content : ce_figma_v3_technology() );
		if ( $content !== $tech->post_content ) {
			$result = ce_figma_save_page_content( $tech, $content );
			if ( is_wp_error( $result ) ) {
				fwrite( STDERR, $result->get_error_message() . "\n" );
				return false;
			}
			echo "tecnologia-medica: fotos actualizadas.\n";
		}
	}

	$posts = array(
		array( 'post1', 'collagen', 'bioestimuladores-de-colageno', 'Bioestimuladores de colágeno: qué son, cómo funcionan y qué resultados esperar' ),
		array( 'post2', 'hyaluronic', 'acido-hialuronico-en-medicina-estetica', 'Ácido hialurónico en medicina estética: mucho más que un aumento de labios' ),
	);
	foreach ( $posts as list( $key, $asset, $slug, $title ) ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $post ) {
			continue;
		}
		$result = wp_insert_post( wp_slash( array(
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_type'    => 'post',
			'post_status'  => in_array( '--publish-new', $GLOBALS['argv'], true ) ? 'publish' : 'draft',
			'post_content' => ce_figma_v4_blog_content( $key, $asset, $data['blog'][ $key ] ),
			'post_excerpt' => $data['blog'][ $key ][0][1],
			'menu_order'   => 'post1' === $key ? 1 : 2,
			'meta_input'   => array( '_ce_blog_card_asset' => $asset . '-card' ),
		) ), true );
		if ( is_wp_error( $result ) ) {
			fwrite( STDERR, $result->get_error_message() . "\n" );
			return false;
		}
		echo "{$slug}: entrada importada.\n";
	}

	// Widgets already edited in WordPress are preserved in every mode.
	return true;
}

if ( in_array( '--v4', $argv, true ) ) {
	exit( ce_figma_import_v4() ? 0 : 2 );
}

if ( in_array( '--v3', $argv, true ) ) {
	exit( ce_figma_import_v3() ? 0 : 2 );
}

if ( in_array( '--home-only', $argv, true ) ) {
	exit( ce_figma_update_page( 'inicio', ce_home_content(), 'Inicio' ) ? 0 : 2 );
}

$results = array(
	ce_figma_update_page( 'inicio', ce_home_content(), 'Inicio' ),
	ce_figma_update_page( 'sobre-nosotros', ce_about_content(), 'Sobre nosotros' ),
	ce_figma_update_page( 'contacto', ce_contact_content(), 'Contacto' ),
);

if ( in_array( false, $results, true ) ) {
	exit( 2 );
}

if ( ! ce_figma_configure_navigation() || ! ce_figma_configure_footer() ) {
	fwrite( STDERR, "No se pudo configurar completamente la navegación o el footer.\n" );
	exit( 2 );
}

echo "Contenido Figma v2 cargado.\n";
