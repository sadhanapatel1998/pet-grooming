@extends('frontend.layout.app')

@section('title', 'Our Story of Love & Trusted Pet Care | Cloudytailz')
@section('meta_description', 'Get to know Cloudytailz, where dogs and cats receive loving care, expert grooming, and wellness support. Discover our story and book a visit today!')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/about-us')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Our Story of Love & Trusted Pet Care | Cloudytailz">
    <meta property="og:description"
        content="Get to know Cloudytailz, where dogs and cats receive loving care, expert grooming, and wellness support. Discover our story and book a visit today!">
    <meta property="og:url" content="https://cloudytailz.com/about-us">
@endsection

@section('content')

    {{-- Compact Breadcrumb Hero --}}
    <section class="ct-page-hero"
        style='background-image: url("{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}");'>
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div>
                    <h1 class="ct-page-hero-title">About Us</h1>
                    <nav aria-label="breadcrumb">
                        <div class="ct-breadcrumb-pill">
                            <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                            <span>/</span>
                            <span>About Us</span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- About CloudyTailz Section --}}
    <section class="ct-section about-section" style="background: transparent;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-ct-reveal>
                    <div class="position-relative">
                        <div class="rounded-4 overflow-hidden shadow-lg border"
                            style="border-color: var(--ct-border) !important;">
                            <img src="{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}"
                                alt="About CloudyTailz" class="w-100 about-img">
                        </div>
                        <div class="position-absolute d-none d-sm-flex align-items-center gap-3 bg-white rounded-4 p-3 shadow"
                            style="bottom: -18px; right: 16px; border: 1px solid var(--ct-border);">
                            <img src="{{ asset_url('assets/images/about/about-small.png') }}" alt="Happy Pet"
                                style="width: 54px; height: 54px; object-fit: contain;" class="ct-float-slow">
                            <div>
                                <div class="fw-bold" style="color: var(--ct-green-950); font-size: 15px;">Trusted Pet Care
                                </div>
                                <small class="text-muted">Dogs &amp; Cats at Home</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-ct-reveal data-ct-delay="0.08">
                    <div class="ct-section-divider justify-content-start mb-2">
                        <span class="ct-line"></span>
                        <i class="fa-solid fa-paw"></i>
                        <span class="ct-line"></span>
                    </div>
                    <h2 class="ct-heading mb-3">Caring for Your Pets Like <span class="ct-why-highlight">Family</span></h2>
                    <p class="text-muted mb-3" style="font-size: 16px;">
                        At CloudyTailz, we provide trusted care, grooming, and wellness support for dogs and cats. With a
                        passion for pets and a focus on quality, we ensure every furry friend receives the love, attention,
                        and care they deserve.
                    </p>

                    <p class="text-muted mb-4" style="font-size: 16px;">
                        From professional grooming and gentle handling to hygiene and overall wellness, our goal is to make
                        every pet feel comfortable, happy, and healthy. We believe every pet is family and are committed to
                        creating a safe, friendly experience for pets and their parents.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-4">
                            <div class="ct-stat-pill-card">
                                <h3>05+</h3>
                                <p class="small text-muted mb-0">Years of Trusted Service</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="ct-stat-pill-card">
                                <h3>1k+</h3>
                                <p class="small text-muted mb-0">Happy Pets Treated</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="ct-stat-pill-card">
                                <h3>24/7</h3>
                                <p class="small text-muted mb-0">Dedicated Pet Support</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="#" class="ct-btn-primary ct-pulse-btn" data-bs-toggle="modal"
                            data-bs-target="#appointmentModal2">
                            Book Appointment <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="tel:9429694375" class="ct-btn-outline">
                            <i class="fa-solid fa-phone"></i> +91 9429694375
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why Choose CloudyTailz? Showcase (Matching Index) --}}
    <section class="ct-why-showcase">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4">
                <div class="col-lg-3 col-md-5 text-center" data-ct-reveal>
                    <div class="ct-why-pet-stage">
                        <i class="fa-solid fa-paw position-absolute"
                            style="top: 4px; left: 10%; font-size: 26px; color: var(--ct-green-900); transform: rotate(-18deg);"></i>
                        <img src="{{ asset_url('assets/images/services/why-choose-us-image-prime.png') }}"
                            alt="Happy Dog and Cat" class="ct-float-slow" loading="lazy">
                    </div>
                </div>

                <div class="col-lg-3 col-md-7 text-center text-md-start" data-ct-reveal data-ct-delay="0.08">
                    <h2 class="ct-why-title">
                        Why Choose<br>
                        <span class="ct-why-highlight">CloudyTailz?</span>
                    </h2>
                    <p class="text-muted mb-4" style="font-size: 15px;">
                        Trusted pet care services for your dogs &amp; cats with love, safety &amp; expertise.
                    </p>
                    <a href="{{ route('contact') }}" class="ct-btn-primary">
                        Contact Us <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6" data-ct-reveal data-ct-delay="0.1">
                            <div class="ct-why-grid-card">
                                <div class="ct-why-circle-icon mint"><i class="fa-solid fa-shield-halved"></i></div>
                                <div>
                                    <h3>Dog &amp; Cat Grooming</h3>
                                    <p>Gentle, stress-free grooming right at your doorstep.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6" data-ct-reveal data-ct-delay="0.15">
                            <div class="ct-why-grid-card">
                                <div class="ct-why-circle-icon gold"><i class="fa-solid fa-stethoscope"></i></div>
                                <div>
                                    <h3>Vet Support &amp; Visits</h3>
                                    <p>Home visits and video consultations with experienced vets.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6" data-ct-reveal data-ct-delay="0.2">
                            <div class="ct-why-grid-card">
                                <div class="ct-why-circle-icon mint"><i class="fa-solid fa-syringe"></i></div>
                                <div>
                                    <h3>Pet Vaccination</h3>
                                    <p>Routine checkups and preventive care at home.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6" data-ct-reveal data-ct-delay="0.25">
                            <div class="ct-why-grid-card">
                                <div class="ct-why-circle-icon gold"><i class="fa-solid fa-paw"></i></div>
                                <div>
                                    <h3>1,000+ Happy Pets</h3>
                                    <p>Trusted by pet parents across Delhi NCR &amp; Mumbai.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- What We Do Section --}}
    <section class="ct-section" style="background: transparent;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-ct-reveal>
                    <div class="position-relative">
                        <div class="rounded-4 overflow-hidden shadow-md"
                            style="background: var(--ct-green-50); padding: 14px;">
                            <img src="{{ asset_url('assets/images/section/what-we-image-prime.png') }}" alt="What We Do"
                                class="w-100 rounded-3" loading="lazy">
                        </div>
                        <div class="position-absolute bg-white rounded-4 px-3 py-2 shadow-sm d-inline-flex align-items-center gap-2"
                            style="bottom: 16px; left: 16px; border: 1px solid var(--ct-border);">
                            <i class="fa-solid fa-award text-warning fs-5"></i>
                            <span class="fw-bold small" style="color: var(--ct-green-950);">98% Client Satisfaction
                                Rate</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-ct-reveal data-ct-delay="0.08">
                    <h2 class="ct-heading mb-2">Caring for Your Pets Like <span class="ct-why-highlight">Family</span></h2>
                    <p class="text-muted mb-4">
                        Our expert team offers complete grooming, hygiene care, and essential wellness support with love and
                        professionalism, ensuring your pets receive the best care at every stage of life.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="ct-include-card">
                                <div class="ct-why-circle-icon mint mb-3"
                                    style="width: 48px; height: 48px; font-size: 18px;">
                                    <i class="fa-solid fa-heart-pulse"></i>
                                </div>
                                <h3 class="h6 fw-bold mb-1">Routine Health Checkups</h3>
                                <p class="small text-muted mb-0">Regular checkups to keep your pet healthy and detect issues
                                    early.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="ct-include-card">
                                <div class="ct-why-circle-icon gold mb-3"
                                    style="width: 48px; height: 48px; font-size: 18px;">
                                    <i class="fa-solid fa-vial"></i>
                                </div>
                                <h3 class="h6 fw-bold mb-1">Diagnostic Testing</h3>
                                <p class="small text-muted mb-0">Accurate tests to identify health problems and ensure
                                    proper treatment.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="ct-include-card">
                                <div class="ct-why-circle-icon mint mb-3"
                                    style="width: 48px; height: 48px; font-size: 18px;">
                                    <i class="fa-solid fa-bowl-food"></i>
                                </div>
                                <h3 class="h6 fw-bold mb-1">Weight Management</h3>
                                <p class="small text-muted mb-0">Balanced care to maintain ideal weight and improve fitness.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="ct-sub-card d-flex align-items-center justify-content-between py-3 px-4">
                                <div>
                                    <div class="h3 fw-bold mb-0" style="color: var(--ct-green-900);">5+</div>
                                    <small class="text-muted">Years of Trusted Service</small>
                                </div>
                                <img src="{{ asset_url('assets/images/section/what-we-counter-item-image-1-prime1.png') }}"
                                    alt="Trusted Service" style="height: 62px; object-fit: contain;" loading="lazy">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="ct-sub-card d-flex align-items-center justify-content-between py-3 px-4">
                                <div>
                                    <div class="h3 fw-bold mb-0" style="color: var(--ct-green-900);">24/7</div>
                                    <small class="text-muted">Emergency Care Available</small>
                                </div>
                                <img src="{{ asset_url('assets/images/section/what-we-counter-item-image-2-prime2.png') }}"
                                    alt="Emergency Care" style="height: 62px; object-fit: contain;" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection