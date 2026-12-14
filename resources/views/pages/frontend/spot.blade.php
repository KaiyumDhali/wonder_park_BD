@extends('pages.frontend.layouts.app')

@section('content')
    <style>
        .spot-price {
            position: absolute;
            font-size: 20px;
            letter-spacing: 1px;
            line-height: 53px;
            color: #0e2a4e;
            font-weight: 400;
            width: 202px;
            height: 55px;
            border-radius: 8px;
            background-color: #ffffff;
            left: 16px;
            /* bottom: 160px; */
            bottom: 205px;
            text-align: center;
            margin-bottom: 0;
        }

        .spot-title h3 {
            font-size: 32px;
            line-height: 40px;
            color: #0e2a4e;
            font-weight: 700;
            font-family: "Playfair Display";
            margin-bottom: 0px!important;
        }

        .spot-title h3 a {
            color: #0e2a4e !important;
            transition: .5s;
        }

        .spot-title h3 a:hover {
            color: #db3c3c !important;
        }

        .image:hover img {
            transform: scale(1.1);
        }

        .image img {
            transition: .5s;

        }

        .spot-price {
            width: 340px;
            padding-left: 20px;
        }

        @media only screen and (max-width: 767px) {

            .spot-title h3 {
                font-size: 28px;
                line-height: 40px;
                color: #0e2a4e;
                font-weight: 700;
                font-family: "Playfair Display";
                margin-bottom: 20px;
            }

        }
    </style>

    <!-- Page Title -->
    {{-- <section class="page-title" style="background-image: url(assets_2_2/images/main-slider/page-title.jpg);"> --}}
    <section class="page-title" style="background-image: url({{ asset('storage/' . $banner_image->banner_image) }});">
        <div class="auto-container">
            <div class="text-center">
                <h1>Spots</h1>
            </div>
        </div>
    </section>

    <section class="spots-section light-bg mx-60 py-5 border-shape-top border-shape-bottom"
        style="padding-bottom: 110px!important; background-color: #d3d3d3!important;">
        <div class="auto-container">

                        <div class="title-box text-center pb-5">
                <div class="sub-title mb-4">Enchanting Event Spots</div>
                <div class="text">
                    Discover our beautiful event venues, thoughtfully designed to make your special moments truly memorable. Surrounded by nature and crafted with elegance, our venues provide the perfect setting for unforgettable gatherings and celebrations.
                </div>
            </div>

            {{-- ================= DATE FILTER ================= --}}
            <div class="spot-date-filter mb-5">
                <form action="{{ route('frontend.spot.check') }}" method="GET">
                    <div class="row g-3 align-items-end justify-content-center">
                        <div class="col-md-4 col-8">
                            <label class="form-label fw-semibold" style="color:#0e2a4e;">Check Availability On</label>
                            <input type="date" name="date" class="form-control"
                                   style="height:50px; border-radius:8px;"
                                   value="{{ $selectedDate }}"
                                  min="{{ \Carbon\Carbon::now('Asia/Dhaka')->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-2 col-4">
                            <button type="submit" class="theme-btn btn-style-one btn-md w-100" style="height:50px;">
                                <span>Filter</span>
                            </button>
                        </div>
                        @if($selectedDate)
                        <div class="col-md-2 col-12">
                            <a href="{{ route('frontend.spot.check') }}"
                               class="theme-btn btn-style-two btn-md w-100 d-block text-center" style="height:50px; line-height:36px;">
                                Clear
                            </a>
                        </div>
                        @endif
                    </div>
                </form>

                @if($selectedDate)
                    <p class="text-center mt-3 mb-0" style="color:#0e2a4e;">
                        Showing spots available on <strong>{{ \Carbon\Carbon::parse($selectedDate)->format('d M, Y') }}</strong>
                    </p>
                @endif
            </div>

            <div class="row">
                @forelse ($spots as $spot)
                    <div class="col-lg-6 col-md-6 mb-5">
                        <div class="card h-100 shadow-sm border-0 spot-img">
                            <div class="image" style="overflow: hidden;">
                                <a href="{{ route('frontend.spot_details', $spot->id) }}{{ $selectedDate ? '?date='.$selectedDate : '' }}">
                                    <img src="{{ asset('storage/' . $spot->image) }}" class="card-img-top"
                                        alt="{{ $spot->title }}" style="border: 8px solid #fff;">
                                </a>
                            </div>

                            @php
                                $originalPrice = $spot->price;
                                $discountedPrice = $originalPrice * 0.95;
                            @endphp

                            <!--<div class="spot-price" style="display: flex; align-items: center; gap: 10px;">-->
                            <!--    <span>-->
                            <!--     BDT {{ number_format($originalPrice, 2) }}-->
                            <!--    </span>-->
                            <!--</div>-->

                            <div class="card-body spot-title">
                                <h3>
                                    <a href="{{ route('frontend.spot_details', $spot->id) }}{{ $selectedDate ? '?date='.$selectedDate : '' }}">
                                        {{ $spot->title }}
                                    </a>
                                </h3>

                                <p class="card-text">Explore for your booking</p>

                                <div class="link-btn">
                                    <a href="{{ route('frontend.spot_details', $spot->id) }}{{ $selectedDate ? '?date='.$selectedDate : '' }}"
                                        class="theme-btn btn-style-one btn-md">
                                        <span>spot details</span>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="fs-5" style="color:#0e2a4e;">
                            @if($selectedDate)
                                No spots are available on this date. Please try another date.
                            @else
                                No spots available at the moment.
                            @endif
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
