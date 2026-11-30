@extends('frontend.layout.app')

@section('title', 'Expert Pet Nutritionist & Diet Plans | Cloudytailz')
@section('meta_description', 'Keep your dog or cat healthy with personalized diet plans from Cloudytailz. Get expert nutrition guidance for weight management and wellness. Call +91 9429694375!')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/pet-nutritionist')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Expert Pet Nutritionist & Diet Plans | Cloudytailz">
    <meta property="og:description" content="Keep your dog or cat healthy with personalized diet plans from Cloudytailz. Get expert nutrition guidance for weight management and wellness. Call +91 9429694375!">
    <meta property="og:url" content="https://cloudytailz.com/pet-nutritionist">
@endsection

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/services/pet-nutritionist.jpg') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Pet Nutritionist</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Pet Nutritionist</span>
            </div>
        </nav>
    </div>
</section>

<section class="ct-section" style="background: transparent;">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-8" data-ct-reveal>
                <div class="ct-sub-card">
                    <div class="ct-service-featured-img">
                        <img src="{{ asset_url('assets/images/services/pet-nutritionist.jpg') }}" alt="Pet Nutritionist">
                    </div>

                    <h2 class="ct-heading mb-3">Pet <span class="ct-why-highlight">Nutritionist</span></h2>
                    <p class="text-muted mb-3">
                        At CloudyTailz, our pet nutritionist service is focused on improving your pet’s overall health through balanced and customized diet plans. Every pet has different nutritional needs depending on their age, breed, lifestyle, and health condition. Our experts carefully assess your pet’s requirements to create a diet that supports energy, immunity, and long-term wellness.
                    </p>
                    <p class="text-muted mb-4">
                        Whether your pet needs weight management, better digestion, or support for specific health conditions, we provide personalized guidance and meal planning so your pet gets the right nutrients in the right proportions.
                    </p>

                    <hr class="my-4" style="border-color: var(--ct-border);">

                    <h3 class="h4 fw-bold mb-2" style="color: var(--ct-green-950);">What We Include in Pet Nutritionist <span class="ct-why-highlight">Service</span></h3>
                    <p class="text-muted mb-4">
                        Our nutrition plans are designed to promote better health, improve lifestyle, and prevent future health issues.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon mint" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-bowl-food"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Customized Diet Plans</h4>
                                </div>
                                <p class="small text-muted mb-3">Personalized meal plans tailored to your pet’s unique needs and health goals.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Breed and age-based diet planning</li>
                                    <li><i class="fa-solid fa-check"></i> Weight management programs</li>
                                    <li><i class="fa-solid fa-check"></i> Special diet for allergies and sensitivities</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon gold" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-bone"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Health &amp; Nutrition Guidance</h4>
                                </div>
                                <p class="small text-muted mb-3">Expert advice to maintain proper nutrition and improve your pet’s lifestyle.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Balanced nutrition consultation</li>
                                    <li><i class="fa-solid fa-check"></i> Supplement and feeding guidance</li>
                                    <li><i class="fa-solid fa-check"></i> Diet plans for medical conditions</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="ct-btn-primary ct-pulse-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                        Book Nutrition Consultation <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                @include('frontend.side-bar')
            </div>
        </div>
    </div>
</section>

@endsection
