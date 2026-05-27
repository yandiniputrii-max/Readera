<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Petugas - Readera</title>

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
            padding:32px;
            color:white;
            background:
            radial-gradient(circle at top left, rgba(168,85,247,.25), transparent 25%),
            radial-gradient(circle at bottom right, rgba(236,72,153,.18), transparent 30%),
            linear-gradient(135deg,#090518,#16092f 50%,#07030f);
        }

        .container{
            max-width:1400px;
            margin:auto;
            display:flex;
            flex-direction:column;
            gap:24px;
        }

       .topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:24px;
    padding:34px;
    border-radius:32px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.1);
    backdrop-filter:blur(18px);
    box-shadow:0 25px 60px rgba(0,0,0,.25);
}

.topbar > div:first-child{
    flex:1;
    min-width:0;
}

        .topbar h1{
            font-size:44px;
            font-weight:900;
            margin-bottom:10px;
        }

        .topbar p{
            color:#d1d5db;
            line-height:1.8;
            font-size:18px;
        }

        .btn{
            text-decoration:none;
            border:none;
            color:white;
            font-weight:800;
            padding:16px 24px;
            border-radius:18px;
            cursor:pointer;
            font-family:inherit;
            transition:.25s;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            box-shadow:0 10px 30px rgba(236,72,153,.25);
        }

        .btn:hover{
            transform:translateY(-2px);
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
        }

        .stat-card{
            padding:28px;
            border-radius:28px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.08);
            backdrop-filter:blur(18px);
        }

        .stat-card span{
            color:#d1d5db;
            font-weight:700;
        }

        .stat-card h2{
            font-size:50px;
            margin-top:12px;
            font-weight:900;
        }

        .table-card{
            padding:28px;
            border-radius:32px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.08);
            backdrop-filter:blur(18px);
            overflow-x:auto;
        }

        .table-head{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:20px;
        }

        .table-head h2{
            font-size:28px;
            font-weight:800;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:800px;
        }

        th{
            text-align:left;
            padding:18px;
            background:rgba(124,58,237,.35);
            color:#e9d5ff;
            font-size:13px;
            text-transform:uppercase;
            letter-spacing:.08em;
        }

        td{
            padding:20px 18px;
            border-bottom:1px solid rgba(255,255,255,.08);
            color:#f8fafc;
            font-size:16px;
        }

        tr:hover{
            background:rgba(255,255,255,.03);
        }

        .role{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:8px 16px;
            border-radius:999px;
            font-size:13px;
            font-weight:800;
            background:rgba(236,72,153,.15);
            color:#fbcfe8;
        }

        .actions{
            display:flex;
            gap:10px;
        }

        .btn-small{
            padding:10px 16px;
            border-radius:14px;
            border:none;
            color:white;
            font-weight:800;
            cursor:pointer;
            text-decoration:none;
            font-family:inherit;
        }

        .edit{
            background:linear-gradient(135deg,#8b5cf6,#d946ef);
        }

        .delete{
            background:linear-gradient(135deg,#ef4444,#f43f5e);
        }

        .empty{
            text-align:center;
            padding:30px;
            color:#94a3b8;
            font-weight:700;
        }

       .topbar-actions{
    display:flex;
    gap:14px;
    align-items:center;
    justify-content:flex-end;
    flex-shrink:0;
}

.topbar-actions .btn{
    min-width:170px;
    height:58px;
    padding:0 22px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    white-space:nowrap;
}

    </style>
</head>

<body>

<div class="container">

    <section class="topbar">
        <div>
            <h1>🧑‍💼 Kelola Petugas</h1>
            <p>
                Kelola akun petugas perpustakaan untuk membantu
                proses operasional, peminjaman, dan pengembalian buku.
            </p>
        </div>

        <div class="topbar-actions">
            <a href="{{ route('admin.dashboard') }}" class="btn">
                ← Dashboard
            </a>

            <a href="{{ route('admin.staff.create') }}" class="btn">
                + Tambah Petugas
            </a>
        </div>
    </section>

    <section class="stats">
        <div class="stat-card">
            <span>Total Petugas</span>
            <h2>{{ $staff->count() }}</h2>
        </div>
    </section>

    <section class="table-card">

        <div class="table-head">
            <h2>Daftar Petugas</h2>
        </div>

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

            @forelse($staff as $petugas)

                <tr>
                    <td>
                        <strong>{{ $petugas->name }}</strong>
                    </td>

                    <td>{{ $petugas->email }}</td>

                    <td>{{ $petugas->phone ?? '-' }}</td>

                    <td>
                        <span class="role">
                            Petugas
                        </span>
                    </td>

                    <td>
                        <div class="actions">

                            <a href="{{ route('admin.staff.edit', $petugas->id) }}"
                               class="btn-small edit">
                                Edit
                            </a>

                            <form action="{{ route('admin.staff.destroy', $petugas->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn-small delete"
                                        onclick="return confirm('Yakin ingin menghapus petugas ini?')">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="empty">
                        Belum ada data petugas.
                    </td>
                </tr>

            @endforelse

            </tbody>
        </table>

    </section>

</div>

</body>
</html>