<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Peminjaman - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            color:white;
            background:
                radial-gradient(circle at 20% 10%,rgba(168,85,247,.35),transparent 25%),
                radial-gradient(circle at 85% 20%,rgba(236,72,153,.22),transparent 25%),
                linear-gradient(135deg,#090518,#16092f 50%,#080414);
            padding:32px;
        }
        .wrap{max-width:1400px;margin:auto;display:grid;gap:26px}
        .topbar,.table-card{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            border-radius:30px;
            padding:28px;
            box-shadow:0 24px 60px rgba(0,0,0,.28);
            backdrop-filter:blur(20px);
        }
        .topbar{display:flex;justify-content:space-between;align-items:center;gap:18px}
        h1{font-size:36px;font-weight:900}
        p{color:#cbd5e1;margin-top:8px}
        .back{
            color:white;text-decoration:none;font-weight:900;
            padding:14px 20px;border-radius:16px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
        }
        table{width:100%;border-collapse:collapse}
        th,td{padding:16px;text-align:left;border-bottom:1px solid rgba(255,255,255,.08)}
        th{color:#ddd6fe;background:rgba(124,58,237,.35);font-size:13px;text-transform:uppercase}
        th:first-child{border-radius:18px 0 0 18px}
        th:last-child{border-radius:0 18px 18px 0}
        .badge{padding:8px 13px;border-radius:999px;font-size:12px;font-weight:900;display:inline-flex}
        .wait{background:rgba(251,191,36,.16);color:#fde68a}
        .loan{background:rgba(34,197,94,.16);color:#bbf7d0}
        .reject{background:rgba(239,68,68,.16);color:#fecaca}
        .done{background:rgba(148,163,184,.16);color:#e2e8f0}
        .actions{display:flex;gap:8px;flex-wrap:wrap}
        .btn{
            border:0;cursor:pointer;border-radius:13px;
            padding:10px 13px;color:white;font-weight:900;
            font-family:inherit;text-decoration:none;font-size:13px;
        }
        .approve{background:linear-gradient(135deg,#22c55e,#14b8a6)}
        .reject-btn{background:linear-gradient(135deg,#ef4444,#ec4899)}
        .return{background:linear-gradient(135deg,#7c3aed,#ec4899)}
        .empty{color:#94a3b8;text-align:center;padding:28px}

.filter-card{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    align-items:center;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    border-radius:24px;
    padding:18px;
    backdrop-filter:blur(20px);
}

.filter-select{
    min-width:260px;
    height:50px;
    border:none;
    outline:none;
    border-radius:16px;
    padding:0 16px;
    font-family:inherit;
    font-weight:800;
}

.filter-btn,
.reset-btn{
    height:50px;
    padding:0 18px;
    border-radius:16px;
    border:0;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-family:inherit;
    font-weight:900;
    color:white;
    cursor:pointer;
}

.filter-btn{
    background:linear-gradient(135deg,#7c3aed,#ec4899);
}

.reset-btn{
    background:#111827;
}

    </style>
</head>

<body>
<div class="wrap">

    <header class="topbar">
        <div>
            <h1>Kelola Peminjaman</h1>
            <p>Validasi pengajuan, penolakan, dan pengembalian buku Readera.</p>
        </div>

        <a href="/petugas/dashboard" class="back">← Dashboard</a>
    </header>

<form method="GET" action="/petugas/peminjaman" class="filter-card">
    <select name="status" class="filter-select">
        <option value="">Semua Status</option>
        <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
        <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
        <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
    </select>

    <button type="submit" class="filter-btn">Filter</button>
    <a href="/petugas/peminjaman" class="reset-btn">Reset</a>
</form>

    <section class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Anggota</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($borrows ?? [] as $borrow)
                    <tr>
                        <td>{{ $borrow->book->title ?? '-' }}</td>
                        <td>{{ $borrow->user->name ?? '-' }}</td>
                   <td>
    {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d-m-Y') }}
</td>

<td>
    {{ \Carbon\Carbon::parse($borrow->due_date)->format('d-m-Y') }}
</td>

                        <td>
                            @if($borrow->status === 'Menunggu Konfirmasi')
                                <span class="badge wait">Menunggu</span>
                            @elseif($borrow->status === 'Dipinjam')
                                <span class="badge loan">Dipinjam</span>
                            @elseif($borrow->status === 'Ditolak')
                                <span class="badge reject">Ditolak</span>
                            @else
                                <span class="badge done">{{ $borrow->status }}</span>
                            @endif
                        </td>

                        <td>
    
                            <div class="actions">
                                <a href="{{ route('petugas.peminjaman.detail', $borrow->id) }}"
   class="btn"
   style="background:linear-gradient(135deg,#3b82f6,#6366f1);">
    Detail
</a>
                                @if($borrow->status === 'Menunggu Konfirmasi')
                                    <form action="{{ route('petugas.approve', $borrow->id) }}" method="POST">
                                        @csrf
                                        <button class="btn approve">Setujui</button>
                                    </form>

                                    <form action="{{ route('petugas.reject', $borrow->id) }}" method="POST">
                                        @csrf
                                        <button class="btn reject-btn">Tolak</button>
                                    </form>
                                @endif

                                @if($borrow->status === 'Dipinjam')
                                    <form action="{{ route('petugas.return', $borrow->id) }}" method="POST">
                                        @csrf
                                        <button class="btn return">Kembalikan</button>
                                    </form>
                                @endif

                                @if(in_array($borrow->status, ['Dikembalikan','Ditolak']))
                                    <span style="color:#94a3b8;font-weight:800;">Selesai</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

</div>
</body>
</html>