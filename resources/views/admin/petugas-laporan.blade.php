<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Operasional - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            padding:36px;
            color:white;
            background:
                radial-gradient(circle at 20% 10%,rgba(168,85,247,.35),transparent 25%),
                radial-gradient(circle at 85% 20%,rgba(236,72,153,.22),transparent 25%),
                linear-gradient(135deg,#090518,#16092f 50%,#080414);
        }

        .wrap{
            max-width:1400px;
            margin:auto;
            display:grid;
            gap:26px;
        }

        .topbar,
        .stat-card,
        .table-card{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            border-radius:30px;
            box-shadow:0 24px 60px rgba(0,0,0,.28);
            backdrop-filter:blur(20px);
        }

        .topbar{
            padding:30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:18px;
        }

        h1{
            font-size:38px;
            font-weight:900;
        }

        .topbar p{
            margin-top:8px;
            color:#cbd5e1;
        }

        .actions{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
        }

        .btn{
            border:0;
            text-decoration:none;
            cursor:pointer;
            padding:14px 20px;
            border-radius:16px;
            color:white;
            font-weight:900;
            font-family:inherit;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
        }

        .btn-dark{
    background:linear-gradient(135deg,#7c3aed,#ec4899);
    box-shadow:0 14px 30px rgba(124,58,237,.25);
}

        .stats{
            display:grid;
            grid-template-columns:repeat(5,1fr);
            gap:18px;
        }

        .stat-card{
            padding:24px;
        }

        .stat-label{
            color:#d8b4fe;
            font-size:12px;
            font-weight:900;
            text-transform:uppercase;
            letter-spacing:.08em;
        }

        .stat-value{
            margin-top:16px;
            font-size:38px;
            font-weight:900;
        }

        .table-card{
            padding:24px;
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            padding:15px;
            text-align:left;
            border-bottom:1px solid rgba(255,255,255,.08);
            white-space:nowrap;
        }

        th{
            background:rgba(124,58,237,.35);
            color:#ddd6fe;
            text-transform:uppercase;
            font-size:12px;
            letter-spacing:.08em;
        }

        th:first-child{border-radius:16px 0 0 16px}
        th:last-child{border-radius:0 16px 16px 0}

        .badge{
            display:inline-flex;
            padding:8px 13px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
        }

        .wait{background:rgba(251,191,36,.16);color:#fde68a}
        .loan{background:rgba(34,197,94,.16);color:#bbf7d0}
        .done{background:rgba(56,189,248,.16);color:#bae6fd}
        .reject{background:rgba(239,68,68,.16);color:#fecaca}

        @media print{
            body{
                background:white;
                color:#111827;
                padding:0;
            }

            .topbar,
            .stat-card,
            .table-card{
                box-shadow:none;
                border:1px solid #ddd;
                background:white;
            }

            .actions{
                display:none;
            }

            .topbar p,
            .stat-label{
                color:#374151;
            }

            th{
                background:#f3f4f6;
                color:#111827;
            }

            td{
                color:#111827;
            }
        }

        @media(max-width:1100px){
            .stats{
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:650px){
            body{
                padding:18px;
            }

            .topbar{
                flex-direction:column;
                align-items:flex-start;
            }

            .stats{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>

<div class="wrap">

    <header class="topbar">
        <div>
            <h1>Laporan Operasional</h1>
            <p>Ringkasan transaksi peminjaman dan pengembalian buku Readera.</p>
        </div>

        <div class="actions">
            <button onclick="window.print()" class="btn">🖨 Cetak Laporan</button>
            <a href="/petugas/dashboard" class="btn btn-dark">← Dashboard</a>
        </div>
    </header>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-label">Total</div>
            <div class="stat-value">{{ $total }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Dipinjam</div>
            <div class="stat-value">{{ $dipinjam }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Dikembalikan</div>
            <div class="stat-value">{{ $dikembalikan }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Menunggu</div>
            <div class="stat-value">{{ $menunggu }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Ditolak</div>
            <div class="stat-value">{{ $ditolak }}</div>
        </div>
    </section>

    <section class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Buku</th>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($borrows as $index => $borrow)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $borrow->book->title ?? '-' }}</td>
                        <td>{{ $borrow->user->name ?? '-' }}</td>
                        <td>{{ $borrow->borrow_date ? \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d F Y') : '-' }}</td>
                        <td>{{ $borrow->due_date ? \Carbon\Carbon::parse($borrow->due_date)->translatedFormat('d F Y') : '-' }}</td>
                        <td>{{ $borrow->return_date ? \Carbon\Carbon::parse($borrow->return_date)->translatedFormat('d F Y') : '-' }}</td>

                        <td>
                            @if($borrow->status === 'Menunggu Konfirmasi')
                                <span class="badge wait">Menunggu</span>
                            @elseif($borrow->status === 'Dipinjam')
                                <span class="badge loan">Dipinjam</span>
                            @elseif($borrow->status === 'Dikembalikan')
                                <span class="badge done">Dikembalikan</span>
                            @elseif($borrow->status === 'Ditolak')
                                <span class="badge reject">Ditolak</span>
                            @else
                                <span class="badge">{{ $borrow->status }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#94a3b8;padding:28px;">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

</div>

</body>
</html>