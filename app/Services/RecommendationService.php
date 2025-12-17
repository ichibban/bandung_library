<?php

namespace App\Services;

use App\Models\User;
use App\Models\Library;

class RecommendationService
{
    public function getRecommendations(User $user)
    {
        $preferences = $user->preferences;
        
        if (!$preferences) {
            return $this->getDefaultRecommendations();
        }

        $libraries = Library::where('is_active', true)->get();

        $scored = $libraries->map(function($library) use ($preferences) {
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
                $score += $matchingBooks * 0.5;
            }

            $library->recommendation_score = $score;
            return $library;
        });

        return $scored->sortByDesc('recommendation_score')->values();
    }

    protected function getDefaultRecommendations()
    {
        return Library::where('is_active', true)
                      ->withCount('visits')
                      ->orderBy('visits_count', 'desc')
                      ->get();
    }

    public function getSimilarLibraries(Library $library, $limit = 3)
    {
        $libraries = Library::where('is_active', true)
                           ->where('id', '!=', $library->id)
                           ->get();

        $scored = $libraries->map(function($other) use ($library) {
            $score = 0;

            if ($other->vibes === $library->vibes) {
                $score += 3;
            }

            if ($library->facilities && $other->facilities) {
                $matchingFacilities = array_intersect(
                    $library->facilities, 
                    $other->facilities
                );
                $score += count($matchingFacilities);
            }

            $other->similarity_score = $score;
            return $other;
        });

        return $scored->sortByDesc('similarity_score')->take($limit)->values();
    }
}