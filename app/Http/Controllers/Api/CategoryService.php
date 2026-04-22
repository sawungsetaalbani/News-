<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryService extends Controller
{
    public function get()
    {
        $data = Category::all();

        return response()->json([
            'status' => true,
            'message' => 'Berhasil',
            'data' => $data
        ]);
    }

    public function detail($id)
    {
        $data = Category::find($id);

        if(!$data){
            return response()->json([
                'status'=>false,
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        return response()->json([
            'status'=>true,
            'message'=>'Berhasil',
            'data'=>$data
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|unique:categories,name'
        ]);

        $data = Category::create([
            'name'=>$request->name,
            'slug'=>Str::slug($request->name)
        ]);

        return response()->json([
            'status'=>true,
            'message'=>'Berhasil tambah data',
            'data'=>$data
        ]);
    }

    public function update(Request $request,$id)
    {
        $data = Category::find($id);

        if(!$data){
            return response()->json([
                'status'=>false,
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        $data->update([
            'name'=>$request->name,
            'slug'=>Str::slug($request->name)
        ]);

        return response()->json([
            'status'=>true,
            'message'=>'Berhasil update',
            'data'=>$data
        ]);
    }

    public function destroy($id)
    {
        $data = Category::find($id);

        if(!$data){
            return response()->json([
                'status'=>false,
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        $data->delete();

        return response()->json([
            'status'=>true,
            'message'=>'Berhasil hapus data'
        ]);
    }
}