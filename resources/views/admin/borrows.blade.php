<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            min-height:100vh;
            color:white;
            padding:30px;
            background:
                radial-gradient(circle at top left, rgba(168,85,247,.30), transparent 25%),
                radial-gradient(circle at top right, rgba(236,72,153,.20), transparent 25%),
                linear-gradient(135deg,#090516,#140726 45%,#07030f);
        }

        .container{
            max-width:1600px;
            margin:auto;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:30px;
            padding:40px;
            border-radius:34px;
            margin-bottom:30px;
            background:rgba(255,255,255,.07);
            border:1px solid rgba(255,255,255,.08);
            backdrop-filter:blur(20px);
            box-shadow:0 25px 60px rgba(0,0,0,.25);
        }

        .topbar h1{
            font-size:58px;
            font-weight:900;
            margin-bottom:12px;
        }

        .topbar p{
            color:#d1d5db;
            font-size:22px;
            line-height:1.7;
            max-width:900px;
        }

        .btn{
            border:none;
            text-decoration:none;
            color:white;
            font-weight:800;
            font-size:18px;
            border-radius:22px;
            padding:18px 30px;
            cursor:pointer;
            transition:.3s;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            box-shadow:0 15px 35px rgba(236,72,153,.35);
        }

        .btn:hover{
            transform:translateY(-3px);
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:24px;
            margin-bottom:30px;
        }

        .card{
            padding:28px;
            border-radius:28px;
            background:rgba(255,255,255,.07);
            border:1px solid rgba(255,255,255,.08);
            backdrop-filter:blur(20px);
            box-shadow:0 18px 40px rgba(0,0,0,.20);
        }

        .card h5{
            font-size:15px;
            color:#cbd5e1;
            margin-bottom:14px;
            text-transform:uppercase;
            letter-spacing:1px;
        }

        .card h2{
            font-size:52px;
            font-weight:900;
        }

        .search-box{
            display:flex;
            gap:18px;
            flex-wrap:wrap;
            margin-bottom:30px;
        }

        .search-box input,
        .search-box select{
            flex:1;
            min-width:220px;
            height:62px;
            border:none;
            outline:none;
            border-radius:20px;
            padding:0 20px;
            font-size:17px;
            font-family:inherit;
            color:white;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.08);
        }

        .search-box select option{
    color:#111827;
    background:white;
}

        .search-box input::placeholder{
            color:#d1d5db;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:#5b2d91;
        }

        th{
            padding:22px;
            text-align:left;
            font-size:15px;
            color:#f3e8ff;
        }

        td{
            padding:22px;
            border-bottom:1px solid rgba(255,255,255,.07);
            font-weight:600;
            color:#f9fafb;
        }

        tr:hover{
            background:rgba(255,255,255,.03);
        }

        .badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:10px 18px;
            border-radius:999px;
            font-size:14px;
            font-weight:800;
        }

        .menunggu{
            background:rgba(251,191,36,.15);
            color:#fde68a;
        }

        .dipinjam{
            background:rgba(59,130,246,.15);
            color:#bfdbfe;
        }

        .kembali{
            background:rgba(34,197,94,.15);
            color:#bbf7d0;
        }

        .ditolak{
            background:rgba(239,68,68,.15);
            color:#fecaca;
        }

        .empty{
            padding:60px 20px;
            text-align:center;
            color:#cbd5e1;
            font-size:18px;
        }

        @media(max-width:900px){

            body{
                padding:16px;
            }

            .topbar{
                flex-direction:column;
                align-items:flex-start;
            }

            .topbar h1{
                font-size:42px;
            }

            .topbar p{
                font-size:16px;
            }

            table{
                min-width:1000px;
            }

            .table-wrap{
                overflow:auto;
            }

            .pagination-box{
    margin-top:28px;
    display:flex;
    gap:12px;
}

.pagination-box a{
    color:white;
    text-decoration:none;
    padding:12px 18px;
    border-radius:14px;
    background:linear-gradient(135deg,#7c3aed,#ec4899);
    font-weight:800;
}
        }

    </style>
</head>
<body>

<div class="container">

    <div class="topbar">
        <div>
            <h1>📚 Kelola Peminjaman</h1>

            <p>
                Pantau seluruh aktivitas peminjaman dan pengembalian buku Readera secara real-time.
            </p>
        </div>

        <a href="{{ url('/admin/dashboard') }}" class="btn">
            ← Dashboard
        </a>
    </div>

    <div class="stats">

        <div class="card">
            <h5>Total Transaksi</h5>
            <h2>{{ $totalTransaksi }}</h2>
        </div>

        <div class="card">
            <h5>Menunggu</h5>
            <h2>{{ $menunggu }}</h2>
        </div>

        <div class="card">
            <h5>Dipinjam</h5>
            <h2>{{ $dipinjam }}</h2>
        </div>

        <div class="card">
            <h5>Dikembalikan</h5>
            <h2>{{ $dikembalikan }}</h2>
        </div>

        <div class="card">
            <h5>Ditolak</h5>
            <h2>{{ $ditolak }}</h2>
        </div>

    </div>

    <div class="card" style="margin-bottom:30px;">

        <form method="GET" action="{{ route('admin.borrows') }}" class="search-box">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari user atau buku..."
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>
                    Dipinjam
                </option>

                <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>
                    Dikembalikan
                </option>

                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>
            </select>

            <button type="submit" class="btn">
                Cari
            </button>

        </form>

    </div>

    <div class="card">

        <div class="table-wrap">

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

                @forelse($borrows as $borrow)

                    <tr>

                        <td>
                            {{ $borrow->user->name ?? '-' }}
                        </td>

                        <td>
                            {{ $borrow->book->title ?? '-' }}
                        </td>

                        <td>
    {{ $borrow->borrow_date ? \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d F Y') : '-' }}
</td>

                       <td>
    {{ $borrow->due_date ? \Carbon\Carbon::parse($borrow->due_date)->translatedFormat('d F Y') : '-' }}
</td>

                        <td>

                            @if($borrow->status == 'Menunggu Konfirmasi')
                                <span class="badge menunggu">
                                    Menunggu
                                </span>

                            @elseif($borrow->status == 'Dipinjam')
                                <span class="badge dipinjam">
                                    Dipinjam
                                </span>

                            @elseif($borrow->status == 'Dikembalikan')
                                <span class="badge kembali">
                                    Dikembalikan
                                </span>

                            @else
                                <span class="badge ditolak">
                                    Ditolak
                                </span>
                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data peminjaman.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        
           <div class="pagination-box">
    @if ($borrows->previousPageUrl())
        <a href="{{ $borrows->previousPageUrl() }}">← Previous</a>
    @endif

    @if ($borrows->nextPageUrl())
        <a href="{{ $borrows->nextPageUrl() }}">Next →</a>
    @endif
</div>
      

    </div>

</div>

</body>
</html>