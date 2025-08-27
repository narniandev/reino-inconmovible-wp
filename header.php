<?php
/**
 * El encabezado para nuestro tema.
 *
 * Muestra toda la sección <head> y todo hasta <main id="primary">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Reino_Inconmovible
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'reino-inconmovible' ); ?></a>

	<header id="masthead" class="site-header navbar navbar-expand-lg bg-white shadow-sm sticky-top">
		<div class="container">
			
			<?php // Logo y Título del Sitio ?>
			<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				$custom_logo_id = get_theme_mod( 'custom_logo' );
				$logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
				if ( has_custom_logo() ) {
					echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '" class="d-inline-block align-text-top">';
				} else {
					echo '<h1>' . get_bloginfo('name') . '</h1>';
				}
				?>
			</a>

			<?php // Botón Hamburguesa para el Offcanvas ?>
			<button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<?php // Contenedor del Offcanvas ?>
			<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
				<div class="offcanvas-header">
					<h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menú</h5>
					<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
				</div>
				<div class="offcanvas-body">
					<?php
					// Menú de Navegación Principal
					wp_nav_menu(
						array(
							'theme_location' => 'primary_menu', // El menú que registramos en setup.php
							'container'      => false,
							'menu_class'     => 'navbar-nav justify-content-end flex-grow-1 pe-3',
							'walker'         => new WP_Bootstrap_Navwalker(), // El Walker que preparamos
						)
					);
					?>
				</div>
			</div>

		</div>
	</header>