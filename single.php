<?php get_header(); ?>

<div class="container container-narrow">
	<?php while ( have_posts() ) : the_post(); ?>

	<article <?php post_class(); ?>>

		<header class="entry-header">
			<h1 class="entry-title"><?php the_title(); ?></h1>
            <?php if ( 'post' === get_post_type() ) : ?>
                <p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p>
            <?php endif; ?>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="entry-image">
				<?php the_post_thumbnail( 'large' ); ?>
			</div>
		<?php endif; ?>

		<div class="entry-content">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div>

	</article>


        <?php if ( 'post' === get_post_type() ) : ?>
            <?php
            the_post_navigation( array(
                    'prev_text' => __( 'مطلب قبلی: %title', 'obock' ),
                    'next_text' => __( 'مطلب بعدی: %title', 'obock' ),
            ) );
            ?>
        <?php endif; ?>

	<?php endwhile; ?>
</div>

<?php get_footer(); ?>
