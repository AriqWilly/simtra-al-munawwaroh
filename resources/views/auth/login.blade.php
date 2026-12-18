<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk - SIMTRA Al-Munawwaroh</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="flex min-h-screen flex-col justify-between bg-slate-100/80 text-slate-800 antialiased">
        <main class="flex flex-1 items-center justify-center px-4 py-8 sm:px-6">
            <div class="grid w-full max-w-4xl overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xl shadow-slate-200/70 md:grid-cols-2">
                {{-- Panel Visual Kiri (Nuansa Madrasah Al-Munawwaroh) --}}
                <div class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-emerald-800 via-emerald-900 to-teal-950 p-8 text-white md:flex">
                    {{-- Ornamen lengkung Islami dekoratif --}}
                    <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-emerald-500/15 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-16 h-60 w-60 rounded-full bg-teal-400/15 blur-2xl"></div>

                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[11px] font-medium text-emerald-100 backdrop-blur-xs">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            Yayasan Al-Munawwaroh Nusantara
                        </span>
                    </div>

                    {{-- Ilustrasi Gerbang Madrasah Bersih (SVG) --}}
                    <div class="relative z-10 my-6 flex flex-col items-center text-center">
                        <div class="flex h-28 w-28 items-center justify-center rounded-t-full border border-emerald-400/30 bg-white/10 p-4 backdrop-blur-xs">
                            <svg class="h-16 w-16 text-emerald-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4.5V20H5V7.5L12 3z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 20v-5.5a2.5 2.5 0 015 0V20" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10.5h.01M16 10.5h.01M12 7.5h.01" />
                            </svg>
                        </div>
                        <h2 class="mt-5 text-lg font-bold tracking-tight text-white">
                            7 Jenjang Pendidikan Terpadu
                        </h2>
                        <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-emerald-100/85">
                            TKQ, TPQ A/B, hingga MDTA 1–4 dalam satu portal administrasi santri, infaq keluarga, dan pantauan wali murid.
                        </p>
                    </div>

                    {{-- Info Akun Demo Preview --}}
                    <div class="relative z-10 rounded-xl border border-white/15 bg-black/20 p-3.5 text-[11px] backdrop-blur-xs">
                        <p class="font-semibold text-emerald-100">Akun Preview Sementara (Sandi: <code class="rounded bg-white/15 px-1.5 py-0.5 text-white">password123</code>)</p>
                        <div class="mt-2 flex flex-wrap gap-2 text-emerald-50">
                            <span class="rounded-md bg-white/10 px-2 py-0.5">admin</span>
                            <span class="rounded-md bg-white/10 px-2 py-0.5">ustadz</span>
                            <span class="rounded-md bg-white/10 px-2 py-0.5">wali</span>
                        </div>
                    </div>
                </div>

                {{-- Panel Form Login Kanan --}}
                <div class="border-t-4 border-emerald-700 p-6 sm:p-10">
                    <div class="text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-700 shadow-2xs">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L4 8v12h16V8l-8-5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 20v-5a2.5 2.5 0 015 0v5" />
                            </svg>
                        </div>

                        <div class="mt-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-800">
                                Portal Terpadu Civitas &amp; Wali Santri
                            </span>
                        </div>

                        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">
                            Masuk ke SIMTRA
                        </h1>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            Sistem Informasi Terpadu untuk Asatidz, Staf, &amp; Wali Santri Yayasan Al-Munawwaroh
                        </p>
                    </div>

                    @if (session('success'))
                        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700" role="alert">
                            <p class="font-semibold">Login gagal:</p>
                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="login-form" method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4" novalidate>
                        @csrf

                        <div>
                            <label for="username" class="block text-xs font-semibold text-slate-700">
                                Username
                            </label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <input
                                    id="username"
                                    name="username"
                                    type="text"
                                    value="{{ old('username') }}"
                                    autocomplete="username"
                                    required
                                    minlength="3"
                                    placeholder="Masukkan username (mis. admin, ustadz, wali)"
                                    class="block w-full rounded-xl border py-2.5 pr-3.5 pl-10 text-sm text-slate-900 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('username') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-100' }}"
                                >
                            </div>
                            <p id="username-client-error" class="mt-1 hidden text-xs font-medium text-rose-600"></p>
                            @error('username')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700">
                                Kata Sandi
                            </label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                    minlength="6"
                                    placeholder="Masukkan kata sandi Anda"
                                    class="block w-full rounded-xl border py-2.5 pr-14 pl-10 text-sm text-slate-900 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-100' }}"
                                >
                                <button
                                    id="toggle-password-btn"
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-xs font-semibold text-slate-500 hover:text-emerald-700"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                >
                                    Lihat
                                </button>
                            </div>
                            <p id="password-client-error" class="mt-1 hidden text-xs font-medium text-rose-600"></p>
                            @error('password')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <label class="inline-flex items-center gap-2 text-slate-600">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600"
                                >
                                <span>Ingat sesi saya</span>
                            </label>

                            <a href="{{ route('dashboard') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">
                                Preview Dashboard &rarr;
                            </a>
                        </div>

                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2"
                        >
                            <span>Masuk</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>

                    {{-- Info akun demo khusus layar kecil (mobile) --}}
                    <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-3 text-[11px] text-slate-600 md:hidden">
                        <span class="font-semibold text-slate-800">Akun Demo:</span>
                        <code>admin</code> / <code>ustadz</code> / <code>wali</code> &bull; Sandi: <code>password123</code>
                    </div>
                </div>
            </div>
        </main>

        <footer class="py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Yayasan Al-Munawwaroh Nusantara. Hak Cipta Dilindungi.
        </footer>
    </body>
</html>
