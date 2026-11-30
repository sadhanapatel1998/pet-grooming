@extends('frontend.layout.app')

@section('title', 'Refund Policy & Cancellation Terms | Cloudytailz')
@section('meta_description', 'Read the Cloudytailz Refund Policy for pet grooming and care services. Learn about cancellations, refund eligibility, processing times, and service terms.')
@section('meta_keywords', 'Cloudytailz, pet care, dog care, cat care, pet grooming, pet food, vet services, pet services India, dog grooming, cat grooming, pet clinic, pet health care')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/refund-policy')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Refund Policy & Cancellation Terms | Cloudytailz">
    <meta property="og:description" content="Read the Cloudytailz Refund Policy for pet grooming and care services. Learn about cancellations, refund eligibility, processing times, and service terms.">
    <meta property="og:url" content="https://cloudytailz.com/refund-policy">
@endsection
@section('content')


    <style>
        .service-entry h1,
        .service-entry h2 {
            margin-bottom: 15px;
        }

        .service-entry h4 {
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .service-entry p {
            margin-bottom: 15px;
            line-height: 1.7;
        }

        .service-entry ul {
            margin-bottom: 15px;
            padding-left: 20px;
        }

        .service-entry li {
            margin-bottom: 8px;
        }
    </style>

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style="background-image: url('{{ asset_url('assets/images/about/about-us-image-prime.jpg') }}');">
    <div class="container">
        <h1 class="ct-page-hero-title">Refund Policy</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Refund Policy</span>
            </div>
        </nav>
    </div>
</section>

<!-- Page Content Start -->
<section class="ct-section" style="background: transparent;">
    <div class="container">
        <div class="ct-sub-card service-entry" data-ct-reveal>

                            <h2>Refund Policy</h2>
                            <p><strong>Last Updated:</strong> 21-02-2026</p>

                            <p>
                                At <strong>Cloudytailz</strong>, we strive to provide high-quality pet care, grooming, and
                                wellness services for your furry companions. Your satisfaction is important to us, and this
                                Refund Policy outlines the terms under which refunds may be granted.
                            </p>

                            <h4>1. General Policy</h4>
                            <p>
                                All payments made for services are generally non-refundable once the service has been
                                successfully delivered. By booking our services, you agree to this policy.
                            </p>

                            <h4>2. Cancellation Policy</h4>
                            <ul>
                                <li>Cancellations made at least 24 hours before the appointment may be eligible for
                                    rescheduling or partial refund.</li>
                                <li>Cancellations made less than 24 hours before the appointment are non-refundable.</li>
                                <li>No-shows will not be eligible for any refund.</li>
                            </ul>

                            <h4>3. Service Dissatisfaction</h4>
                            <p>
                                If you are not satisfied with the service provided, please contact us within 24 hours. We
                                may offer a re-service or partial refund based on the situation, at our sole discretion.
                            </p>

                            <h4>4. Refund Processing</h4>
                            <p>
                                Approved refunds will be processed within 5-7 business days through the original payment
                                method. Processing time may vary depending on your bank or payment provider.
                            </p>

                            <h4>5. Non-Refundable Cases</h4>
                            <ul>
                                <li>Completed grooming or care services</li>
                                <li>Pet behavior issues affecting service outcome</li>
                                <li>Incorrect or incomplete information provided by the pet owner</li>
                            </ul>

                            <h4>6. Emergency Situations</h4>
                            <p>
                                In case a service cannot be completed due to unforeseen emergencies, Cloudytailz may offer a
                                reschedule or partial refund depending on the circumstances.
                            </p>

                            <h4>7. Contact Us</h4>
                            <p>
                                For any refund-related queries, please contact us:
                            </p>
                            <p>
                                <strong>Cloudytailz</strong><br>
                                Email: info@cloudytailz.com<br>
                                Phone: +91 8743988619
                            </p>

        </div>
    </div>
</section>
<!-- Page Content End -->

@endsection
