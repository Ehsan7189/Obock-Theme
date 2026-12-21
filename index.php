<?php get_header() ?>
    <div class="container">
<!--    post until last post    -->
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
            <article>
                <h2>
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        <?php the_excerpt(); ?>
                    </a>
                </h2>
            </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
<?php get_footer() ?>