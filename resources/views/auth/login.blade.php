<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIAKAD STIKS-TAM</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white">

<section class="relative min-h-screen overflow-hidden flex items-center justify-center px-6 py-12">

    {{-- Background --}}
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(16,185,129,0.30),transparent_35%),radial-gradient(circle_at_bottom_right,rgba(245,158,11,0.22),transparent_35%)]"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-emerald-950/80 via-slate-950 to-slate-950"></div>

    {{-- Grid pattern --}}
    <div class="absolute inset-0 opacity-[0.06]"
         style="background-image: linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px); background-size: 48px 48px;">
    </div>

    <div class="relative w-full max-w-6xl grid lg:grid-cols-2 gap-10 items-center">

        {{-- Kiri --}}
        <div class="hidden lg:block">
            <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-emerald-400/10 border border-emerald-300/20 text-emerald-200 text-sm font-bold">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                Gateway Login Akademik
            </div>

            <h1 class="mt-7 text-5xl font-black leading-tight">
                Masuk ke
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 to-amber-300">
                    SIAKAD STIKS-TAM
                </span>
            </h1>

            <p class="mt-6 text-lg text-slate-300 leading-relaxed max-w-xl">
                Akses dashboard akademik sesuai role Anda: mahasiswa, dosen, BAAK,
                atau superadmin. Satu akun untuk layanan akademik digital.
            </p>

            <div class="mt-10 grid grid-cols-2 gap-4 max-w-xl">
                <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                    <p class="text-xs text-emerald-200">Akses</p>
                    <h3 class="mt-2 text-xl font-black text-emerald-300">4 Role</h3>
                </div>

                <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                    <p class="text-xs text-emerald-200">Sistem</p>
                    <h3 class="mt-2 text-xl font-black text-amber-300">Online</h3>
                </div>
            </div>
        </div>

        {{-- Card Login --}}
        <div class="w-full max-w-md mx-auto">
            <div class="rounded-[2rem] bg-white/10 border border-white/10 backdrop-blur-xl p-8 shadow-2xl">

                {{-- Logo --}}
                <div class="text-center">
                    <div class="mx-auto w-20 h-20 rounded-3xl bg-white/10 border border-white/10 flex items-center justify-center overflow-hidden">
                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="Logo Kampus"
                            class="w-full h-full object-contain p-3"
                        >
                    </div>

                    <h2 class="mt-6 text-3xl font-black">
                        Login SIAKAD
                    </h2>

                    <p class="mt-2 text-sm text-slate-300">
                        STIKS Tamalanrea Makassar
                    </p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mt-6 rounded-2xl bg-emerald-400/10 border border-emerald-300/20 px-4 py-3 text-sm text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="mt-6 rounded-2xl bg-red-400/10 border border-red-300/20 px-4 py-3 text-sm text-red-200">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-200 mb-2">
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@email.com"
                            class="w-full rounded-2xl bg-slate-950/60 border border-white/10 px-5 py-4 text-white placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 outline-none"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-200 mb-2">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-2xl bg-slate-950/60 border border-white/10 px-5 py-4 text-white placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 outline-none"
                        >
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-white/20 bg-slate-950 text-emerald-500 focus:ring-emerald-500"
                            >
                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-sm font-bold text-emerald-300 hover:text-amber-300 transition">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-2xl bg-amber-400 px-6 py-4 text-slate-950 font-black hover:bg-amber-300 transition shadow-xl shadow-amber-400/20">
                        Masuk Sistem
                    </button>
                </form>

                {{-- Links --}}
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <a href="{{ route('kampus.home') }}"
                       class="text-center rounded-2xl bg-white/5 border border-white/10 px-4 py-3 text-sm font-bold text-white hover:bg-white/10 transition">
                        Website Kampus
                    </a>

                    <a href="{{ route('siakad.home') }}"
                       class="text-center rounded-2xl bg-emerald-400/10 border border-emerald-300/20 px-4 py-3 text-sm font-bold text-emerald-200 hover:bg-emerald-400/20 transition">
                        Gateway SIAKAD
                    </a>
                </div>

                <div class="mt-6">
                    @include('partials.global.auth-help-panel')
                </div>

            </div>
        </div>

    </div>

</section>

</body>
</html>
