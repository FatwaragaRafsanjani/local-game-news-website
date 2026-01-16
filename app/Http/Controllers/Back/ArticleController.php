<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            if (auth()->user()->role == 1) {
                // Admin → semua artikel
                $article = Article::with('Category')->latest()->get();
            } else {
                // Admin biasa → hanya artikelnya sendiri
                $article = Article::with('Category')
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->get();
            }

            return DataTables::of($article)
                ->addIndexColumn()
                ->addColumn('category_id', function ($article) {
                    return $article->Category->name;
                })
                ->addColumn('status', function ($article) {
                    return $article->status == 0
                        ? '<span class="badge bg-danger">Private</span>'
                        : '<span class="badge bg-success">Publish</span>';
                })
                ->addColumn('is_carousel', function ($article) {
                    $checked = $article->is_carousel ? 'checked' : '';
                    return '<input type="checkbox" class="set-carousel" data-id="' . $article->id . '" ' . $checked . '>';
                })
                ->addColumn('button', function ($article) {
                    return '<div class="text-center">
                            <a href="article/' . $article->id . '" class="btn btn-secondary">Detail</a>
                            <a href="article/' . $article->id . '/edit" class="btn btn-primary">Edit</a>
                            <a href="#" onclick="deleteArticle(this)" data-id="' . $article->id . '" class="btn btn-danger">Delete</a>
                        </div>';
                })
                ->rawColumns(['category_id', 'status', 'is_carousel', 'button'])
                ->make();
        }

        return view('back.article.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back.article.create', [
            'categories' => Category::get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArticleRequest $request)
    {
        $data = $request->validated();

        $file = $request->file('img');
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('back', $fileName, 'public');
        // Memastikan artikel punya user yang membuatnya
        $data['user_id'] = auth()->user()->id;
        $data['img'] = $fileName;
        $data['slug'] = Str::slug($data['title']);

        Article::create($data);

        return redirect(url('article'))->with('success', 'Data article has been created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::with(['User', 'Category'])->findOrFail($id);

        // Bukan admin → hanya boleh lihat miliknya
        if (auth()->user()->role != 1 && $article->user_id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('back.article.show', [
            'article' => $article
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);

        // Bukan admin → hanya boleh edit miliknya
        if (auth()->user()->role != 1 && $article->user_id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('back.article.update', [
            'article' => $article,
            'categories' => Category::get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, string $id)
    {
        $article = Article::findOrFail($id);

        // Bukan admin → hanya boleh update miliknya
        if (auth()->user()->role != 1 && $article->user_id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validated();

        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/back/', $fileName);

            Storage::delete('public/back/' . $request->oldImg);
            $data['img'] = $fileName;
        } else {
            $data['img'] = $request->oldImg;
        }

        $data['user_id'] = auth()->user()->id;
        $data['slug'] = Str::slug($data['title']);

        $article->update($data);

        return redirect(url('article'))->with('success', 'Data article has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);

        // Bukan admin → hanya boleh hapus miliknya
        if (auth()->user()->role != 1 && $article->user_id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        Storage::disk('public')->delete('back/' . $article->img);
        $article->delete();

        return response()->json([
            'message' => 'Data article has been deleted'
        ]);
    }

    /**
     * Set article as carousel (max 3).
     */
    public function setCarousel(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        // Bukan admin → tidak boleh ubah carousel
        if (auth()->user()->role != 1 && $article->user_id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $activeCount = Article::where('is_carousel', true)->count();

        if ($request->is_carousel && $activeCount >= 3 && !$article->is_carousel) {
            return response()->json([
                'status' => 'error',
                'message' => 'Maksimal hanya 3 artikel di carousel',
            ], 400);
        }

        $article->is_carousel = $request->is_carousel;
        $article->save();

        return response()->json(['status' => 'success']);
    }
}
