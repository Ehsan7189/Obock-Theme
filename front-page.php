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
<?php
// services arr
$services = [
        [
                "title" => __('طراحی سایت شرکتی', 'obock'),
            	"text" => __('سایتی حرفه‌ای که کسب‌وکار شما را درست معرفی می‌کند.', 'obock')
        ],
		[
				'title' => __( 'طراحی سایت فروشگاهی', 'obock' ),
				'text'  => __( 'فروشگاه آنلاین سریع و ساده برای فروش محصولاتتان.', 'obock' ),
		],
		[
				'title' => __( 'پشتیبانی و به‌روزرسانی', 'obock' ),
				'text'  => __( 'بعد از تحویل هم کنار شما هستیم.', 'obock' ),
		]
]

?>

<?php get_footer()?>
