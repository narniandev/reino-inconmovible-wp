<?php
/**
 * Reino Inconmovible functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Reino_Inconmovible
 */

// Define la versión del tema para control de caché.
if ( ! defined( 'RI_VERSION' ) ) {
	define( 'RI_VERSION', '1.0.0' );
}

/**
 * Carga de funcionalidades del tema.
 *
 * Aquí se incluyen los archivos que contienen las diferentes
 * funcionalidades del tema, manteniento este archivo limpio y organizado.
 */
$reino_inconmovible_inc_dir = get_template_directory() . '/inc/';

require $reino_inconmovible_inc_dir . 'setup.php';
require $reino_inconmovible_inc_dir . 'enqueue.php';
require $reino_inconmovible_inc_dir . 'widgets.php';
require $reino_inconmovible_inc_dir . 'template-tags.php';
require $reino_inconmovible_inc_dir . 'template-functions.php';
require $reino_inconmovible_inc_dir . 'bootstrap-navwalker.php';