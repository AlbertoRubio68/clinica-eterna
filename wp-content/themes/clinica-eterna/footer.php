<?php
/**
 * Pie común del tema.
 *
 * @package ClinicaEterna
 */
?>
	<footer class="site-footer">
		<div class="site-footer__inner">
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
			<?php
			wp_nav_menu(
				array(
					'theme_location'       => 'footer',
					'menu_id'              => 'footer-menu',
					'container'            => 'nav',
					'container_aria_label' => __( 'Menú de pie', 'clinica-eterna' ),
					'fallback_cb'          => false,
				)
			);
			?>
		</div>
	</footer>
	<?php wp_footer(); ?>
</body>
</html>
