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
$services = new WP_Query( array(
        'post_type'      => 'obock_service',
        'posts_per_page' => 6,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
) );
?>

<?php if ( $services->have_posts() ) : ?>
    <section class="section">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e( 'خدمات ما', 'obock' ); ?></h2>
            <div class="grid grid-3">
                <?php while ( $services->have_posts() ) : $services->the_post(); ?>
                    <?php get_template_part( 'template-parts/content', 'project' ); ?>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>

<?php
$projects = new WP_Query( array(
        'post_type'      => 'obock_portfolio',
        'posts_per_page' => 3,
) );
?>


<?php if ( $projects->have_posts() ) : ?>
    <section class="section section-soft">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e( 'نمونه‌کارهای اخیر', 'obock' ); ?></h2>
            <div class="grid grid-3">
                <?php while ( $projects->have_posts() ) : $projects->the_post(); ?>
                    <?php get_template_part( 'template-parts/content', 'project' ); ?>
                <?php endwhile; ?>
            </div>
            <div class="section-footer">
                <a class="btn btn-primary" href="<?php echo esc_url( get_post_type_archive_link( 'obock_portfolio' ) ); ?>">
                    <?php esc_html_e( 'مشاهده همه نمونه‌کارها', 'obock' ); ?>
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>


<?php

$reasons = array(

        array(
                'title' => __( 'تیم متخصص', 'obock' ),
                'text'  => __( 'طراح و برنامه‌نویس در یک تیم، بدون واسطه.', 'obock' ),
        ),

        array(
                'title' => __( 'کدنویسی اختصاصی', 'obock' ),
                'text'  => __( 'سایت شما سبک و سریع ساخته می‌شود، نه پر از افزونه.', 'obock' ),
        ),

        array(
                'title' => __( 'هدف: رشد کسب‌وکار', 'obock' ),
                'text'  => __( 'سایت را برای جذب مشتری می‌سازیم، نه فقط برای زیبایی.', 'obock' ),
        ),

);

?>



<section class="section section-soft">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'چرا Obock؟', 'obock' ); ?></h2>
        <div class="grid grid-3">
            <?php foreach ( $reasons as $reason ) : ?>
                <div class="card">
                    <h3><?php echo esc_html( $reason['title'] ); ?></h3>
                    <p><?php echo esc_html( $reason['text'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<section class="cta">
    <div class="container">
        <h2><?php esc_html_e( 'آماده‌ای سایتت را شروع کنیم؟', 'obock' ); ?></h2>
        <a class="btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
            <?php esc_html_e( 'با ما تماس بگیر', 'obock' ); ?>
        </a>
    </div>
</section>
<?php get_footer()?>
