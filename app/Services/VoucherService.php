<?php

namespace App\Services;

use App\Models\User;
use App\Models\Voucher;

class VoucherService
{
    public function checkAndAwardVouchers(User $user)
    {
        $visitCount = $user->visits()->where('verified', true)->count();
        $earnedVouchers = [];

        $availableVouchers = Voucher::where('required_visits', '<=', $visitCount)
                                    ->where('is_active', true)
                                    ->where('valid_until', '>=', now())
                                    ->get();

        foreach ($availableVouchers as $voucher) {
            if (!$user->vouchers()->where('voucher_id', $voucher->id)->exists()) {
                $user->vouchers()->attach($voucher->id, [
                    'claimed_at' => now(),
                    'is_used' => false
                ]);
                $earnedVouchers[] = $voucher;
            }
        }

        return $earnedVouchers;
    }

    public function getAvailableVouchers(User $user)
    {
        $visitCount = $user->visits()->where('verified', true)->count();
        
        return Voucher::where('required_visits', '<=', $visitCount)
                      ->where('is_active', true)
                      ->where('valid_until', '>=', now())
                      ->whereNotIn('id', function($query) use ($user) {
                          $query->select('voucher_id')
                                ->from('user_vouchers')
                                ->where('user_id', $user->id);
                      })
                      ->get();
    }
}