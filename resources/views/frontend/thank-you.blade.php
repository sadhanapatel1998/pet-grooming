@extends('frontend.layout.app')
@section('title', 'Thank You! | Cloudytailz – Complete Dog & Cat Pet Care Services')
@section('meta_description', 'Cloudytailz offers premium pet care services for dogs and cats including grooming, healthy food, vet support, and personalized care to keep your furry friends happy and healthy.')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'noindex, follow')
@section('canonical', 'https://cloudytailz.com/thank-you')

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Thank You!</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Thank You</span>
            </div>
        </nav>
    </div>
</section>

<section class="ct-section" style="background: transparent;">
    <div class="container">
        <div class="ct-sub-card text-center mx-auto py-5" style="max-width: 680px;" data-ct-reveal>
            <div class="ct-why-circle-icon mint mx-auto mb-3" style="width: 76px; height: 76px; font-size: 32px;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h2 class="ct-heading mb-3">Thank <span class="ct-why-highlight">You!</span></h2>
            <p class="text-muted mb-4" style="font-size: 16px;">
                We've received your request and will get back to you shortly. Our team is excited to pamper and care for your pet!
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('home') }}" class="ct-btn-primary">
                    <i class="fa-solid fa-house"></i> Back to Home
                </a>
                <a href="https://wa.me/919429694375" target="_blank" rel="noopener noreferrer" class="ct-btn-outline">
                    <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
