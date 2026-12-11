<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomAmenity;
use App\Models\RoomRatePlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('sort_order')->orderByDesc('id')->get();
        return view('backend.pages.room.room-list', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'total_rooms'    => 'required|integer|min:1',
            'base_adults'    => 'required|integer|min:1',
            'max_guests'     => 'required|integer|min:1',
            'images.*'       => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Gallery images (multiple)
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $images[] = $img->store('uploads/rooms', 'public');
            }
        }

        // Featured image (single)
        $featuredImage = null;
        if ($request->hasFile('featured_image')) {
            $featuredImage = $request->file('featured_image')->store('uploads/rooms', 'public');
        }

        $room = Room::create([
            'slug'               => Str::slug($request->name) . '-' . uniqid(),
            'name'               => $request->name,
            'description'        => $request->description,
            'about_1'            => $request->about_1,
            'about_2'            => $request->about_2,
            'price'              => $request->price,
            'old_price'          => $request->old_price,
            'offer'              => $request->offer,
            'rating'             => $request->rating ?? '4.8',
            'reviews'            => $request->reviews,
            'size'               => $request->size,
            'bed'                => $request->bed,
            'guests'             => $request->guests,
            'view'               => $request->view,
            'total_rooms'        => $request->total_rooms,
            'base_adults'        => $request->base_adults,
            'max_guests'         => $request->max_guests,
            'free_children'      => $request->free_children ?? 0,
            'child_free_max_age' => $request->child_free_max_age ?? 5,
            'max_extra_adults'   => $request->max_extra_adults ?? 0,
            'extra_adult_price'  => $request->extra_adult_price ?? 500,
            'images'             => $images,
            'featured_image'     => $featuredImage,
            'hero_image'         => $featuredImage,
            'is_featured'        => $request->has('is_featured'),
            'is_active'          => true,
            'sort_order'         => $request->sort_order ?? 0,
            'meta_title'         => $request->meta_title,
            'meta_description'   => $request->meta_description,
        ]);

        // Rate Plans
        if ($request->has('rate_plans')) {
            foreach ($request->rate_plans as $i => $plan) {
                if (empty($plan['name']) || empty($plan['price'])) continue;

                $features = array_filter(array_map('trim', explode("\n", $plan['features'] ?? '')));

                RoomRatePlan::create([
                    'room_id'     => $room->id,
                    'name'        => $plan['name'],
                    'badge'       => $plan['badge'] ?? null,
                    'description' => $plan['description'] ?? null,
                    'features'    => $features,
                    'old_price'   => $plan['old_price'] ?? null,
                    'price'       => $plan['price'],
                    'price_raw'   => (int) preg_replace('/[^0-9]/', '', $plan['price']),
                    'offer'       => $plan['offer'] ?? null,
                    'tax_note'    => $plan['tax_note'] ?? '+ Taxes & Fees / night',
                    'is_active'   => true,
                    'sort_order'  => $i + 1,
                ]);
            }
        }

        // Amenities
        if ($request->has('amenities')) {
            foreach ($request->amenities as $i => $am) {
                if (empty($am['name'])) continue;
                RoomAmenity::create([
                    'room_id'    => $room->id,
                    'icon'       => $am['icon'] ?? 'fas fa-check',
                    'name'       => $am['name'],
                    'type'       => 'amenity',
                    'sort_order' => $i + 1,
                ]);
            }
        }

        // Services
        if ($request->has('services')) {
            foreach ($request->services as $i => $sv) {
                if (empty($sv['name'])) continue;
                RoomAmenity::create([
                    'room_id'    => $room->id,
                    'icon'       => $sv['icon'] ?? 'fas fa-check',
                    'name'       => $sv['name'],
                    'type'       => 'service',
                    'sort_order' => $i + 1,
                ]);
            }
        }

        return back()->with('success', 'Room added successfully.');
    }

    public function update(Request $request, Room $room)
    {
        $data = [
            'name'               => $request->name,
            'description'        => $request->description,
            'about_1'            => $request->about_1,
            'about_2'            => $request->about_2,
            'price'              => $request->price,
            'old_price'          => $request->old_price,
            'offer'              => $request->offer,
            'rating'             => $request->rating,
            'reviews'            => $request->reviews,
            'size'               => $request->size,
            'bed'                => $request->bed,
            'guests'             => $request->guests,
            'view'               => $request->view,
            'total_rooms'        => $request->total_rooms,
            'base_adults'        => $request->base_adults,
            'max_guests'         => $request->max_guests,
            'free_children'      => $request->free_children ?? 0,
            'child_free_max_age' => $request->child_free_max_age ?? 5,
            'max_extra_adults'   => $request->max_extra_adults ?? 0,
            'extra_adult_price'  => $request->extra_adult_price ?? 500,
            'is_featured'        => $request->has('is_featured'),
            'is_active'          => $request->has('is_active'),
            'sort_order'         => $request->sort_order ?? 0,
            'meta_title'         => $request->meta_title,
            'meta_description'   => $request->meta_description,
        ];

        // ============ HANDLE GALLERY IMAGES ============
        $currentImages = $room->images ?? [];

        // 1. Remove deleted gallery images
        if ($request->has('deleted_images')) {
            foreach ($request->deleted_images as $deletedImg) {
                if (str_starts_with($deletedImg, 'uploads/') && \Storage::disk('public')->exists($deletedImg)) {
                    \Storage::disk('public')->delete($deletedImg);
                }
                $currentImages = array_values(array_filter($currentImages, fn($i) => $i !== $deletedImg));
            }
        }

        // 2. Add new gallery images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $currentImages[] = $img->store('uploads/rooms', 'public');
            }
        }

        $data['images'] = $currentImages;

        // ============ HANDLE FEATURED IMAGE ============
        if ($request->hasFile('featured_image')) {
            // Delete old featured image
            if (
                $room->featured_image
                && str_starts_with($room->featured_image, 'uploads/')
                && \Storage::disk('public')->exists($room->featured_image)
            ) {
                \Storage::disk('public')->delete($room->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('uploads/rooms', 'public');
        }

        // Sync hero_image
        $data['hero_image'] = $data['featured_image'] ?? $room->featured_image;

        $room->update($data);

        // Rate Plans
        if ($request->has('rate_plans')) {
            $room->ratePlans()->delete();
            foreach ($request->rate_plans as $i => $plan) {
                if (empty($plan['name']) || empty($plan['price'])) continue;
                $features = array_filter(array_map('trim', explode("\n", $plan['features'] ?? '')));

                RoomRatePlan::create([
                    'room_id'     => $room->id,
                    'name'        => $plan['name'],
                    'badge'       => $plan['badge'] ?? null,
                    'description' => $plan['description'] ?? null,
                    'features'    => $features,
                    'old_price'   => $plan['old_price'] ?? null,
                    'price'       => $plan['price'],
                    'price_raw'   => (int) preg_replace('/[^0-9]/', '', $plan['price']),
                    'offer'       => $plan['offer'] ?? null,
                    'tax_note'    => $plan['tax_note'] ?? '+ Taxes & Fees / night',
                    'is_active'   => true,
                    'sort_order'  => $i + 1,
                ]);
            }
        }

        // Amenities
        if ($request->has('amenities')) {
            $room->amenities()->delete();
            foreach ($request->amenities as $i => $am) {
                if (empty($am['name'])) continue;
                RoomAmenity::create([
                    'room_id'    => $room->id,
                    'icon'       => $am['icon'] ?? 'fas fa-check',
                    'name'       => $am['name'],
                    'type'       => 'amenity',
                    'sort_order' => $i + 1,
                ]);
            }
        }

        // Services
        if ($request->has('services')) {
            $room->services()->delete();
            foreach ($request->services as $i => $sv) {
                if (empty($sv['name'])) continue;
                RoomAmenity::create([
                    'room_id'    => $room->id,
                    'icon'       => $sv['icon'] ?? 'fas fa-check',
                    'name'       => $sv['name'],
                    'type'       => 'service',
                    'sort_order' => $i + 1,
                ]);
            }
        }

        return back()->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->images) {
            foreach ($room->images as $img) {
                if (Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        if ($room->featured_image && Storage::disk('public')->exists($room->featured_image)) {
            Storage::disk('public')->delete($room->featured_image);
        }

        $room->delete();

        return back()->with('success', 'Room deleted successfully.');
    }

    public function editData(Room $room)
    {
        return response()->json([
            'id'                 => $room->id,
            'name'               => $room->name,
            'description'        => $room->description,
            'about_1'            => $room->about_1,
            'about_2'            => $room->about_2,
            'price'              => $room->price,
            'old_price'          => $room->old_price,
            'offer'              => $room->offer,
            'rating'             => $room->rating,
            'reviews'            => $room->reviews,
            'size'               => $room->size,
            'bed'                => $room->bed,
            'guests'             => $room->guests,
            'view'               => $room->view,
            'total_rooms'        => $room->total_rooms,
            'base_adults'        => $room->base_adults,
            'max_guests'         => $room->max_guests,
            'free_children'      => $room->free_children,
            'child_free_max_age' => $room->child_free_max_age,
            'max_extra_adults'   => $room->max_extra_adults,
            'extra_adult_price'  => $room->extra_adult_price,
            'images'             => $room->images,
            'featured_image'     => $room->featured_image,
            'is_featured'        => $room->is_featured,
            'is_active'          => $room->is_active,
            'sort_order'         => $room->sort_order,
            'meta_title'         => $room->meta_title,
            'meta_description'   => $room->meta_description,
            'rate_plans'         => $room->ratePlans->map(fn($p) => [
                'name'        => $p->name,
                'badge'       => $p->badge,
                'description' => $p->description,
                'features'    => $p->features ?? [],
                'old_price'   => $p->old_price,
                'price'       => $p->price,
                'offer'       => $p->offer,
                'tax_note'    => $p->tax_note,
            ]),
            'amenities'          => $room->amenities->map(fn($a) => [
                'icon' => $a->icon,
                'name' => $a->name,
            ]),
            'services'           => $room->services->map(fn($s) => [
                'icon' => $s->icon,
                'name' => $s->name,
            ]),
        ]);
    }
}