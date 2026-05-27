<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori' }} - Readera</title>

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
            box-shadow:0 24px 60px rgba(0,0,0,.28);
            backdrop-filter:blur(20px);
            border-radius:34px;
            padding:34px;
        }

        h1{
            font-size:38px;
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
            margin-bottom:20px;
        }

        label{
            font-weight:900;
            color:#ddd6fe;
            font-size:14px;
        }

        input,
        textarea{
            width:100%;
            border:1px solid rgba(255,255,255,.12);
            outline:none;
            border-radius:18px;
            background:rgba(255,255,255,.08);
            color:white;
            padding:16px 18px;
            font-family:inherit;
            font-weight:700;
            font-size:15px;
        }

        textarea{
            min-height:130px;
            resize:vertical;
        }

        input::placeholder,
        textarea::placeholder{
            color:#cbd5e1;
        }

        .error{
            background:rgba(239,68,68,.16);
            border:1px solid rgba(239,68,68,.28);
            color:#fecaca;
            padding:14px 18px;
            border-radius:18px;
            margin-bottom:20px;
            font-weight:700;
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

        <h1>{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>

        <p>
            Kelola kategori buku agar koleksi Readera lebih rapi, mudah dicari,
            dan sesuai kebutuhan perpustakaan.
        </p>

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form
            method="POST"
            action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}"
        >
            @csrf

            @if(isset($category))
                @method('PUT')
            @endif

            <div class="form-group">
                <label>Nama Kategori</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name ?? '') }}"
                    placeholder="Contoh: Novel, Teknologi, Pendidikan"
                    required
                >
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea
                    name="description"
                    placeholder="Tulis deskripsi singkat kategori..."
                >{{ old('description', $category->description ?? '') }}</textarea>
            </div>

            <div class="actions">
                <button type="submit" class="btn">
                    {{ isset($category) ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                </button>

                <a href="{{ route('admin.categories') }}" class="btn btn-dark">
                    ← Kembali
                </a>
            </div>
        </form>

    </div>
</div>

</body>
</html>