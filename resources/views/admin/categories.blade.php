<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori - Readera</title>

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

        .wrap{max-width:1400px;margin:auto;display:grid;gap:26px}

        .topbar,.card,.table-box{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            box-shadow:0 24px 60px rgba(0,0,0,.28);
            backdrop-filter:blur(20px);
        }

        .topbar{
            border-radius:32px;
            padding:30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:18px;
        }

        .topbar h1{font-size:38px;font-weight:900}
        .topbar p{margin-top:8px;color:#cbd5e1;line-height:1.7}

        .actions{display:flex;gap:12px;flex-wrap:wrap}

        .btn{
            text-decoration:none;
            border:0;
            cursor:pointer;
            color:white;
            font-weight:900;
            font-family:inherit;
            padding:14px 20px;
            border-radius:16px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
        }

        .btn-dark{background:#111827}
        .btn-red{background:linear-gradient(135deg,#ef4444,#ec4899)}
        .btn-small{padding:10px 14px;font-size:13px}

        .btn-gradient{
    background: linear-gradient(135deg,#7c3aed,#ec4899);
    color:white;
    text-decoration:none;
    padding:14px 24px;
    border-radius:18px;
    font-weight:800;
    display:inline-flex;
    align-items:center;
    gap:8px;
    transition:.25s;
}

.btn-gradient:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 24px rgba(236,72,153,.35);
}

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
            gap:18px;
        }

        .card{
            border-radius:26px;
            padding:24px;
        }

        .card span{
            color:#cbd5e1;
            font-weight:800;
            font-size:14px;
        }

        .card h2{
            margin-top:10px;
            font-size:42px;
            font-weight:900;
        }

        .table-box{
            border-radius:30px;
            padding:24px;
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:800px;
        }

        th{
            text-align:left;
            padding:16px;
            background:rgba(124,58,237,.35);
            color:#e9d5ff;
            font-size:13px;
            text-transform:uppercase;
            letter-spacing:.06em;
        }

        td{
            padding:16px;
            border-bottom:1px solid rgba(255,255,255,.08);
            color:#f8fafc;
        }

        .desc{
            color:#cbd5e1;
            line-height:1.6;
        }

        .badge{
            display:inline-flex;
            padding:8px 14px;
            border-radius:999px;
            background:rgba(34,197,94,.16);
            color:#bbf7d0;
            font-size:12px;
            font-weight:900;
        }

        .row-actions{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .empty{
            text-align:center;
            color:#94a3b8;
            padding:30px;
            font-weight:800;
        }
    </style>
</head>

<body>

<div class="wrap">

    <header class="topbar">
        <div>
            <h1>🗂 Kelola Kategori</h1>
            <p>Atur kategori buku agar koleksi Readera lebih rapi dan mudah ditemukan.</p>
        </div>

        <div class="actions">
            <a href="/admin/dashboard" class="btn-gradient">
    ← Dashboard
</a>
            <a href="{{ route('admin.categories.create') }}" class="btn">+ Tambah Kategori</a>
        </div>
    </header>

    <section class="stats">
        <div class="card">
            <span>Total Kategori</span>
            <h2>{{ $categories->count() }}</h2>
        </div>

        <div class="card">
            <span>Total Buku Terkategori</span>
            <h2>{{ $categories->sum('books_count') }}</h2>
        </div>
    </section>

    <section class="table-box">
        <table>
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td class="desc">{{ $category->description ?? '-' }}</td>
                        <td><span class="badge">{{ $category->books_count }} Buku</span></td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-small">
                                    Edit
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-red btn-small" onclick="return confirm('Yakin hapus kategori ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

</div>

</body>
</html>