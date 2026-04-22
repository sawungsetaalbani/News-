<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class NewsApiController extends Controller
{
    // GET /api/news
    public function index()
    {
        $posts = Post::with('category')
                ->latest()
                ->paginate(10);

        return response()->json([
            'success' => true,
            'data'    => $posts
        ]);
    }

    // GET /api/news/{id}
    public function show($id)
    {
        $post = Post::with('category')->find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        $post->increment('views');

        return response()->json([
            'success' => true,
            'data'    => $post
        ]);
    }

    // POST /api/news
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
            $file     = $request->file('image');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $image    = $file->storeAs('posts', $filename, 'public');
        }

        $post = Post::create([
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'content'     => $request->content,
            'image'       => $image
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dibuat',
            'data'    => $post
        ], 201);
    }

    // POST /api/news/{id} (pakai POST + _method PUT untuk support multipart)
    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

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

            $file          = $request->file('image');
            $filename      = uniqid() . '.' . $file->getClientOriginalExtension();
            $data['image'] = $file->storeAs('posts', $filename, 'public');
        }

        $post->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil diupdate',
            'data'    => $post
        ]);
    }

    // DELETE /api/news/{id}
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus'
        ]);
    }
}