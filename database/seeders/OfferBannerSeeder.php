<?php

namespace Database\Seeders;

use App\Models\OfferBanner;
use Illuminate\Database\Seeder;

class OfferBannerSeeder extends Seeder
{
    public function run(): void
    {
        OfferBanner::truncate();

        $banners = [
            // ============================================
            // SERVICE PAGE BANNERS (Bottom slider)
            // ============================================
            [
                'title'       => 'WhatsApp Offer',
                'category'    => null,
                'section'     => 'services_page',
                'image'       => 'assets/images/offer/offer.png',
                'link'        => 'https://wa.me/919933272874',
                'link_target' => '_blank',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Rooms Offer',
                'category'    => null,
                'section'     => 'services_page',
                'image'       => 'assets/images/offer/offer2.png',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'About Offer',
                'category'    => null,
                'section'     => 'services_page',
                'image'       => 'assets/images/offer/offer2.png',
                'link'        => '/about',
                'link_target' => '_self',
                'sort_order'  => 3,
            ],

            // ============================================
            // HOME PAGE — Exclusive Offers (top section)
            // ============================================
            [
                'title'       => 'Exclusive Deal 1',
                'category'    => null,
                'section'     => 'home_exclusive',
                'image'       => 'assets/images/offer/offer1.png',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Exclusive Deal 2',
                'category'    => null,
                'section'     => 'home_exclusive',
                'image'       => 'assets/images/offer/offer1.png',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Exclusive Deal 3',
                'category'    => null,
                'section'     => 'home_exclusive',
                'image'       => 'assets/images/offer/offer1.png',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 3,
            ],

            // ============================================
            // HOME PAGE — Special Offers (bottom section with tabs)
            // ============================================
            // Summer Special
            [
                'title'       => 'Summer Deal 1',
                'category'    => 'summer',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Summer Deal 2',
                'category'    => 'summer',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0734.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Summer Deal 3',
                'category'    => 'summer',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0736.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 3,
            ],

            // Festive Offer
            [
                'title'       => 'Festive Deal 1',
                'category'    => 'festive',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/ceb3d254d19cb2b879fe9d98b06ddc3e.png',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Festive Deal 2',
                'category'    => 'festive',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0746.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Festive Deal 3',
                'category'    => 'festive',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 3,
            ],

            // Honeymoon Package
            [
                'title'       => 'Honeymoon Deal 1',
                'category'    => 'honeymoon',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0736.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Honeymoon Deal 2',
                'category'    => 'honeymoon',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Honeymoon Deal 3',
                'category'    => 'honeymoon',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0746.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 3,
            ],

            // Early Bird Deal
            [
                'title'       => 'Early Bird Deal 1',
                'category'    => 'earlybird',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Early Bird Deal 2',
                'category'    => 'earlybird',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0734.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Early Bird Deal 3',
                'category'    => 'earlybird',
                'section'     => 'home_special',
                'image'       => 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg',
                'link'        => '/rooms',
                'link_target' => '_self',
                'sort_order'  => 3,
            ],
        ];

        foreach ($banners as $b) {
            OfferBanner::create($b);
        }

        $this->command->info('offer banners ' . count($banners) . ' offer banners seeded.');
    }
}
