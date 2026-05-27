<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            min-height:100vh;

            background:
            linear-gradient(rgba(230,235,241,0.92),
            rgba(248,236,224,0.9)),
            url('https://images.unsplash.com/photo-1526243741027-444d633d7365?q=80&w=1470&auto=format&fit=crop');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;

            padding:40px;
        }

        .form-box{

            width:100%;
            max-width:700px;

            background:rgba(255,255,255,0.6);

            backdrop-filter:blur(15px);

            border-radius:35px;

            padding:45px;

            box-shadow:
            0 10px 30px rgba(0,0,0,0.08);
        }

        .title{
            font-size:42px;
            color:#2B5785;

            margin-bottom:35px;
            text-align:center;
        }

        .input-group{
            margin-bottom:25px;
        }

        label{
            display:block;

            margin-bottom:10px;

            color:#2D3536;
            font-weight:600;
        }

        input{
            width:100%;

            padding:18px 22px;

            border:none;
            outline:none;

            border-radius:18px;

            background:rgba(255,255,255,0.8);

            font-size:16px;

            box-shadow:
            inset 0 2px 5px rgba(0,0,0,0.04);
        }

        input:focus{
            border:2px solid #88CBE8;
        }

        .button-group{
            display:flex;
            gap:15px;

            margin-top:35px;
        }

        .submit-btn{
            flex:1;

            background:#5D77A0;
            color:white;

            border:none;

            padding:18px;

            border-radius:18px;

            font-size:16px;
            font-weight:700;

            cursor:pointer;

            transition:0.3s;
        }

        .submit-btn:hover{
            background:#2B5785;

            transform:translateY(-3px);
        }

        .back-btn{
            flex:1;

            background:#E6EBF1;
            color:#2B5785;

            text-decoration:none;

            display:flex;
            justify-content:center;
            align-items:center;

            border-radius:18px;

            font-weight:700;

            transition:0.3s;
        }

        .back-btn:hover{
            background:#d5dde5;
        }

    </style>

</head>
<body>

<div class="form-box">

    <h1 class="title">
         Tambah Buku
    </h1>

    <form action="/books" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="input-group">
            <label>Judul Buku</label>

            <input type="text"
                   name="title"
                   placeholder="Masukkan judul buku">
        </div>

        <div class="input-group">
            <label>Penulis</label>

            <input type="text"
                   name="author"
                   placeholder="Masukkan nama penulis">
        </div>

        <div class="form-group">
    <label>Kategori</label>

    <select name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

        <div class="input-group">
            <label>Penerbit</label>

            <input type="text"
                   name="publisher"
                   placeholder="Masukkan penerbit">
        </div>

        <div class="input-group">
            <label>Stok Buku</label>

            <input type="number"
                   name="stock"
                   placeholder="Masukkan jumlah stok">
        </div>

        <div class="input-group">
            <label>Cover Buku</label>

            <input type="file" name="cover">
        </div>

        <div class="form-group">
    <label>Deskripsi Buku</label>

    <textarea 
        name="description"
        rows="5"
        placeholder="Masukkan deskripsi buku..."
        class="form-control"
    ></textarea>
</div>

        <div class="button-group">

            <a href="/books" class="back-btn">
                Kembali
            </a>

            <button class="submit-btn">
                Simpan Buku
            </button>

        </div>

    </form>

</div>

</body>
</html>