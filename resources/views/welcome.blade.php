<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Readera - Perpustakaan Digital Modern</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            color:white;
            overflow-x:hidden;
            background:
                radial-gradient(circle at 15% 12%,rgba(168,85,247,.45),transparent 26%),
                radial-gradient(circle at 88% 18%,rgba(236,72,153,.25),transparent 24%),
                linear-gradient(135deg,#080414,#18082f 55%,#07030f);
        }

        a{text-decoration:none;color:inherit}
        .container{width:min(1180px,90%);margin:auto}

        .glass{
            background:rgba(255,255,255,.075);
            border:1px solid rgba(255,255,255,.12);
            backdrop-filter:blur(22px);
            box-shadow:0 25px 70px rgba(0,0,0,.28);
        }

        nav{
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:28px 0;
        }

      .logo{
    display:flex;
    align-items:center;
    gap:14px;
    font-size:34px;
    font-weight:900;
    background:linear-gradient(135deg,#c084fc,#f472b6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.nav-links{
    display:flex;
    align-items:center;
    gap:28px;
}

.nav-links a{
    color:#f3e8ff;
    font-weight:900;
    font-size:16px;
    text-decoration:none;
    white-space:nowrap;
}

.btn-login,
.btn-register{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:130px;
    height:58px;
    padding:0 28px;
    border-radius:20px;
    font-weight:900;
}

.btn-login{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.14);
    color:#f3e8ff;
}

.btn-register{
    background:linear-gradient(135deg,#a855f7,#ec4899);
    color:white;
    box-shadow:0 18px 45px rgba(236,72,153,.28);
}

      .logo-mark{
    position:relative;
    width:42px;
    height:42px;
    flex-shrink:0;
}
    .logo-mark span{
    position:absolute;
    width:30px;
    height:30px;
    border-radius:6px;
    background:#c084fc;
}

   .logo-mark span:nth-child(1){
    left:0;
    top:0;
}

.logo-mark span:nth-child(2){
    left:8px;
    top:8px;
}

.logo-mark span:nth-child(3){
    left:16px;
    top:16px;
}
        .nav-menu{
            display:flex;
            align-items:center;
            gap:28px;
        }

        .nav-menu a{
            color:#f3e8ff;
            font-weight:900;
        }

        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:16px 30px;
            border-radius:20px;
            font-weight:900;
            transition:.25s;
        }

        .btn-primary{
            background:linear-gradient(135deg,#a855f7,#ec4899);
            box-shadow:0 18px 45px rgba(236,72,153,.28);
        }

        .btn-secondary{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.14);
        }

        .btn:hover{transform:translateY(-3px)}

        .hero{
            padding:78px 0 55px;
        }

        .hero-content{
            max-width:850px;
        }

        .hero-badge{
            display:inline-flex;
            align-items:center;
            gap:10px;
            padding:12px 22px;
            border-radius:999px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            font-size:16px;
            font-weight:900;
            color:#f5d0fe;
            margin-bottom:28px;
        }

        .hero h1{
            max-width:850px;
            font-size:clamp(46px,6vw,82px);
            line-height:1.02;
            letter-spacing:-.06em;
            font-weight:950;
        }

        .hero p{
            margin-top:24px;
            max-width:680px;
            color:#d8d3e8;
            font-size:18px;
            line-height:1.8;
            font-weight:700;
        }

        .hero-actions{
            display:flex;
            gap:18px;
            margin-top:34px;
            flex-wrap:wrap;
        }

        .hero-strip{
            margin-top:42px;
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:18px;
        }

        .strip-card{
            padding:24px;
            border-radius:26px;
        }

        .strip-card h3{
            font-size:32px;
            font-weight:950;
        }

        .strip-card p{
            margin-top:6px;
            color:#cbd5e1;
            font-weight:800;
        }

        .catalog-section{
            padding:55px 0 80px;
        }

        .catalog-wrap{
            border-radius:40px;
            padding:36px;
            position:relative;
            overflow:hidden;
        }

        .catalog-wrap:before{
            content:"";
            position:absolute;
            width:320px;
            height:320px;
            border-radius:50%;
            background:#ec489933;
            right:-120px;
            top:-130px;
            filter:blur(6px);
        }

        .catalog-head{
            position:relative;
            z-index:2;
            display:flex;
            justify-content:space-between;
            gap:24px;
            align-items:end;
            margin-bottom:30px;
        }

        .catalog-label{
            display:inline-flex;
            padding:10px 18px;
            border-radius:999px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.10);
            color:#f5d0fe;
            font-weight:900;
            margin-bottom:16px;
        }

        .catalog-head h2{
            font-size:46px;
            line-height:1.08;
            font-weight:950;
            letter-spacing:-.04em;
        }

        .catalog-head p{
            margin-top:12px;
            max-width:680px;
            color:#d1d5db;
            line-height:1.7;
            font-weight:700;
        }

        .catalog-icon{
            font-size:54px;
        }

        .catalog-grid{
            position:relative;
            z-index:2;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:22px;
        }

        .book-card{
            border-radius:30px;
            padding:18px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.10);
            transition:.25s;
        }

        .book-card:hover{
            transform:translateY(-7px);
            background:rgba(255,255,255,.12);
        }

        .book-cover{
            width:100%;
            aspect-ratio:3/4;
            border-radius:22px;
            overflow:hidden;
            background:linear-gradient(135deg,#8b5cf6,#ec4899);
            display:grid;
            place-items:center;
            font-size:42px;
            box-shadow:0 20px 35px rgba(0,0,0,.24);
        }

        .book-cover img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .book-card h3{
            margin-top:18px;
            font-size:20px;
            line-height:1.25;
            font-weight:950;
        }

        .book-card p{
            margin-top:7px;
            color:#cbd5e1;
            font-weight:800;
        }

        .status{
            margin-top:14px;
            display:inline-flex;
            padding:8px 13px;
            border-radius:999px;
            background:rgba(34,197,94,.15);
            color:#bbf7d0;
            font-size:13px;
            font-weight:950;
        }

        section{
            padding:80px 0;
        }

        .section-title{
            text-align:center;
            font-size:46px;
            font-weight:950;
            letter-spacing:-.04em;
        }

        .section-sub{
            text-align:center;
            color:#cbd5e1;
            max-width:720px;
            margin:16px auto 0;
            line-height:1.8;
            font-weight:700;
        }

        .grid-3{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:22px;
            margin-top:42px;
        }

        .card{
            border-radius:30px;
            padding:30px;
        }

        .card-icon{
            font-size:38px;
            margin-bottom:18px;
        }

        .card h3{
            font-size:23px;
            margin-bottom:12px;
            font-weight:950;
        }

        .card p{
            color:#d1d5db;
            line-height:1.8;
            font-weight:700;
        }

        .steps{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
            margin-top:42px;
        }

        .step{
            padding:26px;
            border-radius:26px;
            text-align:center;
        }

        .step span{
            width:44px;
            height:44px;
            border-radius:16px;
            display:grid;
            place-items:center;
            margin:0 auto 16px;
            background:linear-gradient(135deg,#a855f7,#ec4899);
            font-weight:950;
        }

        .step h3{font-weight:950;margin-bottom:8px}
        .step p{color:#cbd5e1;line-height:1.6;font-weight:700}

        .cta{
            margin:70px 0;
            border-radius:40px;
            padding:58px;
            text-align:center;
        }

        .cta h2{
            font-size:46px;
            font-weight:950;
            margin-bottom:18px;
        }

        .cta p{
            color:#d1d5db;
            line-height:1.8;
            margin-bottom:28px;
            font-weight:700;
        }

        footer{
            padding:34px 0;
            text-align:center;
            color:#9ca3af;
            border-top:1px solid rgba(255,255,255,.08);
        }

        @media(max-width:1000px){
            .catalog-grid{grid-template-columns:repeat(2,1fr)}
            .grid-3,.steps{grid-template-columns:1fr 1fr}
            .hero-strip{grid-template-columns:1fr}
            .nav-menu a:not(.btn){display:none}
        }

        @media(max-width:620px){
            .catalog-grid,.grid-3,.steps{grid-template-columns:1fr}
            .catalog-head{display:block}
            .hero h1{font-size:44px}
            .section-title,.catalog-head h2,.cta h2{font-size:34px}
            .catalog-wrap{padding:24px}
        }
    </style>
</head>

<body>
<div class="page">

    <div class="container">
       <nav>
    
    <div class="logo">📚 Readera</div>

    <div class="nav-links">
        <a href="#">Tentang</a>
        <a href="#">Layanan</a>
        <a href="#">Cara Kerja</a>

        <a href="/login" class="btn-login">Login</a>

        <a href="/register" class="btn-register">
            Register
        </a>
    </div>

</nav>
        <main class="hero">
            <div class="hero-content">
                <div class="hero-badge">✨ Perpustakaan Digital Modern</div>

                <h1>Temukan buku favoritmu dalam satu ruang digital.</h1>

                <p>
                    Readera menghadirkan katalog buku yang rapi, cepat, dan nyaman
                    untuk menemukan bacaan pilihan dengan nuansa digital yang modern.
                </p>

                <div class="hero-actions">
                    <a href="/login" class="btn btn-primary">Mulai Masuk</a>
                    <a href="/register" class="btn btn-secondary">Buat Akun</a>
                </div>
            </div>

            <div class="hero-strip">
                <div class="strip-card glass">
                    <h3>{{ $books->count() }}+</h3>
                    <p>Koleksi Pilihan</p>
                </div>

                <div class="strip-card glass">
                    <h3>24/7</h3>
                    <p>Akses Digital</p>
                </div>

                <div class="strip-card glass">
                    <h3>Easy</h3>
                    <p>Smart Reading</p>
                </div>
            </div>
        </main>
    </div>

    <section class="catalog-section">
        <div class="container">
            <div class="catalog-wrap glass">
                <div class="catalog-head">
                    <div>
                        <span class="catalog-label">Premium Collection</span>
                        <h2>Katalog Buku Readera</h2>
                        <p>
                            Showcase koleksi buku dengan cover asli dari database,
                            tampil lebih premium, rapi, dan siap dipilih pengguna.
                        </p>
                    </div>

                    <div class="catalog-icon">📖</div>
                </div>

                <div class="catalog-grid">
                    @forelse($books as $book)
                        <div class="book-card">
                            <div class="book-cover">
                                @if($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
                                @else
                                    📚
                                @endif
                            </div>

                            <h3>{{ $book->title }}</h3>
                            <p>{{ $book->author }}</p>

                            <span class="status">
                                {{ $book->stock > 0 ? 'Tersedia' : 'Stok Habis' }}
                            </span>
                        </div>
                    @empty
                        <div class="book-card">
                            <div class="book-cover">📚</div>
                            <h3>Belum Ada Buku</h3>
                            <p>Tambahkan koleksi dari admin.</p>
                            <span class="status">Menunggu Data</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section id="tentang">
        <div class="container">
            <h2 class="section-title">Baca Lebih Praktis</h2>
            <p class="section-sub">
                Readera membantu pengalaman membaca terasa lebih sederhana,
                modern, dan tertata dalam satu platform digital.
            </p>
        </div>
    </section>

    <section id="layanan">
        <div class="container">
            <h2 class="section-title">Fitur Unggulan</h2>
            <p class="section-sub">Semua dibuat agar pengalaman mencari dan meminjam buku terasa lebih nyaman.</p>

            <div class="grid-3">
                <div class="card glass">
                    <div class="card-icon">🔎</div>
                    <h3>Cari Buku</h3>
                    <p>Temukan koleksi berdasarkan judul, penulis, penerbit, atau kategori.</p>
                </div>

                <div class="card glass">
                    <div class="card-icon">📚</div>
                    <h3>Pinjam Praktis</h3>
                    <p>Ajukan peminjaman buku dengan alur yang ringkas dan mudah dipahami.</p>
                </div>

                <div class="card glass">
                    <div class="card-icon">💜</div>
                    <h3>Simpan Favorit</h3>
                    <p>Tandai buku pilihan agar mudah ditemukan lagi kapan saja.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="cara">
        <div class="container">
            <h2 class="section-title">Cara Mulai</h2>
            <p class="section-sub">Cukup beberapa langkah untuk mulai menjelajah koleksi Readera.</p>

            <div class="steps">
                <div class="step glass">
                    <span>1</span>
                    <h3>Masuk</h3>
                    <p>Login atau buat akun baru.</p>
                </div>

                <div class="step glass">
                    <span>2</span>
                    <h3>Cari Buku</h3>
                    <p>Pilih buku dari katalog.</p>
                </div>

                <div class="step glass">
                    <span>3</span>
                    <h3>Pinjam</h3>
                    <p>Ajukan peminjaman buku.</p>
                </div>

                <div class="step glass">
                    <span>4</span>
                    <h3>Pantau</h3>
                    <p>Cek status dan riwayat bacaan.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="cta glass">
            <h2>Masuk ke Readera sekarang.</h2>
            <p>Mulai jelajahi koleksi buku digital dengan tampilan yang lebih modern dan nyaman.</p>
            <a href="/register" class="btn btn-primary">Daftar Sekarang</a>
        </div>
    </div>

    <footer>
        © 2026 Readera — Perpustakaan Digital Modern
    </footer>

</div>
</body>
</html>