<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        Activity::truncate();

        $activities = [
            [
                'category_label'   => 'SCUBA DIVING',
                'title'            => 'Boat Dive',
                'description'      => 'Untouched corals filled with colorful fish.',
                'image'            => 'assets/images/services/scuba-diving (1).jpg',
                'icon'             => 'fas fa-ship',
                'price_label'      => 'Price',
                'price'            => '5500/Person',
                'whatsapp_message' => 'book Boat Dive',
                'sort_order'       => 1,
            ],
            [
                'category_label'   => 'SCUBA DIVING',
                'title'            => 'Shore Dive',
                'description'      => 'Alive corals create a stunning underwater scene.',
                'image'            => 'assets/images/services/underwater-portrait-scuba-diver-exploring-sea-world.png',
                'icon'             => 'fas fa-water',
                'price_label'      => 'Price',
                'price'            => '3500/Person',
                'whatsapp_message' => 'book Shore Dive',
                'sort_order'       => 2,
            ],
            [
                'category_label'   => 'ELEPHANT BEACH ACTIVITIES',
                'title'            => 'Semi Submarine',
                'description'      => 'Explore pristine waters and stunning mangroves.',
                'image'            => 'assets/images/services/semi.png',
                'icon'             => 'fas fa-anchor',
                'price_label'      => 'Price',
                'price'            => '3500/Person',
                'whatsapp_message' => 'book Semi Submarine',
                'sort_order'       => 3,
            ],
            [
                'category_label'   => 'ELEPHANT BEACH ACTIVITIES',
                'title'            => 'Sea Walk',
                'description'      => 'Experience the uniqueness of Andaman Sea Walk',
                'image'            => 'assets/images/services/scuba-diving3.jpg',
                'icon'             => 'fas fa-shoe-prints',
                'price_label'      => 'Price',
                'price'            => '3800/Person',
                'whatsapp_message' => 'book Sea Walk',
                'sort_order'       => 4,
            ],
            [
                'category_label'   => 'ELEPHANT BEACH ACTIVITIES',
                'title'            => 'Parasailing',
                'description'      => 'Soar high above the sea with breathtaking views.',
                'image'            => 'assets/images/services/closeup-man-parachuting-near-ground-with-red-parachute-daylight.png',
                'icon'             => 'fas fa-wind',
                'price_label'      => 'Price',
                'price'            => '3500/Person',
                'whatsapp_message' => 'book Parasailing',
                'sort_order'       => 5,
            ],
            [
                'category_label'   => 'ELEPHANT BEACH ACTIVITIES',
                'title'            => 'Sea Scooter',
                'description'      => 'Trek through scenic trails and embrace nature.',
                'image'            => 'assets/images/services/snorkeling-123882.jpg',
                'icon'             => 'fas fa-motorcycle',
                'price_label'      => 'Price',
                'price'            => '4500/Person',
                'whatsapp_message' => 'book Sea Scooter',
                'sort_order'       => 6,
            ],
            [
                'category_label'   => 'ELEPHANT BEACH ACTIVITIES',
                'title'            => 'Jet Ski',
                'description'      => 'Waves and sea create a grand experience.',
                'image'            => 'assets/images/services/jet-skiing-123888.png',
                'icon'             => 'fas fa-water',
                'price_label'      => 'Price',
                'price'            => '800/Person',
                'whatsapp_message' => 'book Jet Ski',
                'sort_order'       => 7,
            ],
            [
                'category_label'   => 'ELEPHANT BEACH ACTIVITIES',
                'title'            => 'Rides (Banana, Sofa, Bumper etc.)',
                'description'      => 'Trek through scenic trails and embrace nature.',
                'image'            => 'assets/images/services/trekking.jpg',
                'icon'             => 'fas fa-umbrella-beach',
                'price_label'      => 'Any Ride',
                'price'            => '(price not given)',
                'whatsapp_message' => 'book Rides (Banana, Sofa, Bumper etc.)',
                'sort_order'       => 8,
            ],
            [
                'category_label'   => 'ELEPHANT BEACH ACTIVITIES',
                'title'            => 'Dolphin Glass Boat',
                'description'      => "Explore Andaman's underwater beauty, dry feet.",
                'image'            => 'assets/images/services/dolphin-glass-bottom-bota-123883.jpg',
                'icon'             => 'fas fa-fish',
                'price_label'      => 'Price',
                'price'            => '3500/person',
                'whatsapp_message' => 'book Dolphin Glass Boat',
                'sort_order'       => 9,
            ],
        ];

        foreach ($activities as $a) {
            Activity::create(array_merge($a, [
                'button_text' => 'Book Now',
                'show_price'  => true,
                'is_active'   => true,
            ]));
        }

        $this->command->info('activities' . count($activities) . ' activities seeded.');
    }
}
