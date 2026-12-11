<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::orderBy('sort_order')->orderByDesc('id')->get();
        return view('backend.pages.activities.index', compact('activities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'price'    => 'nullable|string|max:50',
            'icon'     => 'nullable|string|max:100',
        ]);

        $path = $request->file('image')->store('uploads/activities', 'public');

        Activity::create([
            'category_label'   => $request->category_label,
            'title'            => $request->title,
            'description'      => $request->description,
            'image'            => $path,
            'icon'             => $request->icon ?? 'fas fa-ship',
            'price_label'      => $request->price_label ?? 'Price',
            'price'            => $request->price,
            'show_price'       => $request->has('show_price'),
            'button_text'      => $request->button_text ?? 'Book Now',
            'whatsapp_message' => $request->whatsapp_message ?? $request->title,
            'is_active'        => true,
            'sort_order'       => $request->sort_order ?? 0,
        ]);

        return back()->with('success', 'Activity added successfully.');
    }

    public function update(Request $request, Activity $activity)
    {
        $data = [
            'category_label'   => $request->category_label,
            'title'            => $request->title,
            'description'      => $request->description,
            'icon'             => $request->icon,
            'price_label'      => $request->price_label ?? 'Price',
            'price'            => $request->price,
            'show_price'       => $request->has('show_price'),
            'button_text'      => $request->button_text ?? 'Book Now',
            'whatsapp_message' => $request->whatsapp_message,
            'is_active'        => $request->has('is_active'),
            'sort_order'       => $request->sort_order ?? 0,
        ];

        if ($request->hasFile('image')) {
            if ($activity->image && Storage::disk('public')->exists($activity->image)) {
                Storage::disk('public')->delete($activity->image);
            }
            $data['image'] = $request->file('image')->store('uploads/activities', 'public');
        }

        $activity->update($data);

        return back()->with('success', 'Activity updated successfully.');
    }

    public function destroy(Activity $activity)
    {
        if ($activity->image && Storage::disk('public')->exists($activity->image)) {
            Storage::disk('public')->delete($activity->image);
        }

        $activity->delete();

        return back()->with('success', 'Activity deleted successfully.');
    }
}
