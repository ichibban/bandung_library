<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LibraryVisit;
use App\Models\Library;
use App\Services\BadgeService;
use App\Services\VoucherService;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    protected $badgeService;
    protected $voucherService;

    public function __construct(
        BadgeService $badgeService, 
        VoucherService $voucherService
    ) {
        $this->badgeService = $badgeService;
        $this->voucherService = $voucherService;
    }

    public function checkin(Request $request)
    {
        $request->validate([
            'library_id' => 'required|exists:libraries,id',
            'proof_image' => 'nullable|image|max:2048'
        ]);

        $user = $request->user();
        
        $existingVisit = LibraryVisit::where('user_id', $user->id)
                                     ->where('library_id', $request->library_id)
                                     ->first();

        if ($existingVisit) {
            return response()->json([
                'success' => false,
                'message' => 'You have already checked in to this library'
            ], 422);
        }

        $proofImagePath = null;
        if ($request->hasFile('proof_image')) {
            $proofImagePath = $request->file('proof_image')
                                      ->store('visit-proofs', 'public');
        }

        $visit = LibraryVisit::create([
            'user_id' => $user->id,
            'library_id' => $request->library_id,
            'visited_at' => now(),
            'proof_image' => $proofImagePath,
            'verified' => true
        ]);

        $earnedBadges = $this->badgeService->checkAndAwardBadges($user);
        $earnedVouchers = $this->voucherService->checkAndAwardVouchers($user);

        return response()->json([
            'success' => true,
            'message' => 'Check-in successful',
            'data' => [
                'visit' => $visit,
                'earned_badges' => $earnedBadges,
                'earned_vouchers' => $earnedVouchers
            ]
        ]);
    }

    public function myVisits(Request $request)
    {
        $user = $request->user();
        $visits = LibraryVisit::with('library')
                              ->where('user_id', $user->id)
                              ->orderBy('visited_at', 'desc')
                              ->get();

        $totalLibraries = Library::where('is_active', true)->count();
        $visitedCount = $visits->count();
        $progress = ($visitedCount / $totalLibraries) * 100;

        return response()->json([
            'success' => true,
            'data' => [
                'visits' => $visits,
                'statistics' => [
                    'total_libraries' => $totalLibraries,
                    'visited_count' => $visitedCount,
                    'progress_percentage' => round($progress, 2),
                    'remaining' => $totalLibraries - $visitedCount
                ]
            ]
        ]);
    }

    public function stamps(Request $request)
    {
        $user = $request->user();
        $libraries = Library::where('is_active', true)->get();
        $visitedLibraryIds = LibraryVisit::where('user_id', $user->id)
                                         ->pluck('library_id')
                                         ->toArray();

        $stampCard = $libraries->map(function($library) use ($visitedLibraryIds) {
            return [
                'library' => $library,
                'visited' => in_array($library->id, $visitedLibraryIds)
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $stampCard
        ]);
    }
}