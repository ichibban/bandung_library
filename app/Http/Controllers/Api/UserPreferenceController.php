<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserPreference;
use Illuminate\Http\Request;

class UserPreferenceController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'favorite_categories' => 'nullable|array',
            'favorite_vibes' => 'nullable|array',
            'favorite_facilities' => 'nullable|array'
        ]);

        $user = $request->user();
        
        $preference = UserPreference::updateOrCreate(
            ['user_id' => $user->id],
            $request->only([
                'favorite_categories', 
                'favorite_vibes', 
                'favorite_facilities'
            ])
        );

        return response()->json([
            'success' => true,
            'message' => 'Preferences updated successfully',
            'data' => $preference
        ]);
    }

    public function show(Request $request)
    {
        $user = $request->user();
        $preference = $user->preferences;

        return response()->json([
            'success' => true,
            'data' => $preference
        ]);
    }
}