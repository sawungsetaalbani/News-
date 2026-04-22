@extends('layouts.admin')

@section('title','Data Kategori')

@section('content')

<div class="card">

<div class="card-body">

<h4 class="mb-3">
Data Kategori
</h4>

<a href="{{ route('categories.create') }}"
class="btn btn-primary mb-3">

Tambah Kategori

</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th width="50">No</th>

<th>Nama Category</th>

<th>Slug</th>

<th width="200">Aksi</th>

</tr>

</thead>

<tbody>

@foreach($categories as $category)

<tr>

<td>
{{ $loop->iteration }}
</td>

<td>
{{ $category->name }}
</td>

<td>
{{ $category->slug }}
</td>

<td>

<a href="{{ route('categories.edit',$category->id) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('categories.destroy',$category->id) }}"
method="POST"
class="d-inline delete-form">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-danger btn-sm">

Hapus

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener("DOMContentLoaded", function(){

// DELETE SWEETALERT
document.querySelectorAll(".delete-form").forEach(function(form){

form.addEventListener("submit", function(e){

e.preventDefault();

Swal.fire({

title: 'Yakin hapus?',

text: 'Data tidak bisa dikembalikan!',

icon: 'warning',

showCancelButton: true,

confirmButtonColor: '#d33',

cancelButtonColor: '#3085d6',

confirmButtonText: 'Ya, hapus',

cancelButtonText: 'Batal'

}).then((result)=>{

if(result.isConfirmed){

form.submit();

}

});

});

});

});

</script>


@if(session('success'))

<script>

Swal.fire({

icon:'success',

title:'Berhasil',

text:"{{ session('success') }}",

showConfirmButton:false,

timer:2000

});

</script>

@endif


@endpush