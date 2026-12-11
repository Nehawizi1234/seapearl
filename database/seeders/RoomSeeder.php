<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomAmenity;
use App\Models\RoomRatePlan;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // Purana data clear (dev me)
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        RoomRatePlan::truncate();
        RoomAmenity::truncate();
        Room::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $rooms = [
            // ================================================
            // 1. DELUXE FAMILY ROOM
            // ================================================
            [
                'slug'               => 'family-room',
                'name'               => 'Deluxe Family Room',
                'description'        => 'Spacious and elegantly designed room perfect for families. Enjoy a comfortable stay with modern amenities and beautiful interiors.',
                'about_1'            => 'Our Deluxe Family Room is perfect for families or small groups. It offers ample space, modern amenities and a relaxing ambience to make your stay truly memorable.',
                'about_2'            => 'The room features a comfortable king-size bed, spacious interiors and a private bathroom. Large windows bring in natural light and provide beautiful views of the surrounding greenery.',
                'price'              => '₹2,500',
                'old_price'          => '₹3,125',
                'offer'              => '25% OFF',
                'rating'             => '4.8',
                'reviews'            => '25 Reviews',
                'size'               => '320 sq.ft',
                'bed'                => '1 King Bed',
                'guests'             => '4 Guests',
                'view'               => 'Garden View',
                'total_rooms'        => 2,
                'base_adults'        => 5,
                'max_guests'         => 5,
                'free_children'      => 2,
                'child_free_max_age' => 5,
                'max_extra_adults'   => 2,
                'extra_adult_price'  => 500,
                'images'             => [
                    'assets/images/fwdseapearldeluxefamilyroomphotos/family.png',
                    'assets/images/fwdseapearldeluxefamilyroomphotos/family1.png',
                    'assets/images/fwdseapearldeluxefamilyroomphotos/family2.png',
                    'assets/images/fwdseapearldeluxefamilyroomphotos/family3.png',
                    'assets/images/fwdseapearldeluxefamilyroomphotos/family4.png',
                ],
                'hero_image'         => 'assets/images/fwdseapearldeluxefamilyroomphotos/family.png',
                'is_featured'        => true,
                'is_active'          => true,
                'sort_order'         => 1,
                'meta_title'         => 'Deluxe Family Room — Sea Pearl Homestay',
                'meta_description'   => 'Spacious deluxe family room with modern amenities in Andaman.',
            ],

            // ================================================
            // 2. DELUXE DOUBLE ROOM
            // ================================================
            [
                'slug'               => 'deluxe-double-room',
                'name'               => 'Deluxe Double Room',
                'description'        => 'Ideal for couples or two guests seeking extra comfort, with modern amenities and a peaceful atmosphere.',
                'about_1'            => 'Our Deluxe Double Room offers a comfortable and relaxing stay with modern amenities and a peaceful atmosphere.',
                'about_2'            => 'The room is thoughtfully designed for couples or guests looking for extra comfort, with a spacious interior and all the essentials for a pleasant stay.',
                'price'              => '₹1,600',
                'old_price'          => '₹2,000',
                'offer'              => '20% OFF',
                'rating'             => '4.8',
                'reviews'            => '25 Reviews',
                'size'               => '35 sqm',
                'bed'                => '1 King Bed',
                'guests'             => '3 Guests',
                'view'               => 'Garden View',
                'total_rooms'        => 2,
                'base_adults'        => 2,
                'max_guests'         => 4,
                'free_children'      => 2,
                'child_free_max_age' => 5,
                'max_extra_adults'   => 1,
                'extra_adult_price'  => 500,
                'images'             => [
                    'assets/images/fwddeluxedoubleroom/_DSC0794.jpg',
                ],
                'hero_image'         => 'assets/images/fwddeluxedoubleroom/_DSC0794.jpg',
                'is_featured'        => true,
                'is_active'          => true,
                'sort_order'         => 2,
                'meta_title'         => 'Deluxe Double Room — Sea Pearl Homestay',
                'meta_description'   => 'Comfortable deluxe double room ideal for couples.',
            ],

            // ================================================
            // 3. STANDARD ROOM
            // ================================================
            [
                'slug'               => 'standar-room',
                'name'               => 'Standard Room',
                'description'        => 'A cozy and comfortable room for a relaxing stay, designed with essential amenities for a pleasant visit.',
                'about_1'            => 'Our Standard Room is designed for guests looking for a comfortable and peaceful stay with all the essential amenities.',
                'about_2'            => 'The room offers a cozy interior, comfortable bedding and a relaxing atmosphere, making it a great choice for a pleasant stay.',
                'price'              => '₹1,500',
                'old_price'          => '₹1,800',
                'offer'              => '17% OFF',
                'rating'             => '4.7',
                'reviews'            => '20 Reviews',
                'size'               => '33 sqm',
                'bed'                => '1 King Bed',
                'guests'             => '3 Guests',
                'view'               => 'Garden View',
                'total_rooms'        => 1,
                'base_adults'        => 2,
                'max_guests'         => 3,
                'free_children'      => 2,
                'child_free_max_age' => 5,
                'max_extra_adults'   => 1,
                'extra_adult_price'  => 500,
                'images'             => [
                    'assets/images/fwdstandardroom/_DSC0812.jpg',
                ],
                'hero_image'         => 'assets/images/fwdstandardroom/_DSC0812.jpg',
                'is_featured'        => false,
                'is_active'          => true,
                'sort_order'         => 3,
                'meta_title'         => 'Standard Room — Sea Pearl Homestay',
                'meta_description'   => 'Cozy standard room with essential amenities.',
            ],
        ];

        foreach ($rooms as $roomData) {
            $room = Room::create($roomData);

            // ============ AMENITIES ============
            if ($room->slug === 'family-room') {
                $amenities = [
                    ['fas fa-wifi', 'Free Wi-Fi'],
                    ['fas fa-snowflake', 'Air Conditioner'],
                    ['fas fa-tv', 'Flat-screen TV'],
                    ['fas fa-glass-martini-alt', 'Mini Fridge'],
                    ['fas fa-mug-hot', 'Electric Kettle'],
                    ['fas fa-door-closed', 'Wardrobe'],
                    ['fas fa-bath', 'En-suite Bathroom'],
                    ['fas fa-shower', 'Hot & Cold Water'],
                    ['fas fa-couch', 'Seating Area'],
                    ['fas fa-mountain', 'Garden View'],
                    ['fas fa-box', 'Toiletries'],
                    ['fas fa-tint', 'RO Water'],
                ];
                $services = [
                    ['fas fa-broom', 'Daily Housekeeping'],
                    ['fas fa-concierge-bell', 'Room Service'],
                    ['fas fa-shirt', 'Laundry Service'],
                    ['fas fa-bell', 'Wake-up Call'],
                    ['fas fa-bed', 'Extra Bed On Request'],
                    ['fas fa-route', 'Travel Assistance'],
                    ['fas fa-box', 'Toiletries'],
                    ['fas fa-suitcase', 'Luggage Assistance'],
                    ['fas fa-user-doctor', 'Doctor On Call'],
                ];
            } elseif ($room->slug === 'deluxe-double-room') {
                $amenities = [
                    ['fas fa-wifi', 'Free Wi-Fi'],
                    ['fas fa-snowflake', 'Air Conditioner'],
                    ['fas fa-tv', 'Flat-screen TV'],
                    ['fas fa-tint', 'RO Water'],
                ];
                $services = [
                    ['fas fa-broom', 'Daily Housekeeping'],
                    ['fas fa-concierge-bell', 'Room Service'],
                    ['fas fa-shirt', 'Laundry Service'],
                    ['fas fa-bell', 'Wake-up Call'],
                    ['fas fa-bed', 'Extra Bed On Request'],
                    ['fas fa-route', 'Travel Assistance'],
                    ['fas fa-box', 'Toiletries'],
                    ['fas fa-suitcase', 'Luggage Assistance'],
                    ['fas fa-user-doctor', 'Doctor On Call'],
                ];
            } else {
                $amenities = [
                    ['fas fa-wifi', 'Free Wi-Fi'],
                    ['fas fa-snowflake', 'Air Conditioner'],
                    ['fas fa-tv', 'Flat-screen TV'],
                    ['fas fa-tint', 'RO Water'],
                ];
                $services = [
                    ['fas fa-broom', 'Daily Housekeeping'],
                    ['fas fa-concierge-bell', 'Room Service'],
                    ['fas fa-shirt', 'Laundry Service'],
                    ['fas fa-bell', 'Wake-up Call'],
                    ['fas fa-bed', 'Extra Bed On Request'],
                    ['fas fa-route', 'Travel Assistance'],
                    ['fas fa-box', 'Toiletries'],
                    ['fas fa-suitcase', 'Luggage Assistance'],
                    ['fas fa-user-doctor', 'Doctor On Call'],
                ];
            }

            foreach ($amenities as $i => $a) {
                RoomAmenity::create([
                    'room_id'    => $room->id,
                    'icon'       => $a[0],
                    'name'       => $a[1],
                    'type'       => 'amenity',
                    'sort_order' => $i + 1,
                ]);
            }

            foreach ($services as $i => $s) {
                RoomAmenity::create([
                    'room_id'    => $room->id,
                    'icon'       => $s[0],
                    'name'       => $s[1],
                    'type'       => 'service',
                    'sort_order' => $i + 1,
                ]);
            }

            // ============ RATE PLANS ============
            $priceRaw = (int) preg_replace('/[^0-9]/', '', $roomData['price']);

            $ratePlans = [
                [
                    'name'       => 'Room Only',
                    'badge'      => null,
                    'features'   => ['Room only – no meals included', 'Stay in well-appointed room'],
                    'old_price'  => $roomData['old_price'],
                    'price'      => $roomData['price'],
                    'price_raw'  => $priceRaw,
                    'offer'      => $roomData['offer'],
                    'tax_note'   => '+ Taxes & Fees / night',
                    'description' => 'Basic stay with access to all in-room amenities. No meals or add-ons included.',
                ],
                [
                    'name'       => 'Room With Breakfast',
                    'badge'      => 'Most Booked',
                    'features'   => ['Breakfast included for 2 guests', 'Stay in well-appointed room'],
                    'old_price'  => $roomData['old_price'],
                    'price'      => $roomData['price'],
                    'price_raw'  => $priceRaw,
                    'offer'      => $roomData['offer'],
                    'tax_note'   => '+ Taxes & Fees / night',
                    'description' => 'Start your day with a complimentary breakfast for two guests.',
                ],
                [
                    'name'       => 'Room With Free Cancellation',
                    'badge'      => null,
                    'features'   => [
                        'Free cancellation till 24 hrs before check-in',
                        'Stay in well-appointed room',
                    ],
                    'old_price'  => $roomData['old_price'],
                    'price'      => $roomData['price'],
                    'price_raw'  => $priceRaw,
                    'offer'      => $roomData['offer'],
                    'tax_note'   => '+ Taxes & Fees / night',
                    'description' => 'Flexible plan — cancel free of charge up to 24 hours before check-in.',
                ],
            ];

            foreach ($ratePlans as $i => $plan) {
                RoomRatePlan::create([
                    'room_id'     => $room->id,
                    'name'        => $plan['name'],
                    'badge'       => $plan['badge'],
                    'description' => $plan['description'],
                    'features'    => $plan['features'],
                    'old_price'   => $plan['old_price'],
                    'price'       => $plan['price'],
                    'price_raw'   => $plan['price_raw'],
                    'offer'       => $plan['offer'],
                    'tax_note'    => $plan['tax_note'],
                    'is_active'   => true,
                    'sort_order'  => $i + 1,
                ]);
            }
        }

        $this->command->info('rooms ' . count($rooms) . ' rooms seeded with amenities + rate plans.');
    }
}
