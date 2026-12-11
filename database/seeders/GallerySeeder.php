<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        Gallery::truncate();

        $images = [
            'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg',
            'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0734.jpg',
            'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0736.jpg',
            'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg',
            'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0746.jpg',
            'assets/images/fwdphotosofreceptiondininglobbyandouterview/ceb3d254d19cb2b879fe9d98b06ddc3e.png',
        ];

        foreach ($images as $i => $img) {
            Gallery::create([
                'title'      => 'Gallery Image ' . ($i + 1),
                'image'      => $img,
                'category'   => null,
                'is_active'  => true,
                'sort_order' => $i + 1,
            ]);
        }

        $this->command->info('gallery' . count($images) . ' gallery images seeded.');
    }
}
