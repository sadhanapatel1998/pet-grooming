<!-- Section 01: Top Announcement Bar -->
<div class="ct-topbar">
    <div class="container">
        <div class="ct-topbar-inner">
            <div class="d-none d-md-flex flex-wrap align-items-center gap-3">
                <span class="ct-topbar-item">
                    <i class="fa-solid fa-paw"></i>
                    Home Grooming for Dogs &amp; Cats — Gentle, Hygienic Care
                </span>
            </div>
            <div class="ct-topbar-right">
                <a href="tel:+919429694375" class="ct-topbar-item">
                    <i class="fa-solid fa-phone"></i> +91 9429694375
                </a>
                <span class="ct-topbar-sep d-none d-md-inline-block"></span>
                <a href="https://wa.me/919429694375" target="_blank" rel="noopener noreferrer" class="ct-topbar-item">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp Us
                </a>
                <span class="ct-topbar-sep d-none d-lg-inline-block"></span>
                <span class="ct-topbar-item d-none d-lg-inline-flex">
                    <i class="fa-regular fa-clock"></i> Mon–Sat: 8:00 AM – 8:00 PM
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Section 02: Sticky Header & Navigation -->
<header class="ct-header" id="ctHeader">
    <div class="container">
        <nav class="ct-navbar" aria-label="Main Navigation">
            <a class="ct-brand" href="{{ route('home') }}">
                <img src="{{ asset_url('assets/images/logo-cloudy.png') }}" alt="CloudyTailz Logo">
            </a>

            <ul class="ct-nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('dog-grooming') }}" class="{{ request()->routeIs('dog-grooming') ? 'active' : '' }}">Dog Grooming</a></li>
                <li><a href="{{ route('cat-grooming') }}" class="{{ request()->routeIs('cat-grooming') ? 'active' : '' }}">Cat Grooming</a></li>
                <li><a href="{{ route('packages') }}" class="{{ request()->routeIs('packages') ? 'active' : '' }}">Packages</a></li>
                <li><a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
            </ul>

            <div class="ct-header-actions">
                <a href="#" class="ct-btn-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                    <i class="fa-regular fa-calendar-check"></i> Book Appointment
                </a>
            </div>

            <div class="d-flex d-lg-none align-items-center gap-2">
                <a href="#" class="ct-mobile-book-pill" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                    <i class="fa-regular fa-calendar-check me-1"></i> Book Now
                </a>
                <button class="ct-mobile-toggle" type="button" id="ctMobileToggle" aria-label="Toggle Menu" aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </nav>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="ct-mobile-drawer" id="ctMobileDrawer">
        <div class="container">
            <ul class="ct-mobile-nav">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('dog-grooming') }}">Dog Grooming</a></li>
                <li><a href="{{ route('cat-grooming') }}">Cat Grooming</a></li>
                <li><a href="{{ route('packages') }}" class="{{ request()->routeIs('packages') ? 'active' : '' }}">Packages</a></li>
                <li><a href="{{ route('gallery') }}">Gallery</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
            <a href="#" class="ct-btn-primary w-100" data-bs-toggle="modal" data-bs-target="#appointmentModal2">
                <i class="fa-regular fa-calendar-check"></i> Book Appointment
            </a>
        </div>
    </div>
</header>
