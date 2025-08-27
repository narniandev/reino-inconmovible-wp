<?php
/**
 * La plantilla para mostrar la página de inicio.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Reino_Inconmovible
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php
    /*
    * Incluimos cada sección de la página de inicio utilizando template parts.
    * Esto mantiene el código organizado y fácil de mantener.
    */
    get_template_part('template-parts/home/section', 'hero');
    get_template_part('template-parts/home/section', 'musica');
    get_template_part('template-parts/home/section', 'sub-hero');
    get_template_part('template-parts/home/section', 'misiones');
    get_template_part('template-parts/home/section', 'movimiento');
    get_template_part('template-parts/home/section', 'escuela');
    get_template_part('template-parts/home/section', 'kids');
    get_template_part('template-parts/home/section', 'blog');
    ?>

</main><?php
get_footer();