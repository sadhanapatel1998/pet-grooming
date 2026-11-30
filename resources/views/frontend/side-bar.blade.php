<div class="ct-sidebar">
    {{-- Explore Our Services --}}
    <div class="ct-sidebar-nav" data-ct-reveal>
        <h3>Explore Our Services</h3>
        <ul>
            <li>
                <a href="{{ route('dog-grooming') }}" class="{{ request()->routeIs('dog-grooming') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-dog me-2"></i>Dog Grooming</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('cat-grooming') }}" class="{{ request()->routeIs('cat-grooming') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-cat me-2"></i>Cat Grooming</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('vet-video-call') }}" class="{{ request()->routeIs('vet-video-call') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-video me-2"></i>Vet Video Call</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('vet-home-visit') }}" class="{{ request()->routeIs('vet-home-visit') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-house-medical me-2"></i>Vet Home Visit</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('pet-nutritionist') }}" class="{{ request()->routeIs('pet-nutritionist') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-bone me-2"></i>Pet Nutritionist</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </li>
        </ul>
    </div>

    {{-- Sidebar CTA Card --}}
    <div class="ct-sidebar-cta" data-ct-reveal data-ct-delay="0.1">
        <div class="ct-sidebar-cta-img">
            <img src="{{ asset_url('assets/images/bg/sidebar-cta-image.jpg') }}" alt="CloudyTailz Pet Care" loading="lazy">
        </div>
        <div class="ct-sidebar-cta-body">
            <div class="d-inline-block bg-white rounded-3 px-3 py-2 mb-3">
                <img src="{{ asset_url('assets/images/logo-png.png') }}" alt="CloudyTailz" style="height: 36px;">
            </div>
            <h3 class="h5 fw-bold text-white mb-2">Need Expert Pet Care at Home?</h3>
            <p class="small mb-3" style="color: rgba(255,255,255,0.8);">Book a grooming or vet visit in minutes, or talk to our team directly.</p>
            <div class="d-grid gap-2">
                <a href="#" class="ct-btn-primary w-100" style="background: #facc15; color: #0c2e28 !important; border-color: #facc15;" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                    Book Appointment <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="{{ route('contact') }}" class="ct-btn-outline w-100" style="background: transparent; color: #fff !important; border-color: rgba(255,255,255,0.35);">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</div>
