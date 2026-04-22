<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::with('category')
                ->latest()
                ->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }


    public function create()
    {
        $categories = Category::all();

        return view('admin.posts.create', compact('categories'));
    }


    public function store(Request $request)
{
    $request->validate([
        'title'       => 'required',
        'category_id' => 'required',
        'content'     => 'required',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $image = null;

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $image = $file->storeAs('posts', $filename, 'public');
    }

    Post::create([
        'title'       => $request->title,
        'category_id' => $request->category_id,
        'content'     => $request->content,
        'image'       => $image
    ]);

    return redirect()->route('news.index')
        ->with('success', 'Post berhasil dibuat');
}

public function edit(Post $post)
{
    $categories = Category::all();

    return view('admin.posts.edit', compact(
        'post',
        'categories'
    ));
}


    public function update(Request $request, Post $post)
{
    $request->validate([
        'title'       => 'required',
        'category_id' => 'required',
        'content'     => 'required',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = [
        'title'       => $request->title,
        'category_id' => $request->category_id,
        'content'     => $request->content
    ];

    if ($request->hasFile('image')) {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $file = $request->file('image');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $data['image'] = $file->storeAs('posts', $filename, 'public');
    }

    $post->update($data);

    return redirect()->route('news.index')
        ->with('success', 'Post berhasil diupdate');
}


    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('news.index')  // ✅ fix
            ->with('success', 'Post berhasil dihapus');
    }


    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $path = $request->file('file')->store('posts/images', 'public');

        return response()->json([
            'url' => asset('storage/' . $path)
        ]);
    }
}