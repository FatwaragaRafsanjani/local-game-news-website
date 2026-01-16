<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

// Controller untuk halaman depan (Front) → menampilkan artikel ke pengunjung
class ArticleController extends Controller
{
    /**
     * Halaman daftar artikel (index).
     * Bisa menampilkan artikel terbaru + fitur pencarian + carousel.
     */
    public function index()
    {
        // Ambil keyword pencarian (kalau ada)
        $keyword = request()->keyword;

        // Ambil artikel untuk carousel (max 3, yang publish & ditandai is_carousel)
        $carouselArticles = Article::where('status', 1)
            ->where('is_carousel', 1)
            ->latest()
            ->take(3)
            ->get();

        // Kalau carousel kosong → ambil 3 artikel terbaru publish
        if ($carouselArticles->isEmpty()) {
            $carouselArticles = Article::where('status', 1)
                ->latest()
                ->take(3)
                ->get();
        }

        // Ambil artikel utama (yang status = publish)
        $articles = Article::with('Category')
            ->whereStatus(1)
            ->when($keyword, function ($query) use ($keyword) {
                // filter pencarian berdasarkan judul
                return $query->where('title', 'like', '%' . $keyword . '%');
            })
            ->latest()
            ->paginate(9) // tampilkan 9 artikel per halaman
            ->withQueryString(); // biar pagination tetap bawa keyword

        return view('front.article.index', [
            'articles' => $articles,
            'keyword' => $keyword,
            'carouselArticles' => $carouselArticles // data untuk slider carousel
        ]);
    }

    /**
     * Halaman detail artikel (show).
     * Menampilkan isi artikel + kategori + carousel.
     */
    public function show($slug)
    {
        // Cari artikel berdasarkan slug (jika tidak ketemu → 404)
        $article = Article::whereSlug($slug)
            ->where('status', 1)   // hanya tampilkan publish
            ->firstOrFail(); 

        // Tambah jumlah view artikel
        $article->increment('views');

        // Ambil artikel untuk carousel (sama seperti di index)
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

        return view('front.article.show', [
            'article' => $article, // artikel yang dibuka
            'categories' => Category::orderBy('name', 'asc')->get(), // semua kategori
            'carouselArticles' => $carouselArticles // untuk slider di halaman detail
        ]);
    }
}
