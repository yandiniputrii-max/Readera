<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Buku Petugas - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            padding:32px;
            color:white;
            background:
                radial-gradient(circle at 20% 10%,rgba(168,85,247,.35),transparent 25%),
                radial-gradient(circle at 85% 20%,rgba(236,72,153,.22),transparent 25%),
                linear-gradient(135deg,#090518,#16092f 50%,#080414);
        }

        .wrap{
            max-width:1450px;
            margin:auto;
            display:grid;
            gap:26px;
        }

        .topbar,
        .search-card,
        .book-card,
        .stat-card{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            box-shadow:0 24px 60px rgba(0,0,0,.28);
            backdrop-filter:blur(20px);
        }

        .topbar{
            border-radius:32px;
            padding:30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:18px;
        }

        .topbar h1{
            font-size:38px;
            font-weight:900;
            margin-bottom:8px;
        }

        .topbar p{
            color:#cbd5e1;
            line-height:1.6;
        }

        .back-btn{
            text-decoration:none;
            color:white;
            font-weight:900;
            padding:14px 20px;
            border-radius:16px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            box-shadow:0 14px 30px rgba(124,58,237,.25);
            white-space:nowrap;
        }

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:18px;
        }

        .stat-card{
            padding:24px;
            border-radius:26px;
        }

        .stat-card span{
            color:#cbd5e1;
            font-weight:800;
            font-size:14px;
        }

        .stat-card h2{
            margin-top:10px;
            font-size:42px;
            font-weight:900;
        }

        .stat-card.green{
            background:rgba(34,197,94,.14);
        }

        .stat-card.yellow{
            background:rgba(234,179,8,.14);
        }

        .stat-card.red{
            background:rgba(239,68,68,.14);
        }

        .search-card{
            border-radius:26px;
            padding:20px;
            display:flex;
            gap:14px;
            align-items:center;
        }

        .search-card input{
            width:100%;
            height:56px;
            border:1px solid rgba(255,255,255,.12);
            border-radius:18px;
            background:rgba(255,255,255,.08);
            color:white;
            outline:none;
            padding:0 18px;
            font-family:inherit;
            font-size:15px;
            font-weight:800;
        }

        .search-card input::placeholder{
            color:#cbd5e1;
        }

        .sort-select{
            width:230px;
            height:56px;
            border:1px solid rgba(255,255,255,.12);
            border-radius:18px;
            background:rgba(255,255,255,.08);
            color:white;
            outline:none;
            padding:0 16px;
            font-family:inherit;
            font-weight:900;
        }

        .sort-select option{
            color:#111827;
        }

        .search-btn{
            height:56px;
            border:0;
            border-radius:18px;
            padding:0 24px;
            color:white;
            font-family:inherit;
            font-weight:900;
            cursor:pointer;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            white-space:nowrap;
        }

        .books-grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
            gap:24px;
        }

        .book-card{
            border-radius:30px;
            padding:20px;
            overflow:hidden;
            transition:.25s ease;
            display:flex;
            flex-direction:column;
        }

        .book-card:hover{
            transform:translateY(-5px);
        }

        .cover{
            width:100%;
            height:300px;
            border-radius:22px;
            overflow:hidden;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            display:grid;
            place-items:center;
            font-size:54px;
            flex-shrink:0;
        }

        .cover img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }

        .book-title{
            margin-top:18px;
            font-size:21px;
            font-weight:900;
            line-height:1.35;
        }

        .book-author{
            margin-top:6px;
            color:#cbd5e1;
            font-weight:800;
        }

        .info{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:10px;
            margin-top:16px;
        }

        .info-box{
            padding:12px;
            border-radius:16px;
            background:rgba(255,255,255,.08);
            min-height:100px;
            display:flex;
            flex-direction:column;
            justify-content:flex-start;
        }

        .info-label{
            color:#d8b4fe;
            font-size:11px;
            font-weight:900;
            text-transform:uppercase;
            margin-bottom:6px;
        }

        .info-value{
            font-weight:900;
            font-size:15px;
            line-height:1.4;
            word-break:break-word;
        }

        .status{
            display:inline-flex;
            align-items:center;
            gap:6px;
            width:max-content;
            padding:8px 12px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
            margin-top:16px;
        }

        .available{
            background:rgba(34,197,94,.16);
            color:#bbf7d0;
        }

        .warning{
            background:rgba(234,179,8,.16);
            color:#fde68a;
        }

        .empty{
            background:rgba(239,68,68,.16);
            color:#fecaca;
        }

        .empty-state{
            grid-column:1 / -1;
            text-align:center;
            color:#cbd5e1;
            font-weight:900;
            padding:60px;
            border-radius:28px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
        }

        @media(max-width:800px){
            body{
                padding:18px;
            }

            .topbar{
                flex-direction:column;
                align-items:flex-start;
            }

            .search-card{
                flex-direction:column;
            }

            .sort-select,
            .search-btn{
                width:100%;
            }
        }
    </style>
</head>

<body>

<div class="wrap">

    <header class="topbar">
        <div>
            <h1>📚 Kelola Buku Petugas</h1>
            <p>Pantau koleksi buku, stok, dan status ketersediaan. Data buku utama tetap divalidasi oleh admin.</p>
        </div>

        <a href="/petugas/dashboard" class="back-btn">
            ← Dashboard
        </a>
    </header>

    <section class="stats-grid">
        <div class="stat-card">
            <span>Total Buku</span>
            <h2>{{ $totalBuku ?? 0 }}</h2>
        </div>

        <div class="stat-card green">
            <span>Buku Tersedia</span>
            <h2>{{ $bukuTersedia ?? 0 }}</h2>
        </div>

        <div class="stat-card yellow">
            <span>Stok Menipis</span>
            <h2>{{ $stokMenipis ?? 0 }}</h2>
        </div>

        <div class="stat-card red">
            <span>Buku Habis</span>
            <h2>{{ $bukuHabis ?? 0 }}</h2>
        </div>
    </section>

    <form method="GET" action="/petugas/books" class="search-card">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari judul buku, penulis, atau penerbit..."
        >

        <select name="sort" class="sort-select">
            <option value="" {{ request('sort') == '' ? 'selected' : '' }}>Urutkan</option>
            <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>A-Z</option>
            <option value="stok_terbanyak" {{ request('sort') == 'stok_terbanyak' ? 'selected' : '' }}>Stok Terbanyak</option>
            <option value="stok_menipis" {{ request('sort') == 'stok_menipis' ? 'selected' : '' }}>Stok Menipis</option>
            <option value="habis" {{ request('sort') == 'habis' ? 'selected' : '' }}>Buku Habis</option>
        </select>

        <button class="search-btn" type="submit">
            Cari
        </button>
    </form>

    <section class="books-grid">

        @forelse($books as $book)

            @php
                $stock = $book->stock ?? 0;
            @endphp

            <article class="book-card">

                <div class="cover">
                    @if(!empty($book->cover))
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
                    @else
                        📖
                    @endif
                </div>

                <div class="book-title">
                    {{ $book->title }}
                </div>

                <div class="book-author">
                    {{ $book->author }}
                </div>

                <div class="info">
                    <div class="info-box">
                        <div class="info-label">Stok</div>
                        <div class="info-value">
                            {{ $stock }}
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-label">Penerbit</div>
                        <div class="info-value">
                            {{ $book->publisher ?? '-' }}
                        </div>
                    </div>
                </div>

                @if($stock == 0)
                    <div class="status empty">
                        ● Habis
                    </div>

                @elseif($stock <= 3)
                    <div class="status warning">
                        ● Hampir Habis
                    </div>

                @else
                    <div class="status available">
                        ● Tersedia
                    </div>
                @endif

            </article>

        @empty

            <div class="empty-state">
                Buku tidak ditemukan.
            </div>

        @endforelse

    </section>

</div>

</body>
</html>