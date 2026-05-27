<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Readera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        :root{
            --bg:#fbf8ff;
            --panel:#ffffff;
            --soft:#f4efff;
            --text:#171827;
            --muted:#68708a;
            --primary:#7c3aed;
            --primary-soft:#a78bfa;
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

        .sidebar::-webkit-scrollbar{
            width:6px;
        }

        .sidebar::-webkit-scrollbar-thumb{
            background:rgba(124,58,237,.25);
            border-radius:99px;
        }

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
            min-height:96px;
            display:grid;
            grid-template-columns:auto minmax(260px,520px) auto;
            align-items:center;
            gap:22px;
            padding:22px 28px;
            border-radius:34px;
            background:rgba(255,255,255,.86);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
            backdrop-filter:blur(18px);
        }

        .greeting{
            font-size:25px;
            font-weight:900;
            color:var(--text);
            white-space:nowrap;
        }

        .search{
            position:relative;
            width:100%;
        }

        .search span{
            position:absolute;
            left:18px;
            top:50%;
            transform:translateY(-50%);
            color:var(--muted);
        }

        .search input{
            width:100%;
            height:58px;
            border:1px solid rgba(124,58,237,.10);
            outline:none;
            border-radius:20px;
            padding:0 18px 0 52px;
            background:#f8fafc;
            color:var(--text);
            font-size:15px;
            font-family:inherit;
        }

        .search input::placeholder{
            color:#75809a;
        }

        .top-avatar{
            width:56px;
            height:56px;
            border-radius:50%;
            overflow:hidden;
            display:grid;
            place-items:center;
            color:white;
            font-size:20px;
            font-weight:900;
            background:linear-gradient(135deg,var(--primary),var(--pink));
            justify-self:end;
        }

        .top-avatar img{
            width:100%;
            height:100%;
            display:block;
            object-fit:cover;
        }

        .hero{
    position:relative;
    overflow:hidden;
    min-height:390px;
    border-radius:42px;
    padding:68px 64px;
    color:white;
    background:
        radial-gradient(circle at top right, rgba(255,255,255,.30), transparent 26%),
        radial-gradient(circle at bottom left, rgba(255,255,255,.12), transparent 30%),
        linear-gradient(135deg,#6d28d9 0%,#8b5cf6 45%,#d946ef 100%);
    box-shadow:
        0 35px 80px rgba(124,58,237,.28),
        inset 0 1px 0 rgba(255,255,255,.18);
    display:flex;
    align-items:center;
}

.hero::before{
    content:'';
    position:absolute;
    width:420px;
    height:420px;
    border-radius:50%;
    background:rgba(255,255,255,.10);
    top:-160px;
    right:-120px;
}

.hero::after{
    content:'';
    position:absolute;
    width:240px;
    height:240px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    bottom:-100px;
    left:-60px;
}

       .hero-content{
    position:relative;
    z-index:2;
    max-width:760px;
}

      .hero-kicker{
    width:max-content;
    padding:10px 18px;
    border-radius:999px;
    background:rgba(255,255,255,.14);
    backdrop-filter:blur(12px);
    font-size:13px;
    font-weight:900;
    letter-spacing:.18em;
    text-transform:uppercase;
    margin-bottom:24px;
    color:white;
    border:1px solid rgba(255,255,255,.18);
}
.hero h1{
    font-size:clamp(52px,6vw,88px);
    line-height:.98;
    letter-spacing:-.07em;
    font-weight:900;
    margin-bottom:24px;
    text-shadow:0 8px 30px rgba(0,0,0,.12);
}

        .hero p{
    max-width:680px;
    font-size:19px;
    line-height:1.9;
    color:rgba(255,255,255,.92);
    margin-bottom:36px;
}

.hero-actions{
    display:flex;
    flex-wrap:wrap;
    gap:18px;
    align-items:center;
}

       .btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    min-height:60px;
    padding:0 28px;
    border-radius:20px;
    text-decoration:none;
    font-weight:900;
    font-size:16px;
    transition:.25s ease;
}
        .btn-primary{
    background:white;
    color:#7c3aed;
    box-shadow:0 18px 40px rgba(255,255,255,.20);
}

        .btn-soft{
    background:rgba(255,255,255,.12);
    color:white;
    border:1px solid rgba(255,255,255,.18);
    backdrop-filter:blur(14px);
}



        .btn:hover{
            transform:translateY(-2px);
        }

      .stats{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:24px;
    align-items:stretch;
}

       .stat-card{
    min-height:220px;
    padding:30px;
    border-radius:32px;
    background:rgba(255,255,255,.94);
    border:1px solid rgba(124,58,237,.10);
    box-shadow:0 20px 45px rgba(124,58,237,.10);

    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.stat-card:hover{
    transform:translateY(-5px);
}

        .stat-label{
    color:#64748b;
    font-size:14px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    line-height:1.5;

    min-height:48px;

    display:flex;
    align-items:flex-start;
}

        .stat-value{
    margin-top:10px;
    font-size:58px;
    line-height:1;
    font-weight:900;
    color:var(--primary);
}

        .stat-note{
    margin-top:12px;
    color:var(--green);
    font-weight:900;
    font-size:15px;
    line-height:1.5;
}

        .panel{
            padding:28px;
            border-radius:34px;
            background:rgba(255,255,255,.88);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
            overflow:hidden;
        }

        .panel-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:16px;
            margin-bottom:22px;
        }

        .panel-title{
            font-size:26px;
            font-weight:900;
            color:var(--text);
            letter-spacing:-.03em;
        }

        .panel-link{
            color:var(--primary);
            text-decoration:none;
            font-weight:900;
        }

        .loan-list{
            display:grid;
            gap:14px;
        }

        .loan-item{
            display:grid;
            grid-template-columns:1fr auto;
            gap:16px;
            align-items:center;
            padding:18px;
            border-radius:22px;
            background:#f8fafc;
            border:1px solid rgba(124,58,237,.08);
        }

        .loan-title{
            font-weight:900;
            color:var(--text);
            margin-bottom:6px;
        }

        .loan-meta{
            color:var(--muted);
            font-size:14px;
            font-weight:700;
            line-height:1.5;
        }

        .badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:8px 13px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
            white-space:nowrap;
        }

        .badge.wait{background:rgba(245,158,11,.14);color:#b45309}
        .badge.loan{background:rgba(22,163,74,.14);color:#15803d}
        .badge.reject{background:rgba(239,68,68,.14);color:#b91c1c}
        .badge.done{background:rgba(124,58,237,.12);color:var(--primary)}

       .quick-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:24px;
    align-items:stretch;
}

       .quick-card{
    padding:28px;
    border-radius:30px;
    background:#fdfcff;
    border:1px solid rgba(124,58,237,.08);
    transition:.25s ease;
    min-height:260px;
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
}

.quick-card:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 45px rgba(124,58,237,.12);
}

        .quick-icon{
            width:48px;
            height:48px;
            border-radius:16px;
            display:grid;
            place-items:center;
            color:white;
            background:linear-gradient(135deg,var(--primary),var(--pink));
            margin-bottom:16px;
            font-size:22px;
        }

        .quick-card h3{
            color:var(--text);
            font-size:19px;
            font-weight:900;
            margin-bottom:9px;
        }

        .quick-card p{
            color:var(--muted);
            line-height:1.65;
            font-size:14px;
            font-weight:650;
            margin-bottom:18px;
        }

        .quick-card a{
            color:var(--primary);
            text-decoration:none;
            font-weight:900;
        }

        @media(max-width:1180px){
            .app{
                grid-template-columns:1fr;
            }

            .sidebar{
                position:relative;
                top:0;
                height:auto;
                max-height:unset;
            }

            .stats{
                grid-template-columns:repeat(2,minmax(0,1fr));
            }

            .quick-grid{
                grid-template-columns:1fr;
            }
        }

        @media(max-width:760px){
            .app{
                padding:18px;
                gap:18px;
            }

            .topbar{
                grid-template-columns:1fr;
            }

            .greeting{
                white-space:normal;
            }

            .top-avatar{
                justify-self:start;
            }

            .hero{
                padding:34px;
                min-height:auto;
            }

            .stats{
                grid-template-columns:1fr;
            }

            .loan-item{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>
@php
    $user = auth()->user();

    $initial = strtoupper(substr($user->name ?? 'U', 0, 1));

    $activeBorrows = \App\Models\Borrow::with('book')
        ->where('user_id', auth()->id())
        ->whereIn('status', ['Menunggu Konfirmasi', 'Dipinjam'])
        ->latest()
        ->take(4)
        ->get();

    $borrowCount = \App\Models\Borrow::where('user_id', auth()->id())
        ->where('status', 'Dipinjam')
        ->count();

    $returnedCount = \App\Models\Borrow::where('user_id', auth()->id())
        ->where('status', 'Dikembalikan')
        ->count();

    $waitingCount = \App\Models\Borrow::where('user_id', auth()->id())
        ->where('status', 'Menunggu Konfirmasi')
        ->count();

    $favoriteCount = class_exists(\App\Models\Favorite::class)
        ? \App\Models\Favorite::where('user_id', auth()->id())->count()
        : 0;

    $recommendedBooks = \App\Models\Book::latest()->take(3)->get();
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
            <a href="/user/dashboard" class="active">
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
        <header class="topbar">
            <div class="greeting">Halo, {{ $user->name ?? 'Pembaca' }} 👋</div>

            <form action="/user/catalog" method="GET" class="search">
                <span>🔎</span>
                <input type="text" name="search" placeholder="Cari buku, penulis, kategori...">
            </form>

            <div class="top-avatar">
                @if(!empty($user->avatar))
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar">
                @else
                    {{ $initial }}
                @endif
            </div>
        </header>

        <section class="hero">
            <div class="hero-content">
                <div class="hero-kicker">✨ Selamat Datang</div>

                <h1>Temukan Dunia dalam Setiap Halaman</h1>

                <p>
                    Jelajahi koleksi perpustakaan digital Readera, ajukan peminjaman,
                    pantau status buku, dan simpan bacaan favoritmu dalam satu dashboard
                    yang rapi dan nyaman.
                </p>

                <div class="hero-actions">
                    <a href="/user/catalog" class="btn btn-primary">📚 Jelajahi Katalog</a>
                    <a href="/user/borrows" class="btn btn-soft">📖 Peminjaman Saya</a>
                </div>
            </div>
        </section>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-label">Buku Dipinjam</div>
                <div class="stat-value">{{ $borrowCount }}</div>
                <div class="stat-note">Sedang aktif</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Menunggu Konfirmasi</div>
                <div class="stat-value">{{ $waitingCount }}</div>
                <div class="stat-note">Diproses petugas</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Buku Dikembalikan</div>
                <div class="stat-value">{{ $returnedCount }}</div>
                <div class="stat-note">Masuk riwayat</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Favorit</div>
                <div class="stat-value">{{ $favoriteCount }}</div>
                <div class="stat-note">Buku tersimpan</div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div class="panel-title">Status Peminjaman Terbaru</div>
                <a href="/user/borrows" class="panel-link">Lihat Semua</a>
            </div>

            <div class="loan-list">
                @forelse($activeBorrows as $borrow)
                    <div class="loan-item">
                        <div>
                            <div class="loan-title">{{ $borrow->book->title ?? 'Judul tidak tersedia' }}</div>
                            <div class="loan-meta">
                                Pinjam: {{ $borrow->borrow_date ?? '-' }} •
                                Jatuh tempo: {{ $borrow->due_date ?? '-' }}
                            </div>
                        </div>

                        @if($borrow->status === 'Menunggu Konfirmasi')
                            <span class="badge wait">Menunggu</span>
                        @elseif($borrow->status === 'Dipinjam')
                            <span class="badge loan">Dipinjam</span>
                        @elseif($borrow->status === 'Ditolak')
                            <span class="badge reject">Ditolak</span>
                        @else
                            <span class="badge done">{{ $borrow->status }}</span>
                        @endif
                    </div>
                @empty
                    <div class="loan-item">
                        <div>
                            <div class="loan-title">Belum ada peminjaman aktif</div>
                            <div class="loan-meta">Mulai jelajahi katalog dan ajukan peminjaman buku pertamamu.</div>
                        </div>
                        <a href="/user/catalog" class="badge done" style="text-decoration:none;">Cari Buku</a>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div class="panel-title">Akses Cepat</div>
                <a href="/user/catalog" class="panel-link">Buka Katalog</a>
            </div>

            <div class="quick-grid">
                <div class="quick-card">
                    <div class="quick-icon">🔎</div>
                    <h3>Katalog Buku</h3>
                    <p>Cari buku berdasarkan judul, penulis, penerbit, atau kategori.</p>
                    <a href="/user/catalog">Jelajahi katalog →</a>
                </div>

                <div class="quick-card">
                    <div class="quick-icon">📖</div>
                    <h3>Peminjaman Saya</h3>
                    <p>Pantau pengajuan, buku yang sedang dipinjam, dan status terbaru.</p>
                    <a href="/user/borrows">Lihat peminjaman →</a>
                </div>

                <div class="quick-card">
                    <div class="quick-icon">❤️</div>
                    <h3>Buku Favorit</h3>
                    <p>Simpan buku pilihan agar mudah ditemukan dan dipinjam nanti.</p>
                    <a href="/user/favorites">Buka favorit →</a>
                </div>
            </div>
        </section>

    </main>
</div>
</body>
</html>