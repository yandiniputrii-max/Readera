<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit Saya - Readera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        :root{
            --text:#171827;
            --muted:#68708a;
            --primary:#7c3aed;
            --pink:#ec4899;
            --green:#16a34a;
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

        .topbar{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            padding:30px;
            border-radius:34px;
            background:rgba(255,255,255,.88);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
            backdrop-filter:blur(18px);
        }

        .topbar h1{
            font-size:36px;
            font-weight:900;
            letter-spacing:-.04em;
            margin-bottom:8px;
        }

        .topbar p{
            color:var(--muted);
            line-height:1.65;
            font-weight:650;
        }

        .catalog-btn{
            min-height:56px;
            padding:0 22px;
            border-radius:18px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            color:white;
            font-weight:900;
            background:linear-gradient(135deg,var(--primary),var(--pink));
            white-space:nowrap;
        }

        .favorites-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(360px,1fr));
            gap:22px;
        }

        .favorite-card{
            display:grid;
            grid-template-columns:150px minmax(0,1fr);
            background:rgba(255,255,255,.90);
            border:1px solid var(--border);
            border-radius:34px;
            overflow:hidden;
            box-shadow:0 18px 45px rgba(124,58,237,.10);
        }

        .cover{
            min-height:240px;
            background:linear-gradient(135deg,#ede9fe,#ddd6fe);
            display:grid;
            place-items:center;
            color:var(--primary);
            font-size:44px;
            overflow:hidden;
        }

        .cover img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }

        .card-body{
            padding:24px;
            display:flex;
            flex-direction:column;
            gap:14px;
        }

        .book-title{
            font-size:24px;
            line-height:1.2;
            font-weight:900;
            color:var(--text);
        }

        .book-author{
            color:var(--muted);
            font-weight:750;
        }

        .info{
            display:grid;
            gap:10px;
        }

        .info-row{
            display:flex;
            justify-content:space-between;
            gap:12px;
            padding:12px;
            border-radius:16px;
            background:#f8fafc;
        }

        .info-label{
            color:#64748b;
            font-size:13px;
            font-weight:900;
        }

        .info-value{
            text-align:right;
            color:var(--text);
            font-size:13px;
            font-weight:900;
        }

        .badge{
            display:inline-flex;
            padding:7px 12px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
        }

        .available{
            background:rgba(22,163,74,.14);
            color:#15803d;
        }

        .empty-stock{
            background:rgba(239,68,68,.14);
            color:#b91c1c;
        }

        .actions{
            margin-top:auto;
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .detail-btn,
        .delete-btn{
            min-height:44px;
            border-radius:15px;
            padding:0 16px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            font-family:inherit;
            font-size:14px;
            font-weight:900;
            cursor:pointer;
        }

        .detail-btn{
            color:white;
            background:linear-gradient(135deg,var(--primary),var(--pink));
            border:0;
        }

        .delete-btn{
            color:#be185d;
            background:rgba(236,72,153,.10);
            border:1px solid rgba(236,72,153,.18);
        }

        .empty{
            padding:70px 28px;
            border-radius:34px;
            background:rgba(255,255,255,.88);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
            text-align:center;
        }

        .empty-icon{
            font-size:54px;
            margin-bottom:14px;
        }

        .empty h2{
            font-size:26px;
            font-weight:900;
            margin-bottom:8px;
        }

        .empty p{
            color:var(--muted);
            font-weight:650;
            margin-bottom:22px;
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

        @media(max-width:720px){
            .app{padding:18px;gap:18px}
            .topbar{flex-direction:column;align-items:flex-start}
            .favorites-grid{grid-template-columns:1fr}
            .favorite-card{grid-template-columns:1fr}
            .cover{height:260px}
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

            <a href="/user/catalog">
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

            <a href="/user/favorites" class="active">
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

        <header class="topbar">
            <div>
                <h1>Favorit Saya</h1>
                <p>Semua buku favoritmu tersimpan di sini agar mudah ditemukan kembali.</p>
            </div>

            <a href="/user/catalog" class="catalog-btn">
                Kembali ke Katalog
            </a>
        </header>

        @if(($favorites ?? collect())->count() > 0)
            <section class="favorites-grid">
                @foreach($favorites as $favorite)
                    @php
                        $book = $favorite->book ?? null;
                        $stock = $book->stock ?? 0;
                    @endphp

                    <article class="favorite-card">
                        <div class="cover">
                            @if(!empty($book?->cover))
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}">
                            @else
                                📖
                            @endif
                        </div>

                        <div class="card-body">
                            <div>
                                <div class="book-title">{{ $book->title ?? 'Judul Tidak Tersedia' }}</div>
                                <div class="book-author">{{ $book->author ?? 'Penulis Tidak Diketahui' }}</div>
                            </div>

                            <div class="info">
                                <div class="info-row">
                                    <span class="info-label">Penerbit</span>
                                    <span class="info-value">{{ $book->publisher ?? '-' }}</span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Stok</span>
                                    <span class="info-value">{{ $stock }}</span>
                                </div>

                                <div class="info-row">
                                    <span class="info-label">Status</span>
                                    <span class="info-value">
                                        @if($stock > 0)
                                            <span class="badge available">Bisa Dipinjam</span>
                                        @else
                                            <span class="badge empty-stock">Habis</span>
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="actions">
                                @if(!empty($book?->id))
                                    <a href="/user/books/{{ $book->id }}" class="detail-btn">Ajukan Peminjaman</a>
                                @endif

                                <form action="{{ route('user.favorite.delete', $favorite->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn">Hapus Favorit</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        @else
            <section class="empty">
                <div class="empty-icon">❤️</div>
                <h2>Belum ada buku favorit</h2>
                <p>Kunjungi katalog dan simpan buku yang ingin kamu baca nanti.</p>
                <a href="/user/catalog" class="catalog-btn">Jelajahi Katalog</a>
            </section>
        @endif

    </main>
</div>
</body>
</html>