<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionField;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== HOME PAGE ====================
        $home = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'name'             => 'Home Page',
                'meta_title'       => 'Sea Pearl Homestay — Andaman',
                'meta_description' => 'Experience unforgettable luxury at our Andaman resort.',
                'sort_order'       => 1,
            ]
        );

        // ---------- Hero Slider Section ----------
        $hero = PageSection::updateOrCreate(
            ['page_id' => $home->id, 'key' => 'hero'],
            ['name' => 'Hero Slider', 'sort_order' => 1]
        );
        $this->seedFields($hero->id, [
            ['slide1_subtitle', 'Slide 1 — Subtitle', 'text',     'Welcome to Sea Pearl'],
            ['slide1_title',    'Slide 1 — Title',    'textarea', 'Experience <span>unforgettable</span> <br> <span>luxury</span> at our <br><span>Andaman resort</span>'],
            ['slide1_text',     'Slide 1 — Text',     'textarea', 'Discover pristine beaches, crystal-clear waters, and exquisite hospitality for a memorable Andaman holiday.'],
            ['slide1_image',    'Slide 1 — Background Image', 'image', 'assets/images/resources/_DSC0697.JPG'],

            ['slide2_subtitle', 'Slide 2 — Subtitle', 'text',     'Stay in Style'],
            ['slide2_title',    'Slide 2 — Title',    'textarea', 'Elegant rooms, <span>world</span> <br> <span>class service,</span> and <br> unforgettable views'],
            ['slide2_text',     'Slide 2 — Text',     'textarea', 'Relax in modern rooms, enjoy breathtaking vistas, and make your Andaman stay extraordinary.'],
            ['slide2_image',    'Slide 2 — Background Image', 'image', 'assets/images/fwdstandardroom/_DSC0812.jpg'],

            ['slide3_subtitle', 'Slide 3 — Subtitle', 'text',     'A Getaway You Deserve'],
            ['slide3_title',    'Slide 3 — Title',    'textarea', 'Relax, recharge, and <br> enjoy <span>nature\'s beauty</span> <br> in comfort'],
            ['slide3_text',     'Slide 3 — Text',     'textarea', 'Explore unspoiled beaches, tropical landscapes, and peaceful retreats at Sea Pearl Homestay.'],
            ['slide3_image',    'Slide 3 — Background Image', 'image', 'assets/images/fwddeluxedoubleroom/_DSC0794.jpg'],

            ['review_count',    'Reviews Count',      'text',     '2500'],
            ['review_suffix',   'Reviews Suffix',     'text',     'k+'],
            ['button_text',     'Button Text',        'text',     'Discover More'],
            ['button_link',     'Button Link',        'url',      '/about'],
        ]);

        // ---------- About Us Section (Home) ----------
        $homeAbout = PageSection::updateOrCreate(
            ['page_id' => $home->id, 'key' => 'about_us'],
            ['name' => 'About Us Section', 'sort_order' => 2]
        );
        $this->seedFields($homeAbout->id, [
            ['tagline',     'Tagline',      'text',     'About Us'],
            ['heading',     'Heading',      'text',     'Welcome To Our Sea Pearl Homestay In The City.'],
            ['paragraph_1', 'Paragraph 1',  'textarea', 'Sea Pearl Homestay is counted amongst the leading travel agencies in Port Blair...'],

            // 4 Points
            ['point_1_icon', 'Point 1 Icon', 'text', 'icon-star'],
            ['point_1_text', 'Point 1 Text', 'text', '350 Best Rooms 5 Star'],
            ['point_2_icon', 'Point 2 Icon', 'text', 'icon-thin'],
            ['point_2_text', 'Point 2 Text', 'text', 'Double Whirlpool Jacuzzi Tub'],
            ['point_3_icon', 'Point 3 Icon', 'text', 'icon-coffee-cup'],
            ['point_3_text', 'Point 3 Text', 'text', 'Breakfast each morning'],
            ['point_4_icon', 'Point 4 Icon', 'text', 'icon-cheers'],
            ['point_4_text', 'Point 4 Text', 'text', 'Wet Bar with Refrigerator'],

            // ==========================================
            // GALLERY TAB IMAGES (5 images)
            // ==========================================
            ['gallery_1_image', 'Gallery 1 — Image', 'image', 'assets/images/resources/about-one-king-room-img-1-1.jpg'],
            ['gallery_1_tag',   'Gallery 1 — Tag',   'text',  'Outer View'],

            ['gallery_2_image', 'Gallery 2 — Image', 'image', 'assets/images/resources/about-one-king-room-img-1-2.jpg'],
            ['gallery_2_tag',   'Gallery 2 — Tag',   'text',  'Dining Lobby'],

            ['gallery_3_image', 'Gallery 3 — Image', 'image', 'assets/images/resources/about-one-king-room-img-1-3.jpg'],
            ['gallery_3_tag',   'Gallery 3 — Tag',   'text',  'Dining Lobby'],

            ['gallery_4_image', 'Gallery 4 — Image', 'image', 'assets/images/resources/about-one-king-room-img-1-4.jpg'],
            ['gallery_4_tag',   'Gallery 4 — Tag',   'text',  'Reception'],

            ['gallery_5_image', 'Gallery 5 — Image', 'image', 'assets/images/resources/about-one-king-room-img-1-5.jpg'],
            ['gallery_5_tag',   'Gallery 5 — Tag',   'text',  'Reception'],
        ]);

        // ---------- Exclusive Offers Heading ----------
        $homeExclusive = PageSection::updateOrCreate(
            ['page_id' => $home->id, 'key' => 'exclusive_offers'],
            ['name' => 'Exclusive Offers Section', 'sort_order' => 3]
        );
        $this->seedFields($homeExclusive->id, [
            ['tagline', 'Tagline', 'text', 'Exclusive Offers'],
            ['heading', 'Heading', 'text', 'Special Deals Just for <span>You</span>'],
        ]);

        // ---------- Rooms Section Heading ----------
        $homeRooms = PageSection::updateOrCreate(
            ['page_id' => $home->id, 'key' => 'rooms'],
            ['name' => 'Rooms Section', 'sort_order' => 4]
        );
        $this->seedFields($homeRooms->id, [
            ['eyebrow',   'Eyebrow (small top text)', 'text', 'SEA PEARL HOME STAY'],
            ['heading',   'Heading',                  'text', 'Our Rooms & <span>Suites</span>'],
            ['subheading', 'Subheading',               'textarea', 'Comfortable stays with modern amenities and warm hospitality. Choose the perfect room for your stay.'],
            ['button_text', 'Button Text',             'text', 'View All Rooms'],
        ]);

        // ---------- Activities Section Heading ----------
        $homeActivities = PageSection::updateOrCreate(
            ['page_id' => $home->id, 'key' => 'activities'],
            ['name' => 'Activities Section', 'sort_order' => 5]
        );
        $this->seedFields($homeActivities->id, [
            ['tagline',    'Tagline',    'text', 'Activities'],
            ['heading',    'Heading',    'text', 'Our <span>Activities</span>'],
            ['button_text', 'Button Text', 'text', 'View All Activity'],
        ]);

        // ---------- Special Offers Heading ----------
        $homeSpecial = PageSection::updateOrCreate(
            ['page_id' => $home->id, 'key' => 'special_offers'],
            ['name' => 'Special Offers Section', 'sort_order' => 6]
        );
        $this->seedFields($homeSpecial->id, [
            ['tagline', 'Tagline', 'text', 'Special Offers'],
            ['heading', 'Heading', 'text', 'Deals crafted for every<br>season <span>book & save</span>'],

            // Tab Labels (editable)
            ['tab_summer_label',    'Tab — Summer',    'text', 'Summer Special'],
            ['tab_festive_label',   'Tab — Festive',   'text', 'Festive Offer'],
            ['tab_honeymoon_label', 'Tab — Honeymoon', 'text', 'Honeymoon Package'],
            ['tab_earlybird_label', 'Tab — Early Bird', 'text', 'Early Bird Deal'],
        ]);

        // ---------- Blogs Section Heading ----------
        $homeBlogs = PageSection::updateOrCreate(
            ['page_id' => $home->id, 'key' => 'blogs'],
            ['name' => 'Blogs Section', 'sort_order' => 7]
        );
        $this->seedFields($homeBlogs->id, [
            ['tagline',    'Tagline',    'text', 'Blogs'],
            ['heading',    'Heading',    'text', 'Our <span>Blogs</span>'],
            ['button_text', 'Button Text', 'text', 'View All blogs'],
        ]);

        // ==================== CONTACT PAGE ====================
        $contact = Page::updateOrCreate(
            ['slug' => 'contact'],
            [
                'name'             => 'Contact Page',
                'meta_title'       => 'Contact Us — Sea Pearl Homestay',
                'meta_description' => 'Get in touch with Sea Pearl Homestay in Port Blair, Andaman.',
                'sort_order'       => 2,
            ]
        );

        // Banner
        $contactBanner = PageSection::updateOrCreate(
            ['page_id' => $contact->id, 'key' => 'banner'],
            ['name' => 'Page Banner', 'sort_order' => 1]
        );
        $this->seedFields($contactBanner->id, [
            ['heading',         'Banner Heading',          'text',  'Contact'],
            ['breadcrumb_home', 'Breadcrumb — Home Text',  'text',  'Home'],
            ['breadcrumb_cur',  'Breadcrumb — Current',    'text',  'Contact'],
            ['background',      'Background Image',        'image', 'assets/images/backgrounds/page-header-bg.jpg'],
        ]);

        // Info cards
        $info = PageSection::updateOrCreate(
            ['page_id' => $contact->id, 'key' => 'info'],
            ['name' => 'Contact Info Cards', 'sort_order' => 2]
        );
        $this->seedFields($info->id, [
            ['card1_icon',  'Card 1 — Icon Class', 'text',     'icon-call'],
            ['card1_label', 'Card 1 — Label',      'text',     'Call Us'],
            ['card1_line1', 'Card 1 — Phone 1',    'text',     '+91-9933272874'],
            ['card1_line2', 'Card 1 — Phone 2',    'text',     '+91-9933243567'],

            ['card2_icon',  'Card 2 — Icon Class', 'text',     'icon-mail'],
            ['card2_label', 'Card 2 — Label',      'text',     'Mail Us'],
            ['card2_line1', 'Card 2 — Email 1',    'text',     'seapearlhomestay059@gmail.com'],
            ['card2_line2', 'Card 2 — Email 2',    'text',     'nishahomestay4682@gmail.com'],

            ['card3_icon',  'Card 3 — Icon Class', 'text',     'icon-pin'],
            ['card3_label', 'Card 3 — Label',      'text',     'Our Address'],
            ['card3_line1', 'Card 3 — Address',    'textarea', 'Phonix Bay, road, opp. Mansha Palace, Marine Hill, Sri Vijaya Puram, Andaman and Nicobar Islands 744101'],
        ]);

        // Form + Map
        $form = PageSection::updateOrCreate(
            ['page_id' => $contact->id, 'key' => 'form'],
            ['name' => 'Contact Form & Map', 'sort_order' => 3]
        );
        $this->seedFields($form->id, [
            ['form_title',  'Form Title',            'text',     'Get A Free Quote'],
            ['submit_text', 'Submit Button Text',    'text',     'Send A Message'],
            ['map_embed',   'Google Map iframe src', 'textarea', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3907.254793667222!2d92.73237637481903!3d11.67634638853253!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3088959e9b1481eb%3A0x7eb8dd4f5f68adfe!2sMPGM%2BGXH%20Marine%20Dockyard%2C%20Cholunga%20Wharf%2C%20Phoenix%20Bay%2C%20Sri%20Vijaya%20Puram%2C%20Andaman%20and%20Nicobar%20Islands%20744101!5e0!3m2!1sen!2sin!4v1764423929080!5m2!1sen!2sin'],
        ]);

        // ==================== GALLERY PAGE ====================
        $gallery = Page::updateOrCreate(
            ['slug' => 'gallery'],
            [
                'name'             => 'Gallery Page',
                'meta_title'       => 'Gallery — Sea Pearl Homestay',
                'meta_description' => 'Explore our gallery of rooms, reception, dining and Andaman views.',
                'sort_order'       => 3,
            ]
        );

        // Banner Section
        $galleryBanner = PageSection::updateOrCreate(
            ['page_id' => $gallery->id, 'key' => 'banner'],
            ['name' => 'Page Banner', 'sort_order' => 1]
        );
        $this->seedFields($galleryBanner->id, [
            ['heading',         'Banner Heading',          'text',  'Our Gallery'],
            ['breadcrumb_home', 'Breadcrumb — Home Text',  'text',  'Home'],
            ['breadcrumb_cur',  'Breadcrumb — Current',    'text',  'Our Gallery'],
            ['background',      'Background Image',        'image', 'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg'],
        ]);
        // ==================== BLOGS PAGE ====================
        $blogs = Page::updateOrCreate(
            ['slug' => 'blogs'],
            [
                'name'             => 'Blogs Page',
                'meta_title'       => 'Blogs — Sea Pearl Homestay',
                'meta_description' => 'Read travel tips, stories, and hotel updates.',
                'sort_order'       => 4,
            ]
        );

        $blogsBanner = PageSection::updateOrCreate(
            ['page_id' => $blogs->id, 'key' => 'banner'],
            ['name' => 'Page Banner', 'sort_order' => 1]
        );
        $this->seedFields($blogsBanner->id, [
            ['heading',         'Banner Heading',          'text',  'Blogs'],
            ['breadcrumb_home', 'Breadcrumb — Home Text',  'text',  'Home'],
            ['breadcrumb_cur',  'Breadcrumb — Current',    'text',  'Blogs'],
            ['background',      'Background Image',        'image', 'assets/images/backgrounds/page-header-bg.jpg'],
        ]);

        // ==================== BLOG DETAIL PAGE ====================
        $blogDetail = Page::updateOrCreate(
            ['slug' => 'blog-detail'],
            [
                'name'             => 'Blog Detail Page',
                'meta_title'       => 'Blog Detail — Sea Pearl Homestay',
                'meta_description' => 'Read the full article.',
                'sort_order'       => 5,
            ]
        );

        $blogDetailBanner = PageSection::updateOrCreate(
            ['page_id' => $blogDetail->id, 'key' => 'banner'],
            ['name' => 'Page Banner', 'sort_order' => 1]
        );
        $this->seedFields($blogDetailBanner->id, [
            ['heading',         'Banner Heading',          'text',  'Blogs Details'],
            ['breadcrumb_home', 'Breadcrumb — Home Text',  'text',  'Home'],
            ['breadcrumb_cur',  'Breadcrumb — Current',    'text',  'Blogs Details'],
            ['background',      'Background Image',        'image', 'assets/images/backgrounds/page-header-bg.jpg'],
        ]);
        // ==================== SERVICES PAGE ====================
        $services = Page::updateOrCreate(
            ['slug' => 'services'],
            [
                'name'             => 'Services Page',
                'meta_title'       => 'Services — Sea Pearl Homestay',
                'meta_description' => 'Cab services, ferry bookings and island travel assistance in Andaman.',
                'sort_order'       => 6,
            ]
        );

        // Banner Section
        $servicesBanner = PageSection::updateOrCreate(
            ['page_id' => $services->id, 'key' => 'banner'],
            ['name' => 'Page Banner', 'sort_order' => 1]
        );
        $this->seedFields($servicesBanner->id, [
            ['heading',         'Banner Heading',          'text',  'Services'],
            ['breadcrumb_home', 'Breadcrumb — Home Text',  'text',  'Home'],
            ['breadcrumb_cur',  'Breadcrumb — Current',    'text',  'Services'],
            ['background',      'Background Image',        'image', 'assets/images/backgrounds/page-header-bg.jpg'],
        ]);

        // Cab Section Heading
        $cabSection = PageSection::updateOrCreate(
            ['page_id' => $services->id, 'key' => 'cab'],
            ['name' => 'Cab Services Section', 'sort_order' => 2]
        );
        $this->seedFields($cabSection->id, [
            ['tagline',    'Tagline',    'text',     'Cab Services'],
            ['heading',    'Heading',    'text',     'Comfortable Rides, Wherever You Go'],
            ['subheading', 'Subheading', 'textarea', 'Reliable and comfortable cars for airport transfers, local travel and island sightseeing.'],
        ]);

        // Ferry Section Heading
        $ferrySection = PageSection::updateOrCreate(
            ['page_id' => $services->id, 'key' => 'ferry'],
            ['name' => 'Ferry Services Section', 'sort_order' => 3]
        );
        $this->seedFields($ferrySection->id, [
            ['tagline',    'Tagline',    'text',     'Ferry & Boat Booking'],
            ['heading',    'Heading',    'text',     'Seamless Island Travel by Sea'],
            ['subheading', 'Subheading', 'textarea', 'Book ferries and boats easily for a smooth and comfortable journey across the beautiful Andaman Islands.'],
        ]);
        // ==================== ACTIVITY PAGE ====================
        $activity = Page::updateOrCreate(
            ['slug' => 'activity'],
            [
                'name'             => 'Activity Page',
                'meta_title'       => 'Activities — Sea Pearl Homestay',
                'meta_description' => 'Scuba diving, sea walk, parasailing, jet ski and other adventure activities in Andaman.',
                'sort_order'       => 7,
            ]
        );

        // Banner Section
        $activityBanner = PageSection::updateOrCreate(
            ['page_id' => $activity->id, 'key' => 'banner'],
            ['name' => 'Page Banner', 'sort_order' => 1]
        );
        $this->seedFields($activityBanner->id, [
            ['heading',         'Banner Heading',          'text',  'Activity'],
            ['breadcrumb_home', 'Breadcrumb — Home Text',  'text',  'Home'],
            ['breadcrumb_cur',  'Breadcrumb — Current',    'text',  'Activity'],
            ['background',      'Background Image',        'image', 'assets/images/backgrounds/page-header-bg.jpg'],
        ]);

        // Main Section Heading
        $activityMain = PageSection::updateOrCreate(
            ['page_id' => $activity->id, 'key' => 'main'],
            ['name' => 'Main Section', 'sort_order' => 2]
        );
        $this->seedFields($activityMain->id, [
            ['tagline', 'Tagline', 'text', 'Activities'],
            ['heading', 'Heading', 'text', 'Our <span>Activities</span>'],
        ]);
        // ==================== ABOUT PAGE ====================
        $about = Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'name'             => 'About Page',
                'meta_title'       => 'About Us — Sea Pearl Homestay',
                'meta_description' => 'Learn about Sea Pearl Homestay — a home away from home in Andaman.',
                'sort_order'       => 5,
            ]
        );

        // ---------- Hero Banner ----------
        $aboutHero = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'hero'],
            ['name' => 'Hero Banner', 'sort_order' => 1]
        );
        $this->seedFields($aboutHero->id, [
            ['label',      'Label',           'text',     'About Sea Pearl Homestay'],
            ['heading',    'Heading',         'text',     'Your Home Away From Home in Andaman'],
            ['subheading', 'Subheading',      'textarea', 'A comfortable stay, warm hospitality and local travel assistance — everything you need for a memorable Andaman experience.'],
            ['button_text', 'Button Text',     'text',     'Explore Our Stay'],
            ['button_link', 'Button Link',     'url',      '/rooms'],
            ['background', 'Background Image', 'image',    'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg'],
        ]);

        // ---------- About Us Section ----------
        $aboutMain = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'about_us'],
            ['name' => 'About Us Section', 'sort_order' => 2]
        );
        $this->seedFields($aboutMain->id, [
            ['tagline',     'Tagline',      'text',     'ABOUT US'],
            ['heading',     'Heading',      'text',     'Welcome To Our Sea Pearl Homestay In The City.'],
            ['paragraph_1', 'Paragraph 1',  'textarea', 'Sea Pearl Homestay is counted amongst the leading travel agencies in Port Blair. We are in the business of serving a good stay for the coming tourists to our islands and get them a better time in these islands. We are offering a wide variety of travel services to tourists all over the world.'],
            ['paragraph_2', 'Paragraph 2',  'textarea', 'Sea Pearl Homestay is counted amongst the leading travel agencies in Port Blair. We are in the business of serving a good stay for the coming tourists to our islands and get them a better time in these islands. We are offering a wide variety of travel services to tourists all over the world.'],
            ['image_1',     'Image 1',      'image',    'assets/images/resources/about1.png'],
            ['image_2',     'Image 2',      'image',    'assets/images/resources/about2.png'],
            ['years',       'Years Count',  'text',     '25'],
        ]);

        // ---------- Our Story ----------
        $aboutStory = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'story'],
            ['name' => 'Our Story Section', 'sort_order' => 3]
        );
        $this->seedFields($aboutStory->id, [
            ['label',      'Label',      'text',     'Our Story'],
            ['heading',    'Heading',    'text',     'A Journey Built Around Comfort, Care & Andaman'],
            ['image',      'Image',      'image',    'assets/images/resources/about1.png'],
            ['paragraph_1', 'Paragraph 1', 'textarea', 'Sea Pearl Homestay started with a simple idea — to create a home-like experience for travellers in Andaman. What began as a passion for hospitality has grown into a place where guests can relax, explore and feel truly at home.'],
            ['paragraph_2', 'Paragraph 2', 'textarea', 'With a focus on comfort, personalised service and local support, we aim to make your Andaman journey easier, more enjoyable and unforgettable.'],
            ['paragraph_3', 'Paragraph 3', 'textarea', 'Sea Pearl Homestay started with a simple idea — to create a home-like experience for travellers in Andaman. With a focus on comfort, personalised service and local support, we aim to make your Andaman journey easier, more enjoyable and unforgettable.'],

            // Features (repeater-like separate fields)
            ['feature_1_icon',  'Feature 1 Icon',  'text', 'bi bi-flower1'],
            ['feature_1_text',  'Feature 1 Text',  'text', 'Comfort'],
            ['feature_2_icon',  'Feature 2 Icon',  'text', 'bi bi-heart'],
            ['feature_2_text',  'Feature 2 Text',  'text', 'Hospitality'],
            ['feature_3_icon',  'Feature 3 Icon',  'text', 'bi bi-geo-alt'],
            ['feature_3_text',  'Feature 3 Text',  'text', 'Local Support'],
        ]);

        // ---------- Why Choose Us ----------
        $aboutWhy = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'why_choose'],
            ['name' => 'Why Choose Us Section', 'sort_order' => 4]
        );
        $this->seedFields($aboutWhy->id, [
            ['label',   'Label',   'text', 'WHY CHOOSE SEA PEARL HOMESTAY'],
            ['heading', 'Heading', 'text', 'More Than a Stay — We Make Your Journey Better'],

            // 5 Cards
            ['card_1_icon',  'Card 1 Icon',        'text', 'bi bi-house-heart'],
            ['card_1_title', 'Card 1 Title',       'text', 'Comfortable Stay'],
            ['card_1_text',  'Card 1 Description', 'textarea', 'Well-maintained rooms with modern amenities designed for your comfort.'],

            ['card_2_icon',  'Card 2 Icon',        'text', 'bi bi-people'],
            ['card_2_title', 'Card 2 Title',       'text', 'Personalised Hospitality'],
            ['card_2_text',  'Card 2 Description', 'textarea', 'Warm, friendly and personalised service throughout your stay.'],

            ['card_3_icon',  'Card 3 Icon',        'text', 'bi bi-car-front'],
            ['card_3_title', 'Card 3 Title',       'text', 'Cab Assistance'],
            ['card_3_text',  'Card 3 Description', 'textarea', 'Hassle-free cab services for airport transfers and sightseeing.'],

            ['card_4_icon',  'Card 4 Icon',        'text', 'bi bi-tsunami'],
            ['card_4_title', 'Card 4 Title',       'text', 'Ferry Assistance'],
            ['card_4_text',  'Card 4 Description', 'textarea', 'Easy ferry booking options for inter-island travel with trusted operators.'],

            ['card_5_icon',  'Card 5 Icon',        'text', 'bi bi-map'],
            ['card_5_title', 'Card 5 Title',       'text', 'Local Guidance'],
            ['card_5_text',  'Card 5 Description', 'textarea', 'Get the best local tips, itineraries and support to explore Andaman better.'],
        ]);

        // ---------- Travel Partners ----------
        $aboutPartners = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'partners'],
            ['name' => 'Travel Partners Section', 'sort_order' => 5]
        );
        $this->seedFields($aboutPartners->id, [
            ['label',      'Label',      'text', 'Our Travel Network'],
            ['heading',    'Heading',    'text', 'Our Trusted Travel Partners'],
            ['subheading', 'Subheading', 'textarea', 'We work with trusted travel partners to make your journey across the Andaman Islands easier.'],

            ['partner_1', 'Partner 1 Logo', 'image', 'assets/images/partners/nautika.png'],
            ['partner_2', 'Partner 2 Logo', 'image', 'assets/images/partners/makruzz.png'],
            ['partner_3', 'Partner 3 Logo', 'image', 'assets/images/partners/greenocean.png'],
            ['partner_4', 'Partner 4 Logo', 'image', 'assets/images/partners/magistic.png'],
        ]);

        // ---------- Places Around ----------
        $aboutPlaces = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'places'],
            ['name' => 'Places Around Section', 'sort_order' => 6]
        );
        $this->seedFields($aboutPlaces->id, [
            ['tagline', 'Tagline', 'text', 'See Place'],
            ['heading', 'Heading', 'text', 'Places Around The Hotel To Visit This Summer'],
            ['place_1', 'Place 1 Image', 'image', 'assets/images/resources/place-1-1.jpg'],
            ['place_2', 'Place 2 Image', 'image', 'assets/images/resources/place-1-2.jpg'],
            ['place_3', 'Place 3 Image', 'image', 'assets/images/resources/place-1-3.jpg'],
            ['place_4', 'Place 4 Image', 'image', 'assets/images/resources/place-1-4.jpg'],
        ]);
        // ==================== ABOUT PAGE ====================
        $about = Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'name'             => 'About Page',
                'meta_title'       => 'About Us — Sea Pearl Homestay',
                'meta_description' => 'Learn about Sea Pearl Homestay — a home away from home in Andaman.',
                'sort_order'       => 5,
            ]
        );

        // ---------- Hero Banner ----------
        $aboutHero = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'hero'],
            ['name' => 'Hero Banner', 'sort_order' => 1]
        );
        $this->seedFields($aboutHero->id, [
            ['label',      'Label',           'text',     'About Sea Pearl Homestay'],
            ['heading',    'Heading',         'text',     'Your Home Away From Home in Andaman'],
            ['subheading', 'Subheading',      'textarea', 'A comfortable stay, warm hospitality and local travel assistance — everything you need for a memorable Andaman experience.'],
            ['button_text', 'Button Text',     'text',     'Explore Our Stay'],
            ['button_link', 'Button Link',     'url',      '/rooms'],
            ['background', 'Background Image', 'image',    'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg'],
        ]);

        // ---------- About Us Section ----------
        $aboutMain = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'about_us'],
            ['name' => 'About Us Section', 'sort_order' => 2]
        );
        $this->seedFields($aboutMain->id, [
            ['tagline',     'Tagline',      'text',     'ABOUT US'],
            ['heading',     'Heading',      'text',     'Welcome To Our Sea Pearl Homestay In The City.'],
            ['paragraph_1', 'Paragraph 1',  'textarea', 'Sea Pearl Homestay is counted amongst the leading travel agencies in Port Blair. We are in the business of serving a good stay for the coming tourists to our islands and get them a better time in these islands. We are offering a wide variety of travel services to tourists all over the world.'],
            ['paragraph_2', 'Paragraph 2',  'textarea', 'Sea Pearl Homestay is counted amongst the leading travel agencies in Port Blair. We are in the business of serving a good stay for the coming tourists to our islands and get them a better time in these islands. We are offering a wide variety of travel services to tourists all over the world.'],
            ['image_1',     'Image 1',      'image',    'assets/images/resources/about1.png'],
            ['image_2',     'Image 2',      'image',    'assets/images/resources/about2.png'],
            ['years',       'Years Count',  'text',     '25'],
        ]);

        // ---------- Our Story ----------
        $aboutStory = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'story'],
            ['name' => 'Our Story Section', 'sort_order' => 3]
        );
        $this->seedFields($aboutStory->id, [
            ['label',      'Label',      'text',     'Our Story'],
            ['heading',    'Heading',    'text',     'A Journey Built Around Comfort, Care & Andaman'],
            ['image',      'Image',      'image',    'assets/images/resources/about1.png'],
            ['paragraph_1', 'Paragraph 1', 'textarea', 'Sea Pearl Homestay started with a simple idea — to create a home-like experience for travellers in Andaman. What began as a passion for hospitality has grown into a place where guests can relax, explore and feel truly at home.'],
            ['paragraph_2', 'Paragraph 2', 'textarea', 'With a focus on comfort, personalised service and local support, we aim to make your Andaman journey easier, more enjoyable and unforgettable.'],
            ['paragraph_3', 'Paragraph 3', 'textarea', 'Sea Pearl Homestay started with a simple idea — to create a home-like experience for travellers in Andaman. With a focus on comfort, personalised service and local support, we aim to make your Andaman journey easier, more enjoyable and unforgettable.'],

            // Features (repeater-like separate fields)
            ['feature_1_icon',  'Feature 1 Icon',  'text', 'bi bi-flower1'],
            ['feature_1_text',  'Feature 1 Text',  'text', 'Comfort'],
            ['feature_2_icon',  'Feature 2 Icon',  'text', 'bi bi-heart'],
            ['feature_2_text',  'Feature 2 Text',  'text', 'Hospitality'],
            ['feature_3_icon',  'Feature 3 Icon',  'text', 'bi bi-geo-alt'],
            ['feature_3_text',  'Feature 3 Text',  'text', 'Local Support'],
        ]);

        // ---------- Why Choose Us ----------
        $aboutWhy = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'why_choose'],
            ['name' => 'Why Choose Us Section', 'sort_order' => 4]
        );
        $this->seedFields($aboutWhy->id, [
            ['label',   'Label',   'text', 'WHY CHOOSE SEA PEARL HOMESTAY'],
            ['heading', 'Heading', 'text', 'More Than a Stay — We Make Your Journey Better'],

            // 5 Cards
            ['card_1_icon',  'Card 1 Icon',        'text', 'bi bi-house-heart'],
            ['card_1_title', 'Card 1 Title',       'text', 'Comfortable Stay'],
            ['card_1_text',  'Card 1 Description', 'textarea', 'Well-maintained rooms with modern amenities designed for your comfort.'],

            ['card_2_icon',  'Card 2 Icon',        'text', 'bi bi-people'],
            ['card_2_title', 'Card 2 Title',       'text', 'Personalised Hospitality'],
            ['card_2_text',  'Card 2 Description', 'textarea', 'Warm, friendly and personalised service throughout your stay.'],

            ['card_3_icon',  'Card 3 Icon',        'text', 'bi bi-car-front'],
            ['card_3_title', 'Card 3 Title',       'text', 'Cab Assistance'],
            ['card_3_text',  'Card 3 Description', 'textarea', 'Hassle-free cab services for airport transfers and sightseeing.'],

            ['card_4_icon',  'Card 4 Icon',        'text', 'bi bi-tsunami'],
            ['card_4_title', 'Card 4 Title',       'text', 'Ferry Assistance'],
            ['card_4_text',  'Card 4 Description', 'textarea', 'Easy ferry booking options for inter-island travel with trusted operators.'],

            ['card_5_icon',  'Card 5 Icon',        'text', 'bi bi-map'],
            ['card_5_title', 'Card 5 Title',       'text', 'Local Guidance'],
            ['card_5_text',  'Card 5 Description', 'textarea', 'Get the best local tips, itineraries and support to explore Andaman better.'],
        ]);

        // ---------- Travel Partners ----------
        $aboutPartners = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'partners'],
            ['name' => 'Travel Partners Section', 'sort_order' => 5]
        );
        $this->seedFields($aboutPartners->id, [
            ['label',      'Label',      'text', 'Our Travel Network'],
            ['heading',    'Heading',    'text', 'Our Trusted Travel Partners'],
            ['subheading', 'Subheading', 'textarea', 'We work with trusted travel partners to make your journey across the Andaman Islands easier.'],

            ['partner_1', 'Partner 1 Logo', 'image', 'assets/images/partners/nautika.png'],
            ['partner_2', 'Partner 2 Logo', 'image', 'assets/images/partners/makruzz.png'],
            ['partner_3', 'Partner 3 Logo', 'image', 'assets/images/partners/greenocean.png'],
            ['partner_4', 'Partner 4 Logo', 'image', 'assets/images/partners/magistic.png'],
        ]);

        // ---------- Places Around ----------
        $aboutPlaces = PageSection::updateOrCreate(
            ['page_id' => $about->id, 'key' => 'places'],
            ['name' => 'Places Around Section', 'sort_order' => 6]
        );
        $this->seedFields($aboutPlaces->id, [
            ['tagline', 'Tagline', 'text', 'See Place'],
            ['heading', 'Heading', 'text', 'Places Around The Hotel To Visit This Summer'],
            ['place_1', 'Place 1 Image', 'image', 'assets/images/resources/place-1-1.jpg'],
            ['place_2', 'Place 2 Image', 'image', 'assets/images/resources/place-1-2.jpg'],
            ['place_3', 'Place 3 Image', 'image', 'assets/images/resources/place-1-3.jpg'],
            ['place_4', 'Place 4 Image', 'image', 'assets/images/resources/place-1-4.jpg'],
        ]);
        $this->command->info(' Home + Contact + Gallery + Services + Activity pages seeded successfully.');
    }

    /**
     * Helper: seed fields for a section.
     */
    private function seedFields(int $sectionId, array $fields): void
    {
        foreach ($fields as $i => $f) {
            SectionField::updateOrCreate(
                ['page_section_id' => $sectionId, 'key' => $f[0]],
                [
                    'label'         => $f[1],
                    'type'          => $f[2],
                    'default_value' => $f[3],
                    'sort_order'    => $i + 1,
                ]
            );
        }
    }
}
