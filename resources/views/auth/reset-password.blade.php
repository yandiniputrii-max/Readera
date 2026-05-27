<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Readera</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: radial-gradient(circle at 20% 18%, rgba(192, 132, 252, 0.28), transparent 22%),
                        radial-gradient(circle at 85% 12%, rgba(168, 85, 247, 0.22), transparent 20%),
                        radial-gradient(circle at 20% 90%, rgba(139, 92, 246, 0.16), transparent 25%),
                        linear-gradient(180deg, #090618 0%, #180a3d 45%, #10082b 100%);
        }

        .auth-bg-shape {
            position: absolute;
            border-radius: 999px;
            filter: blur(72px);
            opacity: 0.7;
            pointer-events: none;
        }

        .auth-bg-shape.one {
            width: 360px;
            height: 360px;
            top: -80px;
            left: -80px;
            background: rgba(192, 132, 252, 0.22);
        }

        .auth-bg-shape.two {
            width: 280px;
            height: 280px;
            top: 20%;
            right: -90px;
            background: rgba(168, 85, 247, 0.18);
        }

        .auth-bg-shape.three {
            width: 420px;
            height: 420px;
            bottom: -120px;
            left: 10%;
            background: rgba(248, 113, 255, 0.14);
        }

        .glass-panel {
            background: rgba(15, 10, 35, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 30px 80px rgba(20, 12, 55, 0.4);
            backdrop-filter: blur(24px);
        }
    </style>
</head>
<body class="relative min-h-screen overflow-hidden text-slate-100">
    <div class="auth-bg-shape one"></div>
    <div class="auth-bg-shape two"></div>
    <div class="auth-bg-shape three"></div>

    <main class="relative mx-auto flex min-h-screen w-full items-center justify-center px-6 py-10">
        <section class="w-full max-w-xl rounded-[30px] border border-white/10 p-10 shadow-2xl shadow-violet-900/30 glass-panel">
            <div class="mb-8">
                <p class="text-sm uppercase tracking-[0.3em] text-violet-300">Reset Password</p>
                <h1 class="mt-4 text-4xl font-semibold text-white">Reset Password Readera</h1>
                <p class="mt-4 max-w-lg text-sm leading-7 text-slate-300">
                    Masukkan email kamu dan buat password baru. Kami akan mengirimkan tautan aman untuk menyelesaikan reset password.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-6 rounded-3xl border border-violet-400/20 bg-violet-500/10 p-4 text-sm text-violet-100">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-200">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autocomplete="username" placeholder="name@readera.com" class="mt-3 w-full rounded-[24px] border border-white/10 bg-slate-950/70 px-5 py-4 text-sm text-white placeholder:text-slate-500 outline-none ring-1 ring-transparent transition-all duration-300 focus:border-violet-400 focus:ring-2 focus:ring-violet-500/30" />
                    @error('email')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-200">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="••••••••" class="mt-3 w-full rounded-[24px] border border-white/10 bg-slate-950/70 px-5 py-4 text-sm text-white placeholder:text-slate-500 outline-none ring-1 ring-transparent transition-all duration-300 focus:border-violet-400 focus:ring-2 focus:ring-violet-500/30" />
                    @error('password')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-200">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="••••••••" class="mt-3 w-full rounded-[24px] border border-white/10 bg-slate-950/70 px-5 py-4 text-sm text-white placeholder:text-slate-500 outline-none ring-1 ring-transparent transition-all duration-300 focus:border-violet-400 focus:ring-2 focus:ring-violet-500/30" />
                    @error('password_confirmation')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="w-full rounded-[24px] bg-gradient-to-r from-fuchsia-500 via-violet-500 to-indigo-500 px-5 py-4 text-base font-semibold text-white shadow-xl shadow-fuchsia-500/20 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-2xl hover:shadow-fuchsia-500/30">Reset Password</button>
            </form>

            <p class="mt-8 text-center text-sm text-slate-400">
                Kembali ke <a href="{{ route('login') }}" class="font-semibold text-violet-300 transition hover:text-white">Login</a>
            </p>
        </section>
    </main>
</body>
</html>
