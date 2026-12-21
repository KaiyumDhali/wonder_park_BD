<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{ config('app.name') }}</title>
    <!-- Stylesheets -->
    <link href="{{ asset('assets_2/css/bootstrap.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets_2/css/style.css') }}" rel="stylesheet" />
    <!-- Responsive File -->
    <link href="{{ asset('assets_2/css/responsive.css') }}" rel="stylesheet" />
    <!-- Color File -->
    <link href="{{ asset('assets_2/css/color.css') }}" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com/" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;800&amp;family=Roboto:wght@400;700&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&amp;display=swap" rel="stylesheet" />

    <!-- Wonder Park fonts are self-hosted inside wonderpark-premium.css -->
    <link rel="preload" href="{{ asset('assets_2/fonts/wp/fraunces-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="{{ asset('assets_2/fonts/wp/figtree-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin />

    <link rel="shortcut icon" href="{{ asset('assets_2/images/favicon.png') }}" type="image/x-icon" />
    <link rel="icon" href="{{ asset('assets_2/images/favicon.png') }}" type="image/x-icon" />

    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <!--[if lt IE 9
      ]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]>
      <script src="js/respond.js"></script><![endif]-->

    <style>
        @media only screen and (max-width: 767px) {
            .mobile-menu .nav-logo {
                position: relative;
                padding: 0px 25px;
                text-align: left;
                margin-bottom: 85px;
                margin-top: 25px;
            }

            .mobile-menu .social-links {
                margin-top: 50px;
                position: relative;
                text-align: center;
                padding: 30px 25px;
            }

            .mobile-menu .close-btn {

                font-size: 30px;

            }

        }
        
         .reservation-dropdown {
    position: relative;
    display: inline-block;
}

.reservation-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    border: none;
    outline: none;
}

.res-arrow i {
    font-size: 12px;
    transition: transform 0.35s ease;
}

.reservation-dropdown.active .res-arrow i {
    transform: rotate(180deg);
}

.reservation-menu {
    position: absolute;
    top: calc(100% + 16px);
    right: 0;
    min-width: 260px;
    max-width: calc(100vw - 24px);
    background: linear-gradient(160deg, #1b1b1b 0%, #0e0e0e 100%);
    border: 1px solid rgba(212, 175, 55, 0.25);
    border-radius: 14px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255,255,255,0.03);
    padding: 10px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-12px);
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    z-index: 999;
}

.reservation-dropdown.active .reservation-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.reservation-option {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 14px;
    border-radius: 10px;
    text-decoration: none;
    transition: background 0.25s ease, transform 0.25s ease;
}

.reservation-option:hover {
    background: rgba(212, 175, 55, 0.1);
    transform: translateX(4px);
}

.reservation-option + .reservation-option {
    margin-top: 4px;
}

.res-icon {
    flex-shrink: 0;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(212, 175, 55, 0.12);
    color: #f4a62a;
    font-size: 17px;
}

.reservation-option:hover .res-icon {
    background: #f4a62a;
    color: #111;
}

.res-text {
    display: flex;
    flex-direction: column;
    line-height: 1.3;
}

.res-title {
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 15px;
}

.res-sub {
    color: rgba(255, 255, 255, 0.55);
    font-size: 12.5px;
    font-family: 'Poppins', sans-serif;
}

@media only screen and (max-width: 767px) {
    .reservation-menu {
        right: auto;
        left: 0;
        min-width: 230px;
    }
}

/* =====================================================================
   OTHER SERVICES DROPDOWN  -- START
   Desktop, sticky header ar mobile menu, tinta-tei kaj kore.
   Onno layout-e (jemon Apon Bhubon) ekই START/END block copy korlei hobe.
===================================================================== */
:root {
    --dd-accent: #D88A0E;
    --dd-accent-soft: rgba(218, 60, 60, .10);
}

/* ---------- DESKTOP + STICKY HEADER ---------- */
.main-header .main-menu .navigation > li.dropdown {
    position: relative;
}

/* Parent label-er pase chhoto arrow, jeno bujha jay eta dropdown */
.main-header .main-menu .navigation > li.dropdown > a::after {
    content: '';
    position: relative;
    top: -2px;
    right: auto;
    left: auto;
    bottom: auto;
    display: inline-block;
    width: 6px;
    height: 6px;
    margin: 0 0 0 9px;
    border: 0;
    border-right: 2px solid currentColor;
    border-bottom: 2px solid currentColor;
    background: none;
    font-family: inherit;
    vertical-align: middle;
    transform: rotate(45deg);
    transition: transform .25s ease, top .25s ease;
}

.main-header .main-menu .navigation > li.dropdown.is-open > a::after {
    transform: rotate(-135deg);
    top: 2px;
}

/* Desktop-e theme-er mobile arrow button lukano */
.main-header .main-menu .navigation > li.dropdown > .dropdown-btn {
    display: none;
}

/* Dropdown panel (default: bondho) */
.main-header .main-menu .navigation > li.dropdown > ul {
    position: absolute;
    top: 100%;
    left: 0;
    right: auto;
    width: auto;
    min-width: 280px;
    max-width: calc(100vw - 24px);
    margin: 8px 0 0;
    padding: 10px;
    list-style: none;
    background: #fff;
    border: 0;
    border-top: 3px solid var(--dd-accent);
    border-radius: 14px;
    box-shadow: 0 22px 48px rgba(15, 23, 42, .20), 0 0 0 1px rgba(15, 23, 42, .05);
    display: block !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transform: translateY(12px);
    transition: opacity .25s ease, transform .25s ease, visibility .25s ease;
    z-index: 1001;
}

/* Mouse panel-e nambar somoy jeno bondho na hoye jay (gap-er bridge) */
.main-header .main-menu .navigation > li.dropdown > ul::before {
    content: '';
    position: absolute;
    top: -14px;
    left: 0;
    right: 0;
    height: 14px;
}

/* Khola obostha: click / tap */
.main-header .main-menu .navigation > li.dropdown.is-open > ul {
    opacity: 1 !important;
    visibility: visible !important;
    transform: translateY(0);
}

/* Khola obostha: mouse hover ar keyboard (shudhu hover-capable device-e) */
@media (hover: hover) {
    .main-header .main-menu .navigation > li.dropdown:hover > ul,
    .main-header .main-menu .navigation > li.dropdown:focus-within > ul {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0);
    }

    .main-header .main-menu .navigation > li.dropdown:hover > a::after,
    .main-header .main-menu .navigation > li.dropdown:focus-within > a::after {
        transform: rotate(-135deg);
        top: 2px;
    }
}

/* Sub-menu item */
.main-header .main-menu .navigation > li.dropdown > ul > li {
    position: static;
    float: none;
    display: block;
    width: 100%;
    margin: 0;
    padding: 0;
    border: 0;
    background: none;
}

.main-header .main-menu .navigation > li.dropdown > ul > li + li {
    margin-top: 4px;
}

.main-header .main-menu .navigation > li.dropdown > ul > li > a {
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 0;
    padding: 11px 14px;
    border: 0;
    border-radius: 10px;
    background: transparent;
    color: #1f2937 !important;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.3;
    letter-spacing: 0;
    text-transform: none;
    white-space: normal;
    transition: background .25s ease, color .25s ease, transform .25s ease;
}

.main-header .main-menu .navigation > li.dropdown > ul > li > a:hover,
.main-header .main-menu .navigation > li.dropdown > ul > li > a:focus-visible {
    background: var(--dd-accent-soft);
    color: var(--dd-accent) !important;
    transform: translateX(4px);
    outline: none;
}

/* Icon badge + title + chhoto description */
.dd-icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--dd-accent-soft);
    color: var(--dd-accent);
    font-size: 16px;
    line-height: 1;
    transition: background .25s ease, color .25s ease;
}

.dd-icon i {
    margin: 0;
    font-size: inherit;
    color: inherit;
    line-height: 1;
}

.main-header .main-menu .navigation > li.dropdown > ul > li > a:hover .dd-icon,
.main-header .main-menu .navigation > li.dropdown > ul > li > a:focus-visible .dd-icon {
    background: var(--dd-accent);
    color: #fff;
}

.dd-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.dd-title {
    font-size: 14.5px;
    font-weight: 600;
    color: inherit;
}

.dd-sub {
    margin-top: 2px;
    font-size: 12px;
    font-weight: 400;
    color: #6b7280;
}

/* ---------- MOBILE MENU (side menu) ---------- */
.mobile-menu .navigation li.dropdown {
    position: relative;
}

.mobile-menu .navigation li.dropdown > ul {
    display: none;
    list-style: none;
    margin: 0;
    padding: 4px 0 10px 14px;
}

.mobile-menu .navigation li.dropdown.is-open > ul {
    display: block;
}

.mobile-menu .navigation li.dropdown > .dropdown-btn {
    position: absolute;
    top: 6px;
    right: 6px;
    z-index: 2;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.mobile-menu .navigation li.dropdown > .dropdown-btn span {
    transition: transform .25s ease;
}

.mobile-menu .navigation li.dropdown.is-open > .dropdown-btn span,
.mobile-menu .navigation li.dropdown > .dropdown-btn.open span {
    transform: rotate(180deg);
}

.mobile-menu .navigation li.dropdown > ul > li > a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 8px;
}

.mobile-menu .dd-icon {
    width: 32px;
    height: 32px;
    font-size: 13px;
    background: rgba(255, 255, 255, .12);
    color: inherit;
}

.mobile-menu .dd-title {
    font-size: 14px;
}

.mobile-menu .dd-sub {
    display: none;
}
/* =====================================================================
   OTHER SERVICES DROPDOWN  -- END
===================================================================== */
    </style>


    {{-- Notun design load howar age purono design jeno dekha na jay --}}
    <script>
        document.documentElement.classList.add('wp-loading');
        setTimeout(function () { document.documentElement.classList.remove('wp-loading'); }, 3000);
    </script>
    <style>html.wp-loading { background: #faf7f0; } html.wp-loading body { visibility: hidden; }</style>
    <link rel="preload" href="{{ asset('assets_2/css/wonderpark-premium.css') }}?v=2" as="style" />
    <link rel="preload" href="{{ asset('assets_2/css/wonderpark-aurora.css') }}?v=10" as="style" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..700&display=swap" />
</head>

<body class="dark_bg">
    <div class="page-wrapper">
        <!-- Main Header -->
        <header class="main-header header-style-one">
            <!-- Header Upper -->
            <div class="header-upper">
                <div class="auto-container">
                    <div class="inner-container">
                        <!--Logo-->
                        <div class="logo-box">
                            <div class="logo">
                                <a href="{{ route('frontend.home') }}">
                                    <img src="{{ asset(Storage::url($company->company_logo_one)) }}" alt="" />
                                </a>
                            </div>
                        </div>
                        <!--Nav Box-->
                        <div class="nav-outer">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler">
                                <img src="{{ asset('assets_2/images/icons/icon-bar.png') }}" alt="" />
                            </div>

                            <!-- Main Menu -->
                           <nav class="main-menu navbar-expand-md navbar-light">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                    <ul class="navigation">
                                        <li class="{{ request()->routeIs('frontend.home') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.home') }}">
                                                Home
                                            </a>
                                        </li>

                                        <li class="{{ request()->routeIs('frontend.about') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.about') }}">About
                                                Us</a>
                                        </li>

                                        <li class="{{ request()->routeIs('frontend.rides') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.rides') }}">Our
                                                Rides</a>
                                        </li>

                                        <li
                                            class="{{ request()->routeIs('frontend.spots', 'frontend.spot_details') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.spots') }}">
                                                Picnic Spots
                                            </a>
                                        </li>

                                        <li
                                            class="{{ request()->routeIs('frontend.rooms', 'frontend.room_details') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.rooms') }}">Rooms</a>
                                        </li>

                                        {{-- OTHER SERVICES dropdown: protyek href="#" er jaygay nijer route boshan. Parent-er active check-e route naam milie nin (ekhon other_services). --}}
                                        <!--<li-->
                                        <!--    class="dropdown {{ request()->routeIs('frontend.other_services*') ? 'current' : '' }}">-->
                                        <!--    <a href="#"-->
                                        <!--        style="{{ request()->routeIs('frontend.other_services*') ? 'color:red;' : '' }}">Other-->
                                        <!--        Services</a>-->
                                        <!--    <ul>-->
                                        <!--        <li>-->
                                        <!--            <a href="{{ route('frontend.package.view') }}">-->
                                        <!--                <span class="dd-icon"><i class="fas fa-tags"></i></span>-->
                                        <!--                <span class="dd-text">-->
                                        <!--                    <span class="dd-title">Packages &amp; Offers</span>-->
                                        <!--                    <span class="dd-sub">Special deals &amp; group packages</span>-->
                                        <!--                </span>-->
                                        <!--            </a>-->
                                        <!--        </li>-->
                                        <!--        <li>-->
                                        <!--            <a href="{{ route('frontend.wedding.view') }}">-->
                                        <!--                <span class="dd-icon"><i class="fas fa-ring"></i></span>-->
                                        <!--                <span class="dd-text">-->
                                        <!--                    <span class="dd-title">Events &amp; Weddings</span>-->
                                        <!--                    <span class="dd-sub">Celebrations, parties &amp; receptions</span>-->
                                        <!--                </span>-->
                                        <!--            </a>-->
                                        <!--        </li>-->
                                        <!--        <li>-->
                                        <!--            <a href="{{ route('frontend.shooting.view') }}">-->
                                        <!--                <span class="dd-icon"><i class="fas fa-camera"></i></span>-->
                                        <!--                <span class="dd-text">-->
                                        <!--                    <span class="dd-title">Film &amp; Photo Shoot</span>-->
                                        <!--                    <span class="dd-sub">Scenic locations for shooting</span>-->
                                        <!--                </span>-->
                                        <!--            </a>-->
                                        <!--        </li>-->
                                        <!--        <li>-->
                                        <!--            <a href="{{ route('frontend.restaurent.view') }}">-->
                                        <!--                <span class="dd-icon"><i class="fas fa-utensils"></i></span>-->
                                        <!--                <span class="dd-text">-->
                                        <!--                    <span class="dd-title">Restaurant &amp; Dining</span>-->
                                        <!--                    <span class="dd-sub">Fresh meals &amp; buffet</span>-->
                                        <!--                </span>-->
                                        <!--            </a>-->
                                        <!--        </li>-->
                                        <!--    </ul>-->
                                        <!--    <div class="dropdown-btn"><span class="fas fa-angle-down"></span></div>-->
                                        <!--</li>-->

                                        <li class="{{ request()->routeIs('frontend.photo') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.photo') }}">Gallery</a>
                                        </li>

                                        <li class="{{ request()->routeIs('frontend.video') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.video') }}">Video</a>
                                        </li>

                                        <li
                                            class="{{ request()->routeIs('frontend.blogs', 'frontend.blog_details') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.blogs') }}">Blog</a>
                                        </li>

                                        <li class="{{ request()->routeIs('frontend.contacts') ? 'current' : '' }}">
                                            <a href="{{ route('frontend.contacts') }}">Contact</a>
                                        </li>

                                    </ul>
                                </div>
                            </nav>
                            {{-- <div class="search-toggler"><i class="far fa-search"></i></div> --}}

                        </div>
                        <div class="right-column">
    <div class="navbar-right">
        <div class="reservation-dropdown">
            <button type="button" class="theme-btn btn-style-one reservation-toggle">
                Reservation <span class="res-arrow"><i class="fas fa-chevron-down"></i></span>
            </button>
            <div class="reservation-menu">
                <a href="{{ route('frontend.rooms') }}" class="reservation-option">
                    <span class="res-icon"><i class="fas fa-bed"></i></span>
                    <span class="res-text">
                        <span class="res-title">Room Reserve</span>
                        <span class="res-sub">Book a cozy stay</span>
                    </span>
                </a>
                <a href="{{ route('frontend.spots') }}" class="reservation-option">
                    <span class="res-icon"><i class="fas fa-umbrella-beach"></i></span>
                    <span class="res-text">
                        <span class="res-title">Picnic Spots Reserve</span>
                        <span class="res-sub">Picnic & shooting spot</span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</div>
                    </div>
                </div>
            </div>
            <!--End Header Upper-->

            <!-- Sticky Header  -->
            <div class="sticky-header">
                <div class="header-upper">
                    <div class="auto-container">
                        <div class="inner-container">
                            <!--Logo-->
                            <div class="logo-box">
                                <div class="logo">
                                    <a href="{{ route('frontend.home') }}"><img
                                            src="{{ asset(Storage::url($company->company_logo_one)) }}"
                                            alt="" /></a>
                                </div>
                            </div>
                            <!--Nav Box-->
                            <div class="nav-outer">
                                <!--Mobile Navigation Toggler-->
                                <div class="mobile-nav-toggler">
                                    <img src="{{ asset('assets_2/images/icons/icon-bar.png') }}" alt="" />
                                </div>

                                <!-- Main Menu -->
                                <nav class="main-menu navbar-expand-md navbar-light"></nav>

                            </div>
                            <div class="right-column">
    <div class="navbar-right">
        <div class="reservation-dropdown">
            <button type="button" class="theme-btn btn-style-one reservation-toggle">
                Reservation <span class="res-arrow"><i class="fas fa-chevron-down"></i></span>
            </button>
            <div class="reservation-menu">
                <a href="{{ route('frontend.rooms') }}" class="reservation-option">
                    <span class="res-icon"><i class="fas fa-bed"></i></span>
                    <span class="res-text">
                        <span class="res-title">Room Reserve</span>
                        <span class="res-sub">Book a cozy stay</span>
                    </span>
                </a>
                <a href="{{ route('frontend.spots') }}" class="reservation-option">
                    <span class="res-icon"><i class="fas fa-umbrella-beach"></i></span>
                    <span class="res-text">
                        <span class="res-title">Picnic Spots Reserve</span>
                        <span class="res-sub">Picnic & shooting spot</span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Sticky Menu -->


            <!-- Mobile Menu  -->
            <div class="mobile-menu">
                <div class="menu-backdrop"></div>
                <div class="close-btn"><i class="icon far fa-times"></i></div>

                <nav class="menu-box">
                    <div class="nav-logo">

                        <a href="{{ route('frontend.home') }}">
                            <img src="{{ asset(Storage::url($company->company_logo_one)) }}" alt="logo" />
                        </a>

                    </div>
                    <div class="menu-outer">
                        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                    </div>


                    <!--Social Links-->
                    <div class="social-links">
                        <ul class="clearfix">
                            <li>
                                <a href="{{ $company->twitter_url }}" target="_blank"><span
                                        class="fab fa-twitter"></span></a>
                            </li>
                            <li>
                                <a href="{{ $company->fb_url }}" target="_blank"><span
                                        class="fab fa-facebook-square"></span></a>
                            </li>
                            <li>
                                <a href="{{ $company->instagram_url }}" target="_blank"><span
                                        class="fab fa-instagram"></span></a>
                            </li>
                            <li>
                                <a href="{{ $company->youtube_url }}" target="_blank"><span
                                        class="fab fa-youtube"></span></a>
                            </li>
                        </ul>
                    </div>


                </nav>
            </div>
            <!-- End Mobile Menu -->



            <div class="nav-overlay">
                <div class="cursor"></div>
                <div class="cursor-follower"></div>
            </div>
        </header>
        <!-- End Main Header -->

        @yield('content')

        <!--footer section  -->
        <footer class="main-footer">
            <div class="auto-container">
                <!-- footer gallery -->
                <div class="footer-gallery">
                    <div class="row">

                        @foreach ($gallery_footer as $gallery)
                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <div class="image gallery-overlay">
                                    <div class="inner-box">
                                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="" />
                                        <div class="overlay-box">
                                            <div class="overlay-inner">
                                                <div class="content">
                                                    <a href="{{ asset('storage/' . $gallery->image) }}"
                                                        class="lightbox-image link" data-fancybox="gallery">
                                                        <span class="icon fas fa-eye"></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
                <!--Widgets Section-->
                <div class="widgets-section">
                    <div class="row clearfix">
                        <!--Column-->
                        <div class="column col-lg-5">
                            <div class="widget contact-widget">

                                {{-- <div class="image">
                                    <a href="index.php"><img src="assets/images/footer-1.png" alt="" /></a>
                                </div> --}}

                                {{-- <div class="logo-box">
                                    <div class="logo">
                                        <a href="{{ route('frontend.home') }}">
                                            <img src="{{ asset(Storage::url($company->company_logo_two)) }}"
                                                alt="" />
                                        </a>
                                    </div>
                                </div> --}}

                                <div>
                                    <h3 class="widget-title">Wonder Park & Eco Resort</h3>
                                </div>

                                <table id="companyInfo">
                                    <tr>
                                        <td class="lebel">Mobile :</td>
                                        <td id="companyMobile"><a href="tel:">{{ $company->company_mobile }}</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="lebel">Email :</td>
                                        <td id="companyEmail"><a href="mailto:">{{ $company->company_email }}</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="lebel" style="width: 110px;">Location :</td>
                                        <td id="companyAddress">{{ $company->company_address }}</td>
                                    </tr>
                                    {{-- <tr>
                                        <td colspan="2">
                                            <div class="social-links"
                                                style="margin-top:8px; display:flex; justify-content:center; gap:50px; font-size:22px;">
                                                <a href="{{ $company->twitter_url }}" target="_blank"
                                                    style="color:#1DA1F2;">
                                                    <span class="fab fa-twitter"></span>
                                                </a>
                                                <a href="{{ $company->fb_url }}" target="_blank"
                                                    style="color:#1877F2;">
                                                    <span class="fab fa-facebook-square"></span>
                                                </a>
                                                <a href="{{ $company->instagram_url }}" target="_blank"
                                                    style="color:#E4405F;">
                                                    <span class="fab fa-instagram"></span>
                                                </a>
                                                <a href="{{ $company->youtube_url }}" target="_blank"
                                                    style="color:#FF0000;">
                                                    <span class="fab fa-youtube"></span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr> --}}


                                </table>


                                {{-- <table id="companyInfo">
                                    <tr>
                                        <td class="lebel">Mobile :</td>
                                        <td id="companyMobile"><a href="tel:">Loading...</a></td>
                                    </tr>
                                    <tr>
                                        <td class="lebel">Email :</td>
                                        <td id="companyEmail"><a href="mailto:">Loading...</a></td>
                                    </tr>
                                    <tr>
                                        <td class="lebel">Location :</td>
                                        <td id="companyAddress">Loading...</td>
                                    </tr>
                                </table> --}}

                            </div>
                        </div>

                        <!--Column-->
                        <div class="column col-lg-3 mb-4">
                            <div class="widget links-widget">
                                <h3 class="widget-title">Quick Links</h3>
                                <div class="widget-content">
                                    <ul>
                                        <li><a href="{{ route('frontend.about') }}">About Us</a></li>
                                        <li><a href="{{ route('frontend.rides') }}">Our Rides</a></li>
                                        <li><a href="{{ route('frontend.rooms') }}">Rooms</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>


                        <!--Column-->
                        <div class="column col-lg-4">
                            <div class="widget links-widget">
                                <h3 class="widget-title">Quick Links</h3>
                                <div class="widget-content">
                                    <ul>
                                        <li><a href="{{ route('frontend.photo') }}">Gallery</a></li>
                                        <li><a href="{{ route('frontend.video') }}">Video</a></li>
                                        <li><a href="{{ route('frontend.blogs') }}">Blog</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

            <div class="auto-container" style="padding-bottom: 50px;">
                <div class="social-links"
                    style="margin-top:8px; display:flex; justify-content:center; gap:50px; font-size:22px;">
                    <a href="{{ $company->twitter_url }}" target="_blank" style="color:#1DA1F2;">
                        <span class="fab fa-twitter"></span>
                    </a>
                    <a href="{{ $company->fb_url }}" target="_blank" style="color:#1877F2;">
                        <span class="fab fa-facebook-square"></span>
                    </a>
                    <a href="{{ $company->instagram_url }}" target="_blank" style="color:#E4405F;">
                        <span class="fab fa-instagram"></span>
                    </a>
                    <a href="{{ $company->youtube_url }}" target="_blank" style="color:#FF0000;">
                        <span class="fab fa-youtube"></span>
                    </a>
                </div>
            </div>

            <div class="auto-container">
                <div class="boder-bottom-four"></div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="auto-container">
                    <div class="wrapper-box">
                        <div class="copyright text-center">
                            <div class="text" style="color: #f2f2f2!important;">
                                © Copyright {{ date('Y') }} Wonder Park. All rights reserved.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </footer>

    </div>
    <!--End pagewrapper-->

    <!--Scroll to top-->
    <div class="scroll-to-top scroll-to-target" data-target="html">
        <span class="fas fa-arrow-up"></span>
    </div>

    {{-- const APP_URL = "{{ env('APP_URL') }}";
    fetch(APP_URL + "/api/companies") --}}
    <script>
        fetch("http://192.168.10.3:8075/api/companies")
            .then(response => response.json())
            .then(data => {
                const company = data.data[0]; // assuming only one company

                // Mobile
                const mobile = company.company_mobile || 'N/A';
                const mobileLink = document.querySelector("#companyMobile a");
                mobileLink.href = "tel:" + mobile.replace(/[^0-9+]/g, '');
                mobileLink.textContent = mobile;

                // Email
                const email = company.company_email || 'N/A';
                const emailLink = document.querySelector("#companyEmail a");
                emailLink.href = "mailto:" + email;
                emailLink.textContent = email;

                // Address
                const address = company.company_address || 'N/A';
                document.getElementById("companyAddress").innerHTML = address.replace(/, /g, "<br>");
            })
            .catch(error => {
                console.error("Error fetching company info:", error);
            });
    </script>


    <script src="{{ asset('assets_2/js/jquery.js') }}"></script>
    <script src="{{ asset('assets_2/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets_2/js/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets_2/js/isotope.js') }}"></script>
    <script src="{{ asset('assets_2/js/owl.js') }}"></script>
    <script src="{{ asset('assets_2/js/appear.js') }}"></script>
    <script src="{{ asset('assets_2/js/wow.js') }}"></script>
    <script src="{{ asset('assets_2/js/scrollbar.js') }}"></script>
    <script src="{{ asset('assets_2/js/TweenMax.min.js') }}"></script>
    <script src="{{ asset('assets_2/js/swiper.min.js') }}"></script>
    <script src="{{ asset('assets_2/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('assets_2/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets_2/js/jquery-ui-1.9.2.custom.min.js') }}"></script>
    <script src="{{ asset('assets_2/js/jquery.nice-select.min.js') }}"></script>

    <script src="{{ asset('assets_2/js/script.js') }}"></script>

    <!-- Reservation dropdown -->
    <script>
        document.querySelectorAll('.reservation-toggle').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const dropdown = btn.closest('.reservation-dropdown');
                document.querySelectorAll('.reservation-dropdown').forEach(function (d) {
                    if (d !== dropdown) d.classList.remove('active');
                });
                dropdown.classList.toggle('active');
            });
        });

        document.addEventListener('click', function () {
            document.querySelectorAll('.reservation-dropdown').forEach(function (d) {
                d.classList.remove('active');
            });
        });
    </script>

    <!-- OTHER SERVICES DROPDOWN: START -->
    <script>
        (function () {
            var desktopSel = '.main-header .main-menu .navigation > li.dropdown';

            function closeAll(except) {
                document.querySelectorAll(desktopSel + '.is-open').forEach(function (li) {
                    if (li !== except) li.classList.remove('is-open');
                });
            }

            document.addEventListener('click', function (e) {

                /* ---------- Desktop + sticky header ---------- */
                var link = e.target.closest(desktopSel + ' > a');
                if (link) {
                    var li = link.parentElement;
                    var isHash = link.getAttribute('href') === '#';
                    var isTouch = window.matchMedia('(hover: none)').matches;

                    if (isHash) e.preventDefault();

                    // Touch device: prothom tap-e khule, dwitiyo tap-e bondho / link-e jay
                    if (isTouch) {
                        if (!li.classList.contains('is-open')) {
                            e.preventDefault();
                            closeAll(li);
                            li.classList.add('is-open');
                        } else if (isHash) {
                            li.classList.remove('is-open');
                        }
                    }
                    return;
                }

                // Baire click korle bondho
                if (!e.target.closest(desktopSel)) closeAll();

                /* ---------- Mobile side menu ---------- */
                var mLink = e.target.closest('.mobile-menu .navigation li.dropdown > a');
                if (mLink && mLink.getAttribute('href') === '#') {
                    e.preventDefault();
                    var arrowBtn = mLink.parentElement.querySelector(':scope > .dropdown-btn');
                    if (arrowBtn) arrowBtn.click();   // label-e tap korleo khule
                    return;
                }

                var mBtn = e.target.closest('.mobile-menu .navigation li.dropdown > .dropdown-btn');
                if (mBtn) {
                    // Theme-er nijer handler thakle setai kaj korbe, na thakle amader class toggle
                    var themeHandles = window.jQuery && jQuery._data &&
                        (jQuery._data(mBtn, 'events') || {}).click;
                    if (!themeHandles) mBtn.parentElement.classList.toggle('is-open');
                }
            });

            // Esc chaple bondho
            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                closeAll();
                var a = document.activeElement;
                if (a && a.closest && a.closest(desktopSel)) a.blur();
            });

            window.addEventListener('resize', function () { closeAll(); });
        })();
    </script>
    <!-- OTHER SERVICES DROPDOWN: END -->

    <!-- Wonder Park premium design layer (must stay last) -->
    <link href="{{ asset('assets_2/css/wonderpark-premium.css') }}?v=2" rel="stylesheet" />
    <link href="{{ asset('assets_2/css/wonderpark-aurora.css') }}?v=10" rel="stylesheet" />
    <script>document.documentElement.classList.remove('wp-loading');</script>
</body>

</html>