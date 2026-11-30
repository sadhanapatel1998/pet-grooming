@extends('frontend.layout.app')

@section('title', 'Book Pet Grooming & Care Services | Cloudytailz')
@section('meta_description', 'Ready to pamper your pet? Contact Cloudytailz to book professional dog and cat grooming, wellness support, and convenient pet care services today!')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/contact-us')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Book Pet Grooming & Care Services | Cloudytailz">
    <meta property="og:description" content="Ready to pamper your pet? Contact Cloudytailz to book professional dog and cat grooming, wellness support, and convenient pet care services today!">
    <meta property="og:url" content="https://cloudytailz.com/contact-us">
@endsection

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Contact Us</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Contact Us</span>
            </div>
        </nav>
    </div>
</section>

<section class="ct-section" style="background: transparent;">
    <div class="container">
        {{-- 4 Contact Info Cards (Different Shades of Theme Green) --}}
        <div class="row g-3 mb-5">
            <div class="col-lg-3 col-sm-6" data-ct-reveal>
                <div class="ct-area-card shade-1">
                    <div class="ct-area-city"><span class="ct-area-pin"><i class="fa-solid fa-phone"></i></span> Call Us</div>
                    <a href="tel:9429694375" class="fw-bold text-decoration-none" style="color: var(--ct-green-950); font-size: 16px;">+91 9429694375</a>
                    <p class="small text-muted mb-0 mt-1">Instant booking &amp; support</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6" data-ct-reveal data-ct-delay="0.06">
                <div class="ct-area-card shade-2">
                    <div class="ct-area-city"><span class="ct-area-pin"><i class="fa-regular fa-envelope"></i></span> Email Us</div>
                    <a href="mailto:info@cloudytailz.com" class="fw-bold text-decoration-none" style="color: var(--ct-green-950); font-size: 15px;">info@cloudytailz.com</a>
                    <p class="small text-muted mb-0 mt-1">We reply within 24 hours</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6" data-ct-reveal data-ct-delay="0.12">
                <div class="ct-area-card shade-3">
                    <div class="ct-area-city"><span class="ct-area-pin"><i class="fa-solid fa-location-dot"></i></span> Our Location</div>
                    <p class="small mb-0" style="color: rgba(255,255,255,0.9);">55F/F Street no.1, Rajeev Gandhi Nagar, New Delhi, 110094</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6" data-ct-reveal data-ct-delay="0.18">
                <div class="ct-area-card shade-4">
                    <div class="ct-area-city"><span class="ct-area-pin"><i class="fa-regular fa-clock"></i></span> Working Hours</div>
                    <p class="small mb-0" style="color: rgba(255,255,255,0.9);">Mon–Sat: 8:00 AM – 8:00 PM<br>Sunday: Closed</p>
                </div>
            </div>
        </div>

        {{-- Contact Form + Google Map --}}
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6" data-ct-reveal>
                <div class="ct-sub-card h-100">
                    <h2 class="ct-heading mb-2" style="font-size: 1.8rem;">Get in Touch for Quality Pet <span class="ct-why-highlight">Care</span></h2>
                    <p class="text-muted mb-4">Have a question about dog or cat grooming? Send us a message and our team will reach out shortly.</p>

                    <form id="contactForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="fname" class="form-control rounded-3 py-2 px-3" id="fname" placeholder="First name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="lname" class="form-control rounded-3 py-2 px-3" id="lname" placeholder="Last name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control rounded-3 py-2 px-3" id="email" placeholder="E-mail" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="phone" class="form-control rounded-3 py-2 px-3" id="phone" placeholder="Phone" required>
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control rounded-3 py-2 px-3" id="message" rows="4" placeholder="Message..."></textarea>
                            </div>
                            <div class="col-12 d-none" id="contactMsg"></div>
                            <div class="col-12">
                                <button type="submit" class="ct-btn-primary ct-pulse-btn" id="contactSubmitBtn">
                                    <span>Submit Message</span> <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-6" data-ct-reveal data-ct-delay="0.1">
                <div class="ct-sub-card p-2 h-100 overflow-hidden">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3499.1040667868465!2d77.2673081!3d28.716435799999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd470bde8a67%3A0xbde24510785f39d9!2sCloudytailz%20Pet%20Care!5e0!3m2!1sen!2sin!4v1793681986613!5m2!1sen!2sin"
                        width="100%" height="100%" style="border:0; min-height: 400px; border-radius: 16px;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
