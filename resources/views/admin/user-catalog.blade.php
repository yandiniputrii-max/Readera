<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Readera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        :root{
            --bg:#fbf8ff;
            --panel:#ffffff;
            --text:#171827;
            --muted:#68708a;
            --primary:#7c3aed;
            --pink:#ec4899;
            --green:#16a34a;
            --orange:#f59e0b;
            --red:#ef4444;
            --border:rgba(124,58,237,.12);
            --shadow:0 20px 55px rgba(124,58,237,.12);
        }

        body{
            font-family:'Plus Jakarta Sans',system-ui,sans-serif;
            min-height:100vh;
            color:var(--text);
            overflow-x:hidden;
            background:
                radial-gradient(circle at 10% 8%, rgba(196,181,253,.42), transparent 26%),
                radial-gradient(circle at 92% 12%, rgba(236,72,153,.20), transparent 24%),
                linear-gradient(135deg,#fff 0%,#fbf8ff 42%,#f6efff 100%);
        }

        .app{
            display:grid;
            grid-template-columns:280px minmax(0,1fr);
            gap:28px;
            padding:28px;
            min-height:100vh;
            align-items:start;
        }

        .sidebar{
            position:sticky;
            top:28px;
            height:calc(100vh - 56px);
            max-height:calc(100vh - 56px);
            overflow-y:auto;
            padding:24px;
            border-radius:34px;
            background:rgba(255,255,255,.88);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
            backdrop-filter:blur(20px);
            display:flex;
            flex-direction:column;
            gap:20px;
        }

        .sidebar::-webkit-scrollbar{width:6px}
        .sidebar::-webkit-scrollbar-thumb{background:rgba(124,58,237,.25);border-radius:99px}

        .brand{
            display:flex;
            align-items:center;
            gap:14px;
            text-decoration:none;
        }

        .brand-logo{
            width:52px;
            height:52px;
            border-radius:18px;
            display:grid;
            place-items:center;
            background:linear-gradient(135deg,var(--primary),var(--pink));
            color:white;
            font-weight:900;
            font-size:22px;
            flex-shrink:0;
        }

        .brand-name{
            font-size:31px;
            font-weight:900;
            background:linear-gradient(135deg,var(--primary),var(--pink));
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            letter-spacing:-.04em;
        }

        .mini-profile{
            display:flex;
            align-items:center;
            gap:14px;
            padding:14px;
            border-radius:24px;
            background:linear-gradient(135deg,rgba(124,58,237,.09),rgba(236,72,153,.06));
            border:1px solid rgba(124,58,237,.10);
        }

        .avatar{
            width:58px;
            height:58px;
            border-radius:50%;
            overflow:hidden;
            flex-shrink:0;
            display:grid;
            place-items:center;
            color:white;
            font-size:22px;
            font-weight:900;
            background:linear-gradient(135deg,var(--primary),var(--pink));
        }

        .avatar img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }

        .mini-name{
            font-size:17px;
            font-weight:900;
            line-height:1.2;
            color:var(--text);
            word-break:break-word;
        }

        .mini-role{
            margin-top:3px;
            color:var(--muted);
            font-size:13px;
            font-weight:800;
        }

        .nav{
            display:grid;
            gap:12px;
        }

        .nav a{
            min-height:58px;
            display:flex;
            align-items:center;
            gap:13px;
            padding:0 18px;
            border-radius:20px;
            text-decoration:none;
            color:#4b5563;
            background:#f8fafc;
            font-size:15px;
            font-weight:900;
            border:1px solid rgba(148,163,184,.12);
            transition:.22s ease;
        }

        .nav a:hover,
        .nav a.active{
            color:white;
            background:linear-gradient(135deg,var(--primary),var(--pink));
            box-shadow:0 16px 32px rgba(124,58,237,.18);
            transform:translateY(-1px);
        }

        .nav .icon{
            width:24px;
            display:flex;
            justify-content:center;
            flex-shrink:0;
        }

        .logout{
            margin-top:auto;
            padding-top:10px;
        }

        .logout button{
            width:100%;
            border:0;
            cursor:pointer;
            min-height:56px;
            border-radius:18px;
            background:#111827;
            color:white;
            font-size:15px;
            font-weight:900;
            font-family:inherit;
        }

        .main{
            min-width:0;
            display:flex;
            flex-direction:column;
            gap:24px;
        }

        .hero{
            padding:38px;
            border-radius:34px;
            background:rgba(255,255,255,.88);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
            backdrop-filter:blur(18px);
        }

        .hero h1{
            font-size:clamp(36px,4vw,58px);
            line-height:1.05;
            font-weight:900;
            letter-spacing:-.05em;
            margin-bottom:14px;
        }

        .hero p{
            color:var(--muted);
            max-width:760px;
            line-height:1.8;
            font-size:17px;
            font-weight:650;
        }

        .search-panel{
            padding:22px;
            border-radius:30px;
            background:rgba(255,255,255,.88);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
        }

        .search-form{
            display:grid;
            grid-template-columns:minmax(0,1fr) 170px;
            gap:14px;
        }

        .search-box{
            position:relative;
        }

        .search-box span{
            position:absolute;
            left:18px;
            top:50%;
            transform:translateY(-50%);
        }

        .search-box input,
        .sort-select{
            width:100%;
            height:58px;
            border-radius:20px;
            border:1px solid rgba(124,58,237,.15);
            background:#f8fafc;
            outline:none;
            font-family:inherit;
            font-size:15px;
            color:var(--text);
        }

        .search-box input{
            padding:0 18px 0 52px;
        }

        .sort-select{
            padding:0 16px;
            font-weight:800;
        }

        .category-row{
            display:flex;
            flex-wrap:wrap;
            gap:12px;
            padding:22px;
            border-radius:30px;
            background:rgba(255,255,255,.88);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
        }

       .chip{
    border:0;
    padding:13px 22px;
    border-radius:999px;
    background:#f8fafc;
    color:#64748b;
    font-family:inherit;
    font-weight:900;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
}

        .chip.active{
            color:white;
            background:linear-gradient(135deg,var(--primary),var(--pink));
            box-shadow:0 14px 30px rgba(124,58,237,.18);
        }

       .books-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(230px,1fr));
    gap:20px;
    align-items:start;
    margin-top:28px;
}

        .book-card{
             height:100%;
            background:rgba(255,255,255,.90);
            border:1px solid var(--border);
            border-radius:32px;
            overflow:hidden;
            box-shadow:0 18px 45px rgba(124,58,237,.10);
            transition:.22s ease;
            display:flex;
            flex-direction:column;
        }

        .book-card:hover{
            transform:translateY(-5px);
            box-shadow:0 25px 65px rgba(124,58,237,.16);
        }

        .cover{
    height:230px;
    background:#f8fafc;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    padding:12px;
}

       .cover img{
    width:100%;
    height:100%;
    object-fit:contain;
    display:block;
}
        .book-body{
    padding:20px;
    display:flex;
    flex-direction:column;
    gap:8px;
    flex:1;
}

      .book-title{
    font-size:16px;
    font-weight:800;
    line-height:1.35;
    margin-bottom:4px;
    color:#111827;
}

        .book-author,
.book-publisher{
    color:var(--muted);
    font-size:13px;
            font-weight:700;
            line-height:1.5;
        }

        .meta{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
    margin-top:6px;
}

        .meta-box{
    padding:10px;
            border-radius:18px;
            background:#f8fafc;
        }

        .meta-label{
            color:#64748b;
            font-size:11px;
            font-weight:900;
            text-transform:uppercase;
            letter-spacing:.08em;
            margin-bottom:5px;
        }

        .meta-value{
            font-weight:900;
            color:var(--text);
        }

        .status{
            display:inline-flex;
            align-items:center;
            gap:7px;
            font-weight:900;
        }

        .dot{
            width:10px;
            height:10px;
            border-radius:50%;
            display:inline-block;
        }

        .available{color:var(--green)}
        .limited{color:var(--orange)}
        .unavailable{color:var(--red)}

        .dot.available{background:var(--green)}
        .dot.limited{background:var(--orange)}
        .dot.unavailable{background:var(--red)}

        .actions{
            margin-top:auto;
            display:grid;
            gap:10px;
            padding-top:12px;
        }

       .detail-btn,
.favorite-btn{
    width:100%;
    min-height:44px;
    border-radius:16px;
    border:0;
    font-family:inherit;
    font-weight:800;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    text-align:center;
    cursor:pointer;

   background:linear-gradient(135deg,#9333ea,#7c3aed);
color:white;
}

.detail-btn{
    color:white;
    background:linear-gradient(135deg,var(--primary),var(--pink));
}

.detail-btn:hover{
    color:white;
    text-decoration:none;
}

.favorite-btn{
    width:100%;
    color:var(--primary);
    background:#f8fafc;
    border:1px solid rgba(124,58,237,.14);
}

.favorite-btn.active{
    background:linear-gradient(135deg,#ef4444,#ec4899);
    color:white;
    border:none;
}

        .detail-btn{
            color:white;
            background:linear-gradient(135deg,var(--primary),var(--pink));
        }

        .favorite-btn{
            width:100%;
            color:var(--primary);
            background:#f8fafc;
            border:1px solid rgba(124,58,237,.14);
        }

        .empty-state{
            grid-column:1/-1;
            padding:60px 24px;
            border-radius:32px;
            background:rgba(255,255,255,.88);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
            text-align:center;
            color:var(--muted);
            font-weight:800;
        }

        @media(max-width:1180px){
            .app{grid-template-columns:1fr}
            .sidebar{
                position:relative;
                top:0;
                height:auto;
                max-height:unset;
            }
        }

        @media(max-width:700px){
            .app{padding:18px;gap:18px}
            .search-form{grid-template-columns:1fr}
            .hero{padding:28px}
        }
        .search-bar{
    display:grid;
    grid-template-columns:minmax(0,1fr) 180px;
    gap:14px;
    align-items:center;
}

.search-bar input,
.search-bar select{
    width:100%;
    height:62px;
    border-radius:22px;
     border:1px solid rgba(124,58,237,.12);
   background:#ffffff;
    outline:none;
    font-family:inherit;
    font-size:15px;
    color:var(--text);
    padding:0 18px;
    font-weight:700;
}

.search-bar input{
    width:100%;
    height:62px;
    border-radius:22px;
    border:1px solid rgba(124,58,237,.12);
    background:#ffffff;
    padding:0 24px;
    font-size:16px;
    font-weight:700;
    box-shadow:0 10px 30px rgba(124,58,237,.08);
}

@media(max-width:700px){
    .search-bar{
        grid-template-columns:1fr;
    }

    .catalog-section{
    display:flex;
    flex-direction:column;
    gap:28px;
}

.search-section{
    margin-bottom:0;
}

.category-row{
    margin-top:0;
}

}
    </style>
</head>

<body>
@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->name ?? 'U', 0, 1));
@endphp

<div class="app">

    <aside class="sidebar">
        <a href="/user/dashboard" class="brand">
            <span class="brand-logo">R</span>
            <span class="brand-name">Readera</span>
        </a>

        <div class="mini-profile">
            <div class="avatar">
                @if(!empty($user->avatar))
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar">
                @else
                    {{ $initial }}
                @endif
            </div>

            <div>
                <div class="mini-name">{{ $user->name ?? 'Pembaca' }}</div>
                <div class="mini-role">Pengguna</div>
            </div>
        </div>

        <nav class="nav">
            <a href="/user/dashboard">
                <span class="icon">📚</span>
                <span>Beranda</span>
            </a>

            <a href="/user/catalog" class="active">
                <span class="icon">🔎</span>
                <span>Katalog Buku</span>
            </a>

            <a href="/user/borrows">
                <span class="icon">📖</span>
                <span>Peminjaman Saya</span>
            </a>

            <a href="/user/history">
                <span class="icon">📜</span>
                <span>Riwayat</span>
            </a>

            <a href="/user/favorites">
                <span class="icon">❤️</span>
                <span>Favorit</span>
            </a>

            <a href="/user/profile">
                <span class="icon">👤</span>
                <span>Profile</span>
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>
    </aside>

    <main class="main">

        <section class="hero">
            <h1>📚 Katalog Buku Readera</h1>
            <p>
                Jelajahi koleksi buku Readera, lihat detail buku, simpan favorit,
                dan ajukan peminjaman secara praktis melalui dashboard pengguna.
            </p>
        </section>

        <section class="search-panel">
            <form method="GET" action="{{ url()->current() }}" class="search-bar">

    <input
        type="text"
        name="search"
        placeholder="🔎 Cari judul buku, penulis, penerbit..."
        value="{{ request('search') }}"
    >

    <select name="sort">
        <option value="">Terbaru</option>
        <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>
            Judul A-Z
        </option>
        <option value="stok" {{ request('sort') == 'stok' ? 'selected' : '' }}>
            Stok Terbanyak
        </option>
    </select>

</form>
        </section>

        <section class="category-row">
    <a href="{{ url()->current() }}" class="chip {{ request('category') ? '' : 'active' }}">
        Semua Kategori
    </a>

    @foreach($categories as $category)
        <a
            href="{{ url()->current() }}?category={{ urlencode($category->name) }}&search={{ request('search') }}&sort={{ request('sort') }}"
            class="chip {{ request('category') == $category->name ? 'active' : '' }}"
        >
            {{ $category->name }}
        </a>
    @endforeach
</section>

        <section class="books-grid">
            @forelse($books ?? [] as $book)
                @php
                    $stock = $book->stock ?? 0;
                    $avgRating = $book->reviews->avg('rating') ?? 0;
$reviewCount = $book->reviews->count();

                    if ($stock > 5) {
                        $statusClass = 'available';
                        $statusText = 'Tersedia';
                    } elseif ($stock > 0) {
                        $statusClass = 'limited';
                        $statusText = 'Terbatas';
                    } else {
                        $statusClass = 'unavailable';
                        $statusText = 'Habis';
                    }
                @endphp

                <article class="book-card">
                    <div class="cover">
                        @if(!empty($book->cover))
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}">
                        @else
                            📖
                        @endif
                    </div>

                    <div class="book-body">
                        <div class="book-title">{{ $book->title ?? 'Judul Tidak Tersedia' }}</div>
                        <div class="book-author">Penulis: {{ $book->author ?? '-' }}</div>
                        <div class="book-publisher">Penerbit: {{ $book->publisher ?? '-' }}</div>

<div style="display:flex;align-items:center;gap:6px;margin-top:4px;color:#f59e0b;font-weight:800;font-size:13px;">
   ⭐ {{ $reviewCount > 0 ? number_format($avgRating,1) : 'Belum ada ulasan' }}
    <span style="color:#68708a;font-size:13px;">
        ({{ $reviewCount }} ulasan)
    </span>
</div>

                        <div class="meta">
                            <div class="meta-box">
                                <div class="meta-label">Stok</div>
                                <div class="meta-value">{{ $stock }}</div>
                            </div>

                            <div class="meta-box">
                                <div class="meta-label">Status</div>
                                <div class="status {{ $statusClass }}">
                                    <span class="dot {{ $statusClass }}"></span>
                                    {{ $statusText }}
                                </div>
                            </div>
                        </div>

                        <div class="actions">
                            <a href="/user/books/{{ $book->id }}" class="detail-btn">
                                Lihat Detail
                            </a>

                           @php
    $isFavorited = auth()->user()
        ->favorites
        ->contains($book->id);
@endphp

<form action="{{ route('favorite.toggle', $book->id) }}" method="POST">
    @csrf

    <button type="submit" class="favorite-btn {{ $isFavorited ? 'active' : '' }}">
        
       @if($isFavorited)
    <span style="color:white;">
        ❤️ Sudah Favorit
    </span>
@else
    🤍 Tambah Favorit
@endif

        ({{ $book->favoritedBy->count() }})
    </button>
</form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    📚 Belum ada buku yang tersedia.
                </div>
            @endforelse
        </section>

    </main>
</div>
</body>
</html>