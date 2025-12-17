<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('library')->whereNotNull('published_at');

        if ($request->has('library_id')) {
            $query->where('library_id', $request->library_id);
        }

        $news = $query->orderBy('published_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    public function show($id)
    {
        $news = News::with('library')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }
}