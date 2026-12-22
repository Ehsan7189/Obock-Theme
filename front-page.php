<?php get_header()?>

<!--hero section-->
<section class="hero">
	<div class="container">

		<h1><?php esc_html_e( 'سایتی می‌سازیم که برای کسب‌وکارت مشتری بیاورد', 'obock' ); ?></h1>
		<p><?php esc_html_e( 'تیم Obock با دانش کدنویسی، فرصت‌های کسب‌وکار آنلاین را برای شما می‌سازد.', 'obock' ); ?></p>
		<div class="hero-buttons">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
				<?php esc_html_e( 'درخواست مشاوره', 'obock' ); ?>
			</a>
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">
				<?php esc_html_e( 'دیدن نمونه‌کارها', 'obock' ); ?>
			</a>
		</div>
	</div>
</section>

<?php get_footer()?>
