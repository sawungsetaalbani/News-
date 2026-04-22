@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')

<div class="card">

    <div class="card-body">

        <h4 class="mb-3">Edit Berita</h4>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('news.update', $post->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Judul Berita</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ $post->title }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Kategori Berita</label>
                <select name="category_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $post->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Gambar Saat Ini</label><br>
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}"
                         width="200"
                         class="rounded mb-2"
                         onerror="this.src='https://placehold.co/200x150?text=No+Image'">
                @else
                    <p class="text-muted">Tidak ada gambar</p>
                @endif
            </div>

            <div class="mb-3">
                <label>Ganti Gambar</label>
                <input type="file"
                       name="image"
                       class="form-control"
                       id="imageInput"
                       accept=".jpg,.jpeg,.png">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
            </div>

            <div class="mb-3" id="preview-wrapper" style="display:none;">
                <img id="preview" width="200" class="rounded">
            </div>

            <div class="mb-3">
                <label>Isi Berita</label>
                <textarea name="content"
                          id="summernote">{{ $post->content }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('news.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection

@push('scripts')

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function () {

    // Preview gambar baru sebelum upload
    $('#imageInput').on('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#preview').attr('src', e.target.result);
                $('#preview-wrapper').show();
            }
            reader.readAsDataURL(file);
        }
    });

    // Summernote
    $('#summernote').summernote({
        height: 300,
        placeholder: 'Tulis isi berita di sini...',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'italic']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
            onImageUpload: function (files) {
                uploadImage(files[0]);
            }
        }
    });
});

function uploadImage(file) {
    let data = new FormData();
    data.append("file", file);

    $.ajax({
        url: "{{ route('news.upload.image') }}",
        type: "POST",
        data: data,
        cache: false,
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function (response) {
            $('#summernote').summernote('insertImage', response.url);
        }
    });
}
</script>

@endpush