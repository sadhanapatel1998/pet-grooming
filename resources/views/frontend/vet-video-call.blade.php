@extends('frontend.layout.app')

@section('title', 'Meet Our Pet Experts on Video Call | Cloudytailz')
@section('meta_description', 'Meet pet care experts on video call with Cloudytailz. Get convenient online guidance for your dog or cat from home. Book your consultation today!')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/vet-video-call')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Meet Our Pet Experts on Video Call | Cloudytailz">
    <meta property="og:description" content="Meet pet care experts on video call with Cloudytailz. Get convenient online guidance for your dog or cat from home. Book your consultation today!">
    <meta property="og:url" content="https://cloudytailz.com/vet-video-call">
@endsection

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/services/vet-video-call.png') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Vet Video Call</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Vet Video Call</span>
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
                        <img src="{{ asset_url('assets/images/services/vet-video-call.png') }}" alt="Vet Video Call">
                    </div>

                    <h2 class="ct-heading mb-3">Vet Video <span class="ct-why-highlight">Call</span></h2>
                    <p class="text-muted mb-3">
                        At CloudyTailz, our vet video call service allows you to connect with experienced veterinarians from the comfort of your home. We understand that pets may need immediate attention, and visiting a clinic is not always convenient. Through secure video consultations, you can get expert advice, quick diagnosis, and proper guidance without any hassle.
                    </p>
                    <p class="text-muted mb-4">
                        Whether your pet is showing unusual symptoms, needs follow-up care, or you simply want professional advice, our online vet consultations save time and reduce stress for both you and your pet.
                    </p>

                    <hr class="my-4" style="border-color: var(--ct-border);">

                    <h3 class="h4 fw-bold mb-2" style="color: var(--ct-green-950);">What We Include in Vet Video <span class="ct-why-highlight">Consultation</span></h3>
                    <p class="text-muted mb-4">
                        Our online consultation service focuses on quick support, expert guidance, and convenient care for your pet anytime, anywhere.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon mint" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-video"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Online Health Consultation</h4>
                                </div>
                                <p class="small text-muted mb-3">Get professional veterinary advice through live video calls.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Symptom evaluation and guidance</li>
                                    <li><i class="fa-solid fa-check"></i> General health check discussion</li>
                                    <li><i class="fa-solid fa-check"></i> Diet and lifestyle recommendations</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon gold" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-notes-medical"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Follow-up &amp; Advice</h4>
                                </div>
                                <p class="small text-muted mb-3">Quick support for ongoing treatments and urgent concerns.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Follow-up consultations</li>
                                    <li><i class="fa-solid fa-check"></i> Basic emergency guidance</li>
                                    <li><i class="fa-solid fa-check"></i> Medication and care instructions</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="ct-btn-primary ct-pulse-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                        Book Video Consultation <i class="fa-solid fa-arrow-right"></i>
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
