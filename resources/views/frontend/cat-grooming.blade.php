@extends('frontend.layout.app')

@section('title', 'Gentle Cat Grooming Services at Home | Cloudytailz')
@section('meta_description', 'Keep your cat clean, healthy, and tangle-free with Cloudytailz cat grooming services. Enjoy gentle brushing, bathing, and nail trimming. Book today!')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/cat-grooming')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Gentle Cat Grooming Services at Home | Cloudytailz">
    <meta property="og:description" content="Keep your cat clean, healthy, and tangle-free with Cloudytailz cat grooming services. Enjoy gentle brushing, bathing, and nail trimming. Book today!">
    <meta property="og:url" content="https://cloudytailz.com/cat-grooming">
@endsection

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/services/cat-grooming.png') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Cat Grooming</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Cat Grooming</span>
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
                        <img src="{{ asset_url('assets/images/services/cat-grooming.png') }}" alt="Cat Grooming">
                    </div>

                    <h2 class="ct-heading mb-3">Cat <span class="ct-why-highlight">Grooming</span></h2>
                    <p class="text-muted mb-3">
                        At CloudyTailz, our professional cat grooming services are designed to keep your feline companion clean, comfortable, and stress-free. Regular grooming not only enhances your cat’s appearance but also supports healthy skin, reduces shedding, and prevents matting. Our gentle and experienced groomers understand the unique needs of cats and ensure a calm, safe, and hygienic experience.
                    </p>
                    <p class="text-muted mb-4">
                        From brushing and bathing to nail trimming and ear cleaning, we provide complete grooming care tailored to your cat’s breed, coat type, and behavior. At CloudyTailz, we focus on making grooming a relaxing experience while maintaining the highest standards of care and hygiene.
                    </p>

                    <hr class="my-4" style="border-color: var(--ct-border);">

                    <h3 class="h4 fw-bold mb-2" style="color: var(--ct-green-950);">What We Include in Cat <span class="ct-why-highlight">Grooming</span></h3>
                    <p class="text-muted mb-4">
                        Our cat grooming service covers coat care, hygiene, and overall comfort with gentle handling and expert care.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon mint" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-cat"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Coat &amp; Skin Care</h4>
                                </div>
                                <p class="small text-muted mb-3">Maintaining a healthy coat and preventing tangles or skin issues.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Brushing and de-shedding</li>
                                    <li><i class="fa-solid fa-check"></i> Removal of mats and tangles</li>
                                    <li><i class="fa-solid fa-check"></i> Skin health check and coat conditioning</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ct-include-card">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="ct-why-circle-icon gold" style="width: 48px; height: 48px; font-size: 18px;">
                                        <i class="fa-solid fa-pump-soap"></i>
                                    </div>
                                    <h4 class="h5 fw-bold mb-0" style="color: var(--ct-green-950);">Hygiene &amp; Cleaning</h4>
                                </div>
                                <p class="small text-muted mb-3">Keeping your cat clean and fresh with safe grooming practices.</p>
                                <ul class="ct-pkg-list">
                                    <li><i class="fa-solid fa-check"></i> Gentle bathing with cat-friendly products</li>
                                    <li><i class="fa-solid fa-check"></i> Ear cleaning and hygiene care</li>
                                    <li><i class="fa-solid fa-check"></i> Nail trimming for safety and comfort</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="#" class="ct-btn-primary ct-pulse-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                            Book Cat Grooming <i class="fa-solid fa-arrow-right"></i>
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
