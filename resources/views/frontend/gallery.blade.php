@extends('frontend.layout.app')

@section('title', 'Adorable Pets & Beautiful Grooming Moments | Cloudytailz')
@section('meta_description', "See happy faces, fluffy makeovers, and precious moments in our pet gallery. Discover Cloudytailz's loving care for dogs and cats. Explore now!")
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/gallery')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Adorable Pets & Beautiful Grooming Moments | Cloudytailz">
    <meta property="og:description" content="See happy faces, fluffy makeovers, and precious moments in our pet gallery. Discover Cloudytailz's loving care for dogs and cats. Explore now!">
    <meta property="og:url" content="https://cloudytailz.com/gallery">
@endsection

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/services/dog-grooming.png') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Pet Gallery</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Gallery</span>
            </div>
        </nav>
    </div>
</section>

<section class="ct-section ct-gallery-section">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center align-items-lg-end mb-4 gap-3" data-ct-reveal>
            <div class="text-center text-lg-start">
                <div class="ct-section-divider justify-content-center justify-content-lg-start">
                    <span class="ct-line"></span>
                    <i class="fa-solid fa-paw"></i>
                    <span class="ct-line"></span>
                </div>
                <h2 class="ct-heading">Fresh Looks, Happy <span class="ct-why-highlight">Tails</span></h2>
                <p class="ct-subheading">Adorable pets and beautiful grooming moments cared for by CloudyTailz</p>
            </div>

            <div class="text-center text-lg-end">
                <div class="ct-filter-tabs mb-0">
                    <button type="button" class="ct-filter-btn active" data-filter="all">All Pets</button>
                    <button type="button" class="ct-filter-btn" data-filter="dog">Dogs</button>
                    <button type="button" class="ct-filter-btn" data-filter="cat">Cats</button>
                </div>
            </div>
        </div>

        <div class="row g-4 gallery-items page-gallery-box">
            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="cat" data-ct-reveal>
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <a href="{{ asset_url('assets/images/services/cat-grooming.png') }}" data-cursor-text="View">
                            <img src="{{ asset_url('assets/images/services/cat-grooming.png') }}" alt="Cat Grooming" loading="lazy">
                        </a>
                        <span class="ct-gallery-badge cat">Cat</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Gentle Cat Grooming</strong>
                        <span><i class="fa-solid fa-heart text-success me-1"></i>Stress-Free</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="dog" data-ct-reveal data-ct-delay="0.06">
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <a href="{{ asset_url('assets/images/services/dog-grooming.png') }}" data-cursor-text="View">
                            <img src="{{ asset_url('assets/images/services/dog-grooming.png') }}" alt="Dog Grooming" loading="lazy">
                        </a>
                        <span class="ct-gallery-badge">Dog</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Full Dog Grooming</strong>
                        <span><i class="fa-solid fa-sparkles text-warning me-1"></i>Doorstep</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="dog" data-ct-reveal data-ct-delay="0.12">
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <a href="{{ asset_url('assets/images/services/vet-home-visit.png') }}" data-cursor-text="View">
                            <img src="{{ asset_url('assets/images/services/vet-home-visit.png') }}" alt="Doorstep Care Visit" loading="lazy">
                        </a>
                        <span class="ct-gallery-badge">Home Visit</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Doorstep Care Visit</strong>
                        <span><i class="fa-solid fa-house text-success me-1"></i>At Home</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="dog" data-ct-reveal>
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <a href="{{ asset_url('assets/images/services/dog-grooming.jpg') }}" data-cursor-text="View">
                            <img src="{{ asset_url('assets/images/services/dog-grooming.jpg') }}" alt="Bath and Blow-Dry" loading="lazy">
                        </a>
                        <span class="ct-gallery-badge">Dog</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Bath &amp; Blow-Dry</strong>
                        <span><i class="fa-solid fa-droplet text-success me-1"></i>Hygiene</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="cat" data-ct-reveal data-ct-delay="0.06">
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <a href="{{ asset_url('assets/images/services/cat-grooming.jpg') }}" data-cursor-text="View">
                            <img src="{{ asset_url('assets/images/services/cat-grooming.jpg') }}" alt="De-shedding and Coat Care" loading="lazy">
                        </a>
                        <span class="ct-gallery-badge cat">Cat</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>De-shedding &amp; Coat Care</strong>
                        <span><i class="fa-solid fa-brush text-success me-1"></i>Coat Care</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 ct-gallery-item" data-category="dog" data-ct-reveal data-ct-delay="0.12">
                <div class="ct-gallery-card">
                    <div class="ct-gallery-media">
                        <a href="{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}" data-cursor-text="View">
                            <img src="{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}" alt="Nail and Hygiene Care" loading="lazy">
                        </a>
                        <span class="ct-gallery-badge">Dog</span>
                    </div>
                    <div class="ct-gallery-caption">
                        <strong>Nail &amp; Hygiene Care</strong>
                        <span><i class="fa-solid fa-paw text-success me-1"></i>Paw Care</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
