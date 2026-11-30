@extends('frontend.layout.app')

{{-- ── 1. PRIMARY SEO META TAGS ── --}}
@section('title', ($service->meta_title ?: $service->title) . ' | Cloudytailz Pet Care')
@section('meta_description', $service->meta_description ?: ($service->short_description ?: \Illuminate\Support\Str::limit(strip_tags($service->content), 155)))
@section('meta_keywords', $service->meta_keywords ?: 'Cloudytailz, pet services, dog care, cat care, pet grooming, veterinary care')
@section('meta_robots', 'index, follow')
@section('canonical', $service->canonical_url ?: url()->current())

{{-- ── 2. OPEN GRAPH, TWITTER & SCHEMA.ORG JSON-LD ── --}}
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Cloudytailz">
    <meta property="og:title" content="{{ $service->meta_title ?: $service->title }}">
    <meta property="og:description" content="{{ $service->meta_description ?: ($service->short_description ?: \Illuminate\Support\Str::limit(strip_tags($service->content), 155)) }}">
    <meta property="og:url" content="{{ $service->canonical_url }}">
    <meta property="og:image" content="{{ $service->image_url }}">
    <meta property="og:image:alt" content="{{ $service->title }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $service->meta_title ?: $service->title }}">
    <meta name="twitter:description" content="{{ $service->meta_description ?: ($service->short_description ?: \Illuminate\Support\Str::limit(strip_tags($service->content), 155)) }}">
    <meta name="twitter:image" content="{{ $service->image_url }}">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Service",
        "serviceType": "{{ addslashes($service->title) }}",
        "provider": {
            "@type": "LocalBusiness",
            "name": "Cloudytailz",
            "image": "{{ asset_url('assets/images/logo-png.png') }}",
            "url": "{{ url('/') }}"
        },
        "description": "{{ addslashes($service->meta_description ?: ($service->short_description ?: \Illuminate\Support\Str::limit(strip_tags($service->content), 160))) }}",
        "image": "{{ $service->image_url }}"
    }
    </script>

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Home",
                "item": "{{ url('/') }}"
            },
            {
                "@type": "ListItem",
                "position": 2,
                "name": "{{ addslashes($service->title) }}",
                "item": "{{ url()->current() }}"
            }
        ]
    }
    </script>
@endsection

@push('styles')
<style>
    .dynamic-service-body {
        font-size: 16px;
        line-height: 1.8;
        color: #4b5563;
    }
    .dynamic-service-body h2 {
        font-weight: 800;
        font-size: 25px;
        color: #0c2e28;
        margin-top: 28px;
        margin-bottom: 14px;
    }
    .dynamic-service-body h3 {
        font-weight: 700;
        font-size: 20px;
        color: #134239;
        margin-top: 22px;
        margin-bottom: 12px;
    }
    .dynamic-service-body h4 {
        font-weight: 700;
        font-size: 18px;
        color: #134239;
        margin-top: 18px;
        margin-bottom: 10px;
    }
    .dynamic-service-body p {
        margin-bottom: 16px;
    }
    .dynamic-service-body ul, .dynamic-service-body ol {
        margin-bottom: 18px;
        padding-left: 24px;
    }
    .dynamic-service-body li {
        margin-bottom: 8px;
    }
    .dynamic-service-body img {
        max-width: 100%;
        height: auto;
        border-radius: 14px;
        margin: 16px 0;
    }
    .dynamic-service-body blockquote {
        border-left: 4px solid #134239;
        padding: 14px 20px;
        background: #eef6f1;
        border-radius: 0 12px 12px 0;
        margin: 22px 0;
        font-style: italic;
        color: #0c2e28;
    }
    .dynamic-service-body table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    .dynamic-service-body th, .dynamic-service-body td {
        border: 1px solid #e2e8f0;
        padding: 10px 14px;
    }
    .dynamic-service-body th {
        background: #f3f8f5;
        font-weight: 700;
        color: #0c2e28;
    }
</style>
@endpush

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style='background-image: url("{{ !empty($service->image) ? $service->image_url : asset_url('assets/images/services/dog-grooming.png') }}");'>
    <div class="container">
        <h1 class="ct-page-hero-title">{{ $service->title }}</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ url('/') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>{{ $service->title }}</span>
            </div>
        </nav>
    </div>
</section>

<section class="ct-section" style="background: transparent;">
    <div class="container">
        <div class="row g-4 align-items-start">

            {{-- Left Column: Service Details --}}
            <div class="col-lg-8" data-ct-reveal>
                <div class="ct-sub-card">

                    @if(!empty($service->image))
                        <div class="ct-service-featured-img">
                            <img src="{{ $service->image_url }}" alt="{{ $service->title }}">
                        </div>
                    @endif

                    @if(!empty($service->short_description))
                        <div class="mb-4 p-4 rounded-4" style="background: #eef6f1; border-left: 4px solid #134239;">
                            <p class="mb-0 fw-semibold" style="font-size: 16.5px; line-height: 1.7; color: #0c2e28;">
                                {{ $service->short_description }}
                            </p>
                        </div>
                    @endif

                    <div class="dynamic-service-body">
                        {!! $service->content !!}
                    </div>

                    {{-- Appointment Booking Banner --}}
                    <div class="mt-5 p-4 p-md-5 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 rounded-4"
                         style="background: linear-gradient(135deg, #0c2e28 0%, #134239 100%); color: #fff;">
                        <div>
                            <h3 class="text-white fw-bold mb-1" style="font-size: 22px;">Ready to Book {{ $service->title }}?</h3>
                            <p class="mb-0" style="font-size: 14px; color: rgba(255,255,255,0.8);">Contact our friendly pet care specialists today to schedule your session.</p>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="#" class="ct-btn-primary" style="background: #facc15; color: #0c2e28 !important; border-color: #facc15;" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                                Book Appointment <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    @if(isset($otherServices) && $otherServices->count() > 0)
                        <div class="mt-5 pt-4 border-top" style="border-color: var(--ct-border) !important;">
                            <h3 class="fw-bold mb-4" style="font-size: 22px; color: var(--ct-green-950);">Other Available Services</h3>
                            <div class="row g-3">
                                @foreach($otherServices as $other)
                                    <div class="col-md-6">
                                        <a href="{{ route('service.detail', $other->slug) }}" class="text-decoration-none">
                                            <div class="ct-include-card p-3 d-flex align-items-center gap-3">
                                                <img src="{{ $other->image_url }}" alt="{{ $other->title }}"
                                                     style="width: 56px; height: 56px; border-radius: 12px; object-fit: cover; flex-shrink: 0;">
                                                <div>
                                                    <h5 class="mb-1 fw-bold" style="font-size: 15px; color: var(--ct-green-950);">{{ $other->title }}</h5>
                                                    <span style="font-size: 13px; color: var(--ct-green-800); font-weight: 700;">
                                                        Learn More <i class="fa-solid fa-arrow-right ms-1"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Right Column: Sidebar --}}
            <div class="col-lg-4">
                @include('frontend.side-bar')
            </div>

        </div>
    </div>
</section>

@endsection
