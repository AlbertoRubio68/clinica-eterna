<?php
/**
 * Footer reutilizable y configurable del sitio.
 *
 * @package ClinicaEterna
 */

$footer_columns = array(
	'footer-contacto',
	'footer-horario',
	'footer-servicios',
	'footer-legal',
	'footer-redes',
);

$legal_menu_location = has_nav_menu( 'legal' ) ? 'legal' : 'footer';
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="site-footer__columns">
			<?php foreach ( $footer_columns as $sidebar_id ) : ?>
				<section class="site-footer__column site-footer__column--<?php echo esc_attr( str_replace( 'footer-', '', $sidebar_id ) ); ?>">
					<?php if ( is_active_sidebar( $sidebar_id ) ) : ?>
						<?php dynamic_sidebar( $sidebar_id ); ?>
					<?php else : ?>
						<div class="site-footer__empty" aria-hidden="true"></div>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>
		</div>

		<div class="site-footer__bottom">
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
			</div>

			<?php if ( has_nav_menu( $legal_menu_location ) ) : ?>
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
			<?php endif; ?>
		</div>
	</div>
</footer>
