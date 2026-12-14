<?php

namespace App\Http\Controllers;

use App\Models\AdditionalService;
use App\Models\CommonFacility;
use App\Models\Proposal;
use App\Models\ProposalItem;
use App\Models\CustomerType;
use App\Models\Room;
use App\Models\Customer;
use App\Models\CompanySetting;
use App\Models\Spot;
use App\Models\SpotPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// PDF library: barryvdh/laravel-dompdf (recommended)
use Barryvdh\DomPDF\Facade\Pdf;

class ProposalController extends Controller
{

public function index()
{

    $proposals = Proposal::with('customer')
        ->latest()
        ->paginate(20);

    return view('pages.proposal.index', compact('proposals'));
}

   public function create()
{
    $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
    $customers     = Customer::where('status', 1)->get();
    $rooms         = Room::where('status', 1)->orderBy('room_order', 'asc')->get();
 
    // Spot booking er motoi: spot_order onujayi
    $spots    = Spot::where('status', 1)->orderBy('spot_order', 'asc')->get();
    $packages = SpotPackage::where('status', 1)->orderBy('persons', 'asc')->get();
 
    // Service: spots + prices (tier rules) load kora hocche
    $services = AdditionalService::with(['spots', 'prices'])
        ->where('status', 1)
        ->where('is_backend', 1)
        ->get();
 
    $facilities = CommonFacility::where('status', 1)->get();
 
    $company = CompanySetting::where('status', 1)->first();
    $multipleSpotDiscountLimit = $company->multiple_spot_discount_limit ?? 5;
 
    $defaultIntro = "Dear Sir/Madam,\n\nThank you for your interest in our resort and for giving us the opportunity to serve you. We are delighted to present this proposal, thoughtfully prepared to ensure a comfortable, relaxing, and memorable experience for you and your guests.
 
                            Our resort offers a perfect blend of natural beauty, modern amenities, and personalized hospitality. Based on your requirements, we have curated the following arrangement to provide you with an enjoyable stay and a seamless experience from arrival to departure.
 
                            We look forward to welcoming you and making your visit truly special.";
    $defaultTerms = "1) A minimum of 50% advance payment is required to confirm the booking. The remaining balance must be paid before check-in / event commencement.
        \n2) All rates mentioned in this proposal are subject to availability at the time of confirmation.
        \n3) Any damage to resort property caused during the stay or event will be charged accordingly.
        \n4) Check-in and check-out times will be followed as per resort policy unless otherwise agreed in writing.
        \n5) Cancellation or date changes are subject to the resort’s cancellation policy. Any advance payment may be non-refundable depending on the cancellation timeline.
        \n6) The resort management reserves the right to make necessary changes to services due to unavoidable circumstances without prior notice.
        \n7) Guests are requested to follow all resort rules and regulations to ensure safety, security, and a pleasant environment for everyone.
        \n8) Outside food, beverages, or sound systems are not permitted unless prior approval is obtained from the management.)";
 
    return view('pages.proposal.create', compact(
        'customerTypes', 'rooms', 'spots', 'packages', 'services', 'facilities',
        'defaultIntro', 'defaultTerms', 'customers', 'multipleSpotDiscountLimit'
    ));
}

  public function store(Request $request)
{
    $validated = $request->validate([
        'proposal_title' => ['nullable','string','max:255'],
        'client_id'      => ['required','int'],
        'client_email'   => ['nullable','email','max:255'],
        'client_phone'   => ['nullable','string','max:50'],
        'intro_text'     => ['nullable','string'],
        'terms_text'     => ['nullable','string'],
        'notes_text'     => ['nullable','string'],
 
        'discount' => ['nullable','numeric','min:0'],
        'tax'      => ['nullable','numeric','min:0'],
 
        'rooms'    => ['nullable','array'],
        'rooms.*'  => ['integer','exists:rooms,id'],
 
        'spots'    => ['nullable','array'],
        'spots.*'  => ['integer','exists:spots,id'],
 
        // package sudhu ekta (auto / manual)
        'packages'   => ['nullable','array','max:1'],
        'packages.*' => ['integer','exists:spot_packages,id'],
 
        'services'   => ['nullable','array'],
        'services.*' => ['integer','exists:additional_services,id'],
 
        'room_qty'    => ['nullable','array'],
        'room_nights' => ['nullable','array'],
        'room_price'  => ['nullable','array'],
 
        'spot_qty'   => ['nullable','array'],
        'package_qty'   => ['nullable','array'],
        'service_qty'   => ['nullable','array'],
        'service_price' => ['nullable','array'],
    ]);
 
    return DB::transaction(function () use ($request) {
 
        $proposal = Proposal::create([
            'proposal_title' => $request->proposal_title,
            'client_id'      => $request->client_id,
            'client_email'   => $request->client_email,
            'client_phone'   => $request->client_phone,
            'intro_text'     => $request->intro_text,
            'terms_text'     => $request->terms_text,
            'notes_text'     => $request->notes_text,
            'status'         => 'draft',
            'discount'       => (float) ($request->discount ?? 0),
            'tax'            => (float) ($request->tax ?? 0),
            'created_by'     => auth()->id(),
        ]);
 
        $today = now()->format('Ymd');
        $countToday = Proposal::whereDate('created_at', now()->toDateString())
            ->lockForUpdate()
            ->count() + 1;
 
        $proposalNumber = 'PR-' . $today . '-' . str_pad((string)$countToday, 4, '0', STR_PAD_LEFT);
        $proposal->update(['proposal_number' => $proposalNumber]);
 
        $items = [];
 
        /** ---------- Multi-spot discount (spot booking er motoi) ---------- */
        $company = CompanySetting::where('status', 1)->first();
        $multiLimit = (float) ($company->multiple_spot_discount_limit ?? 5);
        $spotIds    = array_values(array_unique($request->spots ?? []));
        $spotCount  = count($spotIds);
        $spotDiscountPercent = $spotCount > 1 ? min($spotCount, 4) * $multiLimit : 0;
 
        /** ---------- Rooms ---------- */
        foreach (($request->rooms ?? []) as $roomId) {
            $room = Room::findOrFail($roomId);
 
            $qty    = (int) ($request->room_qty[$roomId] ?? 1);
            $nights = (int) ($request->room_nights[$roomId] ?? 1);
 
            $override = $request->room_price[$roomId] ?? null;
            $unit = ($override !== null && $override !== '')
                ? (float) $override
                : (float) $room->price_per_night;
 
            $line = $unit * $qty * $nights;
 
            $items[] = new ProposalItem([
                'item_type'   => 'room',
                'item_id'     => $room->id,
                'title'       => $room->room_name ?: ('Room #' . $room->room_number),
                'description' => $room->description,
                'quantity'    => max(1, $qty),
                'nights'      => max(1, $nights),
                'unit_price'  => $unit,
                'line_total'  => $line,
                'meta_json'   => [
                    'room_number' => $room->room_number,
                    'capacity'    => $room->capacity,
                ],
            ]);
        }
 
        /** ---------- Spots (server-side discount, override ignore) ---------- */
        foreach ($spotIds as $spotId) {
            $spot = Spot::with('facilities')->findOrFail($spotId);
 
            $qty  = max(1, (int) ($request->spot_qty[$spotId] ?? 1));
            $base = (float) $spot->price;
            $unit = round($base - ($base * $spotDiscountPercent / 100), 2);
            $line = $unit * $qty;
 
            $items[] = new ProposalItem([
                'item_type'   => 'spot',
                'item_id'     => $spot->id,
                'title'       => $spot->title,
                'description' => $spot->description,
                'quantity'    => $qty,
                'nights'      => null,
                'unit_price'  => $unit,
                'line_total'  => $line,
                'meta_json'   => [
                    'area_size'             => $spot->area_size,
                    'max_capacity'          => $spot->max_capacity,
                    'min_capacity'          => $spot->min_capacity,
                    'base_price'            => $base,
                    'spot_discount_percent' => $spotDiscountPercent,
                ],
            ]);
 
            foreach (($spot->facilities ?? collect()) as $sf) {
                $facilityName = $sf->facility_name ?? $sf->facility ?? $sf->title
                    ?? ('Facility #' . ($sf->id ?? 'N/A'));
 
                $items[] = new ProposalItem([
                    'item_type'   => 'spot_facility',
                    'item_id'     => $sf->id,
                    'title'       => $facilityName,
                    'description' => 'Included with: ' . ($spot->title ?? 'Spot'),
                    'quantity'    => 1,
                    'nights'      => null,
                    'unit_price'  => 0,
                    'line_total'  => 0,
                    'meta_json'   => [
                        'spot_id'          => $spot->id,
                        'spot_facility_id' => $sf->id,
                        'source'           => 'spot_included',
                    ],
                ]);
            }
        }
 
        /** ---------- Package (single; price DB theke) ---------- */
        $packageCapacity = 0;
        foreach (($request->packages ?? []) as $pkgId) {
            $pkg = SpotPackage::findOrFail($pkgId);
            $packageCapacity = (int) $pkg->persons;
 
            $qty  = 1;
            $unit = (float) $pkg->price;
 
            $items[] = new ProposalItem([
                'item_type'   => 'spot_package',
                'item_id'     => $pkg->id,
                'title'       => $pkg->name,
                'description' => 'Persons: ' . $pkg->persons,
                'quantity'    => $qty,
                'nights'      => null,
                'unit_price'  => $unit,
                'line_total'  => $unit * $qty,
                'meta_json'   => ['persons' => $pkg->persons],
            ]);
        }
 
        /** ---------- Additional Services (tier price rules) ---------- */
        foreach (($request->services ?? []) as $serviceId) {
            $service = AdditionalService::with('prices')->findOrFail($serviceId);
 
            $qty = max(1, (int) ($request->service_qty[$serviceId] ?? 1));
 
            $isEditable = (int) ($service->editable_status ?? 0) === 1;
            $override   = $request->service_price[$serviceId] ?? null;
 
            // editable na hole override cholbe na; tier rule onujayi price
            $unit = ($isEditable && $override !== null && $override !== '')
                ? (float) $override
                : $this->serviceTierPrice($service, $packageCapacity);
 
            $items[] = new ProposalItem([
                'item_type'   => 'additional_service',
                'item_id'     => $service->id,
                'title'       => $service->title,
                'description' => $service->description,
                'quantity'    => $qty,
                'nights'      => null,
                'unit_price'  => $unit,
                'line_total'  => $unit * $qty,
                'meta_json'   => [
                    'editable_status' => $service->editable_status ?? null,
                    'package_persons' => $packageCapacity,
                ],
            ]);
        }
 
        /** ---------- Common facilities ---------- */
        foreach (CommonFacility::all() as $f) {
            $items[] = new ProposalItem([
                'item_type'   => 'common_facility',
                'item_id'     => $f->id,
                'title'       => $f->facility_name,
                'description' => null,
                'quantity'    => 1,
                'nights'      => null,
                'unit_price'  => 0,
                'line_total'  => 0,
                'meta_json'   => ['source' => 'auto_common'],
            ]);
        }
 
        $items = collect($items)->unique(fn ($it) => $it->item_type . ':' . $it->item_id)
            ->values()->all();
 
        if (!empty($items)) {
            $proposal->items()->saveMany($items);
        }
 
        $subtotal = $proposal->items()->sum('line_total');
        $discount = min((float) ($proposal->discount ?? 0), $subtotal);
        $tax      = (float) ($proposal->tax ?? 0);
        $total    = max(0, ($subtotal - $discount) + $tax);
 
        $proposal->update(['subtotal' => $subtotal, 'total' => $total]);
 
        return redirect()->route('proposals.show', $proposal);
    });
}
 
/**
 * JS er getServiceDynamicPrice() er hubohu server-side version.
 */
private function serviceTierPrice($service, int $capacity): float
{
    $prices = $service->prices ?? collect();
 
    if ($prices->isEmpty() || $capacity === 0) {
        return (float) $service->price;
    }
 
    // 1) exact range
    $matched = $prices->first(fn ($p) => $capacity >= (int) $p->min_person && $capacity <= (int) $p->max_person);
    if ($matched) return (float) $matched->price;
 
    // 2) highest tier er upore
    $highest = $prices->sortByDesc('max_person')->first();
    if ($capacity > (int) $highest->max_person) return (float) $highest->price;
 
    // 3) lowest tier er niche
    $lowest = $prices->sortBy('min_person')->first();
    if ($capacity < (int) $lowest->min_person) return (float) $lowest->price;
 
    // 4) gap: nearest lower tier
    $lower = $prices->filter(fn ($p) => (int) $p->max_person < $capacity)->sortByDesc('max_person')->first();
    if ($lower) return (float) $lower->price;
 
    return (float) $service->price;
}

public function edit(Proposal $proposal)
{
    $proposal->load(['items', 'customer']);
 
    $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
    $customers     = Customer::where('status', 1)->get();
    $rooms         = Room::where('status', 1)->orderBy('room_order', 'asc')->get();
    $spots         = Spot::where('status', 1)->orderBy('spot_order', 'asc')->get();
    $packages      = SpotPackage::where('status', 1)->orderBy('persons', 'asc')->get();
    $services      = AdditionalService::with(['spots', 'prices'])
        ->where('status', 1)
        ->where('is_backend', 1)
        ->get();
    $facilities    = CommonFacility::where('status', 1)->get();
 
    $company = CompanySetting::where('status', 1)->first();
    $multipleSpotDiscountLimit = $company->multiple_spot_discount_limit ?? 5;
 
    $selectedRooms    = $proposal->items->where('item_type', 'room');
    $selectedSpots    = $proposal->items->where('item_type', 'spot');
    $selectedPackages = $proposal->items->where('item_type', 'spot_package');
    $selectedServices = $proposal->items->where('item_type', 'additional_service');
 
    $defaultIntro = $proposal->intro_text;
    $defaultTerms = $proposal->terms_text;
 
    return view('pages.proposal.edit', compact(
        'proposal',
        'customerTypes', 'customers',
        'rooms', 'spots', 'packages', 'services', 'facilities',
        'selectedRooms', 'selectedSpots', 'selectedPackages', 'selectedServices',
        'defaultIntro', 'defaultTerms', 'multipleSpotDiscountLimit'
    ));
}
 
public function update(Request $request, Proposal $proposal)
{
    $validated = $request->validate([
        'proposal_title' => ['nullable','string','max:255'],
        'client_id'      => ['required','int'],
        'client_email'   => ['nullable','email','max:255'],
        'client_phone'   => ['nullable','string','max:50'],
        'intro_text'     => ['nullable','string'],
        'terms_text'     => ['nullable','string'],
        'notes_text'     => ['nullable','string'],
 
        'discount' => ['nullable','numeric','min:0'],
        'tax'      => ['nullable','numeric','min:0'],
 
        'rooms'    => ['nullable','array'],
        'rooms.*'  => ['integer','exists:rooms,id'],
 
        'spots'    => ['nullable','array'],
        'spots.*'  => ['integer','exists:spots,id'],
 
        'packages'   => ['nullable','array','max:1'],
        'packages.*' => ['integer','exists:spot_packages,id'],
 
        'services'   => ['nullable','array'],
        'services.*' => ['integer','exists:additional_services,id'],
 
        'room_qty'    => ['nullable','array'],
        'room_nights' => ['nullable','array'],
        'room_price'  => ['nullable','array'],
 
        'spot_qty'      => ['nullable','array'],
        'package_qty'   => ['nullable','array'],
        'service_qty'   => ['nullable','array'],
        'service_price' => ['nullable','array'],
    ]);
 
    return DB::transaction(function () use ($request, $proposal) {
 
        $proposal->update([
            'proposal_title' => $request->proposal_title,
            'client_id'      => $request->client_id,
            'client_email'   => $request->client_email,
            'client_phone'   => $request->client_phone,
            'intro_text'     => $request->intro_text,
            'terms_text'     => $request->terms_text,
            'notes_text'     => $request->notes_text,
            'discount'       => (float) ($request->discount ?? 0),
            'tax'            => (float) ($request->tax ?? 0),
            'updated_by'     => auth()->id(),
        ]);
 
        $proposal->items()->delete();
 
        $items = [];
 
        /** Multi-spot discount */
        $company    = CompanySetting::where('status', 1)->first();
        $multiLimit = (float) ($company->multiple_spot_discount_limit ?? 5);
        $spotIds    = array_values(array_unique($request->spots ?? []));
        $spotCount  = count($spotIds);
        $spotDiscountPercent = $spotCount > 1 ? min($spotCount, 4) * $multiLimit : 0;
 
        /** Rooms */
        foreach (($request->rooms ?? []) as $roomId) {
            $room = Room::findOrFail($roomId);
 
            $qty    = (int) ($request->room_qty[$roomId] ?? 1);
            $nights = (int) ($request->room_nights[$roomId] ?? 1);
 
            $override = $request->room_price[$roomId] ?? null;
            $unit = ($override !== null && $override !== '')
                ? (float) $override
                : (float) $room->price_per_night;
 
            $line = $unit * max(1, $qty) * max(1, $nights);
 
            $items[] = new ProposalItem([
                'item_type'   => 'room',
                'item_id'     => $room->id,
                'title'       => $room->room_name ?: ('Room #' . $room->room_number),
                'description' => $room->description,
                'quantity'    => max(1, $qty),
                'nights'      => max(1, $nights),
                'unit_price'  => $unit,
                'line_total'  => $line,
                'meta_json'   => [
                    'room_number' => $room->room_number,
                    'capacity'    => $room->capacity,
                ],
            ]);
        }
 
        /** Spots (server-side discount) + spot facilities */
        foreach ($spotIds as $spotId) {
            $spot = Spot::with('facilities')->findOrFail($spotId);
 
            $qty  = max(1, (int) ($request->spot_qty[$spotId] ?? 1));
            $base = (float) $spot->price;
            $unit = round($base - ($base * $spotDiscountPercent / 100), 2);
 
            $items[] = new ProposalItem([
                'item_type'   => 'spot',
                'item_id'     => $spot->id,
                'title'       => $spot->title,
                'description' => $spot->description,
                'quantity'    => $qty,
                'nights'      => null,
                'unit_price'  => $unit,
                'line_total'  => $unit * $qty,
                'meta_json'   => [
                    'area_size'             => $spot->area_size,
                    'max_capacity'          => $spot->max_capacity,
                    'min_capacity'          => $spot->min_capacity,
                    'base_price'            => $base,
                    'spot_discount_percent' => $spotDiscountPercent,
                ],
            ]);
 
            foreach (($spot->facilities ?? collect()) as $sf) {
                $facilityName = $sf->facility_name ?? $sf->facility ?? $sf->title
                    ?? ('Facility #' . ($sf->id ?? 'N/A'));
 
                $items[] = new ProposalItem([
                    'item_type'   => 'spot_facility',
                    'item_id'     => $sf->id,
                    'title'       => $facilityName,
                    'description' => 'Included with: ' . ($spot->title ?? 'Spot'),
                    'quantity'    => 1,
                    'nights'      => null,
                    'unit_price'  => 0,
                    'line_total'  => 0,
                    'meta_json'   => [
                        'spot_id'          => $spot->id,
                        'spot_facility_id' => $sf->id,
                        'source'           => 'spot_included',
                    ],
                ]);
            }
        }
 
        /** Package (single, price DB theke) */
        $packageCapacity = 0;
        foreach (($request->packages ?? []) as $pkgId) {
            $pkg = SpotPackage::findOrFail($pkgId);
            $packageCapacity = (int) $pkg->persons;
            $unit = (float) $pkg->price;
 
            $items[] = new ProposalItem([
                'item_type'   => 'spot_package',
                'item_id'     => $pkg->id,
                'title'       => $pkg->name,
                'description' => 'Persons: ' . $pkg->persons,
                'quantity'    => 1,
                'nights'      => null,
                'unit_price'  => $unit,
                'line_total'  => $unit,
                'meta_json'   => ['persons' => $pkg->persons],
            ]);
        }
 
        /** Services (tier price rule) */
        foreach (($request->services ?? []) as $serviceId) {
            $service = AdditionalService::with('prices')->findOrFail($serviceId);
 
            $qty = max(1, (int) ($request->service_qty[$serviceId] ?? 1));
 
            $isEditable = (int) ($service->editable_status ?? 0) === 1;
            $override   = $request->service_price[$serviceId] ?? null;
 
            $unit = ($isEditable && $override !== null && $override !== '')
                ? (float) $override
                : $this->serviceTierPrice($service, $packageCapacity);
 
            $items[] = new ProposalItem([
                'item_type'   => 'additional_service',
                'item_id'     => $service->id,
                'title'       => $service->title,
                'description' => $service->description,
                'quantity'    => $qty,
                'nights'      => null,
                'unit_price'  => $unit,
                'line_total'  => $unit * $qty,
                'meta_json'   => [
                    'editable_status' => $service->editable_status ?? null,
                    'package_persons' => $packageCapacity,
                ],
            ]);
        }
 
        /** Auto common facilities */
        foreach (CommonFacility::all() as $f) {
            $items[] = new ProposalItem([
                'item_type'   => 'common_facility',
                'item_id'     => $f->id,
                'title'       => $f->facility_name,
                'description' => null,
                'quantity'    => 1,
                'nights'      => null,
                'unit_price'  => 0,
                'line_total'  => 0,
                'meta_json'   => ['source' => 'auto_common'],
            ]);
        }
 
        $items = collect($items)->unique(fn ($it) => $it->item_type . ':' . $it->item_id)->values()->all();
 
        if (!empty($items)) {
            $proposal->items()->saveMany($items);
        }
 
        $subtotal = $proposal->items()->sum('line_total');
        $discount = min((float) ($proposal->discount ?? 0), $subtotal);
        $tax      = (float) ($proposal->tax ?? 0);
        $total    = max(0, ($subtotal - $discount) + $tax);
 
        $proposal->update(['subtotal' => $subtotal, 'total' => $total]);
 
        return redirect()->route('proposals.show', $proposal)->with('success', 'Proposal updated successfully.');
    });
}





public function destroy(Proposal $proposal)
{
    return DB::transaction(function () use ($proposal) {
        $proposal->items()->delete();
        $proposal->delete();

        return redirect()->route('proposals.index')->with('success', 'Proposal deleted successfully.');
    });
}


   public function show(Proposal $proposal)
{
    $proposal->load(['items.room', 'customer']); // 👈 items.room যোগ করুন

    $spotFacilities = $proposal->items->where('item_type', 'spot_facility');
    $rooms = $proposal->items->where('item_type', 'room');
    $spots = $proposal->items->where('item_type', 'spot');
    $packages = $proposal->items->where('item_type', 'spot_package');
    $services = $proposal->items->where('item_type', 'additional_service');
    $facilities = $proposal->items->where('item_type', 'common_facility');

    return view('pages.proposal.show', compact(
        'proposal', 'rooms', 'spots', 'packages', 'services', 'facilities', 'spotFacilities'
    ));
}

public function pdf(Proposal $proposal)
{
    $company = CompanySetting::where('status',1)->first();
    $proposal->load(['items.room', 'customer']); // 👈 items.room যোগ করুন

    $rooms         = $proposal->items->where('item_type', 'room');
    $spots         = $proposal->items->where('item_type', 'spot');
    $packages      = $proposal->items->where('item_type', 'spot_package');
    $services      = $proposal->items->where('item_type', 'additional_service');
    $facilities    = $proposal->items->where('item_type', 'common_facility');
    $spotFacilities= $proposal->items->where('item_type', 'spot_facility');

    $roomsTotal    = $rooms->sum('line_total');
    $spotsTotal    = $spots->sum('line_total');
    $packagesTotal = $packages->sum('line_total');
    $servicesTotal = $services->sum('line_total');

    $subtotal = $roomsTotal + $spotsTotal + $packagesTotal + $servicesTotal;

    $pdf = Pdf::loadView('pages.proposal.pdf', compact(
        'proposal',
        'rooms', 'spots', 'packages', 'services',
        'facilities','spotFacilities',
        'roomsTotal','spotsTotal','packagesTotal','servicesTotal',
        'subtotal','company'
    ))->setPaper('a4', 'portrait');

    return $pdf->stream('proposal-'.$proposal->id.'.pdf');
}

}
