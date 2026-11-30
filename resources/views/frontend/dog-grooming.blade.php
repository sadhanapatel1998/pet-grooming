@extends('frontend.layout.app')

@section('title', 'Professional Dog Grooming Services | Cloudytailz')
@section('meta_description', 'Give your dog a fresh, healthy look with Cloudytailz professional grooming, bathing, haircuts, and hygiene care. Call +91 9429694375 to book today!')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/dog-grooming')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Professional Dog Grooming Services | Cloudytailz">
    <meta property="og:description" content="Give your dog a fresh, healthy look with Cloudytailz professional grooming, bathing, haircuts, and hygiene care. Call +91 9429694375 to book today!">
    <meta property="og:url" content="https://cloudytailz.com/dog-grooming">
@endsection

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/services/dog-grooming.png') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Dog Grooming</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Dog Grooming</span>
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
                        <img src="{{ asset_url('assets/images/services/dog-grooming.png') }}" alt="Dog Grooming">
                    </div>

                    <h2 class="ct-heading mb-3">Dog <span class="ct-why-highlight">Grooming</span></h2>
                    <p class="text-muted mb-3">
                        At CloudyTailz, our dog grooming service is designed to keep your pet clean, comfortable, and well-maintained. Dogs need regular grooming to avoid dirt buildup, bad odor, excessive shedding, and skin problems. Our trained groomers handle every dog with patience and care, ensuring a safe and stress-free experience.
                    </p>
                    <p class="text-muted mb-4">
                        We provide complete grooming including bathing, haircut, nail trimming, and hygiene care. Whether your dog needs a simple clean-up or a full grooming session, we customize our service based on breed, coat type, and lifestyle to keep your pet looking fresh and feeling great.
                    </p>

                    <hr class="my-4" style="border-color: var(--ct-border);">

                    <h3 class="h4 fw-bold mb-2" style="color: var(--ct-green-950);">What We Include in Dog <span class="ct-why-highlight">Grooming</span></h3>
                    <p class="text-muted mb-4">
                        Our grooming service focuses on cleanliness, hygiene, and comfort to ensure your dog stays healthy and active.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon mint" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-scissors"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Haircut &amp; Styling</h4>
                                </div>
                                <p class="small text-muted mb-3">Professional trimming and styling based on your dog’s breed and comfort.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Full body haircut</li>
                                    <li><i class="fa-solid fa-check"></i> Face and paw trimming</li>
                                    <li><i class="fa-solid fa-check"></i> De-shedding and coat maintenance</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon gold" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-bath"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Bath &amp; Hygiene Care</h4>
                                </div>
                                <p class="small text-muted mb-3">Complete cleaning to keep your dog fresh, hygienic, and odor-free.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Bathing with medicated or normal shampoo</li>
                                    <li><i class="fa-solid fa-check"></i> Ear cleaning and nail trimming</li>
                                    <li><i class="fa-solid fa-check"></i> Tick and flea cleaning (if required)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="#" class="ct-btn-primary ct-pulse-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                            Book Dog Grooming <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('home') }}#packages" class="ct-btn-outline">View Grooming Packages</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                @include('frontend.side-bar')
            </div>
        </div>
    </div>
</section>

@endsection
