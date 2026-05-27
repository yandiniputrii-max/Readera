<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Peminjaman - Readera</title>

    <style>
        body{
            margin:0;
            font-family:'Segoe UI',sans-serif;
            background:linear-gradient(135deg,#f8f5ff,#ffffff,#ede9fe);
            min-height:100vh;
            color:#1f2937;
            padding:40px;
        }

        .container{
            max-width:1000px;
            margin:auto;
        }

        .card{
            background:rgba(255,255,255,.86);
            border-radius:32px;
            padding:40px;
            box-shadow:0 25px 70px rgba(124,58,237,.12);
            display:grid;
            grid-template-columns:280px 1fr;
            gap:36px;
        }

        .cover{
            border-radius:28px;
            background:linear-gradient(135deg,#a855f7,#ec4899);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:90px;
            color:white;
            min-height:380px;
        }

        h1{
            font-size:42px;
            margin-bottom:10px;
            color:#4c1d95;
        }

        .subtitle{
            color:#6b7280;
            margin-bottom:28px;
        }

        .info-box{
            background:#f5f3ff;
            padding:18px;
            border-radius:20px;
            margin-bottom:24px;
        }

        .form-grid{
            display:grid;
            gap:18px;
        }

        label{
            font-weight:800;
            color:#4c1d95;
            margin-bottom:8px;
            display:block;
        }

        input, textarea{
            width:100%;
            padding:15px 18px;
            border-radius:16px;
            border:1px solid #ddd6fe;
            outline:none;
            font-size:15px;
            box-sizing:border-box;
        }

        textarea{
            min-height:110px;
            resize:vertical;
        }

        .actions{
            display:flex;
            gap:14px;
            margin-top:28px;
            flex-wrap:wrap;
        }

        .btn{
            padding:15px 26px;
            border-radius:16px;
            border:none;
            text-decoration:none;
            font-weight:900;
            cursor:pointer;
        }

        .btn-primary{
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            color:white;
        }

        .btn-secondary{
            background:#ede9fe;
            color:#4c1d95;
        }

        @media(max-width:850px){
            .card{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">

        <div class="cover">📚</div>

        <div>
            <h1>Ajukan Peminjaman</h1>
            <p class="subtitle">Lengkapi data peminjaman sebelum dikonfirmasi oleh petugas.</p>

            <div class="info-box">
                <strong>Buku:</strong> {{ $book->title }} <br>
                <strong>Penulis:</strong> {{ $book->author }} <br>
                <strong>Stok:</strong> {{ $book->stock }}
            </div>

            <form action="{{ route('user.borrow.submit', $book->id) }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div>
                        <label>Nama Peminjam</label>
                        <input type="text" value="{{ auth()->user()->name }}" readonly>
                    </div>

                    <div>
                        <label>Tanggal Pinjam</label>
                        <input type="date" name="borrow_date" required>
                    </div>

                    <div>
                        <label>Tanggal Pengembalian / Jatuh Tempo</label>
                        <input type="date" name="due_date" required>
                    </div>

                    <div>
                        <label>Catatan</label>
                        <textarea name="notes" placeholder="Contoh: Buku digunakan untuk tugas / referensi belajar..."></textarea>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        Kirim Pengajuan
                    </button>

                    <a href="/user/books/{{ $book->id }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>

</body>
</html>