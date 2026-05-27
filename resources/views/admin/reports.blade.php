<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Admin - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            padding:32px;
            color:white;
            background:
                radial-gradient(circle at 12% 8%,rgba(124,58,237,.55),transparent 30%),
                radial-gradient(circle at 85% 35%,rgba(236,72,153,.25),transparent 28%),
                linear-gradient(135deg,#090518,#17072f 50%,#07030f);
        }

        .container{
            max-width:1500px;
            margin:auto;
            display:grid;
            gap:28px;
        }

        .hero,
        .stat-card,
        .section{
            background:rgba(255,255,255,.075);
            border:1px solid rgba(255,255,255,.11);
            border-radius:34px;
            box-shadow:0 24px 65px rgba(0,0,0,.28);
            backdrop-filter:blur(20px);
        }

        .hero{
            padding:42px;
            display:grid;
            grid-template-columns:1fr auto;
            gap:36px;
            align-items:center;
        }

        .hero-title{
            display:flex;
            align-items:center;
            gap:26px;
        }

        .hero-icon{
            width:86px;
            height:86px;
            display:grid;
            place-items:center;
            border-radius:24px;
            background:rgba(255,255,255,.10);
            font-size:52px;
            flex-shrink:0;
        }

        .hero h1{
            font-size:58px;
            line-height:1.05;
            font-weight:900;
            letter-spacing:-1.5px;
        }

        .hero p{
            margin-top:18px;
            max-width:850px;
            color:#d8d3e8;
            font-size:20px;
            line-height:1.8;
            font-weight:700;
        }

        .hero-actions{
            display:grid;
            grid-template-columns:220px 220px;
            gap:18px;
            align-items:center;
        }

        .action-btn{
            width:220px;
            height:64px;
            border:0;
            outline:0;
            appearance:none;
            -webkit-appearance:none;
            text-decoration:none;
            cursor:pointer;
            border-radius:20px;
            background:linear-gradient(135deg,#8b5cf6,#ec4899);
            color:white;
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:17px;
            font-weight:900;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            line-height:1;
            box-shadow:0 14px 34px rgba(236,72,153,.28);
        }

        .action-btn:hover{
            transform:translateY(-2px);
        }

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:22px;
        }

        .stat-card{
            padding:26px;
        }

        .stat-card span{
            color:#d8b4fe;
            font-size:13px;
            font-weight:900;
            letter-spacing:.08em;
            text-transform:uppercase;
        }

        .stat-card h2{
            margin-top:14px;
            font-size:48px;
            font-weight:900;
        }

        .progress{
            margin-top:18px;
            height:11px;
            border-radius:999px;
            background:rgba(255,255,255,.08);
            overflow:hidden;
        }

        .progress div{
            height:100%;
            border-radius:999px;
            background:linear-gradient(90deg,#8b5cf6,#ec4899);
        }

        .section{
            padding:30px;
            overflow-x:auto;
        }

        .section h2{
            font-size:34px;
            font-weight:900;
            margin-bottom:24px;
        }

        .chart-list{
            display:grid;
            gap:18px;
        }

        .chart-row{
            display:grid;
            grid-template-columns:180px 1fr 60px;
            gap:18px;
            align-items:center;
        }

        .chart-name{
            color:#f5f3ff;
            font-weight:900;
        }

        .chart-count{
            text-align:right;
            color:#f9a8d4;
            font-weight:900;
        }

        .bar{
            height:18px;
            border-radius:999px;
            background:rgba(255,255,255,.08);
            overflow:hidden;
        }

        .bar div{
            height:100%;
            border-radius:999px;
            background:linear-gradient(90deg,#8b5cf6,#ec4899);
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:980px;
        }

        th{
            padding:18px;
            text-align:left;
            background:rgba(124,58,237,.45);
            color:#f3e8ff;
            font-size:13px;
            text-transform:uppercase;
            letter-spacing:.07em;
        }

        td{
            padding:19px 18px;
            border-bottom:1px solid rgba(255,255,255,.08);
            color:#f8fafc;
            font-weight:700;
            vertical-align:middle;
        }

        .badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:9px 16px;
            border-radius:999px;
            font-size:13px;
            font-weight:900;
            white-space:nowrap;
        }

        .dipinjam{background:rgba(59,130,246,.16);color:#bfdbfe}
        .dikembalikan{background:rgba(34,197,94,.16);color:#bbf7d0}
        .ditolak{background:rgba(239,68,68,.16);color:#fecaca}
        .menunggu{background:rgba(251,191,36,.16);color:#fde68a}

        .empty{
            text-align:center;
            color:#94a3b8;
            padding:35px;
            font-weight:900;
        }

        @media(max-width:1100px){
            .hero{
                grid-template-columns:1fr;
            }

            .hero-actions{
                grid-template-columns:1fr 1fr;
            }

            .action-btn{
                width:100%;
            }

            .stats-grid{
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:700px){
            body{padding:18px}

            .hero{
                padding:28px;
            }

            .hero-title{
                align-items:flex-start;
                flex-direction:column;
            }

            .hero h1{
                font-size:40px;
            }

            .hero p{
                font-size:16px;
            }

            .hero-actions{
                grid-template-columns:1fr;
            }

            .stats-grid{
                grid-template-columns:1fr;
            }

            .chart-row{
                grid-template-columns:1fr;
                gap:8px;
            }

            .chart-count{
                text-align:left;
            }
        }

        @media print{
            body{
                background:white;
                color:#111827;
                padding:0;
            }

            .hero-actions{
                display:none;
            }

            .hero,
            .stat-card,
            .section{
                background:white;
                color:#111827;
                box-shadow:none;
                border:1px solid #e5e7eb;
            }

            .hero p,
            td{
                color:#111827;
            }

            th{
                background:#f3f4f6;
                color:#111827;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <section class="hero">

        <div>
            <div class="hero-title">
                <div class="hero-icon">📄</div>

                <h1>Laporan Admin</h1>
            </div>

            <p>
                Rekap lengkap aktivitas perpustakaan Readera mulai dari buku,
                user, petugas, hingga transaksi peminjaman dan pengembalian.
            </p>
        </div>

        <div class="hero-actions">
            <button type="button" onclick="window.print()" class="action-btn">
                🖨 Cetak Laporan
            </button>

            <a href="{{ route('admin.dashboard') }}" class="action-btn">
                ← Dashboard
            </a>
        </div>

    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <span>Total Buku</span>
            <h2>{{ $totalBooks ?? 0 }}</h2>
            <div class="progress"><div style="width:90%"></div></div>
        </div>

        <div class="stat-card">
            <span>Total User</span>
            <h2>{{ $totalUsers ?? 0 }}</h2>
            <div class="progress"><div style="width:70%"></div></div>
        </div>

        <div class="stat-card">
            <span>Total Petugas</span>
            <h2>{{ $totalStaff ?? 0 }}</h2>
            <div class="progress"><div style="width:55%"></div></div>
        </div>

        <div class="stat-card">
            <span>Total Transaksi</span>
            <h2>{{ $totalBorrows ?? 0 }}</h2>
            <div class="progress"><div style="width:88%"></div></div>
        </div>
    </section>

    <section class="section">
        <h2>📊 Statistik Aktivitas</h2>

        @php
            $maxActivity = max($dipinjam ?? 0, $dikembalikan ?? 0, $menunggu ?? 0, $ditolak ?? 0, 1);

            $dipinjamWidth = (($dipinjam ?? 0) / $maxActivity) * 100;
            $dikembalikanWidth = (($dikembalikan ?? 0) / $maxActivity) * 100;
            $menungguWidth = (($menunggu ?? 0) / $maxActivity) * 100;
            $ditolakWidth = (($ditolak ?? 0) / $maxActivity) * 100;
        @endphp

        <div class="chart-list">
            <div class="chart-row">
                <div class="chart-name">Dipinjam</div>
                <div class="bar"><div style="width:{{ $dipinjamWidth }}%"></div></div>
                <div class="chart-count">{{ $dipinjam ?? 0 }}</div>
            </div>

            <div class="chart-row">
                <div class="chart-name">Dikembalikan</div>
                <div class="bar"><div style="width:{{ $dikembalikanWidth }}%"></div></div>
                <div class="chart-count">{{ $dikembalikan ?? 0 }}</div>
            </div>

            <div class="chart-row">
                <div class="chart-name">Menunggu</div>
                <div class="bar"><div style="width:{{ $menungguWidth }}%"></div></div>
                <div class="chart-count">{{ $menunggu ?? 0 }}</div>
            </div>

            <div class="chart-row">
                <div class="chart-name">Ditolak</div>
                <div class="bar"><div style="width:{{ $ditolakWidth }}%"></div></div>
                <div class="chart-count">{{ $ditolak ?? 0 }}</div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2>📚 Transaksi Terbaru</h2>

        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latestBorrows as $borrow)
                    @php
                        $status = strtolower($borrow->status ?? '');
                    @endphp

                    <tr>
                        <td>{{ $borrow->user->name ?? '-' }}</td>
                        <td>{{ $borrow->book->title ?? '-' }}</td>
                        <td>{{ $borrow->borrow_date ? \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d F Y') : '-' }}</td>
                        <td>{{ $borrow->due_date ? \Carbon\Carbon::parse($borrow->due_date)->translatedFormat('d F Y') : '-' }}</td>
                        <td>
                            @if($status === 'dipinjam')
                                <span class="badge dipinjam">Dipinjam</span>
                            @elseif($status === 'dikembalikan')
                                <span class="badge dikembalikan">Dikembalikan</span>
                            @elseif($status === 'ditolak')
                                <span class="badge ditolak">Ditolak</span>
                            @elseif($status === 'menunggu konfirmasi')
                                <span class="badge menunggu">Menunggu</span>
                            @else
                                <span class="badge menunggu">{{ $borrow->status ?? '-' }}</span>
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
    </section>

</div>

</body>
</html>