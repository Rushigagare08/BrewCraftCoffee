<footer class="site-footer">

    <div class="container footer-inner">


        <p>

            © <?php echo esc_html(
                wp_date( 'Y' )
            ); ?>

            BrewCraft Coffee.
            Crafted with care.

        </p>


        <div class="footer-links">

            <a
                href="<?php echo esc_url(
                    home_url( '/#about' )
                ); ?>"
            >
                Our Story
            </a>


            <a
                href="<?php echo esc_url(
                    home_url( '/#products' )
                ); ?>"
            >
                Coffee
            </a>


            <a
                href="<?php echo esc_url(
                    home_url( '/#contact' )
                ); ?>"
            >
                Contact
            </a>

        </div>


    </div>

</footer>


<?php

wp_footer();

?>

</body>

</html>