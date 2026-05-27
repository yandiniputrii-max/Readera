<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>

        :root{
            --bg:#f6f1ff;
            --surface:rgba(255,255,255,.88);
            --border:rgba(139,92,246,.12);
            --shadow:0 18px 40px rgba(139,92,246,.10);
            --primary:#8b5cf6;
            --secondary:#ec4899;
            --text:#111827;
            --muted:#6b7280;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            background:
            radial-gradient(circle at top left,rgba(168,85,247,.18),transparent 25%),
            radial-gradient(circle at bottom right,rgba(236,72,153,.12),transparent 25%),
            #f8f5ff;

            min-height:100vh;
            padding:40px;
            color:var(--text);
        }

        .container{
            max-width:900px;
            margin:auto;
        }

        .card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:36px;
            padding:42px;
            box-shadow:var(--shadow);
            backdrop-filter:blur(16px);
        }

        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:38px;
            gap:20px;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:16px;
        }

        .logo{
            width:60px;
            height:60px;
            border-radius:18px;
            background:linear-gradient(135deg,#8b5cf6,#ec4899);
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:28px;
            font-weight:900;
        }

        .brand h1{
            font-size:34px;
            font-weight:900;
            color:#7c3aed;
        }

        .status{
            padding:12px 20px;
            border-radius:999px;
            font-weight:800;
            font-size:15px;
            color:white;
            background:linear-gradient(135deg,#8b5cf6,#ec4899);
        }

        .title{
            margin-bottom:34px;
        }

        .title h2{
            font-size:42px;
            font-weight:900;
            margin-bottom:12px;
        }

        .title p{
            color:var(--muted);
            line-height:1.7;
            font-size:16px;
        }

        .detail-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:24px;
            margin-bottom:36px;
        }

        .detail-box{
            background:rgba(139,92,246,.06);
            border:1px solid rgba(139,92,246,.08);
            border-radius:24px;
            padding:24px;
        }

        .detail-label{
            font-size:13px;
            font-weight:800;
            letter-spacing:.08em;
            color:#8b5cf6;
            margin-bottom:10px;
        }

        .detail-value{
            font-size:22px;
            font-weight:800;
            line-height:1.5;
        }

        .book-box{
            display:flex;
            gap:24px;
            align-items:center;
            background:rgba(255,255,255,.7);
            border:1px solid var(--border);
            border-radius:28px;
            padding:24px;
            margin-bottom:36px;
        }

        .book-box img{
            width:150px;
            height:220px;
            object-fit:cover;
            border-radius:20px;
            box-shadow:0 10px 24px rgba(0,0,0,.12);
        }

        .book-title{
            font-size:34px;
            font-weight:900;
            margin-bottom:10px;
        }

        .book-author{
            color:var(--muted);
            font-size:18px;
            margin-bottom:18px;
        }

        .book-publisher{
            font-weight:700;
            color:#374151;
        }

        .buttons{
            display:flex;
            gap:18px;
            flex-wrap:wrap;
        }

        .btn{
            text-decoration:none;
            border:none;
            cursor:pointer;

            padding:18px 26px;

            border-radius:18px;

            font-size:16px;
            font-weight:800;

            transition:.25s;
        }

        .btn-primary{
            background:linear-gradient(135deg,#8b5cf6,#ec4899);
            color:white;
        }

        .btn-primary:hover{
            transform:translateY(-3px);
        }

        .btn-secondary{
            background:#111827;
            color:white;
        }

        .btn-secondary:hover{
            transform:translateY(-3px);
        }

        @media(max-width:768px){

            body{
                padding:20px;
            }

            .card{
                padding:28px;
            }

            .top{
                flex-direction:column;
                align-items:flex-start;
            }

            .title h2{
                font-size:32px;
            }

            .detail-grid{
                grid-template-columns:1fr;
            }

            .book-box{
                flex-direction:column;
                align-items:flex-start;
            }

            .book-box img{
                width:100%;
                height:300px;
            }

        }

    </style>

</head>
<body>

<div class="container">

    <div class="card">

        <div class="top">

            <div class="brand">

                <div class="logo">
                    R
                </div>

                <h1>Readera</h1>

            </div>

            <div class="status">
                {{ $borrow->status }}
            </div>

        </div>

        <div class="title">

            <h2>
                Bukti Peminjaman
            </h2>

            <p>
                Simpan bukti ini sebagai data transaksi peminjaman buku digital Readera.
            </p>

        </div>

        <div class="book-box">

            <img src="{{ asset('storage/' . $borrow->book->cover) }}">

            <div>

                <div class="book-title">
                    {{ $borrow->book->title }}
                </div>

                <div class="book-author">
                    {{ $borrow->book->author }}
                </div>

                <div class="book-publisher">
                    {{ $borrow->book->publisher }}
                </div>

            </div>

        </div>

        <div class="detail-grid">

            <div class="detail-box">

                <div class="detail-label">
                    NAMA USER
                </div>

                <div class="detail-value">
                    {{ $borrow->user->name }}
                </div>

            </div>

            <div class="detail-box">

                <div class="detail-label">
                    STATUS
                </div>

                <div class="detail-value">
                    {{ $borrow->status }}
                </div>

            </div>

            <div class="detail-box">

                <div class="detail-label">
                    TANGGAL PINJAM
                </div>

                <div class="detail-value">
                    {{ \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d F Y') }}
                </div>

            </div>

            <div class="detail-box">

                <div class="detail-label">
                    BATAS PENGEMBALIAN
                </div>

                <div class="detail-value">
                    {{ \Carbon\Carbon::parse($borrow->due_date)->translatedFormat('d F Y') }}
                </div>

            </div>

        </div>

        <div class="buttons">

            <button onclick="window.print()" class="btn btn-primary">
                🖨 Cetak Bukti
            </button>

            <a href="/user/borrows" class="btn btn-secondary">
                ← Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>