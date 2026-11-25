<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ce_v5_key( $text ) {
	$text = remove_accents( html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' ) );
	return strtolower( preg_replace( '/[^a-zA-Z0-9]+/', '', $text ) );
}

function ce_v5_clean( $text ) {
	return trim( str_replace( array( '**', '\\.', '\\|', '\\_', '\\[', '\\]' ), array( '', '.', '|', '_', '[', ']' ), $text ), " \t\n\r*" );
}

function ce_v5_paragraph( $text ) {
	return '<!-- wp:paragraph --><p>' . ce_v5_inline( $text ) . '</p><!-- /wp:paragraph -->';
}

function ce_v5_inline( $text ) {
	$html = preg_replace( '/(?<!\w)\*([^*\n]+)\*(?!\w)/u', '<em>$1</em>', esc_html( $text ) );
	return preg_replace_callback( '/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/u', static fn( $hit ) => '<a href="' . esc_url( html_entity_decode( $hit[2], ENT_QUOTES, 'UTF-8' ) ) . '">' . $hit[1] . '</a>', $html );
}

function ce_v5_group( $class, $content, $anchor = '' ) {
	$attributes = array( 'className' => $class );
	if ( $anchor ) {
		$attributes['anchor'] = $anchor;
	}
	return '<!-- wp:group ' . wp_json_encode( $attributes ) . ' --><div class="wp-block-group ' . esc_attr( $class ) . '"' . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) . '>' . $content . '</div><!-- /wp:group -->';
}

function ce_v5_image( $file, $alt, $class = '' ) {
	$url = '/wp-content/themes/clinica-eterna/assets/images/figma-v5/' . $file . '.jpg';
	$class = trim( 'ce-theme-image ' . $class );
	return '<!-- wp:image ' . wp_json_encode( array( 'sizeSlug' => 'full', 'linkDestination' => 'none', 'className' => $class ) ) . ' --><figure class="wp-block-image size-full ' . esc_attr( $class ) . '"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"/></figure><!-- /wp:image -->';
}

function ce_v5_cta( $label = 'Agenda tu valoración', $class = 'solid' ) {
	return '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button ' . wp_json_encode( array( 'className' => 'ce-button ce-button--' . $class ) ) . ' --><div class="wp-block-button ce-button ce-button--' . esc_attr( $class ) . '"><a class="wp-block-button__link wp-element-button" href="/contacto/">' . esc_html( $label ) . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
}

function ce_v5_card( $entry, $file, $index = 0 ) {
	$image = ce_v5_image( $file, $entry['title'], 'ce-image-card__image' );
	$copy = implode( '', array_map( 'ce_v5_paragraph', $entry['paragraphs'] ) );
	if ( ! $entry['hold'] ) {
		$copy .= ce_v5_cta( $entry['cta'] ?? 'Agenda tu valoración' );
	}
	$class = 'ce-v3-card__details' . ( $index > 0 && $index < 3 ? ' ce-v3-card__details--desktop-open' : '' );
	$details = '<!-- wp:details ' . wp_json_encode( array( 'className' => $class, 'showContent' => 0 === $index ) ) . ' --><details class="wp-block-details ' . esc_attr( $class ) . '"' . ( 0 === $index ? ' open' : '' ) . '><summary>' . esc_html( $entry['summary'] ?? 'Saber más' ) . '</summary>' . $copy . '</details><!-- /wp:details -->';
	return ce_v5_group( 'ce-v3-card', ce_v5_group( 'ce-image-card', $image . ce_v5_heading( $entry['title'], 2, false ) ) . $details, $entry['anchor'] ?? sanitize_title( $entry['title'] ) );
}

function ce_v5_regeneration( $data ) {
	$files = array( 'bioestimulacion-colageno', 'profhilo-structura', 'skinboosters', 'polinucleotidos-pdrn', 'prp', 'exosomas', 'nctf-biorevitalizacion', 'hidratacion-profunda-revitalizacion-cutanea', 'tratamientos-acne', 'peeling-medico', 'protocolos-regenerativos' );
	$hero = ce_v5_group( 'ce-v3-hero ce-v5-regeneration-hero', ce_v5_group( 'ce-v3-hero__media', ce_v5_image( 'regeneration/hero-desktop', '', 'ce-desktop-only' ) . ce_v5_image( 'regeneration/hero-mobile', '', 'ce-mobile-only' ) ) . ce_v5_group( 'ce-v3-hero__copy', ce_v5_heading( 'Regeneración y calidad de la piel', 1 ) ) );
	$cards = '';
	foreach ( $data['entries'] as $index => $entry ) {
		$cards .= ce_v5_card( $entry, 'regeneration/' . $files[ $index ], $index );
	}
	$banner = ce_v5_group( 'ce-v3-banner', ce_v5_group( 'ce-v3-banner__media', ce_v5_image( 'regeneration/banner-textura-desktop', '', 'ce-desktop-only' ) . ce_v5_image( 'regeneration/banner-textura-mobile', '', 'ce-mobile-only' ) ) . ce_v5_group( 'ce-v3-banner__copy', ce_v5_heading( 'No necesitas saber cuál es el tratamiento ideal para ti' ) . ce_v5_paragraph( 'Cuéntanos qué quieres mejorar. Durante la valoración, la Dra. Patricia Correa estudiará tu caso y te explicará qué opciones tienen sentido para ti.' ) . ce_v5_cta( 'Pide tu cita de valoración', 'outline' ) ) );
	return $hero . ce_v5_group( 'ce-v3-cards', $cards ) . $banner;
}

function ce_v5_heading( $title, $level = 2, $with_anchor = true ) {
	$anchor = sanitize_title( $title );
	if ( ! $with_anchor ) {
		return '<!-- wp:heading ' . wp_json_encode( array( 'level' => $level ) ) . ' --><h' . $level . ' class="wp-block-heading">' . esc_html( $title ) . '</h' . $level . '><!-- /wp:heading -->';
	}
	return '<!-- wp:heading ' . wp_json_encode( array( 'level' => $level, 'anchor' => $anchor ) ) . ' --><h' . $level . ' class="wp-block-heading" id="' . esc_attr( $anchor ) . '">' . esc_html( $title ) . '</h' . $level . '><!-- /wp:heading -->';
}

function ce_v5_document() {
	$source = file_get_contents( __DIR__ . '/v5-source.md' );
	$parts = preg_split( '/^## \*?\*?SEO TITLE\*?\*?\s*$/m', $source );
	$slugs = array( 'objetivos', 'estetica-avanzada', 'tecnologia-medica', 'medicina-estetica-facial', 'regeneracion-calidad-piel', 'medicina-estetica-corporal', 'tricologia-medicina-capilar' );
	$result = array();
	foreach ( $slugs as $index => $slug ) {
		$part = $parts[ $index + 1 ];
		if ( 'tricologia-medicina-capilar' === $slug ) {
			$part = preg_split( '/^### \*\*1\\\\?[.] ¿Cómo/mu', $part )[0];
		}
		preg_match( '/^\s*\*(.+)\*\s*$/m', $part, $title );
		preg_match( '/METADESCRIPCIÓN\*?\*?\s*\n\s*\*(.+)\*/u', $part, $description );
		$entries = array();
		preg_match_all( '/^### (.+)\R([\s\S]*?)(?=^#{1,3} |\z)/m', $part, $sections, PREG_SET_ORDER );
		foreach ( $sections as $section ) {
			$label = ce_v5_clean( $section[1] );
			if ( ! preg_match( '/^(?:[0-9]+[.] |BIOESTIMULACIÓN)/u', $label ) ) {
				continue;
			}
			$label = preg_replace( '/^[0-9]+\.\s*|\s*\(⚠️.*$/u', '', $label );
			$paragraphs = array();
			foreach ( preg_split( '/\R\s*\R/', trim( $section[2] ) ) as $paragraph ) {
				$text = ce_v5_clean( $paragraph );
				if ( ! $text || '---' === $text || preg_match( '/^(?:BOTÓN|CTA):/u', $text ) ) {
					continue;
				}
				$paragraphs[] = $text;
			}
			$entries[] = array( 'title' => $label, 'paragraphs' => $paragraphs, 'hold' => str_contains( $section[2], 'CTA: PENDIENTE' ) );
		}
		$result[ $slug ] = array( 'title' => ce_v5_clean( $title[1] ?? '' ), 'description' => ce_v5_clean( $description[1] ?? '' ), 'entries' => $entries );
	}
	$legal_slugs = array( 'aviso-legal', 'politica-privacidad', 'politica-cookies', 'terminos-y-condiciones', 'bioestimuladores-de-colageno', 'acido-hialuronico-en-medicina-estetica' );
	$legal_parts = preg_split( '/^# \*\*.+\*\*\s*$/m', $source );
	foreach ( $legal_slugs as $index => $slug ) {
		$markdown = preg_split( '/^(?:Banner cookies:|\*\*Título SEO)/mu', $legal_parts[ $index + 1 ] )[0];
		$result[ $slug ] = array( 'markdown' => $markdown, 'entries' => array(), 'type' => $index < 4 ? 'page' : 'post' );
		if ( $index >= 4 && preg_match( '/\*\*Título SEO \(H1\):\*\* (.+)\R+\*\*Metadescripción:\*\* (.+)/u', $legal_parts[ $index ], $seo ) ) {
			$result[ $slug ]['title'] = $seo[1];
			$result[ $slug ]['description'] = $seo[2];
		}
	}
	preg_match( '/^### \*\*1\\\\?[.] ¿Cómo[\s\S]*?(?=^# )/mu', $source, $faq );
	$result['faqs'] = array( 'markdown' => $faq[0] ?? '', 'entries' => array() );
	return $result;
}

function ce_v5_markdown( $source ) {
	$content = '';
	foreach ( preg_split( '/\R\s*\R/', trim( $source ) ) as $part ) {
		$part = trim( $part );
		if ( ! $part || '---' === $part || preg_match( '/^#{1,3}\s*$/', $part ) || preg_match( '/^(?:\[?BOTÓN:|TABLA PENDIENTE)/u', ce_v5_clean( $part ) ) ) {
			continue;
		}
		if ( preg_match( '/^(#{2,3}) (.+)$/s', $part, $heading ) ) {
			$content .= ce_v5_heading( ce_v5_clean( $heading[2] ), strlen( $heading[1] ) );
		} elseif ( preg_match( '/^[-*] /', $part ) ) {
			$list = '';
			foreach ( preg_split( '/\R(?=[-*] )/', $part ) as $item ) {
				$list .= '<!-- wp:list-item --><li>' . ce_v5_inline( ce_v5_clean( preg_replace( '/^[-*] /', '', $item ) ) ) . '</li><!-- /wp:list-item -->';
			}
			$content .= '<!-- wp:list --><ul class="wp-block-list">' . $list . '</ul><!-- /wp:list -->';
		} elseif ( str_starts_with( $part, '|' ) ) {
			$rows = array_filter( explode( "\n", $part ), static fn( $row ) => ! preg_match( '/^\|[ :|\\-]+$/', $row ) );
			$html = '';
			foreach ( $rows as $row ) {
				if ( str_contains( $row, 'AÑADIR SEGÚN AUDITORÍA' ) ) {
					continue;
				}
				$html .= '<tr><td>' . implode( '</td><td>', array_map( static fn( $cell ) => esc_html( ce_v5_clean( $cell ) ), explode( '|', trim( $row, " |\r" ) ) ) ) . '</td></tr>';
			}
			$content .= '<!-- wp:table --><figure class="wp-block-table"><table class="has-fixed-layout"><tbody>' . $html . '</tbody></table></figure><!-- /wp:table -->';
		} else {
			$content .= ce_v5_paragraph( ce_v5_clean( $part ) );
		}
	}
	return $content;
}

function ce_v5_replace_details( $blocks, $entries, &$matched ) {
	foreach ( $blocks as &$block ) {
		$class = $block['attrs']['className'] ?? '';
		if ( 'core/heading' === $block['blockName'] && in_array( ce_v5_key( $block['innerHTML'] ), array( 'acidohialuronicoyarmonizacionfacial', 'acidhialuroniciharmonitzaciofacial' ), true ) ) {
			$anchor = 'acido-hialuronico-y-armonizacion-facial';
			$block['attrs']['anchor'] = $anchor;
			$tag = new WP_HTML_Tag_Processor( $block['innerHTML'] );
			$tag->next_tag();
			$tag->set_attribute( 'id', $anchor );
			$block['innerHTML'] = $tag->get_updated_html();
			$block['innerContent'] = array( $block['innerHTML'] );
		}
		if ( 'ce-v3-card' === $class ) {
			$html = serialize_block( $block );
			preg_match( '/<h[23][^>]*>(.*?)<\/h[23]>/s', $html, $heading );
			$key = ce_v5_key( $heading[1] ?? '' );
			foreach ( $entries as $entry ) {
				$entry_key = ce_v5_key( $entry['title'] );
				$aliases = array( 'protocolophytocosm' => 'protocolosphytocosm', 'protocolphytocosm' => 'protocolsphytocosm', 'calidaddelapielluminosidadehidratacion' => 'calidaddelapielluminosidadehidratacion', 'laserco2smartxdepunto' => 'laserco2smartxidepunto' );
				$key = $aliases[ $key ] ?? $key;
				if ( $key !== $entry_key ) {
					continue;
				}
				$copy = implode( '', array_map( 'ce_v5_paragraph', $entry['paragraphs'] ) );
				if ( in_array( $entry_key, array( 'protocolosphytocosm', 'protocolsphytocosm' ), true ) ) {
					$html = preg_replace_callback( '/(<h[23][^>]*>).*?(<\/h[23]>)/s', static fn( $hit ) => $hit[1] . esc_html( $entry['title'] ) . $hit[2], $html, 1 );
				}
				$html = preg_replace_callback( '/(<!-- wp:details[^>]*-->\s*<details[^>]*><summary>.*?<\/summary>)(.*?)(<\/details>\s*<!-- \/wp:details -->)/s', static function ( $hit ) use ( $copy, $entry ) {
					preg_match( '/<!-- wp:buttons[\s\S]*<!-- \/wp:buttons -->/', $hit[2], $button );
					return $hit[1] . $copy . ( $entry['hold'] ? '' : ( $button[0] ?? '' ) ) . $hit[3];
				}, $html );
				$parsed = parse_blocks( $html );
				$block = $parsed[0];
				$anchor = $entry['anchor'] ?? sanitize_title( $entry['title'] );
				$block['attrs']['anchor'] = $anchor;
				if ( isset( $block['innerContent'][0] ) ) {
					$tag = new WP_HTML_Tag_Processor( $block['innerContent'][0] );
					if ( $tag->next_tag() ) {
						$tag->set_attribute( 'id', $anchor );
						$block['innerContent'][0] = $tag->get_updated_html();
					}
				}
				if ( ! empty( $entry['target'] ) ) {
					$html = serialize_block( $block );
					$html = preg_replace_callback( '/(<a[^>]*href=")[^"]*("[^>]*>)(.*?)(<\/a>)/s', static fn( $hit ) => $hit[1] . esc_url( $entry['target'] ) . $hit[2] . $hit[3] . $hit[4], $html );
					$block = parse_blocks( $html )[0];
				}
				$matched[] = $entry['title'];
				break;
			}
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = ce_v5_replace_details( $block['innerBlocks'], $entries, $matched );
		}
	}
	unset( $block );
	return $blocks;
}

function ce_v5_update_content( $post, $data, &$matched ) {
	if ( 'regeneracion-calidad-piel' === $post->post_name ) {
		$matched = array_column( $data['entries'], 'title' );
		return ce_v5_regeneration( $data );
	}
	if ( isset( $data['markdown'] ) ) {
		$copy = ce_v5_markdown( $data['markdown'] );
		if ( 'faqs' === $post->post_name ) {
			preg_match_all( '/^### (.+)\R([\s\S]*?)(?=^### |\z)/m', $data['markdown'], $rows, PREG_SET_ORDER );
			$copy = ce_v5_heading( 'Preguntas frecuentes', 1 );
			foreach ( $rows as $row ) {
				$question = preg_replace( '/^[0-9]+[.]\s*/', '', ce_v5_clean( $row[1] ) );
				$copy .= '<!-- wp:details {"className":"ce-faq-item"} --><details class="wp-block-details ce-faq-item"><summary>' . esc_html( $question ) . '</summary>' . ce_v5_markdown( $row[2] ) . '</details><!-- /wp:details -->';
			}
			$copy = '<!-- wp:group {"className":"ce-v4-faqs"} --><div class="wp-block-group ce-v4-faqs">' . $copy . '</div><!-- /wp:group -->';
		}
		if ( 'post' === $post->post_type ) {
			$blocks = parse_blocks( $post->post_content );
			foreach ( $blocks as &$block ) {
				if ( 'ce-v4-post-copy' === ( $block['attrs']['className'] ?? '' ) ) {
					$photos = array();
					$section = 0;
					foreach ( $block['innerBlocks'] as $child ) {
						if ( 'core/heading' === $child['blockName'] && 2 === ( $child['attrs']['level'] ?? 2 ) ) {
							++$section;
						}
						if ( 'core/image' === $child['blockName'] ) {
							$photos[ $section ][] = $child;
						}
					}
					$revised = array();
					$section = 0;
					foreach ( parse_blocks( $copy ) as $child ) {
						if ( 'core/heading' === $child['blockName'] && 2 === ( $child['attrs']['level'] ?? 2 ) ) {
							$revised = array_merge( $revised, $photos[ $section ] ?? array() );
							++$section;
						}
						$revised[] = $child;
					}
					$block['innerBlocks'] = array_merge( $revised, $photos[ $section ] ?? array(), parse_blocks( ce_v5_cta() ) );
					$block['innerContent'] = array_merge( array( '<div class="wp-block-group ce-v4-post-copy">' ), array_fill( 0, count( $block['innerBlocks'] ), null ), array( '</div>' ) );
				}
			}
			unset( $block );
			$copy = serialize_blocks( $blocks );
		}
		$matched[] = 'Documento completo';
		return $copy;
	}
	$content = $post->post_content;
	if ( 'tecnologia-medica' === $post->post_name ) {
		$blocks = parse_blocks( $content );
		foreach ( $blocks as &$block ) {
			if ( 'ce-v3-cards' === ( $block['attrs']['className'] ?? '' ) ) {
				$children = array();
				foreach ( $block['innerBlocks'] as $child ) {
					if ( false === stripos( serialize_block( $child ), 'dermalux-flex-md' ) ) {
						$children[] = $child;
					}
				}
				$children[] = parse_blocks( ce_v5_card( $data['entries'][5], 'dermalux-flex-md', 5 ) )[0];
				$block['innerBlocks'] = $children;
				$block['innerContent'] = array_merge( array( $block['innerContent'][0] ), array_fill( 0, count( $children ), null ), array( end( $block['innerContent'] ) ) );
			}
		}
		unset( $block );
		$content = serialize_blocks( $blocks );
	}
	$content = serialize_blocks( ce_v5_replace_details( parse_blocks( $content ), $data['entries'], $matched ) );
	if ( 'medicina-estetica-facial' === $post->post_name ) {
		$content = str_replace( 'pérdida de volumen. mejorar', 'pérdida de volumen, mejorar', $content );
		$content = preg_replace( '/<h2 class="wp-block-heading">Ácido hialurónico y armonización facial<\/h2>/', '<h2 class="wp-block-heading" id="acido-hialuronico-y-armonizacion-facial">Ácido hialurónico y armonización facial</h2>', $content );
		$content = str_replace( '<!-- wp:heading -->' . "\n" . '<h2 class="wp-block-heading" id="acido-hialuronico-y-armonizacion-facial">', '<!-- wp:heading {"anchor":"acido-hialuronico-y-armonizacion-facial"} -->' . "\n" . '<h2 class="wp-block-heading" id="acido-hialuronico-y-armonizacion-facial">', $content );
	}
	return $content;
}

function ce_v5_objective_links( $data ) {
	$targets = array(
		'/medicina-estetica-facial/#arrugas-de-expresion',
		'/medicina-estetica-facial/#acido-hialuronico-y-armonizacion-facial',
		'/tecnologia-medica/#ultraformer-mpt',
		'/regeneracion-calidad-piel/#skinboosters',
		'/regeneracion-calidad-piel/#tratamientos-para-el-acne',
		'/tecnologia-medica/#ipl-stellar-m22',
		'/medicina-estetica-corporal/#rejuvenecimiento-de-manos-y-escote',
		'/medicina-estetica-corporal/#tratamiento-anticelulitico',
		'/medicina-estetica-corporal/#aumento-de-gluteos',
		'/medicina-estetica-corporal/#hiperhidrosis',
		'/tricologia-medicina-capilar/#mesoterapia-capilar',
		'/medicina-estetica-facial/#bruxismo',
	);
	foreach ( $data['objetivos']['entries'] as $index => &$entry ) {
		$entry['target'] = $targets[ $index ];
	}
	unset( $entry );
	return $data;
}

function ce_v5_cards( $blocks ) {
	$result = array();
	foreach ( $blocks as $block ) {
		if ( 'ce-v3-card' === ( $block['attrs']['className'] ?? '' ) ) {
			$html = serialize_block( $block );
			preg_match( '/<h[23][^>]*>(.*?)<\/h[23]>/s', $html, $heading );
			preg_match_all( '/<p[^>]*>(.*?)<\/p>/s', $html, $paragraphs );
			$result[] = array( 'title' => html_entity_decode( wp_strip_all_tags( $heading[1] ), ENT_QUOTES, 'UTF-8' ), 'paragraphs' => array_map( 'wp_strip_all_tags', $paragraphs[1] ) );
		} else {
			$result = array_merge( $result, ce_v5_cards( $block['innerBlocks'] ) );
		}
	}
	return $result;
}

function ce_v5_ca_links( $content ) {
	$tag = new WP_HTML_Tag_Processor( $content );
	while ( $tag->next_tag( 'A' ) ) {
		$href = $tag->get_attribute( 'href' );
		if ( ! is_string( $href ) || ! str_starts_with( $href, '/' ) || str_starts_with( $href, '/ca/' ) ) {
			continue;
		}
		$parts = explode( '#', $href, 2 );
		$id = url_to_postid( home_url( $parts[0] ) );
		$translated = $id ? pll_get_post( $id, 'ca' ) : 0;
		if ( $translated ) {
			$tag->set_attribute( 'href', get_permalink( $translated ) . ( isset( $parts[1] ) ? '#' . $parts[1] : '' ) );
		}
	}
	return $tag->get_updated_html();
}

function ce_v5_ca_content( $original, $translated, $data ) {
	$translations = json_decode( file_get_contents( __DIR__ . '/v5-ca.json' ), true );
	if ( isset( $data['markdown'] ) && 'faqs' !== $original->post_name ) {
		return ce_v5_ca_links( ce_v5_ca_document( $translated->post_content, $original->post_name ) );
	}
	if ( 'faqs' === $original->post_name ) {
		$index = 0;
		return preg_replace_callback( '/(<summary>.*?<\/summary>)([\s\S]*?)(<\/details>)/', static function ( $hit ) use ( $translations, &$index ) {
			return $hit[1] . ce_v5_paragraph( $translations['faqs'][ $index++ ] ) . $hit[3];
		}, $translated->post_content );
	}
	if ( 'regeneracion-calidad-piel' === $original->post_name ) {
		$titles = array( 'Bioestimulació de col·lagen', 'Profhilo / Profhilo Structura', 'Skinboosters', 'Polinucleòtids / PDRN', 'PRP (plasma ric en plaquetes)', 'Exosomes', 'NCTF / Biorevitalització', 'Hidratació profunda i revitalització cutània', 'Tractaments per a l’acne', 'Peelings mèdics', 'Altres protocols regeneratius' );
		foreach ( $data['entries'] as $index => &$entry ) {
			$entry['paragraphs'] = $translations[ $entry['title'] ];
			$entry['anchor'] = sanitize_title( $entry['title'] );
			$entry['title'] = $titles[ $index ];
			$entry['cta'] = 'Demana una valoració';
			$entry['summary'] = 'Més informació';
		}
		unset( $entry );
		$content = ce_v5_regeneration( $data );
		$content = strtr( $content, array( 'Regeneración y calidad de la piel' => 'Regeneració i qualitat de la pell', 'No necesitas saber cuál es el tratamiento ideal para ti' => 'No cal que sàpigues quin tractament et convé', 'Cuéntanos qué quieres mejorar. Durante la valoración, la Dra. Patricia Correa estudiará tu caso y te explicará qué opciones tienen sentido para ti.' => 'Explica’ns què vols millorar. Durant la valoració, la Dra. Patricia Correa estudiarà el teu cas i t’explicarà quines opcions et poden convenir.', 'Pide tu cita de valoración' => 'Demana cita per a una valoració' ) );
		return ce_v5_ca_links( $content );
	}
	$spanish_cards = ce_v5_cards( parse_blocks( $original->post_content ) );
	$catalan_cards = ce_v5_cards( parse_blocks( $translated->post_content ) );
	$entries = array();
	foreach ( $catalan_cards as $index => $card ) {
		$key = ce_v5_key( $spanish_cards[ $index ]['title'] ?? '' );
		foreach ( $data['entries'] as $entry ) {
			$entry_key = ce_v5_key( $entry['title'] );
			if ( 'protocolophytocosm' === $key ) {
				$key = 'protocolosphytocosm';
			}
			if ( $key !== $entry_key ) {
				continue;
			}
			$entry['paragraphs'] = $translations[ $original->post_name . ':' . $entry['title'] ] ?? $translations[ $entry['title'] ] ?? $card['paragraphs'];
			$entry['anchor'] = sanitize_title( $entry['title'] );
			$entry['title'] = $card['title'];
			if ( 'protocolosphytocosm' === $entry_key ) {
				$entry['title'] = 'Protocols Phytocosm';
			}
			$entries[] = $entry;
		}
	}
	$matched = array();
	$blocks = ce_v5_replace_details( parse_blocks( $translated->post_content ), $entries, $matched );
	if ( 'tecnologia-medica' === $original->post_name ) {
		foreach ( $blocks as &$block ) {
			if ( 'ce-v3-cards' === ( $block['attrs']['className'] ?? '' ) ) {
				$entry = $data['entries'][5];
				$entry['paragraphs'] = $translations['DERMALUX FLEX MD'];
				$entry['summary'] = 'Més informació';
				$entry['cta'] = 'Demana cita';
				$children = array_values( array_filter( $block['innerBlocks'], static fn( $child ) => false === stripos( serialize_block( $child ), 'dermalux-flex-md' ) ) );
				$children[] = parse_blocks( ce_v5_card( $entry, 'dermalux-flex-md', 5 ) )[0];
				$block['innerBlocks'] = $children;
				$block['innerContent'] = array_merge( array( $block['innerContent'][0] ), array_fill( 0, count( $children ), null ), array( end( $block['innerContent'] ) ) );
			}
		}
		unset( $block );
	}
	return ce_v5_ca_links( serialize_blocks( $blocks ) );
}

function ce_v5_ca_document( $content, $slug ) {
	// Repair existing native Catalan blocks, preserving reviewed translations and images.
	if ( 'acido-hialuronico-en-medicina-estetica' === $slug ) {
		$content = str_replace( 'En valorar el tractament també es tenen en compte les proporcions de la resta del rostre.', 'L’objectiu s’ha d’establir tenint en compte la forma natural dels llavis i la seva relació amb la resta del rostre.', $content );
	}
	$labels = array();
	if ( 'aviso-legal' === $slug ) {
		$labels = array( 'Domicili professional:', 'Telèfon de contacte:', 'Correu electrònic:', 'Lloc web:', 'Directora mèdica:', 'Número de col·legiada i col·legi professional:', 'Número d’autorització o registre sanitari del centre:', 'Dades d’inscripció registral de l’entitat:' );
	} elseif ( 'politica-privacidad' === $slug ) {
		$labels = array( 'NIF / CIF:', 'Retirada del consentiment' );
		if ( ! str_contains( $content, 'Quan es produeixin transferències internacionals' ) ) {
			$content = preg_replace( '/(?=<!-- wp:paragraph[^>]*-->\s*<p[^>]*>\[IDENTIFIQUEU ELS PROVEÏDORS UTILITZATS)/u', ce_v5_paragraph( 'Quan es produeixin transferències internacionals, ETERNA haurà de garantir que es fan d’acord amb els mecanismes i els requisits previstos al RGPD.' ), $content, 1 );
		}
	} elseif ( 'politica-cookies' === $slug ) {
		$labels = array( 'Correu electrònic:' );
		foreach ( array( 'Galetes tècniques o necessàries', 'Galetes de preferències o personalització', 'Galetes analítiques', 'Galetes publicitàries' ) as $heading ) {
			$content = preg_replace( '/<!-- wp:paragraph[^>]*-->\s*<p[^>]*>' . preg_quote( $heading, '/' ) . '<\/p>\s*<!-- \/wp:paragraph -->/u', ce_v5_heading( $heading, 3 ), $content );
		}
		$content = preg_replace( '/<!-- wp:paragraph[^>]*-->\s*<p[^>]*>Galetes i tecnologies de tercers\. /u', ce_v5_heading( 'Galetes i tecnologies de tercers', 3 ) . '<!-- wp:paragraph --><p>', $content );
		$content = preg_replace( '/(<p[^>]*>)clinica@eternamedicinaestetica.com(<\/p>)/', '$1info@eternamedicinaestetica.com$2', $content );
	}
	foreach ( $labels as $label ) {
		$content = preg_replace_callback( '/(<li[^>]*>)([\s\S]*?)(<\/li>)/', static function ( $hit ) use ( $label ) {
			return $hit[1] . str_replace( ' ' . $label, '</li><!-- /wp:list-item --><!-- wp:list-item --><li>' . $label, $hit[2] ) . $hit[3];
		}, $content );
	}
	foreach ( array( 'www.eternamedicinaestetica.com', 'www.aepd.es' ) as $domain ) {
		$content = preg_replace( '/(?<![\w\/"=>])' . preg_quote( $domain, '/' ) . '(?![\w\/<])/', '<a href="https://' . $domain . '/">' . $domain . '</a>', $content );
	}
	return serialize_blocks( parse_blocks( $content ) );
}

add_action( 'admin_menu', static function () {
	add_management_page( 'Revisión editorial v5', 'Revisión editorial v5', 'manage_options', 'ce-v5', 'ce_v5_admin' );
} );

function ce_v5_home_dermalux( $blocks, $in_technologies = false ) {
	foreach ( $blocks as &$block ) {
		$class = $block['attrs']['className'] ?? '';
		$in_section = $in_technologies || in_array( 'ce-home-section--technologies', explode( ' ', $class ), true );
		if ( $in_section && 'core/heading' === $block['blockName'] && str_contains( ce_v5_key( $block['innerHTML'] ), 'smartxdepun' ) ) {
			$block['innerHTML'] = str_replace( array( 'SmartX de punto', 'SmartX de Punto', 'SMARTX DE PUNTO', 'SmartX de punt' ), array( 'SmartXide Punto', 'SmartXide Punto', 'SMARTXIDE PUNTO', 'SmartXide Punto' ), $block['innerHTML'] );
			$block['innerContent'] = array( $block['innerHTML'] );
		}
		if ( $in_section && 'core/image' === $block['blockName'] ) {
			$block['innerHTML'] = str_replace( array( 'SmartX de punto', 'SmartX de punt' ), 'SmartXide Punto', $block['innerHTML'] );
			$block['innerContent'] = array( $block['innerHTML'] );
		}
		if ( $in_section && in_array( 'ce-carousel__track', explode( ' ', $class ), true ) && false === stripos( serialize_block( $block ), 'dermalux-flex-md' ) ) {
			$card = ce_v5_group( 'ce-image-card ce-carousel__item', ce_v5_image( 'dermalux-flex-md', 'Dermalux Flex MD', 'ce-image-card__image' ) . ce_v5_heading( 'Dermalux Flex MD', 3, false ) );
			$block['innerBlocks'][] = parse_blocks( $card )[0];
			array_splice( $block['innerContent'], -1, 0, array( null ) );
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = ce_v5_home_dermalux( $block['innerBlocks'], $in_section );
		}
	}
	unset( $block );
	return $blocks;
}

function ce_v5_home_admin() {
	if ( isset( $_POST['ce_v5_home'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] ) {
		check_admin_referer( 'ce-v5-home' );
		$home = get_page_by_path( 'inicio' );
		$ids = $home ? array( $home->ID ) : array();
		if ( $home && function_exists( 'pll_get_post' ) ) {
			$ids[] = pll_get_post( $home->ID, 'ca' );
		}
		foreach ( array_unique( array_filter( $ids ) ) as $id ) {
			$post = get_post( $id );
			$content = serialize_blocks( ce_v5_home_dermalux( parse_blocks( $post->post_content ) ) );
			if ( $content === $post->post_content ) {
				echo '<p>' . esc_html( $post->post_title ) . ': Dermalux ya está incluido.</p>';
				continue;
			}
			wp_save_post_revision( $id );
			$result = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $content ) ), true );
			echo '<p>' . esc_html( $post->post_title ) . ': ' . esc_html( is_wp_error( $result ) ? $result->get_error_message() : 'Dermalux añadido a Tecnologías.' ) . '</p>';
		}
	}
	echo '<form method="post">';
	wp_nonce_field( 'ce-v5-home' );
	echo '<input type="hidden" name="ce_v5_home" value="1">';
	submit_button( 'Añadir Dermalux a Inicio ES y CA', 'primary', 'ce_v5_home_submit' );
	echo '</form>';
}

function ce_v5_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$data = ce_v5_objective_links( ce_v5_document() );
	$apply = 'POST' === $_SERVER['REQUEST_METHOD'] && ! isset( $_POST['ce_v5_home'] );
	if ( $apply ) {
		check_admin_referer( 'ce-v5-import' );
	}
	echo '<div class="wrap"><h1>Revisión editorial v5</h1><p>Texto de referencia: Textos clínica - Eterna. Se conservan los bloques e imágenes existentes y las revisiones de WordPress.</p><table class="widefat"><thead><tr><th>Página</th><th>Textos encontrados</th><th>Estado</th></tr></thead><tbody>';
	foreach ( $data as $slug => $page_data ) {
		$post = get_page_by_path( $slug, OBJECT, $page_data['type'] ?? 'page' );
		if ( ! $post ) {
			continue;
		}
		$matched = array();
		$content = ce_v5_update_content( $post, $page_data, $matched );
		$status = 'Vista previa';
		if ( $apply ) {
			wp_save_post_revision( $post->ID );
			$result = $content === $post->post_content ? $post->ID : wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $content ) ), true );
			if ( is_wp_error( $result ) ) {
				$status = $result->get_error_message();
			} else {
				if ( isset( $page_data['title'] ) ) {
					update_post_meta( $post->ID, '_ce_seo_title', $page_data['title'] );
					update_post_meta( $post->ID, '_ce_seo_description', $page_data['description'] );
				}
				$status = 'Actualizado';
				if ( function_exists( 'pll_get_post' ) ) {
					$catalan_id = pll_get_post( $post->ID, 'ca' );
					if ( $catalan_id ) {
						$catalan = get_post( $catalan_id );
						$seo = json_decode( file_get_contents( __DIR__ . '/v5-ca-seo.json' ), true );
						if ( isset( $seo[ $slug ] ) ) {
							update_post_meta( $catalan_id, '_ce_seo_title', $seo[ $slug ][0] );
							update_post_meta( $catalan_id, '_ce_seo_description', $seo[ $slug ][1] );
						}
						$ca_content = ce_v5_ca_content( get_post( $post->ID ), $catalan, $page_data );
						if ( $ca_content !== $catalan->post_content ) {
							wp_save_post_revision( $catalan_id );
							$ca_result = wp_update_post( wp_slash( array( 'ID' => $catalan_id, 'post_content' => $ca_content ) ), true );
							if ( is_wp_error( $ca_result ) ) {
								$status = $ca_result->get_error_message();
							}
						}
					}
				}
			}
		}
		$total = isset( $page_data['markdown'] ) ? 1 : count( $page_data['entries'] );
		echo '<tr><td>' . esc_html( $post->post_title ) . '</td><td>' . count( $matched ) . ' / ' . $total . '</td><td>' . esc_html( $status ) . '</td></tr>';
	}
	echo '</tbody></table><form method="post">';
	wp_nonce_field( 'ce-v5-import' );
	submit_button( 'Aplicar correcciones del documento' );
	echo '</form>';
	ce_v5_home_admin();
	$report = array();
	foreach ( $data as $slug => $page_data ) {
		$original = get_page_by_path( $slug, OBJECT, $page_data['type'] ?? 'page' );
		if ( ! $original ) {
			continue;
		}
		$record = array( 'source' => $page_data, 'missing' => array() );
		foreach ( $page_data['entries'] as $entry ) {
			foreach ( $entry['paragraphs'] as $paragraph ) {
				if ( ! str_contains( ce_v5_key( $original->post_content ), ce_v5_key( $paragraph ) ) ) {
					$record['missing'][] = $paragraph;
				}
			}
		}
		foreach ( array( 'es' => $original->ID, 'ca' => function_exists( 'pll_get_post' ) ? pll_get_post( $original->ID, 'ca' ) : 0 ) as $language => $id ) {
			$post = $id ? get_post( $id ) : null;
			if ( ! $post ) {
				$record[ $language ] = null;
				continue;
			}
			preg_match_all( '/<(h[1-6]|p|li|td|th|summary)[^>]*>([\s\S]*?)<\/\1>/', $post->post_content, $texts, PREG_SET_ORDER );
			preg_match_all( '/<img[^>]*src="([^"]+)"/', $post->post_content, $images );
			$record[ $language ] = array(
				'id' => $id,
				'content_hash' => hash( 'sha256', $post->post_content ),
				'url' => get_permalink( $id ),
				'title' => $post->post_title,
				'texts' => array_map( static fn( $match ) => array( $match[1], html_entity_decode( wp_strip_all_tags( $match[2] ), ENT_QUOTES, 'UTF-8' ) ), $texts ),
				'cards' => ce_v5_cards( parse_blocks( $post->post_content ) ),
				'images' => $images[1],
				'seo_title' => get_post_meta( $id, '_ce_seo_title', true ),
				'seo_description' => get_post_meta( $id, '_ce_seo_description', true ),
			);
		}
		$report[ $slug ] = $record;
	}
	echo '<h2>Comprobación de contenido ES / CA</h2><textarea id="ce-v5-audit" readonly rows="8" style="width:100%">' . esc_textarea( wp_json_encode( $report, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) . '</textarea>';
	echo '</div>';
}

add_filter( 'pre_get_document_title', static function ( $title ) {
	$custom = is_singular() ? get_post_meta( get_queried_object_id(), '_ce_seo_title', true ) : '';
	return $custom ?: $title;
} );

add_action( 'wp_head', static function () {
	$description = is_singular() ? get_post_meta( get_queried_object_id(), '_ce_seo_description', true ) : '';
	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}, 2 );
