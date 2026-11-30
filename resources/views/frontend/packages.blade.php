@extends('frontend.layout.app')

@section('title', 'Dog & Cat Grooming Packages & Pricing | CloudyTailz')
@section('meta_description', 'Compare CloudyTailz dog and cat grooming packages at home. Transparent pricing for Hair Styling, Shower & Hygiene, and Tip To Toe full grooming.')
@section('meta_keywords', 'Cloudytailz packages, dog grooming price, cat grooming price, pet grooming packages India, doorstep pet grooming')
@section('meta_robots', 'index, follow')
@section('canonical', 'https://cloudytailz.com/packages')
@section('seo_tags')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudyTailz">
    <meta property="og:title" content="Dog & Cat Grooming Packages & Pricing | CloudyTailz">
    <meta property="og:description" content="Compare CloudyTailz dog and cat grooming packages at home. Transparent pricing for Hair Styling, Shower & Hygiene, and Tip To Toe full grooming.">
    <meta property="og:url" content="https://cloudytailz.com/packages">
@endsection

@section('content')

{{-- Compact Breadcrumb Hero --}}
<section class="ct-page-hero" style='background-image: url("{{ asset_url('assets/images/services/dog-grooming.png') }}");'>
    <div class="container">
        <h1 class="ct-page-hero-title">Grooming Packages</h1>
        <nav aria-label="breadcrumb">
            <div class="ct-breadcrumb-pill">
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a>
                <span>/</span>
                <span>Packages</span>
            </div>
        </nav>
    </div>
</section>

{{-- 3-Card Packages Section (Matching Homepage Dark Section) --}}
<section class="ct-section ct-packages-dark bg-white" id="packages">
    <div class="container">
        <div class="text-center mb-5" data-ct-reveal>
            <div class="ct-section-divider">
                <span class="ct-line"></span>
                <i class="fa-solid fa-paw"></i>
                <span class="ct-line"></span>
            </div>
            <h2 class="ct-heading">Our Grooming <span class="ct-why-highlight">Packages</span></h2>
            <p class="ct-subheadin">Simple, transparent doorstep grooming options for dogs and cats</p>
        </div>

        <div class="row g-4 align-items-stretch">
            {{-- Package 1 --}}
            <div class="col-lg-4" data-ct-reveal>
                <div class="ct-pkg-ref-card">
                    <div>
                        <h3 class="ct-pkg-title">Hair Styling Package</h3>
                        <p class="ct-pkg-sub">Neat Trim &amp; Styling</p>
                    </div>
                    <div class="ct-pkg-body-split">
                        <ul class="ct-pkg-list">
                            <li><i class="fa-solid fa-check"></i> Full Body Haircut &amp; Zero Cut</li>
                            <li><i class="fa-solid fa-check"></i> Combing &amp; Brushing</li>
                            <li><i class="fa-solid fa-check"></i> Nail Cutting</li>
                            <li><i class="fa-solid fa-check"></i> Eye &amp; Ear Cleaning</li>
                            <li><i class="fa-solid fa-check"></i> Sanitary Cutting</li>
                        </ul>
                        <img src="{{ asset_url('assets/images/section/what-we-counter-item-image-1-prime1.png') }}" alt="Dog Hair Styling" class="ct-pkg-pet-img" loading="lazy">
                    </div>
                    <div class="ct-pkg-footer">
                        <div>
                            <span class="ct-pkg-old">₹1,700 (12% OFF)</span>
                            <div class="ct-pkg-price">₹1,500 <small>/-</small></div>
                        </div>
                        <a href="#" class="ct-btn-outline open-booking" data-package="HAIR STYLING PACKAGE">Book Now</a>
                    </div>
                </div>
            </div>

            {{-- Package 2 (Most Popular) --}}
            <div class="col-lg-4" data-ct-reveal data-ct-delay="0.1">
                <div class="ct-pkg-ref-card popular">
                    <span class="ct-pkg-popular-pill">Most Popular</span>
                    <div>
                        <h3 class="ct-pkg-title">Shower &amp; Hygiene</h3>
                        <p class="ct-pkg-sub">Fresh Bath &amp; Complete Hygiene</p>
                    </div>
                    <div class="ct-pkg-body-split">
                        <ul class="ct-pkg-list">
                            <li><i class="fa-solid fa-check"></i> Shampoo &amp; Conditioner Bath</li>
                            <li><i class="fa-solid fa-check"></i> Blow Dry &amp; Brushing</li>
                            <li><i class="fa-solid fa-check"></i> Nail, Eye &amp; Ear Cleaning</li>
                            <li><i class="fa-solid fa-check"></i> Paw Massage &amp; Sanitary Cut</li>
                            <li><i class="fa-solid fa-check"></i> Mouth Spray &amp; Teeth Clean</li>
                        </ul>
                        <img src="{{ asset_url('assets/images/about/about-small.png') }}" alt="Shower and Hygiene" class="ct-pkg-pet-img" loading="lazy">
                    </div>
                    <div class="ct-pkg-footer">
                        <div>
                            <span class="ct-pkg-old">₹1,700 (12% OFF)</span>
                            <div class="ct-pkg-price">₹1,500 <small>/-</small></div>
                        </div>
                        <a href="#" class="ct-btn-primary open-booking" data-package="SHOWER & HYGIENE PACKAGE">Book Now</a>
                    </div>
                </div>
            </div>

            {{-- Package 3 --}}
            <div class="col-lg-4" data-ct-reveal data-ct-delay="0.2">
                <div class="ct-pkg-ref-card">
                    <div>
                        <h3 class="ct-pkg-title">Grooming Tip To Toe</h3>
                        <p class="ct-pkg-sub">Complete Head-to-Tail Care</p>
                    </div>
                    <div class="ct-pkg-body-split">
                        <ul class="ct-pkg-list">
                            <li><i class="fa-solid fa-check"></i> Full Haircut + Bath &amp; Blow Dry</li>
                            <li><i class="fa-solid fa-check"></i> Combing &amp; Nail Cutting</li>
                            <li><i class="fa-solid fa-check"></i> Eye &amp; Ear Cleaning</li>
                            <li><i class="fa-solid fa-check"></i> Paw Massage &amp; Sanitary Cut</li>
                            <li><i class="fa-solid fa-check"></i> Mouth Spray &amp; Teeth Clean</li>
                        </ul>
                        <img src="{{ asset_url('assets/images/section/what-we-counter-item-image-2-prime2.png') }}" alt="Full Grooming" class="ct-pkg-pet-img" loading="lazy">
                    </div>
                    <div class="ct-pkg-footer">
                        <div>
                            <span class="ct-pkg-old">₹2,200 (9% OFF)</span>
                            <div class="ct-pkg-price">₹2,000 <small>/-</small></div>
                        </div>
                        <a href="#" class="ct-btn-outline open-booking" data-package="FULL GROOMING PACKAGE">Book Now</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-4 mt-4 pt-2 fw-medium">
            <span><i class="fa-solid fa-circle-check text-warning me-1"></i> No hidden fees</span>
            <span><i class="fa-solid fa-circle-check text-warning me-1"></i> Cancel anytime</span>
            <span><i class="fa-solid fa-circle-check text-warning me-1"></i> Doorstep convenience</span>
        </div>
    </div>
</section>

{{-- Package Comparison Table --}}
<section class="ct-section" style="background: transparent;">
    <div class="container">
        <div class="text-center mb-4" data-ct-reveal>
            <div class="ct-section-divider">
                <span class="ct-line"></span>
                <i class="fa-solid fa-paw"></i>
                <span class="ct-line"></span>
            </div>
            <h2 class="ct-heading">Compare Our <span class="ct-why-highlight">Packages</span></h2>
            <p class="ct-subheading">See everything included in each grooming plan at a glance</p>
        </div>

        <div class="ct-sub-card p-0 overflow-hidden" data-ct-reveal>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: var(--ct-green-950); color: #fff;">
                        <tr>
                            <th class="py-3 px-4">Included Service</th>
                            <th class="py-3 px-3 text-center">Hair Styling<br><small>₹1,500 /-</small></th>
                            <th class="py-3 px-3 text-center text-white" style="background: #134239;">Shower &amp; Hygiene<br><small class="text-white">₹1,500 /-</small></th>
                            <th class="py-3 px-3 text-center">Tip To Toe<br><small>₹2,000 /-</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-4 fw-medium">Full Body Haircut, Trimming &amp; Zero Cut</td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-muted" style="background: var(--ct-green-50);">—</td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                        </tr>
                        <tr>
                            <td class="px-4 fw-medium">Bath with Shampoo &amp; Conditioner</td>
                            <td class="text-center text-muted">—</td>
                            <td class="text-center text-success" style="background: var(--ct-green-50);"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                        </tr>
                        <tr>
                            <td class="px-4 fw-medium">Blow Dry</td>
                            <td class="text-center text-muted">—</td>
                            <td class="text-center text-success" style="background: var(--ct-green-50);"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                        </tr>
                        <tr>
                            <td class="px-4 fw-medium">Combing / Brushing</td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success" style="background: var(--ct-green-50);"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                        </tr>
                        <tr>
                            <td class="px-4 fw-medium">Nail Cutting, Eye &amp; Ear Cleaning</td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success" style="background: var(--ct-green-50);"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                        </tr>
                        <tr>
                            <td class="px-4 fw-medium">Sanitary Cutting (Eyes, Ears &amp; Under Paws)</td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success" style="background: var(--ct-green-50);"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                        </tr>
                        <tr>
                            <td class="px-4 fw-medium">Paw Massage, Mouth Spray &amp; Teeth Cleaning*</td>
                            <td class="text-center text-muted">—</td>
                            <td class="text-center text-success" style="background: var(--ct-green-50);"><i class="fa-solid fa-circle-check"></i></td>
                            <td class="text-center text-success"><i class="fa-solid fa-circle-check"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <p class="small text-muted mt-2 mb-0">*Teeth cleaning is performed gently only if your pet allows.</p>
    </div>
</section>

@endsection
