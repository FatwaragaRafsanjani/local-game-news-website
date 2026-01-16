<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


// FRONT CONTROLLERS
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ArticleController as FrontArticleController;
use App\Http\Controllers\Front\CategoryController as FrontCategoryController;

// BACK CONTROLLERS
use App\Http\Controllers\Back\DashboardController;
use App\Http\Controllers\Back\ArticleController;
use App\Http\Controllers\Back\CategoryController;
use App\Http\Controllers\Back\UserController;


/*
| FRONTEND ROUTES (untuk pengunjung)
*/
Route::get('/', [HomeController::class, 'index']);
Route::get('/', [HomeController::class, 'index'])->name('home');   // homepage
Route::get('/about', [HomeController::class, 'about']);           // halaman about

// Artikel publik
Route::get('/p/{slug}', [FrontArticleController::class, 'show']); // detail artikel
Route::get('/articles', [FrontArticleController::class, 'index']); // list artikel
// keyword di kirimkan database melalui route dan dikembalikan ke search
Route::get('/articles/search', [FrontArticleController::class, 'index'])->name('search'); // pencarian artikel

// Kategori publik
Route::get('/category/{slug}', [FrontCategoryController::class, 'index']);


/*
| BACKEND ROUTES (butuh login)
*/
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    // ->withoutMiddleware(['auth']);

    // Manajemen Artikel
    Route::resource('article', ArticleController::class);
    Route::post('/articles/{id}/set-carousel', [ArticleController::class, 'setCarousel'])->name('articles.setCarousel');

    // Manajemen Kategori (hanya untuk role tertentu → middleware UserAccess:1)
    Route::resource('/categories', CategoryController::class)->only([
        'index',
        'store',
        'update',
        'destroy'
    ])->middleware('UserAccess:1');

    // Manajemen User
    Route::resource('/users', UserController::class);
    Route::put('/admin/users/{id}/approve', [UserController::class, 'approve'])->name('users.approve');
    Route::put('/admin/users/{id}/unapprove', [UserController::class, 'unapprove'])->name('users.unapprove');

    // File Manager (package UniSharp)
    Route::group(['prefix' => 'laravel-filemanager'], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });
});


/*
| AUTH ROUTES (login / register / reset password)
*/
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/*
| VISITOR COUNTER ROUTES
*/
Route::middleware(['visitor.counter'])->group(function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/artikel/{slug}', [HomeController::class, 'show']);
    Route::get('/kategori/{slug}', [HomeController::class, 'category']);
});
