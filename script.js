document.addEventListener("DOMContentLoaded", () => {

    /* =====================================
       MOBILE NAVIGATION TOGGLE
    ====================================== */
    const toggle = document.querySelector(".nav-toggle");
    const nav = document.querySelector(".site-nav");

    if (toggle && nav) {
        toggle.addEventListener("click", () => {
            const open = toggle.getAttribute("aria-expanded") === "true";
            toggle.setAttribute("aria-expanded", String(!open));
            nav.classList.toggle("is-open", !open);
        });

        nav.querySelectorAll("a").forEach(link => {
            link.addEventListener("click", () => {
                nav.classList.remove("is-open");
                toggle.setAttribute("aria-expanded", "false");
            });
        });
    }

    /* =====================================
       DARK ESPRESSO / CREAM MODE TOGGLE
    ====================================== */
    const themeBtn = document.getElementById("theme-toggle");

    if (themeBtn) {
        themeBtn.addEventListener("click", () => {
            document.body.classList.toggle("espresso-mode");
            const isDark = document.body.classList.contains("espresso-mode");

            const icon = themeBtn.querySelector(".toggle-icon");
            const text = themeBtn.querySelector(".toggle-text");

            if (isDark) {
                if (icon) icon.textContent = "🥛";
                if (text) text.textContent = "Cream Mode";
            } else {
                if (icon) icon.textContent = "☕";
                if (text) text.textContent = "Espresso Mode";
            }
        });
    }

    /* =====================================
       INTERACTIVE ROAST SELECTOR WIDGET
    ====================================== */
    const roastTabs = document.querySelectorAll(".roast-tab");
    const roastDisplay = document.getElementById("roast-info-display");

    const roastData = {
        light: {
            name: "Sunrise Blend",
            rating: "★★★★★ (4.9)",
            notes: "Notes of Crisp Citrus, Honey Sweetness & Floral Jasmine",
            brewTip: "Best for: Pour-Over (V60), Aeropress & Chemex"
        },
        medium: {
            name: "House Roast",
            rating: "★★★★★ (5.0)",
            notes: "Notes of Toasted Almond, Milk Chocolate & Molasses",
            brewTip: "Best for: Espresso, Moka Pot & Drip Machine"
        },
        dark: {
            name: "Midnight Roast",
            rating: "★★★★★ (4.8)",
            notes: "Notes of Dark Cocoa Nibs, Roasted Hazelnut & Caramelized Sugar",
            brewTip: "Best for: French Press, Cold Brew & South Indian Filter"
        }
    };

    if (roastTabs.length && roastDisplay) {
        roastTabs.forEach(tab => {
            tab.addEventListener("click", () => {
                roastTabs.forEach(t => t.classList.remove("active"));
                tab.classList.add("active");

                const type = tab.getAttribute("data-roast");
                const data = roastData[type];

                if (data) {
                    roastDisplay.style.opacity = "0";
                    roastDisplay.style.transform = "translateY(4px)";

                    setTimeout(() => {
                        roastDisplay.innerHTML = `
                            <div class="roast-info-meta">
                                <span class="roast-name">${data.name}</span>
                                <span class="roast-rating">${data.rating}</span>
                            </div>
                            <div class="roast-notes">${data.notes}</div>
                            <div class="roast-brew-tip">${data.brewTip}</div>
                        `;
                        roastDisplay.style.opacity = "1";
                        roastDisplay.style.transform = "translateY(0)";
                    }, 150);
                }
            });
        });
    }

    /* =====================================
       INTERACTIVE BREW CALCULATOR LOGIC
    ====================================== */
    const methodBtns = document.querySelectorAll(".calc-method-btn");
    const cupRange = document.getElementById("cup-range");
    const cupValBadge = document.getElementById("cup-count-val");

    const resBeans = document.getElementById("res-beans");
    const resWater = document.getElementById("res-water");
    const resTime = document.getElementById("res-time");
    const resTemp = document.getElementById("res-temp");
    const liquidMeter = document.getElementById("liquid-meter");

    const methodConfigs = {
        v60: { ratio: 15, time: "3:00 min", temp: "93°C" },
        espresso: { ratio: 18, time: "0:30 min", temp: "92°C" },
        french: { ratio: 14, time: "4:00 min", temp: "95°C" },
        aeropress: { ratio: 16, time: "1:30 min", temp: "90°C" }
    };

    let activeMethod = "v60";

    function updateCalculator() {
        if (!cupRange) return;
        const cups = parseInt(cupRange.value) || 1;
        const config = methodConfigs[activeMethod] || methodConfigs.v60;

        const totalWater = cups * 150; // 150ml per cup
        const totalBeans = Math.round(totalWater / config.ratio);

        if (cupValBadge) cupValBadge.textContent = `${cups} Cup${cups > 1 ? 's' : ''} (${totalWater}ml)`;
        if (resBeans) resBeans.textContent = `${totalBeans} g`;
        if (resWater) resWater.textContent = `${totalWater} ml`;
        if (resTime) resTime.textContent = config.time;
        if (resTemp) resTemp.textContent = config.temp;

        if (liquidMeter) {
            const fillPercent = Math.min(100, Math.max(15, (cups / 6) * 100));
            liquidMeter.style.height = `${fillPercent}%`;
        }
    }

    if (methodBtns.length) {
        methodBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                methodBtns.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
                activeMethod = btn.getAttribute("data-method");
                updateCalculator();
            });
        });
    }

    if (cupRange) {
        cupRange.addEventListener("input", updateCalculator);
        updateCalculator();
    }

    /* =====================================
       ANIMATED FLAVOR RADAR BARS
    ====================================== */
    const flavorSection = document.getElementById("flavor-section");
    const barFills = document.querySelectorAll(".bar-fill");

    if (flavorSection && barFills.length && "IntersectionObserver" in window) {
        const barObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    barFills.forEach(bar => {
                        const targetWidth = bar.getAttribute("data-width");
                        bar.style.width = targetWidth;
                    });
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        barObserver.observe(flavorSection);
    } else {
        barFills.forEach(bar => {
            bar.style.width = bar.getAttribute("data-width");
        });
    }

    /* =====================================
       ANIMATED FAQ ACCORDION
    ====================================== */
    const faqTriggers = document.querySelectorAll(".faq-trigger");

    faqTriggers.forEach(trigger => {
        trigger.addEventListener("click", () => {
            const item = trigger.parentElement;
            const isOpen = item.classList.contains("is-active");

            document.querySelectorAll(".faq-item").forEach(i => {
                i.classList.remove("is-active");
                i.querySelector(".faq-trigger").setAttribute("aria-expanded", "false");
                i.querySelector(".faq-icon").textContent = "+";
            });

            if (!isOpen) {
                item.classList.add("is-active");
                trigger.setAttribute("aria-expanded", "true");
                trigger.querySelector(".faq-icon").textContent = "−";
            }
        });
    });

    /* =====================================
       FALLBACK CONTACT FORM SUBMISSION FEEDBACK
    ====================================== */
    const contactForm = document.getElementById("brewcraft-contact-form");
    if (contactForm) {
        contactForm.addEventListener("submit", (e) => {
            e.preventDefault();
            const submitBtn = contactForm.querySelector(".form-submit");
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = "<span>Message Sent! ✓</span>";
                submitBtn.style.background = "#059669";
            }

            const successMsg = document.createElement("div");
            successMsg.className = "form-success-notice";
            successMsg.style.marginTop = "16px";
            successMsg.style.padding = "14px 18px";
            successMsg.style.borderRadius = "12px";
            successMsg.style.background = "rgba(16, 185, 129, 0.1)";
            successMsg.style.border = "1px solid #10B981";
            successMsg.style.color = "#047857";
            successMsg.style.fontWeight = "700";
            successMsg.style.fontSize = "14px";
            successMsg.textContent = "Thank you! Your message has been received. We'll reply within 24 hours.";

            contactForm.appendChild(successMsg);
            contactForm.reset();
        });
    }

    /* =====================================
       SCROLL REVEAL INTERSECTION OBSERVER
    ====================================== */
    // Exclude #home hero elements from reveal observer since hero renders immediately for mobile PageSpeed LCP
    const revealItems = document.querySelectorAll(".reveal:not(#home .reveal)");

    if ("IntersectionObserver" in window && revealItems.length) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        obs.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.05,
                rootMargin: "0px 0px 80px 0px"
            }
        );

        const runObserver = window.requestIdleCallback || ((cb) => setTimeout(cb, 1));
        runObserver(() => {
            revealItems.forEach(item => observer.observe(item));
        });
    } else {
        revealItems.forEach(item => item.classList.add("is-visible"));
    }

});