<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Page;
use App\Models\ContactSubmission;
use App\Models\Gallery;
use App\Models\Blog;
use App\Models\Service;
use App\Models\OfferBanner;
use App\Models\Activity;
use App\Models\Room;
use App\Models\RoomRatePlan;

class HomeController extends Controller
{
    function home()
    {
        // Page content (for hero slider + about section)
        $page = Page::with('sections.fields')->where('slug', 'home')->first();

        // Rooms (3 featured)
        $rooms = Room::active()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        // Activities (limit 8 for slider)
        $activities = Activity::active()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        // Blogs (3 recent)
        $blogs = Blog::where('is_active', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        // Exclusive offers (home page top section)
        $exclusiveOffers = OfferBanner::active()
            ->where('section', 'home_exclusive')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        // Special offers (home page bottom section with tabs)
        $specialOffers = OfferBanner::active()
            ->where('section', 'home_special')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');  // ['summer' => [...], 'festive' => [...]]

        return view('frontend.index', compact(
            'page',
            'rooms',
            'activities',
            'blogs',
            'exclusiveOffers',
            'specialOffers'
        ));
    }
    function about()
    {
        $page = Page::with('sections.fields')->where('slug', 'about')->first();

        return view('frontend.about', compact('page'));
    }

    function contact()
    {
        $page = Page::with('sections.fields')->where('slug', 'contact')->first();

        return view('frontend.contact', compact('page'));
    }

    function gallery()
    {
        $page = Page::with('sections.fields')->where('slug', 'gallery')->first();

        $galleries = Gallery::where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('frontend.gallery', compact('page', 'galleries'));
    }

    function rooms()
    {
        $rooms = Room::active()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('frontend.rooms', compact('rooms'));
    }
    function checkout()
    {
        return view('frontend.checkout');
    }
    public function roomdetails($slug = null)
    {
        if (!$slug) {
            // Agar slug nahi, to first room show karo
            $room = Room::active()->orderBy('sort_order')->first();
            if (!$room) abort(404, 'No rooms available');
            return redirect()->route('page.roomdetails', $room->slug);
        }

        $room = Room::with(['amenities', 'services', 'activeRatePlans'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$room) {
            abort(404, 'Room not found');
        }

        return view('frontend.roomdetails', compact('room'));
    }

    function activity()
    {
        $page = Page::with('sections.fields')->where('slug', 'activity')->first();

        $activities = Activity::active()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('frontend.activity', compact('page', 'activities'));
    }

    function blogs()
    {
        $page = Page::with('sections.fields')->where('slug', 'blogs')->first();

        $blogs = Blog::where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->get();

        return view('frontend.blogs', compact('page', 'blogs'));
    }

    function services()
    {
        $page = Page::with('sections.fields')->where('slug', 'services')->first();

        $cabServices = Service::active()
            ->cab()
            ->orderBy('sort_order')
            ->get();

        $ferryServices = Service::active()
            ->ferry()
            ->orderBy('sort_order')
            ->get();

        $offerBanners = OfferBanner::active()
            ->where('section', 'services_page')
            ->orderBy('sort_order')
            ->get();

        return view('frontend.services', compact(
            'page',
            'cabServices',
            'ferryServices',
            'offerBanners'
        ));
    }

    function blogDetails($slug = null)
    {
        $page = Page::with('sections.fields')->where('slug', 'blog-detail')->first();

        $blog = $slug
            ? Blog::where('slug', $slug)->where('is_active', true)->first()
            : Blog::where('is_active', true)->orderByDesc('published_at')->first();

        if (!$blog) {
            abort(404);
        }

        $recentPosts = Blog::where('is_active', true)
            ->where('id', '!=', $blog->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('frontend.blog-details', compact('page', 'blog', 'recentPosts'));
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name'    => 'nullable|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:5000',
            'source'  => 'nullable|string|max:100',
        ]);

        // 1. Save to DB
        ContactSubmission::create(array_merge($data, [
            'ip_address' => $request->ip(),
        ]));

        // 2. Send email (best-effort; ignore if it fails)
        try {
            Mail::to('seapearlhomestay059@gmail.com')->send(new ContactFormMail($data));
        } catch (\Exception $e) {
            \Log::error('Contact email failed: ' . $e->getMessage());
        }

        // 3. Response
        if ($request->expectsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Thank you! Your message has been sent successfully.',
            ]);
        }

        return back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
    /**
     * Cab Booking Form Submit
     */
    public function sendCabBooking(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:20',
            'cab'     => 'required|string|max:100',
            'time'    => 'nullable|string|max:20',
            'date'    => 'nullable|date',
            'pickup'  => 'nullable|string|max:255',
            'message' => 'nullable|string|max:2000',
        ]);

        // Compose message
        $composedMessage = "CAB BOOKING REQUEST\n\n";
        $composedMessage .= "Cab Type: {$data['cab']}\n";
        $composedMessage .= "Travel Date: " . ($data['date'] ?? '—') . "\n";
        $composedMessage .= "Pickup Time: " . ($data['time'] ?? '—') . "\n";
        $composedMessage .= "Pickup Point: " . ($data['pickup'] ?? '—') . "\n";
        $composedMessage .= "\nMessage: " . ($data['message'] ?? '—');

        // Save to DB
        ContactSubmission::create([
            'source'     => 'cab',
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'subject'    => 'Cab Booking — ' . $data['cab'],
            'message'    => $composedMessage,
            'ip_address' => $request->ip(),
        ]);

        // Send email to ADMIN
        try {
            Mail::to('seapearlhomestay059@gmail.com')
                ->send(new ContactFormMail([
                    'name'    => $data['name'],
                    'email'   => $data['email'],
                    'phone'   => $data['phone'],
                    'subject' => 'Cab Booking — ' . $data['cab'],
                    'message' => $composedMessage,
                    'source'  => 'Cab Booking Form',
                ]));
        } catch (\Exception $e) {
            \Log::error('Cab booking admin email failed: ' . $e->getMessage());
        }

        // Send email to USER (confirmation)
        try {
            Mail::to($data['email'])->send(new \App\Mail\ServiceBookingConfirmationMail([
                'name'         => $data['name'],
                'service_type' => 'Cab',
                'service_name' => $data['cab'],
                'date'         => $data['date'] ?? '—',
                'time'         => $data['time'] ?? '—',
                'pickup'       => $data['pickup'] ?? '—',
                'message'      => $data['message'] ?? '',
            ]));
        } catch (\Exception $e) {
            \Log::error('Cab booking user email failed: ' . $e->getMessage());
        }
        return response()->json([
            'status'  => 'success',
            'message' => 'Thank you! Your cab booking request has been received. We will contact you shortly.',
        ]);
    }

    /**
     * Ferry Booking Form Submit
     */
    public function sendFerryBooking(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|string|max:20',
            'pax'          => 'required|integer|min:1',
            'child'        => 'nullable|integer|min:0',
            'ferry'        => 'required|string|max:100',
            'trip_type'    => 'required|string|max:50',
            'route'        => 'nullable|string|max:255',
            'message'      => 'nullable|string|max:2000',

            // One-way fields
            'from'         => 'nullable|string|max:100',
            'to'           => 'nullable|string|max:100',
            'travel_date'  => 'nullable|date',

            // Round trip — dynamic legs array
            'legs'         => 'nullable|array|min:1',
            'legs.*.from'  => 'required_with:legs|string|max:100',
            'legs.*.to'    => 'required_with:legs|string|max:100',
            'legs.*.date'  => 'nullable|date',
        ]);

        $tripType = $data['trip_type'] ?? 'One Way';

        // Compose message
        $msg = "FERRY BOOKING REQUEST\n\n";
        $msg .= "Ferry: {$data['ferry']}\n";
        $msg .= "Trip Type: {$tripType}\n\n";

        if ($tripType === 'Round Trip' && !empty($data['legs'])) {
            foreach ($data['legs'] as $i => $leg) {
                $msg .= "LEG " . ($i + 1) . "\n";
                $msg .= "  From: " . ($leg['from'] ?? '—') . "\n";
                $msg .= "  To: "   . ($leg['to'] ?? '—')   . "\n";
                $msg .= "  Date: " . (!empty($leg['date']) ? $leg['date'] : '—') . "\n\n";
            }
        } else {
            // One-way
            $msg .= "From: " . ($data['from'] ?? '—') . "\n";
            $msg .= "To: "   . ($data['to'] ?? '—')   . "\n";
            $msg .= "Travel Date: " . ($data['travel_date'] ?? '—') . "\n\n";
        }

        if (!empty($data['route'])) {
            $msg .= "Route/Points: {$data['route']}\n";
        }

        $msg .= "Passengers: {$data['pax']}\n";
        $msg .= "Children: " . ($data['child'] ?? 0) . "\n";
        $msg .= "\nMessage: " . ($data['message'] ?? '—');

        // Save to DB
        ContactSubmission::create([
            'source'     => 'ferry',
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'subject'    => 'Ferry Booking — ' . $data['ferry'] . ' (' . $tripType . ')',
            'message'    => $msg,
            'ip_address' => $request->ip(),
        ]);

        // Send to ADMIN
        try {
            Mail::to('seapearlhomestay059@gmail.com')
                ->send(new ContactFormMail([
                    'name'    => $data['name'],
                    'email'   => $data['email'],
                    'phone'   => $data['phone'],
                    'subject' => 'Ferry Booking — ' . $data['ferry'],
                    'message' => $msg,
                    'source'  => 'Ferry Booking Form',
                ]));
        } catch (\Exception $e) {
            \Log::error('Ferry admin email failed: ' . $e->getMessage());
        }

        // Send to USER
        try {
            Mail::to($data['email'])->send(new \App\Mail\ServiceBookingConfirmationMail([
                'name'         => $data['name'],
                'service_type' => 'Ferry',
                'service_name' => $data['ferry'],
                'trip_type'    => $tripType,
                'legs'         => $tripType === 'Round Trip' ? ($data['legs'] ?? []) : [],
                'date'         => $tripType === 'Round Trip'
                    ? (!empty($data['legs'][0]['date']) ? $data['legs'][0]['date'] : '—')
                    : ($data['travel_date'] ?? '—'),
                'time'         => null,
                'pickup'       => $tripType === 'Round Trip'
                    ? 'Multiple legs — see itinerary below'
                    : (($data['from'] ?? '—') . ' → ' . ($data['to'] ?? '—')),
                'message'      => $data['message'] ?? '',
            ]));
        } catch (\Exception $e) {
            \Log::error('Ferry user email failed: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Thank you! Your ferry booking request has been received. We will contact you shortly.',
        ]);
    }
    public function terms()
    {
        return view('frontend.terms');
    }

    public function privacy()
    {
        return view('frontend.privacy');
    }
}
