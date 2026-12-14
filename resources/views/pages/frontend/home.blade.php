@extends('pages.frontend.layouts.app')

@section('content')
    <style>
        /* =====================================================
           DESIGN TOKENS (ekjay change korle shob jaygay change hobe)
        ===================================================== */
        :root {
            --brand-red: #DA3C3C;
            --brand-red-dark: #b92b2b;
            --brand-red-soft: rgba(218, 60, 60, .10);
            --brand-red-on-dark: #ff6b6b;
            --brand-navy: #0e2a4e;
            --brand-maroon: #6d0f0f;
            --white: #fff;

            --radius-field: 12px;
            --radius-box: 18px;
            --field-height: 55px;
            --icon-badge-size: 64px;
            --icon-badge-font: 26px;
        }

        /* =====================================================
           ROOM FILTER TABS
        ===================================================== */
        .filter-tabs li {
            color: #fff;
        }

        /* =====================================================
           BANNER TEXT
        ===================================================== */
        .highlight-text {
            font-size: 28px;
            font-weight: 700;
            color: #fff;
            position: relative;
            display: inline-block;
            letter-spacing: 2px;
        }

        /* animated underline */
        .highlight-text::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0;
            height: 4px;
            background: #ff2600;
            animation: underlineMove 2s infinite;
        }

        /* glow text */
        .highlight-text {
            animation: textGlow 2s infinite alternate;
        }

        @keyframes underlineMove {
            0% { width: 0; }
            50% { width: 100%; }
            100% { width: 0; }
        }

        @keyframes textGlow {
            from { text-shadow: 0 0 5px rgba(255, 0, 0, 0.5); }
            to { text-shadow: 0 0 20px rgb(255, 0, 0); }
        }

        .banner-section .content-box {
            position: relative;
            padding: 1px 15px 10px;
            min-height: 900px;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }

        /* =====================================================
           BOOKING BOX (View Type / Check In / Check Out / Button)
        ===================================================== */
        .stable-booking-wrapper {
            position: absolute;
            bottom: 40px; /* আগে -45 ছিল, এখন উপরে উঠে যাবে */
            width: 100%;
            z-index: 999;
        }

        /* Make select same height & look as input */
        .booking-input[type="date"],
        .booking-input select,
        select.booking-input {
            height: var(--field-height) !important;
            line-height: var(--field-height);
            padding-top: 0;
            padding-bottom: 0;
        }

        /* Remove default arrow spacing issue */
        select.booking-input {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        .stable-booking-box {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 25px 30px;
            border-radius: var(--radius-box);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        /* Input + Select same design */
        .booking-input {
            width: 100%;
            height: var(--field-height);
            border-radius: var(--radius-field);
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            padding: 10px 15px;
            font-weight: 500;
        }

        /* Same text size in select and date fields */
        .stable-booking-box .booking-input {
            font-size: 16px;
        }

        /* Force label to stay on top */
        .stable-booking-box label {
            display: block; /* inline না, block হবে */
            width: 100%;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .booking-input:focus {
            outline: none;
            border-color: var(--brand-red);
            box-shadow: 0 0 10px rgba(218, 60, 60, 0.4);
        }

        .booking-input option {
            color: #000;
        }

        /* Select: clear white arrow */
        select.booking-input {
            padding-right: 44px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 6l5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 14px;
        }

        /* Date: white calendar icon */
        .stable-booking-box input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            opacity: .9;
            cursor: pointer;
        }

        /* Button */
        .booking-btn {
            height: var(--field-height);
            background: linear-gradient(45deg, var(--brand-red), var(--brand-red-dark));
            color: #fff;
            font-weight: 600;
            border-radius: var(--radius-field);
            border: none;
            transition: 0.3s ease;
        }

        .booking-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        /* Proper alignment */
        .stable-booking-box .row {
            align-items: end;
        }

        /* Mobile Fix */
        @media (max-width: 991px) {
            .stable-booking-wrapper {
                position: relative;
                bottom: 0;
                margin-top: 30px;
            }

            .stable-booking-box {
                background: rgba(14, 42, 78, 0.95);
                padding: 20px;
            }
        }

        /* =====================================================
           STANDARD ICON SYSTEM
           Rule: shob icon Font Awesome Solid (fas), brand red
        ===================================================== */

        /* --- Banner: play button (white circle, red icon, centered) --- */
        .banner-section .video-box .video-btn a.play-now {
            display: flex !important;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            padding: 0;
            line-height: 1 !important;
            text-align: center;
            color: var(--brand-red);
        }

        .banner-section .video-box .video-btn a.play-now i {
            position: static !important;
            display: block;
            margin: 0 0 0 4px !important; /* triangle-er optical centering */
            padding: 0;
            font-size: 22px;
            line-height: 1 !important;
            color: var(--brand-red) !important;
            transform: none !important;
        }

        /* --- Banner: play button ar "Adventure" label alada rakha --- */
        .banner-section .video-box {
            --play-size: 70px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
        }

        .banner-section .video-box .video-btn {
            position: relative;
            width: var(--play-size);
            height: var(--play-size);
            margin: 0 0 20px; /* ripple ring-er jonno niche jayga */
            flex-shrink: 0;
        }

        .banner-section .video-box .video-btn a.play-now {
            position: relative !important;
            top: auto;
            left: auto;
            width: var(--play-size) !important;
            height: var(--play-size) !important;
            box-sizing: border-box;
        }

        .banner-section .video-box > span {
            position: static !important;
            margin-top: 0 !important;
            text-align: center;
            line-height: 1.2;
        }

.banner-slider-nav {
    position: relative;
    z-index: 1000; /* booking wrapper-এর চেয়ে বেশি রাখুন */
}

.banner-slider-nav .banner-slider-control {
    cursor: pointer;
    pointer-events: auto;
}

        .banner-slider-nav .banner-slider-control span {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            line-height: 1;
        }

        .banner-slider-nav .banner-slider-control span i {
            display: block;
            margin: 0;
            padding: 0;
            font-size: 26px;
            line-height: 1;
        }

        /* --- Amenities: same size round badge --- */
        .amenities-section .amenities-block .inner-box .icon {
            display: inline-flex;
            vertical-align: top;
            align-items: center;
            justify-content: center;
            width: var(--icon-badge-size);
            height: var(--icon-badge-size);
            margin: 0 0 18px;
            border-radius: 50%;
            background: var(--brand-red-soft);
            color: var(--brand-red);
            font-size: var(--icon-badge-font);
            line-height: 1;
            transition: .3s ease;
        }

        .amenities-section .amenities-block .inner-box .icon i {
            margin: 0;
            font-size: inherit;
            color: inherit;
            line-height: 1;
        }

        .amenities-section .amenities-block .inner-box:hover .icon {
            background: var(--brand-red);
            color: #fff;
            transform: translateY(-3px);
        }

        /* --- Room card: guests icon --- */
        .room-section .room-block-two .icon-list ul li i {
            color: var(--brand-red-on-dark);
            font-size: 16px;
            margin-right: 8px;
        }

        /* --- Buttons: same arrow everywhere --- */
        .theme-btn .btn-arrow {
            font-size: .85em;
            margin-left: 8px;
        }
    </style>

    <!-- Banner Section -->
    <section class="banner-section">
        <div class="swiper-container banner-slider">
            <div class="swiper-wrapper">

                <!-- Slide Item 1 -->
                <div class="swiper-slide"
                    style="
                background-image: url(storage/{{ $sliders[0]->slider_image }});
              ">
                    <div class="content-outer">
                        <div class="content-box">
                            <div class="container">
                                <div class="row align-items-center">
                                    <!-- Left Content -->
                                    <div class="col-lg-8">
                                        <div class="inner">
                                            <h1 class="banner-title">
                                                Narsingdi's Best <br />
                                                Nature Resort
                                            </h1>
                                            <div class="text">
                                                Experience the perfect escape where nature, comfort and unforgettable moments come together.
                                                At Wonder Park & Eco Resort, <br />
                                                enjoy a refreshing retreat with warm hospitality and exceptional service.
                                            </div>
                                            <div class="text pt-5 highlight-text">
                                                Make Your Reservation Now
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Video -->
                                    <div class="col-lg-2 text-lg-end text-center mt-4 mt-lg-0">

                                    </div>
                                    <div class="col-lg-2 text-lg-end text-center mt-4 mt-lg-0">
                                        <div class="video-box">
                                            <div class="video-btn">
                                                <a href="https://www.youtube.com/watch?v=SHnVt0jq27g&t=6s"
                                                    class="overlay-link play-now ripple" data-caption="" data-fancybox=""
                                                    tabindex="0">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>
                                            <span class="d-block mt-2 text-white">Adventure</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide Item 2 -->
                <div class="swiper-slide"
                    style="
                background-image: url(storage/{{ $sliders[1]->slider_image }});">
                    <div class="content-outer">
                        <div class="content-box">
                            <div class="container">
                                <div class="row align-items-center">
                                    <!-- Left Content -->
                                    <div class="col-lg-8">
                                        <div class="inner">
                                            <h1 class="banner-title">
                                                The Bridges At <br />
                                                Corbet Crossing
                                            </h1>
                                            <div class="text">
                                                Experience the perfect escape where nature, comfort and unforgettable moments come together.
                                                At Wonder Park & Eco Resort, <br />
                                                enjoy a refreshing retreat with warm hospitality and exceptional service.
                                            </div>
                                            <div class="text pt-5 highlight-text">
                                                Make Your Reservation Now
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Video -->
                                    <div class="col-lg-2 text-lg-end text-center mt-4 mt-lg-0">

                                    </div>
                                    <div class="col-lg-2 text-lg-end text-center mt-4 mt-lg-0">
                                        <div class="video-box">
                                            <div class="video-btn">
                                                <a href="https://www.youtube.com/watch?v=SHnVt0jq27g&t=6s"
                                                    class="overlay-link play-now ripple" data-caption="" data-fancybox=""
                                                    tabindex="0">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>
                                            <span class="d-block mt-2 text-white">Adventure</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide Item 3 -->
                <div class="swiper-slide"
                    style="
                background-image: url(storage/{{ $sliders[2]->slider_image }});
              ">
                    <div class="content-outer">
                        <div class="content-box">
                            <div class="container">
                                <div class="row align-items-center">
                                    <!-- Left Content -->
                                    <div class="col-lg-8">
                                        <div class="inner">
                                            <h1 class="banner-title">
                                                The Creeks Of <br />
                                                Luxury In Nature
                                            </h1>
                                            <div class="text">
                                                Experience the perfect escape where nature, comfort and unforgettable moments come together.
                                                At Wonder Park & Eco Resort, <br />
                                                enjoy a refreshing retreat with warm hospitality and exceptional service.
                                            </div>
                                            <div class="text pt-5 highlight-text">
                                                Make Your Reservation Now
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Video -->
                                    <div class="col-lg-2 text-lg-end text-center mt-4 mt-lg-0">

                                    </div>
                                    <div class="col-lg-2 text-lg-end text-center mt-4 mt-lg-0">
                                        <div class="video-box">
                                            <div class="video-btn">
                                                <a href="https://www.youtube.com/watch?v=SHnVt0jq27g&t=6s"
                                                    class="overlay-link play-now ripple" data-caption="" data-fancybox=""
                                                    tabindex="0">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>
                                            <span class="d-block mt-2 text-white">Adventure</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-slider-nav style-three">
            <div class="banner-slider-control banner-slider-button-prev">
                <span><i class="fas fa-angle-right"></i></span>
            </div>
            <div class="banner-slider-control banner-slider-button-next">
                <span><i class="fas fa-angle-right"></i></span>
            </div>
        </div>

        <!-- Stable Booking Box -->
        <div class="stable-booking-wrapper">
            <div class="auto-container">
                <div class="stable-booking-box">
                    <form action="{{ route('frontend.check_availability') }}" method="GET">
                        <div class="row align-items-center">

                            <!-- View Type -->
                            <div class="col-lg-3 col-md-6 mb-3">
                                <label for="view_type">View Type</label>
                                <select name="view_type" id="view_type" class="form-control booking-input" required>
                                    <option value="">Select Room/Spot</option>
                                    <option value="room" {{ request('view_type')=='room' ? 'selected' : '' }}>Rooms</option>
                                    <option value="zone" {{ request('view_type')=='zone' ? 'selected' : '' }}>Picnic Spots</option>
                                </select>
                            </div>

                            <!-- Check In -->
                            <div class="col-lg-3 col-md-6 mb-3">
                                <label for="check_in">Check In</label>
                                <input type="date"
                                       name="check_in"
                                       id="check_in"
                                       class="form-control booking-input"
                                       required>
                            </div>

                            <!-- Check Out -->
                            <div class="col-lg-3 col-md-6 mb-3">
                                <label for="check_out">Check Out</label>
                                <input type="date"
                                       name="check_out"
                                       id="check_out"
                                       class="form-control booking-input"
                                       required>
                            </div>

                            <!-- Button -->
                            <div class="col-lg-3 col-md-12 mt-3">
                                <button type="submit" class="btn booking-btn w-100 text-white">
                                    Check Availability
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- End Bnner Section -->

    <!-- Check availability -->
    {{-- <div class="check-availability">
        <div class="auto-container">
            <form class="form border-shape-top">
                <div class="left-side">
                    <ul>
                        <li>
                            <p>check in</p>
                            <input type="text" placeholder="Sep 16, 2021" class="datepicker" />
                        </li>
                        <li>
                            <p>check out</p>
                            <input type="text" placeholder="Sep 16, 2021" class="datepicker" />
                        </li>
                        <li>
                            <p>Room</p>
                            <select>
                                <option data-display="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                            </select>
                        </li>
                        <li>
                            <p>Adults</p>
                            <select>
                                <option data-display="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                            </select>
                        </li>
                        <li>
                            <p>Children</p>
                            <select>
                                <option data-display="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                            </select>
                        </li>
                    </ul>
                </div>
                <div class="right-side">
                    <button type="submit">
                        check <br />
                        availability
                    </button>
                </div>
            </form>
        </div>
    </div> --}}

    <!-- About Us -->
    <section class="about-us-section light-bg mx-60 border-shape-top">
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="content-block">
                        <div class="title-box">
                            <div class="sub-title">about us</div>
                            <h2 class="sec-title">
                                We Invite guests to <br />
                                celebrate life
                            </h2>
                        </div>
                        <div class="text" style="text-align: justify;">
                            Welcome to Wonder Park & Eco Resort — a perfect blend of excitement, nature, and relaxation.
                            From thrilling rides and adventurous activities to the serene beauty of our eco-friendly resort,
                            every moment here is crafted to create unforgettable memories for you and your loved ones.
                            Whether you're seeking fun, leisure, or a peaceful escape, we have something special for
                            everyone.
                        </div>
                        <div class="text" style="text-align: justify;">
                            Experience exclusive privileges and personalized services every time you visit,
                            making your stay at Wonder Park & Eco Resort truly magical.
                        </div>


                        {{-- <div class="signature">
                            <img src="assets_2/images/resource/image-4.png" alt="" />
                        </div> --}}


                        <div class="link-btn">
                            <a href="{{ route('frontend.about') }}" class="theme-btn btn-style-two btn-lg"><span>discover
                                    more <i class="fas fa-arrow-right btn-arrow"></i></span></a>
                        </div>
                        <div class="award" data-parallax='{"x": 20}'>
                            <div class="icon">
                                <img src="assets_2/images/icons/icon-1.png" alt="" />
                            </div>
                            <h4>
                                awarded <br />
                                Resort
                            </h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="image img_hover_3">
                        {{-- <img src="assets_2/images/resource/image-1.jpg" alt="" /> --}}
                        <img src="{{ asset('storage/images/home/Untitled-1.jpg') }}" alt="" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- amenities -->
    <section class="amenities-section light-bg mx-60 border-shape-bottom">
        <div class="auto-container">
            <div class="title-box text-center">
                <div class="sub-title">Amenities</div>
                <h2 class="sec-title">Everything You Need for Fun & Relaxation</h2>
            </div>

            <div class="row">

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-ticket-alt"></i></div>
                        <h1>Amusement Rides</h1>
                        <div class="text">
                            Enjoy thrilling rides for all ages and make every moment unforgettable.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-child"></i></div>
                        <h1>Kids Play Zone</h1>
                        <div class="text">
                            A safe and fun area designed for kids to play, explore, and enjoy.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-ship"></i></div>
                        <h1>Boating</h1>
                        <div class="text">
                            Experience peaceful boating on our scenic water spots surrounded by nature.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-hotel"></i></div>
                        <h1>Resort Stay</h1>
                        <div class="text">
                            Relax in our luxurious and eco-friendly resort accommodations.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-swimming-pool"></i></div>
                        <h1>Water Slides & Pool</h1>
                        <div class="text">
                            Splash into fun with exciting water slides and our refreshing pool.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-tree"></i></div>
                        <h1>Picnic Spot</h1>
                        <div class="text">
                            Perfect spots for family picnics and outdoor gatherings amidst nature.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-hiking"></i></div>
                        <h1>Nature Trails</h1>
                        <div class="text">
                            Explore scenic walking paths and connect with the beauty of nature.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-music"></i></div>
                        <h1>Live Cultural Events</h1>
                        <div class="text">
                            Enjoy traditional performances and cultural shows during your visit.
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 amenities-block">
                    <div class="inner-box">
                        <div class="icon"><i class="fas fa-fire"></i></div>
                        <h1>BBQ & Bonfire Nights</h1>
                        <div class="text">
                            Spend cozy evenings with delicious BBQ and warm bonfire experiences.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- room section -->
    <section class="room-section">
        <div class="auto-container">
            <div class="top-content">
                <div class="title-box text-light">
                    <div class="sub-title">Accomodation</div>
                    <h2 class="sec-title">Room / Suits</h2>
                </div>

            </div>

            <!-- Filter -->
            <div class="filters style-two">
                <ul class="filter-tabs filter-btns" style="color: white;">
                    <li class="filter active" data-role="button" data-filter=".all">All</li>
                    @foreach ($rooms->pluck('room_type')->unique('id') as $room_type)
                        @if ($room_type)
                            <li class="filter" data-role="button" data-filter=".cat-{{ $room_type->id }}">
                                {{ $room_type->type_name }}
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- Sortable Gallery -->
            <div class="sortable-masonry">
                <div class="items-container row">
                    @forelse($rooms as $room)
                        <div class="col-lg-6 room-block-two masonry-item all cat-{{ $room->roomtype_id }}">
                            <div class="inner-box">
                                <div class="image">
                                    <img src="{{ asset('storage/' . $room->thumbnail_image) }}"
                                        alt="{{ $room->room_type->type_name }}">
                                    {{-- ৳ --}}
                                    <div class="text px-1">BDT {{ number_format($room->price_per_night, 2) }} / Night
                                    </div>
                                </div>
                                <h3>
                                    <a style="color: white;" href="{{ route('frontend.room_details', $room->id) }}">
                                        {{ $room->room_type->type_name }} - {{ $room->room_number }}
                                    </a>
                                </h3>
                                <div class="icon-list">
                                    <ul>
                                        <li style="color: white;"><i class="fas fa-users"></i>{{ $room->capacity }}
                                            Guests</li>
                                        {{-- <li><i class="flaticon-bath-1"></i>{{ $room->floor }} Floor</li> --}}
                                    </ul>
                                </div>
                                <div class="text-two" style="color: white;">
                                    {{ Str::limit($room->description, 120, '...') }}
                                </div>
                                <div class="link-btn">
                                    <a href="{{ route('frontend.room_details', $room->id) }}"
                                        class="theme-btn btn-style-one btn-md">
                                        <span>room details <i class="fas fa-arrow-right btn-arrow"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center">No rooms available at the moment.</p>
                    @endforelse
                </div>

            </div>


        </div>
    </section>






    <!-- service section -->
    <section class="service-section light-bg mx-60 border-shape-top">
        <div class="auto-container">

            <div class="top-content">
                <div class="title-box text-light-dark">
                    <div class="sub-title">Captured Moments</div>
                    <h2 class="sec-title">Wonder Park Gallery</h2>
                </div>
            </div>

            <!--Sortable Galery-->
            <div class="sortable-masonry">
                <div class="items-container row">
                    @foreach ($gallery as $item)
                        <div class="gallery-block-four gallery-overlay masonry-item all cat-1 col-lg-4 col-md-6">
                            <div class="inner-box">
                                <div class="image">
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="">
                                </div>
                                <div class="overlay-box">
                                    <div class="overlay-inner">
                                        <div class="content">
                                            <a href="{{ asset('storage/' . $item->image) }}" class="lightbox-image link"
                                                data-fancybox="gallery">
                                                <span class="icon fas fa-eye"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>
            </div>
        </div>
    </section>



    @if ($offer)
        <!-- Cta section -->
        <section class="cta-section">
            {{-- <div class="bg-image" data-parallax='{"x": 40}'
            style="background-image: url(assets_2/images/resource/image-1.png)"></div> --}}
            <div class="bg-image" data-parallax='{"x": 40}' style="background-image: url(storage/{{ $offer->image }});">
            </div>

            <div class="offer-image">
                <img src="assets_2/images/resource/image-8.png" alt="" />
            </div>
            <div class="auto-container">
                <div class="row">
                    <div class="col-xl-5 offset-xl-7 cta-block">
                        <div class="title-box text-light">
                            <div class="sub-title">Our offer</div>
                            <h2 class="sec-title">{{ $offer->title }}</h2>
                        </div>
                        <div class="text">
                            {!! $offer->description !!}
                        </div>
                        {{-- <div class="link-btn">
                        <a href="services.php" class="theme-btn btn-style-one"><span>find out more</span></a>
                    </div> --}}
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- testimonials -->
    <section class="testimonials-section light-bg mx-60 border-shape-top">
        <div class="auto-container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="content-block" style="background-image: url(storage/images/home/client_review.jpg);">


                        <div class="title-box text-light">
                            <div class="sub-title" style="color: #0e2a4e;">Testimonials</div>
                            <h2 class="sec-title" style="color: #6d0f0f;">Clients Review</h2>
                        </div>
                        {{-- <div class="link-btn">
                            <a href="testimonials.php" class="theme-btn btn-style-one"><span>all
                                    testimonials</span></a>
                        </div> --}}
                        <div class="award" data-parallax='{"y": 20}'>
                            <img src="assets_2/images/icons/icon-1.png" alt="" />
                            <h4>
                                awarded <br />
                                restaurant
                            </h4>
                        </div>
                    </div>
                </div>



                <div class="col-lg-5">
                    <div class="theme_carousel owl-theme owl-carousel owl-dot-style-one"
                        data-options='{"loop": true, "center": false, "margin": 30, "autoheight":true, "lazyload":true, "nav": true, "dots": true, "autoplay": true, "autoplayTimeout": 6000, "smartSpeed": 1000, "responsive":{ "0" :{ "items": "1" }, "480" :{ "items" : "1" }, "600" :{ "items" : "1" }, "768" :{ "items" : "1" } , "992":{ "items" : "1" }, "1200":{ "items" : "1" }}}'>

                        <!-- Review 1 -->
                        <div class="testimonial-block">
                            <h3><span class="quote">“</span>Unforgettable Experience</h3>
                            <div class="text">
                                Wonder Park & Eco Resort is a perfect blend of adventure and relaxation.
                                The rides were thrilling, and the eco-friendly environment made us feel
                                so close to nature. A must-visit destination for families!
                            </div>
                            <div class="author-info">
                                <div class="name">Ayesha Rahman</div>
                            </div>
                        </div>

                        <!-- Review 2 -->
                        <div class="testimonial-block">
                            <h3><span class="quote">“</span>Best Weekend Getaway</h3>
                            <div class="text">
                                The water slides and boating experience were amazing! We enjoyed every moment,
                                from the BBQ nights to the live cultural events. Truly a gem in Bangladesh.
                            </div>
                            <div class="author-info">
                                <div class="name">Md. Karim</div>
                            </div>
                        </div>

                        <!-- Review 3 -->
                        <div class="testimonial-block">
                            <h3><span class="quote">“</span>Wonderful Hospitality</h3>
                            <div class="text">
                                The staff were so friendly and helpful, making our stay at the resort unforgettable.
                                The picnic spots and nature trails are perfect for a relaxing family day.
                            </div>
                            <div class="author-info">
                                <div class="name">Nusrat Jahan</div>
                            </div>
                        </div>

                    </div>
                </div>





            </div>
        </div>
    </section>




    <div class="light-bg mx-60">
        <div class="auto-container">
            <div class="boder-bottom-two"></div>
        </div>
    </div>



    <!-- news section -->
    <section class="news-section pt-0 light-bg mx-60 border-shape-bottom">
        <div class="auto-container">
            <div class="title-box text-center">
                <div class="sub-title">Wonder Park & Eco Resort</div>
                <h2 class="sec-title">News & Stories</h2>
            </div>


            <div class="row">
                @forelse($blogs as $blog)
                    <div class="col-lg-4 news-block">
                        <div class="inner-box">
                            <div class="image">
                                <a href="{{ route('frontend.blog_details', $blog->id) }}">
                                    <img src="{{ $blog->image ? asset(Storage::url($blog->image)) : asset('assets_2/images/resource/news-1.jpg') }}"
                                        alt="{{ $blog->title }}">
                                </a>
                            </div>
                            <div class="lower-content">
                                <div class="date">
                                    {{ $blog->created_at->format('d') }} <br />
                                    <span>{{ $blog->created_at->format('F') }}</span>
                                </div>
                                {{-- <div class="post-meta">Admin / Comments ({{ $blog->comments_count ?? 0 }})</div> --}}
                                <h3>
                                    <a href="{{ route('frontend.blog_details', $blog->id) }}">
                                        {{ \Illuminate\Support\Str::limit($blog->title, 50) }}
                                    </a>
                                </h3>
                                <div class="link-btn">
                                    <a href="{{ route('frontend.blog_details', $blog->id) }}"
                                        class="theme-btn btn-style-three">
                                        <span>Read More <i class="fas fa-arrow-right btn-arrow"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">No blogs available.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- BOOKING FORM SCRIPT: duita script ek jaygay merge kora, section-er bhitore --}}
   <script>
function updateCheckout() {
    const viewType = document.querySelector('select[name="view_type"]');
    const checkOut = document.querySelector('input[name="check_out"]');
    if (!viewType || !checkOut) return;

    const isZone = viewType.value === 'zone';

    if (isZone) {
        checkOut.removeAttribute('required');
        checkOut.value = '';
        checkOut.disabled = true;
        checkOut.style.opacity = '0.5';
        checkOut.placeholder = 'Not needed for Zone';
    } else {
        checkOut.setAttribute('required', 'required');
        checkOut.disabled = false;
        checkOut.style.opacity = '1';
        checkOut.placeholder = '';
    }
}

// normal change event (native select-এর জন্য)
document.addEventListener('change', function (e) {
    if (e.target.matches('select[name="view_type"], input[name="check_in"]')) {
        updateCheckout();
    }
});

// fallback: plugin-based fake dropdown হলেও ধরার জন্য, প্রতি 400ms-এ চেক করা
let lastViewTypeValue = null;
setInterval(function () {
    const viewType = document.querySelector('select[name="view_type"]');
    if (!viewType) return;
    if (viewType.value !== lastViewTypeValue) {
        lastViewTypeValue = viewType.value;
        updateCheckout();
    }
}, 400);

document.addEventListener('DOMContentLoaded', function () {
    const today = new Date().toISOString().split('T')[0];
    const checkIn  = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');

    if (checkIn)  checkIn.value  = today;
    if (checkOut) checkOut.value = today;

    updateCheckout();
});
</script>

@endsection