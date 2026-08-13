<?php
/**
 * BrewCraft Coffee
 * One-page landing page.
 */

get_header();

$theme_dir = set_url_scheme( get_theme_file_uri() );
?>

<main id="main-content">

    <!-- =====================================
         HERO SECTION WITH INTERACTIVE ROAST SELECTOR & ANIMATED STEAM
    ====================================== -->
    <section id="home" class="hero">
        <div class="hero-bg-glow" aria-hidden="true"></div>
        <div class="container hero-grid">

            <div class="hero-copy-wrap reveal">
                <div class="hero-badge-pill">
                    <span class="pulse-dot"></span>
                    <span class="eyebrow-text">BrewCraft Coffee · Artisanal Micro-Roastery</span>
                </div>

                <h1>
                    Good coffee, <br>
                    <span class="text-gradient">crafted slowly.</span>
                </h1>

                <p class="hero-copy">
                    BrewCraft Coffee brings ethically sourced 100% specialty Arabica beans, masterfully roasted in small batches in Baner, Pune.
                </p>

                <!-- INTERACTIVE ROAST SELECTOR WIDGET -->
                <div class="hero-roast-selector">
                    <div class="selector-title">⚡ Interactive Roast Selector:</div>
                    <div class="roast-tabs">
                        <button class="roast-tab active" data-roast="light">Light Roast</button>
                        <button class="roast-tab" data-roast="medium">Medium Roast</button>
                        <button class="roast-tab" data-roast="dark">Dark Roast</button>
                    </div>

                    <div class="roast-info-box" id="roast-info-display">
                        <div class="roast-info-meta">
                            <span class="roast-name">Sunrise Blend</span>
                            <span class="roast-rating">★★★★★ (4.9)</span>
                        </div>
                        <div class="roast-notes">Notes of Crisp Citrus, Honey Sweetness & Floral Jasmine</div>
                        <div class="roast-brew-tip">Best for: Pour-Over (V60), Aeropress & Chemex</div>
                    </div>
                </div>

                <div class="actions">
                    <a class="btn btn-primary btn-animated" href="#products">
                        <span>Explore Our Coffee</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>

                    <a class="btn btn-secondary" href="#process">
                        <span>Our Roasting Ritual</span>
                    </a>
                </div>

                <div class="hero-note" aria-label="BrewCraft Coffee highlights">
                    <div class="note-item">
                        <strong class="stat-number">100%</strong>
                        <span class="stat-label">Specialty Arabica</span>
                    </div>
                    <div class="note-divider"></div>
                    <div class="note-item">
                        <strong class="stat-number">Small</strong>
                        <span class="stat-label">Micro-Batch Roasted</span>
                    </div>
                    <div class="note-divider"></div>
                    <div class="note-item">
                        <strong class="stat-number">Fresh</strong>
                        <span class="stat-label">48h Roast-to-Ship</span>
                    </div>
                </div>
            </div>

            <!-- HERO VISUAL WITH REAL IMAGE, ANIMATED STEAM & GLASS CARDS -->
            <div class="hero-art-wrapper reveal">
                <div class="hero-image-frame floating-frame">
                    
                    <!-- ANIMATED STEAM PARTICLES -->
                    <div class="steam-wrap" aria-hidden="true">
                        <span class="steam-particle s-1"></span>
                        <span class="steam-particle s-2"></span>
                        <span class="steam-particle s-3"></span>
                    </div>

                    <img 
                        src="<?php echo brewcraft_asset_img( 'hero-coffee.webp' ); ?>" 
                        alt="Freshly brewed artisan pour-over coffee at BrewCraft Coffee"
                        class="hero-img"
                        width="600"
                        height="600"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    />
                    <div class="hero-overlay-gradient"></div>
                </div>

                <!-- Floating Glassmorphism Badges -->
                <div class="floating-badge badge-top-right pulse-badge">
                    <div class="badge-icon">☕</div>
                    <div class="badge-text">
                        <strong>Freshly Brewed</strong>
                        <span>Baner Roastery, Pune</span>
                    </div>
                </div>

                <div class="floating-badge badge-bottom-left pulse-badge">
                    <div class="rating-stars">★★★★★</div>
                    <strong>4.9 / 5.0 Rating</strong>
                    <span>From 1,200+ Coffee Lovers</span>
                </div>
            </div>

        </div>
    </section>


    <!-- =====================================
         ABOUT & CRAFT STORY
    ====================================== -->
    <section id="about" class="section section-light">
        <div class="container">
            
            <div class="section-head reveal text-center">
                <span class="section-kicker">Our Craft & Philosophy</span>
                <h2>Coffee should feel like a ritual, not a routine.</h2>
                <p class="section-lead">
                    We select expressive single-origin beans, roast in micro-batches, and honor every nuance so the true origin flavor shines in your cup.
                </p>
            </div>

            <div class="about-grid">
                
                <!-- Story Card 1: Roasting -->
                <div class="about-visual-card reveal delay-1">
                    <div class="about-img-container">
                        <img 
                            src="<?php echo brewcraft_asset_img( 'roasting-process.webp' ); ?>" 
                            alt="Master coffee roaster inspecting fresh beans"
                            class="about-img"
                            width="600"
                            height="400"
                            loading="lazy"
                            decoding="async"
                        />
                        <div class="card-tag">Precision Roasting</div>
                    </div>
                    <div class="about-card-body">
                        <h3>Mastered in Small Batches</h3>
                        <p>
                            Each bean is roasted with custom temperature curves to unlock vibrant florals, rich caramels, and smooth chocolate undertones.
                        </p>
                    </div>
                </div>

                <!-- Story Card 2: Cafe Ambiance -->
                <div class="about-visual-card reveal delay-2">
                    <div class="about-img-container">
                        <img 
                            src="<?php echo brewcraft_asset_img( 'cafe-ambiance.webp' ); ?>" 
                            alt="BrewCraft Coffee modern café bar interior"
                            class="about-img"
                            width="600"
                            height="400"
                            loading="lazy"
                            decoding="async"
                        />
                        <div class="card-tag">Café & Tasting Room</div>
                    </div>
                    <div class="about-card-body">
                        <h3>Community & Culture</h3>
                        <p>
                            Visit our flagship café in Baner, Pune for pour-overs, espresso flights, and quiet moments centered around great coffee.
                        </p>
                    </div>
                </div>

            </div>

            <!-- STATS COUNTER BAR -->
            <div class="stats-bar reveal">
                <div class="stat-box">
                    <strong>12+</strong>
                    <span>Origin Profiles</span>
                </div>
                <div class="stat-box">
                    <strong>48h</strong>
                    <span>Roast-to-Ship Goal</span>
                </div>
                <div class="stat-box">
                    <strong>100%</strong>
                    <span>Ethically Sourced</span>
                </div>
                <div class="stat-box">
                    <strong>4.9★</strong>
                    <span>Customer Rating</span>
                </div>
            </div>

        </div>
    </section>


    <!-- =====================================
         CRAFT PROCESS TIMELINE
    ====================================== -->
    <section id="process" class="section section-light">
        <div class="container">
            <div class="section-head reveal text-center">
                <span class="section-kicker">The Roasting Ritual</span>
                <h2>4 Steps from Farm to Your Cup</h2>
                <p class="section-lead">
                    Every batch of BrewCraft Coffee follows a strict artisanal process to guarantee peak flavor profile.
                </p>
            </div>

            <div class="process-grid">
                <div class="process-card reveal delay-1">
                    <div class="step-num">01</div>
                    <h3>Direct Sourcing</h3>
                    <p>Hand-selected single-origin Arabica cherries harvested at peak ripeness from high-altitude estates.</p>
                </div>

                <div class="process-card reveal delay-2">
                    <div class="step-num">02</div>
                    <h3>Micro-Roasting</h3>
                    <p>Small-batch drum roasting adjusted dynamically to highlight each bean's origin sweetness.</p>
                </div>

                <div class="process-card reveal delay-3">
                    <div class="step-num">03</div>
                    <h3>Q-Grader Cupping</h3>
                    <p>Rigorous sensory evaluation ensuring score compliance before bag sealing.</p>
                </div>

                <div class="process-card reveal delay-4">
                    <div class="step-num">04</div>
                    <h3>Peak Freshness</h3>
                    <p>Packaged in nitrogen-flushed valve bags and dispatched within 48 hours of roast date.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- =====================================
         FLAVOR RADAR & TASTING MATRIX
    ====================================== -->
    <section class="section" id="flavor-section">
        <div class="container">
            <div class="flavor-section-grid">
                
                <div class="flavor-visual reveal">
                    <div class="flavor-img-wrap hover-tilt">
                        <img 
                            src="<?php echo brewcraft_asset_img( 'tasting-notes.webp' ); ?>" 
                            alt="BrewCraft Coffee sensory cupping tasting notes" 
                            class="flavor-img"
                            width="600"
                            height="600"
                            loading="lazy"
                            decoding="async"
                        />
                    </div>
                </div>

                <div class="flavor-content reveal">
                    <span class="section-kicker">Sensory Cupping Matrix</span>
                    <h2>Flavor Profiles Decoded</h2>
                    <p class="section-lead">
                        Our Q-grade tasters profile every roast across four sensory dimensions:
                    </p>

                    <div class="flavor-bars">
                        <div class="bar-group">
                            <div class="bar-label"><span>Citrus Brightness / Acidity</span> <strong class="bar-percent">85%</strong></div>
                            <div class="bar-track"><div class="bar-fill" data-width="85%"></div></div>
                        </div>

                        <div class="bar-group">
                            <div class="bar-label"><span>Caramel & Honey Sweetness</span> <strong class="bar-percent">92%</strong></div>
                            <div class="bar-track"><div class="bar-fill" data-width="92%"></div></div>
                        </div>

                        <div class="bar-group">
                            <div class="bar-label"><span>Mouthfeel & Body</span> <strong class="bar-percent">88%</strong></div>
                            <div class="bar-track"><div class="bar-fill" data-width="88%"></div></div>
                        </div>

                        <div class="bar-group">
                            <div class="bar-label"><span>Aroma & Floral Finish</span> <strong class="bar-percent">95%</strong></div>
                            <div class="bar-track"><div class="bar-fill" data-width="95%"></div></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =====================================
         PRODUCTS SHOWCASE
    ====================================== -->
    <section id="products" class="section section-light">
        <div class="container">

            <div class="section-head reveal text-center">
                <span class="section-kicker">The Coffee Shelf</span>
                <h2>Three cups. Three distinct moods.</h2>
                <p class="section-lead">
                    A curated selection crafted for your favorite brewing method — espresso, pour-over, or french press.
                </p>
            </div>

            <div class="products-grid">

                <!-- PRODUCT 1: Sunrise Blend -->
                <article class="product-card reveal delay-1">
                    <div class="product-badge-tag light-roast">Light Roast</div>
                    <div class="product-image-wrap">
                        <img 
                            src="<?php echo brewcraft_asset_img( 'sunrise-blend.webp' ); ?>" 
                            alt="BrewCraft Coffee Sunrise Blend Coffee Package" 
                            class="product-img"
                            width="400"
                            height="400"
                            loading="lazy"
                            decoding="async"
                        />
                    </div>

                    <div class="product-content">
                        <div class="product-meta">
                            <span class="flavor-pill">Citrus & Caramel</span>
                            <span class="origin-pill">Ethiopia & Colombia</span>
                        </div>

                        <h3>Sunrise Blend</h3>
                        <p class="product-desc">
                            Vibrant morning cup with delicate citrus brightness, honey sweetness, and a crisp clean finish.
                        </p>

                        <div class="brew-guide-tag">☕ Recommended for V60 Pour-Over & Aeropress</div>

                        <div class="product-footer">
                            <div class="price-wrap">
                                <span class="currency">₹</span>
                                <span class="amount">650</span>
                                <span class="weight">/ 250g</span>
                            </div>
                            <a href="#contact" class="btn btn-sm btn-outline">Order Now</a>
                        </div>
                    </div>
                </article>

                <!-- PRODUCT 2: House Roast -->
                <article class="product-card featured-product reveal delay-2">
                    <div class="product-badge-tag medium-roast">Medium Roast · Best Seller</div>
                    <div class="product-image-wrap">
                        <img 
                            src="<?php echo brewcraft_asset_img( 'house-roast.webp' ); ?>" 
                            alt="BrewCraft Coffee House Roast Coffee Package" 
                            class="product-img"
                            width="400"
                            height="400"
                            loading="lazy"
                            decoding="async"
                        />
                    </div>

                    <div class="product-content">
                        <div class="product-meta">
                            <span class="flavor-pill">Cocoa & Almond</span>
                            <span class="origin-pill">Chikmagalur Single Origin</span>
                        </div>

                        <h3>House Roast</h3>
                        <p class="product-desc">
                            Silky smooth body with notes of toasted almond, rich milk chocolate, and warm molasses sweetness.
                        </p>

                        <div class="brew-guide-tag">☕ Recommended for Espresso & Moka Pot</div>

                        <div class="product-footer">
                            <div class="price-wrap">
                                <span class="currency">₹</span>
                                <span class="amount">720</span>
                                <span class="weight">/ 250g</span>
                            </div>
                            <a href="#contact" class="btn btn-sm btn-primary">Order Now</a>
                        </div>
                    </div>
                </article>

                <!-- PRODUCT 3: Midnight Roast -->
                <article class="product-card reveal delay-3">
                    <div class="product-badge-tag dark-roast">Dark Roast</div>
                    <div class="product-image-wrap">
                        <img 
                            src="<?php echo brewcraft_asset_img( 'midnight-roast.webp' ); ?>" 
                            alt="BrewCraft Coffee Midnight Roast Coffee Package" 
                            class="product-img"
                            width="400"
                            height="400"
                            loading="lazy"
                            decoding="async"
                        />
                    </div>

                    <div class="product-content">
                        <div class="product-meta">
                            <span class="flavor-pill">Dark Chocolate & Hazelnut</span>
                            <span class="origin-pill">Wayanad Reserve</span>
                        </div>

                        <h3>Midnight Roast</h3>
                        <p class="product-desc">
                            Deep, velvety dark roast with rich cocoa nibs, roasted hazelnut notes, and a bold long-lasting finish.
                        </p>

                        <div class="brew-guide-tag">☕ Recommended for French Press & Cold Brew</div>

                        <div class="product-footer">
                            <div class="price-wrap">
                                <span class="currency">₹</span>
                                <span class="amount">780</span>
                                <span class="weight">/ 250g</span>
                            </div>
                            <a href="#contact" class="btn btn-sm btn-outline">Order Now</a>
                        </div>
                    </div>
                </article>

            </div>

        </div>
    </section>


    <!-- =====================================
         BREWING MASTERCLASS
    ====================================== -->
    <section class="section">
        <div class="container">
            <div class="brew-guide-grid">
                
                <div class="brew-guide-text reveal">
                    <span class="section-kicker">Brew Masterclass</span>
                    <h2>How to Brew the Perfect Cup at Home</h2>
                    <p class="section-lead">
                        Follow our roaster's golden ratio for optimum flavor extraction:
                    </p>

                    <div class="brew-steps-list">
                        <div class="brew-step-item reveal delay-1">
                            <div class="step-icon">⚖️</div>
                            <div>
                                <strong>Golden Ratio (1:15)</strong>
                                <span>Use 18g coffee for 270ml fresh filtered water.</span>
                            </div>
                        </div>

                        <div class="brew-step-item reveal delay-2">
                            <div class="step-icon">🌡️</div>
                            <div>
                                <strong>Water Temperature (93°C / 200°F)</strong>
                                <span>Boil water and let rest for 45 seconds before pouring.</span>
                            </div>
                        </div>

                        <div class="brew-step-item reveal delay-3">
                            <div class="step-icon">⏱️</div>
                            <div>
                                <strong>Bloom & Pour (3:00 mins)</strong>
                                <span>Pour 50ml to bloom for 45s, then pour continuously in spiral circles.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="brew-guide-visual reveal">
                    <div class="brew-img-frame hover-tilt">
                        <img 
                            src="<?php echo brewcraft_asset_img( 'brewing-guide.webp' ); ?>" 
                            alt="BrewCraft Coffee V60 pour over brewing process" 
                            class="brew-img"
                            width="600"
                            height="600"
                            loading="lazy"
                            decoding="async"
                        />
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =====================================
         CUSTOMER REVIEWS
    ====================================== -->
    <section class="section section-light">
        <div class="container">
            <div class="section-head reveal text-center">
                <span class="section-kicker">Community Love</span>
                <h2>What Coffee Lovers Say About BrewCraft Coffee</h2>
            </div>

            <div class="testimonials-grid">
                
                <div class="testimonial-card reveal delay-1">
                    <div class="stars">★★★★★</div>
                    <p class="review-text">"The Sunrise Blend changed my morning routine completely. The citrus brightness and honey aroma are unmatched!"</p>
                    <div class="reviewer">
                        <strong>Vikram Mehta</strong>
                        <span>Verified Buyer · Baner, Pune</span>
                    </div>
                </div>

                <div class="testimonial-card reveal delay-2">
                    <div class="stars">★★★★★</div>
                    <p class="review-text">"House Roast is hands down the best espresso bean I've used in my home setup. Silky smooth chocolate finish!"</p>
                    <div class="reviewer">
                        <strong>Ananya Iyer</strong>
                        <span>Home Barista · Koregaon Park, Pune</span>
                    </div>
                </div>

                <div class="testimonial-card reveal delay-3">
                    <div class="stars">★★★★★</div>
                    <p class="review-text">"Freshly roasted and delivered within 24 hours of ordering. You can genuinely taste the craft in every cup."</p>
                    <div class="reviewer">
                        <strong>Rohan Kulkarni</strong>
                        <span>Verified Buyer · Mumbai</span>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =====================================
         INTERACTIVE FAQ ACCORDION
    ====================================== -->
    <section id="faq" class="section">
        <div class="container">
            <div class="section-head reveal text-center">
                <span class="section-kicker">Got Questions?</span>
                <h2>Frequently Asked Questions</h2>
            </div>

            <div class="faq-accordion reveal">
                <div class="faq-item">
                    <button class="faq-trigger" aria-expanded="false">
                        <span>When is my coffee roasted?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-content">
                        <p>We roast in small batches daily at our Baner roastery. All orders are dispatched within 24 to 48 hours of roasting to ensure maximum aroma and flavor.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-trigger" aria-expanded="false">
                        <span>What grind size should I choose?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-content">
                        <p>Whole bean is recommended for peak freshness. We also offer custom grinds for Espresso, V60 Pour-Over, Aeropress, French Press, and South Indian Filter.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-trigger" aria-expanded="false">
                        <span>Do you offer wholesale coffee for cafes?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-content">
                        <p>Yes! We partner with artisanal cafes and offices across India. Reach out via our contact form for wholesale pricing and barista training support.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- =====================================
         CONTACT & LOCATION
    ====================================== -->
    <section id="contact" class="section section-light">
        <div class="container contact-wrap">

            <div class="contact-info-card reveal">
                <span class="section-kicker">Connect With Us</span>
                <h2>Let’s talk coffee.</h2>
                <p>
                    Whether you need custom roast recommendations, wholesale cafe supply, or brewing advice — we'd love to connect.
                </p>

                <ul class="contact-list">
                    <li>
                        <div class="contact-icon">📍</div>
                        <div>
                            <strong>Visit Our Roastery</strong>
                            <span>Baner Road, Baner, Pune, Maharashtra 411045</span>
                        </div>
                    </li>
                    <li>
                        <div class="contact-icon">✉</div>
                        <div>
                            <strong>Email Us</strong>
                            <span>hello@brewcraft.example</span>
                        </div>
                    </li>
                    <li>
                        <div class="contact-icon">☎</div>
                        <div>
                            <strong>Call / WhatsApp</strong>
                            <span>+91 90000 00000</span>
                        </div>
                    </li>
                </ul>

                <div class="contact-hours">
                    <strong>Café Hours:</strong> Mon - Sun: 7:30 AM – 10:00 PM
                </div>
            </div>

            <div class="form-card reveal">
                <h3>Send Us a Message</h3>
                <p class="form-sub">We reply to every inquiry within 24 hours.</p>

                <?php
                if ( shortcode_exists( 'contact-form-7' ) ) {
                    echo do_shortcode( '[contact-form-7 id="4331aab" title="Contact form 1"]' );
                } else {
                ?>

                    <form action="" method="post" class="brewcraft-fallback-form" id="brewcraft-contact-form">
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="name">Your Name</label>
                                <input id="name" name="name" type="text" placeholder="e.g. Rahul Sharma" required autocomplete="name">
                            </div>

                            <div class="form-field">
                                <label for="email">Email Address</label>
                                <input id="email" name="email" type="email" placeholder="rahul@example.com" required autocomplete="email">
                            </div>

                            <div class="form-field full">
                                <label for="subject">Subject</label>
                                <input id="subject" name="subject" type="text" placeholder="Coffee inquiry, roast preferences, or cafe wholesale..." required>
                            </div>

                            <div class="form-field full">
                                <label for="message">Your Message</label>
                                <textarea id="message" name="message" placeholder="Tell us about your favorite brew method or inquiry..." required></textarea>
                            </div>
                        </div>

                        <button class="btn btn-primary form-submit" type="submit">
                            <span>Send Message</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </button>
                    </form>

                <?php
                }
                ?>
            </div>

        </div>
    </section>

</main>

<?php
get_footer();
?>