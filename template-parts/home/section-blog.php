<?php
/**
 * Sección Blog - Home
 *
 * @package Reino_Inconmovible
 */

$args = array(
    'post_type'      => 'post',
    'posts_per_page' => 3, // Queremos mostrar solo 3 entradas
    'post_status'    => 'publish',
);

$blog_query = new WP_Query($args);
?>

<section id="blog" class="blog-section py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-md-8 mx-auto">
                <h2 class="display-5">Nuestro Blog</h2>
                <p class="lead text-muted">Reflexiones, noticias y testimonios para fortalecer tu fe.</p>
            </div>
        </div>

        <div class="row">
            <?php if ($blog_query->have_posts()) : ?>
                <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
                    
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium_large', ['class' => 'card-img-top']); ?>
                                </a>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a></h5>
                                <p class="card-text text-muted"><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                            </div>
                            <div class="card-footer bg-white border-0">
                                <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-secondary">Leer Más</a>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
                <?php wp_reset_postdata(); // Restauramos los datos del post original ?>
            <?php else : ?>
                <p class="text-center">No hay entradas recientes en el blog.</p>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
             <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn-primary">Visita nuestro Blog</a>
        </div>
    </div>
</section>