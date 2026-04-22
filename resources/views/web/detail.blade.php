@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow-sm">

    <img class="card-img-top"
         src="{{ asset('storage/' . $post->image) }}"
         alt="{{ $post->title }}"
         onerror="this.src='https://placehold.co/800x400?text=No+Image'">

    <div class="card-body p-4">

        <h2>{{ $post->title }}</h2>

        <p class="text-muted">
            {{ $post->created_at->format('d M Y') }}
        </p>

        <hr>

        {{-- ✅ Pakai {!! !!} tanpa e() supaya HTML dari Summernote ter-render --}}
        <div style="line-height:1.8">
            {!! $post->content !!}
        </div>

        <a href="{{ route('news.index') }}" class="btn btn-dark mt-3">
            Back
        </a>

    </div>

</div>

</div>

</div>

@endsection