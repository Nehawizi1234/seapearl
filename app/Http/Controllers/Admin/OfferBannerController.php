<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfferBannerController extends Controller
{
    public function index()
    {
        $banners = OfferBanner::orderBy('sort_order')->orderByDesc('id')->get();
        return view('backend.pages.offer-banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'link'        => 'required|string|max:500',
            'link_target' => 'nullable|in:_self,_blank',
            'title'       => 'nullable|string|max:255',
            'section'     => 'required|in:home_exclusive,home_special,services_page',
            'category'    => 'nullable|in:summer,festive,honeymoon,earlybird',
        ]);

        $path = $request->file('image')->store('uploads/offer-banners', 'public');

        OfferBanner::create([
            'title'       => $request->title,
            'category'    => $request->category,       
            'section'     => $request->section,        
            'image'       => $path,
            'link'        => $request->link,
            'link_target' => $request->link_target ?? '_self',
            'is_active'   => true,
            'sort_order'  => $request->sort_order ?? 0,
        ]);

        return back()->with('success', 'Offer banner added successfully.');
    }

    public function update(Request $request, OfferBanner $banner)
    {
        $data = [
            'title'       => $request->title,
            'category'    => $request->category,       // ← ADD
            'section'     => $request->section,        // ← ADD
            'link'        => $request->link,
            'link_target' => $request->link_target ?? '_self',
            'is_active'   => $request->has('is_active'),
            'sort_order'  => $request->sort_order ?? 0,
        ];

        if ($request->hasFile('image')) {
            if ($banner->image && Storage::disk('public')->exists($banner->image)) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $request->file('image')->store('uploads/offer-banners', 'public');
        }

        $banner->update($data);

        return back()->with('success', 'Offer banner updated successfully.');
    }

    public function destroy(OfferBanner $banner)
    {
        if ($banner->image && Storage::disk('public')->exists($banner->image)) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return back()->with('success', 'Offer banner deleted successfully.');
    }
}
