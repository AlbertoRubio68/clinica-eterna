<?php
/**
 * Cabecera reutilizable del sitio.
 *
 * @package ClinicaEterna
 */

$contact_url    = clinica_eterna_get_contact_url();
$language_items = clinica_eterna_get_language_switcher_items();
?>
<header class="site-header">
	<div class="site-header__inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<?php if ( is_front_page() && is_home() ) : ?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>
			<?php endif; ?>
			<?php $description = get_bloginfo( 'description', 'display' ); ?>
			<?php if ( $description || is_customize_preview() ) : ?>
				<p class="site-description"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>

		<div class="site-header__controls">
			<nav class="main-navigation" aria-label="<?php esc_attr_e( 'Menú principal', 'clinica-eterna' ); ?>">
				<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
					<span class="menu-toggle__label"><?php esc_html_e( 'Menú', 'clinica-eterna' ); ?></span>
				</button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => 'wp_page_menu',
					)
				);
				?>
			</nav>

			<div class="site-header__actions">
				<?php if ( has_nav_menu( 'header_cta' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'header_cta',
							'menu_class'     => 'header-cta-menu',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				<?php else : ?>
					<a class="header-cta" href="<?php echo esc_url( $contact_url ); ?>">
						<?php esc_html_e( 'Solicitar una cita', 'clinica-eterna' ); ?>
					</a>
				<?php endif; ?>

				<?php if ( $language_items ) : ?>
					<nav class="language-switcher" aria-label="<?php esc_attr_e( 'Selector de idioma', 'clinica-eterna' ); ?>">
						<ul>
							<?php foreach ( $language_items as $language ) : ?>
								<?php
								$url          = isset( $language['url'] ) ? $language['url'] : '';
								$name         = isset( $language['name'] ) ? $language['name'] : '';
								$code         = isset( $language['code'] ) ? $language['code'] : $name;
								$current_lang = ! empty( $language['current_lang'] );

								if ( ! $url || ! $name ) {
									continue;
								}
								?>
								<li class="language-switcher__item<?php echo $current_lang ? ' is-current' : ''; ?>">
									<a href="<?php echo esc_url( $url ); ?>" title="<?php echo esc_attr( $name ); ?>"<?php echo $current_lang ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $code ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</div>
		</div>
	</div>
</header>
