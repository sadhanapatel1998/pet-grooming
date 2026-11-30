@extends('frontend.layout.app')

@section('title', 'Pet Grooming & Care Services at Home | CloudyTailz')
@section('meta_description', "Skip salon visits! Cloudytailz brings dog and cat grooming to your home with bathing,
haircuts, and hygiene care. Book your pet's session today!")
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services
India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/')
@section('seo_tags')
<meta property="og:type" content="website">
<meta property="og:site_name" content="CloudyTailz">
<meta property="og:title" content="Pet Grooming & Care Services at Home | CloudyTailz">
<meta property="og:description"
    content="Skip salon visits! Cloudytailz brings dog and cat grooming to your home with bathing, haircuts, and hygiene care. Book your pet's session today!">
<meta property="og:url" content="https://cloudytailz.com/">
@endsection

@section('content')

{{-- Section 03: Hero Banner --}}
<section class="ct-hero p-0">
    <img src="public/assets/images/hero/banner-1.jpg" alt="Banner 1" class="img-fluid destop-banner">
    <img src="public/assets/images/hero/mobile-banner.jpg" alt="Mobile Banner" class="img-fluid mobile-banner">
    <!-- <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <span class="ct-eyebrow" data-ct-reveal>
                            <i class="fa-solid fa-house-chimney"></i> Doorstep Dog &amp; Cat Grooming
                        </span>
                        <h1 class="ct-hero-title" data-ct-reveal data-ct-delay="0.08">
                            Professional Pet Grooming at Your Doorstep
                        </h1>
                        <p class="ct-hero-desc" data-ct-reveal data-ct-delay="0.14">
                            Gentle, convenient grooming services for dogs and cats, delivered with care by experienced pet groomers.
                        </p>

                        <ul class="ct-hero-checks" data-ct-reveal data-ct-delay="0.2">
                            <li><i class="fa-solid fa-circle-check"></i> Experienced Groomers</li>
                            <li><i class="fa-solid fa-circle-check"></i> Gentle &amp; Stress-Free Handling</li>
                            <li><i class="fa-solid fa-circle-check"></i> Hygienic Home Setup</li>
                        </ul>

                        <div class="ct-hero-ctas" data-ct-reveal data-ct-delay="0.26">
                            <a href="#" class="ct-btn-primary ct-pulse-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                                Book Grooming Now <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="#packages" class="ct-btn-outline">
                                View Packages
                            </a>
                        </div>

                        <div class="ct-hero-trust-row" data-ct-reveal data-ct-delay="0.32">
                            <img src="{{ asset_url('assets/images/about/about-small.png') }}" alt="Happy pet" style="width:42px;height:42px;object-fit:contain;">
                            <div>
                                <div class="ct-hero-stars" aria-label="4.9 out of 5 stars">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <small class="text-muted fw-semibold">4.9/5 Rating • 1,000+ Happy Pets</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="ct-hero-media" data-ct-reveal data-ct-delay="0.18">
                            <div class="ct-hero-badge-top ct-float-slow d-none d-sm-flex">
                                <img src="{{ asset_url('assets/images/section/what-we-counter-item-image-1-prime1.png') }}" alt="Groomed dog">
                                <div>
                                    <div class="fw-bold" style="font-size: 13px; color: var(--ct-green-950);">Doorstep Service</div>
                                    <div class="text-muted" style="font-size: 11.5px;">Dogs &amp; Cats</div>
                                </div>
                            </div>

                            <div class="ct-hero-card">
                                <img src="{{ asset_url('assets/images/hero/hero-image1.png') }}" alt="Happy dog and cat groomed by CloudyTailz" class="ct-float-slow">
                            </div>

                            <div class="ct-hero-badge ct-float">
                                <div class="ct-hero-badge-icon">
                                    <i class="fa-solid fa-shield-heart"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="font-size: 14px; color: var(--ct-ink);">98% Client Satisfaction</div>
                                    <div class="text-muted" style="font-size: 12.5px;">Gentle • Hygienic • At-Home</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
</section>

{{-- Wave Transition --}}
<!-- <div class="ct-wave-divider" style="background: transparent;">
            <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
                <path fill="rgba(255,255,255,0.65)" d="M0,22 C360,52 1080,-8 1440,22 L1440,44 L0,44 Z"></path>
            </svg>
        </div> -->

{{-- Section 04: Our Services (Swiper Slider, 5 on Large Screen) --}}
<section class="ct-section" style="background: linear-gradient(180deg, rgb(255 255 255) 0%, rgb(250 247 240) 100%);"
    id="services">
    <div class="container">
        <div class="text-center mb-4" data-ct-reveal>
            <div class="ct-section-divider">
                <span class="ct-line"></span>
                <i class="fa-solid fa-paw"></i>
                <span class="ct-line"></span>
            </div>
            <h2 class="ct-heading">Our <span class="ct-why-highlight">Services</span></h2>
            <p class="ct-subheading">Complete Grooming Care for Dogs &amp; Cats</p>
        </div>

        <div class="ct-swiper-nav-wrap">
            <button type="button" class="ct-swiper-arrow ct-services-prev" style="left: 0;"
                aria-label="Previous service">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="ct-swiper-arrow ct-services-next" style="right: 0;" aria-label="Next service">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <div class="swiper ct-services-swiper py-2">
                <div class="swiper-wrapper">
                    <div class="swiper-slide h-auto">
                        <a href="{{ route('dog-grooming') }}" class="ct-srv-mini-card">
                            <div class="ct-srv-mini-img">
                                <img src="{{ asset_url('assets/images/services/dog-grooming.jpg') }}"
                                    alt="Bath and Blow-Dry" loading="lazy">
                            </div>
                            <h3>Bath &amp; Blow-Dry</h3>
                            <p>Gentle bathing, drying &amp; coat brushing</p>
                        </a>
                    </div>

                    <div class="swiper-slide h-auto">
                        <a href="{{ route('dog-grooming') }}" class="ct-srv-mini-card alt">
                            <div class="ct-srv-mini-img">
                                <img src="{{ asset_url('assets/images/services/dog-grooming.png') }}"
                                    alt="Haircut and Styling" loading="lazy">
                            </div>
                            <h3>Haircut &amp; Styling</h3>
                            <p>Breed-appropriate trimming &amp; styling</p>
                        </a>
                    </div>

                    <div class="swiper-slide h-auto">
                        <a href="#" class="ct-srv-mini-card" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                            <div class="ct-srv-mini-img">
                                <img src="{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}"
                                    alt="Nail Trimming" loading="lazy">
                            </div>
                            <h3>Nail Trimming</h3>
                            <p>Safe &amp; comfortable nail maintenance</p>
                        </a>
                    </div>

                    <div class="swiper-slide h-auto">
                        <a href="#" class="ct-srv-mini-card alt" data-bs-toggle="modal"
                            data-bs-target="#appointmentModal2">
                            <div class="ct-srv-mini-img">
                                <img src="{{ asset_url('assets/images/section/what-we-image-prime.png') }}"
                                    alt="Ear Cleaning" loading="lazy">
                            </div>
                            <h3>Ear Cleaning</h3>
                            <p>Gentle external ear &amp; eye hygiene</p>
                        </a>
                    </div>

                    <div class="swiper-slide h-auto">
                        <a href="{{ route('dog-grooming') }}" class="ct-srv-mini-card">
                            <div class="ct-srv-mini-img">
                                <img src="{{ asset_url('assets/images/services/cat-grooming.jpg') }}" alt="De-shedding"
                                    loading="lazy">
                            </div>
                            <h3>De-shedding</h3>
                            <p>Removal of loose hair &amp; tangles</p>
                        </a>
                    </div>

                    <div class="swiper-slide h-auto">
                        <a href="{{ route('cat-grooming') }}" class="ct-srv-mini-card alt">
                            <div class="ct-srv-mini-img">
                                <img src="{{ asset_url('assets/images/services/cat-grooming.png') }}" alt="Cat Grooming"
                                    loading="lazy">
                            </div>
                            <h3>Cat Grooming</h3>
                            <p>Calm, cat-friendly grooming care</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 05: Our Grooming Packages (3-Card Layout + Peeking Pet PNGs + Real Prices) --}}
<section class="ct-section" style="background: linear-gradient(180deg, rgb(24 85 73) 0%, rgb(37 67 45) 100%);"
    id="packages">
    <div class="container">
        <div class="text-center mb-5" data-ct-reveal>
            <div class="ct-section-divider">
                <span class="ct-line"></span>
                <i class="fa-solid fa-paw text-white"></i>
                <span class="ct-line"></span>
            </div>
            <h2 class="ct-heading text-white">Our Grooming <span class="ct-why-highlight">Packages</span></h2>
            <p class="ct-subheading text-white">Choose the Perfect Care Plan for Your Pet</p>
        </div>

        <div class="row g-4 align-items-stretch">
            {{-- Package 1 --}}
            <div class="col-lg-4" data-ct-reveal>
                <div class="ct-pkg-ref-card">
                    <div>
                        <h3 class="ct-pkg-title">Hair Styling Package</h3>
                        <p class="ct-pkg-sub">Neat Trim &amp; Styling</p>
                    </div>
                    <div class="ct-pkg-body-split">
                        <ul class="ct-pkg-list">
                            <li><i class="fa-solid fa-check"></i> Full Body Haircut &amp; Zero Cut</li>
                            <li><i class="fa-solid fa-check"></i> Combing &amp; Brushing</li>
                            <li><i class="fa-solid fa-check"></i> Nail Cutting</li>
                            <li><i class="fa-solid fa-check"></i> Eye &amp; Ear Cleaning</li>
                            <li><i class="fa-solid fa-check"></i> Sanitary Cutting</li>
                        </ul>
                        <img src="{{ asset_url('assets/images/section/what-we-counter-item-image-1-prime1.png') }}"
                            alt="Dog Hair Styling" class="ct-pkg-pet-img" loading="lazy">
                    </div>
                    <div class="ct-pkg-footer">
                        <div>
                            <span class="ct-pkg-old">₹1,700 (12% OFF)</span>
                            <div class="ct-pkg-price">₹1,500 <small>/-</small></div>
                        </div>
                        <a href="#" class="ct-btn-outline open-booking" data-package="HAIR STYLING PACKAGE">Book Now</a>
                    </div>
                </div>
            </div>

            {{-- Package 2 (Most Popular) --}}
            <div class="col-lg-4" data-ct-reveal data-ct-delay="0.1">
                <div class="ct-pkg-ref-card popular">
                    <span class="ct-pkg-popular-pill">Most Popular</span>
                    <div>
                        <h3 class="ct-pkg-title">Shower &amp; Hygiene</h3>
                        <p class="ct-pkg-sub">Fresh Bath &amp; Complete Hygiene</p>
                    </div>
                    <div class="ct-pkg-body-split">
                        <ul class="ct-pkg-list">
                            <li><i class="fa-solid fa-check"></i> Shampoo &amp; Conditioner Bath</li>
                            <li><i class="fa-solid fa-check"></i> Blow Dry &amp; Brushing</li>
                            <li><i class="fa-solid fa-check"></i> Nail, Eye &amp; Ear Cleaning</li>
                            <li><i class="fa-solid fa-check"></i> Paw Massage &amp; Sanitary Cut</li>
                            <li><i class="fa-solid fa-check"></i> Mouth Spray &amp; Teeth Clean</li>
                        </ul>
                        <img src="{{ asset_url('assets/images/about/about-small.png') }}" alt="Shower and Hygiene"
                            class="ct-pkg-pet-img" loading="lazy">
                    </div>
                    <div class="ct-pkg-footer">
                        <div>
                            <span class="ct-pkg-old">₹1,700 (12% OFF)</span>
                            <div class="ct-pkg-price">₹1,500 <small>/-</small></div>
                        </div>
                        <a href="#" class="ct-btn-primary open-booking" data-package="SHOWER & HYGIENE PACKAGE">Book
                            Now</a>
                    </div>
                </div>
            </div>

            {{-- Package 3 --}}
            <div class="col-lg-4" data-ct-reveal data-ct-delay="0.2">
                <div class="ct-pkg-ref-card">
                    <div>
                        <h3 class="ct-pkg-title">Grooming Tip To Toe</h3>
                        <p class="ct-pkg-sub">Complete Head-to-Tail Care</p>
                    </div>
                    <div class="ct-pkg-body-split">
                        <ul class="ct-pkg-list">
                            <li><i class="fa-solid fa-check"></i> Full Haircut + Bath &amp; Blow Dry</li>
                            <li><i class="fa-solid fa-check"></i> Combing &amp; Nail Cutting</li>
                            <li><i class="fa-solid fa-check"></i> Eye &amp; Ear Cleaning</li>
                            <li><i class="fa-solid fa-check"></i> Paw Massage &amp; Sanitary Cut</li>
                            <li><i class="fa-solid fa-check"></i> Mouth Spray &amp; Teeth Clean</li>
                        </ul>
                        <img src="{{ asset_url('assets/images/section/what-we-counter-item-image-2-prime2.png') }}"
                            alt="Full Grooming" class="ct-pkg-pet-img" loading="lazy">
                    </div>
                    <div class="ct-pkg-footer">
                        <div>
                            <span class="ct-pkg-old">₹2,200 (9% OFF)</span>
                            <div class="ct-pkg-price">₹2,000 <small>/-</small></div>
                        </div>
                        <a href="#" class="ct-btn-outline open-booking" data-package="FULL GROOMING PACKAGE">Book
                            Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 07: Why Choose CloudyTailz? (Exact Reference Layout) --}}
<section class="ct-why-showcase" id="why-us">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-4">
            {{-- Left: Dog & Cat on Green/Gold Platform --}}
            <div class="col-lg-3 col-md-5 text-center" data-ct-reveal>
                <div class="ct-why-pet-stage">
                    <!-- <i class="fa-solid fa-paw position-absolute" style="top: 4px; left: 10%; font-size: 26px; color: var(--ct-green-900); transform: rotate(-18deg);"></i> -->
                    <img src="{{ asset_url('assets/images/hero/dog.png') }}" alt="Happy Dog and Cat"
                        class="ct-float-slow" loading="lazy">
                </div>
            </div>

            {{-- Middle: Title + Highlighted Brand + CTA --}}
            <div class="col-lg-3 col-md-7 text-center text-md-start" data-ct-reveal data-ct-delay="0.08">
                <h2 class="ct-why-title">
                    Why Choose<br>
                    <span class="ct-why-highlight">CloudyTailz?</span>
                </h2>
                <p class="text-muted mb-4" style="font-size: 15px;">
                    Because your pet deserves gentle, expert, and hygienic care!
                </p>
                <a href="{{ route('about') }}" class="ct-btn-primary">
                    Learn More <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            {{-- Right: 2x2 Feature Cards --}}
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-sm-6" data-ct-reveal data-ct-delay="0.1">
                        <div class="ct-why-grid-card">
                            <div class="ct-why-circle-icon mint">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <h3>Experienced Groomers</h3>
                                <p>Skilled professionals with love for pets.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6" data-ct-reveal data-ct-delay="0.15">
                        <div class="ct-why-grid-card">
                            <div class="ct-why-circle-icon mint">
                                <i class="fa-solid fa-heart"></i>
                            </div>
                            <div>
                                <h3>Pet-Safe Products</h3>
                                <p>Only the best &amp; safest products for pets.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6" data-ct-reveal data-ct-delay="0.2">
                        <div class="ct-why-grid-card">
                            <div class="ct-why-circle-icon mint">
                                <i class="fa-solid fa-house-chimney"></i>
                            </div>
                            <div>
                                <h3>Doorstep Service</h3>
                                <p>Convenient grooming right at your home.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6" data-ct-reveal data-ct-delay="0.25">
                        <div class="ct-why-grid-card">
                            <div class="ct-why-circle-icon mint">
                                <i class="fa-solid fa-paw"></i>
                            </div>
                            <div>
                                <h3>1,000+ Happy Pets</h3>
                                <p>Trusted by loving pet parents.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 06: How It Works (Exact Reference Dark Emerald + Gold Cards) --}}
<section class="ct-how-dark" id="how-it-works">
    <div class="container">
        <div class="text-center mb-5" data-ct-reveal>
            <div class="ct-section-divider">
                <span class="ct-line"></span>
                <i class="fa-solid fa-paw"></i>
                <span class="ct-line"></span>
            </div>
            <h2 class="ct-heading">Grooming Made <span class="ct-why-highlight">Easy</span></h2>
            <p class="ct-subheading">Simple 4-step doorstep grooming experience</p>
        </div>

        <div class="row g-4 pt-2">
            <div class="col-lg-3 col-sm-6 ct-step-col" data-ct-reveal>
                <div class="ct-step-card">
                    <span class="ct-step-num">01</span>
                    <div class="ct-step-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <h3>Choose Your Service</h3>
                    <p>Pick from our range of grooming services tailored for your pet.</p>
                </div>
                <span class="ct-step-arrow"><i class="fa-solid fa-chevron-right"></i></span>
            </div>

            <div class="col-lg-3 col-sm-6 ct-step-col" data-ct-reveal data-ct-delay="0.08">
                <div class="ct-step-card">
                    <span class="ct-step-num">02</span>
                    <div class="ct-step-icon"><i class="fa-regular fa-calendar-check"></i></div>
                    <h3>Select Your Pet &amp; Slot</h3>
                    <p>Add your pet’s details and choose a convenient date &amp; time.</p>
                </div>
                <span class="ct-step-arrow"><i class="fa-solid fa-chevron-right"></i></span>
            </div>

            <div class="col-lg-3 col-sm-6 ct-step-col" data-ct-reveal data-ct-delay="0.16">
                <div class="ct-step-card">
                    <span class="ct-step-num">03</span>
                    <div class="ct-step-icon"><i class="fa-solid fa-scissors"></i></div>
                    <h3>Grooming Session</h3>
                    <p>Our experts groom your pet with care, comfort and hygiene.</p>
                </div>
                <span class="ct-step-arrow"><i class="fa-solid fa-chevron-right"></i></span>
            </div>

            <div class="col-lg-3 col-sm-6 ct-step-col" data-ct-reveal data-ct-delay="0.24">
                <div class="ct-step-card">
                    <span class="ct-step-num">04</span>
                    <div class="ct-step-icon"><i class="fa-solid fa-heart"></i></div>
                    <h3>Happy &amp; Fresh Pet</h3>
                    <p>Enjoy a clean, healthy and happier pet right at home!</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 09: Happy Pet Parents (Testimonials) --}}
<section class="ct-section relative" style="background-color: #fff;" id="testimonials">
<div class="cat-img-box">
    <img src="{{ asset_url('assets/images/hero/cat.png') }}" alt="">
</div>

    <div class="container">
        <div class="text-center mb-4" data-ct-reveal>
            <div class="ct-section-divider">
                <span class="ct-line"></span>
                <i class="fa-solid fa-paw"></i>
                <span class="ct-line"></span>
            </div>
            <h2 class="ct-heading">Happy Pet <span class="ct-why-highlight">Parents</span></h2>
            <p class="ct-subheading">Real Stories. Happy Pets. • 4.9/5 Rating</p>
        </div>

        <div class="ct-swiper-nav-wrap">
            <button type="button" class="ct-swiper-arrow ct-swiper-prev" aria-label="Previous review">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="ct-swiper-arrow ct-swiper-next" aria-label="Next review">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <div class="swiper ct-testimonial-swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide h-auto">
                        <div class="ct-testi-ref-card">
                            <div>
                                <p class="ct-testi-quote">“The CloudyTailz groomer was incredibly gentle with Snowy and
                                    never rushed the process. Watching her remain calm gave me complete peace of mind.”
                                </p>
                                <div class="d-flex align-items-center justify-content-start gap-3">
                                    <img src="{{ asset_url('assets/images/services/cat-grooming.png') }}"
                                        alt="Snowy Persian Cat mr-3" class="ct-testi-avatar" loading="lazy">
                                    <div>
                                        <div class="ct-testi-author">– Priya Suri (Snowy, Mumbai)</div>
                                        <div class="ct-testi-stars"><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide h-auto">
                        <div class="ct-testi-ref-card">
                            <div>
                                <p class="ct-testi-quote">“The CloudyTailz groomer was warm, patient, and caring with
                                    Coco from the moment he arrived. Hygienic, professional, and genuinely
                                    affectionate.”</p>
                                <div class="d-flex align-items-center justify-content-start gap-3">
                                    <img src="{{ asset_url('assets/images/services/dog-grooming.png') }}"
                                        alt="Coco Toy Poodle" class="ct-testi-avatar" loading="lazy">
                                    <div>
                                        <div class="ct-testi-author">– Naina Desai (Coco, Mumbai)</div>
                                        <div class="ct-testi-stars"><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide h-auto">
                        <div class="ct-testi-ref-card">
                            <div>
                                <p class="ct-testi-quote">“Buddy is usually restless, but the CloudyTailz groomer
                                    handled him so calmly that he settled down within minutes. Exceptional care and
                                    cleanliness.”</p>
                                <div class="d-flex align-items-center justify-content-start gap-3">
                                    <img src="{{ asset_url('assets/images/services/dog-grooming.jpg') }}"
                                        alt="Buddy Beagle" class="ct-testi-avatar" loading="lazy">
                                    <div>
                                        <div class="ct-testi-author">– Rohan Malhotra (Buddy, Gurugram)</div>
                                        <div class="ct-testi-stars"><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide h-auto">
                        <div class="ct-testi-ref-card">
                            <div>
                                <p class="ct-testi-quote">“None matched the professionalism of CloudyTailz. The groomer
                                    treated Simba like family right at our doorstep in Jaypee Wish Town.”</p>
                                <div class="d-flex align-items-center justify-content-start gap-3">
                                    <img src="{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}"
                                        alt="Simba" class="ct-testi-avatar" loading="lazy">
                                    <div>
                                        <div class="ct-testi-author">– Neha Verma (Simba, Noida)</div>
                                        <div class="ct-testi-stars"><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide h-auto">
                        <div class="ct-testi-ref-card">
                            <div>
                                <p class="ct-testi-quote">“The convenience of doorstep grooming combined with the care
                                    shown towards Coco was outstanding. She looked adorable afterward!”</p>
                                <div class="d-flex align-items-center justify-content-start gap-3">
                                    <img src="{{ asset_url('assets/images/services/vet-home-visit.png') }}"
                                        alt="Coco Shih Tzu" class="ct-testi-avatar" loading="lazy">
                                    <div>
                                        <div class="ct-testi-author">– Rahul Gupta (Coco, Noida)</div>
                                        <div class="ct-testi-stars"><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 08: Gallery --}}
<section class="ct-section ct-gallery-section" id="gallery">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center align-items-lg-end mb-4 gap-3" data-ct-reveal>
            <div class="text-center text-lg-start">
                <div class="ct-section-divider justify-content-center justify-content-lg-start">
                    <span class="ct-line"></span>
                    <i class="fa-solid fa-paw"></i>
                    <span class="ct-line"></span>
                </div>
                <h2 class="ct-heading">Fresh Looks, Happy <span class="ct-why-highlight">Tails</span></h2>
                <p class="ct-subheading">Grooming transformations &amp; happy moments for dogs and cats</p>
            </div>

            <div class="text-center text-lg-end">
                <div class="ct-filter-tabs mb-0">
                    <button type="button" class="ct-filter-btn active" data-filter="all">All Pets</button>
                    <button type="button" class="ct-filter-btn" data-filter="dog">Dogs</button>
                    <button type="button" class="ct-filter-btn" data-filter="cat">Cats</button>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="dog" data-ct-reveal>
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <img src="{{ asset_url('assets/images/services/dog-grooming.png') }}" alt="Dog Full Grooming" loading="lazy">
                        <span class="ct-gallery-badge">Dog</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Full Dog Grooming</strong>
                        <span><i class="fa-solid fa-sparkles text-warning me-1"></i>Doorstep</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="cat" data-ct-reveal data-ct-delay="0.06">
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <img src="{{ asset_url('assets/images/services/cat-grooming.png') }}" alt="Cat Grooming" loading="lazy">
                        <span class="ct-gallery-badge cat">Cat</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Gentle Cat Grooming</strong>
                        <span><i class="fa-solid fa-heart text-success me-1"></i>Stress-Free</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="dog" data-ct-reveal data-ct-delay="0.12">
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <img src="{{ asset_url('assets/images/services/dog-grooming.jpg') }}" alt="Dog Bath and Blow-Dry" loading="lazy">
                        <span class="ct-gallery-badge">Dog</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Bath &amp; Blow-Dry</strong>
                        <span><i class="fa-solid fa-droplet text-success me-1"></i>Hygiene</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="cat" data-ct-reveal>
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <img src="{{ asset_url('assets/images/services/cat-grooming.jpg') }}" alt="Cat Brushing" loading="lazy">
                        <span class="ct-gallery-badge cat">Cat</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>De-shedding &amp; Coat Care</strong>
                        <span><i class="fa-solid fa-brush text-success me-1"></i>Coat Care</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="dog" data-ct-reveal data-ct-delay="0.06">
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <img src="{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}" alt="Nail & Hygiene Care" loading="lazy">
                        <span class="ct-gallery-badge">Dog</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Nail &amp; Hygiene Care</strong>
                        <span><i class="fa-solid fa-paw text-success me-1"></i>Paw Care</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="dog" data-ct-reveal data-ct-delay="0.12">
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <img src="{{ asset_url('assets/images/services/vet-home-visit.png') }}" alt="Doorstep Care" loading="lazy">
                        <span class="ct-gallery-badge">Home Visit</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Doorstep Care Visit</strong>
                        <span><i class="fa-solid fa-house text-success me-1"></i>At Home</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4 pt-2">
            <a href="{{ route('gallery') }}" class="ct-btn-outline">
                View Full Gallery <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- Section 10: Blog Section (Reusing $latestBlogs) --}}
<section class="ct-section" style="background-color: #fff" id="blogs">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div>
                <h2 class="ct-heading mb-1">Tips for Happy &amp; Healthy <span class="ct-why-highlight">Pets</span></h2>
                <p class="ct-subheading">Recent grooming, coat care, and pet wellness guides</p>
            </div>
            <a href="{{ route('blog') }}" class="ct-btn-outline">View All Blogs <i
                    class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            @forelse($latestBlogs as $blog)
            <div class="col-xl-4 col-md-6" data-ct-reveal>
                <article class="ct-srv-mini-card text-start p-3">
                    <div class="ct-srv-mini-img" style="height: 185px;">
                        <a href="{{ route('blog.detail', $blog->slug) }}">
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" loading="lazy">
                        </a>
                    </div>
                    <small
                        class="text-muted mb-1">{{ $blog->created_at ? $blog->created_at->format('M d, Y') : '' }}</small>
                    <h3 style="font-size: 1.08rem;">
                        <a href="{{ route('blog.detail', $blog->slug) }}" class="text-decoration-none"
                            style="color: inherit;">{{ $blog->title }}</a>
                    </h3>
                    @if($blog->short_description)
                    <p class="mb-3">{{ \Illuminate\Support\Str::limit($blog->short_description, 105) }}</p>
                    @endif
                    <a href="{{ route('blog.detail', $blog->slug) }}" class="fw-bold text-decoration-none mt-auto"
                        style="color: var(--ct-green-800); font-size: 13.5px;">
                        Read More <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </article>
            </div>
            @empty
            <div class="col-12">
                <div class="p-4 rounded-4 text-center"
                    style="background: var(--ct-cream); border: 1px dashed var(--ct-border);">
                    <p class="mb-0 text-muted">New pet grooming &amp; wellness articles coming soon.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Section 11: Service Areas & Section 12: FAQs --}}
<section class="ct-section" style="background: var(--ct-cream);" id="service-areas">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5" data-ct-reveal>
                <h2 class="ct-heading mb-2">Service <span class="ct-why-highlight">Areas</span></h2>
                <p class="ct-subheading mb-4">Home grooming available across selected locations in Delhi NCR &amp;
                    Mumbai.</p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="ct-area-card shade-1">
                            <div class="ct-area-city"><span class="ct-area-pin"><i class="fa-solid fa-location-dot"></i></span> New Delhi</div>
                            <div class="ct-area-tags">
                                <span class="ct-area-tag">Rajeev Gandhi Nagar</span>
                                <span class="ct-area-tag">110094</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ct-area-card shade-2">
                            <div class="ct-area-city"><span class="ct-area-pin"><i class="fa-solid fa-location-dot"></i></span> Noida</div>
                            <div class="ct-area-tags">
                                <span class="ct-area-tag">Sector 121</span>
                                <span class="ct-area-tag">Jaypee Wish Town</span>
                                <span class="ct-area-tag">ATS Knightsbridge</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ct-area-card shade-3">
                            <div class="ct-area-city"><span class="ct-area-pin"><i class="fa-solid fa-location-dot"></i></span> Gurugram</div>
                            <div class="ct-area-tags">
                                <span class="ct-area-tag">The Magnolias</span>
                                <span class="ct-area-tag">Selected Societies</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ct-area-card shade-4">
                            <div class="ct-area-city"><span class="ct-area-pin"><i class="fa-solid fa-location-dot"></i></span> Mumbai</div>
                            <div class="ct-area-tags">
                                <span class="ct-area-tag">Powai</span>
                                <span class="ct-area-tag">Lodha Park</span>
                                <span class="ct-area-tag">Raheja Imperia</span>
                                <span class="ct-area-tag">Santacruz West</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" id="faqs" data-ct-reveal data-ct-delay="0.1">
                <h2 class="ct-heading mb-2">Frequently Asked <span class="ct-why-highlight">Questions</span></h2>
                <p class="ct-subheading mb-4">Quick answers about grooming duration, home visits, and booking.</p>

                <div class="accordion ct-faq" id="ctFaqAccordion">
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqH1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqC1" aria-expanded="true" aria-controls="faqC1">
                                How long does a grooming session take?
                            </button>
                        </h3>
                        <div id="faqC1" class="accordion-collapse collapse show" aria-labelledby="faqH1"
                            data-bs-parent="#ctFaqAccordion">
                            <div class="accordion-body">Most dog and cat grooming sessions take 60–120 minutes depending
                                on breed, coat length, and selected package.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqH2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqC2" aria-expanded="false" aria-controls="faqC2">
                                How do I book an appointment?
                            </button>
                        </h3>
                        <div id="faqC2" class="accordion-collapse collapse" aria-labelledby="faqH2"
                            data-bs-parent="#ctFaqAccordion">
                            <div class="accordion-body">Click “Book Appointment” or “Book Now” on any package, or
                                call/WhatsApp us at +91 9429694375.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqH3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqC3" aria-expanded="false" aria-controls="faqC3">
                                Do you offer cat grooming at home?
                            </button>
                        </h3>
                        <div id="faqC3" class="accordion-collapse collapse" aria-labelledby="faqH3"
                            data-bs-parent="#ctFaqAccordion">
                            <div class="accordion-body">Yes! Our trained groomers provide gentle, stress-free cat
                                grooming at home, subject to your cat’s temperament and comfort.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqH4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqC4" aria-expanded="false" aria-controls="faqC4">
                                What is your cancellation or rescheduling policy?
                            </button>
                        </h3>
                        <div id="faqC4" class="accordion-collapse collapse" aria-labelledby="faqH4"
                            data-bs-parent="#ctFaqAccordion">
                            <div class="accordion-body">You can cancel or reschedule anytime without hidden fees by
                                calling or WhatsApping +91 9429694375 in advance.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqH5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqC5" aria-expanded="false" aria-controls="faqC5">
                                How should I prepare my pet before the groomer arrives?
                            </button>
                        </h3>
                        <div id="faqC5" class="accordion-collapse collapse" aria-labelledby="faqH5"
                            data-bs-parent="#ctFaqAccordion">
                            <div class="accordion-body">A quick potty walk before the session helps dogs stay comfortable.
                                Please keep a quiet, well-lit spot with access to water and a power outlet ready, and let us
                                know if your pet has any skin sensitivities.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection