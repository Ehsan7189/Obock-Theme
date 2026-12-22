<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport"
	      content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> >
<?php wp_body_open(); ?>
	<a class="skip-link" href="#content"><?php esc_html_e( 'بازگشت به محتوا', 'obock' ); ?></a>

<header class="site-header">
    <div class="container header-inner">

        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="site-title" href="<?= esc_url( home_url( '/' ) ); ?>">
                    <?= esc_html( get_bloginfo( 'name' ) ); ?>
                </a>
            <?php endif; ?>
        </div>

        <nav class="main-nav" aria-label="<?= esc_attr( 'منوی اصلی', 'obock' ); ?>">
<!--            primary navigation bar-->
            <?php
            wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'menu',
                    'fallback_cb'    => false,
            ) );
            ?>
        </nav>

    </div>
</header>
<main id="content" class="site-main" >