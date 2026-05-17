document.addEventListener('DOMContentLoaded', function () {

    // Apply dynamic hero background without inline style attribute.
    var heroDynamic = document.querySelector('[data-hero-bg]');
    if (heroDynamic) {
        var heroBg = heroDynamic.getAttribute('data-hero-bg');
        if (heroBg) {
            heroDynamic.style.backgroundImage = 'url("' + heroBg.replace(/"/g, '\\"') + '")';
            heroDynamic.style.backgroundPosition = 'center';
            heroDynamic.style.backgroundSize = 'cover';
            heroDynamic.style.backgroundRepeat = 'no-repeat';
        }
    }

    // ==========================================
    // AOS INIT
    // ==========================================
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 650,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50,
        });
    }

    // ==========================================
    // MOBILE MENU
    // ==========================================
    var menuButton = document.getElementById('mobileMenuButton');
    var mobileMenu = document.getElementById('mobileMenu');

    if (menuButton && mobileMenu) {
        var icon = menuButton.querySelector('i');

        function setExpanded(expanded) {
            menuButton.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            mobileMenu.classList.toggle('hidden', !expanded);
            if (icon) {
                icon.classList.toggle('fa-bars', !expanded);
                icon.classList.toggle('fa-times', expanded);
            }
        }

        setExpanded(false);
        menuButton.addEventListener('click', function () {
            setExpanded(menuButton.getAttribute('aria-expanded') !== 'true');
        });
        mobileMenu.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () { setExpanded(false); });
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) setExpanded(false);
        });
    }

    // ==========================================
    // NAVBAR SHRINK ON SCROLL
    // ==========================================
    var nav = document.querySelector('nav');
    if (nav) {
        function onNavScroll() {
            nav.classList.toggle('nav-scrolled', window.scrollY > 60);
        }
        window.addEventListener('scroll', onNavScroll, { passive: true });
        onNavScroll();
    }

    // ==========================================
    // SCROLL ANIMATE (IntersectionObserver)
    // Otomatis animasi semua elemen dgn class
    // scroll-animate, card, section heading
    // ==========================================
    var scrollEls = document.querySelectorAll(
        '.scroll-animate, [data-scroll]'
    );

    if (scrollEls.length && 'IntersectionObserver' in window) {
        var scrollObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    scrollObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        scrollEls.forEach(function (el) { scrollObs.observe(el); });
    }

    // ==========================================
    // AUTO SCROLL-ANIMATE pada card & section
    // Tambah class scroll-animate ke semua card
    // dan section heading secara otomatis
    // ==========================================
    var autoTargets = document.querySelectorAll(
        'section h2, section h3:not(nav h3), ' +
        '.bg-white.rounded-3xl, .bg-white.rounded-2xl, ' +
        '.bg-white.p-3, .bg-white.p-6, .bg-white.p-8, ' +
        'section .aspect-square, ' +
        '.rounded-3xl.shadow-sm, .rounded-2xl.shadow-sm, ' +
        '.grid > div:not([class*="absolute"]):not([class*="pointer"])'
    );

    if ('IntersectionObserver' in window) {
        var autoObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    // stagger berdasarkan index dalam parent
                    var siblings = Array.from(entry.target.parentElement.children);
                    var idx = siblings.indexOf(entry.target);
                    entry.target.style.transitionDelay = (idx * 0.07) + 's';
                    entry.target.classList.add('is-visible');
                    autoObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        autoTargets.forEach(function (el) {
            if (!el.classList.contains('scroll-animate')) {
                el.classList.add('scroll-animate');
                autoObs.observe(el);
            }
        });
    }

    // ==========================================
    // COUNTER ANIMATION
    // ==========================================
    function animateCounter(el) {
        var raw = el.textContent.trim();
        var num = parseFloat(raw.replace(/[^0-9.]/g, ''));
        if (isNaN(num) || num === 0) return;
        var suffix = raw.replace(/^[\d.,]+/, '').trim();
        var isDecimal = raw.indexOf('.') !== -1;
        var duration = 1400;
        var start = performance.now();
        function update(now) {
            var p = Math.min((now - start) / duration, 1);
            var e = 1 - Math.pow(1 - p, 3);
            el.textContent = (isDecimal ? (num * e).toFixed(1) : Math.floor(num * e)) + suffix;
            if (p < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
    }

    if ('IntersectionObserver' in window) {
        var counterObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.text-4xl.font-bold, .text-5xl.font-bold').forEach(function (el) {
            if (/^[\d.,]+/.test(el.textContent.trim())) {
                counterObs.observe(el);
            }
        });
    }

    // ==========================================
    // MOBILE MENU CAROUSEL (Bootstrap)
    // Setiap grid menu jadi Bootstrap Carousel di HP
    // ==========================================
    var menuPage = document.querySelector('.menu-page');
    if (menuPage) {
        function buildMenuBootstrapCarousel() {
            var isMobile = window.matchMedia('(max-width: 1024px)').matches;
            var grids = menuPage.querySelectorAll('.grid.grid-cols-2.lg\\:grid-cols-3');

            grids.forEach(function (grid, gridIdx) {
                var cards = Array.from(grid.children).filter(function (child) {
                    return child.classList && child.classList.contains('card');
                });
                if (!cards.length) return;

                if (!isMobile) {
                    grid.classList.remove('menu-grid-hidden-mobile');
                    if (grid._bsCarouselInstance) {
                        grid._bsCarouselInstance.dispose();
                        grid._bsCarouselInstance = null;
                    }
                    if (grid._bsCarouselEl && grid._bsCarouselEl.parentNode) {
                        grid._bsCarouselEl.parentNode.removeChild(grid._bsCarouselEl);
                    }
                    grid._bsCarouselEl = null;
                    return;
                }

                if (grid._bsCarouselEl) return;

                var carouselId = 'menuMobileCarousel' + gridIdx;
                var carousel = document.createElement('div');
                carousel.id = carouselId;
                carousel.className = 'carousel slide menu-bs-carousel';
                carousel.setAttribute('data-bs-touch', 'true');
                carousel.setAttribute('data-bs-interval', '3500');

                var indicatorsHtml = '';
                if (cards.length > 1) {
                    indicatorsHtml = '<div class="carousel-indicators menu-bs-indicators">' +
                        cards.map(function (_card, idx) {
                            return '<button type="button" data-bs-target="#' + carouselId + '" data-bs-slide-to="' + idx + '"' +
                                (idx === 0 ? ' class="active" aria-current="true"' : '') +
                                ' aria-label="Slide ' + (idx + 1) + '"></button>';
                        }).join('') +
                        '</div>';
                }

                var itemsHtml = cards.map(function (card, idx) {
                    var cardClone = card.cloneNode(true);
                    cardClone.classList.remove('scroll-animate');
                    cardClone.classList.add('is-visible');
                    cardClone.removeAttribute('data-aos');
                    cardClone.querySelectorAll('.scroll-animate').forEach(function (el) {
                        el.classList.remove('scroll-animate');
                        el.classList.add('is-visible');
                    });
                    cardClone.querySelectorAll('[data-aos]').forEach(function (el) {
                        el.removeAttribute('data-aos');
                    });

                    return '<div class="carousel-item' + (idx === 0 ? ' active' : '') + '">' +
                        '<div class="menu-bs-slide">' + cardClone.outerHTML + '</div>' +
                        '</div>';
                }).join('');

                var controlsHtml = '';
                if (cards.length > 1) {
                    controlsHtml =
                        '<button class="carousel-control-prev menu-bs-control" type="button" data-bs-target="#' + carouselId + '" data-bs-slide="prev">' +
                        '<span class="carousel-control-prev-icon" aria-hidden="true"></span>' +
                        '<span class="visually-hidden">Previous</span>' +
                        '</button>' +
                        '<button class="carousel-control-next menu-bs-control" type="button" data-bs-target="#' + carouselId + '" data-bs-slide="next">' +
                        '<span class="carousel-control-next-icon" aria-hidden="true"></span>' +
                        '<span class="visually-hidden">Next</span>' +
                        '</button>';
                }

                carousel.innerHTML =
                    '<div class="carousel-inner">' + itemsHtml + '</div>' +
                    indicatorsHtml +
                    controlsHtml;

                grid.classList.add('menu-grid-hidden-mobile');
                grid.insertAdjacentElement('afterend', carousel);
                grid._bsCarouselEl = carousel;

                if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
                    grid._bsCarouselInstance = new bootstrap.Carousel(carousel, {
                        interval: cards.length > 1 ? 2000 : false,
                        ride: false,
                        pause: 'hover',
                        wrap: true,
                        touch: true
                    });
                }
            });
        }

        var carouselResizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(carouselResizeTimer);
            carouselResizeTimer = setTimeout(buildMenuBootstrapCarousel, 120);
        });

        buildMenuBootstrapCarousel();
    }

    // ==========================================
    // MOBILE GALLERY CAROUSEL (Bootstrap)
    // Grid galeri jadi carousel di HP
    // ==========================================
    var galleryPage = document.querySelector('.gallery-page');
    if (galleryPage) {
        function buildGalleryBootstrapCarousel() {
            var isMobile = window.matchMedia('(max-width: 1024px)').matches;
            var grids = galleryPage.querySelectorAll('.gallery-mobile-grid');

            grids.forEach(function (grid, gridIdx) {
                var cards = Array.from(grid.children).filter(function (child) {
                    return child.classList && child.classList.contains('aspect-square');
                });
                if (!cards.length) return;

                if (!isMobile) {
                    grid.classList.remove('gallery-grid-hidden-mobile');
                    if (grid._bsCarouselInstance) {
                        grid._bsCarouselInstance.dispose();
                        grid._bsCarouselInstance = null;
                    }
                    if (grid._bsCarouselEl && grid._bsCarouselEl.parentNode) {
                        grid._bsCarouselEl.parentNode.removeChild(grid._bsCarouselEl);
                    }
                    grid._bsCarouselEl = null;
                    return;
                }

                if (grid._bsCarouselEl) return;

                var carouselId = 'galleryMobileCarousel' + gridIdx;
                var carousel = document.createElement('div');
                carousel.id = carouselId;
                carousel.className = 'carousel slide gallery-bs-carousel';
                carousel.setAttribute('data-bs-touch', 'true');
                carousel.setAttribute('data-bs-interval', '3500');

                var indicatorsHtml = '';
                if (cards.length > 1) {
                    indicatorsHtml = '<div class="carousel-indicators gallery-bs-indicators">' +
                        cards.map(function (_card, idx) {
                            return '<button type="button" data-bs-target="#' + carouselId + '" data-bs-slide-to="' + idx + '"' +
                                (idx === 0 ? ' class="active" aria-current="true"' : '') +
                                ' aria-label="Slide ' + (idx + 1) + '"></button>';
                        }).join('') +
                        '</div>';
                }

                var itemsHtml = cards.map(function (card, idx) {
                    var cardClone = card.cloneNode(true);
                    cardClone.classList.remove('scroll-animate');
                    cardClone.classList.add('is-visible');
                    cardClone.removeAttribute('data-aos');
                    cardClone.querySelectorAll('.scroll-animate').forEach(function (el) {
                        el.classList.remove('scroll-animate');
                        el.classList.add('is-visible');
                    });
                    cardClone.querySelectorAll('[data-aos]').forEach(function (el) {
                        el.removeAttribute('data-aos');
                    });

                    return '<div class="carousel-item' + (idx === 0 ? ' active' : '') + '">' +
                        '<div class="gallery-bs-slide">' + cardClone.outerHTML + '</div>' +
                        '</div>';
                }).join('');

                var controlsHtml = '';
                if (cards.length > 1) {
                    controlsHtml =
                        '<button class="carousel-control-prev gallery-bs-control" type="button" data-bs-target="#' + carouselId + '" data-bs-slide="prev">' +
                        '<span class="carousel-control-prev-icon" aria-hidden="true"></span>' +
                        '<span class="visually-hidden">Previous</span>' +
                        '</button>' +
                        '<button class="carousel-control-next gallery-bs-control" type="button" data-bs-target="#' + carouselId + '" data-bs-slide="next">' +
                        '<span class="carousel-control-next-icon" aria-hidden="true"></span>' +
                        '<span class="visually-hidden">Next</span>' +
                        '</button>';
                }

                carousel.innerHTML = indicatorsHtml +
                    '<div class="carousel-inner">' + itemsHtml + '</div>' +
                    controlsHtml;

                grid.classList.add('gallery-grid-hidden-mobile');
                grid.insertAdjacentElement('afterend', carousel);
                grid._bsCarouselEl = carousel;

                if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
                    grid._bsCarouselInstance = new bootstrap.Carousel(carousel, {
                        interval: cards.length > 1 ? 2000 : false,
                        ride: false,
                        pause: 'hover',
                        wrap: true,
                        touch: true
                    });
                }
            });
        }

        var galleryCarouselResizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(galleryCarouselResizeTimer);
            galleryCarouselResizeTimer = setTimeout(buildGalleryBootstrapCarousel, 120);
        });

        buildGalleryBootstrapCarousel();
    }

    // ==========================================
    // MOBILE REVIEWS TESTIMONIAL CAROUSEL
    // Testimoni review jadi carousel di HP
    // ==========================================
    var reviewsPage = document.querySelector('.reviews-page');
    if (reviewsPage) {
        function buildReviewsTestimonialCarousel() {
            var isMobile = window.matchMedia('(max-width: 1024px)').matches;
            var grids = reviewsPage.querySelectorAll('.reviews-testimonial-grid');

            grids.forEach(function (grid, gridIdx) {
                var cards = Array.from(grid.children).filter(function (child) {
                    return child.classList && child.classList.contains('reviews-testimonial-card');
                });
                if (!cards.length) return;

                if (!isMobile) {
                    grid.classList.remove('reviews-testimonial-grid-hidden-mobile');
                    if (grid._bsCarouselInstance) {
                        grid._bsCarouselInstance.dispose();
                        grid._bsCarouselInstance = null;
                    }
                    if (grid._bsCarouselEl && grid._bsCarouselEl.parentNode) {
                        grid._bsCarouselEl.parentNode.removeChild(grid._bsCarouselEl);
                    }
                    grid._bsCarouselEl = null;
                    return;
                }

                if (grid._bsCarouselEl) return;

                var carouselId = 'reviewsTestimonialCarousel' + gridIdx;
                var carousel = document.createElement('div');
                carousel.id = carouselId;
                carousel.className = 'carousel slide reviews-bs-carousel';
                carousel.setAttribute('data-bs-touch', 'true');
                carousel.setAttribute('data-bs-interval', '3500');

                var indicatorsHtml = '';
                if (cards.length > 1) {
                    indicatorsHtml = '<div class="carousel-indicators reviews-bs-indicators">' +
                        cards.map(function (_card, idx) {
                            return '<button type="button" data-bs-target="#' + carouselId + '" data-bs-slide-to="' + idx + '"' +
                                (idx === 0 ? ' class="active" aria-current="true"' : '') +
                                ' aria-label="Slide ' + (idx + 1) + '"></button>';
                        }).join('') +
                        '</div>';
                }

                var itemsHtml = cards.map(function (card, idx) {
                    var cardClone = card.cloneNode(true);
                    cardClone.classList.remove('scroll-animate');
                    cardClone.classList.add('is-visible');
                    cardClone.removeAttribute('data-aos');
                    cardClone.querySelectorAll('.scroll-animate').forEach(function (el) {
                        el.classList.remove('scroll-animate');
                        el.classList.add('is-visible');
                    });
                    cardClone.querySelectorAll('[data-aos]').forEach(function (el) {
                        el.removeAttribute('data-aos');
                    });

                    return '<div class="carousel-item' + (idx === 0 ? ' active' : '') + '">' +
                        '<div class="reviews-bs-slide">' + cardClone.outerHTML + '</div>' +
                        '</div>';
                }).join('');

                var controlsHtml = '';
                if (cards.length > 1) {
                    controlsHtml =
                        '<button class="carousel-control-prev reviews-bs-control" type="button" data-bs-target="#' + carouselId + '" data-bs-slide="prev">' +
                        '<span class="carousel-control-prev-icon" aria-hidden="true"></span>' +
                        '<span class="visually-hidden">Previous</span>' +
                        '</button>' +
                        '<button class="carousel-control-next reviews-bs-control" type="button" data-bs-target="#' + carouselId + '" data-bs-slide="next">' +
                        '<span class="carousel-control-next-icon" aria-hidden="true"></span>' +
                        '<span class="visually-hidden">Next</span>' +
                        '</button>';
                }

                carousel.innerHTML =
                    '<div class="carousel-inner">' + itemsHtml + '</div>' +
                    indicatorsHtml +
                    controlsHtml;

                grid.classList.add('reviews-testimonial-grid-hidden-mobile');
                grid.insertAdjacentElement('afterend', carousel);
                grid._bsCarouselEl = carousel;

                if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
                    grid._bsCarouselInstance = new bootstrap.Carousel(carousel, {
                        interval: cards.length > 1 ? 2000 : false,
                        ride: false,
                        pause: 'hover',
                        wrap: true,
                        touch: true
                    });
                }
            });
        }

        var reviewsCarouselResizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(reviewsCarouselResizeTimer);
            reviewsCarouselResizeTimer = setTimeout(buildReviewsTestimonialCarousel, 120);
        });

        buildReviewsTestimonialCarousel();
    }

    // ==========================================
    // MOBILE HOME SOCIAL CAROUSEL
    // Grid IG/TikTok di beranda jadi carousel di HP
    // ==========================================
    var homePage = document.querySelector('.home-page');
    if (homePage) {
        function buildHomeSocialCarousel(forceRebuild) {
            var isMobile = window.matchMedia('(max-width: 1024px)').matches;
            var grids = homePage.querySelectorAll('.home-social-grid');

            grids.forEach(function (grid, gridIdx) {
                var cards = Array.from(grid.children).filter(function (child) {
                    return child.classList && child.classList.contains('home-social-card');
                });
                if (!cards.length) return;

                if (!isMobile) {
                    grid.classList.remove('home-social-grid-hidden-mobile');
                    if (grid._bsCarouselInstance) {
                        grid._bsCarouselInstance.dispose();
                        grid._bsCarouselInstance = null;
                    }
                    if (grid._bsCarouselEl && grid._bsCarouselEl.parentNode) {
                        grid._bsCarouselEl.parentNode.removeChild(grid._bsCarouselEl);
                    }
                    grid._bsCarouselEl = null;
                    return;
                }

                if (forceRebuild && grid._bsCarouselEl) {
                    if (grid._bsCarouselInstance) {
                        grid._bsCarouselInstance.dispose();
                        grid._bsCarouselInstance = null;
                    }
                    if (grid._bsCarouselEl.parentNode) {
                        grid._bsCarouselEl.parentNode.removeChild(grid._bsCarouselEl);
                    }
                    grid._bsCarouselEl = null;
                }

                if (grid._bsCarouselEl) return;

                var carouselId = 'homeSocialCarousel' + gridIdx;
                var carousel = document.createElement('div');
                carousel.id = carouselId;
                carousel.className = 'carousel slide home-social-bs-carousel';
                carousel.setAttribute('data-bs-touch', 'true');
                carousel.setAttribute('data-bs-interval', 'false');

                var indicatorsHtml = '';
                if (cards.length > 1) {
                    indicatorsHtml = '<div class="carousel-indicators home-social-bs-indicators">' +
                        cards.map(function (_card, idx) {
                            return '<button type="button" data-bs-target="#' + carouselId + '" data-bs-slide-to="' + idx + '"' +
                                (idx === 0 ? ' class="active" aria-current="true"' : '') +
                                ' aria-label="Slide ' + (idx + 1) + '"></button>';
                        }).join('') +
                        '</div>';
                }

                var itemsHtml = cards.map(function (card, idx) {
                    var cardClone = card.cloneNode(true);
                    cardClone.classList.remove('scroll-animate');
                    cardClone.classList.add('is-visible');
                    cardClone.removeAttribute('data-aos');
                    cardClone.querySelectorAll('.scroll-animate').forEach(function (el) {
                        el.classList.remove('scroll-animate');
                        el.classList.add('is-visible');
                    });
                    cardClone.querySelectorAll('[data-aos]').forEach(function (el) {
                        el.removeAttribute('data-aos');
                    });

                    return '<div class="carousel-item' + (idx === 0 ? ' active' : '') + '">' +
                        '<div class="home-social-bs-slide">' + cardClone.outerHTML + '</div>' +
                        '</div>';
                }).join('');

                var controlsHtml = '';
                if (cards.length > 1) {
                    controlsHtml =
                        '<button class="carousel-control-prev home-social-bs-control" type="button" data-bs-target="#' + carouselId + '" data-bs-slide="prev">' +
                        '<span class="carousel-control-prev-icon" aria-hidden="true"></span>' +
                        '<span class="visually-hidden">Previous</span>' +
                        '</button>' +
                        '<button class="carousel-control-next home-social-bs-control" type="button" data-bs-target="#' + carouselId + '" data-bs-slide="next">' +
                        '<span class="carousel-control-next-icon" aria-hidden="true"></span>' +
                        '<span class="visually-hidden">Next</span>' +
                        '</button>';
                }

                carousel.innerHTML =
                    '<div class="carousel-inner">' + itemsHtml + '</div>' +
                    indicatorsHtml +
                    controlsHtml;

                grid.classList.add('home-social-grid-hidden-mobile');
                grid.insertAdjacentElement('afterend', carousel);
                grid._bsCarouselEl = carousel;

                if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
                    grid._bsCarouselInstance = new bootstrap.Carousel(carousel, {
                        interval: false,
                        ride: false,
                        pause: 'hover',
                        wrap: true,
                        touch: true
                    });
                }

                if (window.instgrm && window.instgrm.Embeds && typeof window.instgrm.Embeds.process === 'function') {
                    window.instgrm.Embeds.process();
                }
                if (typeof window.tiktokEmbedLoad === 'function') {
                    window.tiktokEmbedLoad();
                }
            });
        }

        window.__rebuildHomeSocialCarousel = function () {
            buildHomeSocialCarousel(true);
        };

        var homeSocialResizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(homeSocialResizeTimer);
            homeSocialResizeTimer = setTimeout(buildHomeSocialCarousel, 120);
        });

        buildHomeSocialCarousel(false);
    }

    // ==========================================
    // PAGE TRANSITION — fade out on link click
    // ==========================================
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.3s ease';
    requestAnimationFrame(function () {
        requestAnimationFrame(function () {
            document.body.style.opacity = '1';
        });
    });

    document.querySelectorAll('a[href]').forEach(function (a) {
        var href = a.getAttribute('href');
        // hanya internal links, bukan anchor/external/js
        if (!href || href.startsWith('#') || href.startsWith('http') ||
            href.startsWith('mailto') || href.startsWith('tel') ||
            href.startsWith('javascript') || a.target === '_blank') return;

        a.addEventListener('click', function (e) {
            e.preventDefault();
            var dest = a.href;
            document.body.style.opacity = '0';
            setTimeout(function () { window.location.href = dest; }, 280);
        });
    });

});