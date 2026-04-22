@extends('layouts.admin')

@section('title','Edit Category')

@section('content')

<div class="card">

<div class="card-body">

<h4 class="mb-3">Edit Category</h4>

<form action="{{ route('categories.update',$category->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label class="form-label">
Nama Category
</label>

<input type="text"
name="name"
value="{{ $category->name }}"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Slug
</label>

<input type="text"
name="slug"
value="{{ $category->slug }}"
class="form-control"
readonly>

<small class="text-muted">
Slug otomatis dari nama category
</small>

</div>

<button class="btn btn-primary">
Update
</button>

<a href="{{ route('categories.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

<script>

let name = document.querySelector('[name=name]');
let slug = document.querySelector('[name=slug]');

if(name && slug){

name.addEventListener('keyup', function(){

slug.value = name.value
.toLowerCase()
.replace(/ /g,'-')
.replace(/[^\w-]+/g,'');

});

}

</script>

@endsection