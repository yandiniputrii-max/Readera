<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pengembalian - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            padding:40px;
            color:#171827;
            background:
                radial-gradient(circle at 10% 8%, rgba(196,181,253,.42), transparent 26%),
                radial-gradient(circle at 92% 12%, rgba(236,72,153,.20), transparent 24%),
                linear-gradient(135deg,#fff,#fbf8ff,#f6efff);
        }

        .wrap{max-width:900px;margin:auto}

        .card{
            background:rgba(255,255,255,.9);
            border:1px solid rgba(124,58,237,.12);
            border-radius:36px;
            padding:42px;
            box-shadow:0 20px 55px rgba(124,58,237,.12);
        }

        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:34px;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:14px;
            font-size:32px;
            font-weight:900;
            color:#7c3aed;
        }

        .logo{
            width:58px;
            height:58px;
            border-radius:18px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            color:white;
            display:grid;
            place-items:center;
        }

        .status{
            padding:12px 20px;
            border-radius:999px;
            background:rgba(22,163,74,.14);
            color:#15803d;
            font-weight:900;
        }

        h1{
            font-size:42px;
            font-weight:900;
            margin-bottom:10px;
        }

        .desc{
            color:#68708a;
            line-height:1.7;
            margin-bottom:30px;
        }

        .book{
            display:grid;
            grid-template-columns:150px 1fr;
            gap:24px;
            padding:24px;
            border-radius:28px;
            background:#f8fafc;
            margin-bottom:30px;
        }

        .cover{
            height:220px;
            border-radius:20px;
            background:linear-gradient(135deg,#ede9fe,#ddd6fe);
            display:grid;
            place-items:center;
            color:#7c3aed;
            font-size:48px;
            overflow:hidden;
        }

        .cover img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .book-title{
            font-size:30px;
            font-weight:900;
            margin-bottom:8px;
        }

        .muted{
            color:#68708a;
            font-weight:700;
            margin-bottom:8px;
        }

        .grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:18px;
            margin-bottom:30px;
        }

        .box{
            padding:22px;
            border-radius:24px;
            background:rgba(124,58,237,.07);
            border:1px solid rgba(124,58,237,.10);
        }

        .label{
            color:#7c3aed;
            font-size:12px;
            font-weight:900;
            letter-spacing:.08em;
            text-transform:uppercase;
            margin-bottom:8px;
        }

        .value{
            font-size:20px;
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
            font-family:inherit;
            font-weight:900;
            font-size:15px;
        }

        .primary{
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            color:white;
        }

        .dark{
            background:#111827;
            color:white;
        }

        @media print{
            body{background:white;padding:0}
            .actions{display:none}
            .card{box-shadow:none;border:none}
        }

        @media(max-width:700px){
            body{padding:20px}
            .card{padding:26px}
            .top{flex-direction:column;align-items:flex-start}
            .book{grid-template-columns:1fr}
            .grid{grid-template-columns:1fr}
        }
    </style>
</head>

<body>
<div class="wrap">
    <div class="card">

        <div class="top">
            <div class="brand">
                <div class="logo">R</div>
                Readera
            </div>

            <div class="status">
                {{ $borrow->status }}
            </div>
        </div>

        <h1>Bukti Pengembalian</h1>
        <p class="desc">
            Bukti ini menunjukkan bahwa buku sudah dikembalikan dan transaksi peminjaman telah selesai.
        </p>

        <div class="book">
            <div class="cover">
                @if(!empty($borrow->book?->cover))
                    <img src="{{ asset('storage/' . $borrow->book->cover) }}" alt="Cover {{ $borrow->book->title }}">
                @else
                    📖
                @endif
            </div>

            <div>
                <div class="book-title">{{ $borrow->book->title ?? 'Judul Tidak Tersedia' }}</div>
                <div class="muted">Penulis: {{ $borrow->book->author ?? '-' }}</div>
                <div class="muted">Penerbit: {{ $borrow->book->publisher ?? '-' }}</div>
            </div>
        </div>

        <div class="grid">
            <div class="box">
                <div class="label">Nama User</div>
                <div class="value">{{ $borrow->user->name ?? '-' }}</div>
            </div>

            <div class="box">
                <div class="label">Status</div>
                <div class="value">{{ $borrow->status }}</div>
            </div>

            <div class="box">
                <div class="label">Tanggal Pinjam</div>
                <div class="value">
                    {{ $borrow->borrow_date ? \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d F Y') : '-' }}
                </div>
            </div>

            <div class="box">
                <div class="label">Tanggal Dikembalikan</div>
                <div class="value">
                    {{ $borrow->return_date ? \Carbon\Carbon::parse($borrow->return_date)->translatedFormat('d F Y') : '-' }}
                </div>
            </div>
        </div>

        <div class="actions">
            <button onclick="window.print()" class="btn primary">🖨 Cetak Bukti</button>
            <a href="/user/history" class="btn dark">← Kembali</a>
        </div>

    </div>
</div>
</body>
</html>