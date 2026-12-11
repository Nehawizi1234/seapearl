<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ===== FOOTER =====
            ['key' => 'footer_newsletter_title',     'value' => 'Your Gateway to Andaman Safe, Reliable & Affordable Accommodation at Sea Pearl Homestay!', 'group' => 'footer', 'type' => 'textarea'],
            ['key' => 'footer_newsletter_placeholder', 'value' => 'Enter email',          'group' => 'footer', 'type' => 'text'],
            ['key' => 'footer_newsletter_button',    'value' => 'Subscribe',             'group' => 'footer', 'type' => 'text'],
            ['key' => 'footer_logo',                 'value' => 'assets/images/resources/logosea.png', 'group' => 'footer', 'type' => 'image'],
            ['key' => 'footer_about_text',           'value' => 'Unwind in Paradise! Experience Andaman with Comfort & Care at Sea Pearl Homestay', 'group' => 'footer', 'type' => 'textarea'],
            ['key' => 'footer_quick_links_title',    'value' => 'Quick Links',           'group' => 'footer', 'type' => 'text'],
            ['key' => 'footer_info_title',           'value' => 'Official info',         'group' => 'footer', 'type' => 'text'],
            ['key' => 'footer_phone_1',              'value' => '+91-9933272874',        'group' => 'footer', 'type' => 'text'],
            ['key' => 'footer_phone_2',              'value' => '+91-9933243567',        'group' => 'footer', 'type' => 'text'],
            ['key' => 'footer_email',                'value' => 'seapearlhomestay059@gmail.com', 'group' => 'footer', 'type' => 'text'],
            ['key' => 'footer_address',              'value' => 'Phonix Bay, road, opp. Mansha Palace, Marine Hill, Sri Vijaya Puram, Andaman and Nicobar Islands 744101', 'group' => 'footer', 'type' => 'textarea'],
            ['key' => 'footer_copyright',            'value' => '© Copywright 2025 by Sea Pearl Homestay. All Rights Reserved.', 'group' => 'footer', 'type' => 'text'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        $this->command->info('Settings seeded successfully (' . count($settings) . ' rows).');
    }
}
