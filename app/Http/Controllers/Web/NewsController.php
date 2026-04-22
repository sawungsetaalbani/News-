<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class NewsController extends Controller
{

    // HOME / INDEX BERITA
    public function index()
    {
        $headline = Post::with('category')
                    ->latest()
                    ->first();

        $posts = Post::with('category')
                ->latest()
                ->paginate(6);

        $latest = Post::with('category')  // ← Tambah with('category')
                ->latest()
                ->take(4)  // ← 4 untuk 2x2 grid
                ->get();

        $popular = Post::with('category')  // ← Tambah with('category')
                ->orderBy('views','desc')
                ->take(4)  // ← 4 untuk sidebar
                ->get();

        // 🔥 TAMBAHAN INI:
        $ticker = Post::latest()->limit(8)->pluck('title');
        $categories = Category::take(6)->get();

        return view('web.home', compact(
            'headline',
            'posts',
            'latest',
            'popular',
            'ticker',      // ← Tambah
            'categories'   // ← Tambah
        ));
    }


    // DETAIL BERITA
    public function show($id)
    {
        $post = Post::with('category')
                ->findOrFail($id);

        $post->increment('views');

        $related = Post::where('category_id', $post->category_id)
                ->where('id','!=',$id)
                ->take(3)
                ->get();

        return view('web.detail', compact(
            'post',
            'related'
        ));
    }


    // SEARCH BERITA
    public function search(Request $request)
    {
        $keyword = $request->search;

        $posts = Post::with('category')
                ->where('title','like',"%$keyword%")
                ->orWhere('content','like',"%$keyword%")
                ->latest()
                ->paginate(6);

        $latest = Post::latest()
                ->take(5)
                ->get();

        return view('web.search', compact(
            'posts',
            'keyword',
            'latest'
        ));
    }


    // UPLOAD IMAGE SUMMERNOTE
    public function uploadImage(Request $request)
    {
        if($request->hasFile('file')){

            $path = $request->file('file')
                    ->store('posts','public');

            return response()->json([
                'url' => asset('storage/posts/'.$path)
            ]);
        }
    }

}