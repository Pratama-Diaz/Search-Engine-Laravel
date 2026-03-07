<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>SearchBook</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: #fff !important;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.9rem 1.5rem;
        }
        .navbar-brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1a56db !important;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .navbar-brand i {
            font-size: 1.3rem;
        }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, #1a56db 0%, #06b6d4 100%);
            padding: 3.5rem 1rem 5rem;
            text-align: center;
        }
        .hero h1 {
            color: #fff;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }
        .hero p {
            color: rgba(255,255,255,0.8);
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        /* ── SEARCH CARD ── */
        .search-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.2rem 1.4rem;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            max-width: 680px;
            margin: 0 auto;
        }
        .search-card .form-control,
        .search-card .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px !important;
            font-size: 0.95rem;
            padding: 0.6rem 0.9rem;
            color: #1e293b;
            transition: border-color .2s, box-shadow .2s;
        }
        .search-card .form-control:focus,
        .search-card .form-select:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26,86,219,0.12);
        }
        .search-card .form-select {
            max-width: 90px;
        }
        .btn-search {
            background: #1a56db;
            color: #fff;
            border: none;
            border-radius: 10px !important;
            padding: 0.6rem 1.4rem;
            font-weight: 600;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            transition: background .15s, transform .1s;
            cursor: pointer;
        }
        .btn-search:hover  { background: #1648c0; }
        .btn-search:active { transform: scale(0.97); }

        /* ── RESULT CARDS ── */
        .results-wrap {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem 3rem;
        }

        .result-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 1.2rem 1.4rem;
            margin-bottom: 1rem;
            transition: box-shadow .2s, transform .15s;
        }
        .result-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        .result-card .book-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1a56db;
            text-decoration: none;
        }
        .result-card .book-title:hover { text-decoration: underline; }
        .result-card .book-author {
            font-size: 0.83rem;
            color: #64748b;
            margin-top: 0.15rem;
        }
        .result-card .book-desc {
            font-size: 0.87rem;
            color: #475569;
            margin-top: 0.5rem;
            line-height: 1.6;
        }
        .badge-genre {
            font-size: 0.72rem;
            background: #eff6ff;
            color: #1a56db;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            padding: 0.2rem 0.7rem;
            font-weight: 600;
        }
        .result-content {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}

.book-image {
    width: 90px;
    height: 130px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.book-price {
    margin-top: 0.5rem;
    font-size: 0.9rem;
    font-weight: 600;
    color: #16a34a;
}

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
            color: #94a3b8;
        }
        .empty-state i { font-size: 3rem; display: block; margin-bottom: 1rem; }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <i class="bi bi-book-half"></i> SearchBook
                </a>
            </div>
        </nav>
    </header>

    {{-- HERO + SEARCH --}}
    <div class="hero">
        <h1>Temukan Buku yang Kamu Cari</h1>
        <p>Cari dari ribuan judul buku dengan cepat dan mudah</p>

        <div class="search-card">
            <form action="/search" method="GET">
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <div class="flex-grow-1">
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Judul buku, pengarang, atau kata kunci..."
                            name="q"
                            id="cari"
                        >
                    </div>
                    <select class="form-select" name="rank" id="rank">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="20">20</option>
                    </select>
                    <button type="submit" class="btn-search" id="search">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

<div class="results-wrap" id="content">
    @if(!isset($query) || !$query)
        <div class="empty-state">
            <i class="bi bi-search"></i>
            <p>Masukkan kata kunci untuk mulai mencari buku</p>
        </div>

    @elseif(count($results) === 0)
        <div class="empty-state">
            <i class="bi bi-book"></i>
            <p>Tidak ada hasil untuk <strong>"{{ $query }}"</strong></p>
        </div>

    @else
        <p class="text-muted small mb-3">{{ count($results) }} hasil untuk <strong>"{{ $query }}"</strong></p>

@foreach($results as $r)
<div class="result-card">
    <div class="result-content">

        {{-- Gambar Buku --}}
        <img 
            src="{{ !empty($r['image']) ? 'http://books.toscrape.com/' . $r['image'] : 'https://via.placeholder.com/90x130?text=No+Image' }}" 
            alt="Book Image"
            class="book-image"
        >

        <div class="flex-grow-1">

            <a href="{{ $r['url'] }}" class="book-title" target="_blank">
                {{ $r['title'] ?? $r['url'] }}
            </a>

            <div class="book-author">
                <i class="bi bi-link-45deg"></i> {{ $r['url'] }}
            </div>

            <div class="book-desc">
                Singularitas: <strong>{{ round($r['score'], 4) }}</strong>
            </div>

            {{-- Harga Buku --}}
            <div class="book-price">
                Rp {{ number_format($r['price'] ?? 0, 0, ',', '.') }}
            </div>

        </div>
    </div>
</div>
@endforeach
    @endif
</div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="{{ asset('js/custom.js') }}"></script>

</body>
</html>