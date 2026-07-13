/**
 * Mebel Maaff - Main JavaScript
 *
 * Handles: scroll reveal, navbar effects, mobile menu,
 * gallery filters, parallax, back-to-top.
 */

document.addEventListener('DOMContentLoaded', () => {

    // ────────────────────────────────────────────────
    // 1. SCROLL REVEAL (IntersectionObserver)
    // ────────────────────────────────────────────────
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
    );

    document.querySelectorAll('.reveal').forEach((el) => {
        revealObserver.observe(el);
    });

    // ────────────────────────────────────────────────
    // 2. NAVBAR SCROLL EFFECT
    // ────────────────────────────────────────────────
    const navbar = document.querySelector('[data-scroll-nav]');

    if (navbar) {
        let navScrolled = false;
        const NAV_ON = 72;
        const NAV_OFF = 28;

        const onScroll = () => {
            const scrollY = window.scrollY;

            if (!navScrolled && scrollY > NAV_ON) {
                navScrolled = true;
                navbar.classList.add('scrolled');
            } else if (navScrolled && scrollY < NAV_OFF) {
                navScrolled = false;
                navbar.classList.remove('scrolled');
            }
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ────────────────────────────────────────────────
    // 3. MOBILE MENU TOGGLE
    // ────────────────────────────────────────────────
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('hidden');
            menuToggle.setAttribute('aria-expanded', String(!isOpen));

            const icon = menuToggle.querySelector('.material-symbols-outlined');
            if (icon) {
                icon.textContent = isOpen ? 'menu' : 'close';
            }
        });

        // Close on nav link click
        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                menuToggle.setAttribute('aria-expanded', 'false');
                const icon = menuToggle.querySelector('.material-symbols-outlined');
                if (icon) icon.textContent = 'menu';
            });
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!mobileMenu.classList.contains('hidden') &&
                !menuToggle.contains(e.target) &&
                !mobileMenu.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                menuToggle.setAttribute('aria-expanded', 'false');
                const icon = menuToggle.querySelector('.material-symbols-outlined');
                if (icon) icon.textContent = 'menu';
            }
        });
    }

    // ────────────────────────────────────────────────
    // 4. GALLERY FILTER TABS
    // ────────────────────────────────────────────────
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    if (filterBtns.length && galleryItems.length) {
        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;

                // Update active button
                filterBtns.forEach((b) => {
                    b.classList.remove('bg-primary', 'text-on-primary');
                    b.classList.add('bg-surface-container', 'text-on-surface-variant');
                });
                btn.classList.remove('bg-surface-container', 'text-on-surface-variant');
                btn.classList.add('bg-primary', 'text-on-primary');

                // Filter items
                galleryItems.forEach((item) => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.classList.remove('hidden-filter');
                    } else {
                        item.classList.add('hidden-filter');
                    }
                });
            });
        });
    }

    // ────────────────────────────────────────────────
    // 5. SMOOTH SCROLL FOR ANCHOR LINKS
    // ────────────────────────────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (targetId && targetId.length > 1) {
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    // ────────────────────────────────────────────────
    // 6. HERO DEPTH EFFECT
    // ────────────────────────────────────────────────
    const parallaxBg = document.querySelector('.parallax-bg');

    if (parallaxBg && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const onScrollParallax = () => {
            const hero = document.getElementById('hero');
            if (!hero) return;

            const heroRect = hero.getBoundingClientRect();
            if (heroRect.top < window.innerHeight && heroRect.bottom > 0) {
                const yOffset = Math.max(-24, Math.min(24, window.scrollY * 0.08));
                parallaxBg.style.transform = `translate3d(0, ${yOffset}px, 0) scale(1.03)`;
            }
        };

        window.addEventListener('scroll', onScrollParallax, { passive: true });
        onScrollParallax();
    }

    // ────────────────────────────────────────────────
    // 7. BACK-TO-TOP BUTTON
    // ────────────────────────────────────────────────
    const backToTop = document.createElement('button');
    backToTop.id = 'back-to-top';
    backToTop.className = 'fixed bottom-24 md:bottom-8 right-4 md:right-8 z-40 w-12 h-12 rounded-full bg-secondary text-on-secondary shadow-lg flex items-center justify-center hover:opacity-90 transition-all duration-300 btn-press';
    backToTop.setAttribute('aria-label', 'Kembali ke atas');
    backToTop.innerHTML = '<span class="material-symbols-outlined">arrow_upward</span>';
    document.body.appendChild(backToTop);

    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    const onScrollBackToTop = () => {
        if (window.scrollY > 400) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    };

    window.addEventListener('scroll', onScrollBackToTop, { passive: true });
    onScrollBackToTop();

    // ────────────────────────────────────────────────
    // 8. IMAGE LAZY LOADING WITH BLUR-UP
    // ────────────────────────────────────────────────
    const blurImages = document.querySelectorAll('.gallery-item img, section img[loading="lazy"]');

    blurImages.forEach((img) => {
        img.classList.add('img-loading');

        if (img.complete) {
            img.classList.remove('img-loading');
            img.classList.add('img-loaded');
        } else {
            img.addEventListener('load', () => {
                img.classList.remove('img-loading');
                img.classList.add('img-loaded');
            });
            img.addEventListener('error', () => {
                img.classList.remove('img-loading');
                img.classList.add('img-loaded');
            });
        }
    });

    // ────────────────────────────────────────────────
    // 9. WHATSAPP CLICK TRACKING (console log)
    // ────────────────────────────────────────────────
    document.querySelectorAll('a[href*="wa.me"]').forEach((link) => {
        link.addEventListener('click', () => {
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'whatsapp_click', {
                    href: link.getAttribute('href'),
                });
            }
        });
    });

    // ────────────────────────────────────────────────
    // 10. TESTIMONIAL FOCUS TREATMENT
    // ────────────────────────────────────────────────
    const testimonialGrid = document.getElementById('testimonial-grid');
    if (testimonialGrid && window.innerWidth >= 768) {
        const children = Array.from(testimonialGrid.children);
        if (children.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            let focusIndex = 0;
            setInterval(() => {
                focusIndex = (focusIndex + 1) % children.length;
                children.forEach((child, i) => {
                    child.classList.toggle('is-softened', i !== focusIndex && i !== 0);
                });
            }, 4200);
        }
    }

    // ────────────────────────────────────────────────
    // 11. REDUCED MOTION CHECK
    // ────────────────────────────────────────────────
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (prefersReducedMotion.matches) {
        // Make all reveal elements visible immediately
        document.querySelectorAll('.reveal').forEach((el) => {
            el.classList.add('visible');
        });
        // Disable parallax
        if (parallaxBg) {
            parallaxBg.style.transform = 'none';
        }
        // Reset back-to-top animation
        if (backToTop) {
            backToTop.style.transition = 'opacity 0.1s ease-out, visibility 0.1s ease-out';
        }
    }

});
