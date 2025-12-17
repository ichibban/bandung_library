<?php

namespace App\Services;

use App\Models\User;
use App\Models\Badge;

class BadgeService
{
    public function checkAndAwardBadges(User $user)
    {
        $visitCount = $user->visits()->where('verified', true)->count();
        $earnedBadges = [];

        $availableBadges = Badge::where('required_visits', '<=', $visitCount)->get();

        foreach ($availableBadges as $badge) {
            if (!$user->badges()->where('badge_id', $badge->id)->exists()) {
                $user->badges()->attach($badge->id, ['earned_at' => now()]);
                $earnedBadges[] = $badge;
            }
        }

        return $earnedBadges;
    }

    public function getUserProgress(User $user)
    {
        $visitCount = $user->visits()->where('verified', true)->count();
        $nextBadge = Badge::where('required_visits', '>', $visitCount)
                         ->orderBy('required_visits')
                         ->first();

        return [
            'current_visits' => $visitCount,
            'next_badge' => $nextBadge,
            'visits_needed' => $nextBadge ? $nextBadge->required_visits - $visitCount : 0
        ];
    }
}