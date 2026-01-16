<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

// Controller untuk halaman depan (home) dan about
class HomeController extends Controller
{
    /**
     * Halaman utama (Home Page)
     */
    public function index(Request $request)
    {
        // Ambil keyword pencarian (jika ada)
        $keyword = $request->input('keyword');

        // Ambil artikel terbaru (1 artikel paling baru) → biasanya ditampilkan besar di homepage
        $latest_post = Article::with(['User', 'Category'])
            ->where('status', 1)
            ->latest()
            ->first();

        // Ambil artikel untuk carousel (hanya yang dicentang is_carousel)
        $carouselArticles = Article::where('status', 1)
            ->where('is_carousel', 1)
            ->latest()
            ->take(3)
            ->get();

        // Jika carousel kosong → fallback ambil 3 artikel terbaru
        if ($carouselArticles->isEmpty()) {
            $carouselArticles = Article::where('status', 1)
                ->latest()
                ->take(3)
                ->get();
        }

        // Ambil daftar artikel lain (selain artikel terbaru)
        $articles = Article::with(['User', 'Category'])
            ->when($keyword, function ($query) use ($keyword) {
                // Filter berdasarkan judul atau deskripsi
                return $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', '%' . $keyword . '%')
                        ->orWhere('desc', 'like', '%' . $keyword . '%');
                });
            })
            ->where('id', '!=', optional($latest_post)->id) // jangan duplikat artikel terbaru
            ->whereStatus(1)                                // hanya artikel publish
            ->latest()
            ->paginate(6)                                   // tampilkan 6 per halaman
            ->withQueryString();                            // agar query ?keyword tetap ada saat pagination

        // Kirim data ke view
        return view('front.home.index', [
            'latest_post'      => $latest_post,               // artikel utama
            'carouselArticles' => $carouselArticles,          // untuk slider
            'articles'         => $articles,                  // daftar artikel lain
            'categories'       => Category::orderBy('name', 'asc')->get(), // daftar kategori
            'keyword'          => $keyword,                   // keyword pencarian
        ]);
    }

    /**
     * Halaman About
     */
    public function about()
    {
        // Sama seperti di index: ambil artikel untuk carousel
        $carouselArticles = Article::where('status', 1)
            ->where('is_carousel', 1)
            ->latest()
            ->take(3)
            ->get();

        if ($carouselArticles->isEmpty()) {
            $carouselArticles = Article::where('status', 1)
                ->latest()
                ->take(3)
                ->get();
        }

        // Kirim data ke view
        return view('front.home.about', [
            'categories'       => Category::orderBy('name', 'asc')->get(), // kategori untuk sidebar/menu
            'carouselArticles' => $carouselArticles,                      // artikel untuk slider
        ]);
    }
}
