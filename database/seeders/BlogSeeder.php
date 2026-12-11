<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        Blog::truncate();

        $blogs = [
            ['Relaxing & travel in our hotel', 'assets/images/blog/blog-3-1.jpg', '2024-06-15'],
            ['Enjoy your holidays',             'assets/images/blog/blog-3-2.jpg', '2024-02-22'],
            ['Beautiful appointed suites',      'assets/images/blog/blog-3-3.jpg', '2024-03-05'],
            ['Best Hotels for a Short Escape',  'assets/images/blog/blog-3-4.jpg', '2024-06-15'],
            ['Find the Hotel That Fits You',    'assets/images/blog/blog-3-5.jpg', '2024-02-22'],
            ['5-Star Experience on a Budget',   'assets/images/blog/blog-3-6.jpg', '2024-03-05'],
        ];

        foreach ($blogs as $i => $b) {
            Blog::create([
                'title'             => $b[0],
                'slug'              => Str::slug($b[0]) . '-' . uniqid(),
                'author'            => 'adam Smith',
                'comments_count'    => 1,
                'short_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore.',
                'content'           => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>',
                'content_2'         => '<p>Out enigma ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>',
                'featured_image'    => $b[1],
                'image_1'           => 'assets/images/blog/blog-details-img-box-img-1.jpg',
                'image_2'           => 'assets/images/blog/blog-details-img-box-img-2.jpg',
                'quote_text'        => 'Your team\'s brilliance, determination, and confidence will drive you to conquer new frontiers; greatness lies within you.',
                'quote_author'      => 'Kane Williamson',
                'quote_designation' => 'CEO',
                'published_at'      => $b[2],
                'is_active'         => true,
                'sort_order'        => $i + 1,
            ]);
        }

        $this->command->info('blogs' . count($blogs) . ' blogs seeded.');
    }
}
