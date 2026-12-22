<?php get_header() ?>
    <div class="container">

        <?php if ( is_home() && ! is_front_page() ) : ?>
            <h1 class="page-title"><?php single_post_title(); ?></h1>
        <?php elseif ( is_post_type_archive() ) : ?>
            <h1 class="page-title"><?php post_type_archive_title(); ?></h1>
        <?php elseif ( is_archive() ) : ?>
            <h1 class="page-title"><?php the_archive_title(); ?></h1>
        <?php elseif ( is_search() ) : ?>
            <h1 class="page-title">
                <?php esc_html_e( 'نتایج جستجو برای:', 'obock' ); ?>
                <?php echo esc_html( get_search_query() ); ?>
            </h1>
        <?php endif; ?>
        <!--    post until last post    -->
            <div class="grid grid-3">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <?php
                        $card_type = ( 'post' === get_post_type() ) ? 'card' : 'project';
                        get_template_part( 'template-parts/content', $card_type );
                        ?>
                    <?php endwhile; ?>
            </div>
    </div>
    <?php
    the_posts_pagination( array(
            'prev_text' => __( 'قبلی', 'obock' ),
            'next_text' => __( 'بعدی', 'obock' ),
    ) );
    ?>

<?php else : ?>
    <p><?php esc_html_e( 'محتوایی پیدا نشد.', 'obock' ); ?></p>
<?php endif; ?>


<?php get_footer() ?>