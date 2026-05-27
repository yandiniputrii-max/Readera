<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Readera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        :root{
            --bg:#090518;
            --card:rgba(255,255,255,.08);
            --card-strong:rgba(255,255,255,.11);
            --border:rgba(255,255,255,.12);
            --text:#ffffff;
            --muted:#cbd5e1;
            --purple:#a855f7;
            --pink:#ec4899;
            --shadow:0 24px 60px rgba(0,0,0,.32);
        }

        body{
            font-family:'Plus Jakarta Sans',system-ui,sans-serif;
            min-height:100vh;
            color:var(--text);
            background:
                radial-gradient(circle at 20% 10%,rgba(168,85,247,.35),transparent 25%),
                radial-gradient(circle at 85% 20%,rgba(236,72,153,.22),transparent 25%),
                linear-gradient(135deg,#090518,#16092f 50%,#080414);
        }

        .page{
            display:grid;
            grid-template-columns:300px 1fr;
            gap:32px;
            padding:32px;
            max-width:1500px;
            margin:0 auto;
        }

        .sidebar{
            background:var(--card);
            border:1px solid var(--border);
            border-radius:30px;
            padding:32px 24px;
            min-height:calc(100vh - 64px);
            position:sticky;
            top:32px;
            box-shadow:var(--shadow);
            backdrop-filter:blur(22px);
            display:flex;
            flex-direction:column;
            gap:32px;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:16px;
            text-decoration:none;
            color:white;
        }

        .brand__logo{
            width:52px;
            height:52px;
            border-radius:18px;
            display:grid;
            place-items:center;
            background:linear-gradient(135deg,var(--purple),var(--pink));
            font-weight:900;
            font-size:22px;
        }

        .brand__text{
            font-size:27px;
            line-height:1.25;
            font-weight:900;
            background:linear-gradient(135deg,#c084fc,#f472b6);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .sidebar__nav{
            display:grid;
            gap:14px;
        }

        .sidebar__nav-link{
            color:#f5f3ff !important;
            display:flex;
            align-items:center;
            gap:14px;
            min-height:66px;
            padding:0 20px;
            border-radius:20px;
            color:#f5f3ff;
            text-decoration:none;
            font-size:17px;
            font-weight:800;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.06);
            transition:.25s ease;

        }

        .sidebar__nav-link .icon{
            width:26px;
            display:flex;
            justify-content:center;
            flex-shrink:0;
        }

        .sidebar__nav-link:hover,
.sidebar__nav-link.active{
    color:white !important;
    background:linear-gradient(135deg,#7c3aed,#ec4899);
    transform:translateX(4px);
}
        .sidebar__footer{
            margin-top:auto;
        }

        .logout-btn{
            width:100%;
            border:0;
            border-radius:18px;
            padding:16px;
            background:#111827;
            color:white;
            font-weight:900;
            cursor:pointer;
        }

        .content{
            display:flex;
            flex-direction:column;
            gap:28px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:24px;
            padding:30px;
            border-radius:30px;
            background:var(--card);
            border:1px solid var(--border);
            box-shadow:var(--shadow);
            backdrop-filter:blur(22px);
        }

        .topbar__hello{
            font-size:32px;
            font-weight:900;
        }

        .topbar__note{
            margin-top:8px;
            color:var(--muted);
            line-height:1.6;
        }
        .search-box{
    position:relative;
    width:min(520px,100%);
}

.search-box span{
    position:absolute;
    left:22px;
    top:50%;
    transform:translateY(-50%);
    z-index:2;
    font-size:20px;
}

.search-box input{
    width:100%;
    height:70px;
    border:1px solid rgba(255,255,255,.14);
    border-radius:26px;
    background:rgba(255,255,255,.08);
    color:white;
    padding:0 24px 0 58px;
    outline:none;
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:18px;
    font-weight:700;
}

.search-box input::placeholder{
    color:#d8d3e8;
}

        .topbar__search{
            position:relative;
            width:min(520px,100%);
        }

        .topbar__search-icon{
            position:absolute;
            top:50%;
            left:20px;
            transform:translateY(-50%);
        }

        .topbar__search-input{
            width:100%;
            height:60px;
            padding:0 20px 0 54px;
            border-radius:20px;
            border:1px solid rgba(255,255,255,.12);
            background:rgba(255,255,255,.08);
            color:white;
            outline:none;
            font-size:16px;
            font-family:inherit;
        }

        .topbar__search-input::placeholder{
            color:#cbd5e1;
        }

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:22px;
        }

       .stat-card{
    background:rgba(255,255,255,.08);

    border:1px solid rgba(255,255,255,.10);

    backdrop-filter:blur(20px);

    border-radius:28px;

    padding:28px;

    box-shadow:0 15px 40px rgba(0,0,0,.18);

    color:white;
}

        .stat-card__title{
            color:#ddd6fe;
            font-size:14px;
            text-transform:uppercase;
            letter-spacing:.13em;
            font-weight:900;
            line-height:1.6;
        }

        .stat-card__value{
            margin-top:28px;
            font-size:50px;
            font-weight:900;
        }

        .stat-card__meta{
            margin-top:18px;
            color:var(--muted);
            font-weight:700;
        }

        .panel{
            display:grid;
            gap:18px;
        }

        .panel__header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:16px;
        }

        .panel__title{
            font-size:26px;
            font-weight:900;
        }

        .panel__view{
            color:#f0abfc;
            text-decoration:none;
            font-weight:900;
        }

        .table-card{
            padding:24px;
            border-radius:28px;
            background:var(--card);
            border:1px solid var(--border);
            box-shadow:0 20px 50px rgba(0,0,0,.22);
            overflow-x:auto;
        }

        table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}

th, td{
    padding:16px;
    text-align:left;
    vertical-align:middle;
    word-break:break-word;
}

td:nth-child(3),
td:nth-child(4){
    white-space:normal;
    line-height:1.5;
}

.action-wrap{
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
}

.quick-actions{
    align-items:stretch;
}

.action-card{
    min-height:260px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.action-card__desc{
    min-height:88px;
}

        th{
            text-align:left;
            padding:16px;
            color:#ddd6fe;
            background:rgba(124,58,237,.35);
            font-size:14px;
            text-transform:uppercase;
            letter-spacing:.08em;
        }

        th:first-child{border-radius:18px 0 0 18px}
        th:last-child{border-radius:0 18px 18px 0}

        td{
            padding:16px;
            border-bottom:1px solid rgba(255,255,255,.08);
            color:#f8fafc;
            vertical-align:middle;
        }

        .badge{
            display:inline-flex;
            padding:8px 14px;
            border-radius:999px;
            font-size:13px;
            font-weight:900;
        }

        .badge.loan{background:rgba(34,197,94,.16);color:#bbf7d0}
        .badge.return{background:rgba(56,189,248,.16);color:#bae6fd}
        .badge.reservation{background:rgba(251,191,36,.16);color:#fde68a}
        .badge.due{background:rgba(239,68,68,.16);color:#fecaca}
        .badge.complete{background:rgba(148,163,184,.16);color:#e2e8f0}

        .action-wrap{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .return-btn{
            border:0;
            border-radius:14px;
            padding:10px 14px;
            color:white;
            font-weight:900;
            cursor:pointer;
            background:linear-gradient(135deg,var(--purple),var(--pink));
        }

        .reject-btn{
            background:linear-gradient(135deg,#ef4444,#ec4899);
        }

        .approve-btn{
            background:linear-gradient(135deg,#22c55e,#14b8a6);
        }

        .quick-actions{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:22px;
        }

        .action-card{
            background:var(--card);
            border:1px solid var(--border);
            border-radius:28px;
            padding:26px;
            box-shadow:0 20px 50px rgba(0,0,0,.22);
        }

        .action-card__title{
            font-size:20px;
            font-weight:900;
            margin-bottom:10px;
        }

        .action-card__desc{
            color:var(--muted);
            line-height:1.7;
            margin-bottom:18px;
        }

        .action-card__button{
            border:0;
            border-radius:16px;
            padding:14px 18px;
            background:linear-gradient(135deg,var(--purple),var(--pink));
            color:white;
            font-weight:900;
            cursor:pointer;
        }

        @media(max-width:1200px){
            .page{grid-template-columns:1fr}
            .sidebar{position:relative;top:0;min-height:auto}
            .stats-grid,.quick-actions{grid-template-columns:1fr}
        }

        @media(max-width:760px){
            .topbar{flex-direction:column;align-items:stretch}
        }

        .sidebar__nav-link:visited,
.sidebar__nav-link:focus,
.sidebar__nav-link:active{
    color:#f5f3ff !important;
}

    </style>
</head>

<body>
@php
    $totalPeminjaman = $totalPeminjaman ?? \App\Models\Borrow::count();
    $peminjamanAktif = $peminjamanAktif ?? \App\Models\Borrow::where('status', 'Dipinjam')->count();
    $menungguKonfirmasi = $menungguKonfirmasi ?? \App\Models\Borrow::where('status', 'Menunggu Konfirmasi')->count();

    $stats = $stats ?? [
        'today_loans' => $peminjamanAktif,
        'today_returns' => \App\Models\Borrow::where('status', 'Dikembalikan')->count(),
        'today_reservations' => $menungguKonfirmasi,
    ];
@endphp

<div class="page">
    <aside class="sidebar">
        <a href="/petugas/dashboard" class="brand">
            <span class="brand__logo">P</span>
            <span class="brand__text">Petugas<br>Readera</span>
        </a>

        <nav class="sidebar__nav">
            <a href="/petugas/dashboard" class="sidebar__nav-link active">
                <span class="icon">🏠</span>
                <span>Dashboard</span>
            </a>

          <a href="{{ route('petugas.books') }}" class="sidebar__nav-link">
    <span class="icon">📚</span>
    <span>Kelola Buku</span>
</a>

           <a href="/petugas/peminjaman" class="sidebar__nav-link">
    <span class="icon">🔄</span>
    <span>Peminjaman & Pengembalian</span>
</a>

           <a href="/petugas/laporan" class="sidebar__nav-link">
                <span class="icon">📄</span>
                <span>Laporan Operasional</span>
            </a>
        </nav>

        <div class="sidebar__footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <div class="topbar__hello">Halo, Petugas 👋</div>
                <div class="topbar__note">Pantau aktivitas layanan perpustakaan hari ini dan tangani peminjaman dengan cepat.</div>
            </div>

            <form method="GET" action="{{ url()->current() }}" class="search-box">
    <span>🔍</span>
    <input
        type="text"
        name="search"
        placeholder="Cari transaksi atau anggota..."
        value="{{ request('search') }}"
    >
</form>
        </header>

        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-card__title">Peminjaman Aktif</div>
                <div class="stat-card__value">{{ $peminjamanAktif }}</div>
                <div class="stat-card__meta">Sedang dipinjam</div>
            </article>

            <article class="stat-card">
                <div class="stat-card__title">Menunggu Konfirmasi</div>
                <div class="stat-card__value">{{ $menungguKonfirmasi }}</div>
                <div class="stat-card__meta">Perlu diproses</div>
            </article>

            <article class="stat-card">
                <div class="stat-card__title">Total Transaksi</div>
                <div class="stat-card__value">{{ $totalPeminjaman }}</div>
                <div class="stat-card__meta">Semua peminjaman</div>
            </article>
        </section>

        <section class="panel">
            <div class="panel__header">
                <div class="panel__title">Peminjaman Terbaru</div>
                <a href="#" class="panel__view">Lihat semua</a>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Anggota</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tenggat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($latestBorrows ?? [] as $borrow)
                            @php
                                $borrowStatus = data_get($borrow, 'status', 'Dipinjam');
                                $borrowId = data_get($borrow, 'id');
                            @endphp

                            <tr>
                                <td>{{ data_get($borrow, 'book.title', '-') }}</td>
                                <td>{{ data_get($borrow, 'user.name', '-') }}</td>
                                <td>{{ data_get($borrow, 'borrow_date') ?? '-' }}</td>
                                <td>{{ data_get($borrow, 'due_date') ?? '-' }}</td>

                                <td>
                                    @if($borrowStatus === 'Menunggu Konfirmasi')
                                        <span class="badge reservation">Menunggu</span>
                                    @elseif($borrowStatus === 'Dipinjam')
                                        <span class="badge loan">Dipinjam</span>
                                    @elseif($borrowStatus === 'Ditolak')
                                        <span class="badge due">Ditolak</span>
                                    @else
                                        <span class="badge complete">{{ $borrowStatus }}</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-wrap">
                                        @if($borrowStatus === 'Menunggu Konfirmasi' && $borrowId)
                                            <form action="{{ route('petugas.approve', $borrowId) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="return-btn approve-btn">Setujui</button>
                                            </form>

                                            <form action="{{ route('petugas.reject', $borrowId) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="return-btn reject-btn">Tolak</button>
                                            </form>

                                        @elseif($borrowStatus === 'Dipinjam' && $borrowId)
                                            <form method="POST" action="{{ route('petugas.return', $borrowId) }}">
                                                @csrf
                                                <button type="submit" class="return-btn">Kembalikan</button>
                                            </form>

                                        @else
                                            <span style="color:#94a3b8;">Selesai</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="color:#94a3b8;">Belum ada peminjaman terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel__header">
                <div class="panel__title">Panel Aksi Cepat</div>
                <a href="#" class="panel__view">Kelola</a>
            </div>

            <div class="quick-actions">
                <article class="action-card">
                    <div class="action-card__title">Proses Peminjaman</div>
                    <p class="action-card__desc">Konfirmasi pengajuan peminjaman dari user.</p>
                   <a href="/petugas/peminjaman" class="action-card__button" style="text-decoration:none;text-align:center;">
    Buka Peminjaman
</a>
                </article>

                <article class="action-card">
                    <div class="action-card__title">Terima Pengembalian</div>
                    <p class="action-card__desc">Ubah status buku dari Dipinjam menjadi Dikembalikan.</p>
                    <a href="/petugas/peminjaman" class="action-card__button" style="text-decoration:none;text-align:center;">
    Terima Sekarang
</a>
                </article>

                <article class="action-card">
                    <div class="action-card__title">Laporan Operasional</div>
                    <p class="action-card__desc">Pantau data transaksi peminjaman dan pengembalian.</p>
                   <a href="/petugas/laporan" class="action-card__button" style="text-decoration:none;text-align:center;">
    Lihat Laporan
</a>
                </article>
            </div>
        </section>
    </main>
</div>
</body>
</html>