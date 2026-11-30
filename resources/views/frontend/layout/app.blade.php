<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <!-- Page Title -->
    <title>@yield('title', 'Cloudytailz – Complete Dog & Cat Pet Care Services')</title>

    <!-- Meta Tags -->
    <meta name="description"
        content="@yield('meta_description', 'Cloudytailz offers premium pet care services for dogs and cats including grooming, healthy food, vet support, and personalized care to keep your furry friends happy and healthy.')">
    <meta name="keywords"
        content="@yield('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India')">
    <meta name="author" content="Cloudytailz">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('canonical', url()->current())">
    @yield('seo_tags')
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset_url('assets/images/favicon.png') }}">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&display=swap"
        rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="{{ asset_url('assets/css/bootstrap.min.css') }}" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="{{ asset_url('assets/css/slicknav.min.css') }}" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="{{ asset_url('assets/css/swiper-bundle.min.css') }}">
    <!-- Font Awesome Icon Css-->
    <link href="{{ asset_url('assets/css/all.min.css') }}" rel="stylesheet" media="screen">
    <!-- Bootstrap Icons Css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Animated Css -->
    <link href="{{ asset_url('assets/css/animate.css') }}" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="{{ asset_url('assets/css/magnific-popup.css') }}">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="{{ asset_url('assets/css/mousecursor.css') }}">
    <!-- Main Custom Css -->
    <link href="{{ asset_url('assets/css/custom.css') }}" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- CloudyTailz Redesign Css -->
    <link href="{{ asset_url('assets/css/cloudytailz-redesign.css') }}" rel="stylesheet" media="screen">
    @stack('styles')

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.SITE_ROUTES = {
            petVisit: "{{ route('submit.petvisit') }}",
            package: "{{ route('submit.package') }}",
            contact: "{{ route('submit.contact') }}",
            thankYou: "{{ route('thank.you') }}"
        };
    </script>

    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-NSRBFX62');</script>
    <!-- End Google Tag Manager -->
</head>

<body>
    <!-- Global Moving Paw Footprints -->
    <div class="ct-global-paws" aria-hidden="true">
        <i class="fa-solid fa-paw ct-moving-paw p1"></i>
        <i class="fa-solid fa-paw ct-moving-paw p2"></i>
        <i class="fa-solid fa-paw ct-moving-paw p3 mobile-d-none "></i>
        <i class="fa-solid fa-paw ct-moving-paw p4"></i>
        <i class="fa-solid fa-paw ct-moving-paw p5"></i>
        <i class="fa-solid fa-paw ct-moving-paw p6 mobile-d-none "></i>
        <i class="fa-solid fa-paw ct-moving-paw p7"></i>
        <i class="fa-solid fa-paw ct-moving-paw p8"></i>
    </div>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NSRBFX62" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18108460882"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'AW-18108460882');
    </script>

    <!-- Appointment Popup Modal Start -->
    <div class="modal fade ct-modal" id="appointmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header ct-modal-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="ct-modal-icon"><i class="fa-solid fa-paw"></i></div>
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0">Book Your Grooming Package</h5>
                            <small style="color: rgba(255,255,255,0.78);">Doorstep grooming for dogs &amp; cats • Prompt slot confirmation</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body ct-modal-body">
                    <form id="packageBookingForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ct-modal-label"><i class="fa-regular fa-user me-1 text-success"></i> Full Name</label>
                                <input type="text" name="name" class="form-control ct-modal-input" placeholder="Enter your full name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="ct-modal-label"><i class="fa-solid fa-phone me-1 text-success"></i> Phone / WhatsApp Number</label>
                                <input type="text" name="phone" class="form-control ct-modal-input" placeholder="+91 98765 43210" required>
                            </div>

                            <div class="col-12">
                                <label class="ct-modal-label"><i class="fa-solid fa-tags me-1 text-success"></i> Selected Package</label>
                                <input type="text" name="package" id="packageInput" class="form-control ct-modal-input fw-bold" style="background: #eef6f1 !important; color: #0c2e28 !important;" placeholder="Selected Package" readonly>
                            </div>

                            <div class="col-12 d-none" id="packageMsg"></div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="ct-btn-primary ct-pulse-btn w-100 py-3" id="packageSubmitBtn">
                                    <span>Confirm Package Booking</span> <i class="fa-solid fa-arrow-right"></i>
                                </button>
                                <div class="ct-modal-trust">
                                    <span><i class="fa-solid fa-circle-check text-success me-1"></i>No hidden fees</span>
                                    <span><i class="fa-solid fa-circle-check text-success me-1"></i>Cancel anytime</span>
                                    <span><i class="fa-solid fa-phone text-success me-1"></i>+91 9429694375</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- Appointment Popup Modal End -->

    <!-- Appointment Popup Modal Start -->
    <div class="modal fade ct-modal" id="appointmentModal2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header ct-modal-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="ct-modal-icon"><i class="fa-regular fa-calendar-check"></i></div>
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0">Schedule Your Pet Visit</h5>
                            <small style="color: rgba(255,255,255,0.78);">Gentle, hygienic grooming &amp; care right at your doorstep</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body ct-modal-body">
                    <form id="petVisitForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ct-modal-label"><i class="fa-regular fa-user me-1 text-success"></i> Full Name</label>
                                <input type="text" name="name" class="form-control ct-modal-input" placeholder="Enter your full name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="ct-modal-label"><i class="fa-regular fa-envelope me-1 text-success"></i> Email Address</label>
                                <input type="email" name="email" class="form-control ct-modal-input" placeholder="you@example.com" required>
                            </div>

                            <div class="col-md-6">
                                <label class="ct-modal-label"><i class="fa-solid fa-phone me-1 text-success"></i> Phone / WhatsApp Number</label>
                                <input type="text" name="phone" class="form-control ct-modal-input" placeholder="+91 98765 43210" required>
                            </div>

                            <div class="col-md-6">
                                <label class="ct-modal-label"><i class="fa-solid fa-paw me-1 text-success"></i> Select a Service</label>
                                <select name="services" class="form-control form-select ct-modal-input" required>
                                    <option value="" disabled selected>Choose a service</option>
                                    <option value="Grooming_Hygiene">Grooming &amp; Hygiene (Dogs &amp; Cats)</option>
                                    <option value="Pet_Health_Checkups">Pet Health Checkups</option>
                                    <option value="Diagnostics_Lab_Testing">Diagnostics &amp; Lab Testing</option>
                                    <option value="General_Health_Checkups">General Health Checkups</option>
                                    <option value="Nutritional_Guidance">Nutritional Guidance</option>
                                    <option value="Puppy_Kitten_Care">Puppy &amp; Kitten Care</option>
                                    <option value="New_Paws_Health_Care">New Paws Health Care</option>
                                    <option value="PetGuard_Health_Check">PetGuard Health Check</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="ct-modal-label"><i class="fa-regular fa-note-sticky me-1 text-success"></i> Pet Details &amp; Preferred Slot</label>
                                <textarea name="message" class="form-control ct-modal-input" rows="3" placeholder="Pet name, dog/cat, breed, preferred date/time &amp; area/pin code"></textarea>
                            </div>

                            <div class="col-12 d-none" id="visitMsg"></div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="ct-btn-primary ct-pulse-btn w-100 py-3" id="visitSubmitBtn">
                                    <span>Book Appointment</span> <i class="fa-solid fa-arrow-right"></i>
                                </button>
                                <div class="ct-modal-trust">
                                    <span><i class="fa-solid fa-circle-check text-success me-1"></i>Trained Groomers</span>
                                    <span><i class="fa-solid fa-circle-check text-success me-1"></i>Doorstep Service</span>
                                    <span><i class="fa-solid fa-phone text-success me-1"></i>+91 9429694375</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- Appointment Popup Modal End -->


    <!-- Preloader Start -->
    <!--<div class="preloader">-->
    <!--    <div class="loading-container">-->
    <!--        <div class="loading"></div>-->
    <!--        <div id="loading-icon"><img src="{{ asset_url('assets/images/logo-png.png') }}" alt=""></div>-->
    <!--    </div>-->
    <!--</div>-->
    <!-- Preloader End -->

    <!-- Header Start -->

    @include('frontend.include.header')

    <!-- Header End -->

    @yield('content')

    <!-- Footer Start -->
    @include('frontend.include.footer')
    <!-- Footer End -->


    <!-- Left Side Call Button -->
    <a href="tel:+919429694375" class="floating-call">
        <i class="fa-solid fa-phone"></i>
    </a>

    <!-- Right Side WhatsApp Button -->
    <a href="https://wa.me/919429694375" target="_blank" rel="noopener noreferrer" class="floating-whatsapp"
        aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- Mobile Fixed Bottom CTA -->
    <div class="ct-mobile-sticky-cta">
        <a href="#" style="background: var(--ct-green-900); color: #fff;" data-bs-toggle="modal"
            data-bs-target="#appointmentModal2">
            <i class="fa-regular fa-calendar-check me-1"></i> Book Appointment
        </a>
        <a href="https://wa.me/919429694375" target="_blank" rel="noopener noreferrer"
            style="background: #dcfce7; color: #14532d;">
            <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
        </a>
    </div>

    <script>
        function toggleList(extraId, btnId) {
            var el = document.getElementById(extraId);
            var btn = document.getElementById(btnId);
            var isOpen = el.style.maxHeight !== '0px' && el.style.maxHeight !== '0';
            if (isOpen) {
                el.style.maxHeight = '0';
                btn.textContent = '+ Read More';
            } else {
                el.style.maxHeight = el.scrollHeight + 'px';
                btn.textContent = '- Read Less';
            }
        }
    </script>

    <script>
        document.querySelectorAll('.open-booking').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();

                let packageName = this.getAttribute('data-package');

                // Set package name
                document.getElementById('packageInput').value = packageName;

                // Open modal
                let modal = new bootstrap.Modal(document.getElementById('appointmentModal'));
                modal.show();
            });
        });
    </script>


    <script src="{{ asset_url('assets/js/frontend-forms.js') }}"></script>
    <!-- Jquery Library File -->
    <script src="{{ asset_url('assets/js/jquery-3.7.1.min.js') }}"></script>
    <!-- Bootstrap js file -->
    <script src="{{ asset_url('assets/js/bootstrap.min.js') }}"></script>
    <!-- Validator js file -->
    <script src="{{ asset_url('assets/js/validator.min.js') }}"></script>
    <!-- SlickNav js file -->
    <script src="{{ asset_url('assets/js/jquery.slicknav.js') }}"></script>
    <!-- Swiper js file -->
    <script src="{{ asset_url('assets/js/swiper-bundle.min.js') }}"></script>
    <!-- Counter js file -->
    <script src="{{ asset_url('assets/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset_url('assets/js/jquery.counterup.min.js') }}"></script>
    <!-- Magnific js file -->
    <script src="{{ asset_url('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- SmoothScroll -->
    <script src="{{ asset_url('assets/js/SmoothScroll.js') }}"></script>
    <!-- Parallax js -->
    <script src="{{ asset_url('assets/js/parallaxie.js') }}"></script>
    <!-- MagicCursor js file -->
    <script src="{{ asset_url('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset_url('assets/js/magiccursor.js') }}"></script>
    <!-- Text Effect js file -->
    <script src="{{ asset_url('assets/js/SplitText.min.js') }}"></script>
    <script src="{{ asset_url('assets/js/ScrollTrigger.min.js') }}"></script>
    <!-- YTPlayer js File -->
    <script src="{{ asset_url('assets/js/jquery.mb.YTPlayer.min.js') }}"></script>
    <!-- Wow js file -->
    <script src="{{ asset_url('assets/js/wow.min.js') }}"></script>
    <!-- Main Custom js file -->
    <script src="{{ asset_url('assets/js/function.js') }}"></script>
    <script>
        (function () {
            // Sticky header shadow
            const header = document.getElementById('ctHeader');
            if (header) {
                window.addEventListener('scroll', function () {
                    header.classList.toggle('is-scrolled', window.scrollY > 20);
                }, { passive: true });
            }

            // Mobile navigation drawer
            const toggleBtn = document.getElementById('ctMobileToggle');
            const drawer = document.getElementById('ctMobileDrawer');
            if (toggleBtn && drawer) {
                toggleBtn.addEventListener('click', function () {
                    const isOpen = drawer.classList.toggle('open');
                    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    toggleBtn.innerHTML = isOpen
                        ? '<i class="fa-solid fa-xmark"></i>'
                        : '<i class="fa-solid fa-bars"></i>';
                });
                drawer.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        drawer.classList.remove('open');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                        toggleBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
                    });
                });
            }

            // Gallery category filter
            const filterBtns = document.querySelectorAll('.ct-filter-btn');
            const galleryItems = document.querySelectorAll('.ct-gallery-item');
            if (filterBtns.length && galleryItems.length) {
                filterBtns.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        filterBtns.forEach(function (b) { b.classList.remove('active'); });
                        btn.classList.add('active');
                        const filter = btn.getAttribute('data-filter');
                        galleryItems.forEach(function (item) {
                            const cat = item.getAttribute('data-category');
                            item.style.display = (filter === 'all' || cat === filter) ? '' : 'none';
                        });
                    });
                });
            }

            // Our Services Swiper (5 on large screen)
            if (document.querySelector('.ct-services-swiper') && typeof Swiper !== 'undefined') {
                new Swiper('.ct-services-swiper', {
                    slidesPerView: 1.35,
                    spaceBetween: 14,
                    loop: true,
                    autoplay: { delay: 4000, disableOnInteraction: false },
                    navigation: {
                        nextEl: '.ct-services-next',
                        prevEl: '.ct-services-prev'
                    },
                    breakpoints: {
                        576: { slidesPerView: 2, spaceBetween: 16 },
                        768: { slidesPerView: 3, spaceBetween: 16 },
                        992: { slidesPerView: 4, spaceBetween: 16 },
                        1200: { slidesPerView: 4, spaceBetween: 18 }
                    }
                });
            }

            // Testimonials Swiper
            if (document.querySelector('.ct-testimonial-swiper') && typeof Swiper !== 'undefined') {
                new Swiper('.ct-testimonial-swiper', {
                    slidesPerView: 1,
                    spaceBetween: 18,
                    loop: true,
                    autoplay: { delay: 5000, disableOnInteraction: false },
                    navigation: {
                        nextEl: '.ct-swiper-next',
                        prevEl: '.ct-swiper-prev'
                    },
                    breakpoints: {
                        768: { slidesPerView: 2 },
                        1200: { slidesPerView: 3 }
                    }
                });
            }

            // Smooth IntersectionObserver Scroll Reveal
            const revealEls = document.querySelectorAll('[data-ct-reveal]');
            if (revealEls.length && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            const delay = entry.target.getAttribute('data-ct-delay') || '0';
                            entry.target.style.transitionDelay = delay + 's';
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                revealEls.forEach(function (el) { observer.observe(el); });
            } else {
                revealEls.forEach(function (el) { el.classList.add('is-visible'); });
            }
        })();
    </script>
    @stack('scripts')
</body>

</html>