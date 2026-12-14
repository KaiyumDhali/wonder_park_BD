@extends('pages.frontend.layouts.app')

@section('content')
<style>
.premium-pagination-wrap {
    display: flex;
    justify-content: center;
    margin-top: 50px;
}

.premium-pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 8px;
    flex-wrap: wrap;
}

.premium-pagination .page-item .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #fff;
    color: #222;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    border: 1px solid #e5e5e5;
    transition: all 0.35s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.premium-pagination .page-item .page-link:hover {
    background: var(--theme-color, #c8a45d);
    color: #fff;
    border-color: var(--theme-color, #c8a45d);
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.15);
}

.premium-pagination .page-item.active .page-link {
    background: var(--theme-color, #c8a45d);
    color: #fff;
    border-color: var(--theme-color, #c8a45d);
    box-shadow: 0 8px 18px rgba(0,0,0,0.15);
}

.premium-pagination .page-item.disabled .page-link {
    background: #f5f5f5;
    color: #bbb;
    cursor: not-allowed;
    box-shadow: none;
}

.premium-pagination .page-link.dots {
    background: transparent;
    border: none;
    box-shadow: none;
}
</style>

<style>
.room-filter-box {
    background: rgba(14,42,78,0.85);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 18px;
    padding: 25px 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.room-filter-box label {
    color: #fff;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 8px;
    display: block;
}

.room-filter-box .booking-input {
    width: 100%;
    height: 55px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.4);
    background: rgba(255,255,255,0.15);
    color: #fff;
    padding: 10px 15px;
    font-weight: 500;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
}

.room-filter-box .booking-input:focus {
    outline: none;
    border-color: #DA3C3C;
    box-shadow: 0 0 10px rgba(218,60,60,0.4);
}

.room-filter-box .booking-input option {
    color: #000;
}

.room-filter-box .booking-btn {
    height: 55px;
    width: 100%;
    background: linear-gradient(45deg,#DA3C3C,#b92b2b);
    color: #fff;
    font-weight: 600;
    border-radius: 12px;
    border: none;
    transition: 0.3s ease;
}

.room-filter-box .booking-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

@media (max-width: 991px) {
    .room-filter-box {
        padding: 20px;
    }
}
</style>

    <!-- Page Title -->
    <section class="page-title" style="background-image: url({{ asset('storage/' . $banner_image->banner_image) }});">
        <div class="auto-container">
            <div class="text-center">
                <h1>Rooms</h1>
            </div>
        </div>
    </section>

    <!-- gallery section four -->
    <section class="room-grid-section pb-3 light-bg mx-60 border-shape-top border-shape-bottom"
        style="background-color: #d3d3d3!important;">
        <div class="auto-container">

            <div class="title-box text-center">
                <div class="sub-title mb-4">Service since 2015</div>
                <div class="text">Our objective at Wonder Park is to bring together our visitor's societies and spirits with
                    our own, communicating enthusiasm <br> and liberality in the food we share. Official Chef and Owner
                    Philippe Massoud superbl.</div>
            </div>
            
            
            <div class="room-filter-box mb-4">
                <form action="{{ route('frontend.check_availability') }}" method="GET">
                    <div class="row align-items-end g-3">
            
                        <!-- View Type -->
                        <div class="col-lg-3 col-md-6">
                            <label>View Type</label>
                            <select name="view_type" class="booking-input" required selected>
                           
                                <option value="room" {{ request('view_type') == 'room' ? 'selected' : '' }}>Room</option>
                               
                            </select>
                        </div>
            
                        <!-- Check In -->
                        <div class="col-lg-3 col-md-6">
                            <label>Check In</label>
                            <input type="date" name="check_in" class="booking-input"
                                   value="{{ request('check_in') }}" required>
                        </div>
            
                        <!-- Check Out -->
                        <div class="col-lg-3 col-md-6">
                            <label>Check Out</label>
                            <input type="date" name="check_out" class="booking-input"
                                   value="{{ request('check_out') }}" required>
                        </div>
            
                        
                        <!-- Button -->
                        <div class="col-lg-3 col-md-6">
                            <button type="submit" class="booking-btn">
                                <span>Update Search</span>
                            </button>
                        </div>
            
                    </div>
                </form>
            </div>

            <!-- Filter -->
            <div class="filters style-two">
                <ul class="filter-tabs filter-btns">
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
                                    <div class="text px-1">BDT {{ number_format($room->price_per_night, 2) }} </div>
                                </div>
                                <h3>
                                    <a href="">
                                        {{ $room->room_type->type_name }} - {{ $room->room_number }}
                                    </a>
                                </h3>
                                <div class="icon-list">
                                    <ul>
                                        <li><i class="flaticon-bed"></i>{{ $room->capacity }} Guests</li>
                                        <li><i class="flaticon-bath-1"></i>1 Bathroom</li>
                                    </ul>
                                </div>
                                <div class="text-two">Wonder Park is to bring together our visitor's societies and spirits with our own, communicating enthusiasm and liberality.</div>
                                <div class="link-btn">
                                    <a href="{{ route('frontend.room_details', $room->id) }}"
                                        class="theme-btn btn-style-one btn-md">
                                        <span>room details</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center">No rooms available at the moment.</p>
                    @endforelse
                </div>
            </div>

            <!-- Pagination -->
            @if($rooms->hasPages())
                <div class="pagination-box mt-5">
                    {{ $rooms->links('vendor.pagination.premium') }}
                </div>
            @endif

        </div>
    </section>
@endsection