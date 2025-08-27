<?php
/**
 * Carga de Scripts y Hojas de Estilo
 *
 * @package Reino_Inconmovible
 */

function reino_inconmovible_scripts() {
	// === ESTILOS (CSS) ===

	// Estilo principal del tema (style.css), solo para la cabecera del theme.
	wp_enqueue_style( 'reino-inconmovible-base-style', get_stylesheet_uri(), array(), RI_VERSION );
	
	// Bootstrap 5 CSS desde CDN
	wp_enqueue_style( 'bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3', 'all' );

	// Estilos personalizados
	wp_enqueue_style( 'reino-inconmovible-main-style', get_template_directory_uri() . '/assets/css/main.css', array( 'bootstrap-css' ), filemtime( get_template_directory() . '/assets/css/main.css' ), 'all' );
	wp_enqueue_style( 'reino-inconmovible-responsive-style', get_template_directory_uri() . '/assets/css/responsive.css', array( 'reino-inconmovible-main-style' ), filemtime( get_template_directory() . '/assets/css/responsive.css' ), 'all' );


	// === SCRIPTS (JS) ===

	// Bootstrap 5 JS Bundle (Popper.js incluido) desde CDN
	wp_enqueue_script( 'bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true );

	// JavaScript personalizado
	wp_enqueue_script( 'reino-inconmovible-main-js', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery', 'bootstrap-js' ), filemtime( get_template_directory() . '/assets/js/main.js' ), true );

	// Script para comentarios anidados
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'reino_inconmovible_scripts' );