<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sawung News</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Source+Serif+4:ital,opsz,wght@0,8..60,300;0,8..60,400;1,8..60,300&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <style>
    :root {
      --ink:      #0e0e0e;
      --paper:    #f5f0e8;
      --cream:    #faf7f2;
      --accent:   #c0392b;
      --muted:    #7a7468;
      --rule:     #d4c9b8;
      --gold:     #b8860b;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background-color: var(--cream);
      color: var(--ink);
      font-family: 'Source Serif 4', Georgia, serif;
      font-size: 17px;
      line-height: 1.7;
    }

    /* ── NAVBAR ─────────────────────────────────────────────── */
    .navbar {
      background: var(--ink) !important;
      border-bottom: 3px solid var(--accent);
      padding: 0.6rem 0;
    }

    .navbar-brand {
      font-family: 'Playfair Display', serif;
      font-size: 1.55rem;
      font-weight: 900;
      letter-spacing: -0.5px;
      color: #fff !important;
    }

    .navbar-brand span {
      color: var(--accent);
    }

    .nav-link {
      font-family: 'DM Mono', monospace;
      font-size: 0.72rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #b0a89a !important;
      padding: 0.4rem 1rem !important;
      transition: color 0.2s;
    }

    .nav-link:hover { color: #fff !important; }

    .nav-link.active-link {
      color: var(--accent) !important;
      border-bottom: 1px solid var(--accent);
    }

    /* ── MASTHEAD ────────────────────────────────────────────── */
    .masthead {
      background: var(--paper);
      border-bottom: 1px solid var(--rule);
      padding: 3rem 0 2rem;
      position: relative;
      overflow: hidden;
    }

    .masthead::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 4px;
      background: repeating-linear-gradient(
        90deg,
        var(--accent) 0px,
        var(--accent) 40px,
        var(--ink) 40px,
        var(--ink) 80px,
        var(--paper) 80px,
        var(--paper) 84px
      );
    }

    .masthead-date {
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 0.5rem;
    }

    .masthead-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(3rem, 8vw, 5.5rem);
      font-weight: 900;
      letter-spacing: -2px;
      line-height: 0.92;
      color: var(--ink);
      text-transform: uppercase;
    }

    .masthead-title em {
      font-style: italic;
      color: var(--accent);
    }

    .masthead-rule {
      width: 100%;
      height: 1px;
      background: var(--rule);
      margin: 1.5rem 0;
    }

    .masthead-lead {
      font-size: 0.95rem;
      color: var(--muted);
      max-width: 540px;
      font-weight: 300;
      font-style: italic;
      line-height: 1.6;
    }

    .masthead-tagline {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--accent);
      border: 1px solid var(--accent);
      display: inline-block;
      padding: 0.2rem 0.6rem;
      margin-bottom: 1rem;
    }

    /* ── TICKER ──────────────────────────────────────────────── */
    .ticker-bar {
      background: var(--ink);
      color: #fff;
      overflow: hidden;
      padding: 0.45rem 0;
      border-bottom: 1px solid #333;
    }

    .ticker-label {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      background: var(--accent);
      color: #fff;
      padding: 0.15rem 0.7rem;
      margin-right: 1rem;
      white-space: nowrap;
      flex-shrink: 0;
    }

    .ticker-wrapper {
      display: flex;
      align-items: center;
      width: 100%;
      overflow: hidden;
    }

    .ticker-track {
      display: flex;
      gap: 3rem;
      animation: ticker-scroll 30s linear infinite;
      white-space: nowrap;
    }

    .ticker-track span {
      font-family: 'DM Mono', monospace;
      font-size: 0.72rem;
      letter-spacing: 0.06em;
      opacity: 0.8;
    }

    .ticker-track span::before {
      content: '◆ ';
      color: var(--accent);
      font-size: 0.55rem;
    }

    @keyframes ticker-scroll {
      0%   { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    /* ── SECTION LABEL ───────────────────────────────────────── */
    .section-label {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.22em;
      text-transform: uppercase;
      color: var(--accent);
      display: flex;
      align-items: center;
      gap: 0.8rem;
      margin-bottom: 1.5rem;
    }

    .section-label::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--rule);
    }

    /* ── CARD BASE ───────────────────────────────────────────── */
    .card-news {
      background: var(--paper);
      border: 1px solid var(--rule);
      border-radius: 0;
      overflow: hidden;
      transition: transform 0.25s, box-shadow 0.25s;
    }

    .card-news:hover {
      transform: translateY(-3px);
      box-shadow: 4px 4px 0 var(--ink);
    }

    .card-news .card-img-wrapper {
      overflow: hidden;
      position: relative;
    }

    .card-news .card-img-wrapper img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      display: block;
      transition: transform 0.5s ease;
      filter: sepia(15%);
    }

    .card-news:hover .card-img-wrapper img {
      transform: scale(1.04);
      filter: sepia(0%);
    }

    .card-news .card-category {
      font-family: 'DM Mono', monospace;
      font-size: 0.6rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: #fff;
      background: var(--accent);
      position: absolute;
      top: 0.75rem; left: 0.75rem;
      padding: 0.15rem 0.5rem;
    }

    .card-news .card-body { padding: 1.25rem; }

    .card-news .card-meta {
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.1em;
      color: var(--muted);
      margin-bottom: 0.5rem;
    }

    .card-news .card-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.2rem;
      font-weight: 700;
      line-height: 1.3;
      color: var(--ink);
      margin-bottom: 0.6rem;
    }

    .card-news .card-excerpt {
      font-size: 0.88rem;
      color: var(--muted);
      line-height: 1.6;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .card-news .card-footer-bar {
      border-top: 1px solid var(--rule);
      padding: 0.7rem 1.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--cream);
    }

    .card-news .card-footer-bar a {
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--ink);
      text-decoration: none;
      border-bottom: 1px solid var(--ink);
      padding-bottom: 1px;
      transition: color 0.2s, border-color 0.2s;
    }

    .card-news .card-footer-bar a:hover {
      color: var(--accent);
      border-color: var(--accent);
    }

    /* ── HERO CARD ───────────────────────────────────────────── */
    .hero-card {
      position: relative;
      overflow: hidden;
      background: var(--ink);
      border: 1px solid var(--rule);
    }

    .hero-card img {
      width: 100%;
      height: 480px;
      object-fit: cover;
      opacity: 0.55;
      filter: sepia(30%);
      display: block;
      transition: transform 0.6s ease;
    }

    .hero-card:hover img {
      transform: scale(1.03);
      opacity: 0.45;
    }

    .hero-card-body {
      position: absolute;
      bottom: 0; left: 0; right: 0;
      padding: 2rem;
      background: linear-gradient(to top, rgba(14,14,14,0.95) 0%, transparent 100%);
    }

    .hero-card-cat {
      font-family: 'DM Mono', monospace;
      font-size: 0.6rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: #fff;
      background: var(--accent);
      display: inline-block;
      padding: 0.15rem 0.5rem;
      margin-bottom: 0.75rem;
    }

    .hero-card-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      font-weight: 900;
      color: #fff;
      line-height: 1.2;
      margin-bottom: 0.75rem;
    }

    .hero-card-meta {
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.1em;
      color: #aaa;
    }

    .hero-read-btn {
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: #fff;
      border: 1px solid rgba(255,255,255,0.4);
      background: transparent;
      padding: 0.4rem 1.1rem;
      text-decoration: none;
      display: inline-block;
      margin-top: 0.8rem;
      transition: background 0.2s, border-color 0.2s;
    }

    .hero-read-btn:hover {
      background: var(--accent);
      border-color: var(--accent);
      color: #fff;
    }

    /* ── SIDEBAR ─────────────────────────────────────────────── */
    .sidebar-widget {
      border: 1px solid var(--rule);
      background: var(--paper);
      padding: 1.25rem;
    }

    .sidebar-widget-title {
      font-family: 'Playfair Display', serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--ink);
      border-bottom: 2px solid var(--ink);
      padding-bottom: 0.5rem;
      margin-bottom: 1rem;
    }

    .sidebar-news-item {
      display: flex;
      gap: 0.75rem;
      padding: 0.75rem 0;
      border-bottom: 1px solid var(--rule);
      text-decoration: none;
      color: inherit;
      transition: opacity 0.2s;
    }

    .sidebar-news-item:last-child { border-bottom: none; }
    .sidebar-news-item:hover { opacity: 0.75; }

    .sidebar-news-item img {
      width: 72px;
      height: 56px;
      object-fit: cover;
      flex-shrink: 0;
      filter: sepia(10%);
    }

    .sidebar-news-item .sni-title {
      font-family: 'Playfair Display', serif;
      font-size: 0.88rem;
      font-weight: 700;
      line-height: 1.3;
      color: var(--ink);
    }

    .sidebar-news-item .sni-meta {
      font-family: 'DM Mono', monospace;
      font-size: 0.58rem;
      letter-spacing: 0.1em;
      color: var(--muted);
      margin-top: 0.25rem;
    }

    /* Quote widget */
    .quote-widget {
      background: var(--ink);
      color: var(--paper);
      padding: 1.5rem;
      position: relative;
      overflow: hidden;
    }

    .quote-widget::before {
      content: '"';
      font-family: 'Playfair Display', serif;
      font-size: 8rem;
      line-height: 1;
      color: var(--accent);
      opacity: 0.25;
      position: absolute;
      top: -1rem; left: 0.5rem;
    }

    .quote-widget p {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: 0.95rem;
      line-height: 1.6;
      position: relative;
    }

    .quote-widget cite {
      font-family: 'DM Mono', monospace;
      font-size: 0.6rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--accent);
      display: block;
      margin-top: 0.75rem;
    }

    /* ── CATEGORY PILLS ──────────────────────────────────────── */
    .category-pill {
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      border: 1px solid var(--ink);
      color: var(--ink);
      background: transparent;
      padding: 0.3rem 0.9rem;
      display: inline-block;
      text-decoration: none;
      transition: background 0.2s, color 0.2s;
    }

    .category-pill:hover,
    .category-pill.active {
      background: var(--ink);
      color: var(--paper);
    }

    /* ── FOOTER ──────────────────────────────────────────────── */
    footer {
      background: var(--ink) !important;
      margin-top: 5rem;
      border-top: 3px solid var(--accent);
    }

    .footer-brand {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 900;
      color: #fff;
      letter-spacing: -1px;
    }

    .footer-brand span { color: var(--accent); }

    .footer-tagline {
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: #666;
      margin-top: 0.4rem;
    }

    .footer-nav a {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #888;
      text-decoration: none;
      transition: color 0.2s;
    }

    .footer-nav a:hover { color: var(--accent); }

    .footer-copy {
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.1em;
      color: #555;
      border-top: 1px solid #222;
      padding-top: 1.25rem;
      margin-top: 1.25rem;
    }

    /* ── MISC ────────────────────────────────────────────────── */
    .no-image-placeholder {
      width: 100%;
      height: 220px;
      background: repeating-linear-gradient(
        -45deg,
        var(--rule) 0px,
        var(--rule) 1px,
        var(--paper) 1px,
        var(--paper) 12px
      );
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .no-image-placeholder span {
      font-family: 'DM Mono', monospace;
      font-size: 0.6rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--rule);
    }

    @media (max-width: 768px) {
      .hero-card img { height: 320px; }
      .masthead-title { letter-spacing: -1px; }
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="/">Sawung<span>News</span></a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link active-link" href="/">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Politik</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Teknologi</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Ekonomi</a></li>
        <li class="nav-item"><a class="nav-link" href="/admin">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- TICKER -->
<!-- TICKER -->
<div class="ticker-bar">
  <div class="container">
    <div class="ticker-wrapper">
      <span class="ticker-label">Breaking</span>
      <div style="overflow:hidden; flex:1;">
        <div class="ticker-track">
          {{-- STATIC FALLBACK jika $ticker kosong --}}
          <span>Pasar saham Asia menguat di tengah sentimen positif global</span>
          <span>Pemerintah umumkan kebijakan energi baru terbarukan 2025</span>
          <span>Teknologi AI semakin masuk ke sektor pendidikan Indonesia</span>
          <span>Timnas Indonesia lolos babak kualifikasi Piala Dunia</span>
          
          {{-- DYNAMIC TICKER --}}
          @if(isset($ticker) && $ticker->count() > 0)
            @foreach($ticker as $title)
            <span>{{ Str::limit($title, 75) }}</span>
            @endforeach
            {{-- Duplikat untuk loop mulus --}}
            @foreach($ticker as $title)
            <span>{{ Str::limit($title, 75) }}</span>
            @endforeach
          @else
            {{-- Fallback statis duplikat --}}
            <span>Pasar saham Asia menguat di tengah sentimen positif global</span>
            <span>Pemerintah umumkan kebijakan energi baru terbarukan 2025</span>
            <span>Teknologi AI semakin masuk ke sektor pendidikan Indonesia</span>
            <span>Timnas Indonesia lolos babak kualifikasi Piala Dunia</span>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MASTHEAD -->
<header class="masthead">
  <div class="container">
    <div class="row align-items-end">
      <div class="col-lg-8">
        <p class="masthead-date">{{ date('l, d F Y') }} &nbsp;·&nbsp; Edisi Digital</p>
        <div class="masthead-tagline">Terpercaya · Mendalam · Akurat</div>
        <h1 class="masthead-title">Simple<br><em>News</em></h1>
      </div>
      <div class="col-lg-4 mt-3 mt-lg-0">
        <div class="masthead-rule"></div>
        <p class="masthead-lead">
          Menyajikan informasi terkini, mendalam, dan akurat tentang berbagai topik — dari politik, ekonomi, teknologi, hingga hiburan.
        </p>
      </div>
    </div>
  </div>
</header>

<!-- MAIN CONTENT -->
<main class="container mt-5">
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="py-5">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4">
        <div class="footer-brand">Dwi<span>News</span></div>
        <div class="footer-tagline">Terpercaya · Mendalam · Akurat</div>
        <p style="color:#555; font-size:.82rem; margin-top:1rem; line-height:1.6;">
          Media digital Indonesia yang berkomitmen menyajikan berita objektif dengan integritas jurnalistik tertinggi.
        </p>
      </div>
      <div class="col-6 col-lg-2 offset-lg-2">
        <div style="font-family:'DM Mono',monospace;font-size:.6rem;letter-spacing:.2em;text-transform:uppercase;color:#555;margin-bottom:.75rem;">Rubrik</div>
        <nav class="footer-nav d-flex flex-column gap-2">
          <a href="#">Politik</a>
          <a href="#">Ekonomi</a>
          <a href="#">Teknologi</a>
          <a href="#">Hiburan</a>
          <a href="#">Olahraga</a>
        </nav>
      </div>
      <div class="col-6 col-lg-2">
        <div style="font-family:'DM Mono',monospace;font-size:.6rem;letter-spacing:.2em;text-transform:uppercase;color:#555;margin-bottom:.75rem;">Perusahaan</div>
        <nav class="footer-nav d-flex flex-column gap-2">
          <a href="#">Tentang Kami</a>
          <a href="#">Redaksi</a>
          <a href="#">Kontak</a>
          <a href="#">Kebijakan Privasi</a>
        </nav>
      </div>
    </div>

    <div class="footer-copy d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span>Copyright © {{ date('Y') }} DwiNews. Hak cipta dilindungi.</span>
      <span style="color:var(--accent)">◆ Jurnalisme Tanpa Kompromi</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Duplicate ticker for seamless loop
  const track = document.querySelector('.ticker-track');
  if (track) {
    track.innerHTML += track.innerHTML;
  }
</script>

</body>
</html>