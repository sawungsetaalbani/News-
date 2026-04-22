@extends('layouts.app')

@section('content')
<div class="demo-section">
    <!-- Category Filter -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('news.index') }}" class="category-pill {{ request()->routeIs('news.index') ? 'active' : '' }}">Semua</a>
        @foreach($categories as $category)
            <a href="#" class="category-pill">{{ $category->name }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        <!-- MAIN CONTENT -->
        <div class="col-lg-8">
            
            @if($headline)
            <!-- HERO -->
            <div class="section-label">Berita Utama</div>
            <div class="hero-card mb-4">
                <img src="{{ $headline->image ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=900&q=80' }}" 
                     alt="{{ $headline->title }}" 
                     style="width:100%;height:480px;object-fit:cover;">
                <div class="hero-card-body">
                    <span class="hero-card-cat">{{ $headline->category->name ?? 'Uncategorized' }}</span>
                    <h2 class="hero-card-title">{{ Str::limit($headline->title, 85) }}</h2>
                    <div class="hero-card-meta">
                        Oleh <strong style="color:#eee">{{ $headline->author ?? 'Redaksi' }}</strong> 
                        · {{ $headline->created_at->format('d M Y') }} 
                        · {{ ceil(str_word_count(strip_tags($headline->excerpt ?? $headline->content))/200) }} menit baca
                    </div>
                    <a href="{{ route('news.show', $headline->id) }}" class="hero-read-btn">Baca Selengkapnya →</a>
                </div>
            </div>
            @endif

            <!-- LATEST GRID -->
            <div class="section-label">Terbaru</div>
            <div class="row g-3">
                @forelse($latest as $post)
                <div class="col-sm-6">
                    <div class="card-news h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ $post->image ?? 'https://via.placeholder.com/600x220?text=No+Image' }}" alt="{{ $post->title }}">
                            <span class="card-category">{{ $post->category->name ?? 'Uncategorized' }}</span>
                        </div>
                        <div class="card-body">
                            <div class="card-meta">
                                {{ $post->created_at->format('d M Y') }} 
                                · {{ ceil(str_word_count(strip_tags($post->excerpt ?? $post->content))/200) }} mnt
                            </div>
                            <h3 class="card-title">{{ Str::limit($post->title, 65) }}</h3>
                            <p class="card-excerpt">{{ Str::limit(strip_tags($post->excerpt ?? $post->content), 110) }}</p>
                        </div>
                        <div class="card-footer-bar">
                            <a href="{{ route('news.show', $post->id) }}">Baca Selengkapnya</a>
                            <small>{{ number_format($post->views ?? 0) }} dibaca</small>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>Belum ada berita</h4>
                    </div>
                @endforelse
            </div>

            @if(isset($posts) && $posts->count())
            <div class="mt-5">
                {{ $posts->appends(request()->query())->links() }}
            </div>
            @endif
        </div>

        <!-- SIDEBAR -->
        <div class="col-lg-4">
            <div class="quote-widget mb-4">
                <p>Jurnalisme bukan sekadar menyampaikan fakta, tetapi menerangi jalan menuju kebenaran.</p>
                <cite>— Prinsip Redaksi</cite>
            </div>

            <div class="sidebar-widget mb-4">
                <div class="sidebar-widget-title">Paling Banyak Dibaca</div>
                @foreach($popular as $post)
                <a href="{{ route('news.show', $post->id) }}" class="sidebar-news-item">
                    <img src="{{ $post->image ?? 'https://via.placeholder.com/72x56?text=No+Img' }}" alt="{{ $post->title }}">
                    <div>
                        <div class="sni-title">{{ Str::limit($post->title, 45) }}</div>
                        <div class="sni-meta">
                            {{ $post->created_at->format('d M') }} 
                            · {{ ceil(str_word_count(strip_tags($post->excerpt ?? $post->content))/200) }} mnt
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="sidebar-widget">
                <div class="sidebar-widget-title">Kategori</div>
                <div class="d-flex flex-wrap gap-2 pt-1">
                    @foreach($categories as $category)
                        <a href="#" class="category-pill">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection