<?php get_header(); ?>


<div class="container container-narrow not-found">
	<h1 class="entry-title"><?php esc_html_e( 'صفحه پیدا نشد', 'obock' ); ?></h1>
	<p><?php esc_html_e( 'صفحه‌ای که دنبالش بودی وجود ندارد یا جابه‌جا شده است.', 'obock' ); ?></p>

	<?php get_search_form(); ?>

	<p>
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( 'بازگشت به صفحه اصلی', 'obock' ); ?>
		</a>
	</p>
</div>

<?php get_footer(); ?>
