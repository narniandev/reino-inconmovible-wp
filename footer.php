<?php

/**
 * La plantilla para mostrar el pie de página.
 *
 * Contiene el cierre del div #content y todo el contenido posterior.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Reino_Inconmovible
 */

?>

<footer id="colophon" class="site-footer bg-dark text-white pt-5 pb-4">
	<div class="container text-center text-md-start">
		<div class="row">

			<?php // Columna 1: Acerca de 
			?>
			<div class="col-md-4 col-lg-4 col-xl-4 mx-auto mb-4">
				<h6 class="text-uppercase fw-bold mb-4">
					<?php // Aquí puedes poner el logo si lo tienes en una versión para fondos oscuros 
					?>
					Reino Inconmovible
				</h6>
				<p>
					Llevando el mensaje de esperanza y fe a través de la música cristiana. Unidos en la misión de expandir el Reino de Dios.
				</p>
				<div class="social-icons">
					<?php // Añade tus enlaces a redes sociales 
					?>
					<a href="#" class="me-3 text-white-50"><i class="bi bi-twitter"></i></a>
					<a href="#" class="me-3 text-white-50"><i class="bi bi-pinterest"></i></a>
					<a href="#" class="me-3 text-white-50"><i class="bi bi-youtube"></i></a>
				</div>
			</div>

			<?php // Columna 2: Enlaces Rápidos 
			?>
			<div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
				<h6 class="text-uppercase fw-bold mb-4" style="color: #f3c13a;">
					Enlaces Rápidos
				</h6>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_menu',
						'container'      => false,
						'menu_class'     => 'list-unstyled footer-links',
						'depth'          => 1, // No queremos submenús en el footer
					)
				);
				?>
			</div>

			<?php // Columna 3: Contacto 
			?>
			<div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
				<h6 class="text-uppercase fw-bold mb-4" style="color: #f3c13a;">
					Contacto
				</h6>
				<p><i class="bi bi-envelope me-3"></i> info@reinoinconmovible.com</p>
				<p><i class="bi bi-telephone me-3"></i> +1 (555) 123-4567</p>
				<p><i class="bi bi-geo-alt me-3"></i> Estados Unidos</p>
			</div>
		</div>
	</div>

	<?php // Barra de Copyright 
	?>
	<div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
		© <?php echo date('Y'); ?> Reino Inconmovible. Todos los derechos reservados.
		<a class="text-white fw-bold" href="#" style="color: #f3c13a !important;">Expandiendo el Reino de Dios</a>
	</div>
</footer>
</div><?php wp_footer(); ?>

</body>

</html>