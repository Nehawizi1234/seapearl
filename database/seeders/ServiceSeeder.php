<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::truncate();

        $services = [
            // ============ CAB SERVICES ============
            [
                'category'     => 'cab',
                'title'        => 'Hatchback',
                'description'  => 'Comfortable and budget-friendly cars for city rides, airport transfers and local sightseeing.',
                'image'        => 'assets/images/services/swift.png',
                'icon'         => 'icon-taxi',
                'button_text'  => 'Book Now',
                'button_modal' => 'cabBookingModal',
                'sort_order'   => 1,
            ],
            [
                'category'     => 'cab',
                'title'        => 'AC Sedan',
                'description'  => 'Enjoy a smooth and comfortable journey with our air-conditioned sedans for families and couples.',
                'image'        => 'assets/images/services/sedon.png',
                'icon'         => 'icon-taxi',
                'button_text'  => 'Book Now',
                'button_modal' => 'cabBookingModal',
                'sort_order'   => 2,
            ],
            [
                'category'     => 'cab',
                'title'        => 'AC SUV',
                'description'  => 'Spacious and comfortable SUVs, ideal for families, groups and long-distance island tours.',
                'image'        => 'assets/images/services/suv.png',
                'icon'         => 'icon-taxi',
                'button_text'  => 'Book Now',
                'button_modal' => 'cabBookingModal',
                'sort_order'   => 3,
            ],
            [
                'category'     => 'cab',
                'title'        => 'AC Tempo Traveller',
                'description'  => 'Travel together with ease in our spacious AC Tempo Travellers, perfect for groups and sightseeing.',
                'image'        => 'assets/images/services/tampo.png',
                'icon'         => 'icon-taxi',
                'button_text'  => 'Book Now',
                'button_modal' => 'cabBookingModal',
                'sort_order'   => 4,
            ],

            // ============ FERRY SERVICES ============
            [
                'category'     => 'ferry',
                'title'        => 'Nautika',
                'description'  => 'Fast and comfortable ferry services connecting the islands with safety and reliability.',
                'image'        => 'assets/images/services/nautika.png',
                'icon'         => 'icon-house',
                'button_text'  => 'Book Now',
                'button_modal' => 'ferryBookingModal',
                'sort_order'   => 1,
            ],
            [
                'category'     => 'ferry',
                'title'        => 'Makruzz',
                'description'  => 'Premium ferry service offering a smooth, comfortable and memorable sea journey.',
                'image'        => 'assets/images/services/makruzz.png',
                'icon'         => 'icon-taxi',
                'button_text'  => 'Book Now',
                'button_modal' => 'ferryBookingModal',
                'sort_order'   => 2,
            ],
            [
                'category'     => 'ferry',
                'title'        => 'Green Ocean',
                'description'  => 'Reliable and convenient ferry services for a safe and pleasant island transfer.',
                'image'        => 'assets/images/services/green.png',
                'icon'         => 'icon-icon-15154409',
                'button_text'  => 'Book Now',
                'button_modal' => 'ferryBookingModal',
                'sort_order'   => 3,
            ],
            [
                'category'     => 'ferry',
                'title'        => 'Magistic',
                'description'  => 'Premium ferry services offering a smooth, comfortable and memorable sea journey.',
                'image'        => 'assets/images/services/magistic.png',
                'icon'         => 'icon-icon-15154409',
                'button_text'  => 'Book Now',
                'button_modal' => 'ferryBookingModal',
                'sort_order'   => 4,
            ],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }

        $this->command->info('services ' . count($services) . ' services seeded.');
    }
}
