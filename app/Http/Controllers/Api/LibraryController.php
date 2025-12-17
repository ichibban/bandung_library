<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Library;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $query = Library::with([
            'books', 
            'events' => fn($q) => $q->where('start_date', '>=', now())
        ])->where('is_active', true);

        if ($request->has('vibes')) {
            $query->where('vibes', $request->vibes);
        }

        if ($request->has('facilities')) {
            $facilities = explode(',', $request->facilities);
            foreach ($facilities as $facility) {
                $query->whereJsonContains('facilities', $facility);
            }
        }

        $libraries = $query->get();

        return response()->json([
            'success' => true,
            'data' => $libraries
        ]);
    }

    public function show($slug)
    {
        $library = Library::with(['books', 'events', 'news'])
                          ->where('slug', $slug)
                          ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $library
        ]);
    }

    public function map()
    {
        $libraries = Library::select(
            'id', 'name', 'slug', 'address', 
            'latitude', 'longitude', 'vibes'
        )->where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => $libraries
        ]);
    }

    public function recommendations(Request $request)
    {
        $user = $request->user();
        $preferences = $user->preferences;

        $query = Library::where('is_active', true);

        if ($preferences) {
            $libraries = $query->get()->map(function($library) use ($preferences) {
                $score = 0;

                if ($preferences->favorite_vibes && 
                    in_array($library->vibes, $preferences->favorite_vibes)) {
                    $score += 3;
                }

                if ($preferences->favorite_facilities && $library->facilities) {
                    $matchingFacilities = array_intersect(
                        $preferences->favorite_facilities, 
                        $library->facilities
                    );
                    $score += count($matchingFacilities);
                }

                if ($preferences->favorite_categories) {
                    $matchingBooks = $library->books()
                        ->whereIn('category', $preferences->favorite_categories)
                        ->count();
                    $score += $matchingBooks;
                }

                $library->recommendation_score = $score;
                return $library;
            })->sortByDesc('recommendation_score')->values();

            return response()->json([
                'success' => true,
                'data' => $libraries
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
            'message' => 'Set preferences for personalized recommendations'
        ]);
    }
}