<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            color:white;
            background:
                radial-gradient(circle at 15% 8%,rgba(139,92,246,.38),transparent 28%),
                radial-gradient(circle at 88% 20%,rgba(236,72,153,.22),transparent 26%),
                linear-gradient(135deg,#090518,#150827 55%,#07030f);
        }

        .page{
            display:grid;
            grid-template-columns:285px 1fr;
            min-height:100vh;
        }

     .sidebar{
            padding:32px 24px;
            background:rgba(255,255,255,.06);
            border-right:1px solid rgba(255,255,255,.1);
            backdrop-filter:blur(22px);
        }

        .brand{
            font-size:34px;
            font-weight:900;
            margin-bottom:42px;
            background:linear-gradient(135deg,#c084fc,#f472b6);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .nav{
            display:grid;
            gap:14px;
        }

        .nav a{
            display:flex;
            align-items:center;
            gap:14px;
            width:100%;
            min-height:72px;
            padding:0 26px;
            border-radius:22px;
            color:#f5f3ff;
            text-decoration:none;
            font-size:18px;
            font-weight:800;
            line-height:1.2;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.05);
            transition:.25s ease;
        }

        .nav a span{
            display:flex;
            align-items:center;
        }

        .nav a .icon{
            width:26px;
            text-align:center;
            flex-shrink:0;
        }

        .nav a:hover,
        .nav a.active{
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            color:white;
            transform:translateX(4px);
        }

        .logout{
            margin-top:20px;
        }

         .logout button{
    width:100%;
    min-height:72px;
    padding:0 26px;
    border:0;
    border-radius:22px;
    background:#081427;
    color:#ffffff;
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:18px;
    font-weight:800;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    cursor:pointer;
    transition:.25s ease;
}

.logout button:hover{
    transform:translateX(4px);
    background:linear-gradient(135deg,#7c3aed,#ec4899);
}
        .content{
            padding:36px;
            display:grid;
            gap:22px;
        }

        .hero,
        .stat-card,
        .quick-card,
        .panel{
            background:rgba(255,255,255,.075);
            border:1px solid rgba(255,255,255,.11);
            box-shadow:0 22px 55px rgba(0,0,0,.24);
            backdrop-filter:blur(20px);
        }

        .hero{
            border-radius:32px;
            padding:30px;
            display:grid;
            grid-template-columns:1fr auto;
            gap:22px;
            align-items:center;
        }

        .hero h1{
            font-size:44px;
            font-weight:900;
            letter-spacing:-.8px;
            margin-bottom:9px;
        }

        .hero p{
            color:#d8d3e8;
            line-height:1.65;
            font-size:16px;
            font-weight:700;
            max-width:820px;
        }

        .hero-badge{
            height:56px;
            padding:0 24px;
            border-radius:999px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#8b5cf6,#ec4899);
            font-weight:900;
            white-space:nowrap;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(5,1fr);
            gap:16px;
        }

        .stat-card{
            border-radius:25px;
            padding:22px;
            min-height:135px;
            position:relative;
            overflow:hidden;
        }

        .stat-card:after{
            content:"";
            position:absolute;
            right:-35px;
            top:-35px;
            width:110px;
            height:110px;
            border-radius:50%;
            background:rgba(255,255,255,.07);
        }

        .stat-card span{
            color:#ddd6fe;
            font-size:12px;
            font-weight:900;
            letter-spacing:.08em;
            text-transform:uppercase;
        }

        .stat-card h2{
            margin-top:14px;
            font-size:43px;
            font-weight:900;
        }

        .quick{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:16px;
        }

        .quick-card{
            min-height:155px;
            border-radius:26px;
            padding:22px;
            text-decoration:none;
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            transition:.25s;
        }

        .quick-card:hover{
            transform:translateY(-5px);
            background:rgba(255,255,255,.12);
            box-shadow:0 18px 42px rgba(236,72,153,.22);
        }

        .quick-card h3{
            font-size:23px;
            font-weight:900;
            line-height:1.25;
        }

        .quick-card p{
            margin-top:10px;
            color:#cbd5e1;
            line-height:1.55;
            font-weight:700;
            font-size:14px;
        }

        .quick-card strong{
            margin-top:16px;
            color:#f9a8d4;
            font-size:14px;
        }

        .dashboard-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
        }

        .panel{
            border-radius:28px;
            padding:24px;
            min-height:320px;
        }

        .panel h2{
            font-size:29px;
            font-weight:900;
            margin-bottom:18px;
        }

        .list{
            display:grid;
            gap:12px;
        }

        .list-item{
            padding:16px;
            border-radius:18px;
            background:rgba(255,255,255,.06);
            border:1px solid rgba(255,255,255,.075);
        }

        .list-item strong{
            display:block;
            font-size:17px;
            margin-bottom:5px;
        }

        .list-item span{
            color:#cbd5e1;
            font-weight:700;
            font-size:14px;
        }

        .table-panel{
            grid-column:1 / -1;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:850px;
        }

        th{
            text-align:left;
            padding:15px;
            background:rgba(124,58,237,.38);
            color:#e9d5ff;
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:.06em;
        }

        td{
            padding:15px;
            border-bottom:1px solid rgba(255,255,255,.075);
            color:#f8fafc;
            font-weight:700;
        }

        .table-wrap{
            overflow:auto;
        }

        .badge{
            display:inline-flex;
            padding:8px 13px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
        }

        .wait{background:rgba(251,191,36,.16);color:#fde68a}
        .loan{background:rgba(59,130,246,.16);color:#bfdbfe}
        .done{background:rgba(34,197,94,.16);color:#bbf7d0}
        .reject{background:rgba(239,68,68,.16);color:#fecaca}

        .empty{
            color:#94a3b8;
            font-weight:900;
            text-align:center;
            padding:26px;
        }

        @media(max-width:1250px){
            .page{grid-template-columns:1fr}
            .sidebar{position:relative;height:auto}
            .stats{grid-template-columns:repeat(2,1fr)}
            .quick{grid-template-columns:repeat(2,1fr)}
            .dashboard-grid{grid-template-columns:1fr}
        }

        @media(max-width:700px){
            .content{padding:18px}
            .hero{grid-template-columns:1fr}
            .hero h1{font-size:34px}
            .stats,.quick{grid-template-columns:1fr}
        }

    </style>
</head>

<body>

<div class="page">

   <aside class="sidebar">
    <div class="brand">📚 Readera</div>

    <nav class="nav">
        <a href="/admin/dashboard" class="active">
            <span class="icon">🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="/books">
            <span class="icon">📚</span>
            <span>Kelola Data Buku</span>
        </a>

        <a href="{{ route('admin.categories') }}">
            <span class="icon">🗂</span>
            <span>Kelola Kategori</span>
        </a>

        <a href="{{ route('admin.users') }}">
            <span class="icon">👤</span>
            <span>Kelola User</span>
        </a>

        <a href="{{ route('admin.staff') }}">
            <span class="icon">🧑‍💼</span>
            <span>Kelola Petugas</span>
        </a>

        <a href="{{ route('admin.borrows') }}">
            <span class="icon">🔄</span>
            <span>Peminjaman & Pengembalian</span>
        </a>

        <a href="{{ route('admin.reviews') }}">
            <span class="icon">⭐</span>
            <span>Kelola Ulasan</span>
        </a>

        <a href="{{ route('admin.reports') }}">
            <span class="icon">📄</span>
            <span>Generate Laporan</span>
        </a>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button type="submit">🚪 Logout</button>
    </form>
</aside>

    <main class="content">

        <section class="hero">
            <div>
                <h1>Halo, Admin 👋</h1>
                <p>
                    Pantau statistik perpustakaan, kelola buku, user, petugas,
                    transaksi, ulasan, dan laporan Readera dalam satu dashboard yang rapi.
                </p>
            </div>

            <div class="hero-badge">ADMIN PANEL</div>
        </section>

        <section class="stats">
            <div class="stat-card">
                <span>Total Buku</span>
                <h2>{{ $totalBooks ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <span>Total User</span>
                <h2>{{ $totalUsers ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <span>Total Petugas</span>
                <h2>{{ $totalPetugas ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <span>Peminjaman</span>
                <h2>{{ $totalPeminjaman ?? 0 }}</h2>
            </div>

            <div class="stat-card">
                <span>Ulasan</span>
                <h2>{{ $totalReviews ?? 0 }}</h2>
            </div>
        </section>

        <section class="quick">
            <a href="/books" class="quick-card">
                <div>
                    <h3>📚 Kelola Buku</h3>
                    <p>Tambah, edit, hapus, dan pantau seluruh koleksi buku.</p>
                </div>
                <strong>Buka halaman →</strong>
            </a>

            <a href="{{ route('admin.users') }}" class="quick-card">
                <div>
                    <h3>👤 Kelola User</h3>
                    <p>Pantau anggota perpustakaan dan data akun pengguna.</p>
                </div>
                <strong>Buka halaman →</strong>
            </a>

            <a href="{{ route('admin.staff') }}" class="quick-card">
                <div>
                    <h3>🧑‍💼 Kelola Petugas</h3>
                    <p>Atur akun petugas untuk operasional perpustakaan.</p>
                </div>
                <strong>Buka halaman →</strong>
            </a>

            <a href="{{ route('admin.reports') }}" class="quick-card">
                <div>
                    <h3>📄 Generate Laporan</h3>
                    <p>Cetak laporan buku, user, transaksi, dan statistik.</p>
                </div>
                <strong>Buka halaman →</strong>
            </a>
        </section>

        <section class="dashboard-grid">
            <div class="panel">
                <h2>🔥 Buku Populer</h2>

                <div class="list">
                    @forelse($popularBooks ?? [] as $book)
                        <div class="list-item">
                            <strong>{{ $book->title }}</strong>
                            <span>Dipinjam {{ $book->borrows_count ?? 0 }} kali</span>
                        </div>
                    @empty
                        <div class="empty">Belum ada data buku populer.</div>
                    @endforelse
                </div>
            </div>

            <div class="panel">
                <h2>⚡ User Paling Aktif</h2>

                <div class="list">
                    @forelse($activeUsers ?? [] as $user)
                        <div class="list-item">
                            <strong>{{ $user->name }}</strong>
                            <span>Total peminjaman: {{ $user->borrows_count ?? 0 }}</span>
                        </div>
                    @empty
                        <div class="empty">Belum ada user aktif.</div>
                    @endforelse
                </div>
            </div>

            <div class="panel table-panel">
                <h2>🔄 Peminjaman Terbaru</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>User</th>
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($latestBorrows ?? [] as $borrow)
                                @php
                                    $status = strtolower($borrow->status ?? '');
                                @endphp

                                <tr>
                                    <td>{{ $borrow->book->title ?? '-' }}</td>
                                    <td>{{ $borrow->user->name ?? '-' }}</td>
                                    <td>{{ $borrow->borrow_date ? \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d F Y') : '-' }}</td>
                                    <td>{{ $borrow->due_date ? \Carbon\Carbon::parse($borrow->due_date)->translatedFormat('d F Y') : '-' }}</td>
                                    <td>
                                        @if($status === 'menunggu konfirmasi')
                                            <span class="badge wait">Menunggu</span>
                                        @elseif($status === 'dipinjam')
                                            <span class="badge loan">Dipinjam</span>
                                        @elseif($status === 'dikembalikan')
                                            <span class="badge done">Dikembalikan</span>
                                        @elseif($status === 'ditolak')
                                            <span class="badge reject">Ditolak</span>
                                        @else
                                            <span class="badge done">{{ $borrow->status ?? '-' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

</div>

</body>
</html>