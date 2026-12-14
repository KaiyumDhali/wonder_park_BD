```blade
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
    .rd-reserve, .rd-reserve * {
        font-family: 'Poppins', sans-serif;
        box-sizing: border-box;
    }

    .rd-intro h2, .rd-venues h2, .rd-dishes h2, .rd-reserve h2 {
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

    .rd-eyebrow::before, .rd-eyebrow::after {
        content: "";
        width: 22px;
        height: 1px;
        background: var(--rd-primary);
        display: inline-block;
    }

    .rd-eyebrow-light {
        color: var(--rd-primary-light) !important;
    }

    .rd-eyebrow-light::before, .rd-eyebrow-light::after {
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

    /* Hours & Reservation — split panel */
    .rd-reserve {
        background: var(--rd-dark);
    }

    .rd-reserve-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .rd-hours, .rd-reserve-box {
        padding: 70px 6%;
    }

    .rd-hours {
        border-right: 1px solid rgba(255,255,255,0.08);
    }

    .rd-hours h2, .rd-reserve-box h2 {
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

        .rd-hours,
        .rd-reserve-box {
            padding: 50px 24px;
        }
    }
</style>

<!-- Page Title -->
<section class="page-title" style="background-image: url(assets_2/images/main-slider/page-title.jpg);">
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
                From breakfast to candlelight dinner — each of our dining venues
                has been thoughtfully designed with a different mood and occasion
                in mind. Fresh local ingredients, experienced chefs, and a relaxed
                atmosphere come together to create an exceptional dining experience.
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
                <img
                    src="{{ asset('assets_2/images/resource/dining-main.jpg') }}"
                    alt="The Main Restaurant"
                >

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
                <img
                    src="{{ asset('assets_2/images/resource/dining-rooftop.jpg') }}"
                    alt="Rooftop Café"
                >

                <div class="rd-venue-overlay">
                    <span class="rd-venue-tag">Evening</span>
                    <h3>Rooftop Café</h3>
                    <p>
                        Enjoy beautiful sunset views with light bites
                        and a selection of coffee and tea.
                    </p>
                </div>
            </div>

            <div class="rd-venue-card">
                <img
                    src="{{ asset('assets_2/images/resource/dining-poolside.jpg') }}"
                    alt="Poolside Bar & Grill"
                >

                <div class="rd-venue-overlay">
                    <span class="rd-venue-tag">Casual</span>
                    <h3>Poolside Bar &amp; Grill</h3>
                    <p>
                        Grilled specialties and refreshing mocktails
                        in a relaxed poolside setting.
                    </p>
                </div>
            </div>

            <div class="rd-venue-card">
                <img
                    src="{{ asset('assets_2/images/resource/dining-private.jpg') }}"
                    alt="Private Dining Room"
                >

                <div class="rd-venue-overlay">
                    <span class="rd-venue-tag">Exclusive</span>
                    <h3>Private Dining Room</h3>
                    <p>
                        Personalized setups for family gatherings,
                        celebrations, and business dinners.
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
                    <img
                        src="{{ asset('assets_2/images/resource/dish-biryani.jpg') }}"
                        alt="Resort Special Mutton Biryani"
                    >
                </div>

                <div class="rd-dish-info">
                    <h4>Resort Special Mutton Biryani</h4>
                    <span class="rd-dish-price">৳ 450</span>
                </div>
            </div>

            <div class="rd-dish-card">
                <div class="rd-dish-img">
                    <img
                        src="{{ asset('assets_2/images/resource/dish-grilledfish.jpg') }}"
                        alt="Herb Grilled River Fish"
                    >
                </div>

                <div class="rd-dish-info">
                    <h4>Herb Grilled River Fish</h4>
                    <span class="rd-dish-price">৳ 520</span>
                </div>
            </div>

            <div class="rd-dish-card">
                <div class="rd-dish-img">
                    <img
                        src="{{ asset('assets_2/images/resource/dish-kabab.jpg') }}"
                        alt="Charcoal Mixed Kabab Platter"
                    >
                </div>

                <div class="rd-dish-info">
                    <h4>Charcoal Mixed Kabab Platter</h4>
                    <span class="rd-dish-price">৳ 650</span>
                </div>
            </div>

            <div class="rd-dish-card">
                <div class="rd-dish-img">
                    <img
                        src="{{ asset('assets_2/images/resource/dish-dessert.jpg') }}"
                        alt="Caramel Mishti Doi Delight"
                    >
                </div>

                <div class="rd-dish-info">
                    <h4>Caramel Mishti Doi Delight</h4>
                    <span class="rd-dish-price">৳ 220</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Hours & Reservation -->
<section class="rd-reserve">
    <div class="auto-container">

        <div class="rd-reserve-grid">

            <div class="rd-hours">
                <span class="rd-eyebrow rd-eyebrow-light">Opening Hours</span>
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
                <span class="rd-eyebrow rd-eyebrow-light">Reserve A Table</span>
                <h2>Book Your Dining Experience</h2>

                <p>
                    For group dinners, special occasions, or private dining,
                    we recommend making your reservation in advance.
                </p>

                <a href="#" class="rd-btn rd-btn-light">
                    Reserve Now
                </a>
            </div>

        </div>
    </div>
</section>

@endsection
```
