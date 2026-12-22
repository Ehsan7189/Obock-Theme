<?php get_header(); ?>

<div class="container container-narrow">

    <?php while ( have_posts() ) : the_post(); ?>
    	<articl <?php post_class(); ?>>
            <h1 class="entry-title"><?php the_title(); ?></h1>

            <div class="entry-content">
                <?php the_content(); ?>
                <?php wp_link_pages(); ?>
            </div>
        </articl>
    <?php endwhile; ?>

</div>

<?php get_footer(); ?>
