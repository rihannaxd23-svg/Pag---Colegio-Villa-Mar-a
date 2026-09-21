import './bootstrap';

/**
 * Detectar si el usuario prefiere movimiento reducido en su sistema.
 */
function isReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

document.addEventListener('DOMContentLoaded', () => {
    // Registrar ScrollTrigger de GSAP si está disponible
    if (window.gsap && window.ScrollTrigger) {
        window.gsap.registerPlugin(window.ScrollTrigger);
    }

    // 1. PRELOADER PREMIUM DE BIENVENIDA (Solo 1 vez por sesión)
    initPreloader();

    // 2.0 CARRUSEL DE FONDO EN HERO (Swiper.js Fade Effect)
    initHeroSlider();

    // 2. PARALLAX SUTIL EN HERO
    initHeroParallax();

    // 2.1 CONTADORES ASCENDENTES ANIMADOS EN HERO (Estadísticas)
    initStatCounters();

    // 3. SCROLL REVEAL EN CASCADA PARA GRIDS DE TARJETAS
    initCardGridStagger();

    // 4. GALERÍA HORIZONTAL CON PIN & SCROLLTRIGGER
    initHorizontalGallery();

    // 5. NAVBAR DINÁMICO AL HACER SCROLL (h-20 -> h-16)
    initDynamicNavbar();

    // 6. ANIMACIONES DE ENTRADA AL SCROLL (Intersection Observer fallback)
    initScrollReveal();

    // 7. MENÚ MÓVIL RESPONSIVO
    initMobileMenu();

    // 8. TOASTS Y NOTIFICACIONES FLOTANTES
    initToasts();

    // 9. ESTADOS DE CARGA EN FORMULARIOS
    initFormLoading();

    // 10. LIGHTBOX MODAL (Infraestructura)
    initLightbox();

    // 11. FAQ ACORDEÓN (Admisión)
    initFaqAccordion();

    // 12. Pulido visual para páginas internas
    initPublicPagePolish();

    // 13. Capa premium de microinteracciones visuales
    initPremiumMotionLayer();
});

/**
 * 1. Preloader de carga con animación de escudo/logo.
 * Se muestra 5 segundos en la primera visita y 1 segundo en las siguientes cargas.
 */
function initPreloader() {
    const preloader = document.getElementById('vm-preloader');
    if (!preloader) return;

    const alreadyPreloaded = sessionStorage.getItem('vm_preloaded') === 'true';

    if (isReducedMotion()) {
        preloader.style.display = 'none';
        preloader.remove();
        initHeroEntrance(true);
        return;
    }

    if (window.gsap) {
        const tl = window.gsap.timeline({
            onComplete: () => {
                preloader.style.display = 'none';
                preloader.remove();
                sessionStorage.setItem('vm_preloaded', 'true');
                initHeroEntrance(false);
            }
        });

        tl.fromTo('#preloader-logo', 
            { scale: 0.75, opacity: 0 }, 
            { scale: 1, opacity: 1, duration: alreadyPreloaded ? 0.25 : 0.6, ease: 'back.out(1.7)' }
        )
        .fromTo('#preloader-bar', 
            { scaleX: 0 }, 
            { scaleX: 1, duration: alreadyPreloaded ? 0.5 : 4.1, ease: 'power2.inOut' },
            alreadyPreloaded ? '-=0.1' : '-=0.3'
        )
        .call(() => { preloader.style.pointerEvents = 'none'; })
        .to(preloader, 
            { opacity: 0, duration: alreadyPreloaded ? 0.2 : 0.45, ease: 'power2.out' },
            '+=0.15'
        );
    } else {
        // Fallback sin GSAP
        const fadeDuration = alreadyPreloaded ? 200 : 450;
        setTimeout(() => {
            preloader.style.transition = `opacity ${fadeDuration}ms ease-out`;
            preloader.style.opacity = '0';
            setTimeout(() => {
                preloader.style.display = 'none';
                preloader.remove();
                sessionStorage.setItem('vm_preloaded', 'true');
                initHeroEntrance(true);
            }, fadeDuration);
        }, alreadyPreloaded ? 800 : 4550);
    }
}

/**
 * 2. Entrada visual de los elementos del Hero (título, subtítulo, botones).
 */
function initHeroEntrance(instant = false) {
    const heroSection = document.getElementById('hero-section');
    if (!heroSection) return;

    const heroItems = heroSection.querySelectorAll('.hero-item');
    const heroCard = document.getElementById('hero-image-card');

    if (isReducedMotion() || instant || !window.gsap) {
        heroItems.forEach(el => {
            el.style.opacity = '1';
            el.style.visibility = 'visible';
            el.style.transform = 'none';
        });
        if (heroCard) {
            heroCard.style.opacity = '1';
            heroCard.style.visibility = 'visible';
            heroCard.style.transform = 'none';
        }
        return;
    }

    window.gsap.fromTo(heroItems, 
        { autoAlpha: 0, y: 25 },
        {
            autoAlpha: 1,
            y: 0,
            duration: 0.8,
            stagger: 0.1,
            clearProps: "transform",
            ease: 'power3.out'
        }
    );

    if (heroCard) {
        window.gsap.fromTo(heroCard,
            { autoAlpha: 0, scale: 0.94 },
            {
                autoAlpha: 1,
                scale: 1,
                duration: 0.9,
                clearProps: "transform",
                ease: 'power2.out',
                delay: 0.2
            }
        );
    }
}

/**
 * 2.0 Carrusel dinámico de fondo en el Hero con transición suave (crossFade) cada 4.5 segundos.
 */
function initHeroSlider() {
    const heroSwiperEl = document.querySelector('.hero-swiper');
    if (!heroSwiperEl) return;

    if (window.Swiper) {
        new window.Swiper(heroSwiperEl, {
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            speed: 1200,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
            },
            loop: true,
            allowTouchMove: false,
        });
    } else {
        // Fallback en caso de carga asíncrona de Swiper
        const slides = heroSwiperEl.querySelectorAll('.swiper-slide');
        if (slides.length <= 1) return;
        let current = 0;
        slides.forEach((s, idx) => {
            s.style.transition = 'opacity 1.2s ease-in-out';
            s.style.opacity = idx === 0 ? '1' : '0';
            s.style.position = 'absolute';
            s.style.inset = '0';
        });
        setInterval(() => {
            slides[current].style.opacity = '0';
            current = (current + 1) % slides.length;
            slides[current].style.opacity = '1';
        }, 4500);
    }
}

/**
 * 2.1 Parallax sutil con ScrollTrigger en el Hero.
 */
function initHeroParallax() {
    const heroSection = document.getElementById('hero-section');
    if (!heroSection || isReducedMotion() || !window.gsap || !window.ScrollTrigger) return;

    const heroBg = document.getElementById('hero-parallax-bg');
    const heroCard = document.getElementById('hero-image-card');

    if (heroBg) {
        window.gsap.to(heroBg, {
            yPercent: 20,
            ease: 'none',
            scrollTrigger: {
                trigger: heroSection,
                start: 'top top',
                end: 'bottom top',
                scrub: true
            }
        });
    }

    if (heroCard) {
        window.gsap.to(heroCard, {
            yPercent: 8,
            ease: 'none',
            scrollTrigger: {
                trigger: heroSection,
                start: 'top top',
                end: 'bottom top',
                scrub: 1
            }
        });
    }
}

/**
 * 2.2 CONTADOR ASCENDENTE REUTILIZABLE — Estadísticas en todas las páginas.
 *
 * Estrategia de animación por tipo de valor:
 *  - Numérico puro / con prefijo/sufijo (+50, 100%, 1:5):  cuenta de 0 → valor final
 *  - Texto puro (Lima, Lab, Diario, Clima, 24/7):          fade-in suave (opacity 0 → 1)
 *  - Texto con número embebido (B2+):                      cuenta la parte numérica (2)
 *
 * Soporte: reinicio cada vez que entra en viewport, prefers-reduced-motion, fallback sin GSAP.
 *
 * @param {NodeList|Element[]} elements  — elementos con [data-counter] a animar
 * @param {Object} options               — threshold, duration, ease opcionales
 */
function animateStatCounter(elements, options = {}) {
    if (!elements || !elements.length) return;
    if (isReducedMotion()) return;

    const {
        threshold = 0.2,
        duration = 1.8,
        ease = 'power2.out',
    } = options;

    /**
     * Lanza la animación de conteo en un elemento individual.
     * Siempre parte desde 0 (permite reinicio al volver a llamarla).
     */
    const runAnimation = (el) => {
        // Leer siempre desde data-counter-original (valor fijo de la plantilla)
        const originalText = el.dataset.counterOriginal || el.textContent.trim();
        // Persistir el original la primera vez
        if (!el.dataset.counterOriginal) {
            el.dataset.counterOriginal = originalText;
        }

        // Detectar si hay al menos un dígito en el texto
        const match = originalText.match(/^([^\d]*?)(\d+(?:\.\d+)?)([^\d]*)$/);

        if (!match) {
            // Texto puro (ej: "Lima", "Diario", "Clima") → fade-in suave
            el.style.opacity = '0';
            if (window.gsap) {
                window.gsap.to(el, { opacity: 1, duration: 0.9, ease: 'power1.out', onComplete: () => { el.style.opacity = ''; } });
            } else {
                el.style.transition = 'opacity 0.9s ease';
                requestAnimationFrame(() => { el.style.opacity = '1'; });
            }
            return;
        }

        const prefix     = match[1] || '';
        const targetVal  = parseFloat(match[2]);
        const suffix     = match[3] || '';
        const isDecimal  = match[2].includes('.');
        const decimals   = isDecimal ? match[2].split('.')[1].length : 0;

        if (window.gsap) {
            const state = { val: 0 };
            window.gsap.killTweensOf(state);           // cancelar tween previo si existe
            window.gsap.to(state, {
                val: targetVal,
                duration,
                ease,
                onUpdate() {
                    const cur = isDecimal ? state.val.toFixed(decimals) : Math.round(state.val);
                    el.textContent = `${prefix}${cur}${suffix}`;
                },
                onComplete() {
                    el.textContent = originalText;     // garantizar valor exacto al final
                },
            });
        } else {
            // Fallback rAF sin GSAP
            let start = null;
            const ms = duration * 1000;
            const step = (ts) => {
                if (!start) start = ts;
                const progress = Math.min((ts - start) / ms, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const cur = isDecimal ? (eased * targetVal).toFixed(decimals) : Math.round(eased * targetVal);
                el.textContent = `${prefix}${cur}${suffix}`;
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = originalText;
            };
            requestAnimationFrame(step);
        }
    };

    if (window.IntersectionObserver) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    runAnimation(entry.target);
                }
                // No hay unobserve → se dispara cada vez que entra en viewport
            });
        }, { threshold, rootMargin: '0px 0px -20px 0px' });

        elements.forEach(el => {
            // Disparo inmediato si ya está visible al cargar (scroll restaurado, recarga a mitad de página)
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                runAnimation(el);
            }
            observer.observe(el);
        });
    } else {
        elements.forEach(el => runAnimation(el));
    }
}

/**
 * 2.3 initStatCounters — punto de entrada central que inicializa todos los [data-counter]
 * de la página actual usando animateStatCounter().
 */
function initStatCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;
    animateStatCounter(counters);
}

/**
 * 3. Scroll reveal en cascada (stagger) para grids de tarjetas en todas las páginas.
 */
function initCardGridStagger() {
    const grids = document.querySelectorAll('[data-stagger-grid]');
    if (!grids.length) return;

    if (isReducedMotion() || !window.gsap || !window.ScrollTrigger) {
        grids.forEach(grid => {
            Array.from(grid.children).forEach(card => {
                card.style.opacity = '1';
                card.style.visibility = 'visible';
                card.style.transform = 'none';
            });
        });
        return;
    }

    grids.forEach(grid => {
        const cards = Array.from(grid.children);
        if (!cards.length) return;

        window.gsap.fromTo(cards,
            { autoAlpha: 0, y: 34, scale: 0.96 },
            { 
                autoAlpha: 1, 
                y: 0, 
                scale: 1,
                duration: 0.78,
                stagger: {
                    each: 0.08,
                    from: "start"
                },
                clearProps: "transform,opacity,visibility",
                ease: "power3.out",
                scrollTrigger: {
                    trigger: grid,
                    start: "top 86%",
                    toggleActions: "play none none none"
                }
            }
        );
    });
}

/**
 * 4. Galería horizontal "Vida en Villa María" (Carrusel continuo estilo vitrina).
 * Movimiento automático lento hacia la izquierda, con pausa en hover y soporte de accesibilidad.
 */
function initHorizontalGallery() {
    const section = document.getElementById('horizontal-gallery-section');
    const track = document.getElementById('horizontal-track');
    const wrapper = section ? section.querySelector('.horizontal-gallery-wrapper') : null;
    if (!section || !track || !wrapper) return;

    // Si el usuario prefiere movimiento reducido, dejamos scroll horizontal nativo accesible
    if (isReducedMotion()) {
        wrapper.classList.add('overflow-x-auto', 'pb-4');
        wrapper.style.scrollBehavior = 'smooth';
        track.style.transform = 'none';
        return;
    }

    // Duplicar los elementos del track para lograr un loop infinito continuo sin saltos
    const originalChildren = Array.from(track.children);
    if (originalChildren.length === 0) return;

    // Clonar una vez los items para la repetición infinita
    originalChildren.forEach(child => {
        const clone = child.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        track.appendChild(clone);
    });

    let galleryTween = null;

    const setupAutoScroll = () => {
        if (galleryTween) galleryTween.kill();

        // Distancia para 1 ciclo completo (la mitad del scrollWidth total)
        const singleCycleWidth = track.scrollWidth / 2;
        if (singleCycleWidth <= 0) return;

        // Velocidad relajada tipo vitrina: ~40px por segundo
        const speedPixelsPerSecond = 40;
        const duration = singleCycleWidth / speedPixelsPerSecond;

        if (window.gsap) {
            galleryTween = window.gsap.to(track, {
                x: -singleCycleWidth,
                duration: Math.max(duration, 30),
                ease: 'none',
                repeat: -1,
                modifiers: {
                    x: window.gsap.utils.unitize(x => {
                        const val = parseFloat(x);
                        return ((val % singleCycleWidth) - singleCycleWidth) % singleCycleWidth;
                    })
                }
            });
        }
    };

    // Inicializar después de cargar dimensiones e imágenes
    if (document.readyState === 'complete') {
        setupAutoScroll();
    } else {
        window.addEventListener('load', setupAutoScroll, { once: true });
    }

    // Pausar al pasar el mouse (hover) y reanudar al salir
    wrapper.addEventListener('mouseenter', () => {
        if (galleryTween) galleryTween.pause();
    });

    wrapper.addEventListener('mouseleave', () => {
        if (galleryTween) galleryTween.play();
    });

    // Soporte táctil en dispositivos móviles
    wrapper.addEventListener('touchstart', () => {
        if (galleryTween) galleryTween.pause();
    }, { passive: true });

    wrapper.addEventListener('touchend', () => {
        if (galleryTween) galleryTween.play();
    }, { passive: true });

    // Recalcular en resize con debounce
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(setupAutoScroll, 200);
    });
}

/**
 * 5. Navbar dinámico que reduce su tamaño y aumenta desenfoque al hacer scroll (> 80px).
 */
function initDynamicNavbar() {
    const navbar = document.getElementById('main-navbar');
    if (!navbar) return;

    let isScrolled = false;
    let isCompact = false;

    const handleScroll = () => {
        const currentScroll = window.scrollY || document.documentElement.scrollTop;

        // Desenfoque y sombra a partir de 20px
        if (currentScroll > 20) {
            if (!isScrolled) {
                navbar.classList.add('navbar-scrolled');
                isScrolled = true;
            }
        } else {
            if (isScrolled) {
                navbar.classList.remove('navbar-scrolled');
                isScrolled = false;
            }
        }

        // Reducción de altura a partir de 80px (h-20 -> h-16)
        if (currentScroll > 80) {
            if (!isCompact) {
                navbar.classList.add('navbar-compact');
                isCompact = true;
            }
        } else {
            if (isCompact) {
                navbar.classList.remove('navbar-compact');
                isCompact = false;
            }
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
}

/**
 * 6. Observador de intersección para animaciones suaves tradicionales (.reveal).
 */
function initScrollReveal() {
    const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
    if (!revealElements.length) return;

    if (isReducedMotion()) {
        revealElements.forEach(el => el.classList.add('active'));
        return;
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        });

        revealElements.forEach(el => observer.observe(el));
    } else {
        revealElements.forEach(el => el.classList.add('active'));
    }
}

/**
 * 7. Menú móvil interactivo con transición suave.
 */
function initMobileMenu() {
    const toggleBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (!toggleBtn || !mobileMenu) return;

    toggleBtn.addEventListener('click', () => {
        const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
        toggleBtn.setAttribute('aria-expanded', !isExpanded);
        mobileMenu.classList.toggle('hidden');

        const iconOpen = toggleBtn.querySelector('.icon-open');
        const iconClose = toggleBtn.querySelector('.icon-close');
        if (iconOpen && iconClose) {
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        }
    });

    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            toggleBtn.setAttribute('aria-expanded', 'false');
            const iconOpen = toggleBtn.querySelector('.icon-open');
            const iconClose = toggleBtn.querySelector('.icon-close');
            if (iconOpen && iconClose) {
                iconOpen.classList.remove('hidden');
                iconClose.classList.add('hidden');
            }
        });
    });
}

/**
 * 8. Gestión y cierre automático de Notificaciones Toast.
 */
function initToasts() {
    const toasts = document.querySelectorAll('[data-toast]');
    toasts.forEach(toast => {
        const dismissBtn = toast.querySelector('[data-dismiss-toast]');
        
        const removeToast = () => {
            toast.classList.remove('toast-animate-in');
            toast.classList.add('toast-animate-out');
            setTimeout(() => toast.remove(), 350);
        };

        if (dismissBtn) {
            dismissBtn.addEventListener('click', removeToast);
        }

        setTimeout(removeToast, 6000);
    });
}

/**
 * 9. Prevenir múltiples envíos en formularios con indicador visual de carga.
 */
function initFormLoading() {
    document.querySelectorAll('form[data-loading]').forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!this.checkValidity()) return;

            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Procesando...</span>
                `;
            }
        });
    });
}

/**
 * 10. Lightbox modal para la galería de Infraestructura.
 */
function initLightbox() {
    const modal = document.getElementById('lightbox-modal');
    if (!modal) return;

    const imgEl = document.getElementById('lightbox-img');
    const captionEl = document.getElementById('lightbox-caption');
    const closeBtn = document.getElementById('lightbox-close');

    const openLightbox = (src, title) => {
        imgEl.src = src;
        captionEl.textContent = title || '';
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeLightbox = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        imgEl.src = '';
    };

    document.querySelectorAll('.lightbox-trigger').forEach(el => {
        el.addEventListener('click', () => openLightbox(el.dataset.img, el.dataset.title));
    });

    closeBtn && closeBtn.addEventListener('click', closeLightbox);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeLightbox();
    });
}

/**
 * 11. Acordeón de Preguntas Frecuentes (FAQs) en la página de Admisión.
 */
function initFaqAccordion() {
    const accordion = document.getElementById('faq-accordion');
    if (!accordion) return;

    accordion.querySelectorAll('.faq-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const content = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon');
            const isOpen = !content.classList.contains('hidden');

            accordion.querySelectorAll('.faq-content').forEach(c => c.classList.add('hidden'));
            accordion.querySelectorAll('.faq-icon').forEach(i => {
                i.textContent = '+';
                i.classList.remove('text-vm-red');
                i.classList.add('text-vm-blue');
            });

            if (!isOpen) {
                content.classList.remove('hidden');
                icon.textContent = '−';
                icon.classList.remove('text-vm-blue');
                icon.classList.add('text-vm-red');
            }
        });
    });
}

/**
 * 12. Mejora visual transversal para vistas publicas.
 * Añade entrada del banner, reveal automático y tilt sutil en tarjetas.
 */
function initPublicPagePolish() {
    const pageHero = document.querySelector('.vm-page-hero');

    if (pageHero) {
        const heroCopyItems = pageHero.querySelectorAll('.vm-page-hero-badge, .vm-page-hero-title, .vm-page-hero-description');

        if (!isReducedMotion() && window.gsap && heroCopyItems.length) {
            window.gsap.fromTo(heroCopyItems,
                { autoAlpha: 0, y: 24 },
                {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.9,
                    stagger: 0.12,
                    ease: 'power3.out',
                    delay: 0.1
                }
            );
        } else {
            heroCopyItems.forEach(el => {
                el.style.opacity = '1';
                el.style.transform = 'none';
            });
        }
    }

    document.querySelectorAll('main section .vm-card:not(.reveal):not(.reveal-left):not(.reveal-right):not(.reveal-scale)').forEach((card, index) => {
        card.classList.add('reveal-scale');
        card.classList.add(`delay-${Math.min((index % 5) + 1, 5) * 100}`);
    });

    document.querySelectorAll('main section h2:not(.reveal):not(.reveal-left), main section h3:not(.reveal):not(.reveal-left)').forEach(heading => {
        if (!heading.closest('.vm-card')) {
            heading.classList.add('reveal-left');
        }
    });

    initScrollReveal();
    initCardTilt();
}

/**
 * Tilt discreto para tarjetas grandes en desktop.
 */
function initCardTilt() {
    if (isReducedMotion() || !window.matchMedia('(pointer: fine)').matches) return;

    const cards = document.querySelectorAll('.vm-card');
    cards.forEach(card => {
        card.classList.add('vm-tilt-ready');

        card.addEventListener('mousemove', event => {
            const rect = card.getBoundingClientRect();
            const x = ((event.clientX - rect.left) / rect.width) - 0.5;
            const y = ((event.clientY - rect.top) / rect.height) - 0.5;
            const rotateX = Math.max(Math.min(y * -5, 5), -5);
            const rotateY = Math.max(Math.min(x * 5, 5), -5);

            card.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
}

/**
 * Capa premium transversal: entrada de secciones, botones magneticos y profundidad sutil.
 */
function initPremiumMotionLayer() {
    initPremiumSectionReveals();
    initMagneticActions();
    initPointerGlow();
    initHeroPremiumMotion();
}

function initPremiumSectionReveals() {
    if (isReducedMotion() || !window.gsap || !window.ScrollTrigger) return;

    const sections = document.querySelectorAll('main > section');
    sections.forEach(section => {
        const introItems = section.querySelectorAll('.vm-section-label, .vm-home-label-pill, h1, h2, h3');
        if (introItems.length) {
            window.gsap.fromTo(introItems,
                { autoAlpha: 0, y: 28, filter: 'blur(8px)' },
                {
                    autoAlpha: 1,
                    y: 0,
                    filter: 'blur(0px)',
                    duration: 0.9,
                    stagger: 0.08,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 78%',
                        toggleActions: 'play none none none'
                    }
                }
            );
        }

        const media = section.querySelectorAll('img');
        if (media.length) {
            window.gsap.fromTo(media,
                { autoAlpha: 0, scale: 1.04, y: 24 },
                {
                    autoAlpha: 1,
                    scale: 1,
                    y: 0,
                    duration: 1.05,
                    stagger: 0.06,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 82%',
                        toggleActions: 'play none none none'
                    }
                }
            );
        }
    });
}

function initMagneticActions() {
    if (isReducedMotion() || !window.matchMedia('(pointer: fine)').matches) return;

    const actions = document.querySelectorAll('a[class*="rounded"], button[class*="rounded"]');
    actions.forEach(action => {
        action.classList.add('vm-magnetic-action');

        action.addEventListener('mousemove', event => {
            const rect = action.getBoundingClientRect();
            const x = event.clientX - rect.left - rect.width / 2;
            const y = event.clientY - rect.top - rect.height / 2;
            action.style.setProperty('--mx', `${x * 0.16}px`);
            action.style.setProperty('--my', `${y * 0.18}px`);
        });

        action.addEventListener('mouseleave', () => {
            action.style.setProperty('--mx', '0px');
            action.style.setProperty('--my', '0px');
        });
    });
}

function initPointerGlow() {
    if (isReducedMotion() || !window.matchMedia('(pointer: fine)').matches) return;

    document.querySelectorAll('.vm-card').forEach(card => {
        card.addEventListener('pointermove', event => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--glow-x', `${event.clientX - rect.left}px`);
            card.style.setProperty('--glow-y', `${event.clientY - rect.top}px`);
        });
    });
}

function initHeroPremiumMotion() {
    if (isReducedMotion() || !window.gsap) return;

    const hero = document.getElementById('hero-section');
    if (!hero) return;

    const nav = document.getElementById('main-navbar');
    const heroTitle = hero.querySelector('h1');
    const heroActions = hero.querySelectorAll('a');

    if (nav) {
        window.gsap.fromTo(nav,
            { y: -18, autoAlpha: 0 },
            { y: 0, autoAlpha: 1, duration: 0.7, ease: 'power3.out', delay: 0.1 }
        );
    }

    if (heroTitle) {
        window.gsap.fromTo(heroTitle,
            { letterSpacing: '0.08em', filter: 'blur(10px)' },
            { letterSpacing: '0em', filter: 'blur(0px)', duration: 1.1, ease: 'power3.out', delay: 0.15 }
        );
    }

    if (heroActions.length) {
        window.gsap.fromTo(heroActions,
            { autoAlpha: 0, y: 18, scale: 0.96 },
            { autoAlpha: 1, y: 0, scale: 1, duration: 0.7, stagger: 0.08, ease: 'back.out(1.45)', delay: 0.35 }
        );
    }
}

// Recalcular medidas de ScrollTrigger una vez que todas las imágenes y fuentes carguen completamente
window.addEventListener('load', () => {
    if (window.ScrollTrigger) {
        window.ScrollTrigger.refresh();
    }
});
