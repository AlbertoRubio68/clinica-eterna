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

$social_links = array(
	array(
		'label' => 'Instagram: @drapatriciacorrea',
		'url'   => 'https://www.instagram.com/drapatriciacorrea/?hl=es',
		'icon'  => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2"/>',
	),
	array(
		'label' => 'TikTok: @drapatriciacorrea',
		'url'   => 'https://www.tiktok.com/@drapatriciacorrea',
		'icon'  => '<path d="M19.6 6.8a5.9 5.9 0 0 1-3.6-1.2v8.1a5.5 5.5 0 1 1-5.5-5.5c.4 0 .8 0 1.2.1v3a2.6 2.6 0 1 0 1.8 2.5V2.5h2.7a5.9 5.9 0 0 0 3.4 3.4v.9Z"/>',
	),
);
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="site-footer__columns">
			<?php foreach ( $footer_columns as $sidebar_id => $column_label ) : ?>
				<section class="site-footer__column site-footer__column--<?php echo esc_attr( str_replace( 'footer-', '', $sidebar_id ) ); ?>">
					<h2 class="site-footer__column-title"><?php echo esc_html( $column_label ); ?></h2>
					<?php if ( 'footer-redes' === $sidebar_id ) : ?>
						<div class="site-footer__social-links">
							<?php foreach ( $social_links as $social_link ) : ?>
								<a class="site-footer__social-link" href="<?php echo esc_url( $social_link['url'] ); ?>" aria-label="<?php echo esc_attr( $social_link['label'] ); ?>" target="_blank" rel="noopener noreferrer">
									<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><?php echo $social_link['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVGs estáticos del tema. ?></svg>
								</a>
							<?php endforeach; ?>
						</div>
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
					<?php
					$remove_design_credit = static function ( $text ) {
						return preg_replace( '~\h*/\h*(?:Diseño|Disseny)\h+web\h+Fuego\h+Haus(?:®|&reg;|&#174;|&#x0*ae;)~iu', '', $text ) ?? $text;
					};
					add_filter( 'widget_text', $remove_design_credit );
					dynamic_sidebar( 'footer-copyright' );
					remove_filter( 'widget_text', $remove_design_credit );
					?>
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
				<?php if ( clinica_eterna_whatsapp_url() || clinica_eterna_faz_active() ) : ?>
					<div class="ce-footer-integrations">
						<?php if ( clinica_eterna_whatsapp_url() ) : ?>
							<a href="<?php echo esc_url( clinica_eterna_whatsapp_url() ); ?>" rel="noreferrer" referrerpolicy="no-referrer"><?php esc_html_e( 'Contactar por WhatsApp', 'clinica-eterna' ); ?></a>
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
