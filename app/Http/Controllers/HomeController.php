<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    function home()
    {
        return view('frontend.index');
    }
    function about()
    {
        return view('frontend.about');
    }
    function contact()
    {
        return view('frontend.contact');
    }
    function gallery()
    {
        return view('frontend.gallery');
    }
    
    public function roomdetails($slug = null)
{
    $rooms = [

        'family-room' => [
            'name' => 'Deluxe Family Room',
            'offer' => '25% OFF',
            'price' => '₹2,500',
            'old_price' => '₹3,125',
            'rating' => '4.8',
            'reviews' => '25 Reviews',
            'guests' => '4 Guests',
            'bed' => '1 King Bed',
            'size' => '320 sq.ft',
            'max_guests' => '5',
            'base_adults' => 5,
            'free_children' => 2, 
            'child_free_max_age' => 5, 
            'max_extra_adults' => 2, 
            'extra_adult_price' => 500,
            'view' => 'Garden View',

            'description' => 'Spacious and elegantly designed room perfect for families. Enjoy a comfortable stay with modern amenities and beautiful interiors.',

'about_1' => 'Our Deluxe Family Room is perfect for families or small groups. It offers ample space, modern amenities and a relaxing ambience to make your stay truly memorable.',

'about_2' => 'The room features a comfortable king-size bed, spacious interiors and a private bathroom. Large windows bring in natural light and provide beautiful views of the surrounding greenery.',

            'images' => [
    'assets/images/fwdseapearldeluxefamilyroomphotos/family.png',
    'assets/images/fwdseapearldeluxefamilyroomphotos/family1.png',
    'assets/images/fwdseapearldeluxefamilyroomphotos/family2.png',
    'assets/images/fwdseapearldeluxefamilyroomphotos/family3.png',
    'assets/images/fwdseapearldeluxefamilyroomphotos/family4.png',
],

'amenities' => [
    ['icon' => 'fas fa-wifi', 'name' => 'Free Wi-Fi'],
    ['icon' => 'fas fa-snowflake', 'name' => 'Air Conditioner'],
    ['icon' => 'fas fa-tv', 'name' => 'Flat-screen TV'],
    ['icon' => 'fas fa-glass-martini-alt', 'name' => 'Mini Fridge'],
    ['icon' => 'fas fa-mug-hot', 'name' => 'Electric Kettle'],
    ['icon' => 'fas fa-door-closed', 'name' => 'Wardrobe'],
    ['icon' => 'fas fa-bath', 'name' => 'En-suite Bathroom'],
    ['icon' => 'fas fa-shower', 'name' => 'Hot & Cold Water'],
    ['icon' => 'fas fa-couch', 'name' => 'Seating Area'],
    ['icon' => 'fas fa-mountain', 'name' => 'Garden View'],
    ['icon' => 'fas fa-box', 'name' => 'Toiletries'],
    ['icon' => 'fas fa-tint', 'name' => 'RO Water'],
],

'services' => [
    ['icon' => 'fas fa-broom', 'name' => 'Daily Housekeeping'],
    ['icon' => 'fas fa-concierge-bell', 'name' => 'Room Service'],
    ['icon' => 'fas fa-shirt', 'name' => 'Laundry Service'],
    ['icon' => 'fas fa-bell', 'name' => 'Wake-up Call'],
    ['icon' => 'fas fa-bed', 'name' => 'Extra Bed On Request'],
    ['icon' => 'fas fa-route', 'name' => 'Travel Assistance'],
    ['icon' => 'fas fa-box', 'name' => 'Toiletries'],
    ['icon' => 'fas fa-suitcase', 'name' => 'Luggage Assistance'],
    ['icon' => 'fas fa-user-doctor', 'name' => 'Doctor On Call'],
],

],   
        

        'deluxe-double-room' => [
            'name' => 'Deluxe Double Room',
            'offer' => '20% OFF',
            'price' => '₹1,600',
            'old_price' => '₹2,000',
            'rating' => '4.8',
            'reviews' => '25 Reviews',
            'guests' => '3 Guests',
            'bed' => '1 King Bed',
            'size' => '35 sqm',
            'max_guests' => '4',
            'base_adults' => 2, 
            'free_children' => 2,
            'child_free_max_age' => 5, 
            'max_extra_adults' => 1,
            'extra_adult_price' => 500,
            'view' => 'Garden View',

            'description' => 'Ideal for couples or two guests seeking extra comfort, with modern amenities and a peaceful atmosphere.',

'about_1' => 'Our Deluxe Double Room offers a comfortable and relaxing stay with modern amenities and a peaceful atmosphere.',

'about_2' => 'The room is thoughtfully designed for couples or guests looking for extra comfort, with a spacious interior and all the essentials for a pleasant stay.',

            'images' => [
    'assets/images/fwddeluxedoubleroom/_DSC0794.jpg',
],

'amenities' => [
    ['icon' => 'fas fa-wifi', 'name' => 'Free Wi-Fi'],
    ['icon' => 'fas fa-snowflake', 'name' => 'Air Conditioner'],
    ['icon' => 'fas fa-tv', 'name' => 'Flat-screen TV'],
    ['icon' => 'fas fa-tint', 'name' => 'RO Water'],
],

'services' => [
    ['icon' => 'fas fa-broom', 'name' => 'Daily Housekeeping'],
    ['icon' => 'fas fa-concierge-bell', 'name' => 'Room Service'],
    ['icon' => 'fas fa-shirt', 'name' => 'Laundry Service'],
    ['icon' => 'fas fa-bell', 'name' => 'Wake-up Call'],
    ['icon' => 'fas fa-bed', 'name' => 'Extra Bed On Request'],
    ['icon' => 'fas fa-route', 'name' => 'Travel Assistance'],
    ['icon' => 'fas fa-box', 'name' => 'Toiletries'],
    ['icon' => 'fas fa-suitcase', 'name' => 'Luggage Assistance'],
    ['icon' => 'fas fa-user-doctor', 'name' => 'Doctor On Call'],
],

],
        'standar-room' => [
            'name' => 'Standard Room',
            'offer' => '17% OFF',
            'price' => '₹1,500',
            'old_price' => '₹1,800',
            'rating' => '4.7',
            'reviews' => '20 Reviews',
            'guests' => '3 Guests',
            'bed' => '1 King Bed',
            'size' => '33 sqm',
            'max_guests' => '3',
            'base_adults' => 2, 
            'free_children' => 2, 
            'child_free_max_age' => 5, 
            'max_extra_adults' => 1,
            'extra_adult_price' => 500,
            'view' => 'Garden View',

            'description' => 'A cozy and comfortable room for a relaxing stay, designed with essential amenities for a pleasant visit.',

'about_1' => 'Our Standard Room is designed for guests looking for a comfortable and peaceful stay with all the essential amenities.',

'about_2' => 'The room offers a cozy interior, comfortable bedding and a relaxing atmosphere, making it a great choice for a pleasant stay.',

            'images' => [
    'assets/images/fwdstandardroom/_DSC0812.jpg',
],

'amenities' => [
    ['icon' => 'fas fa-wifi', 'name' => 'Free Wi-Fi'],
    ['icon' => 'fas fa-snowflake', 'name' => 'Air Conditioner'],
    ['icon' => 'fas fa-tv', 'name' => 'Flat-screen TV'],
    ['icon' => 'fas fa-tint', 'name' => 'RO Water'],
],

'services' => [
    ['icon' => 'fas fa-broom', 'name' => 'Daily Housekeeping'],
    ['icon' => 'fas fa-concierge-bell', 'name' => 'Room Service'],
    ['icon' => 'fas fa-shirt', 'name' => 'Laundry Service'],
    ['icon' => 'fas fa-bell', 'name' => 'Wake-up Call'],
    ['icon' => 'fas fa-bed', 'name' => 'Extra Bed On Request'],
    ['icon' => 'fas fa-route', 'name' => 'Travel Assistance'],
    ['icon' => 'fas fa-box', 'name' => 'Toiletries'],
    ['icon' => 'fas fa-suitcase', 'name' => 'Luggage Assistance'],
    ['icon' => 'fas fa-user-doctor', 'name' => 'Doctor On Call'],
],

],   // Standard Room close

];   // $rooms array close

if (!$slug || !isset($rooms[$slug])) {
    abort(404);
}

    $room = $rooms[$slug];

    return view('frontend.roomdetails', compact('room', 'slug'));
}

    function rooms()
    {
        return view('frontend.rooms');
    }
    function activity()
    {
        return view('frontend.activity');
    }
    function blogs()
    {
        return view('frontend.blogs');
    }
    function services()
    {
        return view('frontend.services');
    }
    function blogDetails()
    {
        return view('frontend.blog-details');
    }
    
   public function sendContact(Request $request)
{
    $request->validate([
        'name'    => 'nullable|string|max:255',
        'email'   => 'nullable|email',
        'phone'   => 'nullable|string|max:20',
        'message' => 'nullable|string',
    ]);

    $data = [
        'name'         => $request->input('name'),
        'email'        => $request->input('email'),
        'phone'        => $request->input('phone'),
        'subject'      => $request->input('subject'),
        'service_type' => $request->input('service_type'),
        'room_type'    => $request->input('room_type'),
        'guests'       => $request->input('guests'),
        'message'      => $request->input('message'),
        'source'       => $request->input('source'),
    ];

    try {
        Mail::to('seapearlhomestay059@gmail.com')->send(new ContactFormMail($data));

        return response()->json([
            'status'  => 'success',
            'message' => 'Thank you! Your message has been sent successfully.',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Sorry, something went wrong. Please try again later.',
        ], 500);
    }
} 
    
}
