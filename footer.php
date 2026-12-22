</main>

<footer class="site-footer">
	<div class="container">
		<!--  footer navbar      -->
		<nav
			class="footer-nav"
			aria-label="<?php esc_attr_e( 'منوی فوتر', 'obock' ); ?>"
		>

            <?php
            // footer bav bar setting
            wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'menu',
                    'fallback_cb'    => false,
                    'depth'          => 1,
            ) );
            ?>
		</nav>
        <p class="copyright">
<!--         present year   -->
            &copy; <?= esc_html( gmdate( "Y")) ?>
<!--            site name-->
            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
        </p>
	</div>
</footer>
<!-- close footer  -->
<?php wp_footer(); ?>
</body>
</html>