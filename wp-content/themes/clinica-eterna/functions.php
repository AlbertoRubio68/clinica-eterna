<?php
/**
 * Punto de entrada de la configuración del tema Clinica Eterna.
 *
 * @package ClinicaEterna
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carga los módulos internos del tema.
 *
 * @var string $clinica_eterna_inc_dir Directorio de módulos del tema.
 */
$clinica_eterna_inc_dir = get_theme_file_path( 'inc' );

require_once $clinica_eterna_inc_dir . '/setup.php';
require_once $clinica_eterna_inc_dir . '/assets.php';
require_once $clinica_eterna_inc_dir . '/navigation.php';
require_once $clinica_eterna_inc_dir . '/widgets.php';
require_once $clinica_eterna_inc_dir . '/helpers.php';
require_once $clinica_eterna_inc_dir . '/integrations.php';
require_once $clinica_eterna_inc_dir . '/contact-data.php';
require_once $clinica_eterna_inc_dir . '/polylang.php';
require_once $clinica_eterna_inc_dir . '/patterns.php';
require_once $clinica_eterna_inc_dir . '/v5-import.php';
require_once $clinica_eterna_inc_dir . '/home-gift-card.php';
require_once $clinica_eterna_inc_dir . '/about-v6.php';
require_once $clinica_eterna_inc_dir . '/original-images.php';
require_once $clinica_eterna_inc_dir . '/performance.php';
require_once $clinica_eterna_inc_dir . '/public-content.php';
require_once $clinica_eterna_inc_dir . '/maintenance.php';
