@extends('web.home')

@section('content')

<div class="container">

    <h2 class="page-title">
        Hasil Pencarian : "{{ $keyword }}"
    </h2>

    <div class="news-wrapper">

        {{-- LIST BERITA --}}
        <div class="news-list">

            @if($posts->count() > 0)

                @foreach($posts as $post)

                <div class="news-card">

                    <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}">

                    <div class="news-content">

                        <h3>
                            <a href="{{ route('news.show',$post->id) }}">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <p>
                            {{ Str::limit($post->content,120) }}
                        </p>

                        <span class="news-date">
                            {{ $post->created_at->format('d M Y') }}
                        </span>

                    </div>

                </div>

                @endforeach

            @else

                <p class="no-result">
                    Berita tidak ditemukan.
                </p>

            @endif

            <div class="pagination">
                {{ $posts->links() }}
            </div>

        </div>


        {{-- SIDEBAR --}}
        <div class="sidebar">

            <h3>Berita Terbaru</h3>

            @foreach($latest as $item)

            <div class="sidebar-news">

                <img src="{{ asset('storage/'.$item->image) }}">

                <a href="{{ route('news.show',$item->id) }}">
                    {{ $item->title }}
                </a>

            </div>

            @endforeach

        </div>

    </div>

</div>

@endsection