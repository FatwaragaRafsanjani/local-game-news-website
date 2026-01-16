<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

// Controller untuk halaman kategori artikel di sisi Front
class CategoryController extends Controller
{
    /**
     * Menampilkan artikel berdasarkan kategori.
     */
    public function index($slugCategory)
    {
        // Ambil artikel untuk carousel (max 3 artikel publish + ditandai is_carousel)
        $carouselArticles = Article::where('status', 1)
            ->where('is_carousel', 1)
            ->latest()
            ->take(3)
            ->get();

        // Kalau carousel kosong → pakai 3 artikel publish terbaru
        if ($carouselArticles->isEmpty()) {
            $carouselArticles = Article::where('status', 1)
                ->latest()
                ->take(3)
                ->get();
        }

        // Ambil artikel berdasarkan kategori (filter by slug kategori)
        $articles = Article::with('Category')
            ->where('status', 1) // Filter hanya artikel publish
            ->whereHas('category', function ($q) use ($slugCategory) {
                $q->where('slug', $slugCategory);
            })
            ->latest()
            ->paginate(9);

        // Kirim data ke view
        return view('front.category.index', [
            'articles' => $articles,             // daftar artikel di kategori tersebut
            'category' => $slugCategory,         // slug kategori (untuk judul halaman/view)
            'carouselArticles' => $carouselArticles // artikel untuk carousel slider
        ]);
    }
}
