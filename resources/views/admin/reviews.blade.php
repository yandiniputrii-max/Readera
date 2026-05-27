<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Ulasan - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            padding:32px;
            color:white;
            background:
                radial-gradient(circle at 20% 10%,rgba(168,85,247,.35),transparent 25%),
                radial-gradient(circle at 85% 20%,rgba(236,72,153,.22),transparent 25%),
                linear-gradient(135deg,#090518,#16092f 50%,#080414);
        }

        .wrap{
            max-width:1450px;
            margin:auto;
            display:grid;
            gap:26px;
        }

        .topbar,.stat-card,.table-card{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            border-radius:32px;
            box-shadow:0 24px 60px rgba(0,0,0,.28);
            backdrop-filter:blur(20px);
        }

        .topbar{
            padding:34px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
        }

        h1{
            font-size:46px;
            font-weight:900;
            margin-bottom:10px;
        }

        p{
            color:#cbd5e1;
            line-height:1.7;
            font-weight:700;
        }

        .btn{
            text-decoration:none;
            border:0;
            color:white;
            font-weight:900;
            padding:14px 22px;
            border-radius:17px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            cursor:pointer;
            font-family:inherit;
            white-space:nowrap;
        }

        .btn-red{
            background:linear-gradient(135deg,#ef4444,#ec4899);
            padding:10px 15px;
            font-size:13px;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
            gap:18px;
        }

        .stat-card{
            padding:24px;
        }

        .stat-card span{
            color:#d8b4fe;
            font-weight:900;
            text-transform:uppercase;
            font-size:13px;
            letter-spacing:.06em;
        }

        .stat-card h2{
            margin-top:12px;
            font-size:44px;
            font-weight:900;
        }

        .table-card{
            padding:26px;
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:1000px;
        }

        th{
            text-align:left;
            padding:17px;
            background:rgba(124,58,237,.35);
            color:#e9d5ff;
            font-size:13px;
            text-transform:uppercase;
            letter-spacing:.06em;
        }

        td{
            padding:17px;
            border-bottom:1px solid rgba(255,255,255,.08);
            color:#f8fafc;
            vertical-align:top;
            font-weight:700;
        }

        .stars{
            color:#facc15;
            font-size:18px;
            letter-spacing:1px;
            white-space:nowrap;
        }

        .comment{
            max-width:480px;
            color:#dbeafe;
            line-height:1.6;
            word-break:break-word;
        }

        .date{
            color:#cbd5e1;
            white-space:nowrap;
        }

        .empty{
            text-align:center;
            color:#94a3b8;
            padding:34px;
            font-weight:900;
        }

        .success{
            padding:14px 18px;
            border-radius:18px;
            background:rgba(34,197,94,.16);
            border:1px solid rgba(34,197,94,.25);
            color:#bbf7d0;
            font-weight:900;
        }

        .pagination-box{
            margin-top:24px;
            display:flex;
            gap:12px;
        }

        .pagination-box a{
            color:white;
            text-decoration:none;
            padding:12px 18px;
            border-radius:14px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            font-weight:900;
        }

        @media(max-width:800px){
            body{padding:18px}

            .topbar{
                flex-direction:column;
                align-items:flex-start;
            }

            h1{font-size:36px}
        }
    </style>
</head>

<body>

<div class="wrap">

    <header class="topbar">
        <div>
            <h1>⭐ Kelola Ulasan</h1>
            <p>Pantau review pembaca, rating buku, dan hapus ulasan yang tidak sesuai.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn">
            ← Dashboard
        </a>
    </header>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <span>Total Ulasan</span>
            <h2>{{ $reviews->total() ?? $reviews->count() }}</h2>
        </div>
    </section>

    <section class="table-card">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td>{{ $review->user->name ?? '-' }}</td>
                        <td>{{ $review->book->title ?? '-' }}</td>
                        <td>
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= $review->rating ? '★' : '☆' }}
                                @endfor
                            </div>
                        </td>
                        <td class="comment">
                            {{ $review->comment ?? '-' }}
                        </td>
                        <td class="date">
                            {{ $review->created_at ? $review->created_at->translatedFormat('d F Y') : '-' }}
                        </td>
                        <td>
                            <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-red"
                                    onclick="return confirm('Yakin ingin menghapus ulasan ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada ulasan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-box">
            @if ($reviews->previousPageUrl())
                <a href="{{ $reviews->previousPageUrl() }}">← Previous</a>
            @endif

            @if ($reviews->nextPageUrl())
                <a href="{{ $reviews->nextPageUrl() }}">Next →</a>
            @endif
        </div>
    </section>

</div>

</body>
</html>