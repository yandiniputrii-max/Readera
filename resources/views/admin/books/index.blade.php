<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Readera</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            font-family:'Plus Jakarta Sans',system-ui,sans-serif;
            min-height:100vh;
            color:#fff;
            overflow-x:hidden;
            background:
                radial-gradient(circle at 20% 10%,rgba(168,85,247,.35),transparent 25%),
                radial-gradient(circle at 85% 20%,rgba(236,72,153,.22),transparent 25%),
                linear-gradient(135deg,#090518,#16092f 50%,#080414);
        }

        .page{
            display:grid;
            grid-template-columns:280px minmax(0,1fr);
            min-height:100vh;
            max-width:100vw;
            overflow-x:hidden;
        }

        .sidebar{
            width:280px;
            min-width:280px;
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

        .nav{display:grid;gap:14px}

        .nav a{
            display:flex;
            align-items:center;
            gap:14px;
            min-height:72px;
            padding:0 26px;
            border-radius:22px;
            color:#f5f3ff;
            text-decoration:none;
            font-size:18px;
            font-weight:800;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.05);
        }

        .nav a.active,
        .nav a:hover{
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            color:white;
        }

        .nav .icon{
            width:26px;
            text-align:center;
            flex-shrink:0;
        }

        .logout{margin-top:40px}

        .logout button{
            width:100%;
            min-height:72px;
            border:0;
            border-radius:22px;
            background:#081427;
            color:#fff;
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:18px;
            font-weight:800;
            cursor:pointer;
        }

        .content{
            min-width:0;
            max-width:100%;
            padding:28px;
            overflow-x:hidden;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:28px;
            padding:30px;
            border-radius:32px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            box-shadow:0 25px 70px rgba(0,0,0,.28);
        }

        .topbar h1{
            font-size:44px;
            font-weight:950;
        }

        .topbar p{
            color:#cbd5e1;
            margin-top:8px;
        }

        .add-btn{
            padding:16px 24px;
            border-radius:20px;
            background:linear-gradient(135deg,#a855f7,#ec4899);
            color:#fff;
            text-decoration:none;
            font-weight:900;
            white-space:nowrap;
        }

        .search-section{
            margin-bottom:24px;
            padding:22px;
            border-radius:28px;
            background:rgba(255,255,255,.07);
            border:1px solid rgba(255,255,255,.1);
        }

        .search-box{
            display:grid;
            grid-template-columns:1fr 220px 110px;
            gap:14px;
            align-items:center;
        }

        .search-box input,
        .search-box select{
            width:100%;
            height:58px;
            background:#211537;
            border:1px solid rgba(255,255,255,.1);
            color:white;
            padding:0 20px;
            border-radius:18px;
            outline:none;
            font-size:16px;
        }

        .search-box button{
            height:58px;
            border:0;
            border-radius:18px;
            background:linear-gradient(135deg,#9333ea,#ec4899);
            color:white;
            font-weight:900;
            cursor:pointer;
        }

        .table-card{
            padding:28px;
            border-radius:30px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            box-shadow:0 20px 50px rgba(0,0,0,.22);
            overflow-x:auto;
        }

        table{
            width:100%;
            min-width:1200px;
            border-collapse:collapse;
            table-layout:fixed;
        }

        th, td{
            padding:18px 16px;
            border-bottom:1px solid rgba(255,255,255,.08);
            vertical-align:middle;
            text-align:left;
            font-size:16px;
            font-weight:600;
        }

        th{
            color:#ddd6fe;
            background:rgba(124,58,237,.42);
            font-weight:900;
        }

        th:first-child{border-radius:18px 0 0 18px}
        th:last-child{border-radius:0 18px 18px 0}

        .cover-col{width:110px}
        .title-col{width:180px}
        .author-col{width:160px}
        .publisher-col{width:210px}
        .category-col{width:190px}
        .stock-col{width:90px;text-align:center}
        .status-col{width:150px;text-align:center}
        .action-col{width:130px;text-align:center}

        .cover-img{
            width:72px;
            height:100px;
            object-fit:cover;
            border-radius:16px;
            box-shadow:0 14px 30px rgba(0,0,0,.28);
            background:rgba(255,255,255,.08);
        }

        .category-badge,
        .status{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            border-radius:999px;
            font-size:14px;
            font-weight:900;
            white-space:nowrap;
        }

        .category-badge{
            min-width:135px;
            padding:9px 16px;
            background:rgba(168,85,247,.18);
            color:#e9d5ff;
        }

        .status{
            min-width:115px;
            padding:9px 14px;
            background:rgba(34,197,94,.16);
            color:#bbf7d0;
        }

        .stock-cell{
            text-align:center;
            font-weight:600;
        }

        .status-cell,
        .action-cell{
            text-align:center;
        }

        .action-buttons{
            display:flex;
            flex-direction:column;
            align-items:center;
            gap:10px;
        }

        .edit-btn,
        .delete-btn{
            width:90px;
            border:0;
            padding:11px 0;
            border-radius:14px;
            font-weight:900;
            cursor:pointer;
            text-decoration:none;
            color:white;
            font-size:14px;
            text-align:center;
        }

        .edit-btn{
            background:linear-gradient(135deg,#7c3aed,#a855f7);
        }

        .delete-btn{
            background:linear-gradient(135deg,#ef4444,#ec4899);
        }

        .empty{
            color:#94a3b8;
            padding:24px;
            text-align:center;
        }

        @media(max-width:1100px){
            .page{grid-template-columns:1fr}
            .sidebar{width:100%;min-width:0}
            .topbar{flex-direction:column;align-items:flex-start}
            .search-box{grid-template-columns:1fr}
        }
    </style>
</head>

<body>
<div class="page">
    <aside class="sidebar">
        <div class="brand">📚 Readera</div>

        <nav class="nav">
            <a href="/admin/dashboard"><span class="icon">🏠</span><span>Dashboard</span></a>
            <a href="/books" class="active"><span class="icon">📚</span><span>Kelola Data Buku</span></a>
            <a href="{{ route('admin.categories') }}"><span class="icon">🗂</span><span>Kelola Kategori</span></a>
            <a href="{{ route('admin.users') }}"><span class="icon">👤</span><span>Kelola User</span></a>
            <a href="{{ route('admin.staff') }}"><span class="icon">🧑‍💼</span><span>Kelola Petugas</span></a>
            <a href="{{ route('admin.borrows') }}"><span class="icon">🔄</span><span>Peminjaman & Pengembalian</span></a>
            <a href="{{ route('admin.reviews') }}"><span class="icon">⭐</span><span>Kelola Ulasan</span></a>
            <a href="{{ route('admin.reports') }}"><span class="icon">📄</span><span>Generate Laporan</span></a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <h1>Kelola Data Buku</h1>
                <p>Tambah, edit, hapus, dan pantau seluruh koleksi buku Readera.</p>
            </div>

            <a href="{{ route('books.create') }}" class="add-btn">+ Tambah Buku</a>
        </header>

        <section class="search-section">
            <form method="GET" action="{{ url()->current() }}" class="search-box">
                <input
                    type="text"
                    name="search"
                    placeholder="🔎 Cari judul atau penulis..."
                    value="{{ request('search') }}"
                >

                <select name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">Cari</button>
            </form>
        </section>

        <section class="table-card">
            <table>
                <thead>
                    <tr>
                        <th class="cover-col">Cover</th>
                        <th class="title-col">Judul</th>
                        <th class="author-col">Penulis</th>
                        <th class="publisher-col">Penerbit</th>
                        <th class="category-col">Kategori</th>
                        <th class="stock-col">Stok</th>
                        <th class="status-col">Status</th>
                        <th class="action-col">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>
                                @if($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" class="cover-img" alt="Cover {{ $book->title }}">
                                @else
                                    <div class="cover-img" style="display:grid;place-items:center;font-size:26px;">📚</div>
                                @endif
                            </td>

                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->publisher }}</td>

                            <td>
                                <span class="category-badge">
                                    {{ $book->category->name ?? 'Tanpa Kategori' }}
                                </span>
                            </td>

                            <td class="stock-cell">{{ $book->stock }}</td>

                            <td class="status-cell">
                                <span class="status">{{ $book->status ?? 'Tersedia' }}</span>
                            </td>

                            <td class="action-cell">
                                <div class="action-buttons">
                                    <a href="/books/{{ $book->id }}/edit" class="edit-btn">Edit</a>

                                    <form action="/books/{{ $book->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>
</html>