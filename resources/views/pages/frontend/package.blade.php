@extends('pages.frontend.layouts.app')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --pkg-primary: #c9a44c;
        --pkg-primary-light: #e0c377;
        --pkg-primary-dark: #a3822f;
        --pkg-dark: #171512;
        --pkg-ink: #24211d;
        --pkg-body: #4b473f;
        --pkg-muted: #746e62;
        --pkg-cream: #fbf8f2;
        --pkg-line: rgba(23,21,18,0.08);
    }

    .packages-intro,
    .packages-section,
    .packages-cta,
    .packages-cta * {
        font-family: 'Poppins', sans-serif;
    }
    .packages-intro h2,
    .packages-section h3,
    .packages-cta h2 {
        font-family: 'Playfair Display', serif;
    }

    /* Page Title Subtext */
    .page-title .page-sub-text {
        color: #fff;
        opacity: 0.92;
        margin-top: 10px;
        font-size: 16px;
        font-family: 'Poppins', sans-serif;
        letter-spacing: 0.3px;
    }

    /* Intro Section */
    .packages-intro {
        padding: 70px 0 25px;
        text-align: center;
        background: linear-gradient(180deg, var(--pkg-cream) 0%, #ffffff 100%);
    }
    .packages-intro .sub-title {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--pkg-primary-dark);
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        font-size: 13px;
        margin-bottom: 14px;
    }
    .packages-intro .sub-title::before,
    .packages-intro .sub-title::after {
        content: "";
        width: 24px;
        height: 1px;
        background: var(--pkg-primary);
        display: inline-block;
    }
    .packages-intro h2 {
        font-size: 38px;
        margin-bottom: 16px;
        font-weight: 700;
        color: var(--pkg-dark) !important;
        letter-spacing: 0.3px;
    }
    .packages-intro p {
        max-width: 700px;
        margin: 0 auto;
        color: var(--pkg-body) !important;
        line-height: 1.9;
        font-size: 15.5px;
    }

    /* Entrance animation */
    @keyframes pkgFadeUp {
        from { opacity: 0; transform: translateY(26px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .packages-section .col-lg-6 {
        animation: pkgFadeUp 0.7s ease both;
    }
    .packages-section .col-lg-6:nth-child(1) { animation-delay: 0.05s; }
    .packages-section .col-lg-6:nth-child(2) { animation-delay: 0.15s; }
    .packages-section .col-lg-6:nth-child(3) { animation-delay: 0.25s; }
    .packages-section .col-lg-6:nth-child(4) { animation-delay: 0.35s; }
    .packages-section .col-lg-6:nth-child(5) { animation-delay: 0.45s; }
    .packages-section .col-lg-6:nth-child(6) { animation-delay: 0.55s; }

    @keyframes pkgPulse {
        0%, 100% { box-shadow: 0 4px 14px rgba(0,0,0,0.25); }
        50% { box-shadow: 0 4px 22px rgba(201,164,76,0.55); }
    }
    .badge-ribbon {
        animation: pkgPulse 2.4s ease-in-out infinite;
    }

    /* Package Cards */
    .packages-section {
        background: #ffffff;
    }
    .packages-section .package-box {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        height: 100%;
        box-shadow: 0 10px 30px rgba(23,21,18,0.08);
        transition: all 0.4s cubic-bezier(.25,.8,.25,1);
        border: 1px solid var(--pkg-line);
    }
    .packages-section .package-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 24px 48px rgba(23,21,18,0.16);
        border-color: rgba(201,164,76,0.35);
    }
    .packages-section .image {
        position: relative;
        overflow: hidden;
    }
    .packages-section .image::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.05) 55%, rgba(0,0,0,0) 75%);
    }
    .packages-section .image img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .packages-section .package-box:hover .image img {
        transform: scale(1.08);
    }

    /* Badge Ribbon */
    .badge-ribbon {
        position: absolute;
        top: 16px;
        left: 16px;
        background: rgba(23,21,18,0.85);
        backdrop-filter: blur(4px);
        color: #fff;
        font-size: 11.5px;
        font-weight: 600;
        padding: 7px 16px;
        border-radius: 30px;
        z-index: 2;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        box-shadow: 0 4px 14px rgba(0,0,0,0.25);
    }
    .badge-ribbon.badge-love { background: rgba(122,58,90,0.9); }
    .badge-ribbon.badge-family { background: rgba(26,74,110,0.9); }
    .badge-ribbon.badge-hot { background: rgba(15,118,110,0.9); }

    /* Price Tag */
    .packages-section .price-tag {
        position: absolute;
        bottom: 16px;
        right: 16px;
        z-index: 2;
        background: linear-gradient(135deg, var(--pkg-primary-light), var(--pkg-primary-dark));
        color: #171512;
        padding: 10px 18px;
        border-radius: 12px;
        text-align: center;
        line-height: 1.25;
        box-shadow: 0 8px 20px rgba(163,130,47,0.45);
    }
    .packages-section .price-tag span {
        display: block;
        font-size: 20px;
        font-weight: 800;
        color: #171512;
    }
    .packages-section .price-tag small {
        font-size: 11px;
        font-weight: 600;
        opacity: 0.85;
        color: #2b2620;
    }

    /* Meta / Rating */
    .packages-section .post-meta ul {
        display: flex;
        align-items: center;
        justify-content: space-between;
        list-style: none;
        padding: 0;
        margin: 0 0 12px;
    }
    .packages-section .post-meta li {
        font-size: 13px;
        color: var(--pkg-muted) !important;
        font-weight: 500;
    }
    .packages-section .post-meta li i.fa-clock {
        color: var(--pkg-primary-dark);
        margin-right: 5px;
    }
    .packages-section .rating i {
        color: var(--pkg-primary);
        font-size: 13px;
        margin-left: 2px;
    }

    .packages-section .lower-content {
        padding: 22px 24px 26px;
    }
    .packages-section .lower-content h3 {
        margin-bottom: 12px;
        font-size: 22px;
        font-weight: 700;
    }
    .packages-section .lower-content h3 a {
        color: var(--pkg-dark) !important;
        transition: color 0.3s;
    }
    .packages-section .lower-content h3 a:hover {
        color: var(--pkg-primary-dark) !important;
    }
    .packages-section .blog-text {
        color: var(--pkg-body) !important;
        font-size: 14.5px;
        line-height: 1.75;
    }

    /* Features List */
    .packages-section .package-features {
        list-style: none;
        padding: 0;
        margin: 18px 0;
        border-top: 1px solid var(--pkg-line);
        padding-top: 14px;
    }
    .packages-section .package-features li {
        padding: 6px 0;
        font-size: 14px;
        color: var(--pkg-ink) !important;
        font-weight: 500;
        transition: transform 0.25s ease, color 0.25s ease;
    }
    .packages-section .package-features li:hover {
        transform: translateX(4px);
        color: var(--pkg-primary-dark) !important;
    }
    .packages-section .package-features li i {
        color: var(--pkg-primary-dark) !important;
        margin-right: 9px;
    }

    /* Book Now Button */
    .packages-section .view-all-btn {
        display: inline-block;
        background: var(--pkg-dark);
        color: #fff !important;
        padding: 11px 30px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.3px;
        transition: all 0.3s ease;
    }
    .packages-section .view-all-btn:hover {
        background: linear-gradient(135deg, var(--pkg-primary-light), var(--pkg-primary-dark));
        color: #171512 !important;
        transform: translateX(4px);
    }

    /* CTA Section */
    .packages-cta {
        padding: 80px 0;
        background: radial-gradient(circle at 20% 20%, rgba(201,164,76,0.12), transparent 45%),
                    linear-gradient(135deg, var(--pkg-dark), #26221c);
        margin-top: 20px;
    }
    .packages-cta .cta-box h2 {
        color: #fbf8f2;
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 14px;
    }
    .packages-cta .cta-box p {
        color: #cfc8ba;
        margin-bottom: 28px;
        font-size: 15px;
    }
    .packages-cta .cta-btn {
        background: linear-gradient(135deg, var(--pkg-primary-light), var(--pkg-primary-dark));
        color: #171512 !important;
        padding: 13px 38px;
        font-weight: 700;
    }
    .packages-cta .cta-btn:hover {
        background: #fff;
        color: var(--pkg-dark) !important;
    }

    @media (max-width: 767px) {
        .packages-intro h2 { font-size: 26px; }
        .packages-section .image img { height: 220px; }
        .packages-section .lower-content { padding: 18px 18px 22px; }
    }
</style>
    <!-- Page Title -->
    <section class="page-title" style="background-image: url(assets_2/images/main-slider/page-title.jpg);">
        <div class="auto-container">
            <div class="text-center">
                <h1>Packages &amp; Offers</h1>
                <p class="page-sub-text">Special deals &amp; group packages crafted just for you</p>
            </div>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="packages-intro light-bg">
        <div class="auto-container">
            <div class="text-center">
                <span class="sub-title">Exclusive Deals</span>
                <h2>Choose Your Perfect Getaway</h2>
                <p>
                    At our resort, every package is thoughtfully designed with your comfort, taste, and enjoyment in mind — 
                    whether you're traveling solo or spending quality couple time with your loved one, we have the perfect package for you.
                </p>

            </div>
        </div>
    </section>

    <!-- Packages Section -->
    <section class="packages-section light-bg mx-60 border-shape-top border-shape-bottom">
        <div class="auto-container">
            <div class="row">

                <!-- Package 1: Day Long Regular Package -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="inner-box package-box">
                        <div class="image">
                            <img src="{{ asset('assets_2/images/package/Gemini_Generated_Image_vy336ovy336ovy33.jfif') }}" alt="Day Long Regular Package">
                            <span class="badge-ribbon">Popular</span>
                            <div class="price-tag">
                                <span>৳ 2,500</span>
                                <small>Per Person</small>
                            </div>
                        </div>
                        <div class="lower-content">
                            <div class="post-meta">
                                <ul>
                                    <li><i class="fas fa-clock"></i> Full Day (9AM - 6PM)</li>
                                    <li class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></li>
                                </ul>
                            </div>
                            <h3><a href="#">Day Long Regular Package</a></h3>
                            <div class="blog-text">
                                Enjoy a relaxing day at our resort with pool/room access and a delicious set menu — perfect for friends & family outings.
                            </div>

                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> Room / Pool Access (Full Day)</li>
                                <li><i class="fas fa-check-circle"></i> Welcome Drink</li>
                                <li><i class="fas fa-check-circle"></i> Lunch (Rice, Chicken/Fish Curry, Dal, Vegetables, Salad)</li>
                                <li><i class="fas fa-check-circle"></i> Evening Snacks & Tea/Coffee</li>
                                <li><i class="fas fa-check-circle"></i> Complimentary Fruit Platter</li>
                            </ul>

                            <div class="link-btn">
                                <a href="#" class="view-all-btn"><span>Book Now</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package 2: Day Long Couple Package -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="inner-box package-box">
                        <div class="image">
                            <img src="{{ asset('assets_2/images/resource/package-couple.jpg') }}" alt="Day Long Couple Package">
                            <span class="badge-ribbon badge-love">Romantic</span>
                            <div class="price-tag">
                                <span>৳ 5,500</span>
                                <small>Per Couple</small>
                            </div>
                        </div>
                        <div class="lower-content">
                            <div class="post-meta">
                                <ul>
                                    <li><i class="fas fa-clock"></i> Full Day (9AM - 6PM)</li>
                                    <li class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></li>
                                </ul>
                            </div>
                            <h3><a href="#">Day Long Couple Package</a></h3>
                            <div class="blog-text">
                                A romantic getaway for two with private room access, candlelight lunch and premium food menu.
                            </div>

                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> Deluxe Room Access (Full Day)</li>
                                <li><i class="fas fa-check-circle"></i> Welcome Drink for Couple</li>
                                <li><i class="fas fa-check-circle"></i> Candlelight Lunch (Rice, Beef/Chicken Roast, Fish Fry, Dal, Salad, Dessert)</li>
                                <li><i class="fas fa-check-circle"></i> Evening Snacks & Tea/Coffee</li>
                                <li><i class="fas fa-check-circle"></i> Complimentary Photo Session Spot</li>
                            </ul>

                            <div class="link-btn">
                                <a href="#" class="view-all-btn"><span>Book Now</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package 3: Family Day Package -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="inner-box package-box">
                        <div class="image">
                            <img src="{{ asset('assets_2/images/resource/package-family.jpg') }}" alt="Family Day Package">
                            <span class="badge-ribbon badge-family">Family Pick</span>
                            <div class="price-tag">
                                <span>৳ 9,500</span>
                                <small>Family (4 Pax)</small>
                            </div>
                        </div>
                        <div class="lower-content">
                            <div class="post-meta">
                                <ul>
                                    <li><i class="fas fa-clock"></i> Full Day (9AM - 6PM)</li>
                                    <li class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></li>
                                </ul>
                            </div>
                            <h3><a href="#">Family Day Package</a></h3>
                            <div class="blog-text">
                                Spend a fun-filled day with your loved ones — spacious family room, kids-friendly menu and outdoor games.
                            </div>

                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> Family Room / Pool Access (4 Persons)</li>
                                <li><i class="fas fa-check-circle"></i> Welcome Drinks for All</li>
                                <li><i class="fas fa-check-circle"></i> Lunch (Rice, Chicken, Fish, Vegetables, Dal, Salad, Dessert)</li>
                                <li><i class="fas fa-check-circle"></i> Kids Special Menu</li>
                                <li><i class="fas fa-check-circle"></i> Evening Snacks & Tea/Coffee</li>
                                <li><i class="fas fa-check-circle"></i> Indoor & Outdoor Games Access</li>
                            </ul>

                            <div class="link-btn">
                                <a href="#" class="view-all-btn"><span>Book Now</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package 4: Weekend Getaway Package -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="inner-box package-box">
                        <div class="image">
                            <img src="{{ asset('assets_2/images/resource/package-weekend.jpg') }}" alt="Weekend Getaway Package">
                            <span class="badge-ribbon badge-hot">Best Seller</span>
                            <div class="price-tag">
                                <span>৳ 12,000</span>
                                <small>1 Night 2 Days / Couple</small>
                            </div>
                        </div>
                        <div class="lower-content">
                            <div class="post-meta">
                                <ul>
                                    <li><i class="fas fa-clock"></i> 1 Night 2 Days</li>
                                    <li class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></li>
                                </ul>
                            </div>
                            <h3><a href="#">Weekend Getaway Package</a></h3>
                            <div class="blog-text">
                                Escape the city with an overnight stay including dinner, breakfast and full resort facility access.
                            </div>

                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> 1 Night Deluxe Room Stay</li>
                                <li><i class="fas fa-check-circle"></i> Welcome Drink & Evening Snacks</li>
                                <li><i class="fas fa-check-circle"></i> Dinner (Rice/Polao, Chicken/Beef, Fish, Dal, Salad, Dessert)</li>
                                <li><i class="fas fa-check-circle"></i> Breakfast (Next Morning)</li>
                                <li><i class="fas fa-check-circle"></i> Free Pool & Garden Access</li>
                            </ul>

                            <div class="link-btn">
                                <a href="#" class="view-all-btn"><span>Book Now</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package 5: Honeymoon Special Package -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="inner-box package-box">
                        <div class="image">
                            <img src="{{ asset('assets_2/images/resource/package-honeymoon.jpg') }}" alt="Honeymoon Special Package">
                            <span class="badge-ribbon badge-love">Premium</span>
                            <div class="price-tag">
                                <span>৳ 18,500</span>
                                <small>2 Nights 3 Days / Couple</small>
                            </div>
                        </div>
                        <div class="lower-content">
                            <div class="post-meta">
                                <ul>
                                    <li><i class="fas fa-clock"></i> 2 Nights 3 Days</li>
                                    <li class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></li>
                                </ul>
                            </div>
                            <h3><a href="#">Honeymoon Special Package</a></h3>
                            <div class="blog-text">
                                A dreamy escape for newlyweds — luxury suite, candlelight dinner, spa access and personalized couple experience.
                            </div>

                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> Luxury Suite Stay (2 Nights)</li>
                                <li><i class="fas fa-check-circle"></i> Room Decoration on Arrival</li>
                                <li><i class="fas fa-check-circle"></i> Candlelight Dinner (Both Nights)</li>
                                <li><i class="fas fa-check-circle"></i> Couple Spa / Massage Session</li>
                                <li><i class="fas fa-check-circle"></i> Breakfast Both Mornings</li>
                                <li><i class="fas fa-check-circle"></i> Complimentary Photography</li>
                            </ul>

                            <div class="link-btn">
                                <a href="#" class="view-all-btn"><span>Book Now</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package 6: Corporate / Group Package -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="inner-box package-box">
                        <div class="image">
                            <img src="{{ asset('assets_2/images/resource/package-group.jpg') }}" alt="Corporate Group Package">
                            <span class="badge-ribbon">Group Deal</span>
                            <div class="price-tag">
                                <span>৳ 1,800</span>
                                <small>Per Head (Min. 15 Pax)</small>
                            </div>
                        </div>
                        <div class="lower-content">
                            <div class="post-meta">
                                <ul>
                                    <li><i class="fas fa-clock"></i> Full Day (9AM - 6PM)</li>
                                    <li class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></li>
                                </ul>
                            </div>
                            <h3><a href="#">Corporate / Group Package</a></h3>
                            <div class="blog-text">
                                Perfect for office picnics & team outings — spacious venue, group activities and bulk-friendly food menu.
                            </div>

                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> Dedicated Group Venue Access</li>
                                <li><i class="fas fa-check-circle"></i> Welcome Drink for All Members</li>
                                <li><i class="fas fa-check-circle"></i> Buffet Lunch (Multiple Items)</li>
                                <li><i class="fas fa-check-circle"></i> Team Building Games/Activities</li>
                                <li><i class="fas fa-check-circle"></i> Sound System & Mic Access</li>
                            </ul>

                            <div class="link-btn">
                                <a href="#" class="view-all-btn"><span>Book Now</span></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="packages-cta">
        <div class="auto-container">
            <div class="cta-box text-center">
                <h2>Can't Find What You're Looking For?</h2>
                <p>
                    We are ready to create a customized package tailored to your needs — contact us today.
                </p>

                <a href="#" class="view-all-btn cta-btn"><span>Contact Us</span></a>
            </div>
        </div>
    </section>
@endsection



