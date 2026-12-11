<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('category')->orderBy('sort_order')->get();
        return view('backend.pages.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|in:cab,ferry',
            'image'        => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'description'  => 'nullable|string',
            'icon'         => 'nullable|string|max:100',
            'button_text'  => 'nullable|string|max:50',
            'button_modal' => 'nullable|string|max:100',
        ]);

        $path = $request->file('image')->store('uploads/services', 'public');

        Service::create([
            'category'     => $request->category,
            'title'        => $request->title,
            'description'  => $request->description,
            'image'        => $path,
            'icon'         => $request->icon ?? 'icon-taxi',
            'button_text'  => $request->button_text ?? 'Book Now',
            'button_modal' => $request->button_modal ?? 'cabBookingModal',
            'is_active'    => true,
            'sort_order'   => $request->sort_order ?? 0,
        ]);

        return back()->with('success', 'Service added successfully.');
    }

    public function update(Request $request, Service $service)
    {
        $data = [
            'category'     => $request->category ?? $service->category,
            'title'        => $request->title,
            'description'  => $request->description,
            'icon'         => $request->icon,
            'button_text'  => $request->button_text ?? 'Book Now',
            'button_modal' => $request->button_modal,
            'is_active'    => $request->has('is_active'),
            'sort_order'   => $request->sort_order ?? 0,
        ];

        if ($request->hasFile('image')) {
            if ($service->image && Storage::disk('public')->exists($service->image)) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('uploads/services', 'public');
        }

        $service->update($data);

        return back()->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        if ($service->image && Storage::disk('public')->exists($service->image)) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return back()->with('success', 'Service deleted successfully.');
    }
}
