<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Preload Hero LCP Image for PageSpeed Boost -->
    <link rel="preload" as="image" href="<?php echo brewcraft_asset_img('hero-coffee.webp'); ?>" type="image/webp" fetchpriority="high">

    <!-- Google Fonts (Non-Blocking Async Load with Display Swap) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"></noscript>

    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>☕</text></svg>">

    <!-- Critical Above-the-Fold Styles for Instant Initial Render -->
    <style id="brewcraft-critical-mobile-css">
        :root{--espresso:#120905;--roast-dark:#22120B;--coffee:#5C321E;--coffee-light:#8C4E2D;--amber:#D97706;--amber-light:#F59E0B;--bg-cream:#FAF6F0;--card-bg:#FFFFFF;--subtle-cream:#F5EEE6;--line:#E8DED2;--font-heading:'Cormorant Garamond',Georgia,serif;--font-sans:'Plus Jakarta Sans',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;--text-main:#1C1917;--text-muted:#655B54;--radius-full:9999px;--max-width:1240px}
        *,*::before,*::after{box-sizing:border-box}
        body{margin:0;background-color:var(--bg-cream);color:var(--text-main);font-family:var(--font-sans);-webkit-font-smoothing:antialiased}
        img{max-width:100%;height:auto;display:block}
        .container{width:min(calc(100% - 32px),var(--max-width));margin-inline:auto}
        .site-header{position:sticky;top:0;z-index:100;background:rgba(250,246,240,0.92);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid rgba(232,222,210,0.85)}
        .header-inner{min-height:76px;display:flex;align-items:center;justify-content:space-between;gap:16px}
        .hero{padding:40px 0 60px;position:relative;overflow:hidden}
        .hero .reveal,.hero-copy-wrap.reveal,.hero-art-wrapper.reveal{opacity:1 !important;transform:none !important;visibility:visible !important;transition:none !important}
        .hero-img{width:100%;height:auto;max-height:520px;object-fit:cover;aspect-ratio:1/1}
    </style>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">

        <!-- LOGO BRAND -->
        <a class="brand" href="<?php echo esc_url( home_url( '/#home' ) ); ?>" aria-label="BrewCraft Coffee home">
            <div class="brand-logo-emblem">
                <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg" class="logo-svg">
                    <rect width="52" height="52" rx="15" fill="url(#logo-grad)" stroke="#D97706" stroke-width="1.8"/>
                    <!-- Cup Body -->
                    <path d="M13 22C13 19.2386 15.2386 17 18 17H34C36.7614 17 39 19.2386 39 22V28C39 32.4183 35.4183 36 31 36H21C16.5817 36 13 32.4183 13 28V22Z" fill="#FAF6F0"/>
                    <path d="M39 21H42C43.6569 21 45 22.3431 45 24V26C45 27.6569 43.6569 29 42 29H39V21Z" stroke="#FAF6F0" stroke-width="2.5"/>
                    <!-- Steam Trails -->
                    <path d="M20 12C20 13.8 21 14.5 21 15.5" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"/>
                    <path d="M26 11C26 13 27 13.8 27 15.5" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"/>
                    <path d="M32 12C32 13.8 33 14.5 33 15.5" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"/>
                    <!-- BC BRAND MONOGRAM TEXT -->
                    <text x="26" y="29.5" font-family="'Cormorant Garamond', Georgia, serif" font-size="13" font-weight="800" fill="#5C321E" text-anchor="middle" letter-spacing="0.5">BC</text>
                    <defs>
                        <linearGradient id="logo-grad" x1="0" y1="0" x2="52" y2="52" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#5C321E"/>
                            <stop offset="1" stop-color="#120905"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <div class="brand-name-wrap">
                <span class="brand-text">BrewCraft Coffee</span>
                <span class="brand-sub">ARTISANAL MICRO-ROASTERY</span>
            </div>
        </a>

        <!-- CENTER NAVIGATION LINKS -->
        <nav id="primary-navigation" class="site-nav" aria-label="Primary navigation">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'fallback_cb' => 'brewcraft_menu_fallback',
                )
            );
            ?>
        </nav>

        <!-- RIGHT HEADER ACTIONS & TOGGLE -->
        <div class="header-actions">
            <button id="theme-toggle" class="theme-toggle-btn" type="button" aria-label="Toggle Coffee Dark/Cream mode">
                <span class="toggle-icon">☕</span>
                <span class="toggle-text">Espresso Mode</span>
            </button>

            <a href="<?php echo esc_url( home_url( '/#products' ) ); ?>" class="header-cta-btn">
                <span>Order Beans</span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Toggle menu">
                <span class="screen-reader-text">Toggle navigation</span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>
        </div>

    </div>
</header>