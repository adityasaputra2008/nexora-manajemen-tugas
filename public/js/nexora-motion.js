/**
 * NEXORA Motion Engine
 * Integrates Lenis (smooth inertial scroll), GSAP + ScrollTrigger (scroll choreography),
 * and Motion (spring micro-interactions) with full reduced-motion & offline safety.
 */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        return;
    }

    function initLenisAndSync() {
        if (typeof window.Lenis === 'undefined') {
            return null;
        }

        // Disable native CSS smooth scroll when Lenis controls scrolling to avoid double-easing jitter
        document.documentElement.classList.remove('scroll-smooth');

        const lenis = new window.Lenis({
            duration: 1.05,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: 'vertical',
            gestureOrientation: 'vertical',
            smoothWheel: true,
            wheelMultiplier: 0.95,
            touchMultiplier: 1.5,
            prevent: (node) => {
                // Allow native scroll inside modals, overflow containers, and textareas
                return Boolean(
                    node.closest('[role="dialog"], [data-lenis-prevent], .overflow-y-auto, .overflow-x-auto, textarea, select')
                );
            },
        });

        window.nexoraLenis = lenis;

        // Sync Lenis with GSAP ScrollTrigger & ticker if GSAP is loaded
        if (typeof window.gsap !== 'undefined') {
            if (typeof window.ScrollTrigger !== 'undefined') {
                lenis.on('scroll', window.ScrollTrigger.update);
            }
            window.gsap.ticker.add((time) => {
                lenis.raf(time * 1000);
            });
            window.gsap.ticker.lagSmoothing(0);
        } else {
            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);
        }

        // Smooth Lenis anchor navigation (#fitur, #cara-kerja, #tentang, etc.)
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', (e) => {
                const href = anchor.getAttribute('href');
                if (!href || href === '#') return;
                const target = document.querySelector(href);
                if (!target) return;

                e.preventDefault();
                lenis.scrollTo(target, { offset: -84, duration: 1.15 });
                if (history.pushState) {
                    history.pushState(null, '', href);
                }
            });
        });

        return lenis;
    }

    function initGsapAnimations() {
        if (typeof window.gsap === 'undefined') {
            return;
        }

        const gsap = window.gsap;
        if (typeof window.ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(window.ScrollTrigger);
        }

        // 1. Landing Page Hero Choreography
        const heroItems = document.querySelectorAll('[data-anim="hero-item"]');
        if (heroItems.length > 0) {
            gsap.from(heroItems, {
                y: 26,
                opacity: 0,
                duration: 0.72,
                stagger: 0.09,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            });
        }

        const heroMockup = document.querySelector('[data-anim="hero-mockup"]');
        if (heroMockup) {
            gsap.from(heroMockup, {
                y: 36,
                scale: 0.96,
                opacity: 0,
                duration: 0.9,
                delay: 0.2,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                onComplete: () => {
                    // Subtle ambient floating motion on the dashboard mockup
                    gsap.to(heroMockup, {
                        y: -7,
                        duration: 3.2,
                        repeat: -1,
                        yoyo: true,
                        ease: 'sine.inOut',
                    });
                },
            });
        }

        // 2. ScrollTrigger Stagger Groups (Feature cards, 4-step workflow cards, etc.)
        if (typeof window.ScrollTrigger !== 'undefined') {
            document.querySelectorAll('[data-anim="stagger-group"]').forEach((group) => {
                const children = group.querySelectorAll('[data-anim="stagger-item"]');
                if (!children.length) return;

                gsap.from(children, {
                    y: 28,
                    opacity: 0,
                    duration: 0.65,
                    stagger: 0.08,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: group,
                        start: 'top 86%',
                        once: true,
                    },
                });
            });

            // Single reveal sections (section headers, About, Dark CTA Banner)
            document.querySelectorAll('[data-anim="fade-up"]').forEach((el) => {
                gsap.from(el, {
                    y: 26,
                    opacity: 0,
                    duration: 0.7,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true,
                    },
                });
            });
        }

        // 3. Snappy Dashboard Entrance (Admin, Coordinator, Member, Profile)
        const mainArea = document.querySelector('main');
        if (mainArea && heroItems.length === 0) {
            const topHeader = mainArea.querySelector('h1, h2');
            if (topHeader && topHeader.parentElement) {
                gsap.from(topHeader.parentElement, {
                    y: 14,
                    opacity: 0,
                    duration: 0.45,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                });
            }

            // Stagger KPI stat cards & primary white cards cleanly
            const cards = mainArea.querySelectorAll('.bg-white.rounded-2xl, .bg-white.rounded-3xl, .bg-slate-900.rounded-3xl');
            if (cards.length > 0) {
                gsap.from(cards, {
                    y: 18,
                    opacity: 0,
                    duration: 0.5,
                    stagger: 0.055,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                });
            }
        }
    }

    function initMotionMicroInteractions() {
        const motionLib = window.Motion;
        if (!motionLib || typeof motionLib.animate !== 'function') {
            return;
        }

        const { animate } = motionLib;

        // Tactile spring hover on interactive metric cards & feature cards
        const interactiveCards = document.querySelectorAll(
            '[data-anim="stagger-item"], main a.bg-white.rounded-2xl, main a.rounded-2xl.bg-slate-50'
        );

        interactiveCards.forEach((card) => {
            card.addEventListener('mouseenter', () => {
                animate(card, { y: -4, scale: 1.01 }, { type: 'spring', stiffness: 380, damping: 24 });
            });
            card.addEventListener('mouseleave', () => {
                animate(card, { y: 0, scale: 1 }, { type: 'spring', stiffness: 320, damping: 26 });
            });
        });

        // Subtle spring press feedback on primary buttons
        document.querySelectorAll('button[type="submit"], a.bg-blue-600, button.bg-blue-600').forEach((btn) => {
            btn.addEventListener('mousedown', () => {
                animate(btn, { scale: 0.97 }, { type: 'spring', stiffness: 500, damping: 28 });
            });
            btn.addEventListener('mouseup', () => {
                animate(btn, { scale: 1 }, { type: 'spring', stiffness: 450, damping: 22 });
            });
            btn.addEventListener('mouseleave', () => {
                animate(btn, { scale: 1 }, { duration: 0.15 });
            });
        });

        // Smooth progress bar entrance animation on dashboards
        document.querySelectorAll('.rounded-full[style*="width:"]').forEach((bar) => {
            const targetWidth = bar.style.width;
            if (!targetWidth || targetWidth === '0%') return;
            bar.style.width = '0%';
            requestAnimationFrame(() => {
                animate(bar, { width: [0, targetWidth] }, { duration: 0.9, easing: [0.22, 1, 0.36, 1] });
            });
        });
    }

    function boot() {
        initLenisAndSync();
        initGsapAnimations();
        initMotionMicroInteractions();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
