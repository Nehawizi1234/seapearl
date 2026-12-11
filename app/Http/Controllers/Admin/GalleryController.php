<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('sort_order')->orderByDesc('id')->get();

        return view('backend.pages.gallery.index', compact('galleries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'title' => 'nullable|string|max:255',
        ]);

        $path = $request->file('image')->store('uploads/gallery', 'public');

        Gallery::create([
            'title'      => $request->title,
            'category'   => $request->category,
            'image'      => $path,
            'is_active'  => true,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return back()->with('success', ' Image uploaded successfully.');
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = [
            'title'      => $request->title,
            'category'   => $request->category,
            'sort_order' => $request->sort_order ?? 0,
            'is_active'  => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);
            $data['image'] = $request->file('image')->store('uploads/gallery', 'public');
        }

        $gallery->update($data);

        return back()->with('success', ' Image updated successfully.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();

        return back()->with('success', ' Image deleted successfully.');
    }
}
