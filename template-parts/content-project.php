<article <?php post_class( 'card post-card' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card-image" href="<?php the_permalink(); ?>">
			<?php the_post_thumbnail( 'medium_large' ); ?>
		</a>
	<?php endif; ?>

	<div class="post-card-body">
		<h2 class="post-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<?php the_excerpt(); ?>

		<a class="read-more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'مشاهده جزئیات', 'obock' ); ?>
		</a>
	</div>

</article>