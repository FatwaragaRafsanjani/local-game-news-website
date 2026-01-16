<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Controller untuk Dashboard Admin
class DashboardController extends Controller
{
    // ================== DASHBOARD ==================
    public function index()
    {
        // Ambil visitor counter dari file
        $visitor = 0;
        if (Storage::exists('visitor_counter.txt')) {
            $visitor = Storage::get('visitor_counter.txt');
        }

        return view('back.dashboard.index', [
            'total_articles'   => Article::count(),
            'total_categories' => Category::count(),
            'latest_article'   => Article::with('Category')->wherestatus(1)->latest()->take(5)->get(),
            'popular_article'  => Article::with('Category')->wherestatus(1)->orderBy('views', 'desc')->take(5)->get(),
            'visitor'          => $visitor, // ⬅️ kirim ke dashboard
        ]);
    }
}