<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'code'           => 'required|string|max:50',
            'booking_amount' => 'required|numeric|min:0',
            'checkin'        => 'nullable|date',  
        ]);

        $code = strtoupper(trim($request->code));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid coupon code.',
            ]);
        }

      
        $validation = $coupon->isValid(
            $request->booking_amount,
            $request->checkin
        );

        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $validation['message'],
            ]);
        }

        $discount = $coupon->calculateDiscount($request->booking_amount);

        return response()->json([
            'success'  => true,
            'message'  => 'Coupon applied successfully!',
            'code'     => $coupon->code,
            'discount' => $discount,
            'type'     => $coupon->type,
            'value'    => $coupon->value,
        ]);
    }
}