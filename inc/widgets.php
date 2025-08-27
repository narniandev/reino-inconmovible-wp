<?php
/**
 * Registro de áreas de Widgets.
 *
 * @package Reino_Inconmovible
 */

function reino_inconmovible_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Barra Lateral Principal', 'reino-inconmovible' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Agrega widgets aquí para que aparezcan en la barra lateral.', 'reino-inconmovible' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'reino_inconmovible_widgets_init' );