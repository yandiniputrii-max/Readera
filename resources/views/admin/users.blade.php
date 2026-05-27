<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - Readera</title>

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

        .topbar,.table-card,.stat-card,.search-card{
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

        h1{font-size:38px;font-weight:900}
        p{color:#cbd5e1;margin-top:8px;line-height:1.7}

        .btn{
            text-decoration:none;
            border:0;
            color:white;
            font-weight:900;
            padding:14px 20px;
            border-radius:16px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            cursor:pointer;
            font-family:inherit;
        }

        .btn-red{
            background:linear-gradient(135deg,#ef4444,#ec4899);
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:18px;
        }

        .stat-card{
            padding:24px;
        }

        .stat-card span{
            color:#cbd5e1;
            font-weight:800;
        }

        .stat-card h2{
            margin-top:10px;
            font-size:42px;
            font-weight:900;
        }

        .search-card{
            padding:18px;
        }

        .search-card form{
            display:flex;
            gap:12px;
        }

        .search-card input{
            flex:1;
            height:54px;
            border:1px solid rgba(255,255,255,.12);
            border-radius:16px;
            background:rgba(255,255,255,.08);
            color:white;
            outline:none;
            padding:0 18px;
            font-family:inherit;
            font-weight:800;
        }

        .search-card input::placeholder{color:#cbd5e1}

        .table-card{
            padding:24px;
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:760px;
        }

        th{
            text-align:left;
            padding:16px;
            background:rgba(124,58,237,.35);
            color:#e9d5ff;
            font-size:13px;
            text-transform:uppercase;
        }

        td{
            padding:16px;
            border-bottom:1px solid rgba(255,255,255,.08);
            color:#f8fafc;
        }

        .role{
            display:inline-flex;
            padding:8px 14px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
            background:rgba(59,130,246,.16);
            color:#bfdbfe;
        }

        .empty{
            text-align:center;
            color:#94a3b8;
            padding:28px;
            font-weight:800;
        }
    </style>
</head>

<body>
<div class="wrap">

    <header class="topbar">
        <div>
            <h1>👤 Kelola User</h1>
            <p>Kelola data pengguna Readera dan pantau akun anggota perpustakaan.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn">← Dashboard</a>
    </header>

    <section class="stats">
        <div class="stat-card">
            <span>Total User</span>
            <h2>{{ $users->total() ?? $users->count() }}</h2>
        </div>
    </section>

    <section class="search-card">
        <form method="GET" action="{{ route('admin.users') }}">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email user...">
            <button class="btn" type="submit">Cari</button>
        </form>
    </section>

    <section class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td><span class="role">{{ $user->role ?? 'user' }}</span></td>
                        <td>
                            @if(($user->role ?? '') !== 'admin')
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus user ini?')"
                                        class="btn btn-red"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <span style="color:#94a3b8;font-weight:800;">Admin utama</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">Belum ada user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

</div>
</body>
</html>