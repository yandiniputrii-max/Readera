<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Saya - Readera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        :root{
            --text:#171827;
            --muted:#68708a;
            --primary:#7c3aed;
            --pink:#ec4899;
            --border:rgba(124,58,237,.12);
            --shadow:0 20px 55px rgba(124,58,237,.12);
        }

        body{
            font-family:'Plus Jakarta Sans',sans-serif;

            min-height:100vh;

            color:var(--text);

            overflow-x:hidden;

            background:
            radial-gradient(circle at 10% 8%, rgba(196,181,253,.42), transparent 26%),
            radial-gradient(circle at 92% 12%, rgba(236,72,153,.20), transparent 24%),
            linear-gradient(135deg,#fff 0%,#fbf8ff 42%,#f6efff 100%);
        }

        .app{
            display:grid;
            grid-template-columns:280px minmax(0,1fr);
            gap:28px;

            padding:28px;

            min-height:100vh;

            align-items:start;
        }

        /* SIDEBAR */

        .sidebar{
            position:sticky;
            top:28px;

            height:calc(100vh - 56px);
            max-height:calc(100vh - 56px);

            overflow-y:auto;

            padding:24px;

            border-radius:34px;

            background:rgba(255,255,255,.88);

            border:1px solid var(--border);

            box-shadow:var(--shadow);

            backdrop-filter:blur(20px);

            display:flex;
            flex-direction:column;
            gap:20px;
        }

        .sidebar::-webkit-scrollbar{
            width:6px;
        }

        .sidebar::-webkit-scrollbar-thumb{
            background:rgba(124,58,237,.25);
            border-radius:99px;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:14px;

            text-decoration:none;
        }

        .brand-logo{
            width:52px;
            height:52px;

            border-radius:18px;

            display:grid;
            place-items:center;

            background:linear-gradient(135deg,var(--primary),var(--pink));

            color:white;

            font-weight:900;
            font-size:22px;

            flex-shrink:0;
        }

        .brand-name{
            font-size:31px;
            font-weight:900;

            background:linear-gradient(135deg,var(--primary),var(--pink));

            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;

            letter-spacing:-.04em;
        }

        .mini-profile{
            display:flex;
            align-items:center;
            gap:14px;

            padding:14px;

            border-radius:24px;

            background:linear-gradient(
                135deg,
                rgba(124,58,237,.09),
                rgba(236,72,153,.06)
            );

            border:1px solid rgba(124,58,237,.10);
        }

        .avatar{
            width:58px;
            height:58px;

            border-radius:50%;

            overflow:hidden;

            flex-shrink:0;

            display:grid;
            place-items:center;

            color:white;

            font-size:22px;
            font-weight:900;

            background:linear-gradient(135deg,var(--primary),var(--pink));
        }

        .avatar img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .mini-name{
            font-size:17px;
            font-weight:900;

            color:var(--text);
        }

        .mini-role{
            margin-top:3px;

            color:var(--muted);

            font-size:13px;
            font-weight:800;
        }

        .nav{
            display:grid;
            gap:12px;
        }

        .nav a{
            min-height:58px;

            display:flex;
            align-items:center;
            gap:13px;

            padding:0 18px;

            border-radius:20px;

            text-decoration:none;

            color:#4b5563;

            background:#f8fafc;

            font-size:15px;
            font-weight:900;

            border:1px solid rgba(148,163,184,.12);

            transition:.22s ease;
        }

        .nav a:hover,
        .nav a.active{
            color:white;

            background:linear-gradient(135deg,var(--primary),var(--pink));

            box-shadow:0 16px 32px rgba(124,58,237,.18);

            transform:translateY(-1px);
        }

        .nav .icon{
            width:24px;

            display:flex;
            justify-content:center;

            flex-shrink:0;
        }

        .logout{
            margin-top:auto;
            padding-top:10px;
        }

        .logout button{
            width:100%;

            border:0;

            cursor:pointer;

            min-height:56px;

            border-radius:18px;

            background:#111827;

            color:white;

            font-size:15px;
            font-weight:900;

            font-family:inherit;
        }

        /* MAIN */

        .main{
            min-width:0;

            display:flex;
            flex-direction:column;
            gap:24px;
        }

        .topbar{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;

            padding:30px;

            border-radius:34px;

            background:rgba(255,255,255,.88);

            border:1px solid var(--border);

            box-shadow:var(--shadow);

            backdrop-filter:blur(18px);
        }

        .topbar h1{
            font-size:36px;
            font-weight:900;

            letter-spacing:-.04em;

            margin-bottom:8px;
        }

        .topbar p{
            color:var(--muted);

            line-height:1.65;

            font-weight:650;
        }

        .dashboard-btn{
            min-height:56px;

            padding:0 22px;

            border-radius:18px;

            display:inline-flex;
            align-items:center;
            justify-content:center;

            text-decoration:none;

            color:white;

            font-weight:900;

            background:linear-gradient(135deg,var(--primary),var(--pink));

            white-space:nowrap;
        }

        /* PROFILE CONTENT */

        .profile-layout{
            display:grid;
            grid-template-columns:360px minmax(0,1fr);
            gap:24px;
            align-items:start;
        }

        .profile-card,
        .edit-card{
            background:rgba(255,255,255,.90);

            border:1px solid var(--border);

            border-radius:34px;

            box-shadow:0 18px 45px rgba(124,58,237,.10);

            padding:28px;
        }

        .profile-card{
            display:flex;
            flex-direction:column;
            gap:22px;
        }

        .profile-header{
            display:flex;
            flex-direction:column;
            align-items:center;

            text-align:center;

            gap:16px;
        }

        .big-avatar{
            width:130px;
            height:130px;

            border-radius:50%;

            overflow:hidden;

            background:linear-gradient(135deg,var(--primary),var(--pink));

            display:grid;
            place-items:center;

            color:white;

            font-size:42px;
            font-weight:900;
        }

        .big-avatar img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .profile-name{
            font-size:28px;
            font-weight:900;
        }

        .profile-role{
            display:inline-flex;

            padding:8px 16px;

            border-radius:999px;

            background:rgba(124,58,237,.10);

            color:var(--primary);

            font-size:13px;
            font-weight:900;
        }

        .info-list{
            display:grid;
            gap:14px;
        }

        .info-box{
            padding:16px;

            border-radius:20px;

            background:#f8fafc;
        }

        .info-label{
            font-size:12px;

            color:#64748b;

            font-weight:900;

            text-transform:uppercase;

            letter-spacing:.08em;

            margin-bottom:6px;
        }

        .info-value{
            font-size:15px;
            font-weight:800;

            line-height:1.6;

            color:var(--text);

            word-break:break-word;
        }

        /* FORM */

        .edit-title{
            font-size:28px;
            font-weight:900;

            margin-bottom:22px;
        }

        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:18px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
            gap:8px;
        }

        .form-group.full{
            grid-column:1/-1;
        }

        .form-label{
            font-size:13px;

            color:#64748b;

            font-weight:900;

            text-transform:uppercase;

            letter-spacing:.08em;
        }

        .form-input,
        .form-textarea{
            width:100%;

            border:none;
            outline:none;

            background:#f8fafc;

            border:1px solid rgba(124,58,237,.10);

            border-radius:18px;

            padding:16px;

            font-family:inherit;

            font-size:15px;

            color:var(--text);
        }

        .form-textarea{
            min-height:130px;
            resize:vertical;
        }

        .save-btn{
            width:100%;

            margin-top:12px;

            min-height:58px;

            border:none;

            border-radius:18px;

            background:linear-gradient(135deg,var(--primary),var(--pink));

            color:white;

            font-size:16px;
            font-weight:900;

            cursor:pointer;
        }

        @media(max-width:1180px){

            .app{
                grid-template-columns:1fr;
            }

            .sidebar{
                position:relative;
                top:0;

                height:auto;
                max-height:unset;
            }

            .profile-layout{
                grid-template-columns:1fr;
            }

        }

        @media(max-width:720px){

            .app{
                padding:18px;
                gap:18px;
            }

            .topbar{
                flex-direction:column;
                align-items:flex-start;
            }

            .form-grid{
                grid-template-columns:1fr;
            }

        }

    </style>

</head>

<body>

@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->name ?? 'U',0,1));
@endphp

<div class="app">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <a href="/user/dashboard" class="brand">

            <span class="brand-logo">
                R
            </span>

            <span class="brand-name">
                Readera
            </span>

        </a>

        <div class="mini-profile">

            <div class="avatar">

                @if(!empty($user->avatar))
                    <img src="{{ asset('storage/' . $user->avatar) }}">
                @else
                    {{ $initial }}
                @endif

            </div>

            <div>

                <div class="mini-name">
                    {{ $user->name }}
                </div>

                <div class="mini-role">
                    Pengguna
                </div>

            </div>

        </div>

        <nav class="nav">

            <a href="/user/dashboard">
                <span class="icon">📚</span>
                <span>Beranda</span>
            </a>

            <a href="/user/catalog">
                <span class="icon">🔎</span>
                <span>Katalog Buku</span>
            </a>

            <a href="/user/borrows">
                <span class="icon">📖</span>
                <span>Peminjaman Saya</span>
            </a>

            <a href="/user/history">
                <span class="icon">📜</span>
                <span>Riwayat</span>
            </a>

            <a href="/user/favorites">
                <span class="icon">❤️</span>
                <span>Favorit</span>
            </a>

            <a href="/user/profile" class="active">
                <span class="icon">👤</span>
                <span>Profile</span>
            </a>

        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>

    </aside>

    <!-- MAIN -->

    <main class="main">

        <header class="topbar">

            <div>

                <h1>
                    Profile Saya
                </h1>

                <p>
                    Kelola informasi akun dan profile pengguna Readera.
                </p>

            </div>

            <a href="/user/dashboard" class="dashboard-btn">
                ← Dashboard
            </a>

        </header>

        <section class="profile-layout">

            <!-- PROFILE CARD -->

            <div class="profile-card">

                <div class="profile-header">

                    <div class="big-avatar">

                        @if(!empty($user->avatar))
                            <img src="{{ asset('storage/' . $user->avatar) }}">
                        @else
                            {{ $initial }}
                        @endif

                    </div>

                    <div>

                        <div class="profile-name">
                            {{ $user->name }}
                        </div>

                        <div class="profile-role">
                            {{ ucfirst($user->role ?? 'user') }}
                        </div>

                    </div>

                </div>

                <div class="info-list">

                    <div class="info-box">

                        <div class="info-label">
                            Email
                        </div>

                        <div class="info-value">
                            {{ $user->email ?? '-' }}
                        </div>

                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Nomor HP
                        </div>

                        <div class="info-value">
                            {{ $user->phone ?? '-' }}
                        </div>

                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Alamat
                        </div>

                        <div class="info-value">
                            {{ $user->address ?? 'Belum ada alamat' }}
                        </div>

                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Bio
                        </div>

                        <div class="info-value">
                            {{ $user->bio ?? 'Belum ada bio' }}
                        </div>

                    </div>

                </div>

            </div>

            <!-- EDIT FORM -->

            <div class="edit-card">

                <div class="edit-title">
                    Edit Profile
                </div>

                <form
                    method="POST"
                    action="/user/profile/update"
                    enctype="multipart/form-data"
                >

                    @csrf

                    <div class="form-grid">

                        <div class="form-group">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-input"
                                value="{{ $user->name }}"
                            >

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Nomor HP
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-input"
                                value="{{ $user->phone }}"
                            >

                        </div>

                        <div class="form-group full">

                            <label class="form-label">
                                Alamat
                            </label>

                            <input
                                type="text"
                                name="address"
                                class="form-input"
                                value="{{ $user->address }}"
                            >

                        </div>

                        <div class="form-group full">

                            <label class="form-label">
                                Bio
                            </label>

                            <textarea
                                name="bio"
                                class="form-textarea"
                            >{{ $user->bio }}</textarea>

                        </div>

                        <div class="form-group full">

                            <label class="form-label">
                                Foto Profile
                            </label>

                            <input
                                type="file"
                                name="avatar"
                                class="form-input"
                            >

                        </div>

                    </div>

                    <button type="submit" class="save-btn">
                        💾 Simpan Perubahan
                    </button>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>