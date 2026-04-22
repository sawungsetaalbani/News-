<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

public function index()
{
    $categories = Category::latest()->get();

    return view('admin.categories.index',compact('categories'));
}

public function create()
{
    return view('admin.categories.create');
}



public function store(Request $request)
{
    $request->validate([
        'name'=>'required'
    ]);

    Category::create([
        'name'=>$request->name,
        'slug'=>Str::slug($request->name)
    ]);

    return redirect()->route('categories.index')
    ->with('success','Kategori berhasil dibuat');
}

public function edit($id)
{
    $category = Category::findOrFail($id);

    return view('admin.categories.edit',compact('category'));
}

public function update(Request $request,$id)
{

$category = Category::findOrFail($id);

$category->update([

'name'=>$request->name,

'slug'=>Str::slug($request->name)

]);

return redirect()->route('categories.index')
->with('success','Category berhasil diupdate');

}

public function destroy($id)
{

$category = Category::findOrFail($id);

$category->delete();

return redirect()
->route('categories.index')
->with('success','Category berhasil dihapus');

}

}