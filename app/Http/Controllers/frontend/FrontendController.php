<?php

namespace App\Http\Controllers\frontend;

use App\Models\cr;
use Illuminate\Http\Request;
use App\Models\FrontendModel;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\CompanySetting;
use App\Models\Slider;
use App\Models\Gallery;
use App\Models\Room;
use App\Models\FrontendBookings;
use App\Models\AboutUs;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\SpotBooking;
use App\Models\Offer;
use App\Models\Video;
use App\Models\Page;
use App\Models\Ride;
use App\Models\Team;
use App\Models\Spot;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class FrontendController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleryImages = Gallery::all();
        $sliders = Slider::all();
        $company = CompanySetting::first();
        $booking = Booking::with(['room'])->get();
        $blogs = Blog::get();
        $gallery = Gallery::latest()->take(15)->get();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        $offer = Offer::where('status', 1)->orderBy('created_at', 'desc')->first();
        //  dd($offer);

        // Fetch all rooms from the database
        // $rooms = FrontendModel::with('details')->limit(3)->get();

        // $rooms = Room::with('room_type')->paginate(6);

        $rooms = Room::with('room_type')
            ->orderBy('room_order', 'ASC')
            ->paginate(10);

        return view('pages.frontend.home', compact('rooms', 'booking', 'sliders', 'galleryImages', 'company', 'blogs', 'gallery', 'offer', 'gallery_footer'));
    }
    
    public function roomview()
    {
        // Fetch rooms with their detailed information
        $rooms = Room::paginate(6);

        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        $company = CompanySetting::first();
        return view('pages.frontend.index.room', compact('rooms', 'company', 'gallery_footer'));
    }



    // public function room()
    // {
    //     $rooms = Room::paginate(6);
    //     $company = CompanySetting::first();
    //     return view('pages.frontend.room', compact('rooms', 'company'));
    // }

public function room(Request $request)
{
    $query = Room::with('room_type')
        ->orderBy('room_order', 'ASC');

    /*
    |--------------------------------------------------------------------------
    | Room Availability
    |--------------------------------------------------------------------------
    */
    if ($request->filled('check_in') && $request->filled('check_out')) {

        $checkIn = Carbon::parse($request->check_in)->toDateString();
        $checkOut = Carbon::parse($request->check_out)->toDateString();

        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');

        /*
        |--------------------------------------------------------------------------
        | SAME DATE SEARCH
        |--------------------------------------------------------------------------
        |
        | Example:
        | 08 Sep -> 08 Sep
        |
        | Means:
        | "Which rooms are available on 08 Sep?"
        |
        |--------------------------------------------------------------------------
        */
        if ($checkIn === $checkOut) {

            $date = $checkIn;

            $bookedRoomIds = Booking::where('status', 1)

                /*
                |--------------------------------------------------------------------------
                | Booking must have started by selected date
                |--------------------------------------------------------------------------
                */
                ->where('check_in_date', '<=', $date)

                ->where(function ($q) use (
                    $date,
                    $today,
                    $currentTime
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | DAY / NIGHT BOOKING
                    |--------------------------------------------------------------------------
                    |
                    | total_days > 0
                    |
                    | Example:
                    | 08 Sep -> 09 Sep
                    |
                    | 08 Sep = BOOKED
                    | 09 Sep = FREE
                    |
                    |--------------------------------------------------------------------------
                    */
                    $q->where(function ($day) use ($date) {

                        $day->where('total_days', '>', 0)
                            ->whereNotNull('check_out_date')
                            ->where(
                                'check_out_date',
                                '>',
                                $date
                            );
                    })

                    /*
                    |--------------------------------------------------------------------------
                    | HOURLY BOOKING
                    |--------------------------------------------------------------------------
                    |
                    | total_days = 0
                    |--------------------------------------------------------------------------
                    */
                    ->orWhere(function ($hour) use (
                        $date,
                        $today,
                        $currentTime
                    ) {

                        $hour->where('total_days', 0)
                            ->whereNotNull('check_out_date')
                            ->where(
                                'check_out_date',
                                '=',
                                $date
                            )

                            ->where(function ($time) use (
                                $date,
                                $today,
                                $currentTime
                            ) {

                                /*
                                |--------------------------------------------------------------------------
                                | TODAY HOURLY BOOKING
                                |--------------------------------------------------------------------------
                                |
                                | Example:
                                | 10:00 AM -> 11:00 AM
                                |
                                | 10:30 = BOOKED
                                | 11:00 = BOOKED
                                | 11:01 = FREE
                                |
                                |--------------------------------------------------------------------------
                                */
                                $time->where(function ($todayBooking) use (
                                    $date,
                                    $today,
                                    $currentTime
                                ) {

                                    $todayBooking
                                        ->where(
                                            'check_in_date',
                                            $date
                                        )
                                        ->where(
                                            'check_in_date',
                                            $today
                                        )
                                        ->whereNotNull(
                                            'check_out_datetime'
                                        )
                                        ->where(
                                            'check_out_datetime',
                                            '>=',
                                            $currentTime
                                        );
                                })

                                /*
                                |--------------------------------------------------------------------------
                                | FUTURE HOURLY BOOKING
                                |--------------------------------------------------------------------------
                                |
                                | Future date হলে পুরো দিন BOOKED
                                |
                                |--------------------------------------------------------------------------
                                */
                                ->orWhere(function ($futureBooking) use (
                                    $date,
                                    $today
                                ) {

                                    $futureBooking
                                        ->where(
                                            'check_in_date',
                                            $date
                                        )
                                        ->where(
                                            'check_in_date',
                                            '>',
                                            $today
                                        );
                                });
                            });
                    });
                })

                ->pluck('room_id')
                ->toArray();

        } else {

            /*
            |--------------------------------------------------------------------------
            | DATE RANGE SEARCH
            |--------------------------------------------------------------------------
            |
            | Example:
            | 08 Sep -> 10 Sep
            |
            |--------------------------------------------------------------------------
            */
            $bookedRoomIds = Booking::where('status', 1)

                ->where(function ($q) use (
                    $checkIn,
                    $checkOut,
                    $today,
                    $currentTime
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | DAY / NIGHT BOOKING
                    |--------------------------------------------------------------------------
                    |
                    | Booking overlaps searched date range
                    |
                    |--------------------------------------------------------------------------
                    */
                    $q->where(function ($day) use (
                        $checkIn,
                        $checkOut
                    ) {

                        $day->where('total_days', '>', 0)
                            ->whereNotNull('check_in_date')
                            ->whereNotNull('check_out_date')

                            /*
                            | Booking starts before searched checkout
                            */
                            ->where(
                                'check_in_date',
                                '<',
                                $checkOut
                            )

                            /*
                            | Booking ends after searched check-in
                            */
                            ->where(
                                'check_out_date',
                                '>',
                                $checkIn
                            );
                    })

                    /*
                    |--------------------------------------------------------------------------
                    | HOURLY BOOKING
                    |--------------------------------------------------------------------------
                    */
                    ->orWhere(function ($hour) use (
                        $checkIn,
                        $checkOut,
                        $today,
                        $currentTime
                    ) {

                        $hour->where('total_days', 0)
                            ->whereNotNull('check_in_date')
                            ->whereNotNull('check_out_date')

                            /*
                            | Hourly booking date must be inside
                            | searched date range
                            */
                            ->where(
                                'check_in_date',
                                '>=',
                                $checkIn
                            )
                            ->where(
                                'check_in_date',
                                '<=',
                                $checkOut
                            )

                            ->where(function ($time) use (
                                $today,
                                $currentTime
                            ) {

                                /*
                                |--------------------------------------------------------------------------
                                | TODAY HOURLY BOOKING
                                |--------------------------------------------------------------------------
                                |
                                | 10:00 -> 11:00
                                |
                                | 10:30 = BOOKED
                                | 11:00 = BOOKED
                                | 11:01 = FREE
                                |
                                |--------------------------------------------------------------------------
                                */
                                $time->where(function ($todayBooking) use (
                                    $today,
                                    $currentTime
                                ) {

                                    $todayBooking
                                        ->where(
                                            'check_in_date',
                                            $today
                                        )
                                        ->whereNotNull(
                                            'check_out_datetime'
                                        )
                                        ->where(
                                            'check_out_datetime',
                                            '>=',
                                            $currentTime
                                        );
                                })

                                /*
                                |--------------------------------------------------------------------------
                                | FUTURE HOURLY BOOKING
                                |--------------------------------------------------------------------------
                                |
                                | Future date হলে পুরো booking date BOOKED
                                |
                                |--------------------------------------------------------------------------
                                */
                                ->orWhere(function ($futureBooking) use (
                                    $today
                                ) {

                                    $futureBooking
                                        ->where(
                                            'check_in_date',
                                            '>',
                                            $today
                                        );
                                });
                            });
                    });
                })

                ->pluck('room_id')
                ->toArray();
        }


        /*
        |--------------------------------------------------------------------------
        | Remove Booked Rooms
        |--------------------------------------------------------------------------
        */
        if (!empty($bookedRoomIds)) {

            $query->whereNotIn(
                'id',
                $bookedRoomIds
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    $rooms = $query
        ->paginate(10)
        ->withQueryString();


    /*
    |--------------------------------------------------------------------------
    | Company Settings
    |--------------------------------------------------------------------------
    */
    $company = CompanySetting::first();


    /*
    |--------------------------------------------------------------------------
    | Banner
    |--------------------------------------------------------------------------
    */
    $banner_image = Page::where('status', 1)
        ->where('id', 6)
        ->first();


    /*
    |--------------------------------------------------------------------------
    | Footer Gallery
    |--------------------------------------------------------------------------
    */
    $gallery_footer = Gallery::orderBy('id', 'asc')
        ->take(6)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Return View
    |--------------------------------------------------------------------------
    */
    return view(
        'pages.frontend.room',
        compact(
            'rooms',
            'company',
            'banner_image',
            'gallery_footer'
        )
    );
}

    public function roomDetails($id)
    {
        $rooms = FrontendModel::with('details')->findOrFail($id);
        $company = CompanySetting::first();

        // Fetch bookings where status is not 'canceled' (Booking_status != 2)
        $bookings = FrontendBookings::where('room_id', $id)
            ->where('Booking_status', '!=', 2) // Exclude canceled bookings
            ->get(['check_in_date', 'check_out_date'])
            ->map(function ($booking) {
                return [
                    'start' => $booking->check_in_date,
                    'end' => \Carbon\Carbon::parse($booking->check_out_date)->format('Y-m-d'), // Include departure day
                ];
            });

        $banner_image = Page::where('status', '=', 1)->where('id', 6)->first();

        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();

        // Pass room details and availability to the view
        return view('pages.frontend.room_details', compact('rooms', 'bookings', 'company', 'banner_image', 'gallery_footer'));
    }


    // delete below 
    public function room_details($id)
    {
        $rooms = FrontendModel::with('details')->findOrFail($id);
        $company = CompanySetting::first();

        // Fetch bookings where status is not 'canceled' (Booking_status != 2)
        $bookings = FrontendBookings::where('room_id', $id)
            ->where('Booking_status', '!=', 2) // Exclude canceled bookings
            ->get(['check_in_date', 'check_out_date'])
            ->map(function ($booking) {
                return [
                    'start' => $booking->check_in_date,
                    'end' => \Carbon\Carbon::parse($booking->check_out_date)->format('Y-m-d'), // Include departure day
                ];
            });


        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        // Pass room details and availability to the view
        return view('pages.frontend.index.roomdetails', compact('rooms', 'bookings', 'company', 'gallery_footer'));
    }


    public function about()
    {
        $company = CompanySetting::first();
        $about_us = AboutUs::orderby('id', 'asc')->get();
        $teams = Team::orderby('id', 'asc')->get();
        $banner_image = Page::where('status', '=', 1)->where('id', 1)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.about_us', compact('company', 'about_us', 'banner_image', 'teams', 'gallery_footer'));
    }

    public function photo()
    {
        $company = CompanySetting::first();
        $gallery = Gallery::get();
        // dd($gallery);
        $banner_image = Page::where('status', '=', 1)->where('id', 2)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.photo', compact('company', 'gallery', 'banner_image', 'gallery_footer'));
    }


    public function video()
    {
        $company = CompanySetting::first();
        $video = Video::get();
        $banner_image = Page::where('status', '=', 1)->where('id', 3)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.video', compact('company', 'video', 'banner_image', 'gallery_footer'));
    }

    public function rides()
    {
        $company = CompanySetting::first();
        $gallery = Gallery::get();
        $rides = Ride::get();
        $banner_image = Page::where('status', '=', 1)->where('id', 7)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.rides', compact('company', 'gallery', 'banner_image', 'rides', 'gallery_footer'));
    }


    public function blog()
    {
        $company = CompanySetting::first();
        $blogs = Blog::get();
        $banner_image = Page::where('status', '=', 1)->where('id', 5)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.blog', compact('company', 'blogs', 'banner_image', 'gallery_footer'));
    }


    public function blogDetails($id)
    {
        $company = CompanySetting::first();
        $blog = Blog::where('id', $id)->first();
        $banner_image = Page::where('status', '=', 1)->where('id', 5)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.blog_details', compact('company', 'blog', 'banner_image', 'gallery_footer'));
    }


public function spot(Request $request)
{
    $company = CompanySetting::first();
    $banner_image = Page::where('status', '=', 1)->where('id', 8)->first();
    $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();

    $selectedDate = $request->get('date');

    $spotsQuery = Spot::orderBy('spot_order', 'asc');

    if ($selectedDate) {
        $bookedSpotIds = SpotBooking::where('booking_date', $selectedDate)
            ->where('status', 1)
            ->whereNotNull('spot_id')
            ->pluck('spot_id')
            ->unique()
            ->toArray();

        $spotsQuery->whereNotIn('id', $bookedSpotIds);
    }

    $spots = $spotsQuery->get();

    return view('pages.frontend.spot', compact(
        'company', 'spots', 'banner_image', 'gallery_footer', 'selectedDate'
    ));
}

    public function spotDetails($id)
    {
        $company = CompanySetting::first();
        $spot = Spot::with('spot_detail')->where('id', $id)->first();

        // dd($spot);

        $banner_image = Page::where('status', '=', 1)->where('id', 8)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.spot_details', compact('company', 'spot', 'banner_image', 'gallery_footer'));
    }


    public function contacts()
    {
        $company = CompanySetting::first();
        $contact = CompanySetting::first();
        $banner_image = Page::where('status', '=', 1)->where('id', 4)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.contacts', compact('contact', 'company', 'banner_image', 'gallery_footer'));
    }







    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(cr $cr)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(cr $cr)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, cr $cr)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(cr $cr)
    {
        //
    }
    public function search(Request $request)
    {
        $company = CompanySetting::first();
        $validatedData = $request->validate([
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date'],
            'capacity' => ['nullable', 'integer'], // Optional capacity filter
        ]);

        $roomsQuery = FrontendModel::with('details')
            ->where('status', 1)
            ->where(function ($query) use ($validatedData) {
                $query->whereDoesntHave('booking', function (Builder $q) use ($validatedData) {
                    $q->where('booking_status', '!=', 2) // Ignore rooms with booking_status = 2
                        ->where(function ($q) use ($validatedData) {
                            $q->where('check_in_date', '<=', $validatedData['check_out_date'])
                                ->where('check_out_date', '>=', $validatedData['check_in_date']);
                        });
                });
            });

        // Apply capacity filter if provided
        if (!empty($validatedData['capacity'])) {
            $roomsQuery->where('capacity', '>=', $validatedData['capacity']);
        }

        // Paginate the results
        $rooms = $roomsQuery->paginate(6);

        // Passing data to the view
        $searched = true;
        $fields = $validatedData;

        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();

        return view('pages.frontend.index.room', compact('rooms', 'searched', 'fields', 'company', 'gallery_footer'));
    }
    
    
     public function package(){
        
        $company = CompanySetting::first();
        $contact = CompanySetting::first();
        $banner_image = Page::where('status', '=', 1)->where('id', 4)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.package', compact('contact', 'company', 'banner_image', 'gallery_footer'));
    }
    public function wedding(){
        
        $company = CompanySetting::first();
        $contact = CompanySetting::first();
        $banner_image = Page::where('status', '=', 1)->where('id', 4)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.wedding', compact('contact', 'company', 'banner_image', 'gallery_footer'));
    }
    public function shooting(){
        
        $company = CompanySetting::first();
        $contact = CompanySetting::first();
        $banner_image = Page::where('status', '=', 1)->where('id', 4)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.shooting', compact('contact', 'company', 'banner_image', 'gallery_footer'));
    }
    public function restaurent(){
        
        $company = CompanySetting::first();
        $contact = CompanySetting::first();
        $banner_image = Page::where('status', '=', 1)->where('id', 4)->first();
        $gallery_footer = Gallery::orderBy('id', 'asc')->take(6)->get();
        return view('pages.frontend.restaurent', compact('contact', 'company', 'banner_image', 'gallery_footer'));
    }
}
