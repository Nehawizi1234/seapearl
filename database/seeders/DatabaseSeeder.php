<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            PageSeeder::class,
            GallerySeeder::class,
            BlogSeeder::class,
            ServiceSeeder::class,
            OfferBannerSeeder::class,
            ActivitySeeder::class,
            RoomSeeder::class,
            
        ]);
    }
}
