```blade
@extends('pages.frontend.layouts.app')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --we-primary: #c9a44c;
        --we-primary-light: #e0c377;
        --we-primary-dark: #a3822f;
        --we-dark: #171512;
        --we-ink: #24211d;
        --we-body: #4b473f;
        --we-muted: #746e62;
        --we-cream: #fbf8f2;
        --we-line: rgba(23,21,18,0.08);
    }

    .we-intro, .we-intro *,
    .we-journey, .we-journey *,
    .we-packages, .we-packages *,
    .we-strip, .we-strip *,
    .we-cta, .we-cta * {
        font-family: 'Poppins', sans-serif;
        box-sizing: border-box;
    }

    .we-intro h2, .we-journey h2, .we-packages h2, .we-pkg-body h3, .we-cta h2 {
        font-family: 'Playfair Display', serif;
    }

    .page-title .page-sub-text {
        color: #fff;
        opacity: 0.92;
        margin-top: 10px;
        font-size: 16px;
    }

    .we-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--we-primary-dark) !important;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        font-size: 12.5px;
        margin-bottom: 14px;
    }

    .we-eyebrow::before {
        content: "";
        width: 22px;
        height: 1px;
        background: var(--we-primary);
        display: inline-block;
    }

    .we-section-head {
        margin-bottom: 50px;
    }

    .we-section-head h2 {
        color: var(--we-dark) !important;
        font-size: 34px;
        font-weight: 700;
    }

    /* ===== Split Intro ===== */
    .we-intro {
        padding: 80px 0;
        background: var(--we-cream);
        overflow: hidden;
    }

    .we-intro-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }

    .we-intro-text h2 {
        font-size: 44px;
        line-height: 1.2;
        font-weight: 700;
        color: var(--we-dark) !important;
        margin-bottom: 22px;
    }

    .we-intro-text h2 em {
        font-style: italic;
        color: var(--we-primary-dark) !important;
    }

    .we-intro-text p {
        color: var(--we-body) !important;
        line-height: 1.9;
        font-size: 15.5px;
        max-width: 480px;
        margin-bottom: 26px;
    }

    .we-link-arrow {
        color: var(--we-dark) !important;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        border-bottom: 2px solid var(--we-primary);
        padding-bottom: 4px;
        transition: gap 0.3s ease, color 0.3s ease;
    }

    .we-link-arrow i {
        margin-left: 8px;
        transition: transform 0.3s ease;
    }

    .we-link-arrow:hover {
        color: var(--we-primary-dark) !important;
    }

    .we-link-arrow:hover i {
        transform: translateX(5px);
    }

    .we-intro-visual {
        position: relative;
        height: 460px;
    }

    .we-img-main {
        position: absolute;
        top: 0;
        right: 0;
        width: 78%;
        height: 380px;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 24px 50px rgba(23,21,18,0.18);
    }

    .we-img-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .we-img-float {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 46%;
        height: 220px;
        border-radius: 16px;
        overflow: hidden;
        border: 6px solid #fff;
        box-shadow: 0 18px 36px rgba(23,21,18,0.22);
    }

    .we-img-float img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .we-stat-badge {
        position: absolute;
        top: 30px;
        left: 0;
        background: var(--we-dark);
        color: #fff;
        padding: 18px 22px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 14px 28px rgba(0,0,0,0.25);
    }

    .we-stat-badge span {
        display: block;
        font-size: 24px;
        font-weight: 800;
        color: var(--we-primary-light) !important;
    }

    .we-stat-badge small {
        font-size: 10.5px;
        color: #d9d4c8 !important;
        letter-spacing: 0.4px;
    }

    /* ===== Timeline ===== */
    .we-journey {
        padding: 90px 0;
        background: #fff;
    }

    .we-timeline {
        position: relative;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
    }

    .we-timeline-line {
        position: absolute;
        top: 76px;
        left: 8%;
        right: 8%;
        height: 2px;
        background: repeating-linear-gradient(
            90deg,
            var(--we-primary) 0 10px,
            transparent 10px 20px
        );
        z-index: 0;
    }

    .we-timeline-step {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 0 10px;
    }

    .we-step-num {
        font-family: 'Playfair Display', serif;
        font-size: 13px;
        font-weight: 700;
        color: var(--we-primary-dark) !important;
        letter-spacing: 2px;
        margin-bottom: 10px;
    }

    .we-step-icon {
        width: 76px;
        height: 76px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid var(--we-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: var(--we-primary-dark);
        box-shadow: 0 10px 24px rgba(201,164,76,0.25);
    }

    .we-timeline-step h4 {
        color: var(--we-dark) !important;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .we-timeline-step p {
        color: var(--we-body) !important;
        font-size: 13.5px;
        line-height: 1.7;
    }

    /* ===== Package rows (zig-zag) ===== */
    .we-packages {
        padding: 90px 0;
        background: var(--we-cream);
    }

    .we-pkg-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        align-items: stretch;
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(23,21,18,0.08);
        margin-bottom: 34px;
    }

    .we-pkg-reverse {
        direction: rtl;
    }

    .we-pkg-reverse > * {
        direction: ltr;
    }

    .we-pkg-media {
        position: relative;
        min-height: 320px;
    }

    .we-pkg-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .we-pkg-tag {
        position: absolute;
        top: 18px;
        left: 18px;
        background: rgba(23,21,18,0.85);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        padding: 7px 16px;
        border-radius: 30px;
    }

    .we-tag-love {
        background: rgba(122,58,90,0.9);
    }

    .we-tag-hot {
        background: rgba(15,118,110,0.9);
    }

    .we-pkg-body {
        padding: 42px 44px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .we-pkg-index {
        font-family: 'Playfair Display', serif;
        font-size: 42px;
        font-weight: 800;
        color: rgba(201,164,76,0.28) !important;
        line-height: 1;
        margin-bottom: 6px;
    }

    .we-pkg-body h3 {
        font-size: 25px;
        font-weight: 700;
        color: var(--we-dark) !important;
        margin-bottom: 12px;
    }

    .we-pkg-body p {
        color: var(--we-body) !important;
        font-size: 14.5px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .we-pkg-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 26px;
    }

    .we-pkg-chips span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--we-cream);
        border: 1px solid var(--we-line);
        color: var(--we-ink) !important;
        font-size: 12.5px;
        font-weight: 500;
        padding: 7px 13px;
        border-radius: 30px;
    }

    .we-pkg-chips i {
        color: var(--we-primary-dark);
        font-size: 11px;
    }

    .we-pkg-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .we-pkg-price {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 22px;
        color: var(--we-dark) !important;
    }

    .we-pkg-price small {
        display: block;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 600;
        color: var(--we-muted) !important;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .we-btn {
        display: inline-block;
        background: var(--we-dark);
        color: #fff !important;
        padding: 12px 30px;
        border-radius: 30px;
        font-size: 13.5px;
        font-weight: 600;
        white-space: nowrap;
        transition: all 0.3s ease;
    }

    .we-btn:hover {
        background: linear-gradient(
            135deg,
            var(--we-primary-light),
            var(--we-primary-dark)
        );
        color: #171512 !important;
        transform: translateX(3px);
    }

    /* ===== Highlight strip ===== */
    .we-strip {
        padding: 40px 0;
        background: #fff;
        border-top: 1px solid var(--we-line);
        border-bottom: 1px solid var(--we-line);
    }

    .we-strip-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
    }

    .we-strip-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 10px 24px;
        border-left: 1px solid var(--we-line);
    }

    .we-strip-item:first-child {
        border-left: none;
    }

    .we-strip-item i {
        font-size: 22px;
        color: var(--we-primary-dark);
        margin-top: 4px;
    }

    .we-strip-item h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--we-dark) !important;
        margin-bottom: 4px;
    }

    .we-strip-item p {
        font-size: 12.5px;
        color: var(--we-body) !important;
        line-height: 1.6;
        margin: 0;
    }

    /* ===== Split CTA ===== */
    .we-cta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 420px;
    }

    .we-cta-text {
        background: var(--we-dark);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px 8%;
    }

    .we-cta-text .we-eyebrow {
        color: var(--we-primary-light) !important;
    }

    .we-cta-text .we-eyebrow::before {
        background: var(--we-primary-light);
    }

    .we-cta-text h2 {
        color: #fbf8f2 !important;
        font-size: 34px;
        font-weight: 700;
        line-height: 1.25;
        margin-bottom: 18px;
    }

    .we-cta-text p {
        color: #cfc8ba !important;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 28px;
        max-width: 420px;
    }

    .we-btn-light {
        background: linear-gradient(
            135deg,
            var(--we-primary-light),
            var(--we-primary-dark)
        );
        color: #171512 !important;
        font-weight: 700;
        padding: 13px 34px;
        width: fit-content;
    }

    .we-btn-light:hover {
        background: #fff;
        color: var(--we-dark) !important;
    }

    .we-cta-image {
        position: relative;
        overflow: hidden;
    }

    .we-cta-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .we-cta-image::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to right,
            rgba(23,21,18,0.35),
            transparent 30%
        );
    }

    /* ===== Responsive ===== */
    @media (max-width: 991px) {
        .we-intro-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .we-intro-visual {
            height: 360px;
            margin-top: 20px;
        }

        .we-timeline {
            grid-template-columns: repeat(2, 1fr);
            row-gap: 50px;
        }

        .we-timeline-line {
            display: none;
        }

        .we-pkg-row,
        .we-pkg-reverse {
            grid-template-columns: 1fr;
            direction: ltr;
        }

        .we-pkg-media {
            min-height: 240px;
        }

        .we-pkg-body {
            padding: 32px 26px;
        }

        .we-strip-row {
            grid-template-columns: repeat(2, 1fr);
            row-gap: 24px;
        }

        .we-strip-item:nth-child(3) {
            border-left: none;
        }

        .we-cta {
            grid-template-columns: 1fr;
        }

        .we-cta-image {
            min-height: 280px;
        }
    }

    @media (max-width: 575px) {
        .we-intro-text h2 {
            font-size: 32px;
        }

        .we-timeline {
            grid-template-columns: 1fr;
        }

        .we-strip-row {
            grid-template-columns: 1fr;
        }

        .we-strip-item {
            border-left: none;
            border-top: 1px solid var(--we-line);
            padding-top: 20px;
        }

        .we-strip-item:first-child {
            border-top: none;
        }

        .we-pkg-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
        }
    }
    
    /* ===== Font Awesome Fix ===== */
.we-intro i,
.we-journey i,
.we-packages i,
.we-strip i,
.we-cta i {
    font-family: "Font Awesome 6 Free" !important;
    font-weight: 900 !important;
    font-style: normal !important;
    speak: never;
}
</style>

<!-- Page Title -->
<section class="page-title" style="background-image: url(assets_2/images/main-slider/bangladeshi-wedding-decorations-55.jpg);">
    <div class="auto-container">
        <div class="text-center">
            <h1>Events &amp; Weddings</h1>
            <p class="page-sub-text">
                Make your special day truly unforgettable at our resort
            </p>
        </div>
    </div>
</section>

<!-- Split Intro Section -->
<section class="we-intro">
    <div class="auto-container">
        <div class="we-intro-grid">

            <div class="we-intro-text">
                <span class="we-eyebrow">Celebrate With Us</span>

                <h2>
                    Where Your<br>
                    Love Story<br>
                    <em>Comes to Life</em>
                </h2>

                <p>
                    From the Holud ceremony to the reception, our resort offers
                    elegant venues, beautiful décor, authentic catering, and a
                    dedicated event support team for every occasion. Together
                    with your family, we create a celebration that everyone
                    will remember for a lifetime.
                </p>

                <a href="#we-packages" class="we-link-arrow">
                    Explore Packages
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="we-intro-visual">

                <div class="we-img-main">
                    <img
                        src="{{ asset('assets_2/images/wedding/bangladeshi-wedding-bride-groom-vibrant-ceremony-1024x682.webp') }}"
                        alt="Wedding at the resort"
                    >
                </div>

                <div class="we-img-float">
                    <img
                        src="{{ asset('assets_2/images/wedding/images.jfif') }}"
                        alt="Holud ceremony"
                    >
                </div>

                <div class="we-stat-badge">
                    <span>500+</span>
                    <small>Weddings Hosted</small>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- Wedding Journey Timeline -->
<section class="we-journey">
    <div class="auto-container">

        <div class="we-section-head text-center">
            <span class="we-eyebrow">The Celebration Flow</span>
            <h2>Your Wedding Journey With Us</h2>
        </div>

        <div class="we-timeline">

            <div class="we-timeline-line"></div>

            <div class="we-timeline-step">
                <div class="we-step-num">01</div>

                <div class="we-step-icon">
                    <i class="fa-solid fa-seedling"></i>
                </div>

                <h4>Holud</h4>

                <p>
                    Begin the celebration with colorful themed décor
                    and traditional rituals.
                </p>
            </div>


            <div class="we-timeline-step">
                <div class="we-step-num">02</div>

                <div class="we-step-icon">
                    <i class="fa-solid fa-hands-praying"></i>
                </div>

                <h4>Mehndi Night</h4>

                <p>
                    Enjoy a lively evening filled with music, henna,
                    family, and close friends.
                </p>
            </div>


            <div class="we-timeline-step">
                <div class="we-step-num">03</div>

                <div class="we-step-icon">
                    <i class="fa-solid fa-ring"></i>
                </div>

                <h4>Wedding Ceremony</h4>

                <p>
                    A grand stage and elegant lighting for the most
                    memorable moments of your wedding.
                </p>
            </div>


            <div class="we-timeline-step">
                <div class="we-step-num">04</div>

                <div class="we-step-icon">
                    <i class="fa-solid fa-champagne-glasses"></i>
                </div>

                <h4>Reception</h4>

                <p>
                    An elegant evening celebration filled with joy
                    as family and friends gather around the newlyweds.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Package Showcase -->
<section class="we-packages" id="we-packages">
    <div class="auto-container">

        <div class="we-section-head text-center">
            <span class="we-eyebrow">Wedding Packages</span>
            <h2>Choose The Package That Fits Your Celebration</h2>
        </div>

        <!-- Row 1 -->
        <div class="we-pkg-row">

            <div class="we-pkg-media">
                <img
                    src="{{ asset('assets_2/images/wedding/bd-wedding-featured.png') }}"
                    alt="Holud Ceremony Package"
                >
                <span class="we-pkg-tag">Ceremony</span>
            </div>

            <div class="we-pkg-body">
                <span class="we-pkg-index">01</span>

                <h3>Holud Ceremony Package</h3>

                <p>
                    A complete package for a vibrant traditional Holud
                    celebration with themed décor, venue, catering,
                    and everything you need for a memorable event.
                </p>

                <div class="we-pkg-chips">
                    <span>
                        <i class="fa-solid fa-check"></i>
                        Themed Stage & Floral Decor
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Open Lawn Venue (Half Day)
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Traditional Buffet Menu
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Sound System & DJ
                    </span>
                </div>

                <div class="we-pkg-footer">
                    <div class="we-pkg-price">
                        <small>Starting</small>
                        ৳ 45,000
                    </div>

                    <a href="#" class="we-btn">Book Now</a>
                </div>
            </div>

        </div>

        <!-- Row 2 -->
        <div class="we-pkg-row we-pkg-reverse">

            <div class="we-pkg-media">
                <img
                    src="{{ asset('assets_2/images/wedding/mceu-91957876221718008476541.jpg') }}"
                    alt="Wedding Ceremony Package"
                >
                <span class="we-pkg-tag we-tag-love">Most Booked</span>
            </div>

            <div class="we-pkg-body">
                <span class="we-pkg-index">02</span>

                <h3>Wedding Ceremony Package</h3>

                <p>
                    Make your wedding celebration truly royal with a
                    grand stage, elegant lighting, and a complete
                    catering experience for your guests.
                </p>

                <div class="we-pkg-chips">
                    <span>
                        <i class="fas fa-check"></i>
                        Luxury Stage & Hall Decor
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Bride & Groom Green Room
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Multi-Course Wedding Menu
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Bridal Suite (1 Night)
                    </span>
                </div>

                <div class="we-pkg-footer">
                    <div class="we-pkg-price">
                        <small>Starting</small>
                        ৳ 1,25,000
                    </div>

                    <a href="#" class="we-btn">Book Now</a>
                </div>
            </div>

        </div>

        <!-- Row 3 -->
        <div class="we-pkg-row">

            <div class="we-pkg-media">
                <img
                    src="{{ asset('assets_2/images/wedding/images (2).jfif') }}"
                    alt="Reception Package"
                >
                <span class="we-pkg-tag">Evening Special</span>
            </div>

            <div class="we-pkg-body">
                <span class="we-pkg-index">03</span>

                <h3>Reception Package</h3>

                <p>
                    Celebrate your reception in style with soft lighting,
                    a premium dinner menu, and a special photo corner
                    designed for the newlyweds.
                </p>

                <div class="we-pkg-chips">
                    <span>
                        <i class="fas fa-check"></i>
                        Ambient Lighting & Decor
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Premium Dinner Buffet
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Photo Booth Corner
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Live Music Option
                    </span>
                </div>

                <div class="we-pkg-footer">
                    <div class="we-pkg-price">
                        <small>Starting</small>
                        ৳ 95,000
                    </div>

                    <a href="#" class="we-btn">Book Now</a>
                </div>
            </div>

        </div>

        <!-- Row 4 -->
        <div class="we-pkg-row we-pkg-reverse">

            <div class="we-pkg-media">
                <img
                    src="{{ asset('assets_2/images/wedding/images (4).jfif') }}"
                    alt="Complete Wedding Combo Package"
                >
                <span class="we-pkg-tag we-tag-hot">Best Value</span>
            </div>

            <div class="we-pkg-body">
                <span class="we-pkg-index">04</span>

                <h3>Complete Wedding Combo</h3>

                <p>
                    Holud, Wedding, and Reception — all three celebrations
                    in one place and one complete package. Enjoy a seamless
                    wedding experience at an exceptional value.
                </p>

                <div class="we-pkg-chips">
                    <span>
                        <i class="fas fa-check"></i>
                        All 3 Function Decorations
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Full Venue Access
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Bridal Suite (2 Nights)
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Dedicated Planner Team
                    </span>
                </div>

                <div class="we-pkg-footer">
                    <div class="we-pkg-price">
                        <small>3 Days</small>
                        ৳ 2,85,000
                    </div>

                    <a href="#" class="we-btn">Book Now</a>
                </div>
            </div>

        </div>

        <!-- Row 5 -->
        <div class="we-pkg-row">

            <div class="we-pkg-media">
                <img
                    src="{{ asset('assets_2/images/wedding/Event-Management-DhakaBangladesh-BD-Corporate-Event-LED-Screen-Online-Live-Internation-Live-Drone-2.jpg') }}"
                    alt="Corporate & Social Events Package"
                >
                <span class="we-pkg-tag">Group Event</span>
            </div>

            <div class="we-pkg-body">
                <span class="we-pkg-index">05</span>

                <h3>Corporate &amp; Social Events</h3>

                <p>
                    From anniversaries and birthdays to engagements and
                    corporate gatherings, enjoy a customizable venue,
                    décor, and catering experience tailored to your occasion.
                </p>

                <div class="we-pkg-chips">
                    <span>
                        <i class="fas fa-check"></i>
                        Flexible Indoor/Outdoor Venue
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Custom Theme Decoration
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Projector & Sound System
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        On-site Event Support
                    </span>
                </div>

                <div class="we-pkg-footer">
                    <div class="we-pkg-price">
                        <small>Per Head</small>
                        ৳ 1,500
                    </div>

                    <a href="#" class="we-btn">Book Now</a>
                </div>
            </div>

        </div>

        <!-- Row 6 -->
        <div class="we-pkg-row we-pkg-reverse">

            <div class="we-pkg-media">
                <img
                    src="{{ asset('assets_2/images/wedding/fa0d5205-1240-400d-b7ed-9ee1e6a36c83.jpg') }}"
                    alt="Destination Wedding Package"
                >
                <span class="we-pkg-tag we-tag-love">Premium</span>
            </div>

            <div class="we-pkg-body">
                <span class="we-pkg-index">06</span>

                <h3>Destination Wedding</h3>

                <p>
                    Bring your family and guests together for a multi-day
                    celebration across the resort — including luxury
                    accommodation, wedding events, catering, and a
                    personalized experience.
                </p>

                <div class="we-pkg-chips">
                    <span>
                        <i class="fas fa-check"></i>
                        Exclusive Resort Buyout
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Group Guest Accommodation
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Multi-Day Catering
                    </span>

                    <span>
                        <i class="fas fa-check"></i>
                        Photography & Videography
                    </span>
                </div>

                <div class="we-pkg-footer">
                    <div class="we-pkg-price">
                        <small>3 Nights</small>
                        ৳ 4,50,000
                    </div>

                    <a href="#" class="we-btn">Book Now</a>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Highlights Strip -->
<section class="we-strip">
    <div class="auto-container">

        <div class="we-strip-row">

            <div class="we-strip-item">
                <i class="fas fa-landmark"></i>

                <div>
                    <h5>Elegant Venues</h5>
                    <p>
                        Indoor halls and open lawns with capacity for
                        200+ guests.
                    </p>
                </div>
            </div>

            <div class="we-strip-item">
                <i class="fas fa-utensils"></i>

                <div>
                    <h5>Custom Catering</h5>
                    <p>
                        From traditional favorites to continental cuisine,
                        tailored to your preferences.
                    </p>
                </div>
            </div>

            <div class="we-strip-item">
                <i class="fas fa-camera-retro"></i>

                <div>
                    <h5>Photography Ready</h5>
                    <p>
                        Beautiful backdrops and professionally decorated
                        stages for memorable photographs.
                    </p>
                </div>
            </div>

            <div class="we-strip-item">
                <i class="fas fa-concierge-bell"></i>

                <div>
                    <h5>Dedicated Coordinator</h5>
                    <p>
                        A dedicated event manager by your side from
                        planning to completion.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Split CTA -->
<section class="we-cta">

    <div class="we-cta-text">

        <span class="we-eyebrow">Let's Get Started</span>

        <h2>
            Let's Plan Your<br>
            Perfect Event
        </h2>

        <p>
            Contact our event team today to explore customized packages,
            venue options, and schedule a visit for your special day.
        </p>

        <a href="#" class="we-btn we-btn-light">
            Contact Our Event Team
        </a>

    </div>

    <div class="we-cta-image">
        <img
            src="{{ asset('assets_2/images/wedding/a-destination-of-indulgence.jpg') }}"
            alt="Contact our event team"
        >
    </div>

</section>

@endsection
```
