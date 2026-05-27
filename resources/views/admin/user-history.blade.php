<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Readera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        :root{
            --text:#171827;--muted:#68708a;--primary:#7c3aed;--pink:#ec4899;
            --green:#16a34a;--border:rgba(124,58,237,.12);
            --shadow:0 20px 55px rgba(124,58,237,.12);
        }
        body{
            font-family:'Plus Jakarta Sans',system-ui,sans-serif;
            min-height:100vh;color:var(--text);overflow-x:hidden;
            background:
                radial-gradient(circle at 10% 8%, rgba(196,181,253,.42), transparent 26%),
                radial-gradient(circle at 92% 12%, rgba(236,72,153,.20), transparent 24%),
                linear-gradient(135deg,#fff 0%,#fbf8ff 42%,#f6efff 100%);
        }
        .app{display:grid;grid-template-columns:280px minmax(0,1fr);gap:28px;padding:28px;min-height:100vh;align-items:start}
        .sidebar{
            position:sticky;top:28px;height:calc(100vh - 56px);max-height:calc(100vh - 56px);
            overflow-y:auto;padding:24px;border-radius:34px;background:rgba(255,255,255,.88);
            border:1px solid var(--border);box-shadow:var(--shadow);backdrop-filter:blur(20px);
            display:flex;flex-direction:column;gap:20px;
        }
        .brand{display:flex;align-items:center;gap:14px;text-decoration:none}
        .brand-logo{width:52px;height:52px;border-radius:18px;display:grid;place-items:center;background:linear-gradient(135deg,var(--primary),var(--pink));color:white;font-weight:900;font-size:22px}
        .brand-name{font-size:31px;font-weight:900;background:linear-gradient(135deg,var(--primary),var(--pink));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .mini-profile{display:flex;align-items:center;gap:14px;padding:14px;border-radius:24px;background:linear-gradient(135deg,rgba(124,58,237,.09),rgba(236,72,153,.06));border:1px solid rgba(124,58,237,.10)}
        .avatar{width:58px;height:58px;border-radius:50%;overflow:hidden;display:grid;place-items:center;color:white;font-size:22px;font-weight:900;background:linear-gradient(135deg,var(--primary),var(--pink))}
        .avatar img{width:100%;height:100%;object-fit:cover}
        .mini-name{font-size:17px;font-weight:900;line-height:1.2}
        .mini-role{margin-top:3px;color:var(--muted);font-size:13px;font-weight:800}
        .nav{display:grid;gap:12px}
        .nav a{min-height:58px;display:flex;align-items:center;gap:13px;padding:0 18px;border-radius:20px;text-decoration:none;color:#4b5563;background:#f8fafc;font-size:15px;font-weight:900;border:1px solid rgba(148,163,184,.12)}
        .nav a.active,.nav a:hover{color:white;background:linear-gradient(135deg,var(--primary),var(--pink))}
        .nav .icon{width:24px;display:flex;justify-content:center}
        .logout{margin-top:auto;padding-top:10px}
        .logout button{width:100%;border:0;cursor:pointer;min-height:56px;border-radius:18px;background:#111827;color:white;font-size:15px;font-weight:900;font-family:inherit}
        .main{display:flex;flex-direction:column;gap:24px;min-width:0}
        .topbar{padding:28px;border-radius:34px;background:rgba(255,255,255,.88);border:1px solid var(--border);box-shadow:var(--shadow)}
        .topbar h1{font-size:34px;font-weight:900;margin-bottom:8px}
        .topbar p{color:var(--muted);line-height:1.7;font-weight:650}
        .history-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(420px,1fr));gap:22px}
        .history-card{background:rgba(255,255,255,.90);border:1px solid var(--border);border-radius:34px;box-shadow:0 18px 45px rgba(124,58,237,.10);overflow:hidden;display:grid;grid-template-columns:160px 1fr}
        .cover{background:linear-gradient(135deg,#ede9fe,#ddd6fe);display:grid;place-items:center;color:var(--primary);font-size:44px;overflow:hidden}
        .cover img{width:100%;height:100%;object-fit:cover}
        .body{padding:24px;display:flex;flex-direction:column;gap:16px}
        .title{font-size:24px;font-weight:900;line-height:1.2}
        .author{color:var(--muted);font-weight:750}
        .meta{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .meta-label{font-size:12px;color:#64748b;font-weight:900;text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px}
        .meta-value{font-weight:900}
        .footer{margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
        .badge{padding:10px 16px;border-radius:999px;background:rgba(22,163,74,.14);color:#15803d;font-size:13px;font-weight:900}
        .btn{min-height:46px;padding:0 18px;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;color:white;font-weight:900;background:linear-gradient(135deg,var(--primary),var(--pink))}
        .empty{padding:60px 24px;border-radius:34px;background:rgba(255,255,255,.88);border:1px solid var(--border);box-shadow:var(--shadow);text-align:center;color:var(--muted);font-weight:800}
        @media(max-width:1180px){.app{grid-template-columns:1fr}.sidebar{position:relative;top:0;height:auto;max-height:unset}}
        @media(max-width:680px){.app{padding:18px}.history-grid{grid-template-columns:1fr}.history-card{grid-template-columns:1fr}.cover{height:220px}.meta{grid-template-columns:1fr}}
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
            <a href="/user/dashboard"><span class="icon">📚</span><span>Beranda</span></a>
            <a href="/user/catalog"><span class="icon">🔎</span><span>Katalog Buku</span></a>
            <a href="/user/borrows"><span class="icon">📖</span><span>Peminjaman Saya</span></a>
            <a href="/user/history" class="active"><span class="icon">📜</span><span>Riwayat</span></a>
            <a href="/user/favorites"><span class="icon">❤️</span><span>Favorit</span></a>
            <a href="/user/profile"><span class="icon">👤</span><span>Profile</span></a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>
    </aside>

    <main class="main">
        <section class="topbar">
            <h1>Riwayat Peminjaman</h1>
            <p>Daftar buku yang sudah dikembalikan. Kamu bisa melihat dan mencetak bukti pengembalian dari halaman ini.</p>
        </section>

        <section class="history-grid">
            @forelse($borrows ?? [] as $borrow)
                @php
                    $book = $borrow->book ?? null;
                @endphp

                <article class="history-card">
                    <div class="cover">
                        @if(!empty($book?->cover))
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}">
                        @else
                            📖
                        @endif
                    </div>

                    <div class="body">
                        <div>
                            <div class="title">{{ $book->title ?? 'Judul Tidak Tersedia' }}</div>
                            <div class="author">{{ $book->author ?? 'Penulis Tidak Diketahui' }}</div>
                        </div>

                       <div class="meta">

    <div>
        <div class="meta-label">
            Tanggal Pinjam
        </div>

        <div class="meta-value">
            {{ $borrow->borrow_date 
                ? \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d F Y')
                : '-' }}
        </div>
    </div>

    <div>
        <div class="meta-label">
            Tanggal Kembali
        </div>

        <div class="meta-value">
    {{ $borrow->return_date 
        ? \Carbon\Carbon::parse($borrow->return_date)->translatedFormat('d F Y')
        : '-' }}
</div>
    </div>

</div>
                        
                        <div class="footer">
                            <span class="badge">Dikembalikan</span>
                            <a href="{{ route('user.return.detail', $borrow->id) }}" class="btn">Bukti Pengembalian</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty">📚 Belum ada riwayat pengembalian buku.</div>
            @endforelse
        </section>
    </main>
</div>
</body>
</html>