<!-- Section 14: Footer (with Merged Booking CTA) -->
<footer class="ct-footer">
    <div class="container">
        <div class="ct-footer-cta-wrap">
            <div class="ct-cta-banner-ref" data-ct-reveal>
                <div class="d-flex align-items-center gap-3">
                    <div class="ct-cta-paw-badge d-none d-sm-flex">
                        <i class="fa-solid fa-paw"></i>
                    </div>
                    <div>
                        <h2 class="h4 fw-bold mb-1" style="color: var(--ct-green-950);">Book Your Pet Grooming Session <span class="ct-why-highlight">Today!</span></h2>
                        <p class="mb-0 text-muted" style="font-size: 14.5px;">Because your dog and cat deserve gentle, hygienic care at home.</p>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-end gap-2 flex-shrink-0">
                    <a href="#" class="ct-btn-primary ct-pulse-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                        Book Now <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="tel:+919429694375" class="ct-btn-outline">
                        <i class="fa-solid fa-phone"></i> Call Now
                    </a>
                </div>

                <img src="{{ asset_url('assets/images/section/cta-1.png') }}" alt="Cute pet" class="ct-cta-banner-pet ct-float d-none d-lg-block" loading="lazy">
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="ct-footer-logo-box mb-3">
                    <img src="{{ asset_url('assets/images/logo-cloudy.png') }}" alt="CloudyTailz" style="height: 54px; display: block;">
                </a>
                <p style="font-size: 0.94rem; color: rgba(255,255,255,0.82); max-width: 320px;">
                    At CloudyTailz, we are dedicated to providing trusted, gentle grooming and wellness care for dogs and cats right at your doorstep.
                </p>
                <div class="d-flex align-items-center gap-2 mt-3">
                    <a href="https://www.facebook.com/cloudytailz" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="ct-footer-social">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/cloudytailz_/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="ct-footer-social">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://wa.me/919429694375" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="ct-footer-social">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h4>Quick Links</h4>
                <ul class="ct-footer-links">
                    <li><a href="{{ route('home') }}"><i class="fa-solid fa-house me-2 "></i>Home</a></li>
                    <li><a href="{{ route('about') }}"><i class="fa-solid fa-circle-info me-2 "></i>About Us</a></li>
                    <li><a href="{{ route('packages') }}"><i class="fa-solid fa-tags me-2 "></i>Packages</a></li>
                    <li><a href="{{ route('gallery') }}"><i class="fa-regular fa-images me-2 "></i>Gallery</a></li>
                    <li><a href="{{ route('blog') }}"><i class="fa-regular fa-newspaper me-2 "></i>Blog</a></li>
                    <li><a href="{{ route('contact') }}"><i class="fa-regular fa-envelope me-2 "></i>Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h4>Our Services</h4>
                <ul class="ct-footer-links">
                    <li><a href="{{ route('dog-grooming') }}"><i class="fa-solid fa-dog me-2 "></i>Dog Grooming</a></li>
                    <li><a href="{{ route('cat-grooming') }}"><i class="fa-solid fa-cat me-2 "></i>Cat Grooming</a></li>
                    <li><a href="{{ route('vet-video-call') }}"><i class="fa-solid fa-video me-2 "></i>Vet Video Call</a></li>
                    <li><a href="{{ route('vet-home-visit') }}"><i class="fa-solid fa-house-medical me-2 "></i>Vet Home Visit</a></li>
                    <li><a href="{{ route('pet-nutritionist') }}"><i class="fa-solid fa-bone me-2 "></i>Pet Nutritionist</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="ct-footer-contact-card">
                    <h4>Contact &amp; Hours</h4>
                    <ul class="ct-footer-links">
                        <li>
                            <a href="tel:+919429694375">
                                <i class="fa-solid fa-phone me-2 "></i>+91 9429694375
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/919429694375" target="_blank" rel="noopener noreferrer">
                                <i class="fa-brands fa-whatsapp me-2 "></i>WhatsApp Support
                            </a>
                        </li>
                        <li>
                            <a href="mailto:info@cloudytailz.com">
                                <i class="fa-regular fa-envelope me-2 "></i>info@cloudytailz.com
                            </a>
                        </li>
                        <li style="font-size:0.88rem; color:rgba(255,255,255,0.78);">
                            <i class="fa-solid fa-location-dot me-2 "></i>55F/F Street no.1, Rajeev Gandhi Nagar, New Delhi, 110094
                        </li>
                        <li style="font-size:0.88rem; color:rgba(255,255,255,0.78);">
                            <i class="fa-regular fa-clock me-2 "></i>Mon–Sat: 8:00 AM – 8:00 PM<br>
                            <span class="ms-4">Sunday: Closed</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="ct-footer-bottom-bar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                CloudyTailz Copyright &copy; {{ date('Y') }} All Rights Reserved. | Developed By HOVER BUSINESS SERVICES
            </div>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('privacy-policy') }}" class="text-white-50 text-decoration-none">Privacy Policy</a>
                <a href="{{ route('refund-policy') }}" class="text-white-50 text-decoration-none">Refund Policy</a>
                <a href="{{ route('terms-and-conditions') }}" class="text-white-50 text-decoration-none">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>
