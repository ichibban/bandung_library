<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('library');

        if ($request->boolean('upcoming')) {
            $query->where('start_date', '>=', now());
        }

        if ($request->has('library_id')) {
            $query->where('library_id', $request->library_id);
        }

        if ($request->has('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('start_date', [
                $request->start_date, 
                $request->end_date
            ]);
        }

        $events = $query->orderBy('start_date')->get();

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    public function calendar(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $events = Event::with('library')
                       ->whereYear('start_date', $year)
                       ->whereMonth('start_date', $month)
                       ->orderBy('start_date')
                       ->get()
                       ->groupBy(function($event) {
                           return $event->start_date->format('Y-m-d');
                       });

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }
}