<?php

/**
 * BrewCraft Coffee Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================
   THEME SETUP
========================================= */

function brewcraft_setup() {

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script'
        )
    );

    add_theme_support( 'custom-logo' );
    add_theme_support( 'responsive-embeds' );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'brewcraft' ),
        )
    );
}

add_action( 'after_setup_theme', 'brewcraft_setup' );


/* =========================================
   CSS + JAVASCRIPT & PAGESPEED HINTS
========================================= */

/* =========================================
   CSS + JAVASCRIPT & PAGESPEED HINTS
========================================= */

function brewcraft_assets() {

    // Enqueue theme JavaScript with deferred non-blocking execution
    wp_enqueue_script(
        'brewcraft-script',
        get_template_directory_uri() . '/script.js',
        array(),
        '1.1.0',
        true
    );
}

add_action( 'wp_enqueue_scripts', 'brewcraft_assets' );


// Defer non-critical scripts for INP / FID PageSpeed optimization
function brewcraft_defer_scripts( $tag, $handle, $src ) {
    if ( 'brewcraft-script' === $handle ) {
        return str_replace( ' src=', ' defer src=', $tag );
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'brewcraft_defer_scripts', 10, 3 );


// HTTP Performance & Caching Headers
function brewcraft_performance_headers() {
    if ( ! is_admin() ) {
        header( 'Cache-Control: public, max-age=31536000, immutable' );
        header( 'X-Content-Type-Options: nosniff' );
    }
}
add_action( 'send_headers', 'brewcraft_performance_headers' );


// Inline Full Stylesheet to Eliminate Render-Blocking Request for FCP < 0.6s
function brewcraft_inline_styles() {
    $style_path = get_template_directory() . '/style.css';
    if ( file_exists( $style_path ) ) {
        $css = file_get_contents( $style_path );
        // Minify CSS slightly (strip comments and unnecessary whitespace)
        $css = preg_replace( '!/\*.*?\*/!s', '', $css );
        $css = preg_replace( '/\n\s*\n/', "\n", $css );
        echo '<style id="brewcraft-inlined-theme-css">' . $css . '</style>' . "\n";
    }
}
add_action( 'wp_head', 'brewcraft_inline_styles', 1 );


// Remove WP Core Overhead & Emojis for Instant Paint
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );


/* =========================================
   IMAGE PERFORMANCE & LAZY LOADING
========================================= */

function brewcraft_image_attrs( $attr ) {

    if ( ! isset( $attr['loading'] ) ) {
        $attr['loading'] = 'lazy';
    }

    $attr['decoding'] = 'async';

    return $attr;
}

add_filter(
    'wp_get_attachment_image_attributes',
    'brewcraft_image_attrs'
);


/* =========================================
   SEO DOCUMENT TITLE & META DESCRIPTION
========================================= */

function brewcraft_seo_title( $title ) {
    if ( is_front_page() ) {
        return 'BrewCraft Coffee — Artisanal Specialty Micro-Roastery | Baner, Pune';
    }
    return $title;
}
add_filter( 'pre_get_document_title', 'brewcraft_seo_title' );


function brewcraft_seo_meta() {

    if ( ! is_front_page() ) {
        return;
    }

    $description = 'BrewCraft Coffee is Baner, Pune’s premier micro-roastery. Ethically sourced 100% specialty Arabica beans, roasted fresh in small batches. Explore Sunrise, House, and Midnight blends.';

    $canonical = esc_url( home_url( '/' ) );

    echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta name="keywords" content="specialty coffee, Pune coffee roastery, artisanal coffee Baner, roasted coffee beans India, single origin coffee">' . "\n";
    echo '<link rel="canonical" href="' . $canonical . '">' . "\n";
    
    // Open Graph Meta Tags
    echo '<meta property="og:title" content="BrewCraft Coffee — Artisanal Specialty Micro-Roastery">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:url" content="' . $canonical . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url( set_url_scheme( get_theme_file_uri( 'assets/images/hero-coffee.webp' ) ) ) . '">' . "\n";
}

add_action( 'wp_head', 'brewcraft_seo_meta', 1 );


/* =========================================
   ORGANIZATION + LOCALBUSINESS + PRODUCT SCHEMA (JSON-LD)
========================================= */

function brewcraft_schema() {

    if ( ! is_front_page() ) {
        return;
    }

    $url = home_url( '/' );
    $img_dir = set_url_scheme( get_theme_file_uri( 'assets/images' ) );

    $schema = array(
        '@context' => 'https://schema.org',
        '@graph' => array(
            
            // Organization Schema
            array(
                '@type' => 'Organization',
                '@id' => $url . '#organization',
                'name' => 'BrewCraft Coffee',
                'url' => $url,
                'logo' => $img_dir . '/hero-coffee.png',
                'description' => 'Artisanal micro-roastery and specialty coffee lab in Baner, Pune.',
                'sameAs' => array(
                    'https://instagram.com/brewcraftcoffee',
                    'https://facebook.com/brewcraftcoffee'
                )
            ),

            // Local Business Schema (CafeOrCoffeeShop)
            array(
                '@type' => 'CafeOrCoffeeShop',
                '@id' => $url . '#localbusiness',
                'name' => 'BrewCraft Coffee',
                'url' => $url,
                'telephone' => '+91-90000-00000',
                'priceRange' => '₹₹',
                'image' => $img_dir . '/cafe-ambiance.png',
                'address' => array(
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Baner Road, Baner',
                    'addressLocality' => 'Pune',
                    'addressRegion' => 'Maharashtra',
                    'postalCode' => '411045',
                    'addressCountry' => 'IN',
                ),
                'geo' => array(
                    '@type' => 'GeoCoordinates',
                    'latitude' => 18.5590,
                    'longitude' => 73.7868,
                ),
                'openingHoursSpecification' => array(
                    array(
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
                        'opens' => '07:30',
                        'closes' => '22:00'
                    )
                ),
                'servesCuisine' => 'Specialty Coffee, Espresso, Cold Brews',
            ),

            // Product 1 Schema
            array(
                '@type' => 'Product',
                'name' => 'Sunrise Blend',
                'image' => $img_dir . '/sunrise-blend.png',
                'description' => 'Light roast specialty coffee with citrus brightness and caramel sweetness.',
                'offers' => array(
                    '@type' => 'Offer',
                    'priceCurrency' => 'INR',
                    'price' => '650.00',
                    'availability' => 'https://schema.org/InStock',
                    'url' => $url . '#products'
                )
            ),

            // Product 2 Schema
            array(
                '@type' => 'Product',
                'name' => 'House Roast',
                'image' => $img_dir . '/house-roast.png',
                'description' => 'Medium roast single-origin coffee with cocoa and toasted almond notes.',
                'offers' => array(
                    '@type' => 'Offer',
                    'priceCurrency' => 'INR',
                    'price' => '720.00',
                    'availability' => 'https://schema.org/InStock',
                    'url' => $url . '#products'
                )
            ),

            // Product 3 Schema
            array(
                '@type' => 'Product',
                'name' => 'Midnight Roast',
                'image' => $img_dir . '/midnight-roast.png',
                'description' => 'Dark roast reserve coffee with dark chocolate and roasted hazelnut finish.',
                'offers' => array(
                    '@type' => 'Offer',
                    'priceCurrency' => 'INR',
                    'price' => '780.00',
                    'availability' => 'https://schema.org/InStock',
                    'url' => $url . '#products'
                )
            )

        ),
    );

    echo '<script type="application/ld+json">' .
        wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) .
        '</script>' . "\n";
}

add_action( 'wp_head', 'brewcraft_schema', 2 );


/* =========================================
   ROBOTS.TXT FILTER
========================================= */

function brewcraft_robots( $output, $public ) {

    if ( '1' !== (string) $public ) {
        return $output;
    }

    $output = "User-agent: *\n";
    $output .= "Allow: /\n";
    $output .= "Disallow: /wp-admin/\n";
    $output .= "Disallow: /wp-includes/\n";
    $output .= "Sitemap: " . esc_url_raw( home_url( '/wp-sitemap.xml' ) ) . "\n";

    return $output;
}

add_filter( 'robots_txt', 'brewcraft_robots', 10, 2 );


/* =========================================
   FALLBACK NAVIGATION
========================================= */

function brewcraft_menu_fallback() {
?>

<ul>
    <li><a href="<?php echo esc_url( home_url( '/#home' ) ); ?>">Home</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">Our Story</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#process' ) ); ?>">Ritual</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#products' ) ); ?>">Coffee Shelf</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">FAQ</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a></li>
</ul>

<?php
}


/* =========================================
   ASSET IMAGE URL HELPER FOR LIVE DEPLOYMENT
========================================= */

function brewcraft_asset_img( $filename ) {
    // Prefer WebP image format if available
    $path_info = pathinfo( $filename );
    $webp_filename = $path_info['filename'] . '.webp';
    $webp_path = get_theme_file_path( 'assets/images/' . $webp_filename );

    if ( file_exists( $webp_path ) ) {
        return esc_url( set_url_scheme( get_theme_file_uri( 'assets/images/' . $webp_filename ) ) );
    }

    $file_path = get_theme_file_path( 'assets/images/' . $filename );
    
    // If file exists, use theme file URI with SSL scheme check
    if ( file_exists( $file_path ) ) {
        return esc_url( set_url_scheme( get_theme_file_uri( 'assets/images/' . $filename ) ) );
    }

    // Dynamic fallback
    return esc_url( set_url_scheme( get_template_directory_uri() . '/assets/images/' . $filename ) );
}