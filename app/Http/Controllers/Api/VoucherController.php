<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function myVouchers(Request $request)
    {
        $user = $request->user();
        $vouchers = $user->vouchers()
                         ->wherePivot('is_used', false)
                         ->where('valid_until', '>=', now())
                         ->get();

        return response()->json([
            'success' => true,
            'data' => $vouchers
        ]);
    }

    public function use(Request $request, $voucherId)
    {
        $user = $request->user();
        $voucher = $user->vouchers()
                        ->where('voucher_id', $voucherId)
                        ->firstOrFail();

        if ($voucher->pivot->is_used) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher already used'
            ], 422);
        }

        $user->vouchers()->updateExistingPivot($voucherId, [
            'is_used' => true,
            'used_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Voucher used successfully'
        ]);
    }
}