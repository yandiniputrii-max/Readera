<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($user) ? 'Edit Petugas' : 'Tambah Petugas' }} - Readera</title>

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
            max-width:850px;
            margin:auto;
        }

        .card{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            border-radius:34px;
            padding:34px;
            box-shadow:0 24px 60px rgba(0,0,0,.28);
            backdrop-filter:blur(20px);
        }

        h1{
            font-size:40px;
            font-weight:900;
            margin-bottom:10px;
        }

        p{
            color:#cbd5e1;
            line-height:1.7;
            margin-bottom:28px;
        }

        .form-group{
            display:grid;
            gap:8px;
            margin-bottom:18px;
        }

        label{
            font-weight:900;
            color:#ddd6fe;
            font-size:14px;
        }

        input{
            width:100%;
            height:56px;
            border:1px solid rgba(255,255,255,.12);
            border-radius:18px;
            background:rgba(255,255,255,.08);
            color:white;
            outline:none;
            padding:0 18px;
            font-family:inherit;
            font-size:15px;
            font-weight:800;
        }

        input::placeholder{
            color:#cbd5e1;
        }

        .error{
            background:rgba(239,68,68,.16);
            border:1px solid rgba(239,68,68,.3);
            color:#fecaca;
            padding:14px 18px;
            border-radius:18px;
            margin-bottom:20px;
            font-weight:800;
        }

        .actions{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            margin-top:26px;
        }

        .btn{
            border:0;
            text-decoration:none;
            cursor:pointer;
            color:white;
            font-weight:900;
            font-family:inherit;
            padding:15px 22px;
            border-radius:17px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
        }

        .btn-dark{
            background:#111827;
        }
    </style>
</head>

<body>

<div class="wrap">
    <div class="card">

        <h1>{{ isset($user) ? 'Edit Petugas' : 'Tambah Petugas' }}</h1>

        <p>
            Buat atau perbarui akun petugas untuk membantu operasional perpustakaan Readera.
        </p>

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ isset($user) ? route('admin.staff.update', $user->id) : route('admin.staff.store') }}">
            @csrf

            @if(isset($user))
                @method('PUT')
            @endif

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="Masukkan nama petugas" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="contoh: petugas@readera.com" required>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" placeholder="Masukkan nomor telepon">
            </div>

            <div class="form-group">
                <label>Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <input type="password" name="password" placeholder="Masukkan password" {{ isset($user) ? '' : 'required' }}>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" {{ isset($user) ? '' : 'required' }}>
            </div>

            <div class="actions">
                <button type="submit" class="btn">
                    {{ isset($user) ? 'Simpan Perubahan' : 'Simpan Petugas' }}
                </button>

                <a href="{{ route('admin.staff') }}" class="btn btn-dark">
                    ← Kembali
                </a>
            </div>
        </form>

    </div>
</div>

</body>
</html>