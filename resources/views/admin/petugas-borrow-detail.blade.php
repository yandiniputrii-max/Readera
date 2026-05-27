<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            padding:40px;
            color:white;
            background:
                radial-gradient(circle at 20% 10%,rgba(168,85,247,.35),transparent 25%),
                radial-gradient(circle at 85% 20%,rgba(236,72,153,.22),transparent 25%),
                linear-gradient(135deg,#090518,#16092f 50%,#080414);
        }

        .wrap{
            max-width:1000px;
            margin:auto;
        }

        .card{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            border-radius:36px;
            padding:42px;
            box-shadow:0 24px 60px rgba(0,0,0,.32);
            backdrop-filter:blur(22px);
        }

        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:18px;
            margin-bottom:34px;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:14px;
            font-size:32px;
            font-weight:900;
        }

        .logo{
            width:58px;
            height:58px;
            border-radius:18px;
            display:grid;
            place-items:center;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
        }

        .badge{
            padding:12px 18px;
            border-radius:999px;
            font-weight:900;
            background:rgba(255,255,255,.12);
            color:#e2e8f0;
        }

        .badge.wait{background:rgba(251,191,36,.16);color:#fde68a}
        .badge.loan{background:rgba(34,197,94,.16);color:#bbf7d0}
        .badge.reject{background:rgba(239,68,68,.16);color:#fecaca}
        .badge.done{background:rgba(56,189,248,.16);color:#bae6fd}

        h1{
            font-size:42px;
            font-weight:900;
            margin-bottom:10px;
        }

        .subtitle{
            color:#cbd5e1;
            line-height:1.7;
            margin-bottom:32px;
        }

        .book{
            display:grid;
            grid-template-columns:160px 1fr;
            gap:24px;
            padding:24px;
            border-radius:28px;
            background:rgba(255,255,255,.07);
            border:1px solid rgba(255,255,255,.10);
            margin-bottom:28px;
        }

        .cover{
            height:230px;
            border-radius:22px;
            display:grid;
            place-items:center;
            font-size:54px;
            overflow:hidden;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
        }

        .cover img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .book-title{
            font-size:30px;
            font-weight:900;
            margin-bottom:10px;
        }

        .muted{
            color:#cbd5e1;
            font-weight:700;
            margin-bottom:8px;
        }

        .grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:16px;
            margin-bottom:30px;
        }

        .box{
            padding:22px;
            border-radius:24px;
            background:rgba(255,255,255,.07);
            border:1px solid rgba(255,255,255,.10);
        }

        .label{
            color:#d8b4fe;
            font-size:12px;
            font-weight:900;
            text-transform:uppercase;
            letter-spacing:.08em;
            margin-bottom:8px;
        }

        .value{
            font-size:19px;
            font-weight:900;
            line-height:1.5;
        }

        .actions{
            display:flex;
            gap:14px;
            flex-wrap:wrap;
        }

        .btn{
            border:0;
            text-decoration:none;
            cursor:pointer;
            padding:16px 24px;
            border-radius:18px;
            color:white;
            font-weight:900;
            font-family:inherit;
            font-size:15px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }

        .primary{background:linear-gradient(135deg,#7c3aed,#ec4899)}
        .dark{background:#111827}
        .green{background:linear-gradient(135deg,#22c55e,#14b8a6)}
        .red{background:linear-gradient(135deg,#ef4444,#ec4899)}

        @media print{
            body{background:white;color:#111827;padding:0}
            .card{box-shadow:none;border:none;background:white}
            .actions{display:none}
            .muted,.subtitle{color:#374151}
            .box,.book{background:white;border:1px solid #ddd}
        }

        @media(max-width:720px){
            body{padding:20px}
            .card{padding:26px}
            .top{flex-direction:column;align-items:flex-start}
            .book{grid-template-columns:1fr}
            .grid{grid-template-columns:1fr}
            .cover{height:260px}
        }
    </style>
</head>

<body>
@php
    $status = $borrow->status ?? '-';

    if ($status === 'Menunggu Konfirmasi') {
        $badgeClass = 'wait';
    } elseif ($status === 'Dipinjam') {
        $badgeClass = 'loan';
    } elseif ($status === 'Ditolak') {
        $badgeClass = 'reject';
    } elseif ($status === 'Dikembalikan') {
        $badgeClass = 'done';
    } else {
        $badgeClass = '';
    }
@endphp

<div class="wrap">
    <div class="card">

        <div class="top">
            <div class="brand">
                <div class="logo">R</div>
                Readera
            </div>

            <div class="badge {{ $badgeClass }}">
                {{ $status }}
            </div>
        </div>

        <h1>Detail Transaksi</h1>
        <p class="subtitle">
            Halaman ini digunakan petugas untuk mengecek detail peminjaman, validasi status,
            dan mencetak bukti transaksi perpustakaan.
        </p>

        <div class="book">
            <div class="cover">
                @if(!empty($borrow->book?->cover))
                    <img src="{{ asset('storage/' . $borrow->book->cover) }}" alt="Cover">
                @else
                    📖
                @endif
            </div>

            <div>
                <div class="book-title">{{ $borrow->book->title ?? 'Judul Tidak Tersedia' }}</div>
                <div class="muted">Penulis: {{ $borrow->book->author ?? '-' }}</div>
                <div class="muted">Penerbit: {{ $borrow->book->publisher ?? '-' }}</div>
                <div class="muted">Stok Sekarang: {{ $borrow->book->stock ?? '-' }}</div>
            </div>
        </div>

        <div class="grid">
            <div class="box">
                <div class="label">Nama Anggota</div>
                <div class="value">{{ $borrow->user->name ?? '-' }}</div>
            </div>

            <div class="box">
                <div class="label">Email Anggota</div>
                <div class="value">{{ $borrow->user->email ?? '-' }}</div>
            </div>

            <div class="box">
                <div class="label">Tanggal Pinjam</div>
                <div class="value">
                    {{ $borrow->borrow_date ? \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d F Y') : '-' }}
                </div>
            </div>

            <div class="box">
                <div class="label">Jatuh Tempo</div>
                <div class="value">
                    {{ $borrow->due_date ? \Carbon\Carbon::parse($borrow->due_date)->translatedFormat('d F Y') : '-' }}
                </div>
            </div>

            <div class="box">
                <div class="label">Tanggal Kembali</div>
                <div class="value">
                    {{ $borrow->return_date ? \Carbon\Carbon::parse($borrow->return_date)->translatedFormat('d F Y') : '-' }}
                </div>
            </div>

            <div class="box">
                <div class="label">Status</div>
                <div class="value">{{ $borrow->status ?? '-' }}</div>
            </div>
        </div>

        <div class="actions">
            @if($borrow->status === 'Menunggu Konfirmasi')
                <form action="{{ route('petugas.approve', $borrow->id) }}" method="POST">
                    @csrf
                    <button class="btn green">Setujui</button>
                </form>

                <form action="{{ route('petugas.reject', $borrow->id) }}" method="POST">
                    @csrf
                    <button class="btn red">Tolak</button>
                </form>
            @endif

            @if($borrow->status === 'Dipinjam')
                <form action="{{ route('petugas.return', $borrow->id) }}" method="POST">
                    @csrf
                    <button class="btn primary">Kembalikan</button>
                </form>
            @endif

            <button onclick="window.print()" class="btn primary">🖨 Cetak Bukti</button>

            <a href="/petugas/peminjaman" class="btn dark">← Kembali</a>
        </div>

    </div>
</div>
</body>
</html>