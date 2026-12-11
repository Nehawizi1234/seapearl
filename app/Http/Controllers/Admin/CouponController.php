<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::orderByDesc('id')->get();
        return view('backend.pages.coupons.index', compact('coupons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'       => 'required|string|max:50|unique:coupons,code',
            'type'       => 'required|in:fixed,percent',
            'value'      => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_to'   => 'nullable|date|after_or_equal:valid_from',
        ]);

        Coupon::create([
            'code'                => strtoupper($request->code),
            'title'               => $request->title,
            'description'         => $request->description,
            'type'                => $request->type,
            'value'               => $request->value,
            // 'min_booking_amount'  => $request->min_booking_amount ?? 0,
            // 'max_discount_amount' => $request->max_discount_amount,
            'valid_from'          => $request->valid_from,
            'valid_to'            => $request->valid_to,
            'usage_limit'         => $request->usage_limit,
            'is_active'           => true,
        ]);

        return back()->with('success', 'Coupon created successfully.');
    }

    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'code'       => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'type'       => 'required|in:fixed,percent',
            'value'      => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_to'   => 'nullable|date|after_or_equal:valid_from',
        ]);

        $coupon->update([
            'code'                => strtoupper($request->code),
            'title'               => $request->title,
            'description'         => $request->description,
            'type'                => $request->type,
            'value'               => $request->value,
            // 'min_booking_amount'  => $request->min_booking_amount ?? 0,
            // 'max_discount_amount' => $request->max_discount_amount,
            'valid_from'          => $request->valid_from,
            'valid_to'            => $request->valid_to,
            'usage_limit'         => $request->usage_limit,
            'is_active'           => $request->has('is_active'),
        ]);

        return back()->with('success', 'Coupon updated successfully.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success', 'Coupon deleted successfully.');
    }
}
