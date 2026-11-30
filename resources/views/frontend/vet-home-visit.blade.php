@extends('frontend.layout.app')

@section('title', 'Vet Home Visit for Dogs & Cats | Cloudytailz')
@section('meta_description', 'Get trusted veterinary care at your doorstep with Cloudytailz. Book a vet home visit for your dog or cat and ensure convenient, compassionate pet care!')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/vet-home-visit')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Vet Home Visit for Dogs & Cats | Cloudytailz">
    <meta property="og:description" content="Get trusted veterinary care at your doorstep with Cloudytailz. Book a vet home visit for your dog or cat and ensure convenient, compassionate pet care!">
    <meta property="og:url" content="https://cloudytailz.com/vet-home-visit">
@endsection

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/services/vet-home-visit.png') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Vet Home Visit</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Vet Home Visit</span>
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
                        <img src="{{ asset_url('assets/images/services/vet-home-visit.png') }}" alt="Vet Home Visit">
                    </div>

                    <h2 class="ct-heading mb-3">Vet Home <span class="ct-why-highlight">Visit</span></h2>
                    <p class="text-muted mb-3">
                        At CloudyTailz, our vet home visit service brings professional veterinary care right to your doorstep. We understand that taking your pet to a clinic can sometimes be stressful or inconvenient. With our at-home service, your pet receives expert medical attention in a familiar and comfortable environment, reducing anxiety and ensuring better care.
                    </p>
                    <p class="text-muted mb-4">
                        Whether it’s a routine check-up, vaccination, or treatment for an illness, our experienced veterinarians provide personalized care at home. This service is ideal for pets who are anxious, elderly, or require special attention, making the entire experience smooth and hassle-free.
                    </p>

                    <hr class="my-4" style="border-color: var(--ct-border);">

                    <h3 class="h4 fw-bold mb-2" style="color: var(--ct-green-950);">What We Include in Vet Home <span class="ct-why-highlight">Visit</span></h3>
                    <p class="text-muted mb-4">
                        Our home visit service focuses on comfort, convenience, and quality medical care to keep your pet healthy and stress-free.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon mint" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-stethoscope"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">At-Home Health Checkup</h4>
                                </div>
                                <p class="small text-muted mb-3">Comprehensive medical examination performed in your pet’s comfort zone.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> General health assessment</li>
                                    <li><i class="fa-solid fa-check"></i> Temperature and physical check</li>
                                    <li><i class="fa-solid fa-check"></i> Early detection of health issues</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon gold" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-syringe"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Treatment &amp; Vaccination</h4>
                                </div>
                                <p class="small text-muted mb-3">Essential treatments and preventive care provided at your home.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Vaccination services</li>
                                    <li><i class="fa-solid fa-check"></i> Basic treatment and medication</li>
                                    <li><i class="fa-solid fa-check"></i> Post-treatment care guidance</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="ct-btn-primary ct-pulse-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                        Book Vet Home Visit <i class="fa-solid fa-arrow-right"></i>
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
