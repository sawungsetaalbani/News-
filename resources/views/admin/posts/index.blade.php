@extends('layouts.admin')

@section('title','Data Berita')

@section('content')

<div class="card">

<div class="card-body">

<h4 class="mb-3">
Data Berita
</h4>

<a href="{{ route('news.create') }}"
class="btn btn-primary mb-3">
Tambah Berita
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
    <th width="50">No</th>
    <th>Gambar</th>
    <th>Judul</th>
    <th>Kategori</th>
    <th>Tanggal</th>
    <th width="200">Aksi</th>
</tr>
</thead>

<tbody>

@foreach($posts as $post)
<tr>

    <td>{{ $loop->iteration }}</td>

    <td>
        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}"
                 width="80"
                 class="rounded"
                 onerror="this.onerror=null;this.src='https://placehold.co/80x60?text=No+Image'">
        @else
            <img src="https://placehold.co/80x60?text=No+Image"
                 width="80"
                 class="rounded">
        @endif
    </td>

    <td>{{ $post->title }}</td>

    <td>{{ $post->category->name ?? '-' }}</td>

    <td>{{ $post->created_at->format('d M Y') }}</td>

    <td>
        <a href="{{ route('news.edit', $post->id) }}"
           class="btn btn-warning btn-sm">
            Edit
        </a>

        <form action="{{ route('news.delete', $post->id) }}"
              method="POST"
              class="d-inline delete-form">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
                Hapus
            </button>
        </form>
    </td>

</tr>
@endforeach

</tbody>

</table>

{{ $posts->links() }}

</div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".delete-form").forEach(form => {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin hapus?',
                text: 'Data berita akan dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush