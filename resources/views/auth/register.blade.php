<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Readera</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #f8fafc;
            background:
                radial-gradient(circle at 18% 18%, rgba(216, 180, 254, 0.28), transparent 24%),
                radial-gradient(circle at 85% 15%, rgba(168, 85, 247, 0.24), transparent 22%),
                radial-gradient(circle at 50% 95%, rgba(236, 72, 153, 0.14), transparent 28%),
                linear-gradient(135deg, #070311 0%, #14072e 42%, #261050 100%);
        }

        .auth-page {
            position: relative;
            min-height: 100vh;
            width: 100%;
            padding: 40px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .auth-glow {
            position: absolute;
            border-radius: 999px;
            filter: blur(80px);
            pointer-events: none;
            opacity: .65;
        }

        .auth-glow.one {
            width: 320px;
            height: 320px;
            background: rgba(168, 85, 247, .35);
            top: -120px;
            left: -80px;
        }

        .auth-glow.two {
            width: 280px;
            height: 280px;
            background: rgba(236, 72, 153, .22);
            right: -90px;
            top: 18%;
        }

        .auth-glow.three {
            width: 360px;
            height: 360px;
            background: rgba(99, 102, 241, .18);
            left: 25%;
            bottom: -160px;
        }

        .auth-shell {
            position: relative;
            z-index: 2;
            width: min(1180px, 100%);
            display: grid;
            grid-template-columns: 1.08fr .92fr;
            gap: 28px;
            align-items: stretch;
        }

        .glass-panel {
            position: relative;
            overflow: hidden;
            border-radius: 34px;
            border: 1px solid rgba(255, 255, 255, .12);
            background: rgba(17, 11, 39, .72);
            box-shadow: 0 28px 70px rgba(0, 0, 0, .36);
            backdrop-filter: blur(24px);
        }

        .brand-panel {
            padding: 54px;
            min-height: 620px;
            display: flex;
            align-items: center;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(236, 72, 153, .20), transparent 32%),
                radial-gradient(circle at 85% 80%, rgba(139, 92, 246, .24), transparent 35%);
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 680px;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 18px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .14);
            background: rgba(255, 255, 255, .08);
            color: #ddd6fe;
            font-size: 12px;
            letter-spacing: .28em;
            text-transform: uppercase;
        }

        .brand-title {
            margin: 40px 0 0;
            font-size: clamp(42px, 5.5vw, 72px);
            line-height: .98;
            letter-spacing: -0.06em;
            font-weight: 900;
            color: #ffffff;
        }

        .brand-desc {
            margin-top: 26px;
            max-width: 600px;
            font-size: 18px;
            line-height: 1.8;
            color: rgba(226, 232, 240, .86);
        }

        .feature-grid {
            margin-top: 38px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .feature-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .12);
            background: rgba(255, 255, 255, .07);
            color: rgba(248, 250, 252, .90);
            font-weight: 700;
        }

        .register-panel {
            padding: 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 620px;
        }

        .auth-label {
            font-size: 13px;
            letter-spacing: .30em;
            text-transform: uppercase;
            color: #c4b5fd;
            font-weight: 800;
        }

        .auth-title {
            margin-top: 14px;
            font-size: clamp(30px, 4vw, 42px);
            line-height: 1.12;
            font-weight: 900;
            color: #ffffff;
        }

        .auth-subtitle {
            margin-top: 12px;
            color: rgba(203, 213, 225, .82);
            line-height: 1.65;
            font-size: 15px;
        }

        .status-box {
            margin-top: 22px;
            border-radius: 20px;
            border: 1px solid rgba(196, 181, 253, .25);
            background: rgba(124, 58, 237, .12);
            padding: 14px 16px;
            color: #ede9fe;
            font-size: 14px;
        }

        .auth-form {
            margin-top: 28px;
            display: grid;
            gap: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #e9d5ff;
            font-weight: 800;
            font-size: 14px;
        }

        .input-control {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, .12);
            background: rgba(5, 7, 20, .74);
            color: #ffffff;
            outline: none;
            border-radius: 22px;
            padding: 15px 18px;
            font-size: 15px;
            box-shadow: inset 0 0 0 1px rgba(124, 58, 237, .08);
            transition: .25s ease;
        }

        .input-control::placeholder {
            color: rgba(148, 163, 184, .75);
        }

        .input-control:focus {
            border-color: rgba(196, 181, 253, .85);
            box-shadow: 0 0 0 5px rgba(124, 58, 237, .20);
            background: rgba(8, 9, 24, .90);
        }

        .form-error {
            margin-top: 8px;
            color: #fda4af;
            font-size: 13px;
        }

        .auth-button {
            width: 100%;
            border: 0;
            cursor: pointer;
            border-radius: 22px;
            padding: 15px 22px;
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 45%, #6366f1 100%);
            color: #ffffff;
            font-weight: 900;
            font-size: 16px;
            box-shadow: 0 18px 40px rgba(139, 92, 246, .30);
            transition: .25s ease;
        }

        .auth-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 50px rgba(236, 72, 153, .28);
        }

        .auth-footer {
            margin-top: 24px;
            text-align: center;
            color: rgba(203, 213, 225, .78);
            font-size: 14px;
        }

        .auth-link {
            color: #c4b5fd;
            font-weight: 800;
            text-decoration: none;
            transition: .2s ease;
        }

        .auth-link:hover {
            color: #ffffff;
        }

        @media (max-width: 980px) {
            .auth-page {
                padding: 28px 18px;
                align-items: flex-start;
                overflow: visible;
            }

            .auth-shell {
                grid-template-columns: 1fr;
            }

            .brand-panel,
            .register-panel {
                min-height: auto;
                padding: 34px;
            }

            .brand-title {
                margin-top: 28px;
            }
        }

        @media (max-width: 560px) {
            .feature-grid {
                grid-template-columns: 1fr;
            }

            .brand-panel,
            .register-panel {
                padding: 26px;
                border-radius: 26px;
            }

            .brand-desc {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-page">
        <div class="auth-glow one"></div>
        <div class="auth-glow two"></div>
        <div class="auth-glow three"></div>

        <div class="auth-shell">
            <section class="glass-panel brand-panel">
                <div class="brand-content">
                    <span class="brand-pill">📚 Premium Library</span>

                    <h1 class="brand-title">
                        Create your<br>Readera account
                    </h1>

                    <p class="brand-desc">
                        Daftar dan mulai jelajahi katalog buku, simpan favorit, ajukan peminjaman,
                        dan nikmati pengalaman perpustakaan digital yang elegan.
                    </p>

                    <div class="feature-grid">
                        <div class="feature-card">✨ Dreamy Reading</div>
                        <div class="feature-card">📚 Digital Library</div>
                        <div class="feature-card">💜 Premium Dashboard</div>
                        <div class="feature-card">🔒 Secure Account</div>
                    </div>
                </div>
            </section>

            <section class="glass-panel register-panel">
                <div>
                    <p class="auth-label">Register</p>
                    <h2 class="auth-title">Gabung ke Readera</h2>
                    <p class="auth-subtitle">
                        Buat akun baru untuk menyimpan koleksi favorit dan mengakses dashboard bacaanmu.
                    </p>
                </div>

                @if (session('status'))
                    <div class="status-box">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                            placeholder="Nama lengkap"
                            class="input-control"
                        >
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                            placeholder="name@readera.com"
                            class="input-control"
                        >
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="input-control"
                        >
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="input-control"
                        >
                        @error('password_confirmation')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="auth-button">
                        Register
                    </button>
                </form>

                <p class="auth-footer">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="auth-link">Login</a>
                </p>
            </section>
        </div>
    </main>
</body>
</html>