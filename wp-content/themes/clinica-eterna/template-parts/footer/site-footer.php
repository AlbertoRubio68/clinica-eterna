<?php
/**
 * Footer reutilizable y configurable del sitio.
 *
 * @package ClinicaEterna
 */

$footer_columns = array(
	'footer-contacto' => __( 'Contacto', 'clinica-eterna' ),
	'footer-horario'  => __( 'Horario clínica', 'clinica-eterna' ),
	'footer-servicios' => __( 'Servicios', 'clinica-eterna' ),
	'footer-legal'    => __( 'Información legal', 'clinica-eterna' ),
	'footer-redes'    => __( 'Síguenos', 'clinica-eterna' ),
);

$legal_menu_location = has_nav_menu( 'legal' ) ? 'legal' : 'footer';
$integrations = clinica_eterna_integrations();

$render_social_icons = static function ( $html ) {
	$icons = array(
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2"/>',
		'youtube'   => '<path fill-rule="evenodd" d="M23 7a3 3 0 0 0-2.1-2.1C19 4.4 12 4.4 12 4.4s-7 0-8.9.5A3 3 0 0 0 1 7a30 30 0 0 0 0 10 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5A3 3 0 0 0 23 17a30 30 0 0 0 0-10ZM9.5 15.4v-6.8l6.2 3.4-6.2 3.4Z"/>',
		'facebook'  => '<path d="M14 22v-9h3l.5-3.5H14V7.3c0-1 .3-1.7 1.8-1.7h1.9V2.4a25 25 0 0 0-2.8-.2c-2.9 0-5 1.8-5 5.2v2.1H7V13h2.9v9z"/>',
	);

	$anchor = '<a\b([^>]*)>\s*(Instagram|YouTube|Facebook)\s*</a>';
	return preg_replace_callback(
		'~' . $anchor . '(?:\s*<br\s*/?>\s*' . $anchor . ')*~i',
		static function ( $group ) use ( $anchor, $icons ) {
			preg_match_all( '~' . $anchor . '~i', $group[0], $links, PREG_SET_ORDER );
			$output = '<span class="site-footer__social-links">';
			foreach ( $links as $link ) {
				$name = $link[2];
				$svg  = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $icons[ strtolower( $name ) ] . '</svg>';
				$tag  = new WP_HTML_Tag_Processor( $link[0] );
				$tag->next_tag( 'a' );
				$url  = esc_url( (string) $tag->get_attribute( 'href' ) );

				if ( $url && '#' !== $url ) {
					$tag->add_class( 'site-footer__social-link' );
					$tag->set_attribute( 'aria-label', $name );
					$output .= preg_replace( '~>(?:\s*' . $name . '\s*)</a>$~i', '>' . $svg . '</a>', $tag->get_updated_html() );
				} else {
					$output .= '<span class="site-footer__social-link" role="img" aria-label="' . esc_attr( $name ) . '">' . $svg . '</span>';
				}
			}
			return $output . '</span>';
		},
		$html
	);
};
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="site-footer__columns">
			<?php foreach ( $footer_columns as $sidebar_id => $column_label ) : ?>
				<section class="site-footer__column site-footer__column--<?php echo esc_attr( str_replace( 'footer-', '', $sidebar_id ) ); ?>">
					<h2 class="site-footer__column-title"><?php echo esc_html( $column_label ); ?></h2>
					<?php if ( 'footer-redes' === $sidebar_id && is_active_sidebar( $sidebar_id ) ) : ?>
						<?php
						ob_start();
						dynamic_sidebar( $sidebar_id );
						echo $render_social_icons( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML de los widgets de WordPress.
						?>
					<?php elseif ( is_active_sidebar( $sidebar_id ) ) : ?>
						<?php dynamic_sidebar( $sidebar_id ); ?>
					<?php elseif ( 'footer-legal' === $sidebar_id && has_nav_menu( $legal_menu_location ) ) : ?>
						<?php
						wp_nav_menu(
							array(
								'theme_location'       => $legal_menu_location,
								'menu_id'              => 'legal-menu',
								'menu_class'           => 'site-footer__legal-menu',
								'container'            => 'nav',
								'container_aria_label' => __( 'Enlaces legales', 'clinica-eterna' ),
								'fallback_cb'          => false,
							)
						);
						?>
					<?php else : ?>
						<p class="site-footer__empty"><?php esc_html_e( 'Contenido pendiente de confirmar', 'clinica-eterna' ); ?></p>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div class="site-footer__inner">
			<div class="site-footer__copyright">
				<?php if ( is_active_sidebar( 'footer-copyright' ) ) : ?>
					<?php dynamic_sidebar( 'footer-copyright' ); ?>
				<?php else : ?>
					<p>
						<?php
						echo esc_html(
							sprintf(
								/* translators: 1: año, 2: nombre del sitio. */
								__( '© %1$s %2$s', 'clinica-eterna' ),
								gmdate( 'Y' ),
								get_bloginfo( 'name' )
							)
						);
						?>
					</p>
				<?php endif; ?>
				<?php if ( $integrations['newsletter'] || clinica_eterna_whatsapp_url() || clinica_eterna_faz_active() ) : ?>
					<div class="ce-footer-integrations">
						<?php if ( clinica_eterna_whatsapp_url() ) : ?>
							<a href="<?php echo esc_url( clinica_eterna_whatsapp_url() ); ?>" rel="noreferrer" referrerpolicy="no-referrer"><?php esc_html_e( 'Contactar por WhatsApp', 'clinica-eterna' ); ?></a>
						<?php endif; ?>
						<?php if ( $integrations['newsletter'] ) : ?>
							<a href="<?php echo esc_url( $integrations['newsletter'] ); ?>" rel="noreferrer"><?php esc_html_e( 'Suscribirme a la newsletter', 'clinica-eterna' ); ?></a>
						<?php endif; ?>
						<?php if ( clinica_eterna_faz_active() ) : ?>
							<a href="#faz-consent" data-faz-open-preferences="1" aria-haspopup="dialog"><?php esc_html_e( 'Configurar cookies', 'clinica-eterna' ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</footer>
