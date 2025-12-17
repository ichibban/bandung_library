<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::all();

        return response()->json([
            'success' => true,
            'data' => $badges
        ]);
    }

    public function myBadges(Request $request)
    {
        $user = $request->user();
        $badges = $user->badges;

        return response()->json([
            'success' => true,
            'data' => $badges
        ]);
    }
}