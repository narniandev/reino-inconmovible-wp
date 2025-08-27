<?php
/**
 * Funciones de configuración del tema.
 *
 * @package Reino_Inconmovible
 */

if ( ! function_exists( 'reino_inconmovible_setup' ) ) :
	/**
	 * Configura los valores predeterminados del tema y registra el soporte para varias características de WordPress.
	 */
	function reino_inconmovible_setup() {
		/*
		 * Permite que el tema sea traducible.
		 */
		load_theme_textdomain( 'reino-inconmovible', get_template_directory() . '/languages' );

		// Agrega enlaces de feed RSS de entradas y comentarios en el head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Permite que WordPress gestione el título del documento.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Habilita el soporte para miniaturas de entradas (Post Thumbnails).
		 */
		add_theme_support( 'post-thumbnails' );

		// Registra la ubicación del menú de navegación.
		register_nav_menus(
			array(
				'primary_menu' => esc_html__( 'Menú Principal', 'reino-inconmovible' ),
			)
		);

		/*
		 * Cambia el marcado principal (formularios, comentarios) para que sea HTML5 válido.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Agrega soporte para el logo personalizado.
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 100,
				'width'       => 400,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// Soporte para actualización selectiva de widgets en el personalizador.
		add_theme_support( 'customize-selective-refresh-widgets' );
	}
endif;
add_action( 'after_setup_theme', 'reino_inconmovible_setup' );

/**
 * Establece el ancho del contenido en píxeles.
 *
 * @global int $content_width
 */
function reino_inconmovible_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'reino_inconmovible_content_width', 1140 );
}
add_action( 'after_setup_theme', 'reino_inconmovible_content_width', 0 );