@extends('pages.frontend.layouts.app')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --rd-primary: #c9a44c;
        --rd-primary-light: #e0c377;
        --rd-primary-dark: #a3822f;
        --rd-dark: #171512;
        --rd-ink: #24211d;
        --rd-body: #4b473f;
        --rd-muted: #746e62;
        --rd-cream: #fbf8f2;
        --rd-line: rgba(23,21,18,0.08);
    }

    .rd-intro, .rd-intro *,
    .rd-venues, .rd-venues *,
    .rd-dishes, .rd-dishes *,
    .rd-chef, .rd-chef *,
    .rd-menu, .rd-menu *,
    .rd-offers, .rd-offers *,
    .rd-reviews, .rd-reviews *,
    .rd-reserve, .rd-reserve * {
        font-family: 'Poppins', sans-serif;
        box-sizing: border-box;
    }

    .rd-intro h2, .rd-venues h2, .rd-dishes h2,
    .rd-chef h2, .rd-menu h2, .rd-offers h2,
    .rd-reviews h2, .rd-reserve h2 {
        font-family: 'Playfair Display', serif;
    }

    .page-title .page-sub-text {
        color: #fff;
        opacity: 0.92;
        margin-top: 10px;
        font-size: 16px;
    }

    .rd-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--rd-primary-dark) !important;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        font-size: 12.5px;
        margin-bottom: 14px;
    }

    .rd-eyebrow::before,
    .rd-eyebrow::after {
        content: "";
        width: 22px;
        height: 1px;
        background: var(--rd-primary);
        display: inline-block;
    }

    .rd-eyebrow-light {
        color: var(--rd-primary-light) !important;
    }

    .rd-eyebrow-light::before,
    .rd-eyebrow-light::after {
        background: var(--rd-primary-light);
    }

    .rd-section-head {
        margin-bottom: 46px;
    }

    .rd-section-head h2 {
        font-size: 32px;
        font-weight: 700;
        color: var(--rd-dark) !important;
    }

    /* Intro */
    .rd-intro {
        padding: 70px 0 30px;
        text-align: center;
        background: linear-gradient(180deg, var(--rd-cream) 0%, #ffffff 100%);
    }

    .rd-intro h2 {
        font-size: 36px;
        font-weight: 700;
        color: var(--rd-dark) !important;
        margin-bottom: 16px;
    }

    .rd-intro p {
        max-width: 720px;
        margin: 0 auto;
        color: var(--rd-body) !important;
        line-height: 1.9;
        font-size: 15.5px;
    }

    /* Venue grid — bento style */
    .rd-venues {
        padding: 50px 0 90px;
        background: #fff;
    }

    .rd-venue-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-template-rows: repeat(2, 220px);
        gap: 18px;
    }

    .rd-venue-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        grid-column: span 2;
    }

    .rd-venue-large {
        grid-column: span 2;
        grid-row: span 2;
    }

    .rd-venue-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.6s ease;
    }

    .rd-venue-card:hover img {
        transform: scale(1.08);
    }

    .rd-venue-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 22px;
        background: linear-gradient(
            to top,
            rgba(23,21,18,0.88) 0%,
            rgba(23,21,18,0.15) 60%,
            rgba(23,21,18,0) 80%
        );
    }

    .rd-venue-tag {
        display: inline-block;
        color: var(--rd-primary-light) !important;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .rd-venue-overlay h3 {
        color: #fff !important;
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 6px;
        font-family: 'Playfair Display', serif;
    }

    .rd-venue-large .rd-venue-overlay h3 {
        font-size: 26px;
    }

    .rd-venue-overlay p {
        color: rgba(255,255,255,0.85) !important;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
        max-width: 320px;
    }

    /* Signature dishes */
    .rd-dishes {
        padding: 40px 0 90px;
        background: var(--rd-cream);
    }

    .rd-dish-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .rd-dish-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 26px rgba(23,21,18,0.08);
        transition: transform 0.35s ease, box-shadow 0.35s ease;
    }

    .rd-dish-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 36px rgba(23,21,18,0.14);
    }

    .rd-dish-img {
        position: relative;
    }

    .rd-dish-img::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: radial-gradient(
            circle,
            transparent 60%,
            rgba(0,0,0,0.08) 100%
        );
    }

    .rd-dish-img img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        display: block;
    }

    .rd-dish-info {
        padding: 18px 18px 22px;
        text-align: center;
    }

    .rd-dish-info h4 {
        font-size: 15px;
        font-weight: 700;
        color: var(--rd-ink) !important;
        margin-bottom: 8px;
        line-height: 1.4;
        min-height: 42px;
    }

    .rd-dish-price {
        display: inline-block;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 17px;
        color: var(--rd-primary-dark) !important;
        border-top: 1px dashed var(--rd-line);
        padding-top: 10px;
    }

    /* Meet The Chef */
    .rd-chef {
        padding: 90px 0;
        background: var(--rd-cream);
    }

    .rd-chef-grid {
        display: grid;
        grid-template-columns: 0.8fr 1fr;
        gap: 60px;
        align-items: center;
    }

    .rd-chef-image {
        position: relative;
    }

    .rd-chef-image img {
        width: 100%;
        height: 420px;
        object-fit: cover;
        border-radius: 18px;
        box-shadow: 0 20px 44px rgba(23,21,18,0.16);
    }

    .rd-chef-badge {
        position: absolute;
        bottom: -20px;
        right: -20px;
        background: var(--rd-dark);
        color: #fff;
        padding: 18px 22px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 14px 28px rgba(0,0,0,0.25);
    }

    .rd-chef-badge span {
        display: block;
        font-size: 22px;
        font-weight: 800;
        color: var(--rd-primary-light) !important;
    }

    .rd-chef-badge small {
        font-size: 10px;
        color: #d9d4c8 !important;
        letter-spacing: 0.4px;
    }

    .rd-chef-text h2 {
        font-size: 32px;
        font-weight: 700;
        color: var(--rd-dark) !important;
        margin-bottom: 16px;
    }

    .rd-chef-text p {
        color: var(--rd-body) !important;
        font-size: 15px;
        line-height: 1.85;
        margin-bottom: 22px;
        max-width: 480px;
    }

    .rd-chef-points {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .rd-chef-points li {
        color: var(--rd-ink) !important;
        font-size: 14px;
        font-weight: 500;
        padding: 6px 0;
    }

    .rd-chef-points i {
        color: var(--rd-primary-dark);
        margin-right: 8px;
    }

    /* Menu Categories */
    .rd-menu {
        padding: 40px 0 30px;
        background: #fff;
    }

    .rd-menu-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        margin-bottom: 26px;
    }

    .rd-menu-col h4 {
        font-size: 15.5px;
        font-weight: 700;
        color: var(--rd-dark) !important;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--rd-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .rd-menu-col h4 i {
        color: var(--rd-primary-dark);
    }

    .rd-menu-items {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .rd-menu-items li {
        display: flex;
        align-items: baseline;
        gap: 6px;
        padding: 9px 0;
        font-size: 13.5px;
        color: var(--rd-body) !important;
    }

    .rd-menu-items li span:first-child {
        color: var(--rd-ink) !important;
        font-weight: 500;
    }

    .rd-menu-items li span:last-child {
        color: var(--rd-primary-dark) !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .rd-menu-items li i {
        flex: 1;
        border-bottom: 1px dotted var(--rd-line);
        margin: 0 2px;
        height: 0;
    }

    .rd-menu-note {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid var(--rd-line);
    }

    .rd-menu-note span {
        font-size: 13px;
        color: var(--rd-muted) !important;
    }

    .rd-menu-note i {
        color: var(--rd-primary-dark);
        margin-right: 6px;
    }

    /* Special Offers */
    .rd-offers {
        padding: 60px 0 90px;
        background: #fff;
    }

    .rd-offer-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .rd-offer-card {
        background: var(--rd-cream);
        border: 1px solid var(--rd-line);
        border-radius: 16px;
        padding: 32px 26px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .rd-offer-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 34px rgba(23,21,18,0.10);
        border-color: rgba(201,164,76,0.4);
    }

    .rd-offer-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: linear-gradient(
            135deg,
            var(--rd-primary-light),
            var(--rd-primary-dark)
        );
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #171512;
    }

    .rd-offer-card h4 {
        font-size: 17px;
        font-weight: 700;
        color: var(--rd-dark) !important;
        margin-bottom: 10px;
    }

    .rd-offer-card p {
        font-size: 13.5px;
        color: var(--rd-body) !important;
        line-height: 1.7;
        margin-bottom: 16px;
    }

    .rd-offer-price {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 20px;
        color: var(--rd-primary-dark) !important;
    }

    .rd-offer-price small {
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 500;
        color: var(--rd-muted) !important;
    }

    /* Guest Reviews */
    .rd-reviews {
        padding: 20px 0 90px;
        background: var(--rd-cream);
    }

    .rd-review-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .rd-review-card {
        background: #fff;
        border-radius: 16px;
        padding: 30px 26px;
        box-shadow: 0 10px 26px rgba(23,21,18,0.06);
    }

    .rd-review-stars {
        color: var(--rd-primary);
        font-size: 13px;
        margin-bottom: 14px;
    }

    .rd-review-card p {
        font-size: 13.5px;
        color: var(--rd-ink) !important;
        line-height: 1.8;
        margin-bottom: 16px;
        font-style: italic;
    }

    .rd-review-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--rd-primary-dark) !important;
    }

    /* Hours & Reservation — split panel */
    .rd-reserve {
        background: var(--rd-dark);
    }

    .rd-reserve-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .rd-hours,
    .rd-reserve-box {
        padding: 70px 6%;
    }

    .rd-hours {
        border-right: 1px solid rgba(255,255,255,0.08);
    }

    .rd-hours h2,
    .rd-reserve-box h2 {
        color: #fbf8f2 !important;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 26px;
    }

    .rd-hours-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .rd-hours-list li {
        display: flex;
        justify-content: space-between;
        padding: 14px 0;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        color: #d9d4c8 !important;
        font-size: 14.5px;
    }

    .rd-hours-list li:last-child {
        border-bottom: none;
    }

    .rd-hours-list li span:first-child {
        font-weight: 600;
        color: #fff !important;
    }

    .rd-reserve-box p {
        color: #cfc8ba !important;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 26px;
        max-width: 380px;
    }

    .rd-btn {
        display: inline-block;
        padding: 13px 34px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .rd-btn-light {
        background: linear-gradient(
            135deg,
            var(--rd-primary-light),
            var(--rd-primary-dark)
        );
        color: #171512 !important;
    }

    .rd-btn-light:hover {
        background: #fff;
        color: var(--rd-dark) !important;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .rd-venue-grid {
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(4, 200px);
        }

        .rd-venue-large {
            grid-column: span 2;
            grid-row: span 1;
        }

        .rd-venue-card {
            grid-column: span 1;
        }

        .rd-dish-row {
            grid-template-columns: repeat(2, 1fr);
        }

        .rd-chef-grid {
            grid-template-columns: 1fr;
        }

        .rd-chef-image img {
            height: 320px;
        }

        .rd-menu-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .rd-offer-row {
            grid-template-columns: 1fr;
        }

        .rd-review-row {
            grid-template-columns: 1fr;
        }

        .rd-reserve-grid {
            grid-template-columns: 1fr;
        }

        .rd-hours {
            border-right: none;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
    }

    @media (max-width: 575px) {
        .rd-venue-grid {
            grid-template-columns: 1fr;
            grid-template-rows: repeat(4, 220px);
        }

        .rd-venue-large,
        .rd-venue-card {
            grid-column: span 1;
            grid-row: span 1;
        }

        .rd-dish-row {
            grid-template-columns: 1fr;
        }

        .rd-menu-grid {
            grid-template-columns: 1fr;
        }

        .rd-hours,
        .rd-reserve-box {
            padding: 50px 24px;
        }
    }
</style>

<!-- Page Title -->
<section class="page-title"
         style="background-image: url(assets_2/images/main-slider/page-title.jpg);">
    <div class="auto-container">
        <div class="text-center">
            <h1>Restaurant &amp; Dining</h1>
            <p class="page-sub-text">Flavors that turn a meal into a memory</p>
        </div>
    </div>
</section>

<!-- Intro -->
<section class="rd-intro">
    <div class="auto-container">
        <div class="text-center">
            <span class="rd-eyebrow">Taste The Experience</span>
            <h2>Dining, Reimagined At The Resort</h2>

            <p>
                From breakfast to candlelight dinner, each of our dining venues is thoughtfully
                designed for different moods and occasions. Fresh local ingredients,
                experienced chefs, and a relaxed atmosphere come together to create
                an unforgettable dining experience.
            </p>
        </div>
    </div>
</section>

<!-- Dining Venues -->
<section class="rd-venues">
    <div class="auto-container">

        <div class="rd-section-head text-center">
            <span class="rd-eyebrow">Our Dining Venues</span>
            <h2>Four Spaces, Four Moods</h2>
        </div>

        <div class="rd-venue-grid">

            <div class="rd-venue-card rd-venue-large">
                <img src="{{ asset('assets_2/images/resource/dining-main.jpg') }}"
                     alt="The Main Restaurant">

                <div class="rd-venue-overlay">
                    <span class="rd-venue-tag">All-Day Dining</span>
                    <h3>The Main Restaurant</h3>
                    <p>
                        Buffet breakfast, à la carte lunch and dinner —
                        indoor seating with a capacity of 120+ guests.
                    </p>
                </div>
            </div>

            <div class="rd-venue-card">
                <img src="{{ asset('assets_2/images/resource/dining-rooftop.jpg') }}"
                     alt="Rooftop Café">

                <div class="rd-venue-overlay">
                    <span class="rd-venue-tag">Evening</span>
                    <h3>Rooftop Café</h3>
                    <p>
                        Enjoy stunning sunset views, light bites,
                        and a refreshing coffee and tea selection.
                    </p>
                </div>
            </div>

            <div class="rd-venue-card">
                <img src="{{ asset('assets_2/images/resource/dining-poolside.jpg') }}"
                     alt="Poolside Bar & Grill">

                <div class="rd-venue-overlay">
                    <span class="rd-venue-tag">Casual</span>
                    <h3>Poolside Bar &amp; Grill</h3>
                    <p>
                        Grilled specialties and refreshing mocktails
                        served in a relaxed poolside atmosphere.
                    </p>
                </div>
            </div>

            <div class="rd-venue-card">
                <img src="{{ asset('assets_2/images/resource/dining-private.jpg') }}"
                     alt="Private Dining Room">

                <div class="rd-venue-overlay">
                    <span class="rd-venue-tag">Exclusive</span>
                    <h3>Private Dining Room</h3>
                    <p>
                        Personalized dining setups for family gatherings,
                        business dinners, and special occasions.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Signature Dishes -->
<section class="rd-dishes">
    <div class="auto-container">

        <div class="rd-section-head text-center">
            <span class="rd-eyebrow">Chef's Signature</span>
            <h2>Dishes Worth Coming Back For</h2>
        </div>

        <div class="rd-dish-row">

            <div class="rd-dish-card">
                <div class="rd-dish-img">
                    <img src="{{ asset('assets_2/images/resource/dish-biryani.jpg') }}"
                         alt="Resort Special Mutton Biryani">
                </div>

                <div class="rd-dish-info">
                    <h4>Resort Special Mutton Biryani</h4>
                    <span class="rd-dish-price">৳ 450</span>
                </div>
            </div>

            <div class="rd-dish-card">
                <div class="rd-dish-img">
                    <img src="{{ asset('assets_2/images/resource/dish-grilledfish.jpg') }}"
                         alt="Herb Grilled River Fish">
                </div>

                <div class="rd-dish-info">
                    <h4>Herb Grilled River Fish</h4>
                    <span class="rd-dish-price">৳ 520</span>
                </div>
            </div>

            <div class="rd-dish-card">
                <div class="rd-dish-img">
                    <img src="{{ asset('assets_2/images/resource/dish-kabab.jpg') }}"
                         alt="Charcoal Mixed Kabab Platter">
                </div>

                <div class="rd-dish-info">
                    <h4>Charcoal Mixed Kabab Platter</h4>
                    <span class="rd-dish-price">৳ 650</span>
                </div>
            </div>

            <div class="rd-dish-card">
                <div class="rd-dish-img">
                    <img src="{{ asset('assets_2/images/resource/dish-dessert.jpg') }}"
                         alt="Caramel Mishti Doi Delight">
                </div>

                <div class="rd-dish-info">
                    <h4>Caramel Mishti Doi Delight</h4>
                    <span class="rd-dish-price">৳ 220</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Meet The Chef -->
<section class="rd-chef">
    <div class="auto-container">

        <div class="rd-chef-grid">

            <div class="rd-chef-image">
                <img src="{{ asset('assets_2/images/resource/chef-portrait.jpg') }}"
                     alt="Executive Chef">

                <div class="rd-chef-badge">
                    <span>12+</span>
                    <small>Years Experience</small>
                </div>
            </div>

            <div class="rd-chef-text">
                <span class="rd-eyebrow">Meet The Chef</span>

                <h2>Crafted By Our Executive Chef</h2>

                <p>
                    Our Executive Chef and his team craft every dish by blending
                    authentic local flavors with international culinary techniques.
                    Using fresh ingredients sourced from the local market,
                    our menu is freshly prepared every day.
                </p>

                <ul class="rd-chef-points">
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Fresh, Locally-Sourced Ingredients
                    </li>

                    <li>
                        <i class="fas fa-check-circle"></i>
                        Bangladeshi &amp; Continental Cuisine
                    </li>

                    <li>
                        <i class="fas fa-check-circle"></i>
                        Custom Menu On Request
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- Menu Categories -->
<section class="rd-menu">
    <div class="auto-container">

        <div class="rd-section-head text-center">
            <span class="rd-eyebrow">Explore The Menu</span>
            <h2>A Taste Of What We Serve</h2>
        </div>

        <div class="rd-menu-grid">

            <div class="rd-menu-col">
                <h4>
                    <i class="fas fa-leaf"></i>
                    Appetizers
                </h4>

                <ul class="rd-menu-items">
                    <li>
                        <span>Vegetable Spring Rolls</span>
                        <i></i>
                        <span>৳ 180</span>
                    </li>

                    <li>
                        <span>Chicken Satay Skewers</span>
                        <i></i>
                        <span>৳ 250</span>
                    </li>

                    <li>
                        <span>Prawn Cocktail</span>
                        <i></i>
                        <span>৳ 320</span>
                    </li>

                    <li>
                        <span>Soup Of The Day</span>
                        <i></i>
                        <span>৳ 150</span>
                    </li>
                </ul>
            </div>

            <div class="rd-menu-col">
                <h4>
                    <i class="fas fa-drumstick-bite"></i>
                    Main Course
                </h4>

                <ul class="rd-menu-items">
                    <li>
                        <span>Butter Chicken with Naan</span>
                        <i></i>
                        <span>৳ 420</span>
                    </li>

                    <li>
                        <span>Beef Bhuna</span>
                        <i></i>
                        <span>৳ 480</span>
                    </li>

                    <li>
                        <span>Grilled Vegetable Platter</span>
                        <i></i>
                        <span>৳ 340</span>
                    </li>

                    <li>
                        <span>Seafood Fried Rice</span>
                        <i></i>
                        <span>৳ 400</span>
                    </li>
                </ul>
            </div>

            <div class="rd-menu-col">
                <h4>
                    <i class="fas fa-ice-cream"></i>
                    Desserts
                </h4>

                <ul class="rd-menu-items">
                    <li>
                        <span>Chocolate Lava Cake</span>
                        <i></i>
                        <span>৳ 260</span>
                    </li>

                    <li>
                        <span>Traditional Roshmalai</span>
                        <i></i>
                        <span>৳ 190</span>
                    </li>

                    <li>
                        <span>Fresh Fruit Platter</span>
                        <i></i>
                        <span>৳ 210</span>
                    </li>

                    <li>
                        <span>Vanilla Panna Cotta</span>
                        <i></i>
                        <span>৳ 230</span>
                    </li>
                </ul>
            </div>

            <div class="rd-menu-col">
                <h4>
                    <i class="fas fa-mug-saucer"></i>
                    Beverages
                </h4>

                <ul class="rd-menu-items">
                    <li>
                        <span>Fresh Lime Mocktail</span>
                        <i></i>
                        <span>৳ 150</span>
                    </li>

                    <li>
                        <span>Cold Coffee</span>
                        <i></i>
                        <span>৳ 180</span>
                    </li>

                    <li>
                        <span>Seasonal Fruit Juice</span>
                        <i></i>
                        <span>৳ 160</span>
                    </li>

                    <li>
                        <span>Masala Tea</span>
                        <i></i>
                        <span>৳ 90</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="rd-menu-note">
            <span>
                <i class="fas fa-circle-info"></i>
                Our full à la carte menu and group/set menu pricing are available at the venue.
                Halal-certified kitchen.
            </span>
        </div>

    </div>
</section>

<!-- Special Offers -->
<section class="rd-offers">
    <div class="auto-container">

        <div class="rd-section-head text-center">
            <span class="rd-eyebrow">Special Offers</span>
            <h2>Deals Worth Planning Around</h2>
        </div>

        <div class="rd-offer-row">

            <div class="rd-offer-card">
                <div class="rd-offer-icon">
                    <i class="fas fa-sun"></i>
                </div>

                <h4>Weekend Brunch</h4>

                <p>
                    Friday &amp; Saturday, 10:00 AM - 2:00 PM —
                    enjoy an unlimited buffet with fresh juice.
                </p>

                <span class="rd-offer-price">
                    ৳ 890 <small>/ person</small>
                </span>
            </div>

            <div class="rd-offer-card">
                <div class="rd-offer-icon">
                    <i class="fas fa-glass-cheers"></i>
                </div>

                <h4>Evening Happy Hour</h4>

                <p>
                    4:00 PM - 7:00 PM —
                    enjoy 20% off on mocktails and snacks.
                </p>

                <span class="rd-offer-price">
                    20% <small>off</small>
                </span>
            </div>

            <div class="rd-offer-card">
                <div class="rd-offer-icon">
                    <i class="fas fa-child"></i>
                </div>

                <h4>Kids Eat Free</h4>

                <p>
                    Children under 12 dine free when included
                    with a family package.
                </p>

                <span class="rd-offer-price">
                    Free <small>under 12</small>
                </span>
            </div>

        </div>
    </div>
</section>

<!-- Guest Reviews -->
<section class="rd-reviews">
    <div class="auto-container">

        <div class="rd-section-head text-center">
            <span class="rd-eyebrow">Guest Reviews</span>
            <h2>What Our Diners Say</h2>
        </div>

        <div class="rd-review-row">

            <div class="rd-review-card">
                <div class="rd-review-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>

                <p>
                    "Having dinner at the rooftop café while watching
                    the sunset was an amazing experience for the whole family."
                </p>

                <span class="rd-review-name">— Farhana R.</span>
            </div>

            <div class="rd-review-card">
                <div class="rd-review-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>

                <p>
                    "The biryani is one of the best resort dishes
                    I have ever had. The service was also very prompt."
                </p>

                <span class="rd-review-name">— Tanvir A.</span>
            </div>

            <div class="rd-review-card">
                <div class="rd-review-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>

                <p>
                    "We had an office dinner in the private dining room —
                    both the presentation and ambiance were top-notch."
                </p>

                <span class="rd-review-name">— Nusrat J.</span>
            </div>

        </div>
    </div>
</section>

<!-- Hours & Reservation -->
<section class="rd-reserve">
    <div class="auto-container">

        <div class="rd-reserve-grid">

            <div class="rd-hours">
                <span class="rd-eyebrow rd-eyebrow-light">
                    Opening Hours
                </span>

                <h2>When We're Open</h2>

                <ul class="rd-hours-list">
                    <li>
                        <span>Breakfast</span>
                        <span>7:00 AM – 10:30 AM</span>
                    </li>

                    <li>
                        <span>Lunch</span>
                        <span>12:30 PM – 3:30 PM</span>
                    </li>

                    <li>
                        <span>Evening Café</span>
                        <span>4:00 PM – 7:00 PM</span>
                    </li>

                    <li>
                        <span>Dinner</span>
                        <span>7:30 PM – 11:00 PM</span>
                    </li>
                </ul>
            </div>

            <div class="rd-reserve-box">
                <span class="rd-eyebrow rd-eyebrow-light">
                    Reserve A Table
                </span>

                <h2>Book Your Dining Experience</h2>

                <p>
                    For group dinners, special occasions, or private dining,
                    we recommend making a reservation in advance.
                </p>

                <a href="#" class="rd-btn rd-btn-light">
                    Reserve Now
                </a>
            </div>

        </div>
    </div>
</section>

@endsection