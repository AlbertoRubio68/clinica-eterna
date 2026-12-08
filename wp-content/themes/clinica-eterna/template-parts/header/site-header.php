<?php
/**
 * Cabecera reutilizable del sitio.
 *
 * @package ClinicaEterna
 */

$booking_url    = clinica_eterna_booking_url();
$gift_card_url  = clinica_eterna_integrations()['gift_card'];
$has_booking    = clinica_eterna_integrations()['doctoralia'] || clinica_eterna_integrations()['recipient'];
$language_items = clinica_eterna_get_language_switcher_items();
$light_header = is_home() || is_archive() || is_page_template( array( 'page-templates/legal.php', 'page-templates/faqs.php', 'page-templates/blog.php' ) )
	|| is_page( array( 'aviso-legal', 'politica-privacidad', 'politica-cookies', 'terminos-y-condiciones', 'faqs', 'blog' ) );
$theme_logo     = clinica_eterna_get_theme_image(
	$light_header ? 'assets/images/brand/logo-cabecera-azul.svg' : 'assets/images/brand/logo-cabecera-blanco.svg',
	__( 'clinica eterna — Medicina estética y regenerativa', 'clinica-eterna' ),
	'',
	array( 'ce-theme-logo' ),
	'eager'
);
?>
<header class="site-header<?php echo $light_header ? ' site-header--light' : ''; ?>">
	<div class="site-header__inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php elseif ( $theme_logo ) : ?>
				<a class="site-branding__theme-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php echo $theme_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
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
			<nav class="main-navigation" aria-label="<?php esc_attr_e( 'Menú principal', 'clinica-eterna' ); ?>" data-submenu-label="<?php esc_attr_e( 'Opciones de %s', 'clinica-eterna' ); ?>">
				<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
					<span class="menu-toggle__label"><?php esc_html_e( 'Menú', 'clinica-eterna' ); ?></span>
					<span class="menu-toggle__icon" aria-hidden="true"></span>
				</button>
				<div id="primary-menu">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu-links',
						'container'      => false,
						'fallback_cb'    => 'wp_page_menu',
					)
				);
				?>
				<div class="mobile-menu-actions">
					<a class="header-cta" href="<?php echo esc_url( $booking_url ); ?>" data-ce-contact-action="<?php echo esc_attr( clinica_eterna_booking_event() ); ?>">
						<?php esc_html_e( 'Reserva cita', 'clinica-eterna' ); ?>
					</a>
					<?php if ( $gift_card_url ) : ?>
						<a class="header-cta header-gift-card" href="<?php echo esc_url( $gift_card_url ); ?>"><?php esc_html_e( 'Tarjeta de regalo', 'clinica-eterna' ); ?></a>
					<?php else : ?>
						<button class="header-cta header-gift-card" type="button" disabled><?php esc_html_e( 'Tarjeta de regalo', 'clinica-eterna' ); ?></button>
					<?php endif; ?>
				</div>
				</div>
			</nav>

			<div class="site-header__actions">
				<?php if ( ! $has_booking && has_nav_menu( 'header_cta' ) ) : ?>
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
					<a class="header-cta" href="<?php echo esc_url( $booking_url ); ?>" data-ce-contact-action="<?php echo esc_attr( clinica_eterna_booking_event() ); ?>">
						<?php esc_html_e( 'Reserva cita', 'clinica-eterna' ); ?>
					</a>
				<?php endif; ?>

				<?php if ( $gift_card_url ) : ?>
					<a class="header-cta header-gift-card" href="<?php echo esc_url( $gift_card_url ); ?>"><?php esc_html_e( 'Tarjeta de regalo', 'clinica-eterna' ); ?></a>
				<?php else : ?>
					<button class="header-cta header-gift-card" type="button" disabled><?php esc_html_e( 'Tarjeta de regalo', 'clinica-eterna' ); ?></button>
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
